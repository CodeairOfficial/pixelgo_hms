<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ResortBooking;

class ResortManageController extends Controller
{
    /**
     * Active bookings (Confirmed + Checked-In).
     */
    public function active()
    {
        $pageTitle = 'Active Resort Bookings';
        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->active()
            ->latest()
            ->paginate(getPaginate());

        $viewType = 'active';
        return view('owner.resort.manage.list', compact('pageTitle', 'bookings', 'viewType'));
    }

    /**
     * Pending bookings (Acknowledgement queue).
     */
    public function pending()
    {
        $pageTitle = 'Pending Resort Bookings';
        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->pending()
            ->latest()
            ->paginate(getPaginate());

        $viewType = 'pending';
        return view('owner.resort.manage.list', compact('pageTitle', 'bookings', 'viewType'));
    }

    /**
     * Today's bookings.
     */
    public function today()
    {
        $pageTitle = "Today's Resort Bookings";
        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->today()
            ->whereIn('status', [ResortBooking::CONFIRMED, ResortBooking::CHECKED_IN])
            ->latest()
            ->paginate(getPaginate());

        $viewType = 'today';
        return view('owner.resort.manage.list', compact('pageTitle', 'bookings', 'viewType'));
    }

    /**
     * Upcoming bookings (next 7 days).
     */
    public function upcoming()
    {
        $pageTitle = 'Upcoming Resort Bookings';
        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->upcoming()
            ->whereIn('status', [ResortBooking::CONFIRMED, ResortBooking::PENDING])
            ->orderBy('date', 'asc')
            ->paginate(getPaginate());

        $viewType = 'upcoming';
        return view('owner.resort.manage.list', compact('pageTitle', 'bookings', 'viewType'));
    }

    /**
     * Completed bookings.
     */
    public function completed()
    {
        $pageTitle = 'Completed Resort Bookings';
        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->completed()
            ->latest()
            ->paginate(getPaginate());

        $viewType = 'completed';
        return view('owner.resort.manage.list', compact('pageTitle', 'bookings', 'viewType'));
    }

    /**
     * Cancelled bookings.
     */
    public function cancelled()
    {
        $pageTitle = 'Cancelled Resort Bookings';
        $bookings = ResortBooking::currentOwner()
            ->with('user', 'package')
            ->cancelled()
            ->latest()
            ->paginate(getPaginate());

        $viewType = 'cancelled';
        return view('owner.resort.manage.list', compact('pageTitle', 'bookings', 'viewType'));
    }
}
