<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingManageController extends Controller
{
    private function getOwner()
    {
        return auth()->user();
    }

    private function baseQuery()
    {
        return $this->getOwner()->bookings()
            ->with(['user', 'guest', 'bookedRooms.room', 'bookedRooms.roomType'])
            ->orderBy('id', 'desc');
    }

    public function allBookings(Request $request)
    {
        $bookings = $this->baseQuery()->paginate(getPaginate());
        return responseSuccess('all_bookings', ['All bookings fetched'], ['bookings' => $bookings]);
    }

    public function activeBookings()
    {
        $bookings = $this->baseQuery()->active()->paginate(getPaginate());
        return responseSuccess('active_bookings', ['Active bookings fetched'], ['bookings' => $bookings]);
    }

    public function canceledBookings()
    {
        $bookings = $this->baseQuery()->canceled()->paginate(getPaginate());
        return responseSuccess('canceled_bookings', ['Canceled bookings fetched'], ['bookings' => $bookings]);
    }

    public function checkedOutBookings()
    {
        $bookings = $this->baseQuery()->checkedOut()->paginate(getPaginate());
        return responseSuccess('checked_out_bookings', ['Checked out bookings fetched'], ['bookings' => $bookings]);
    }

    public function todaysBooked()
    {
        $bookings = $this->baseQuery()
            ->whereDate('check_in', Carbon::today())
            ->paginate(getPaginate());
        return responseSuccess('todays_booked', ['Today\'s bookings fetched'], ['bookings' => $bookings]);
    }

    public function todaysCheckin()
    {
        $bookings = $this->baseQuery()->todayCheckIn()->paginate(getPaginate());
        return responseSuccess('todays_checkin', ['Today\'s check-ins fetched'], ['bookings' => $bookings]);
    }

    public function todaysCheckout()
    {
        $bookings = $this->baseQuery()->todayCheckout()->paginate(getPaginate());
        return responseSuccess('todays_checkout', ['Today\'s check-outs fetched'], ['bookings' => $bookings]);
    }

    public function delayedCheckouts()
    {
        $bookings = $this->baseQuery()->delayedCheckout()->paginate(getPaginate());
        return responseSuccess('delayed_checkouts', ['Delayed checkouts fetched'], ['bookings' => $bookings]);
    }

    public function refundableBookings()
    {
        $bookings = $this->baseQuery()->refundable()->paginate(getPaginate());
        return responseSuccess('refundable_bookings', ['Refundable bookings fetched'], ['bookings' => $bookings]);
    }

    public function bookingDetails($id)
    {
        $booking = $this->getOwner()->bookings()
            ->where('id', $id)
            ->with(['user', 'guest', 'bookedRooms.room', 'bookedRooms.roomType', 'payments', 'usedExtraService.extraService', 'actionHistory', 'approvedBy', 'bookedBy', 'checkedOutBy', 'canceledBy'])
            ->first();

        if (!$booking) {
            return responseError('booking_not_found', ['Booking not found'], 404);
        }

        return responseSuccess('booking_details', ['Booking details fetched'], ['booking' => $booking]);
    }

    public function handoverKey($id)
    {
        $booking = $this->getOwner()->bookings()->where('id', $id)->active()->first();

        if (!$booking) {
            return responseError('booking_not_found', ['Booking not found or not active'], 404);
        }

        $booking->key_status = $booking->key_status ? 0 : 1;
        $booking->save();
        $booking->createActionHistory($booking->key_status ? 'key_handed_over' : 'key_returned');

        return responseSuccess('key_status_updated', ['Key status updated'], ['booking' => $booking]);
    }

    public function checkout(Request $request, $id)
    {
        $booking = $this->getOwner()->bookings()->where('id', $id)->active()->first();

        if (!$booking) {
            return responseError('booking_not_found', ['Booking not found or not active'], 404);
        }

        $booking->status = Status::BOOKING_CHECKOUT;
        $booking->checked_out_at = now();
        $booking->checked_out_by = auth()->id();
        $booking->save();
        $booking->createActionHistory('checked_out');

        return responseSuccess('booking_checked_out', ['Booking checked out successfully'], ['booking' => $booking]);
    }

    public function addCharge(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
        ]);

        $booking = $this->getOwner()->bookings()->where('id', $id)->first();

        if (!$booking) {
            return responseError('booking_not_found', ['Booking not found'], 404);
        }

        $booking->extra_charge = $booking->extra_charge + $request->amount;
        $booking->save();
        $booking->createActionHistory('extra_charge_added', 'Amount: ' . $request->amount . ' - ' . $request->reason);

        return responseSuccess('charge_added', ['Extra charge added'], ['booking' => $booking]);
    }

    public function subtractCharge(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
        ]);

        $booking = $this->getOwner()->bookings()->where('id', $id)->first();

        if (!$booking) {
            return responseError('booking_not_found', ['Booking not found'], 404);
        }

        $booking->extra_charge = max(0, $booking->extra_charge - $request->amount);
        $booking->save();
        $booking->createActionHistory('extra_charge_subtracted', 'Amount: ' . $request->amount . ' - ' . $request->reason);

        return responseSuccess('charge_subtracted', ['Charge subtracted'], ['booking' => $booking]);
    }

    public function cancelBooking(Request $request, $id)
    {
        $booking = $this->getOwner()->bookings()->where('id', $id)->first();

        if (!$booking) {
            return responseError('booking_not_found', ['Booking not found'], 404);
        }

        if ($booking->status == Status::BOOKING_CANCELED) {
            return responseError('already_canceled', ['Booking is already canceled']);
        }

        $booking->status = Status::BOOKING_CANCELED;
        $booking->canceled_at = now();
        $booking->canceled_by = auth()->id();
        $booking->save();
        $booking->createActionHistory('canceled', $request->reason ?? null);

        return responseSuccess('booking_canceled', ['Booking canceled'], ['booking' => $booking]);
    }

    // Booking Requests
    public function bookingRequests()
    {
        $owner = $this->getOwner();
        $requests = BookingRequest::where('owner_id', $owner->id)
            ->with(['user', 'details.roomType'])
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        return responseSuccess('booking_requests', ['Booking requests fetched'], ['requests' => $requests]);
    }

    public function approveRequest($id)
    {
        $owner = $this->getOwner();
        $bookingRequest = BookingRequest::where('id', $id)->where('owner_id', $owner->id)->first();

        if (!$bookingRequest) {
            return responseError('request_not_found', ['Booking request not found'], 404);
        }

        return responseSuccess('request_details', ['Request details fetched'], ['request' => $bookingRequest->load(['user', 'details.roomType'])]);
    }

    public function cancelRequest($id)
    {
        $owner = $this->getOwner();
        $bookingRequest = BookingRequest::where('id', $id)->where('owner_id', $owner->id)->first();

        if (!$bookingRequest) {
            return responseError('request_not_found', ['Booking request not found'], 404);
        }

        $bookingRequest->status = 9; // canceled
        $bookingRequest->save();

        return responseSuccess('request_canceled', ['Booking request canceled'], ['request' => $bookingRequest]);
    }
}
