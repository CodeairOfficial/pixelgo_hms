<?php

namespace App\Services;

use App\Models\LoyaltyPointHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LoyaltyService
{
    const EARN_RATE = 100;
    const POINTS_VALIDITY_MONTHS = 12;

    public function award(?User $user, float $amount, string $description, ?Carbon $expiresAt = null): ?LoyaltyPointHistory
    {
        if (!$user || $amount <= 0) {
            return null;
        }

        $points = (int) floor($amount / self::EARN_RATE);
        if ($points <= 0) {
            return null;
        }

        return DB::transaction(function () use ($user, $points, $description, $expiresAt) {
            $history = LoyaltyPointHistory::create([
                'user_id' => $user->id,
                'points' => $points,
                'type' => 'earned',
                'description' => $description,
                'expires_at' => $expiresAt ?: now()->addMonths(self::POINTS_VALIDITY_MONTHS),
            ]);

            User::where('id', $user->id)->update([
                'loyalty_points' => DB::raw('COALESCE(loyalty_points, 0) + ' . $points),
                'available_loyalty_points' => DB::raw('COALESCE(available_loyalty_points, 0) + ' . $points),
            ]);

            return $history;
        });
    }

    public function awardSafely(?User $user, float $amount, string $description, ?Carbon $expiresAt = null): ?LoyaltyPointHistory
    {
        try {
            return $this->award($user, $amount, $description, $expiresAt);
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
                LoyaltyPointHistory::create([
                    'user_id' => $row->user_id,
                    'points' => -1 * $row->points,
                    'type' => 'expired',
                    'description' => 'Auto-expired earned points (original entry #' . $row->id . ')',
                    'expires_at' => null,
                ]);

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
