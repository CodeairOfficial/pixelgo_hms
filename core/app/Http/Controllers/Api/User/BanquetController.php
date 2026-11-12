<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventVenue;
use App\Models\EventBooking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class BanquetController extends Controller
{
    public function venues()
    {
        $venues = EventVenue::active()->get();
        return responseSuccess('venues_fetched', null, [
            'venues' => $venues
        ]);
    }

    public function checkAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'venue_id' => 'required|integer|exists:event_venues,id',
            'event_date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $date = Carbon::parse($request->event_date)->format('Y-m-d');
        $nowTime = Carbon::now()->format('H:i:s');
        $isToday = Carbon::parse($request->event_date)->isToday();

        // Find active bookings for that date
        $bookings = EventBooking::where('venue_id', $request->venue_id)
            ->where('event_date', $date)
            ->whereIn('status', ['confirmed', 'paid', 'approved'])
            ->orderBy('start_time')
            ->get();

        // Group 5 (FA-021): the old code only checked occupancy when the
        // date was today, so every future date answered "Available" even
        // with bookings on it. A date with any active booking is occupied
        // for that date; the bookings list shows the taken slots so the
        // caller can pick a free one.
        if ($bookings->isEmpty()) {
            return responseSuccess('venue_status', null, [
                'occupied' => false,
                'message' => 'Available',
                'bookings' => $bookings
            ]);
        }

        $slots = $bookings->map(function ($b) {
            return Carbon::parse($b->start_time)->format('h:i A') . ' - ' . Carbon::parse($b->end_time)->format('h:i A');
        })->implode(', ');

        $availableAfter = null;
        if ($isToday) {
            foreach ($bookings as $b) {
                if ($nowTime >= $b->start_time && $nowTime <= $b->end_time) {
                    $availableAfter = Carbon::parse($b->end_time)->format('h:i A');
                    break;
                }
            }
        }

        return responseSuccess('venue_status', null, [
            'occupied' => true,
            'message' => $availableAfter
                ? "Occupied. Available for book after {$availableAfter}"
                : "Booked on this date: {$slots}",
            'bookings' => $bookings
        ]);
    }

    public function quickBook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'venue_id' => 'required|integer|exists:event_venues,id',
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        // Buffer time in minutes (default 60 mins cleanup window between events)
        $bufferMins = 60;
        $reqStartBuffered = Carbon::parse($request->start_time)->subMinutes($bufferMins)->format('H:i:s');
        $reqEndBuffered   = Carbon::parse($request->end_time)->addMinutes($bufferMins)->format('H:i:s');

        // Hard Collision & Cleanup Buffer Lock
        $conflict = EventBooking::where('venue_id', $request->venue_id)
            ->where('event_date', $request->event_date)
            ->whereIn('status', ['confirmed', 'paid', 'approved', 'pending'])
            ->where(function ($query) use ($reqStartBuffered, $reqEndBuffered) {
                $query->whereBetween('start_time', [$reqStartBuffered, $reqEndBuffered])
                      ->orWhereBetween('end_time', [$reqStartBuffered, $reqEndBuffered])
                      ->orWhere(function ($q) use ($reqStartBuffered, $reqEndBuffered) {
                          $q->where('start_time', '<=', $reqStartBuffered)
                            ->where('end_time', '>=', $reqEndBuffered);
                      });
            })
            ->first();

        if ($conflict) {
            $conflictEndWithBuffer = Carbon::parse($conflict->end_time)->addMinutes($bufferMins)->format('h:i A');
            return responseError('booking_conflict', ["The selected venue is occupied or under post-event cleanup until {$conflictEndWithBuffer}. Please select a slot after this time."]);
        }

        $venue = EventVenue::find($request->venue_id);

        $booking = new EventBooking();
        $booking->owner_id = $venue->owner_id ?? 0;
        $booking->booking_number = 'BEO-' . strtoupper(uniqid());
        $booking->invoice_number = 'INV-' . strtoupper(uniqid());
        $booking->venue_id = $request->venue_id;
        $booking->event_name = $request->event_name;
        $booking->guest_name = $request->contact_person;
        $booking->guest_phone = $request->contact_phone;
        $booking->event_date = Carbon::parse($request->event_date)->format('Y-m-d');
        $booking->start_time = $request->start_time;
        $booking->end_time = $request->end_time;
        $booking->guest_count = $request->guest_count;
        $booking->status = 'pending'; // Pending Quotation creation by Vendor
        $booking->save();

        try {
            $notificationService = new \App\Services\NotificationService();
            $notificationService->notifyManagement(
                $booking->owner_id,
                'New Web Banquet Request',
                "New banquet booking for {$venue->name} on {$booking->event_date}."
            );
        } catch (\Exception $e) {
            \Log::error("Banquet notification error: " . $e->getMessage());
        }

        return responseSuccess('banquet_booked', ['Banquet booking time reserved successfully! Waiting for quotation.']);
    }
}
