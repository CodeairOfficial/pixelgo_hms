<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventPackage;
use App\Models\EventVenue;
use App\Models\EventBooking;
use App\Services\BanquetAvailabilityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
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

    /** GET /api/user/banquets/venues/{venueId}/packages — packages for a venue. */
    public function packages($venueId)
    {
        $venue = EventVenue::find($venueId);
        if (!$venue) {
            return responseError('not_found', ['Venue not found'], 404);
        }

        $packages = EventPackage::where(function ($q) use ($venue) {
            $q->where('venue_id', $venue->id)->orWhere('owner_id', $venue->owner_id);
        })->where('status', 1)->orderBy('price')->get();

        return responseSuccess('packages_fetched', null, [
            'venue' => $venue,
            'packages' => $packages,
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
        $availability = app(BanquetAvailabilityService::class);

        $bookings = EventBooking::where('venue_id', $request->venue_id)
            ->where('event_date', $date)
            ->whereIn('status', ['confirmed', 'paid', 'approved'])
            ->orderBy('start_time')
            ->get();

        // A2: live availability always offers the next free date, so a
        // "booked" answer is never a dead end.
        $alternativeDate = $availability->nextAvailableDate((int) $request->venue_id, $date);

        if ($bookings->isEmpty()) {
            return responseSuccess('venue_status', null, [
                'occupied' => false,
                'message' => 'Available',
                'bookings' => $bookings,
                'alternative_date' => $alternativeDate,
            ]);
        }

        $slots = $availability->takenSlotsLabel($bookings);

        return responseSuccess('venue_status', null, [
            'occupied' => true,
            'message' => "Booked on this date: {$slots}",
            'bookings' => $bookings,
            'alternative_date' => $alternativeDate,
        ]);
    }

    public function quickBook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'venue_id' => 'required|integer|exists:event_venues,id',
            'package_id' => 'nullable|integer|exists:event_packages,id',
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:event_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1',
            'contact_person' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $venue = EventVenue::find($request->venue_id);
        $availability = app(BanquetAvailabilityService::class);

        // Venue capacity (0 = no cap set on the venue).
        if ($venue->capacity > 0 && (int) $request->guest_count > (int) $venue->capacity) {
            return response()->json([
                'remark' => 'capacity_exceeded',
                'status' => 'error',
                'message' => ['error' => ["This venue seats at most {$venue->capacity} guests; you asked for {$request->guest_count}."]],
                'data' => ['capacity' => (int) $venue->capacity, 'requested_guests' => (int) $request->guest_count],
            ], 422);
        }

        // ── A2: package pricing ────────────────────────────────────
        // flat = one price per booking; per_guest = price x guest_count.
        $package = null;
        $packagePrice = 0.0;
        if ($request->package_id) {
            $package = EventPackage::where('id', $request->package_id)->where('status', 1)->first();
            if (!$package) {
                return responseError('validation_error', ['The selected package is not available.']);
            }
            $packagePrice = $package->pricing_type === 'per_guest'
                ? round((float) $package->price * (int) $request->guest_count, 2)
                : round((float) $package->price, 2);
        }

        // ── A2: multi-day support ──────────────────────────────────
        $startDate = Carbon::parse($request->event_date);
        $endDate = $request->end_date ? Carbon::parse($request->end_date) : $startDate->copy();
        $days = max(1, $startDate->diffInDays($endDate) + 1);

        // ── A2: slot-conflict engine, checked for EVERY day ────────
        // A double-booking attempt is rejected with a clear message and
        // the next free date offered.
        $conflictDay = null;
        $conflict = null;
        $day = $startDate->copy();
        while ($day->lte($endDate)) {
            $found = $availability->conflictsFor(
                (int) $request->venue_id,
                $day->toDateString(),
                $request->start_time,
                $request->end_time
            );
            if ($found->isNotEmpty()) {
                $conflictDay = $day->toDateString();
                $conflict = $found->first();
                break;
            }
            $day->addDay();
        }

        if ($conflict) {
            $bufferMins = $availability->bufferMinutes();
            $conflictEndWithBuffer = Carbon::parse($conflict->end_time)->addMinutes($bufferMins)->format('h:i A');
            $alternativeDate = $availability->nextAvailableDate((int) $request->venue_id, $conflictDay);

            return response()->json([
                'remark' => 'booking_conflict',
                'status' => 'error',
                'message' => ['error' => ["The selected venue is occupied on {$conflictDay} or under post-event cleanup until {$conflictEndWithBuffer}. Please select a slot after this time."]],
                'data' => [
                    'conflict_date' => $conflictDay,
                    'conflict_slot' => Carbon::parse($conflict->start_time)->format('h:i A') . ' - ' . Carbon::parse($conflict->end_time)->format('h:i A'),
                    'alternative_date' => $alternativeDate,
                ],
            ], 409);
        }

        // ── Pricing: venue daily rate x days + package ─────────────
        $hallPrice = round((float) ($venue->daily_price ?: 0) * $days, 2);
        if ($hallPrice <= 0 && (float) ($venue->hourly_price ?: 0) > 0) {
            $hours = Carbon::parse($request->start_time)->diffInHours(Carbon::parse($request->end_time));
            $hallPrice = round((float) $venue->hourly_price * max(1, $hours) * $days, 2);
        }
        $totalAmount = round($hallPrice + $packagePrice, 2);

        $booking = DB::transaction(function () use ($request, $venue, $package, $startDate, $endDate, $days, $hallPrice, $packagePrice, $totalAmount) {
            $booking = new EventBooking();
            $booking->owner_id = $venue->owner_id ?? 0;
            $booking->booking_number = 'BEO-' . strtoupper(uniqid());
            $booking->invoice_number = 'INV-' . strtoupper(uniqid());
            $booking->venue_id = $request->venue_id;
            $booking->package_id = $package?->id;
            $booking->event_name = $request->event_name;
            $booking->guest_name = $request->contact_person;
            $booking->guest_phone = $request->contact_phone;
            $booking->event_date = $startDate->format('Y-m-d');
            $booking->end_date = $endDate->format('Y-m-d');
            $booking->start_time = $request->start_time;
            $booking->end_time = $request->end_time;
            $booking->guest_count = $request->guest_count;
            $booking->hall_price = $hallPrice;
            $booking->subtotal = $totalAmount;
            $booking->total_amount = $totalAmount;
            $booking->status = 'pending'; // Pending Quotation creation by Vendor
            $booking->save();

            return $booking;
        });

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

        // A2: banquet booking confirmation — the real booking number,
        // price breakup and deep link, so the app can show a dedicated
        // confirmation screen instead of a bare toast.
        return responseSuccess('banquet_booked', ['Banquet booking time reserved successfully! Waiting for quotation.'], [
            'booking' => $booking,
            'booking_number' => $booking->booking_number,
            'venue_name' => $venue->name,
            'event_date' => $booking->event_date,
            'end_date' => $booking->end_date,
            'days' => $days,
            'package_name' => $package?->name,
            'price_breakup' => [
                'hall_price' => $hallPrice,
                'package_price' => $packagePrice,
                'total_amount' => $totalAmount,
            ],
            'deep_link' => 'pixelgo://booking/' . $booking->booking_number,
            'confirmation_url' => '/guest/booking/' . $booking->booking_number,
        ]);
    }
}
