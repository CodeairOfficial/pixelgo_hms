<?php

namespace App\Services;

use App\Models\LoyaltyPointHistory;
use App\Models\LoyaltyRedemption;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LoyaltyService
{
    // Roadmap §7.22 recommended defaults, now config-driven
    // (config/marketplace.php `loyalty`): 1 point per Rs 100 on completed
    // stays, burn capped at 10% of the booking total, points expire
    // after 12 months. Constants remain as fallbacks only.
    const EARN_RATE = 100;
    const POINTS_VALIDITY_MONTHS = 12;
    const BURN_CAP_PERCENT = 10;
    const POINT_VALUE_RS = 1;

    public static function earnRate(): int
    {
        return (int) config('marketplace.loyalty.earn_per_rupees', self::EARN_RATE);
    }

    public static function validityMonths(): int
    {
        return (int) config('marketplace.loyalty.expiry_months', self::POINTS_VALIDITY_MONTHS);
    }

    public static function burnCapPercent(): float
    {
        return (float) config('marketplace.loyalty.burn_cap_percent', self::BURN_CAP_PERCENT);
    }

    public static function pointValueRs(): float
    {
        return (float) config('marketplace.loyalty.point_value_rs', self::POINT_VALUE_RS);
    }

    /**
     * A4: quote a loyalty burn at checkout. Returns the points the guest
     * may burn (limited by balance AND by the burn cap on the total) and
     * the rupee discount that burn is worth. 1 point = point_value_rs.
     */
    public static function quoteBurn(?User $user, float $totalAmount): array
    {
        $available = (int) ($user?->available_loyalty_points ?? 0);
        $capValue = round(max(0, $totalAmount) * self::burnCapPercent() / 100, 2);
        $pointValue = self::pointValueRs();
        $maxByCap = $pointValue > 0 ? (int) floor($capValue / $pointValue) : 0;
        $burnable = max(0, min($available, $maxByCap));

        return [
            'available_points' => $available,
            'max_burnable_points' => $burnable,
            'burn_cap_percent' => self::burnCapPercent(),
            'burn_cap_value' => $capValue,
            'point_value_rs' => $pointValue,
            'discount_for_max_burn' => round($burnable * $pointValue, 2),
        ];
    }

    /**
     * A4: burn points at checkout, inside the caller's transaction.
     * Throws when the request exceeds the balance or the burn cap.
     * Returns the rupee discount applied.
     */
    public function burnAtCheckout(
        User $user,
        int $points,
        float $totalAmount,
        string $description,
        ?int $ownerId = null,
        ?int $hotelId = null,
        ?int $outletId = null
    ): float {
        $quote = self::quoteBurn($user, $totalAmount);
        if ($points <= 0) {
            return 0.0;
        }
        if ($points > $quote['available_points']) {
            throw new \InvalidArgumentException('Not enough loyalty points available.');
        }
        if ($points > $quote['max_burnable_points']) {
            throw new \InvalidArgumentException(
                'Loyalty burn is capped at ' . self::burnCapPercent() . '% of the booking total (max ' . $quote['max_burnable_points'] . ' points).'
            );
        }

        $this->redeemPoints($user, $points, $description, $ownerId, $hotelId, $outletId);

        return round($points * self::pointValueRs(), 2);
    }

    /**
     * A4: earn on a completed stay. Awards 1 point per earn-rate rupees
     * of the amount actually paid, once per booking (loyalty_awarded_at
     * stamp). Called by the `loyalty:award-completed-stays` command for
     * bookings that reached CHECKOUT; there is no front-desk hook in
     * marketplace scope, so the command is the award path.
     */
    public function awardForCompletedBooking(\App\Models\Booking $booking): ?LoyaltyPointHistory
    {
        if ((int) $booking->status !== \App\Constants\Status::BOOKING_CHECKOUT) {
            return null;
        }
        if ($booking->loyalty_awarded_at) {
            return null;
        }
        $user = $booking->user_id ? User::find($booking->user_id) : null;
        $paid = (float) ($booking->paid_amount ?: 0);
        if (!$user || $paid <= 0) {
            return null;
        }

        $history = $this->award(
            $user,
            $paid,
            'Stay completed — booking ' . ($booking->booking_number ?? ('#' . $booking->id)),
            null,
            $booking->owner_id ?: null,
            $booking->hotel_id ?: null,
            $booking->outlet_id ?: null
        );

        if ($history) {
            $booking->update(['loyalty_awarded_at' => now()]);
        }

        return $history;
    }

    // Group 7: the ONE tier scale for the whole app. userInfo (FA-173) and
    // the loyalty screen (FA-449) both read it from here; no second scale
    // may be hardcoded anywhere else. R&D default thresholds, the user has
    // not confirmed them yet (see group7 run log).
    const TIERS = [
        ['name' => 'bronze', 'min' => 0],
        ['name' => 'silver', 'min' => 1000],
        ['name' => 'gold', 'min' => 5000],
        ['name' => 'platinum', 'min' => 10000],
    ];

    public static function tierFor(int $points): array
    {
        $tier = 'bronze';
        $next = 'silver';
        $toNext = 1000 - $points;
        foreach (self::TIERS as $i => $t) {
            if ($points >= $t['min']) {
                $tier = $t['name'];
                $next = self::TIERS[$i + 1]['name'] ?? 'max';
                $toNext = isset(self::TIERS[$i + 1]) ? self::TIERS[$i + 1]['min'] - $points : 0;
            }
        }
        return ['tier' => $tier, 'next_tier' => $next, 'points_to_next_tier' => max(0, $toNext)];
    }

    // Unique voucher code printed on the redemption: the fulfilment
    // artefact the guest shows at the property.
    public static function generateRedemptionCode(): string
    {
        do {
            $code = 'PG-' . Str::upper(Str::random(8));
        } while (LoyaltyRedemption::where('code', $code)->exists());
        return $code;
    }

    // Spend points: one consistent moment (redeem time, FA-377). Decrements
    // BOTH the spendable and the lifetime balance and writes the 'redeemed'
    // history row, so the ledger and the columns never disagree. Call inside
    // the caller's transaction.
    public function redeemPoints(
        User $user,
        int $points,
        string $description,
        ?int $ownerId = null,
        ?int $hotelId = null,
        ?int $outletId = null
    ): LoyaltyPointHistory {
        $payload = [
            'user_id' => $user->id,
            'points' => -1 * $points,
            'type' => 'redeemed',
            'description' => $description,
            'expires_at' => null,
        ];
        foreach (['owner_id' => $ownerId, 'hotel_id' => $hotelId, 'outlet_id' => $outletId] as $col => $val) {
            if ($val && Schema::hasColumn('loyalty_point_histories', $col)) {
                $payload[$col] = $val;
            }
        }
        $history = LoyaltyPointHistory::create($payload);

        User::where('id', $user->id)->update([
            'loyalty_points' => DB::raw('GREATEST(COALESCE(loyalty_points, 0) - ' . $points . ', 0)'),
            'available_loyalty_points' => DB::raw('GREATEST(COALESCE(available_loyalty_points, 0) - ' . $points . ', 0)'),
        ]);

        return $history;
    }

    // Cancel a pending redemption: give both balances back and write the
    // compensating history row. New-flow rows only (code set); legacy rows
    // never touched the lifetime balance or the ledger, so the caller
    // refunds their available points the old way.
    public function refundRedemption(LoyaltyRedemption $redemption): void
    {
        LoyaltyPointHistory::create([
            'user_id' => $redemption->user_id,
            'points' => (int) $redemption->points_used,
            'type' => 'refunded',
            'description' => 'Redemption #' . $redemption->id . ' cancelled, points refunded',
            'expires_at' => null,
            'owner_id' => $redemption->owner_id,
            'hotel_id' => $redemption->hotel_id,
            'outlet_id' => $redemption->outlet_id,
        ]);

        User::where('id', $redemption->user_id)->update([
            'loyalty_points' => DB::raw('COALESCE(loyalty_points, 0) + ' . (int) $redemption->points_used),
            'available_loyalty_points' => DB::raw('COALESCE(available_loyalty_points, 0) + ' . (int) $redemption->points_used),
        ]);
    }

    // Fulfil a pending redemption. New-flow rows (code set) already settled
    // at redeem time, so fulfilment only stamps the record. Legacy rows
    // (no code) settle here the old way: history row + lifetime decrement.
    // Call inside the caller's transaction.
    public function fulfillRedemption(LoyaltyRedemption $redemption, ?string $note = null): void
    {
        $update = ['status' => 'fulfilled'];
        if (Schema::hasColumn('loyalty_redemptions', 'fulfilled_at')) {
            $update['fulfilled_at'] = now();
        }
        if (Schema::hasColumn('loyalty_redemptions', 'fulfillment_note') && $note) {
            $update['fulfillment_note'] = $note;
        }
        $redemption->update($update);

        if ($redemption->code) {
            return;
        }

        $payload = [
            'user_id' => $redemption->user_id,
            'points' => -1 * (int) $redemption->points_used,
            'type' => 'redeemed',
            'description' => 'Reward redemption #' . $redemption->id . ' fulfilled',
            'expires_at' => null,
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
    }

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

        $points = (int) floor($amount / self::earnRate());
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
                'expires_at' => $expiresAt ?: now()->addMonths(self::validityMonths()),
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

    // Group 7: the ONE loyalty-tracking aggregation, shared by the owner API
    // report and the web panel report. Rows come from the loyalty tables
    // (earned / redeemed / expired per guest); booking stats are attached
    // only as supplementary columns. Guests with no loyalty history are
    // not loyalty guests and do not appear.
    public static function loyalGuestsReport(int $ownerId, int $perPage)
    {
        $hist = DB::table('loyalty_point_histories')
            ->selectRaw('user_id,
                SUM(CASE WHEN type = "earned" THEN points ELSE 0 END) as points_earned,
                SUM(CASE WHEN type = "redeemed" THEN -points ELSE 0 END) as points_redeemed,
                SUM(CASE WHEN type = "expired" THEN -points ELSE 0 END) as points_expired')
            ->where('owner_id', $ownerId)
            ->groupBy('user_id');

        $book = DB::table('bookings')
            ->selectRaw('user_id, COUNT(*) as booking_count,
                COALESCE(SUM(waived_off_amount), 0) as total_waived,
                COALESCE(SUM(paid_amount), 0) as lifetime_value,
                MAX(created_at) as last_booking')
            ->where('owner_id', $ownerId)
            ->whereNotNull('user_id')
            ->groupBy('user_id');

        return DB::table('users as u')
            ->joinSub($hist, 'h', 'h.user_id', '=', 'u.id')
            ->leftJoinSub($book, 'b', 'b.user_id', '=', 'u.id')
            ->selectRaw('u.id as user_id, u.firstname, u.lastname, u.email,
                COALESCE(u.loyalty_points, 0) as total_points,
                COALESCE(u.available_loyalty_points, 0) as points_outstanding,
                h.points_earned, h.points_redeemed, h.points_expired,
                COALESCE(b.booking_count, 0) as booking_count,
                COALESCE(b.total_waived, 0) as total_waived,
                COALESCE(b.lifetime_value, 0) as lifetime_value,
                b.last_booking')
            ->orderByDesc('h.points_earned')
            ->paginate($perPage);
    }

    public static function loyaltyInsights(int $ownerId): array
    {
        $tot = DB::table('loyalty_point_histories')->where('owner_id', $ownerId)
            ->selectRaw('COUNT(DISTINCT user_id) as total_loyal_guests,
                COALESCE(SUM(CASE WHEN type = "earned" THEN points ELSE 0 END), 0) as total_points_earned,
                COALESCE(SUM(CASE WHEN type = "redeemed" THEN -points ELSE 0 END), 0) as total_points_redeemed,
                COALESCE(SUM(CASE WHEN type = "expired" THEN -points ELSE 0 END), 0) as total_points_expired')
            ->first();

        $memberIds = DB::table('loyalty_point_histories')->where('owner_id', $ownerId)->select('user_id');

        $outstanding = (int) DB::table('users')->whereIn('id', $memberIds)->sum('available_loyalty_points');

        $book = DB::table('bookings')->where('owner_id', $ownerId)->whereNotNull('user_id')
            ->whereIn('user_id', $memberIds)
            ->selectRaw('COUNT(*) as total_repeat_bookings, COALESCE(SUM(waived_off_amount), 0) as total_loyalty_waivers')
            ->first();

        return [
            'total_loyal_guests' => (int) ($tot->total_loyal_guests ?? 0),
            'total_points_earned' => (int) ($tot->total_points_earned ?? 0),
            'total_points_redeemed' => (int) ($tot->total_points_redeemed ?? 0),
            'total_points_expired' => (int) ($tot->total_points_expired ?? 0),
            'total_points_outstanding' => $outstanding,
            'total_repeat_bookings' => (int) ($book->total_repeat_bookings ?? 0),
            'total_loyalty_waivers' => (float) ($book->total_loyalty_waivers ?? 0),
        ];
    }
}
