<?php

namespace App\Http\Controllers\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class CancelBookingController extends Controller
{

    public function cancelBooking($id)
    {
        $booking   = Booking::currentOwner()->active()->with('activeBookedRooms.room.roomType')->findOrFail($id);
        $pageTitle = 'Cancel Booking';
        return view('owner.booking.cancel', compact('pageTitle', 'booking'));
    }

    public function cancelFullBooking($id)
    {
        $booking     = Booking::currentOwner()->active()->findOrFail($id);
        $bookedRooms = BookedRoom::active()->where('booking_id', $booking->id);

        // Group 3 (FA-060): refund through Razorpay FIRST, before any
        // mutation. The refundable amount is the cancelled portion net of
        // the cancellation fee the hotel keeps. A failed refund leaves the
        // booking untouched so the owner can retry instead of losing the
        // guest's money.
        // GST position (decided): on cancel the refund is the principal
        // (fare) only — the GST component is retained per policy and is
        // never refunded, so room tax is NOT in the refundable sum.
        $refundAmount = max(0, (clone $bookedRooms)->sum('fare') - (clone $bookedRooms)->sum('cancellation_fee'));
        try {
            $refund = app(\App\Services\RazorpayVerifyService::class)->refundBookingDeposit($booking, $refundAmount);
        } catch (\App\Services\RazorpayVerifyException $e) {
            $notify[] = ['error', 'Refund could not be processed with Razorpay. The booking was not cancelled. Please try again.'];
            return back()->withNotify($notify);
        }

        $cancelledCgst = (clone $bookedRooms)->sum('cgst_amount');
        $cancelledSgst = (clone $bookedRooms)->sum('sgst_amount');

        $booking->cancellation_fee += (clone $bookedRooms)->sum('cancellation_fee');
        // GST kept: do NOT decrement booking_daily_price / tax_charge /
        // cgst_amount / sgst_amount on a full cancel. The row keeps fare +
        // tax so the GST report still shows the filed invoice
        // (taxable 2,000, tax 360) instead of taxable 0 with tax 360.

        $booking->status = Status::BOOKING_CANCELED;
        $booking->save();

        // Generate Credit Note
        $subtotal = (clone $bookedRooms)->sum('fare');
        $taxAmount = (clone $bookedRooms)->sum('tax_charge');
        if ($subtotal > 0) {
            $creditNote = new \App\Models\GstCreditNote();
            $creditNote->owner_id = $booking->owner_id;
            $creditNote->credit_note_number = \App\Lib\TaxHelper::generateGstInvoiceNumber(\App\Models\GstCreditNote::class, $booking->owner_id, 'CN');
            $creditNote->original_invoice_number = $booking->gst_invoice_number;
            $creditNote->booking_id = $booking->id;
            $creditNote->booking_type = 'App\Models\Booking';
            $creditNote->subtotal = $subtotal;
            $creditNote->tax_amount = $taxAmount;
            $creditNote->cgst_amount = $cancelledCgst;
            $creditNote->sgst_amount = $cancelledSgst;
            $creditNote->igst_amount = 0;
            $creditNote->total_amount = $subtotal + $taxAmount;
            $creditNote->reason = 'Full Booking Cancellation';
            $creditNote->save();
        }

        $roomIds =  $booking->bookedRooms()->pluck('room_id')->toArray();
        $rooms   = Room::currentOwner()->whereIn('id', $roomIds)->get()->pluck('room_number')->toArray();
        $bookedRooms->update(['status' => Status::ROOM_CANCELED]);

        notify($this->bookingGuest($booking), 'BOOKING_CANCELED', [
            'booking_number' => $booking->booking_number,
            'rooms'          => implode(', ', $rooms),
            'check_in'       => Carbon::parse($booking->bookedRooms->first()->booked_for)->format('d M, Y'),
            'check_out'      => Carbon::parse($booking->bookedRooms->last()->booked_for)->format('d M, Y')
        ]);

        $booking->createActionHistory('cancel_booking');

        $notify[] = ['success', 'Booking canceled successfully'];
        if (!empty($refund)) {
            $notify[] = ['success', 'Refund initiated with Razorpay. Refunds typically take 5 to 7 business days. Only the room fare is refunded; the GST component is retained as per policy and is not refunded.'];
        }
        return to_route('owner.booking.all')->withNotify($notify);
    }

