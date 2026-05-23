<?php

namespace App\Http\Controllers\Owner;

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
    // ---------- Rewards ----------

    public function index()
    {
        $ownerId = getOwnerParentId();
        $outletId = function_exists('getCurrentOutletId') ? getCurrentOutletId() : 0;

        $rewards = LoyaltyReward::query()
            ->when(Schema::hasColumn('loyalty_rewards', 'owner_id'),
                fn($q) => $q->where(function ($w) use ($ownerId) {
                    $w->where('owner_id', $ownerId)->orWhereNull('owner_id');
                })
            )
            ->orderByDesc('is_active')
            ->orderBy('points_required')
            ->paginate(20);

        $pageTitle = 'Loyalty Rewards';
        $emptyMessage = 'No rewards created yet.';

        return view('owner.loyalty.index', compact('rewards', 'pageTitle', 'emptyMessage'));
    }

    public function store(Request $request)
    {
        $data = $this->validateReward($request);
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

        LoyaltyReward::create($data);

        $notify[] = ['success', 'Reward has been created.'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $reward = $this->findReward($id);
        $data = $this->validateReward($request);
        $data['is_active'] = $request->boolean('is_active', $reward->is_active);
        $reward->update($data);

        $notify[] = ['success', 'Reward has been updated.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $reward = $this->findReward($id);

        if (LoyaltyRedemption::where('reward_id', $reward->id)->where('status', 'pending')->exists()) {
            $notify[] = ['error', 'Cannot delete reward while pending redemptions exist.'];
            return back()->withNotify($notify);
        }

        $reward->delete();

        $notify[] = ['success', 'Reward has been deleted.'];
        return back()->withNotify($notify);
    }

    public function toggle($id)
    {
        $reward = $this->findReward($id);
        $reward->is_active = !$reward->is_active;
        $reward->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }

    // ---------- Redemption inbox ----------

    public function redemptions(Request $request)
    {
        $status = $request->query('status', 'pending');

        $q = LoyaltyRedemption::with(['user', 'reward'])
            ->orderByDesc('redeemed_at');

        $this->applyOwnerScope($q, 'loyalty_redemptions');

        if ($status && $status !== 'all') {
            $q->where('status', $status);
        }

        $redemptions = $q->paginate(20)->withQueryString();

        $counts = [
            'pending'   => $this->statusCount('pending'),
            'fulfilled' => $this->statusCount('fulfilled'),
            'cancelled' => $this->statusCount('cancelled'),
        ];

        $pageTitle = 'Reward Redemptions';
        $emptyMessage = 'No redemptions in this state.';

        return view('owner.loyalty.redemptions', compact('redemptions', 'counts', 'status', 'pageTitle', 'emptyMessage'));
    }

    public function fulfillRedemption(Request $request, $id)
    {
        $redemption = $this->findRedemption($id);

        if ($redemption->status !== 'pending') {
            $notify[] = ['error', 'Only pending redemptions can be fulfilled.'];
            return back()->withNotify($notify);
        }

        DB::transaction(function () use ($redemption, $request) {
            $update = ['status' => 'fulfilled'];
            if (Schema::hasColumn('loyalty_redemptions', 'fulfilled_at')) {
                $update['fulfilled_at'] = now();
            }
            if (Schema::hasColumn('loyalty_redemptions', 'fulfillment_note') && $request->filled('note')) {
                $update['fulfillment_note'] = $request->input('note');
            }
            $redemption->update($update);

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

            User::where('id', $redemption->user_id)->update([
                'loyalty_points' => DB::raw('GREATEST(COALESCE(loyalty_points, 0) - ' . (int) $redemption->points_used . ', 0)'),
            ]);
        });

        $notify[] = ['success', 'Redemption has been fulfilled.'];
        return back()->withNotify($notify);
    }

    public function cancelRedemption(Request $request, $id)
    {
        $redemption = $this->findRedemption($id);

        if ($redemption->status !== 'pending') {
            $notify[] = ['error', 'Only pending redemptions can be cancelled.'];
            return back()->withNotify($notify);
        }

        DB::transaction(function () use ($redemption, $request) {
            $update = ['status' => 'cancelled'];
            if (Schema::hasColumn('loyalty_redemptions', 'cancellation_reason') && $request->filled('reason')) {
                $update['cancellation_reason'] = $request->input('reason');
            }
            $redemption->update($update);

            User::where('id', $redemption->user_id)->update([
                'available_loyalty_points' => DB::raw('COALESCE(available_loyalty_points, 0) + ' . (int) $redemption->points_used),
            ]);
        });

        $notify[] = ['success', 'Redemption cancelled and points refunded.'];
        return back()->withNotify($notify);
    }

    // ---------- Helpers ----------

    private function validateReward(Request $request): array
    {
        return Validator::make($request->all(), [
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string|max:1000',
            'points_required' => 'required|integer|min:1',
        ])->validate();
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
