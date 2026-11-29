<?php

namespace App\Services;

use App\Models\EventBooking;
use App\Models\EventVenue;
use Carbon\Carbon;

/*
 * A2: banquet slot-conflict engine. One place owns the rule so the
 * availability check and the booking path can never disagree:
 * an event occupies its slot plus the cleanup buffer on both sides.
 * A double-booking attempt is rejected with the conflicting slot and
 * the next free date offered.
 */
class BanquetAvailabilityService
{
    public function bufferMinutes(): int
    {
        return (int) config('marketplace.dining.banquet_buffer_minutes', 60);
    }

    /**
     * Active bookings that collide with [start, end] on one date,
     * after expanding both sides by the cleanup buffer.
     */
    public function conflictsFor(int $venueId, string $date, string $startTime, string $endTime)
    {
        $buffer = $this->bufferMinutes();
        $start = Carbon::parse($startTime)->subMinutes($buffer)->format('H:i:s');
        $end = Carbon::parse($endTime)->addMinutes($buffer)->format('H:i:s');

        return EventBooking::where('venue_id', $venueId)
            ->where('event_date', $date)
            ->whereIn('status', ['confirmed', 'paid', 'approved', 'pending'])
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_time', [$start, $end])
                    ->orWhereBetween('end_time', [$start, $end])
                    ->orWhere(function ($sub) use ($start, $end) {
                        $sub->where('start_time', '<=', $start)->where('end_time', '>=', $end);
                    });
            })
            ->orderBy('start_time')
            ->get();
    }

    /** True when any active booking occupies the venue at all that day. */
    public function isDateOccupied(int $venueId, string $date): bool
    {
        return EventBooking::where('venue_id', $venueId)
            ->where('event_date', $date)
            ->whereIn('status', ['confirmed', 'paid', 'approved', 'pending'])
            ->exists();
    }

    /**
     * First date on/after $fromDate (up to 60 days out) with no active
     * banquet booking, or null when none was found. This is the
     * alternative date offered when a double-booking is rejected.
     */
    public function nextAvailableDate(int $venueId, string $fromDate): ?string
    {
        $day = Carbon::parse($fromDate);
        for ($i = 0; $i < 60; $i++) {
            $candidate = $day->copy()->addDays($i)->toDateString();
            if (!$this->isDateOccupied($venueId, $candidate)) {
                return $candidate;
            }
        }
        return null;
    }

    /** Human-readable slot list for a day, e.g. "10:00 AM - 01:00 PM". */
    public function takenSlotsLabel($bookings): string
    {
        return $bookings->map(function ($b) {
            return Carbon::parse($b->start_time)->format('h:i A') . ' - ' . Carbon::parse($b->end_time)->format('h:i A');
        })->implode(', ');
    }
}
