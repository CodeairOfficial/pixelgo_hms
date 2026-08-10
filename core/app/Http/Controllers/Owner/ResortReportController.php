<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResortReportController extends Controller
{
    public function bookings()
    {
        $pageTitle = 'Resort Booking Reports';
        return view('owner.reports.resort.bookings', compact('pageTitle'));
    }

    public function revenue()
    {
        $pageTitle = 'Resort Revenue Reports';
        return view('owner.reports.resort.revenue', compact('pageTitle'));
    }
}
