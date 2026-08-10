<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BanquetReportController extends Controller
{
    public function bookings()
    {
        $pageTitle = 'Banquet Booking Reports';
        return view('owner.reports.banquet.bookings', compact('pageTitle'));
    }

    public function revenue()
    {
        $pageTitle = 'Banquet Revenue Reports';
        return view('owner.reports.banquet.revenue', compact('pageTitle'));
    }
}
