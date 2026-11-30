<?php

namespace App\Services\Booking;

use App\Models\ResortBooking;
use App\Models\ResortPackage;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

/**
 * Transactional resort package availability & 15-minute temporary hold service.
 */
class ResortAvailabilityService
{
    public const HOLD_MINUTES = 15;

    /**
     * Check per-night capacity across the full date range [checkIn, checkOut]
     * and execute the booking creation inside a locked transaction.
     */
    public function reserveWithLock(
        int $ownerId,
        int $packageId,
        string $checkInDate,
        ?string $checkOutDate,
        int $requestedGuests,
        callable $createBooking
    ) {
        return DB::transaction(function () use ($ownerId, $packageId, $checkInDate, $checkOutDate, $requestedGuests, $createBooking) {
            $package = ResortPackage::where('owner_id', $ownerId)
                ->where('id', $packageId)
                ->lockForUpdate()
                ->firstOrFail();

            $start = Carbon::parse($checkInDate)->startOfDay();
            $end   = ($package->type === 'overnight' && $checkOutDate)
                ? Carbon::parse($checkOutDate)->startOfDay()
                : $start->copy();

            if ($end->lt($start)) {
                throw new InvalidArgumentException('Check-out date cannot be before check-in date.');
            }

            $maxCapacity = (int) ($package->max_capacity ?? $package->capacity ?? 0);
            if ($maxCapacity > 0) {
                $nights = $end->gt($start)
                    ? CarbonPeriod::create($start, '1 day', $end->copy()->subDay())
                    : [$start];

                $hasExpiresCol = Schema::hasColumn('resort_bookings', 'expires_at');

                $overlapping = ResortBooking::where('resort_package_id', $package->id)
                    ->whereNotIn('status', [ResortBooking::CANCELLED, ResortBooking::REFUNDED, ResortBooking::NO_SHOW])
                    ->where('date', '<=', $end->toDateString())
                    ->whereRaw('COALESCE(checkout_date, date) >= ?', [$start->toDateString()])
                    ->when($hasExpiresCol, function ($q) {
                        $q->where(function ($inner) {
                            $inner->where('status', '!=', ResortBooking::PENDING)
                                ->orWhereNull('expires_at')
                                ->orWhere('expires_at', '>', now());
                        });
                    })
                    ->lockForUpdate()
                    ->get();

                foreach ($nights as $night) {
                    $nightStr = $night->toDateString();
                    $used = 0;
                    foreach ($overlapping as $existing) {
                        $exStart = Carbon::parse($existing->date)->startOfDay();
                        $exEnd   = $existing->checkout_date
                            ? Carbon::parse($existing->checkout_date)->startOfDay()
                            : $exStart->copy();

                        $occupiesNight = $exEnd->gt($exStart)
                            ? ($night->gte($exStart) && $night->lt($exEnd))
                            : $night->equalTo($exStart);

                        if ($occupiesNight) {
                            $used += (int) $existing->total_adults + (int) ($existing->total_kids ?? 0);
                        }
                    }

                    if ($used + $requestedGuests > $maxCapacity) {
                        throw new InvalidArgumentException("Insufficient package capacity on {$nightStr}.");
                    }
                }
            }

            return $createBooking($package);
        });
    }
}
