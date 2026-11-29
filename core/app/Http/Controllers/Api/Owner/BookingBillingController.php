<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingBillSplit;
use App\Models\BookingInstalment;
use App\Models\FolioEntry;
use App\Models\RoomType;
use App\Models\ServicePrepayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Phase 10 G2 — billing completions (competitor rows 836, 1134, 785,
 * 794, 1132).
 *
 * - split: move booked rooms to a new booking when a guest changes room
 *   or upgrades (row 836). Money is pro-rated by fare; the paid amount
 *   stays on the original booking and the split is recorded in the
 *   action history of both bookings, never silently.
 * - split-bill: one bill across several payers (row 1134).
 * - instalments: a deposit paid in monthly parts (row 785); the
 *   schedule must add up to the amount still due.
 * - long-stay-bill: monthly folio postings for a monthly booking
 *   (row 794), priced from the room type's monthly price.
 * - service-prepayments: prepayments for services such as spa
 *   treatments (row 1132).
 */
class BookingBillingController extends Controller
{
    /** POST /api/owner/bookings/{id}/split — split booked rooms into a new booking. */
    public function split(Request $request, $id)
    {
        $request->validate([
            'booked_room_ids' => 'required|array|min:1',
            'booked_room_ids.*' => 'integer|exists:booked_rooms,id',
        ]);

        $booking = Booking::currentOwner()->findOrFail($id);
        if ($booking->status === Status::BOOKING_CANCELED) {
            return responseError('validation_error', ['Cancelled bookings cannot be split']);
        }

        $rooms = $booking->activeBookedRooms()->whereIn('id', $request->booked_room_ids)->get();
        if ($rooms->count() !== count($request->booked_room_ids)) {
            return responseError('validation_error', ['Some rooms are not active booked rooms of this booking']);
        }
        if ($rooms->count() >= $booking->activeBookedRooms()->count()) {
            return responseError('validation_error', ['At least one room must stay on the original booking']);
        }

        $movedFare = (float) $rooms->sum('fare');
        $totalFare = (float) $booking->activeBookedRooms()->sum('fare');
        $share = $totalFare > 0 ? $movedFare / $totalFare : 0;

        $newBooking = DB::transaction(function () use ($booking, $rooms, $movedFare, $share) {
            $suffix = Booking::where('booking_number', 'like', $booking->booking_number . '-S%')->count() + 1;
            $copy = $booking->replicate([
                'booking_number', 'booking_daily_price', 'tax_charge', 'paid_amount',
                'checked_in_at', 'checked_out_at', 'idempotency_key',
            ]);
            $copy->booking_number = $booking->booking_number . '-S' . $suffix;
            $copy->booking_daily_price = round($movedFare, 2);
            $copy->tax_charge = round((float) $booking->tax_charge * $share, 2);
            $copy->service_cost = round((float) $booking->service_cost * $share, 2);
            $copy->extra_charge = 0;
            $copy->paid_amount = 0;
            $copy->status = $booking->status;
            $copy->save();

            foreach ($rooms as $room) {
                $room->booking_id = $copy->id;
                $room->save();
            }

            $booking->booking_daily_price = round((float) $booking->booking_daily_price - $movedFare, 2);
            $booking->tax_charge = round((float) $booking->tax_charge * (1 - $share), 2);
            $booking->service_cost = round((float) $booking->service_cost * (1 - $share), 2);
            $booking->save();

            $booking->createActionHistory('booking_split', 'Split ' . $rooms->count() . ' room(s) to ' . $copy->booking_number);
            $copy->createActionHistory('booking_split_from', 'Split from ' . $booking->booking_number);

            return $copy;
        });

        return responseSuccess('booking_split', ['Booking split'], [
            'original_booking' => $booking->fresh(),
            'new_booking' => $newBooking->fresh(),
        ]);
    }

