<?php

namespace App\Services;

use App\Models\BookingHold;
use Illuminate\Support\Facades\Schema;

/**
 * C12 — auto-release of blocked rooms past cut-off.
 *
 * A room is "blocked" while an inventory hold (BookingHold) is active.
 * A hold releases when (a) its expires_at passes (hold TTL, default
 * 30 minutes from config) or (b) the day's cut-off time passes without
 * the hold turning into a confirmed booking. Released holds never
 * delete anything: the hold row is kept with status RELEASED so the
 * desk can see what was released and when.
 */
class BlockedRoomService
{
    public static function releaseExpired(): array
    {
        if (!Schema::hasTable('booking_holds')) {
            return ['released' => 0, 'holds' => []];
        }

        $ttlMinutes = (int) config('pixelgo_competitor.blocked_rooms.hold_ttl_minutes', 30);
        $cutoff = config('pixelgo_competitor.blocked_rooms.cutoff_time', '18:00');

        $expired = BookingHold::where('status', BookingHold::STATUS_ACTIVE)
            ->where(function ($q) use ($ttlMinutes, $cutoff) {
                $q->where('expires_at', '<=', now())
                    ->orWhere(function ($q2) use ($cutoff) {
                        // Same-day hold still unconfirmed past cut-off.
                        $q2->whereDate('check_in', '<=', now()->toDateString())
                            ->whereRaw("TIME(?) > ?", [now()->format('H:i:s'), $cutoff]);
                    });
            })
            ->get();

        $released = [];
        foreach ($expired as $hold) {
            $hold->status = BookingHold::STATUS_RELEASED;
            $hold->save();
            $released[] = [
                'hold_id' => $hold->id,
                'hotel_id' => $hold->hotel_id,
                'room_type_id' => $hold->room_type_id,
                'check_in' => $hold->check_in?->toDateString(),
                'rooms' => $hold->rooms,
            ];
        }

        return ['released' => count($released), 'holds' => $released];
    }
}
