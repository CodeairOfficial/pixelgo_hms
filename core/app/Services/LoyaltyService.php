<?php

namespace App\Services;

use App\Models\LoyaltyPointHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class LoyaltyService
{
    const EARN_RATE = 100;
    const POINTS_VALIDITY_MONTHS = 12;

    public function award(
        ?User $user,
        float $amount,
        string $description,
        ?Carbon $expiresAt = null,
        ?int $ownerId = null,
        ?int $hotelId = null,
        ?int $outletId = null
    ): ?LoyaltyPointHistory {
        if (!$user || $amount <= 0) {
            return null;
        }

        $points = (int) floor($amount / self::EARN_RATE);
        if ($points <= 0) {
            return null;
        }

        $ownerId = $ownerId ?: (function_exists('getOwnerParentId') ? getOwnerParentId() : null);
        $hotelId = $hotelId ?: (function_exists('getCurrentHotelId') ? getCurrentHotelId() : null);
        $outletId = $outletId ?: (function_exists('getCurrentOutletId') ? getCurrentOutletId() : null);

        return DB::transaction(function () use ($user, $points, $description, $expiresAt, $ownerId, $hotelId, $outletId) {
            $payload = [
                'user_id' => $user->id,
                'points' => $points,
                'type' => 'earned',
                'description' => $description,
                'expires_at' => $expiresAt ?: now()->addMonths(self::POINTS_VALIDITY_MONTHS),
            ];
            if ($ownerId && Schema::hasColumn('loyalty_point_histories', 'owner_id')) {
                $payload['owner_id'] = $ownerId;
            }
            if ($hotelId && Schema::hasColumn('loyalty_point_histories', 'hotel_id')) {
                $payload['hotel_id'] = $hotelId;
            }
            if ($outletId && Schema::hasColumn('loyalty_point_histories', 'outlet_id')) {
                $payload['outlet_id'] = $outletId;
            }

            $history = LoyaltyPointHistory::create($payload);

            User::where('id', $user->id)->update([
                'loyalty_points' => DB::raw('COALESCE(loyalty_points, 0) + ' . $points),
                'available_loyalty_points' => DB::raw('COALESCE(available_loyalty_points, 0) + ' . $points),
            ]);

            return $history;
        });
    }

    public function awardSafely(
        ?User $user,
        float $amount,
        string $description,
        ?Carbon $expiresAt = null,
        ?int $ownerId = null,
        ?int $hotelId = null,
        ?int $outletId = null
    ): ?LoyaltyPointHistory {
        try {
            return $this->award($user, $amount, $description, $expiresAt, $ownerId, $hotelId, $outletId);
        } catch (\Throwable $e) {
            Log::warning('LoyaltyService::award failed', [
                'user_id' => $user?->id,
                'amount' => $amount,
                'description' => $description,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function expireDuePoints(): int
    {
        $rows = LoyaltyPointHistory::where('type', 'earned')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->whereDoesntHave('user', function ($q) {
                $q->whereNull('id');
            })
            ->get();

        $expired = 0;
        foreach ($rows as $row) {
            DB::transaction(function () use ($row, &$expired) {
                $payload = [
                    'user_id' => $row->user_id,
                    'points' => -1 * $row->points,
                    'type' => 'expired',
                    'description' => 'Auto-expired earned points (original entry #' . $row->id . ')',
                    'expires_at' => null,
                ];
                if (Schema::hasColumn('loyalty_point_histories', 'owner_id') && $row->owner_id) {
                    $payload['owner_id'] = $row->owner_id;
                }
                if (Schema::hasColumn('loyalty_point_histories', 'hotel_id') && $row->hotel_id) {
                    $payload['hotel_id'] = $row->hotel_id;
                }
                if (Schema::hasColumn('loyalty_point_histories', 'outlet_id') && $row->outlet_id) {
                    $payload['outlet_id'] = $row->outlet_id;
                }

                LoyaltyPointHistory::create($payload);

                User::where('id', $row->user_id)->update([
                    'available_loyalty_points' => DB::raw('GREATEST(COALESCE(available_loyalty_points, 0) - ' . $row->points . ', 0)'),
                ]);

                $row->update(['type' => 'expired-processed']);
                $expired++;
            });
        }

        return $expired;
    }
}
