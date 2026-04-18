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

        $isOccupied = false;
        $availableAfter = null;

        if ($isToday) {
            foreach ($bookings as $b) {
                if ($nowTime >= $b->start_time && $nowTime <= $b->end_time) {
                    $isOccupied = true;
                    $availableAfter = Carbon::parse($b->end_time)->format('h:i A');
                    break;
                }
            }
            
            // Output literal string requirement if occupied
            if ($isOccupied) {
                return responseSuccess('venue_status', null, [
                    'occupied' => true,
                    'message' => "Occupied. Available for book after {$availableAfter}",
                    'bookings' => $bookings
                ]);
            }
        }

        return responseSuccess('venue_status', null, [
            'occupied' => false,
            'message' => 'Available',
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

        // Hard Collision Prevention
        $conflict = EventBooking::where('venue_id', $request->venue_id)
            ->where('event_date', $request->event_date)
            ->whereIn('status', ['confirmed', 'paid', 'approved'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->first();

        if ($conflict) {
            $conflictEnd = Carbon::parse($conflict->end_time)->format('h:i A');
            return responseError('booking_conflict', ["The selected venue is occupied up until {$conflictEnd}. Please book after this time."]);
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
