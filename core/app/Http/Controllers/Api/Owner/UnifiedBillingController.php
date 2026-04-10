<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use Illuminate\Http\Request;

class UnifiedBillingController extends Controller
{
    public function verifyRoom(Request $request)
    {
        $request->validate([
            'room_number' => 'required'
        ]);

        $owner = auth()->user();

        // Find active booked room by room number for this owner
        $bookedRoom = BookedRoom::active()
            ->whereHas('room.roomType', function($q) use ($owner) {
                $q->where('owner_id', $owner->id);
            })
            ->whereHas('room', function($q) use ($request) {
                $q->where('room_number', $request->room_number);
            })
            ->with('booking', 'booking.user')
            ->first();

        if (!$bookedRoom || !$bookedRoom->booking) {
            return responseError('validation_error', ['Active booking not found for this room number']);
        }

        $booking = $bookedRoom->booking;

        return responseSuccess('room_verified', ['Room verified successfully'], [
            'booking_id' => $booking->id,
            'guest_name' => $booking->user ? $booking->user->fullname : $booking->guest_details->name ?? 'Guest',
            'room_number' => $request->room_number
        ]);
    }
}
