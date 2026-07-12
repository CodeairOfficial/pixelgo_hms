<?php

namespace App\Http\Controllers\Guest;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\BookedRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function availability(Request $request)
    {
        $request->validate([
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

        $roomTypesQuery = RoomType::currentOwner()->active();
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
                ->where(function ($query) use ($bookingType, $checkIn, $checkOut) {
                    if ($bookingType === 'daily' || $bookingType === 'monthly') {
                        $query->whereBetween('booked_for', [$checkIn, $checkOut]);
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
            'room_types' => $results
        ]);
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

    public function downloadInvoice($booking_number, $hash)
    {
        $booking = \App\Models\Booking::where('booking_number', $booking_number)->with([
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
        ])->firstOrFail();

        $expectedHash = md5($booking->id . $booking->created_at);
        if ($hash !== $expectedHash) {
            abort(403, 'Unauthorized access to invoice');
        }

        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $booking->owner_id)->where('hotel_id', $booking->hotel_id)->where('module', 'hotel')->first();

        $data = ['booking' => $booking, 'moduleSetting' => $moduleSetting];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('partials.invoice', $data);

        return $pdf->download('Invoice-' . $booking->booking_number . '.pdf');
    }
}

