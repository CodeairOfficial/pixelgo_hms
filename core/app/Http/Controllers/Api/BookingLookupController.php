<?php

namespace App\Http\Controllers\Api;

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

        $booking = Booking::where('booking_number', $request->booking_number)
            ->with([
                'hotel:id,name,business_type,owner_id',
                'hotel.owner:id,firstname,lastname',
                'rooms:id,room_number,room_type_id',
                'rooms.roomType:id,name',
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
            'status' => $booking->is_active ? 'active' : ($booking->is_canceled ? 'cancelled' : 'completed'),
            'hotel' => [
                'id' => $booking->hotel->id,
                'name' => $booking->hotel->name,
                'business_type' => $booking->hotel->business_type,
                'owner_name' => $booking->hotel->owner ? $booking->hotel->owner->fullname : '',
            ],
            'rooms' => $booking->rooms->map(function ($room) {
                return [
                    'id' => $room->id,
                    'number' => $room->room_number,
                    'type' => $room->roomType->name ?? '',
                ];
            }),
        ];

        return response()->json(['status' => 'success', 'data' => $data]);
    }
}
