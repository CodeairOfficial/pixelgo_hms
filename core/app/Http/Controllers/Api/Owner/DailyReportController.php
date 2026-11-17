<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BarOrder;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\Hotel;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

/**
 * C8 — the one-page daily report. An owner reads it without any
 * customisation: outstanding, revenue, room nights, pickup, pace.
 * Every number is a live query; nothing is a placeholder.
 */
class DailyReportController extends Controller
{
    public function show(Request $request)
    {
        $owner = auth('sanctum')->user();
        $date = $request->input('date', now()->toDateString());
        $hotelId = $request->header('X-Property-Id') ?: $request->header('X-Hotel-Id');
        if (!$hotelId) {
            $hotel = Hotel::where('owner_id', $owner->id)->first();
            $hotelId = $hotel ? $hotel->id : null;
        }

        $bookingScope = function ($q) use ($owner, $hotelId) {
            if ($hotelId) {
                $q->where('hotel_id', $hotelId);
            } else {
                $q->where('owner_id', $owner->id);
            }
        };

        $totalRooms = Room::active()
            ->when($hotelId, fn ($q) => $q->whereIn('room_type_id', RoomType::where('hotel_id', $hotelId)->pluck('id')))
            ->when(!$hotelId, fn ($q) => $q->where('owner_id', $owner->id))
            ->count();

        // Room nights sold today = booked-room nights for the date.
        $roomNights = BookedRoom::whereHas('booking', $bookingScope)
            ->whereDate('booked_for', $date)
            ->where('status', '!=', Status::ROOM_CANCELED)
            ->count();

        $roomRevenue = (float) BookedRoom::whereHas('booking', $bookingScope)
            ->whereDate('booked_for', $date)
            ->where('status', '!=', Status::ROOM_CANCELED)
            ->sum('daily_price');

        $fnbRevenue = (float) RestaurantOrder::where('owner_id', $owner->id)->whereDate('created_at', $date)->sum('grand_total')
            + (float) BarOrder::where('owner_id', $owner->id)->whereDate('created_at', $date)->sum('total_amount');

        $paymentsCollected = (float) Deposit::where('owner_id', $owner->id)->whereDate('created_at', $date)->sum('amount');

        // Outstanding: every live booking with money still due.
        $outstandingBookings = Booking::where($bookingScope)
            ->whereIn('status', [Status::BOOKING_ACTIVE, Status::BOOKING_CHECKOUT])
            ->get()
            ->filter(fn (Booking $b) => $b->due_amount > 0)
            ->values();
        $outstandingTotal = round((float) $outstandingBookings->sum(fn (Booking $b) => $b->due_amount), 2);

        // Pickup: bookings created today (any future stay date).
        $pickup = Booking::where($bookingScope)
            ->whereDate('created_at', $date)
            ->count();
        $pickupRevenue = (float) Booking::where($bookingScope)
            ->whereDate('created_at', $date)
            ->get()->sum(fn (Booking $b) => $b->total_amount);

        // Pace: room nights booked for the next 7 days vs available.
        $paceStart = $date;
        $paceEnd = \Carbon\Carbon::parse($date)->addDays(7)->toDateString();
        $futureNights = BookedRoom::whereHas('booking', $bookingScope)
            ->whereDate('booked_for', '>=', $paceStart)
            ->whereDate('booked_for', '<', $paceEnd)
            ->where('status', '!=', Status::ROOM_CANCELED)
            ->count();
        $availableNights = $totalRooms * 7;
        $pace = $availableNights > 0 ? round($futureNights / $availableNights * 100, 1) : 0.0;

        $arrivals = Booking::where($bookingScope)
            ->where('status', Status::BOOKING_ACTIVE)
            ->whereDate('check_in', $date)
            ->with('guest:id,name')
            ->get()->map(fn (Booking $b) => [
                'booking_number' => $b->booking_number,
                'guest' => $b->guest?->name,
                'rooms' => $b->roomNumbersText(),
                'notes' => $b->reservationNotesText(),
            ]);
        $departures = Booking::where($bookingScope)
            ->where('status', Status::BOOKING_ACTIVE)
            ->whereDate('check_out', $date)
            ->get()->map(fn (Booking $b) => [
                'booking_number' => $b->booking_number,
                'rooms' => $b->roomNumbersText(),
                'due' => round((float) $b->due_amount, 2),
            ]);

        return responseSuccess('daily_report', ['Daily report fetched'], [
            'date' => $date,
            'occupancy' => [
                'total_rooms' => $totalRooms,
                'room_nights_sold' => $roomNights,
                'occupancy_rate' => $totalRooms > 0 ? round($roomNights / $totalRooms * 100, 1) : 0.0,
            ],
            'revenue' => [
                'room' => round($roomRevenue, 2),
                'fnb' => round($fnbRevenue, 2),
                'total' => round($roomRevenue + $fnbRevenue, 2),
                'payments_collected' => round($paymentsCollected, 2),
            ],
            'outstanding' => [
                'total' => $outstandingTotal,
                'bookings' => $outstandingBookings->map(fn (Booking $b) => [
                    'booking_number' => $b->booking_number,
                    'rooms' => $b->roomNumbersText(),
                    'due' => round((float) $b->due_amount, 2),
                ])->values()->all(),
            ],
            'pickup' => [
                'bookings_created_today' => $pickup,
                'pickup_revenue' => round($pickupRevenue, 2),
            ],
            'pace' => [
                'next_7_days_room_nights' => $futureNights,
                'available_room_nights' => $availableNights,
                'pace_percent' => $pace,
            ],
            'arrivals' => $arrivals,
            'departures' => $departures,
        ]);
    }
}