    public function cancelBookingByDate(Request $request, $id)
    {
        if ($request->booked_for < now()->toDateString()) {
            $notify[] = ['error', 'Past date\'s bookings can\'t be canceled'];
            return back()->withNotify($notify);
        }

        $booking  = Booking::currentOwner()->active()->find($id);

        if (!$booking) {
            $notify[] = ['error', 'This booking can\'t be canceled'];
            return back()->withNotify($notify);
        }

        $bookedRooms         = BookedRoom::active()->where('booking_id', $booking->id);
        $bookedForOtherDates = (clone $bookedRooms)->where('booked_for', '!=', $request->booked_for)->count();
        $bookedRooms         = (clone $bookedRooms)->whereDate('booked_for', $request->booked_for);

        // Group 3 (FA-060): refund the cancelled date's portion through
        // Razorpay FIRST, net of the cancellation fee. A failed refund
        // leaves the booking untouched.
        // GST position (decided): on cancel the refund is the principal
        // (fare) only — the GST component is retained per policy and is
        // never refunded, so room tax is NOT in the refundable sum.
        $refundAmount = max(0, (clone $bookedRooms)->sum('fare') - (clone $bookedRooms)->sum('cancellation_fee'));
        try {
            $refund = app(\App\Services\RazorpayVerifyService::class)->refundBookingDeposit($booking, $refundAmount);
        } catch (\App\Services\RazorpayVerifyException $e) {
            $notify[] = ['error', 'Refund could not be processed with Razorpay. The booking was not cancelled. Please try again.'];
            return back()->withNotify($notify);
        }

        $cancelledCgst = (clone $bookedRooms)->sum('cgst_amount');
        $cancelledSgst = (clone $bookedRooms)->sum('sgst_amount');

        $booking->cancellation_fee += (clone $bookedRooms)->sum('cancellation_fee');
        // Decrement only while the booking survives (partial cancel). When
        // this is the last date the booking is fully cancelled: GST kept,
        // so the row keeps fare + tax (see cancelFullBooking).
        if ($bookedForOtherDates) {
            $booking->booking_daily_price  -= (clone $bookedRooms)->sum('fare');
            $booking->tax_charge -= (clone $bookedRooms)->sum('tax_charge');
            $booking->cgst_amount -= $cancelledCgst;
            $booking->sgst_amount -= $cancelledSgst;
        }

        if (!$bookedForOtherDates) {
            $booking->status = Status::BOOKING_CANCELED;
        }

        $booking->save();

        // Generate Credit Note
        $subtotal = (clone $bookedRooms)->sum('fare');
        $taxAmount = (clone $bookedRooms)->sum('tax_charge');
        if ($subtotal > 0) {
            $creditNote = new \App\Models\GstCreditNote();
            $creditNote->owner_id = $booking->owner_id;
            $creditNote->credit_note_number = \App\Lib\TaxHelper::generateGstInvoiceNumber(\App\Models\GstCreditNote::class, $booking->owner_id, 'CN');
            $creditNote->original_invoice_number = $booking->gst_invoice_number;
            $creditNote->booking_id = $booking->id;
            $creditNote->booking_type = 'App\Models\Booking';
            $creditNote->subtotal = $subtotal;
            $creditNote->tax_amount = $taxAmount;
            $creditNote->cgst_amount = $cancelledCgst;
            $creditNote->sgst_amount = $cancelledSgst;
            $creditNote->igst_amount = 0;
            $creditNote->total_amount = $subtotal + $taxAmount;
            $creditNote->reason = 'Booking Cancellation for date ' . $request->booked_for;
            $creditNote->save();
        }

        $dateWiseBooked = (clone $bookedRooms)->get()->pluck('room_id')->toArray();
        $bookedRooms->update(['status' => Status::ROOM_CANCELED]);

        $this->updateCheckInCheckoutDate($booking);

        $rooms = Room::currentOwner()->whereIn('id', $dateWiseBooked)->get()->pluck('room_number')->toArray();

        notify($this->bookingGuest($booking), 'BOOKING_CANCELED_BY_DATE', [
            'booking_number' => $booking->booking_number,
            'date'           => showDateTime($request->booked_for, 'd M, Y'),
            'rooms'          => implode(', ', $rooms)
        ]);

        $booking->createActionHistory('cancel_booking');

        $notify[] = ['success', 'Booking canceled successfully'];
        if (!empty($refund)) {
            $notify[] = ['success', 'Refund initiated with Razorpay. Refunds typically take 5 to 7 business days. Only the room fare is refunded; the GST component is retained as per policy and is not refunded.'];
        }
        return back()->withNotify($notify);
    }

