<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class BookingLookupController extends Controller
{
    public function lookup(Request $request)
    {
        $request->validate([
            'booking_number' => 'required|string|max:50',
            'last_name'      => 'required|string|min:2|max:100',
            'guest_phone'    => 'nullable|string|max:20',
            'guest_email'    => 'nullable|email|max:150',
        ]);

        $bookingNumber = trim((string) $request->booking_number);
        $rateKey = 'booking-lookup:' . $request->ip() . ':' . strtolower($bookingNumber);
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Too many lookup attempts. Please try again later.',
            ], 429);
        }

        // Group 5 (FA-066): load the relations that exist.
        $booking = Booking::where('booking_number', $bookingNumber)
            ->with([
                'hotel:id,name,business_type,owner_id',
                'bookedRooms.room.roomType:id,name',
                'guest:id,name,email,mobile',
            ])
            ->first();

        $guestName  = trim((string) ($booking?->guest?->name ?? $booking?->guest_name ?? ''));
        $guestPhone = preg_replace('/\D+/', '', (string) ($booking?->guest?->mobile ?? $booking?->guest_phone ?? ''));
        $guestEmail = strtolower(trim((string) ($booking?->guest?->email ?? $booking?->guest_email ?? '')));

        $needle = strtolower(trim((string) $request->last_name));
        $nameParts = preg_split('/\s+/', strtolower($guestName)) ?: [];
        $surname   = $nameParts ? end($nameParts) : '';

        $nameMatches = $guestName !== ''
            && strlen($needle) >= 2
            && (hash_equals($surname, $needle) || hash_equals(strtolower($guestName), $needle));

        $contactMatches = true;
        if ($request->filled('guest_phone')) {
            $reqPhone = preg_replace('/\D+/', '', (string) $request->guest_phone);
            $contactMatches = $guestPhone !== '' && strlen($reqPhone) >= 4
                && str_ends_with($guestPhone, substr($reqPhone, -4));
        } elseif ($request->filled('guest_email')) {
            $contactMatches = $guestEmail !== ''
                && hash_equals($guestEmail, strtolower(trim((string) $request->guest_email)));
        }

        if (!$booking || !$nameMatches || !$contactMatches) {
            RateLimiter::hit($rateKey, 60);
            // Unified error message prevents booking_number enumeration oracle.
            return response()->json([
                'status'  => 'error',
                'message' => 'Booking not found for the provided details',
            ], 404);
        }

        RateLimiter::clear($rateKey);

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
