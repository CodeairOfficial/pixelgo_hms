<?php

namespace App\Http\Controllers\Api\Guest;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookingRequestDetail;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\BookedRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Stateless app availability API (Group 5). The web twin
     * (Guest\BookingController@availability) is session-based; this one
     * takes the hotel from the request instead of the session, so the app
     * can call it without a login: GET /api/guest/booking/availability
     * ?outlet_id=&booking_type=daily&checkin_date=&checkout_date=.
     *
     * Available rooms = active rooms - rooms booked for the nights in
     * [check-in, check-out) - rooms held by still-pending booking
     * requests over the same range. The check-out day itself is free:
     * BookedRoom rows are one per night, check-in..check-out-1.
     */
    public function availability(Request $request)
    {
        $request->validate([
            'outlet_id' => 'required_without:hotel_id|integer|exists:business_outlets,id',
            'hotel_id' => 'required_without:outlet_id|integer|exists:hotels,id',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'total_adult' => 'nullable|integer|min:0',
            'total_child' => 'nullable|integer|min:0',
            'rooms' => 'nullable|integer|min:1',
            'checkin_date' => 'required_without:duration_months|date',
            'checkout_date' => 'required_if:booking_type,daily|date|after_or_equal:checkin_date',
            'checkin_time' => 'required_if:booking_type,hourly',
            'checkout_time' => 'required_if:booking_type,hourly',
            'duration_months' => 'required_if:booking_type,monthly|integer|min:1'
        ]);

        // The hotel link is business_outlets.hotel_id (hotels has no
        // outlet_id column). A null hotel_id means the outlet has no
        // hotel attached, so there is nothing to check.
        if ($request->hotel_id) {
            $hotel = Hotel::findOrFail($request->hotel_id);
        } else {
            $outlet = BusinessOutlet::findOrFail($request->outlet_id);
            if (!$outlet->hotel_id) {
                return response()->json(['success' => false, 'message' => 'No hotel found for this outlet'], 404);
            }
            $hotel = Hotel::findOrFail($outlet->hotel_id);
        }

        $bookingType = $request->booking_type;
        $checkIn = $request->checkin_date ? Carbon::parse($request->checkin_date) : null;
        $checkOut = $request->checkout_date ? Carbon::parse($request->checkout_date) : null;
        $t1 = $request->checkin_time;
        $t2 = $request->checkout_time;
        $months = (int) ($request->duration_months ?? 0);

        if ($bookingType === 'daily') {
            $duration = max(1, $checkIn->diffInDays($checkOut));
        } elseif ($bookingType === 'hourly') {
            $start = Carbon::parse($request->checkin_date . ' ' . $t1);
            $end = Carbon::parse($request->checkout_date . ' ' . $t2);
            $duration = max(1, $start->diffInHours($end));
        } else {
            $duration = max(1, $months);
        }

        // Night range the request occupies. BookedRoom rows are one per
        // night, check-in..check-out-1, so the check-out day is free
        // (a same-day check-in/check-out still occupies that one night).
        // Monthly has no checkout date: the range runs check-in + months.
        $rangeEnd = null;
        if ($checkIn) {
            if ($bookingType === 'monthly') {
                $rangeEnd = $checkIn->copy()->addMonths($months)->subDay();
            } elseif ($checkOut) {
                $rangeEnd = $checkOut->copy()->subDay();
                if ($rangeEnd->lt($checkIn)) {
                    $rangeEnd = $checkIn->copy();
                }
            }
        }

        $roomTypesQuery = RoomType::where('hotel_id', $hotel->id)->active();
        if ($bookingType === 'daily') {
            $roomTypesQuery->dailyEnabled();
        } elseif ($bookingType === 'hourly') {
            $roomTypesQuery->hourlyEnabled();
        } else {
            $roomTypesQuery->monthlyEnabled();
        }
        $roomTypes = $roomTypesQuery->withCount('rooms')->get();

        $results = [];
        foreach ($roomTypes as $roomType) {
            $bookedRooms = BookedRoom::where('room_type_id', $roomType->id)
                ->where(function ($query) use ($bookingType, $checkIn, $rangeEnd) {
                    if (($bookingType === 'daily' || $bookingType === 'monthly') && $checkIn && $rangeEnd) {
                        $query->whereBetween('booked_for', [$checkIn, $rangeEnd]);
                    }
                })
                ->where(function ($query) use ($bookingType, $checkIn, $checkOut) {
                    if ($bookingType === 'hourly') {
                        $query->where('check_in_time', '<=', $checkOut)
                            ->where('check_out_time', '>=', $checkIn);
                    }
                })
                ->active()
                ->pluck('room_id')
                ->toArray();

            $availableRooms = Room::where('room_type_id', $roomType->id)
                ->where('status', Status::ENABLE)
                ->whereNotIn('id', $bookedRooms)
                ->count();

            // Group 5 inventory hold: rooms in still-pending booking
            // requests over the same nights are not available to a new
            // request. The hold lifts when the owner approves (the rooms
            // become real BookedRoom rows) or cancels the request.
            if ($checkIn && $rangeEnd) {
                $availableRooms = max(0, $availableRooms - $this->heldRooms($hotel->owner_id, $roomType->id, $checkIn, $rangeEnd));
            }

            if ($bookingType === 'hourly') {
                $price = $roomType->getHourlyPriceForDuration($duration);
            } elseif ($bookingType === 'monthly') {
                $price = $roomType->getMonthlyPriceForDuration($duration);
            } else {
                $price = $roomType->getDailyPriceForDuration($duration);
            }

            $results[] = [
                'id' => $roomType->id,
                'name' => $roomType->name,
                'available_rooms' => $availableRooms,
                'price' => (float) $price,
            ];
        }

        return response()->json([
            'success' => true,
            'booking_type' => $bookingType,
            'duration' => $duration,
            'hotel_id' => $hotel->id,
            'room_types' => $results
        ]);
    }

    /**
     * Rooms held by still-pending booking requests for this owner + room
     * type over [start, end]. A pending request holds its rooms until the
     * owner approves (rooms become real BookedRoom rows) or cancels it.
     */
    private function heldRooms(int $ownerId, int $roomTypeId, Carbon $start, Carbon $end): int
    {
        return (int) BookingRequestDetail::where('room_type_id', $roomTypeId)
            ->whereHas('bookingRequest', function ($q) use ($ownerId, $start, $end) {
                $q->where('status', Status::BOOKING_REQUEST_PENDING)
                    ->where('owner_id', $ownerId)
                    ->whereDate('check_in', '<', $end->toDateString())
                    ->whereDate('check_out', '>', $start->toDateString());
            })
            ->sum('number_of_rooms');
    }

    public function saveSelection(Request $request)
    {
        $request->validate([
            'booking_type' => 'required|in:daily,hourly,monthly',
            'room_type_id' => 'required|exists:room_types,id',
            'rooms' => 'required|integer|min:1',
            'checkin_date' => 'required_without:duration_months|date',
            'checkout_date' => 'required_if:booking_type,daily|date|after_or_equal:checkin_date',
            'checkin_time' => 'required_if:booking_type,hourly',
            'checkout_time' => 'required_if:booking_type,hourly',
            'duration_months' => 'required_if:booking_type,monthly|integer|min:1'
        ]);

        $roomType = RoomType::currentOwner()->findOrFail($request->room_type_id);

        $checkIn = $request->checkin_date ? Carbon::parse($request->checkin_date) : null;
        $checkOut = $request->checkout_date ? Carbon::parse($request->checkout_date) : null;
        $duration = 1;
        if ($request->booking_type === 'hourly') {
            $start = Carbon::parse($request->checkin_date . ' ' . $request->checkin_time);
            $end = Carbon::parse($request->checkout_date . ' ' . $request->checkout_time);
            $duration = max(1, $start->diffInHours($end));
            $price = $roomType->getHourlyPriceForDuration($duration) * (int) $request->rooms;
        } elseif ($request->booking_type === 'monthly') {
            $duration = (int) $request->duration_months;
            $price = $roomType->getMonthlyPriceForDuration($duration) * (int) $request->rooms;
        } else {
            $duration = max(1, $checkIn->diffInDays($checkOut));
            $price = $roomType->getDailyPriceForDuration($duration) * (int) $request->rooms;
        }

        session()->put('guest_booking_selection', [
            'booking_type' => $request->booking_type,
            'room_type_id' => $roomType->id,
            'room_type_name' => $roomType->name,
            'rooms' => (int) $request->rooms,
            'checkin_date' => $request->checkin_date,
            'checkout_date' => $request->checkout_date,
            'checkin_time' => $request->checkin_time,
            'checkout_time' => $request->checkout_time,
            'duration_months' => $request->duration_months,
            'price' => (float) $price,
        ]);

        return response()->json(['success' => true]);
    }

    public function checkoutData()
    {
        $data = session()->get('guest_booking_selection');
        if (!$data) {
            return response()->json(['success' => false], 404);
        }
        return response()->json(['success' => true, 'data' => $data]);
    }
}