    public function cancelSingleBookedRoom(Request $request, $id)
    {
        $bookedRoom = BookedRoom::whereHas('booking', function ($query) {
            $query->currentOwner();
        })->with('booking', 'room')->findOrFail($id);

        if ($bookedRoom->status != Status::ROOM_ACTIVE) {
            $notify[] = ['error', 'This room can\'t be canceled'];
        }

        if ($bookedRoom->booked_for < now()->toDateString()) {
            $notify[] = ['error', 'Previous days booking can\'t be canceled'];
            return back()->withNotify($notify);
        }

        $booking              = $bookedRoom->booking;
        $anotherBookedRooms   = BookedRoom::active()->whereHas('booking', function ($query) {
            $query->currentOwner();
        })->where('id', '!=', $request->id)->exists();

        // Group 3 (FA-060): refund this room's portion through Razorpay
        // FIRST, net of the cancellation fee. A failed refund leaves the
        // booking untouched.
        // GST position (decided): on cancel the refund is the principal
        // (fare) only — the GST component is retained per policy and is
        // never refunded, so room tax is NOT in the refundable sum.
        $refundAmount = max(0, $bookedRoom->fare - $bookedRoom->cancellation_fee);
        try {
            $refund = app(\App\Services\RazorpayVerifyService::class)->refundBookingDeposit($booking, $refundAmount);
        } catch (\App\Services\RazorpayVerifyException $e) {
            $notify[] = ['error', 'Refund could not be processed with Razorpay. The room was not cancelled. Please try again.'];
            return back()->withNotify($notify);
        }

        $booking->cancellation_fee += $bookedRoom->cancellation_fee;
        // Decrement only while other rooms survive (partial cancel). When
        // this is the last room the booking is fully cancelled: GST kept,
        // so the row keeps fare + tax (see cancelFullBooking).
        if ($anotherBookedRooms) {
            $booking->booking_daily_price -= $bookedRoom->fare;
            $booking->tax_charge -= $bookedRoom->tax_charge;
            $booking->cgst_amount -= $bookedRoom->cgst_amount;
            $booking->sgst_amount -= $bookedRoom->sgst_amount;
        }

        if (!$anotherBookedRooms) {
            $booking->status = Status::BOOKING_CANCELED;
        }

        $booking->save();

        // Generate Credit Note
        if ($bookedRoom->fare > 0) {
            $creditNote = new \App\Models\GstCreditNote();
            $creditNote->owner_id = $booking->owner_id;
            $creditNote->credit_note_number = \App\Lib\TaxHelper::generateGstInvoiceNumber(\App\Models\GstCreditNote::class, $booking->owner_id, 'CN');
            $creditNote->original_invoice_number = $booking->gst_invoice_number;
            $creditNote->booking_id = $booking->id;
            $creditNote->booking_type = 'App\Models\Booking';
            $creditNote->subtotal = $bookedRoom->fare;
            $creditNote->tax_amount = $bookedRoom->tax_charge;
            $creditNote->cgst_amount = $bookedRoom->cgst_amount;
            $creditNote->sgst_amount = $bookedRoom->sgst_amount;
            $creditNote->igst_amount = 0;
            $creditNote->total_amount = $bookedRoom->fare + $bookedRoom->tax_charge;
            $creditNote->reason = 'Cancellation of Room ' . @$bookedRoom->room->room_number . ' for date ' . $bookedRoom->booked_for;
            $creditNote->save();
        }

        $bookedRoom->status = Status::ROOM_CANCELED;
        $bookedRoom->save();

        $this->updateCheckInCheckoutDate($booking);

        notify($this->bookingGuest($booking), 'CANCEL_BOOKED_ROOM', [
            'booking_number' => $booking->booking_number,
            'date'           => showDateTime($bookedRoom->booked_for, 'd M, Y'),
            'room_number'    => @$bookedRoom->room->room_number
        ]);

        $notify[] = ['success', 'Room canceled successfully'];
        if (!empty($refund)) {
            $notify[] = ['success', 'Refund initiated with Razorpay. Refunds typically take 5 to 7 business days. Only the room fare is refunded; the GST component is retained as per policy and is not refunded.'];
        }
        return back()->withNotify($notify);
    }

    private function bookingGuest($booking)
    {
        if ($booking->user) {
            return $booking->user;
        }

        $guest = new User();
        $guest->username = $booking->guest->name;
        $guest->fullname = $booking->guest->name;
        $guest->email    = $booking->guest->email;
        $guest->mobile   = $booking->guest->mobile;

        return $guest;
    }

    protected function updateCheckInCheckoutDate($booking)
    {
        $lastDateBookedRoom  = $booking->activeBookedRooms()->orderBy('booked_for', 'desc')->first();
        $firstDateBookedRoom = $booking->activeBookedRooms()->orderBy('booked_for', 'asc')->first();

        if ($lastDateBookedRoom) {
            $booking->check_out = Carbon::parse($lastDateBookedRoom->booked_for)->addDay()->format('Y-m-d');
        }

        if ($firstDateBookedRoom) {
            $booking->check_in = $firstDateBookedRoom->booked_for;
        }

        $booking->save();
    }
}
