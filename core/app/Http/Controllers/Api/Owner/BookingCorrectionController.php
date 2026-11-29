<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingCorrection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * C4 — guest date change without cancel-and-rebook, plus permissioned
 * post-checkout and back-date corrections, all with a full audit trail.
 *
 * Permission: these routes live inside the `owner.api` group, which
 * admits main-owner tokens only (staff tokens are rejected there), so a
 * correction can only be made by the property owner. Every correction
 * writes BOTH a BookingCorrection row AND a BookingActionHistory entry,
 * so the trail is visible in the booking timeline as well as the
 * corrections list. Nothing here deletes history.
 */
class BookingCorrectionController extends Controller
{
    /**
     * POST /api/owner/bookings/{id}/change-dates
     * Move a guest's dates without cancelling and rebooking. Booked-room
     * nights shift by the same delta so the folio stays consistent.
     */
    public function changeDates(Request $request, $id)
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'reason' => 'required|string|max:500',
        ]);

        $booking = Booking::currentOwner()->findOrFail($id);

        if ($booking->status === Status::BOOKING_CANCELED) {
            return responseError('validation_error', ['Cancelled bookings cannot change dates']);
        }

        // Phase 10 G4 (row 394): a locked night-audit date refuses changes.
        if (\App\Models\NightAuditLock::isLocked($booking->owner_id, $booking->hotel_id, (string) $booking->check_in, (string) $booking->check_out)) {
            $dates = \App\Models\NightAuditLock::lockedDates($booking->owner_id, $booking->hotel_id, (string) $booking->check_in, (string) $booking->check_out);
            return responseError('validation_error', ['Night audit is locked for ' . implode(', ', $dates) . '. Unlock the audit date before changing these dates.']);
        }

        return DB::transaction(function () use ($request, $booking) {
            $old = ['check_in' => $booking->check_in, 'check_out' => $booking->check_out];
            $oldIn = \Carbon\Carbon::parse($booking->check_in);
            $newIn = \Carbon\Carbon::parse($request->check_in);
            // Signed delta: positive when the stay moves later.
            $deltaDays = (int) $oldIn->diffInDays($newIn, false);

            // Shift each booked night by the same delta; nights that fall
            // outside the new range are dropped, missing nights are not
            // invented — the desk re-prices from the new dates.
            $booking->activeBookedRooms()->get()->each(function (BookedRoom $room) use ($deltaDays, $request) {
                $newDate = \Carbon\Carbon::parse($room->booked_for)->addDays($deltaDays);
                if ($newDate->lt($request->check_in) || $newDate->gte($request->check_out)) {
                    $room->status = Status::ROOM_CANCELED;
                } else {
                    $room->booked_for = $newDate->toDateString();
                }
                $room->save();
            });

            $booking->check_in = $request->check_in;
            $booking->check_out = $request->check_out;
            $booking->save();

            $this->record($booking, 'date_change', $old, [
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
            ], $request->reason);

            return responseSuccess('success', ['Booking dates changed without rebooking'], [
                'booking' => $booking->fresh(),
            ]);
        });
    }

    /**
     * POST /api/owner/bookings/{id}/correct
     * Post-checkout or back-date correction. The booking may already be
     * checked out; the correction is recorded, never silently applied.
     * `field` is limited to dates and notes — money fields are never
     * corrected here (they go through the refund / extra-charge flows).
     */
    public function correct(Request $request, $id)
    {
        $request->validate([
            'correction_type' => 'required|in:post_checkout,back_date',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date|after:check_in',
            'reservation_notes' => 'nullable|string',
            'reason' => 'required|string|max:500',
        ]);

        $booking = Booking::currentOwner()->findOrFail($id);

        // Phase 10 G4 (row 394): a locked night-audit date refuses corrections.
        $lockFrom = (string) $booking->check_in;
        $lockTo = $request->filled('check_out') ? (string) $request->check_out : (string) $booking->check_out;
        if (\App\Models\NightAuditLock::isLocked($booking->owner_id, $booking->hotel_id, $lockFrom, $lockTo)) {
            $dates = \App\Models\NightAuditLock::lockedDates($booking->owner_id, $booking->hotel_id, $lockFrom, $lockTo);
            return responseError('validation_error', ['Night audit is locked for ' . implode(', ', $dates) . '. Unlock the audit date before correcting this booking.']);
        }

        return DB::transaction(function () use ($request, $booking) {
            $old = [
                'status' => $booking->status,
                'check_in' => $booking->check_in,
                'check_out' => $booking->check_out,
                'reservation_notes' => $booking->reservation_notes,
            ];
            $new = $old;

            if ($request->filled('check_in')) {
                $new['check_in'] = $request->check_in;
                $booking->check_in = $request->check_in;
            }
            if ($request->filled('check_out')) {
                $new['check_out'] = $request->check_out;
                $booking->check_out = $request->check_out;
            }
            if ($request->has('reservation_notes')) {
                $new['reservation_notes'] = $request->reservation_notes;
                $booking->reservation_notes = $request->reservation_notes;
            }
            $booking->save();

            $this->record($booking, $request->correction_type, $old, $new, $request->reason);

            return responseSuccess('success', ['Correction recorded with audit trail'], [
                'booking' => $booking->fresh(),
            ]);
        });
    }

    /** GET /api/owner/bookings/{id}/corrections — the full audit trail. */
    public function history($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        $corrections = BookingCorrection::where('booking_id', $booking->id)
            ->orderByDesc('id')
            ->paginate(getPaginate());

        return responseSuccess('corrections', ['Correction history fetched'], [
            'booking_number' => $booking->booking_number,
            'corrections' => $corrections,
        ]);
    }

    private function record(Booking $booking, string $type, array $old, array $new, string $reason): void
    {
        $owner = auth('sanctum')->user();

        BookingCorrection::create([
            'owner_id' => $booking->owner_id,
            'booking_id' => $booking->id,
            'correction_type' => $type,
            'old_value' => json_encode($old),
            'new_value' => json_encode($new),
            'reason' => $reason,
            'corrected_by' => $owner?->id,
            'corrected_by_role' => 'owner',
        ]);

        $booking->createActionHistory(
            'correction_' . $type,
            $type . ': ' . json_encode($old) . ' -> ' . json_encode($new) . ' | Reason: ' . $reason
        );
    }
}
