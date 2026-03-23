<?php

namespace App\Http\Controllers\Api\Owner\Events;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventBooking;
use App\Models\EventVenue;
use App\Models\EventPackage;
use Illuminate\Support\Facades\Validator;

class EventBookingController extends Controller
{
    public function dashboard()
    {
        $owner_id = auth()->user()->id;
        $venues = EventVenue::where('owner_id', $owner_id)->where('status', 1)->get();
        $packages = EventPackage::where('owner_id', $owner_id)->where('status', 1)->get();
        $recentBookings = EventBooking::where('owner_id', $owner_id)->with('venue')->latest()->take(10)->get();

        return responseSuccess('events_dashboard_data', ['Events dashboard fetched successfully'], [
            'venues' => $venues,
            'packages' => $packages,
            'recent_bookings' => $recentBookings,
        ]);
    }

    public function getBookings(Request $request)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $bookings = EventBooking::where('owner_id', $owner_id)->with('venue', 'package');

        if ($request->has('date')) {
            $bookings->whereDate('event_date', $request->date);
        }

        return responseSuccess('event_bookings_data', ['Event bookings fetched successfully'], $bookings->latest()->get());
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'venue_id' => 'required|exists:event_venues,id',
            'package_id' => 'nullable|exists:event_packages,id',
            'event_name' => 'required|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1',
            'hall_price' => 'required|numeric|min:0',
            'catering_price' => 'nullable|numeric|min:0',
            'decoration_price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $owner_id = getOwnerParentId() ?? auth()->user()->id;

        // Conflict check
        $conflict = EventBooking::where('venue_id', $request->venue_id)
            ->where('event_date', $request->event_date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })
            ->exists();

        if ($conflict) {
            return responseError('conflict_error', ['Venue is already booked for this time.'], 409);
        }

        $subtotal = $request->hall_price + ($request->catering_price ?? 0) + ($request->decoration_price ?? 0);
        $discount = $request->discount ?? 0;
        $tax = ($subtotal - $discount) * 0.18;
        $total = ($subtotal - $discount) + $tax;

        $booking = new EventBooking();
        $booking->owner_id = $owner_id;
        $booking->booking_number = 'BEO-' . strtoupper(uniqid());
        $booking->invoice_number = 'INV-E-' . strtoupper(uniqid());
        $booking->venue_id = $request->venue_id;
        $booking->package_id = $request->package_id;
        $booking->event_name = $request->event_name;
        $booking->event_date = $request->event_date;
        $booking->start_time = $request->start_time;
        $booking->end_time = $request->end_time;
        $booking->guest_count = $request->guest_count;
        $booking->hall_price = $request->hall_price;
        $booking->catering_price = $request->catering_price ?? 0;
        $booking->decoration_price = $request->decoration_price ?? 0;
        $booking->subtotal = $subtotal;
        $booking->discount = $discount;
        $booking->tax = $tax;
        $booking->total_amount = $total;
        $booking->paid_amount = 0;
        $booking->status = 'pending';
        $booking->save();

        return responseSuccess('event_booking_created', ['Event booking created successfully'], $booking);
    }

    public function addItem(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'item_name' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $booking = EventBooking::where('owner_id', $owner_id)->findOrFail($id);

        $itemTotal = $request->quantity * $request->unit_price;

        // Add to subtotal
        $booking->subtotal += $itemTotal;
        
        // Recalculate Tax (18%) and Grand Total
        $booking->tax = ($booking->subtotal - $booking->discount) * 0.18;
        $booking->total_amount = ($booking->subtotal - $booking->discount) + $booking->tax;
        
        $booking->save();

        // Save the item line (Assuming EventBookingItem model exists)
        \App\Models\EventBookingItem::create([
            'event_booking_id' => $booking->id,
            'item_name' => $request->item_name,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'total_price' => $itemTotal
        ]);

        return responseSuccess('item_added', ['Item added to BEO bill successfully'], $booking->fresh());
    }
}
