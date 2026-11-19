<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookingRequest;
use App\Models\Room;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\BookingRequestDetail;
use App\Models\HotelSetting;
use App\Models\PaymentSystem;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class ManageBookingRequestController extends Controller
{

    public function index()
    {
        
        $bookingRequests = $this->bookingRequestData('initial');
        return responseSuccess('success', ['Data fetched successfully'], ['bookingRequests' => $bookingRequests]);
    }

    public function cancel($id)
    {
        $bookingRequest = BookingRequest::currentOwner()->initial()->with('bookingRequestDetails')->findOrFail($id);
        $bookingRequest->status = Status::BOOKING_REQUEST_CANCELED;
        $bookingRequest->save();

        notify($bookingRequest->user, 'BOOKING_REQUEST_CANCELED', [
            'number_of_rooms' => $bookingRequest->totalRoom(),
            'check_in'        => showDateTime($bookingRequest->check_in, 'd M, Y'),
            'check_out'       => showDateTime($bookingRequest->check_out, 'd M, Y')
        ]);

        return responseSuccess('success', ['Booking request canceled successfully']);
    }

    public function deleteCanceledList()
    {
        $canceledIds = BookingRequest::currentOwner()->canceled()->pluck('id')->toArray();
        BookingRequestDetail::whereIn('booking_request_id', $canceledIds)->delete();
        BookingRequest::currentOwner()->canceled()->delete();

        return responseSuccess('success', ['Canceled booking request deleted successfully']);
    }

    public function approve(Request $request, $id)
    {
        $bookingRequest = BookingRequest::currentOwner()->initial()->with('user', 'bookingRequestDetails', 'bookingRequestDetails.roomType:id,name', 'owner.hotelSetting')->findOrFail($id);
        $paymentSystems = PaymentSystem::currentOwner()->active()->orderBy('name')->get();
        

        $checkIn = Carbon::parse($bookingRequest->check_in);
        $checkOut = Carbon::parse($bookingRequest->check_out)->subDay();
        $roomAvailability = [];

        foreach ($bookingRequest->bookingRequestDetails as $item) {
            $rooms = Room::currentOwner()
                ->active()
                ->where('room_type_id', $item->room_type_id)
                ->with([
                    'booked' => function ($q) use ($checkIn, $checkOut) {
                        $q->active()->whereBetween('booked_for', [$checkIn->format('Y-m-d'), $checkOut->format('Y-m-d')]);
                    },
                    'roomType:id,name',
                ])
                ->orderBy('room_number')
                ->get();

            $roomAvailability[$item->room_type_id] = [
                'room_type_id' => $item->room_type_id,
                'required_rooms' => $item->number_of_rooms,
                'rooms' => $rooms->map(function ($room) {
                    return [
                        'id' => $room->id,
                        'room_number' => $room->room_number,
                        'booked_dates' => $room->booked->pluck('booked_for')->values(),
                    ];
                })->values(),
            ];
        }

        $view =  view('owner.partials.assign_requested_room', compact('bookingRequest'))->render();
        return responseSuccess('success', ['Data fetched successfully'], ['view' => $view, 'bookingRequest' => $bookingRequest, 'paymentSystems' => $paymentSystems, 'roomAvailability' => $roomAvailability]);
    }

    public function assignRoom(Request $request)
    {
        $request->validate([
            'booking_request_id' => 'required|exists:booking_requests,id',
            'room'               => 'required|array',
            'paid_amount'        => 'nullable|numeric|gt:0',
            'payment_system_id'  => 'nullable'
        ], [
            'The payment system field is required'
        ]);

        $paymentMethodName = $request->payment_method ?? 'Cash Payment';
        if ($request->paid_amount > 0 && $request->payment_system_id) {
            $paymentSystem = PaymentSystem::currentOwner()->active()->where('id', $request->payment_system_id)->first();
            if ($paymentSystem) {
                $paymentMethodName = $paymentSystem->name;
            }
        }

        $bookingRequest = BookingRequest::currentOwner()->initial()->with('user', 'bookingRequestDetails')->findOrFail($request->booking_request_id);
        $this->bookingValidation($request, $bookingRequest);
        $user = $bookingRequest->user;

        $booking                   = new Booking();
        $booking->booking_number   = getTrx();
        $booking->owner_id         = getOwnerParentId();
        $booking->hotel_id         = getCurrentHotelId();
        $booking->user_id          = $user->id;
        $booking->check_in         = $bookingRequest->check_in;
        $booking->check_out        = $bookingRequest->check_out;
        $booking->contact_info     = $bookingRequest->contact_info;
        $booking->total_adult      = $bookingRequest->total_adult;
        $booking->total_child      = $bookingRequest->total_child;
        $booking->tax_charge       = $bookingRequest->taxCharge();
        // Intra-state B2C stay: split the tax 50/50 CGST/SGST. The guest
        // path never computed a split (booking + rooms recorded tax with
        // 0/0 split); split from the stored tax so cgst + sgst == tax.
        $bookingTax = (float) $bookingRequest->taxCharge();
        $booking->cgst_amount = round($bookingTax / 2, 2);
        $booking->sgst_amount = round($bookingTax - $booking->cgst_amount, 2);
        $booking->igst_amount = 0;
        $booking->total_discount   = $bookingRequest->discountAmount();
        $booking->booking_daily_price     = $bookingRequest->bookingFare();
        $booking->paid_amount      = $request->paid_amount ?? 0;
        $booking->status           = Status::BOOKING_ACTIVE;
        $booking->save();

        $booking->createActionHistory('approve_booking_request');

        if ($request->paid_amount > 0) {
            $booking->createPaymentLog($request->paid_amount, 'BOOKING_PAYMENT_RECEIVED', $paymentMethodName);
        }

        $roomIds      = [];
        $bookingRoom  = [];

        foreach ($request->room as $key => $room) {
            $data = explode('-', $room);
            $roomId       = $data[0];
            $bookedFor    = $data[1];
            $bookedFor    = Carbon::parse($bookedFor)->format('Y-m-d');
            $room         = Room::with('roomType')->find($roomId);
            $requestItem  = $bookingRequest->bookingRequestDetails->where('room_type_id', $room->room_type_id)->first();

            $bookingRoom[$key]['booking_id']       = $booking->id;
            $bookingRoom[$key]['hotel_id']         = getCurrentHotelId();
            $bookingRoom[$key]['room_type_id']     = $room->room_type_id;
            $bookingRoom[$key]['room_id']          = $room->id;
            $bookingRoom[$key]['room_number']      = $room->room_number;
            $bookingRoom[$key]['booked_for']       = $bookedFor;
            $bookingRoom[$key]['fare']             = $room->roomType->fare;
            $bookingRoom[$key]['discount']         = $requestItem->unitDiscount();
            $bookingRoom[$key]['tax_charge']       = $requestItem->taxCharge();
            // Same 50/50 split per room night, so a partial cancel
            // decrements the booking split correctly.
            $roomTax = (float) $requestItem->taxCharge();
            $bookingRoom[$key]['cgst_amount'] = round($roomTax / 2, 2);
            $bookingRoom[$key]['sgst_amount'] = round($roomTax - $bookingRoom[$key]['cgst_amount'], 2);
            $bookingRoom[$key]['igst_amount'] = 0;
            $bookingRoom[$key]['cancellation_fee'] = $room->roomType->cancellation_fee;
            $bookingRoom[$key]['status']           = Status::ROOM_ACTIVE;
            $bookingRoom[$key]['created_at']       = now();
            $bookingRoom[$key]['updated_at']       = now();

            array_push($roomIds, $room->id);
        }

        BookedRoom::insert($bookingRoom);
        BookingRequestDetail::where('booking_request_id', $bookingRequest->id)->delete();
        $bookingRequest->delete();

        $roomNumbers = Room::whereIn('id', $roomIds)->pluck('room_number')->toArray();
        $rooms       = implode(" , ", $roomNumbers);

        notify($user, 'BOOKING_REQUEST_APPROVED', [
            'booking_number' => $booking->booking_number,
            'amount'         => showAmount($booking->total_amount, currencyFormat: false),
            'paid_amount'    => showAmount($booking->paid_amount, currencyFormat: false),
            'rooms'          => $rooms,
            'check_in'       => showDateTime($booking->check_in, 'd M, Y'),
            'check_out'      => showDateTime($booking->check_out, 'd M, Y')
        ]);

        return responseSuccess('success', ['Booking Request approved successfully']);
    }

    private function bookingValidation($request, $bookingRequest)
    {
        $bookingCount      = [];
        $roomStatus        =  true;
        $requestItemStatus = true;

        foreach ($request->room as $room) {
            $data   = explode('-', $room);
            $roomId = $data[0];

            $room   = Room::active()->find($roomId);
            if (!$room) {
                $roomStatus = false;
                break;
            }

            $requestedItem = $bookingRequest->bookingRequestDetails->where('room_type_id', $room->room_type_id)->first();
            if (!$requestedItem) {
                $requestItemStatus = false;
                break;
            }

            $bookedFor = $data[1];
            $bookedFor = Carbon::parse($bookedFor)->format('Y-m-d');
            $bookingCount[$bookedFor][$requestedItem->room_type_id] = @$bookingCount[$bookedFor][$requestedItem->room_type_id] + 1;
        }

        if (!$roomStatus) {
            throw ValidationException::withMessages(['error' => 'Room not found']);
        }

        if (!$requestItemStatus) {
            throw ValidationException::withMessages(['error' => 'Invalid room type selected']);
        }


        $dates = array_keys($bookingCount);
        sort($bookingCount);

        if ($dates[0] != $bookingRequest->check_in) {
            throw ValidationException::withMessages(['error' => 'Check in date must be same as booking request checkin date']);
        }

        if (end($dates) != Carbon::parse($bookingRequest->check_out)->subDay()->format('Y-m-d')) {
            throw ValidationException::withMessages(['error' => 'Check out date must be same as booking request checkout date']);
        }

        foreach ($bookingCount[0] as $roomTypeId => $totalRoom) {
            $bookingRequestItem = $bookingRequest->bookingRequestDetails->where('room_type_id', $roomTypeId)->first();
            if ($totalRoom < $bookingRequestItem->number_of_rooms) {
                throw ValidationException::withMessages(['error' => 'You can\'t booked less than of request rooms!']);
            }
        }

        foreach (end($bookingCount) as $roomTypeId => $totalRoom) {
            $bookingRequestItem = $bookingRequest->bookingRequestDetails->where('room_type_id', $roomTypeId)->first();
            if ($totalRoom > $bookingRequestItem->number_of_rooms) {
                throw ValidationException::withMessages(['error' => 'You can\'t booked greater than of request rooms!']);
            }
        }

        if ($request->paid_amount > $bookingRequest->total_amount) {
            throw ValidationException::withMessages(['error' => 'Paid amount should be less than or equal to total amount']);
        }
    }

    protected function bookingRequestData($scope)
    {
        $query = BookingRequest::currentOwner()->$scope()->searchable(['user:username,email'])->with('user', 'bookingRequestDetails', 'bookingRequestDetails.roomType:id,name')->orderBy('id', 'DESC')->paginate(getPaginate());
        return $query;
    }
}
