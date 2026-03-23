<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventBooking;
use App\Models\EventVenue;
use App\Models\EventPackage;
use Carbon\Carbon;

class EventBookingController extends Controller
{
    public function index()
    {
        
        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $bookings = EventBooking::where('owner_id', $owner_id)->with('venue', 'package')->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings]);
    }

    public function create()
    {
        
        $owner_id = getOwnerParentId();
        $venues = EventVenue::where('owner_id', $owner_id)->where('status', 1)->get();
        $packages = EventPackage::where('owner_id', $owner_id)->where('status', 1)->get();
        return responseSuccess('success', ['Data fetched successfully'], ['venues' => $venues, 'packages' => $packages]);
    }

    public function store(Request $request)
    {
        $request->validate([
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

        $owner_id = getOwnerParentId();

        // Check for double booking
        $conflict = EventBooking::where('venue_id', $request->venue_id)
            ->where('event_date', $request->event_date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
            })
            ->exists();

        if ($conflict) {
            return responseError('validation_error', ['The selected venue is already booked for this time slot.']);
            return back()->withNotify($notify)->withInput();
        }

        $subtotal = $request->hall_price + ($request->catering_price ?? 0) + ($request->decoration_price ?? 0);
        $discount = $request->discount ?? 0;
        $tax = ($subtotal - $discount) * 0.18; // 18% GST default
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

        return responseSuccess('success', ['Event Booking created successfully.']);
        return redirect()->route('owner.features.events.bookings.index')->withNotify($notify);
    }

    public function beo($id)
    {
        
        $owner_id = getOwnerParentId();
        $booking = EventBooking::where('owner_id', $owner_id)->with('venue', 'package')->findOrFail($id);
        return responseSuccess('success', ['Data fetched successfully'], ['booking' => $booking]);
    }
}