    /** POST /api/owner/bookings/{id}/split-bill — split the bill across payers. */
    public function storeSplitBill(Request $request, $id)
    {
        $request->validate([
            'splits' => 'required|array|min:1',
            'splits.*.payer_name' => 'required|string|max:255',
            'splits.*.amount' => 'required|numeric|min:0.01',
            'splits.*.method' => 'nullable|string|max:50',
            'splits.*.reference' => 'nullable|string|max:100',
        ]);

        $booking = Booking::currentOwner()->findOrFail($id);
        $owner = auth('sanctum')->user();

        $total = round(array_sum(array_column($request->splits, 'amount')), 2);
        $alreadySplit = (float) BookingBillSplit::where('booking_id', $booking->id)->sum('amount');
        if ($total + $alreadySplit > (float) $booking->due_amount + 0.01) {
            return responseError('validation_error', [
                'Split total ' . ($total + $alreadySplit) . ' exceeds the amount due ' . $booking->due_amount,
            ]);
        }

        $created = [];
        foreach ($request->splits as $split) {
            $created[] = BookingBillSplit::create([
                'booking_id' => $booking->id,
                'owner_id' => $owner->id,
                'payer_name' => $split['payer_name'],
                'amount' => $split['amount'],
                'method' => $split['method'] ?? null,
                'reference' => $split['reference'] ?? null,
            ]);
        }

        return responseSuccess('bill_split_created', ['Bill split created'], ['splits' => $created]);
    }

    /** GET /api/owner/bookings/{id}/split-bill */
    public function splitBill($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        $splits = BookingBillSplit::where('booking_id', $booking->id)->orderBy('id')->get();

        return responseSuccess('bill_split', ['Bill split fetched'], [
            'booking_number' => $booking->booking_number,
            'due_amount' => (float) $booking->due_amount,
            'splits' => $splits,
            'split_total' => round((float) $splits->sum('amount'), 2),
            'split_paid' => round((float) $splits->where('status', 'paid')->sum('amount'), 2),
        ]);
    }

    /** POST /api/owner/bookings/{id}/split-bill/{splitId}/pay */
    public function paySplitBill(Request $request, $id, $splitId)
    {
        $request->validate(['reference' => 'nullable|string|max:100']);
        $booking = Booking::currentOwner()->findOrFail($id);
        $split = BookingBillSplit::where('booking_id', $booking->id)->findOrFail($splitId);
        if ($split->status === 'paid') {
            return responseError('validation_error', ['This split is already paid']);
        }
        $split->status = 'paid';
        $split->paid_at = now();
        $split->reference = $request->reference ?? $split->reference;
        $split->save();

        return responseSuccess('success', ['Split marked paid'], ['split' => $split]);
    }

    /** POST /api/owner/bookings/{id}/instalments — deposit paid in monthly parts. */
    public function storeInstalments(Request $request, $id)
    {
        $request->validate([
            'instalments' => 'required|array|min:1',
            'instalments.*.amount' => 'required|numeric|min:0.01',
            'instalments.*.due_date' => 'required|date',
        ]);

        $booking = Booking::currentOwner()->findOrFail($id);
        if (BookingInstalment::where('booking_id', $booking->id)->exists()) {
            return responseError('validation_error', ['An instalment schedule already exists for this booking']);
        }

        $total = round(array_sum(array_column($request->instalments, 'amount')), 2);
        if (abs($total - (float) $booking->due_amount) > 0.01) {
            return responseError('validation_error', [
                'Instalments total ' . $total . ' must equal the amount due ' . $booking->due_amount,
            ]);
        }

        $owner = auth('sanctum')->user();
        $created = [];
        foreach ($request->instalments as $i => $row) {
            $created[] = BookingInstalment::create([
                'booking_id' => $booking->id,
                'owner_id' => $owner->id,
                'instalment_no' => $i + 1,
                'amount' => $row['amount'],
                'due_date' => $row['due_date'],
            ]);
        }

        return responseSuccess('instalments_created', ['Instalment schedule created'], ['instalments' => $created]);
    }

    /** GET /api/owner/bookings/{id}/instalments */
    public function instalments($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        $rows = BookingInstalment::where('booking_id', $booking->id)->orderBy('instalment_no')->get();

        return responseSuccess('instalments', ['Instalments fetched'], [
            'booking_number' => $booking->booking_number,
            'due_amount' => (float) $booking->due_amount,
            'instalments' => $rows,
        ]);
    }

