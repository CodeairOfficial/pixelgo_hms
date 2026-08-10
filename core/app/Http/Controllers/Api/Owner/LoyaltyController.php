<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyPointHistory;
use App\Models\LoyaltyRedemption;
use App\Models\LoyaltyReward;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class LoyaltyController extends Controller
{
    // ---------- Rewards CRUD ----------

    public function rewards(Request $request)
    {
        $ownerId  = getOwnerParentId();
        $outletId = function_exists('getCurrentOutletId') ? getCurrentOutletId() : 0;

        $rewards = LoyaltyReward::query()
            ->when(
                Schema::hasColumn('loyalty_rewards', 'owner_id'),
                fn($q) => $q->where(function ($w) use ($ownerId) {
                    $w->where('owner_id', $ownerId)->orWhereNull('owner_id');
                })
            )
            ->when(
                $outletId && Schema::hasColumn('loyalty_rewards', 'outlet_id') && $request->boolean('outlet_only'),
                fn($q) => $q->where('outlet_id', $outletId)
            )
            ->orderByDesc('is_active')
            ->orderBy('points_required')
            ->get();

        return responseSuccess('success', ['Rewards fetched successfully'], [
            'rewards' => $rewards,
        ]);
    }

    public function rewardShow($id)
    {
        $reward = $this->findReward($id);
        return responseSuccess('success', ['Reward fetched successfully'], ['reward' => $reward]);
    }

    public function rewardStore(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rewardRules());
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $data = $validator->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $ownerId  = getOwnerParentId();
        $hotelId  = function_exists('getCurrentHotelId') ? getCurrentHotelId() : null;
        $outletId = function_exists('getCurrentOutletId') ? getCurrentOutletId() : null;

        if ($ownerId && Schema::hasColumn('loyalty_rewards', 'owner_id')) {
            $data['owner_id'] = $ownerId;
        }
        if ($hotelId && Schema::hasColumn('loyalty_rewards', 'hotel_id')) {
            $data['hotel_id'] = $hotelId;
        }
        if ($outletId && Schema::hasColumn('loyalty_rewards', 'outlet_id')) {
            $data['outlet_id'] = $outletId;
        }

        $reward = LoyaltyReward::create($data);

        return responseSuccess('success', ['Reward has been created.'], ['reward' => $reward]);
    }

    public function rewardUpdate(Request $request, $id)
    {
        $reward = $this->findReward($id);

        $validator = Validator::make($request->all(), $this->rewardRules());
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $data = $validator->validated();
        $data['is_active'] = $request->boolean('is_active', $reward->is_active);

        $reward->update($data);

        return responseSuccess('success', ['Reward has been updated.'], ['reward' => $reward->fresh()]);
    }

    public function rewardDestroy($id)
    {
        $reward = $this->findReward($id);

        if (LoyaltyRedemption::where('reward_id', $reward->id)->where('status', 'pending')->exists()) {
            return responseError(
                'has_pending_redemptions',
                ['Cannot delete reward while pending redemptions exist. Fulfill or cancel them first.']
            );
        }

        $reward->delete();

        return responseSuccess('success', ['Reward has been deleted.']);
    }

    public function rewardToggle($id)
    {
        $reward = $this->findReward($id);
        $reward->is_active = !$reward->is_active;
        $reward->save();

        return responseSuccess('success', ['Status has been updated.'], ['reward' => $reward]);
    }

    // ---------- Redemption inbox (B2c) ----------

    public function redemptions(Request $request)
    {
        $status = $request->query('status', 'pending');

        $q = LoyaltyRedemption::query()
            ->with(['user:id,firstname,lastname,email,mobile', 'reward:id,name,points_required'])
            ->orderByDesc('redeemed_at');

        $this->applyOwnerScope($q, 'loyalty_redemptions');

        if ($status && $status !== 'all') {
            $q->where('status', $status);
        }

        $redemptions = $q->paginate(20);

        $counts = [
            'pending'   => $this->statusCount('pending'),
            'fulfilled' => $this->statusCount('fulfilled'),
            'cancelled' => $this->statusCount('cancelled'),
        ];

        return responseSuccess('success', ['Redemptions fetched successfully'], [
            'redemptions' => $redemptions,
            'counts'      => $counts,
        ]);
    }

    public function redemptionFulfill(Request $request, $id)
    {
        $redemption = $this->findRedemption($id);

        if ($redemption->status !== 'pending') {
            return responseError('invalid_state', ['Only pending redemptions can be fulfilled.']);
        }

        DB::transaction(function () use ($redemption, $request) {
            $update = [
                'status' => 'fulfilled',
            ];
            if (Schema::hasColumn('loyalty_redemptions', 'fulfilled_at')) {
                $update['fulfilled_at'] = now();
            }
            if (Schema::hasColumn('loyalty_redemptions', 'fulfillment_note') && $request->filled('note')) {
                $update['fulfillment_note'] = $request->input('note');
            }
            $redemption->update($update);

            // Log into points history as a redeemed entry so balances stay consistent
            $payload = [
                'user_id'     => $redemption->user_id,
                'points'      => -1 * (int) $redemption->points_used,
                'type'        => 'redeemed',
                'description' => 'Reward redemption #' . $redemption->id . ' fulfilled',
                'expires_at'  => null,
            ];
            foreach (['owner_id', 'hotel_id', 'outlet_id'] as $col) {
                if (Schema::hasColumn('loyalty_point_histories', $col) && $redemption->{$col}) {
                    $payload[$col] = $redemption->{$col};
                }
            }
            LoyaltyPointHistory::create($payload);

            // Decrement the user's total loyalty_points (available was already decremented at redeem time)
            User::where('id', $redemption->user_id)->update([
                'loyalty_points' => DB::raw('GREATEST(COALESCE(loyalty_points, 0) - ' . (int) $redemption->points_used . ', 0)'),
            ]);
        });

        return responseSuccess('success', ['Redemption has been fulfilled.'], ['redemption' => $redemption->fresh()]);
    }

    public function redemptionCancel(Request $request, $id)
    {
        $redemption = $this->findRedemption($id);

        if ($redemption->status !== 'pending') {
            return responseError('invalid_state', ['Only pending redemptions can be cancelled.']);
        }

        DB::transaction(function () use ($redemption, $request) {
            $update = [
                'status' => 'cancelled',
            ];
            if (Schema::hasColumn('loyalty_redemptions', 'cancellation_reason') && $request->filled('reason')) {
                $update['cancellation_reason'] = $request->input('reason');
            }
            $redemption->update($update);

            // Refund points back to user.available_loyalty_points
            User::where('id', $redemption->user_id)->update([
                'available_loyalty_points' => DB::raw('COALESCE(available_loyalty_points, 0) + ' . (int) $redemption->points_used),
            ]);
        });

        return responseSuccess('success', ['Redemption has been cancelled and points refunded.'], [
            'redemption' => $redemption->fresh(),
        ]);
    }

    // ---------- Helpers ----------

    private function rewardRules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string|max:1000',
            'points_required' => 'required|integer|min:1',
            'is_active'       => 'nullable|boolean',
        ];
    }

    private function findReward($id): LoyaltyReward
    {
        $ownerId = getOwnerParentId();

        $q = LoyaltyReward::query();
        if (Schema::hasColumn('loyalty_rewards', 'owner_id')) {
            $q->where(function ($w) use ($ownerId) {
                $w->where('owner_id', $ownerId)->orWhereNull('owner_id');
            });
        }
        return $q->findOrFail($id);
    }

    private function findRedemption($id): LoyaltyRedemption
    {
        $q = LoyaltyRedemption::query();
        $this->applyOwnerScope($q, 'loyalty_redemptions');
        return $q->findOrFail($id);
    }

    private function applyOwnerScope($query, string $table): void
    {
        $ownerId  = getOwnerParentId();
        $outletId = function_exists('getCurrentOutletId') ? getCurrentOutletId() : 0;

        if (Schema::hasColumn($table, 'owner_id')) {
            $query->where('owner_id', $ownerId);
            if ($outletId && Schema::hasColumn($table, 'outlet_id')) {
                $query->where('outlet_id', $outletId);
            }
        }
    }

    private function statusCount(string $status): int
    {
        $q = LoyaltyRedemption::where('status', $status);
        $this->applyOwnerScope($q, 'loyalty_redemptions');
        return (int) $q->count();
    }
}
