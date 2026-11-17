<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingActionHistory;
use App\Models\Deposit;
use App\Models\PaymentLog;
use App\Models\UsedExtraService;
use App\Services\OfflineSyncService;
use Illuminate\Support\Carbon;
use PDF;

class ManageBookingController extends Controller
{
    public function handoverKey(Request $request, $id)
    {
        $booking = Booking::currentOwner()->active()->findOrFail($id);

        // C1: offline replay guard — a replayed check-in is a 409 conflict
        // with the server state, never a second check-in.
        $idempotencyKey = (string) $request->input('idempotency_key', '');
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        if ($idempotencyKey !== '') {
            $prior = OfflineSyncService::priorResult($ownerId, $idempotencyKey);
            if ($prior) {
                return responseSuccess('duplicate', ['Check-in already applied under this key'], ['duplicate' => true]);
            }
        }
        if ($conflict = OfflineSyncService::checkinConflict($booking)) {
            return response()->json(OfflineSyncService::conflictResponse($conflict, [
                'booking_id' => $booking->id,
                'status' => $booking->status,
                'key_status' => $booking->key_status,
            ]), 409);
        }

        if ($booking->key_status == Status::ENABLE) {
            return responseError('validation_error', ['Keys have already been given to the guest']);
        }

        if (now()->format('Y-m-d') < $booking->check_in) {
            return responseError('validation_error', ['You can\'t handover keys before the check-in date']);
        }

        if (now()->format('Y-m-d') >= $booking->check_out) {
            return responseError('validation_error', ['You can\'t handover keys after the check-out date']);
        }

        $booking->key_status = Status::ENABLE;
        $booking->checked_in_at = now();
        $booking->save();

        $booking->createActionHistory('key_handover');

        // C8: check-in notification carries the room number.
        app(\App\Services\NotificationService::class)->notifyBooking($booking->fresh(), 'checked_in');

        if ($idempotencyKey !== '') {
            OfflineSyncService::record($ownerId, $idempotencyKey, 'check_in', '/booking/key/handover/' . $id, [], 'applied');
        }

        return responseSuccess('success', ['Key handover successfully']);
    }

    public function mergeBooking(Request $request, $id)
    {
        $parentBooking = Booking::currentOwner()->findOrFail($id);
        $request->merge(['merge_with' => $parentBooking->booking_number]);

        $request->validate([
            'booking_numbers'             => 'required|array',
            'booking_numbers.*'           => 'distinct|exists:bookings,booking_number|different:merge_with',
        ], [
            'booking_numbers.*.distinct' => 'Booking numbers should not be duplicate',
            'booking_numbers.*.different' => 'Booking numbers must be different from the booking number of merging with',
        ]);

        // Check if available to merge
        $check = Booking::currentOwner()->whereIn('booking_number', $request->booking_numbers)->where('status', '!=', 1)->first();

        if ($check) {
            return responseError('validation_error', [$check->booking_number . ' can\'t be merged. Only active bookings are able to merge.']);
        }

        foreach ($request->booking_numbers as $bookingNumber) {
            $booking = Booking::currentOwner()->where('booking_number', $bookingNumber)->first();
            $booking->usedExtraService()->update(['booking_id' => $parentBooking->id]);
            $booking->bookedRooms()->update(['booking_id' => $parentBooking->id]);
            BookingActionHistory::where('booking_id', $booking->id)->delete();
            PaymentLog::where('booking_id', $booking->id)->update(['booking_id' => $parentBooking->id]);
            $keyStatus = $parentBooking->key_status == Status::KEY_GIVEN || $booking->key_status == Status::KEY_GIVEN ? 1 : 0;
            $parentBooking->total_discount   += $booking->total_discount;
            $parentBooking->tax_charge       += $booking->tax_charge;
            $parentBooking->booking_daily_price     += $booking->booking_daily_price;
            $parentBooking->service_cost     += $booking->service_cost;
            $parentBooking->extra_charge     += $booking->extra_charge;
            $parentBooking->extra_charge_subtracted  += $booking->extra_charge_subtracted;
            $parentBooking->paid_amount      += $booking->paid_amount;
            $parentBooking->cancellation_fee += $booking->cancellation_fee;
            $parentBooking->key_status        = $keyStatus;
            $parentBooking->save();
            $booking->delete();
        }

        $lastDateBookedRoom  = $parentBooking->activeBookedRooms()->orderBy('booked_for', 'desc')->first();
        $firstDateBookedRoom = $parentBooking->activeBookedRooms()->orderBy('booked_for', 'asc')->first();

        if ($lastDateBookedRoom) {
            $parentBooking->check_out = Carbon::parse($lastDateBookedRoom->booked_for)->addDay()->format('Y-m-d');
        }

        if ($firstDateBookedRoom) {
            $parentBooking->check_in = $firstDateBookedRoom->booked_for;
        }

        $parentBooking->save();

        $detail = implode(', ', $request->booking_numbers) . ' merged with ' . $parentBooking->booking_number;

        $parentBooking->createActionHistory('merged_booking', $detail);
        return responseSuccess('success', ['Bookings merged successfully']);
    }