    /** POST /api/owner/bookings/{id}/instalments/{instalmentId}/pay */
    public function payInstalment(Request $request, $id, $instalmentId)
    {
        $request->validate(['payment_reference' => 'nullable|string|max:100']);
        $booking = Booking::currentOwner()->findOrFail($id);
        $row = BookingInstalment::where('booking_id', $booking->id)->findOrFail($instalmentId);
        if ($row->status === 'paid') {
            return responseError('validation_error', ['This instalment is already paid']);
        }
        $row->status = 'paid';
        $row->paid_at = now();
        $row->payment_reference = $request->payment_reference;
        $row->save();
        $booking->paid_amount = (float) $booking->paid_amount + (float) $row->amount;
        $booking->save();

        return responseSuccess('success', ['Instalment marked paid'], ['instalment' => $row]);
    }

    /**
     * POST /api/owner/bookings/{id}/long-stay-bill — monthly folio
     * postings for a monthly booking (row 794). One room_charge entry
     * per month, priced from the room type's monthly price (falling back
     * to 30x the daily price when no monthly price is set).
     */
    public function longStayBill(Request $request, $id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        $months = (int) ($booking->duration_months ?? 0);
        if ($booking->booking_type !== 'monthly' && $months <= 0) {
            return responseError('validation_error', ['Long-stay billing needs a monthly booking']);
        }
        $months = max($months, 1);
        $owner = auth('sanctum')->user();

        $roomTypeId = $booking->activeBookedRooms()->first()?->room_type_id;
        $roomType = $roomTypeId ? RoomType::find($roomTypeId) : null;
        $monthlyRate = $roomType && (float) $roomType->monthly_price > 0
            ? (float) $roomType->monthly_price
            : round((float) $booking->booking_daily_price / max(1, Carbon::parse($booking->check_in)->diffInDays(Carbon::parse($booking->check_out))) * 30, 2);

        $start = Carbon::parse($booking->check_in);
        $created = [];
        for ($m = 0; $m < $months; $m++) {
            $monthStart = $start->copy()->addMonthsNoOverflow($m);
            $exists = FolioEntry::where('booking_id', $booking->id)
                ->where('entry_type', 'room_charge')
                ->where('audit_date', $monthStart->toDateString())
                ->exists();
            if ($exists) {
                continue;
            }
            $created[] = FolioEntry::create([
                'owner_id' => $owner->id,
                'booking_id' => $booking->id,
                'audit_date' => $monthStart->toDateString(),
                'entry_type' => 'room_charge',
                'description' => 'Monthly room charge ' . $monthStart->format('M Y') . ' (' . $booking->booking_number . ')',
                'amount' => $monthlyRate,
                'tax_amount' => 0,
            ]);
        }

        return responseSuccess('long_stay_billed', ['Long-stay bill posted'], [
            'months' => $months,
            'monthly_rate' => $monthlyRate,
            'entries' => $created,
        ]);
    }

    /** POST /api/owner/bookings/{id}/service-prepayments */
    public function storeServicePrepayment(Request $request, $id)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        $booking = Booking::currentOwner()->findOrFail($id);
        $owner = auth('sanctum')->user();

        $row = ServicePrepayment::create([
            'booking_id' => $booking->id,
            'owner_id' => $owner->id,
            'service_name' => $request->service_name,
            'amount' => $request->amount,
            'notes' => $request->notes,
        ]);

        return responseSuccess('service_prepayment_created', ['Service prepayment recorded'], ['prepayment' => $row]);
    }

    /** GET /api/owner/bookings/{id}/service-prepayments */
    public function servicePrepayments($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        $rows = ServicePrepayment::where('booking_id', $booking->id)->orderBy('id')->get();

        return responseSuccess('service_prepayments', ['Service prepayments fetched'], [
            'booking_number' => $booking->booking_number,
            'prepayments' => $rows,
            'total' => round((float) $rows->sum('amount'), 2),
            'paid_total' => round((float) $rows->where('status', 'paid')->sum('amount'), 2),
        ]);
    }

    /** POST /api/owner/bookings/{id}/service-prepayments/{prepaymentId}/pay */
    public function payServicePrepayment($id, $prepaymentId)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        $row = ServicePrepayment::where('booking_id', $booking->id)->findOrFail($prepaymentId);
        if ($row->status !== 'pending') {
            return responseError('validation_error', ['This prepayment is already ' . $row->status]);
        }
        $row->status = 'paid';
        $row->paid_at = now();
        $row->save();

        return responseSuccess('success', ['Service prepayment marked paid'], ['prepayment' => $row]);
    }
}
