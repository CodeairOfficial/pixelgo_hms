<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingLookupController extends Controller
{
    public function lookup(Request $request)
    {
        $request->validate([
            'booking_number' => 'required|string|max:50',
            'last_name' => 'required|string|max:100',
        ]);

        // Group 5 (FA-066): load the relations that exist. The old code
        // eager-loaded `rooms` / `rooms.roomType`, but Booking has no
        // `rooms` relation (it has bookedRooms), so every lookup threw.
        // Status comes from the integer status column, not the
        // nonexistent is_active / is_canceled accessors.
        $booking = Booking::where('booking_number', $request->booking_number)
            ->with([
                'hotel:id,name,business_type,owner_id',
                'hotel.owner:id,firstname,lastname',
                'bookedRooms.room.roomType:id,name',
                'guest:id,name,email,mobile',
            ])
            ->first();

        if (!$booking) {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking not found',
            ], 404);
        }

        // Verify last name matches
        $guestName = $booking->guest->name ?? $booking->guest_name ?? '';
        if ($request->last_name && !str_contains(strtolower($guestName), strtolower($request->last_name))) {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking not found for the provided details',
            ], 404);
        }

        $data = [
            'id' => $booking->id,
            'booking_number' => $booking->booking_number,
            'check_in' => $booking->check_in,
            'check_out' => $booking->check_out,
            'guest_name' => $guestName,
            'total_amount' => (float) $booking->total_amount,
            'paid_amount' => (float) $booking->paid_amount,
            'status' => (int) $booking->status === Status::BOOKING_CANCELED
                ? 'cancelled'
                : ((int) $booking->status === Status::BOOKING_CHECKOUT ? 'completed' : 'active'),
            'hotel' => $booking->hotel ? [
                'id' => $booking->hotel->id,
                'name' => $booking->hotel->name,
                'business_type' => $booking->hotel->business_type,
                'owner_name' => $booking->hotel->owner ? $booking->hotel->owner->fullname : '',
            ] : null,
            // Group 5 (FA-066): one entry per room. BookedRoom has one row
            // per NIGHT, so mapping it directly listed the same room once
            // per night (a 2-room x 2-night booking showed 4 rooms).
            'rooms' => $booking->bookedRooms->unique('room_id')->values()->map(function ($bookedRoom) {
                return [
                    'id' => $bookedRoom->room_id,
                    'number' => $bookedRoom->room ? $bookedRoom->room->room_number : $bookedRoom->room_number,
                    'type' => $bookedRoom->room && $bookedRoom->room->roomType ? $bookedRoom->room->roomType->name : ($bookedRoom->roomType ? $bookedRoom->roomType->name : ''),
                ];
            }),
        ];

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    /**
     * S4-19: verify a booking number exists, for deep links and typed
     * URLs landing on the confirmation screen. Public, like lookup, but
     * it returns no guest identity — only the facts the confirmation
     * screen renders (number, status, property, dates, total). A number
     * that matches nothing returns 404 so the app shows a not-found
     * state instead of a fake "Booking confirmed" screen. Hotel
     * bookings (Booking) and banquet bookings (EventBooking, BEO-…)
     * are both covered.
     */
    public function verify(string $number)
    {
        $number = trim($number);
        if ($number === '') {
            return response()->json(['status' => 'error', 'message' => 'Booking not found'], 404);
        }

        $booking = Booking::where('booking_number', $number)
            ->with('hotel:id,name')
            ->first();
        if ($booking) {
            return response()->json(['status' => 'success', 'data' => [
                'booking_number' => $booking->booking_number,
                'status' => (int) $booking->status === Status::BOOKING_CANCELED
                    ? 'cancelled'
                    : ((int) $booking->status === Status::BOOKING_CHECKOUT ? 'completed' : 'active'),
                'hotel_name' => $booking->hotel?->name,
                'check_in' => $booking->check_in,
                'check_out' => $booking->check_out,
                'total_amount' => (float) $booking->total_amount,
            ]]);
        }

        $event = \App\Models\EventBooking::where('booking_number', $number)->first();
        if ($event) {
            $venue = $event->venue_id ? \App\Models\EventVenue::find($event->venue_id) : null;
            // Some banquet rows carry no venue (legacy/test data) — fall
            // back to the hotel name when one is linked.
            $hotelName = $venue?->name
                ?? ($event->hotel_id ? \App\Models\Hotel::find($event->hotel_id)?->name : null);
            return response()->json(['status' => 'success', 'data' => [
                'booking_number' => $event->booking_number,
                'status' => $event->status ?? 'pending',
                'hotel_name' => $hotelName,
                'check_in' => $event->event_date,
                'check_out' => $event->end_date,
                'total_amount' => (float) $event->total_amount,
            ]]);
        }

        return response()->json(['status' => 'error', 'message' => 'Booking not found'], 404);
    }
}