    public function paymentView($id)
    {
        $booking           = Booking::currentOwner()->with('bookedRooms', 'payments', 'usedExtraService', 'user', 'guest')->findOrFail($id);
        $totalFare         = $booking->bookedRooms->sum('daily_price');
        $totalTaxCharge    = $booking->bookedRooms->sum('tax_charge');
        $canceledFare      = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('daily_price');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        $returnedPayments  = $booking->payments->where('type', 'BOOKING_PAYMENT_RETURNED');
        $receivedPayments  = $booking->payments->where('type', 'BOOKING_PAYMENT_RECEIVED');
        
        return responseSuccess('success', ['Data fetched successfully'], ['booking' => $booking, 'totalFare' => $totalFare, 'totalTaxCharge' => $totalTaxCharge, 'canceledFare' => $canceledFare, 'canceledTaxCharge' => $canceledTaxCharge, 'returnedPayments' => $returnedPayments, 'receivedPayments' => $receivedPayments]);
    }

    public function payment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|gt:0'
        ]);

        // C1: billing replay guard — same key twice never charges twice.
        $idempotencyKey = (string) $request->input('idempotency_key', '');
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        if ($idempotencyKey !== '') {
            $prior = OfflineSyncService::priorResult($ownerId, $idempotencyKey);
            if ($prior) {
                return responseSuccess('duplicate', ['Payment already applied under this key'], ['duplicate' => true]);
            }
        }

        $booking = Booking::currentOwner()->findOrFail($id);
        $due     = $booking->total_amount - $booking->paid_amount;

        if ($request->amount > abs($due)) {
            $message = $due <= 0 ? 'Amount can\'t be greater than receivable amount' : 'Amount can\'t be greater than payable amount';
            return responseError('validation_error', [$message]);
        }

        if ($due > 0) {
            $result = $this->receivePayment($booking, $request->amount);
        } else {
            $result = $this->returnPayment($booking, $request->amount);
        }

        if ($idempotencyKey !== '') {
            OfflineSyncService::record($ownerId, $idempotencyKey, 'billing', '/booking/payment/' . $id, ['amount' => $request->amount], 'applied');
        }

        return $result;
    }

    public function addExtraCharge(Request $request, $id)
    {
        $this->extraChargeValidation($request);

        $booking = Booking::currentOwner()->findOrFail($id);
        $booking->extra_charge += $request->amount;
        $booking->save();
        $reason = showAmount($request->amount) . ' added for ' . $request->reason;

        $booking->createActionHistory('extra_charge_added', $reason);

        return responseSuccess('success', ['Extra charge added successfully']);
    }

    public function subtractExtraCharge(Request $request, $id)
    {
        $this->extraChargeValidation($request);

        $booking = Booking::currentOwner()->findOrFail($id);

        // Calculate remaining extra charge that can be subtracted
        $remainingExtraCharge = $booking->extra_charge - $booking->extra_charge_subtracted;

        if ($request->amount > $remainingExtraCharge) {
            return responseError('validation_error', ['Subtracted amount cannot exceed the remaining extra charge of ' . showAmount($remainingExtraCharge)]);
        }

        $booking->extra_charge_subtracted += $request->amount;
        $booking->save();

        $reason = showAmount($request->amount) . ' subtracted for ' . $request->reason;

        $booking->createActionHistory('extra_charge_subtracted', $reason);

        return responseSuccess('success', ['Extra charge subtracted successfully']);
    }

    private function extraChargeValidation($request)
    {
        $request->validate([
            'amount' => 'required|numeric|gte:0',
            'reason' => 'required|string|max:255',
        ]);
    }

    public function checkOutPreview($id)
    {
        $booking = Booking::currentOwner()->active()->with([
            'bookedRooms', 
            'payments', 
            'usedExtraService', 
            'user', 
            'guest',
            'restaurantOrders' => function($q) {
                $q->where('payment_status', 'room_charge');
            },
            'barOrders' => function($q) {
                $q->where('payment_status', 'room_charge');
            },
            'eventBookings' => function($q) {
                $q->where('payment_status', 'room_charge');
            }
        ])->findOrFail($id);
        
        $totalFare         = $booking->bookedRooms->sum('daily_price');
        $totalTaxCharge    = $booking->bookedRooms->sum('tax_charge');
        $canceledFare      = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('daily_price');
        $canceledTaxCharge = $booking->bookedRooms->where('status', Status::ROOM_CANCELED)->sum('tax_charge');
        $returnedPayments  = $booking->payments->where('type', 'BOOKING_PAYMENT_RETURNED');
        $receivedPayments  = $booking->payments->where('type', 'BOOKING_PAYMENT_RECEIVED');
        
        
        return responseSuccess('success', ['Data fetched successfully'], ['booking' => $booking, 'totalFare' => $totalFare, 'totalTaxCharge' => $totalTaxCharge, 'canceledFare' => $canceledFare, 'canceledTaxCharge' => $canceledTaxCharge, 'returnedPayments' => $returnedPayments, 'receivedPayments' => $receivedPayments]);
    }

    public function checkOut(Request $request, $id)
    {
        // NOTE: fetched WITHOUT the active() scope on purpose — a replayed
        // offline check-out of an already checked-out booking must answer
        // 409 (conflict, server state wins), not 404.
        $booking = Booking::currentOwner()->with('payments')->withSum('usedExtraService', 'total_amount')->findOrFail($id);

        // C1: offline replay guard — an already checked-out booking is a
        // 409 conflict with the server state, never a second check-out.
        $idempotencyKey = (string) $request->input('idempotency_key', '');
        $ownerId = (int) (auth('sanctum')->user()->id ?? getOwnerParentId());
        if ($idempotencyKey !== '') {
            $prior = OfflineSyncService::priorResult($ownerId, $idempotencyKey);
            if ($prior) {
                return responseSuccess('duplicate', ['Check-out already applied under this key'], ['duplicate' => true]);
            }
        }
        if ($conflict = OfflineSyncService::checkoutConflict($booking)) {
            return response()->json(OfflineSyncService::conflictResponse($conflict, [
                'booking_id' => $booking->id,
                'status' => $booking->status,
            ]), 409);
        }

        if ($booking->check_out > now()->toDateString()) {
            return responseError('validation_error', ['Checkout date for this booking is greater than now']);
        }

        // Use the due_amount attribute which already applies getAmount() to avoid double rounding
        $due = $booking->due_amount;

        if ($due > 0) {
            return responseError('validation_error', ['The guest should pay the payable amount first']);
        }

        if ($due < 0) {
            return responseError('validation_error', ['Refund the refundable amount to the guest first']);
        }

        $booking->createActionHistory('checked_out');

        $booking->activeBookedRooms()->update(['status' => Status::BOOKING_CHECKOUT]);
        $booking->status = Status::BOOKING_CHECKOUT;
        $booking->checked_out_at = now();

        $booking->save();

        // C8: check-out notification carries the room number.
        app(\App\Services\NotificationService::class)->notifyBooking($booking->fresh(), 'checked_out');

        if ($idempotencyKey !== '') {
            OfflineSyncService::record($ownerId, $idempotencyKey, 'check_out', '/booking/booking-checkout/' . $id, [], 'applied');
        }

        return responseSuccess('success', ['Booking checked out successfully']);
        return redirect()->route('owner.booking.all')->withNotify($notify);
    }

    public function extraServiceDetail($id)
    {
        $booking = Booking::currentOwner()->where('id', $id)->firstOrFail();
        $services = UsedExtraService::where('booking_id', $id)->with('extraService', 'room', 'actionBy')->paginate(getPaginate());
        
        return responseSuccess('success', ['Data fetched successfully'], ['services' => $services]);
    }

    public function generateInvoice($bookingId)
    {
        $booking = Booking::currentOwner()->with([
            'activeBookedRooms' => function ($query) {
                $query->select('id','booking_id', 'room_id', 'fare', 'status', 'booked_for');
            },
            'activeBookedRooms.room:id,room_type_id,room_number',
            'activeBookedRooms.room.roomType:id,name',
            'usedExtraService.room',
            'usedExtraService.extraService',
            'user:id,firstname,lastname,username,email,mobile',
            'guest',
            'owner.hotelSetting:id,owner_id,name,hotel_address,image,gstin'
        ])->findOrFail($bookingId);

        $data = ['booking' => $booking];

        $pdf = PDF::loadView('partials.invoice', $data);

        return $pdf->stream($booking->booking_number . '.pdf');
    }

    protected function receivePayment($booking, $receivingAmount)
    {
        $this->deposit($booking, $receivingAmount);
        $booking->createPaymentLog($receivingAmount, 'BOOKING_PAYMENT_RECEIVED');
        $booking->createActionHistory('payment_received');
        $booking->paid_amount += $receivingAmount;
        $booking->save();

        return responseSuccess('success', ['Payment received successfully']);
    }

    protected function returnPayment($booking, $receivingAmount)
    {
        $booking->createPaymentLog($receivingAmount, 'BOOKING_PAYMENT_RETURNED');
        $booking->createActionHistory('payment_returned');

        $booking->paid_amount -= $receivingAmount;
        $booking->save();

        return responseSuccess('success', ['Payment completed successfully']);
    }

    protected function deposit($booking, $payableAmount)
    {
        $data = new Deposit();
        $data->user_id = $booking->user_id;
        $data->booking_id = $booking->id;
        $data->owner_id = auth()->user()->id;
        $data->amount = $payableAmount;
        $data->charge = 0;
        $data->final_amount = $payableAmount;
        $data->btc_amount = 0;
        $data->trx = getTrx();
        $data->btc_wallet = "";
        $data->pay_for_month = 0;
        $data->payment_try = 0;
        $data->status = Status::PAYMENT_SUCCESS;
        $data->save();
    }
}
