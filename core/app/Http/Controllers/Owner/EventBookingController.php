<?php

namespace App\Http\Controllers\Owner;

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
        $pageTitle = 'Event Bookings';
        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $bookings = EventBooking::where('owner_id', $owner_id)->with('venue', 'package')->latest()->paginate(getPaginate());
        $venues = EventVenue::where('owner_id', $owner_id)->where('status', 1)->get();
        return view('owner.events.bookings.index', compact('pageTitle', 'bookings', 'venues'));
    }

    public function create()
    {
        $pageTitle = 'Create Event Booking';
        $owner_id = getOwnerParentId();
        $venues = EventVenue::where('owner_id', $owner_id)->where('status', 1)->get();
        $packages = EventPackage::where('owner_id', $owner_id)->where('status', 1)->get();
        return view('owner.events.bookings.create', compact('pageTitle', 'venues', 'packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venue_id' => 'required|exists:event_venues,id',
            'package_id' => 'nullable|exists:event_packages,id',
            'event_name' => 'nullable|string|max:255',
            'guest_name' => 'nullable|string|max:255',
            'guest_phone' => 'nullable|string|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'guest_count' => 'required|integer|min:1',
            'hall_price' => 'nullable|numeric|min:0',
            'catering_price' => 'nullable|numeric|min:0',
            'decoration_price' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'customer_gstin' => 'nullable|string|max:15',
            'place_of_supply' => 'nullable|string|max:2',
        ]);

        $owner_id = getOwnerParentId();

        $venue = EventVenue::where('owner_id', $owner_id)->where('id', $request->venue_id)->first();
        if (!$venue) {
            $notify[] = ['error', 'Selected venue does not belong to your property.'];
            return back()->withNotify($notify)->withInput();
        }

        if ($request->filled('package_id')) {
            $package = EventPackage::where('owner_id', $owner_id)->where('id', $request->package_id)->first();
            if (!$package) {
                $notify[] = ['error', 'Selected package does not belong to your property.'];
                return back()->withNotify($notify)->withInput();
            }
        }

        if (!empty($venue->capacity) && (int) $request->guest_count > (int) $venue->capacity) {
            $notify[] = ['error', "Guest count exceeds venue capacity ({$venue->capacity})."];
            return back()->withNotify($notify)->withInput();
        }

        $startTime = $request->start_time ?? '09:00:00';
        $endTime   = $request->end_time ?? '18:00:00';

        $booking = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $owner_id, $venue, $startTime, $endTime) {
            EventVenue::where('id', $venue->id)->lockForUpdate()->first();

            $conflict = EventBooking::where('venue_id', $venue->id)
                ->where('event_date', $request->event_date)
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                return null;
            }

            // Calculate pricing
            $hallPrice = $request->hall_price ?: ($venue->price ?? 0);
            $subtotal  = $hallPrice + ($request->catering_price ?? 0) + ($request->decoration_price ?? 0);
            $discount  = $request->discount ?? 0;

            $taxPercentage = 18.0;
            $taxable       = max(0, $subtotal - $discount);
            $tax           = $taxable * ($taxPercentage / 100);

            $splits     = \App\Lib\TaxHelper::computeGstSplit($taxable, $taxPercentage, 'intra');
            $cgstAmount = $splits['cgst'];
            $sgstAmount = $splits['sgst'];
            $total      = $taxable + $tax;

            $booking = new EventBooking();
            $booking->owner_id = $owner_id;
            $booking->booking_number = 'BEO-' . strtoupper(uniqid());
            $booking->invoice_number = 'INV-E-' . strtoupper(uniqid());
            $booking->gst_invoice_number = \App\Lib\TaxHelper::generateGstInvoiceNumber(EventBooking::class, $owner_id, 'GST');
            $booking->venue_id = $venue->id;
            $booking->package_id = $request->package_id;
            $booking->event_name = $request->event_name;
            $booking->guest_name = $request->guest_name;
            $booking->guest_phone = $request->guest_phone;
            $booking->event_date = $request->event_date;
            $booking->start_time = $startTime;
            $booking->end_time = $endTime;
            $booking->guest_count = $request->guest_count;
            $booking->hall_price = $hallPrice;
            $booking->catering_price = $request->catering_price ?? 0;
            $booking->decoration_price = $request->decoration_price ?? 0;
            $booking->subtotal = $subtotal;
            $booking->discount = $discount;
            $booking->tax = $tax;
            $booking->cgst_amount = $cgstAmount;
            $booking->sgst_amount = $sgstAmount;
            $booking->igst_amount = 0;
            $booking->customer_gstin = $request->customer_gstin;
            $booking->place_of_supply = $request->place_of_supply;
            $booking->tax_percent = $taxPercentage;
            $booking->total_amount = $total;
            $booking->paid_amount = 0;
            $booking->hsn_code = '996311';
            $booking->status = 'pending';
            $booking->save();

            return $booking;
        });

        if (!$booking) {
            $notify[] = ['error', 'The selected venue is already booked for this time slot.'];
            return back()->withNotify($notify)->withInput();
        }


        $notify[] = ['success', 'Event Booking created successfully.'];
        return redirect()->route('owner.features.events.bookings.index')->withNotify($notify);
    }

    public function beo($id)
    {
        $pageTitle = 'Banquet Event Order';
        $owner_id = getOwnerParentId();
        $booking = EventBooking::where('owner_id', $owner_id)->with('venue', 'package')->findOrFail($id);
        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $owner_id)->where('hotel_id', $booking->hotel_id)->where('module', 'events')->first();
        return view('owner.events.bookings.beo', compact('pageTitle', 'booking', 'moduleSetting'));
    }

    /**
     * Record a payment against an event/banquet booking.
     */
    public function recordPayment(Request $request, $id)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,upi,bank_transfer',
        ]);

        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $booking = EventBooking::where('owner_id', $owner_id)->findOrFail($id);

        $newTotal = $booking->paid_amount + $request->amount;
        $booking->paid_amount = min($newTotal, $booking->total_amount);
        $booking->payment_method = $request->payment_method;

        if ($booking->paid_amount >= $booking->total_amount) {
            $booking->payment_status = 'paid';
        } else {
            $booking->payment_status = 'partial';
        }

        $booking->save();

        $notify[] = ['success', 'Payment of ' . getAmount($request->amount) . ' recorded successfully'];
        return back()->withNotify($notify);
    }
}
