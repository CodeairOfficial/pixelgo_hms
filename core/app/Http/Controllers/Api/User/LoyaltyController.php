<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoyaltyController extends Controller
{
    /**
     * Get loyalty points for authenticated user
     */
    public function points()
    {
        try {
            $user = auth('sanctum')->user();

            // Group 7 (FA-449/FA-173): one shared tier scale, from
            // LoyaltyService::tierFor. The three private tier helpers below
            // are deleted with it.
            $tier = \App\Services\LoyaltyService::tierFor((int) ($user->loyalty_points ?? 0));

            $points = [
                'total_points' => $user->loyalty_points ?? 0,
                'available_points' => $user->available_loyalty_points ?? 0,
                'tier' => $tier['tier'],
                'next_tier' => $tier['next_tier'],
                'points_to_next_tier' => $tier['points_to_next_tier'],
                'points_expiring_soon' => $this->getExpiringPoints($user),
                'points_history' => $this->getPointsHistory($user)
            ];

            $notify[] = 'Loyalty points retrieved successfully';
            return responseSuccess('loyalty_points', $notify, $points);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve loyalty points: ' . $e->getMessage());
        }
    }

    /**
     * Get available rewards
     */
    public function rewards()
    {
        try {
            $user = auth('sanctum')->user();
            
            $rewards = [
                'available_rewards' => $this->getAvailableRewards($user),
                'redeemed_rewards' => $this->getRedeemedRewards($user),
                'points_required' => $this->getPointsRequiredForRewards($user)
            ];

            $notify[] = 'Rewards retrieved successfully';
            return responseSuccess('rewards', $notify, $rewards);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve rewards: ' . $e->getMessage());
        }
    }

    /**
     * Redeem a reward
     */
    public function redeem(Request $request)
    {
        try {
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'reward_id' => 'required|integer|exists:loyalty_rewards,id',
                'quantity' => 'sometimes|integer|min:1|max:10'
            ]);

            if ($validator->fails()) {
                return responseError('validation_error', $validator->errors());
            }

            $user = auth('sanctum')->user();
            $reward = \App\Models\LoyaltyReward::find($request->reward_id);

            // Check if user has enough points
            $pointsNeeded = $reward->points_required * ($request->quantity ?? 1);
            if (($user->available_loyalty_points ?? 0) < $pointsNeeded) {
                return responseError('insufficient_points', 'Insufficient loyalty points');
            }

            // Derive scope: prefer reward's own scope, fall back to user's latest booking,
            // null when neither is available (e.g. a global/legacy reward).
            $ownerId  = $reward->owner_id ?? null;
            $hotelId  = $reward->hotel_id ?? null;
            $outletId = $reward->outlet_id ?? null;

            if (!$ownerId || !$outletId) {
                $latestBooking = \App\Models\Booking::where('user_id', $user->id)
                    ->latest('id')
                    ->first();
                if ($latestBooking) {
                    $ownerId  = $ownerId  ?: ($latestBooking->owner_id  ?? null);
                    $hotelId  = $hotelId  ?: ($latestBooking->hotel_id  ?? null);
                    $outletId = $outletId ?: ($latestBooking->outlet_id ?? null);
                }
            }

            // Group 7 (FA-171/FA-241): a redemption is a real transaction, not
            // just a counter decrement. In one DB transaction: create the
            // redemption with its voucher code (the fulfilment artefact),
            // write the 'redeemed' history row and settle both balances at
            // redeem time (LoyaltyService::redeemPoints). Fulfilment later
            // only stamps the record.
            $redemption = null;
            \Illuminate\Support\Facades\DB::transaction(function () use (
                $user, $reward, $request, $pointsNeeded, $ownerId, $hotelId, $outletId, &$redemption
            ) {
                // Build payload conditionally so writes only target columns that exist.
                $payload = [
                    'user_id'     => $user->id,
                    'reward_id'   => $reward->id,
                    'points_used' => $pointsNeeded,
                    'quantity'    => $request->quantity ?? 1,
                    'status'      => 'pending',
                    'redeemed_at' => now(),
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('loyalty_redemptions', 'code')) {
                    $payload['code'] = \App\Services\LoyaltyService::generateRedemptionCode();
                }
                if ($ownerId && \Illuminate\Support\Facades\Schema::hasColumn('loyalty_redemptions', 'owner_id')) {
                    $payload['owner_id'] = $ownerId;
                }
                if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn('loyalty_redemptions', 'hotel_id')) {
                    $payload['hotel_id'] = $hotelId;
                }
                if ($outletId && \Illuminate\Support\Facades\Schema::hasColumn('loyalty_redemptions', 'outlet_id')) {
                    $payload['outlet_id'] = $outletId;
                }

                $redemption = \App\Models\LoyaltyRedemption::create($payload);

                app(\App\Services\LoyaltyService::class)->redeemPoints(
                    $user->fresh(), $pointsNeeded,
                    'Reward redemption #' . $redemption->id . ' (' . $reward->name . ')',
                    $ownerId, $hotelId, $outletId
                );
            });

            $notify[] = 'Reward redeemed successfully';
            return responseSuccess('reward_redeemed', $notify, [
                'redemption' => $redemption,
                'remaining_points' => $user->fresh()->available_loyalty_points
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to redeem reward: ' . $e->getMessage());
        }
    }

    /**
     * Get redemption history
     */
    public function history()
    {
        try {
            $user = auth('sanctum')->user();
            
            $history = \App\Models\LoyaltyRedemption::where('user_id', $user->id)
                ->with('reward')
                ->orderBy('redeemed_at', 'desc')
                ->paginate(20);

            $notify[] = 'Redemption history retrieved successfully';
            return responseSuccess('redemption_history', $notify, [
                'history' => $history
            ]);

        } catch (\Exception $e) {
            return responseError('failed', 'Failed to retrieve redemption history: ' . $e->getMessage());
        }
    }

    /**
     * Helper methods
     */
    private function getExpiringPoints($user)
    {
        $expiringPoints = \App\Models\LoyaltyPointHistory::where('user_id', $user->id)
            ->where('type', 'earned')
            ->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->where('expires_at', '<', now()->addDays(30))
            ->sum('points');

        $nearestExpiry = \App\Models\LoyaltyPointHistory::where('user_id', $user->id)
            ->where('type', 'earned')
            ->whereNotNull('expires_at')
            ->where('expires_at', '>', now())
            ->orderBy('expires_at', 'asc')
            ->first();

        return [
            'points' => $expiringPoints,
            'expiry_date' => $nearestExpiry ? $nearestExpiry->expires_at->toDateTimeString() : null
        ];
    }

    private function getPointsHistory($user)
    {
        return \App\Models\LoyaltyPointHistory::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    private function getAvailableRewards($user)
    {
        return \App\Models\LoyaltyReward::where('is_active', true)
            ->where('points_required', '<=', $user->available_loyalty_points ?? 0)
            ->orderBy('points_required')
            ->get();
    }

    private function getRedeemedRewards($user)
    {
        return \App\Models\LoyaltyRedemption::where('user_id', $user->id)
            ->where('status', '!=', 'cancelled')
            ->with('reward')
            ->orderBy('redeemed_at', 'desc')
            ->limit(10)
            ->get();
    }

    private function getPointsRequiredForRewards($user)
    {
        return \App\Models\LoyaltyReward::where('is_active', true)
            ->select('id', 'name', 'points_required')
            ->orderBy('points_required')
            ->get();
    }
}