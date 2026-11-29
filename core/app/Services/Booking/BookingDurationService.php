<?php

namespace App\Services\Booking;

use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Canonical booking duration & hourly pricing calculator.
 * Enforces Phase 10 rules: minimum 1h, fractional-hour ceiling,
 * overnight rollover, maximum 24h for hourly bookings, and zero/negative rejection.
 */
class BookingDurationService
{
    public const MIN_HOURLY_HOURS = 1;
    public const MAX_HOURLY_HOURS = 24;

    public function calculateHourlyDuration(Carbon $checkIn, Carbon $checkOut): int
    {
        $minutes = $checkIn->diffInMinutes($checkOut, false);
        if ($minutes <= 0) {
            throw new InvalidArgumentException('Check-out time must be strictly after check-in time.');
        }

        $hours = (int) ceil($minutes / 60);
        $hours = max(self::MIN_HOURLY_HOURS, $hours);

        if ($hours > self::MAX_HOURLY_HOURS) {
            throw new InvalidArgumentException('Hourly bookings cannot exceed 24 hours. Please select a daily or multi-day booking.');
        }

        return $hours;
    }

    /**
     * @return array{hours:int,hourly_rate:float,total:float}
     */
    public function calculateHourlyPrice(float $hourlyRate, Carbon $checkIn, Carbon $checkOut): array
    {
        if ($hourlyRate < 0) {
            throw new InvalidArgumentException('Hourly rate cannot be negative.');
        }

        $hours = $this->calculateHourlyDuration($checkIn, $checkOut);
        return [
            'hours'       => $hours,
            'hourly_rate' => round($hourlyRate, 2),
            'total'       => round($hourlyRate * $hours, 2),
        ];
    }

    public function datesOverlap(Carbon $startA, Carbon $endA, Carbon $startB, Carbon $endB): bool
    {
        return $startA->lt($endB) && $endA->gt($startB);
    }
}
