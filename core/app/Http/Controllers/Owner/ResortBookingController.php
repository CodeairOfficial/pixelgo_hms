<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ResortBooking;
use Illuminate\Http\Request;

class ResortBookingController extends Controller
{
    public function index()
    {
        $pageTitle = 'Resort Bookings';
        $bookings = ResortBooking::where('owner_id', authOwner()->id)->with('user', 'package')->latest()->paginate(getPaginate());
        return view('owner.resort.booking.index', compact('pageTitle', 'bookings'));
    }

    public function detail($id)
    {
        $booking = ResortBooking::where('owner_id', authOwner()->id)->with('user', 'package', 'bookingActivities.activity')->findOrFail($id);
        $pageTitle = 'Booking Details - ' . $booking->booking_number;
        return view('owner.resort.booking.detail', compact('pageTitle', 'booking'));
    }
}
