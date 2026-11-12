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
}
