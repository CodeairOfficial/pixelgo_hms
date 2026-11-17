<?php

namespace App\Services;

use App\Constants\Status;
use App\Models\Booking;
use App\Models\OfflineSyncLog;
use Illuminate\Support\Facades\Schema;

/**
 * C1 — server side of the offline outbox.
 *
 * Conflict rules (the client enqueues, the server decides):
 *  - Every outbox item carries an idempotency_key. A replayed key returns
 *    the original result ("duplicate") and never re-applies the write.
 *  - Check-in is a state machine: a booking whose keys are already given
 *    (or that already checked out) is a 409 conflict with the server state,
 *    never a second check-in.
 *  - Check-out is a state machine: an already checked-out booking is a
 *    409 conflict; a booking with an outstanding balance still refuses
 *    with 422, same as the online path.
 *  - Billing (payment) replays are duplicates by key; a payment larger
 *    than the remaining due is a 409 conflict.
 *  - Housekeeping / room status use last-write-wins by server timestamp.
 */
class OfflineSyncService
{
    public static function enabled(): bool
    {
        return Schema::hasTable('offline_sync_logs');
    }

    /** Returns the prior log row for this key, or null. */
    public static function priorResult(int $ownerId, string $key): ?OfflineSyncLog
    {
        if (!static::enabled() || $key === '') {
            return null;
        }

        return OfflineSyncLog::where('owner_id', $ownerId)
            ->where('idempotency_key', $key)
            ->first();
    }

    public static function record(int $ownerId, string $key, string $type, ?string $endpoint, array $payload, string $result, ?string $serverState = null): void
    {
        if (!static::enabled() || $key === '') {
            return;
        }

        OfflineSyncLog::updateOrCreate(
            ['owner_id' => $ownerId, 'idempotency_key' => $key],
            [
                'action_type' => $type,
                'endpoint' => $endpoint,
                'payload' => json_encode($payload),
                'result' => $result,
                'server_state' => $serverState,
            ]
        );
    }

    /** Check-in guard. Returns an error string, or null when it may proceed. */
    public static function checkinConflict(Booking $booking): ?string
    {
        if ($booking->status === Status::BOOKING_CHECKOUT) {
            return 'Booking is already checked out (server state: checked_out).';
        }
        if ((int) $booking->key_status === Status::ENABLE) {
            return 'Keys were already handed over (server state: checked_in).';
        }

        return null;
    }

    /** Check-out guard. Returns an error string, or null when it may proceed. */
    public static function checkoutConflict(Booking $booking): ?string
    {
        if ($booking->status === Status::BOOKING_CHECKOUT) {
            return 'Booking is already checked out (server state: checked_out).';
        }
        if ($booking->status !== Status::BOOKING_ACTIVE) {
            return 'Booking is not active (server state: ' . $booking->status . ').';
        }

        return null;
    }

    public static function conflictResponse(string $message, array $serverState = []): array
    {
        return [
            'status' => 'error',
            'remark' => 'sync_conflict',
            'message' => [$message],
            'data' => ['server_state' => $serverState],
        ];
    }
}
