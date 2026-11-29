<?php

namespace App\Services\Booking;

use App\Models\Restaurant\RestaurantTable;
use App\Models\Restaurant\RestaurantTableReservation;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Transactional restaurant table reservation service.
 * Fixes the table_id = null slot-locking bug by locking candidate outlet
 * tables and deterministically assigning an available table_id.
 */
class RestaurantReservationService
{
    public const HOLD_MINUTES = 15;

    public function reserveSlot(
        int $ownerId,
        ?int $outletId,
        ?int $requestedTableId,
        string $date,
        string $startTime,
        string $endTime,
        int $partySize,
        array $guestData
    ): RestaurantTableReservation {
        if ($endTime <= $startTime) {
            throw new InvalidArgumentException('End time must be after start time.');
        }

        if ($partySize < 1) {
            throw new InvalidArgumentException('Party size must be at least 1.');
        }

        return DB::transaction(function () use ($ownerId, $outletId, $requestedTableId, $date, $startTime, $endTime, $partySize, $guestData) {
            $tablesQuery = RestaurantTable::query()
                ->where(function ($q) use ($ownerId) {
                    $q->where('owner_id', $ownerId)->orWhere('vendor_id', $ownerId);
                })
                ->where('capacity', '>=', $partySize);

            if ($outletId) {
                $tablesQuery->where('outlet_id', $outletId);
            }

            if ($requestedTableId !== null && $requestedTableId > 0) {
                $tablesQuery->where('id', $requestedTableId);
            } else {
                $tablesQuery->orderBy('capacity')->orderBy('id');
            }

            $candidateTables = $tablesQuery->lockForUpdate()->get();
            if ($candidateTables->isEmpty()) {
                throw new InvalidArgumentException('No matching table with sufficient capacity is available at this outlet.');
            }

            $candidateIds = $candidateTables->pluck('id')->all();

            $conflictingTableIds = RestaurantTableReservation::whereIn('table_id', $candidateIds)
                ->whereDate('reservation_date', $date)
                ->where('status', '!=', RestaurantTableReservation::STATUS_CANCELLED)
                ->where(function ($q) {
                    $q->where('status', '!=', RestaurantTableReservation::STATUS_PENDING)
                        ->orWhereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->lockForUpdate()
                ->pluck('table_id')
                ->all();

            $availableTable = $candidateTables->first(fn ($t) => !in_array($t->id, $conflictingTableIds, true));
            if (!$availableTable) {
                throw new InvalidArgumentException('No tables are available for the selected time slot.');
            }

            return RestaurantTableReservation::create([
                'owner_id'         => $ownerId,
                'outlet_id'        => $outletId,
                'table_id'         => $availableTable->id,
                'user_id'          => $guestData['user_id'] ?? null,
                'guest_name'       => $guestData['guest_name'] ?? 'Guest',
                'guest_phone'      => $guestData['guest_phone'] ?? null,
                'party_size'       => $partySize,
                'reservation_date' => $date,
                'start_time'       => $startTime,
                'end_time'         => $endTime,
                'status'           => $guestData['status'] ?? RestaurantTableReservation::STATUS_PENDING,
                'expires_at'       => ($guestData['status'] ?? RestaurantTableReservation::STATUS_PENDING) === RestaurantTableReservation::STATUS_PENDING
                    ? now()->addMinutes(self::HOLD_MINUTES)
                    : null,
                'notes'            => $guestData['notes'] ?? null,
            ]);
        });
    }

    public function cancelReservation(int $ownerId, int $reservationId): RestaurantTableReservation
    {
        return DB::transaction(function () use ($ownerId, $reservationId) {
            $reservation = RestaurantTableReservation::where('owner_id', $ownerId)
                ->where('id', $reservationId)
                ->lockForUpdate()
                ->firstOrFail();

            $reservation->status     = RestaurantTableReservation::STATUS_CANCELLED;
            $reservation->expires_at = null;
            $reservation->save();

            return $reservation;
        });
    }
}
