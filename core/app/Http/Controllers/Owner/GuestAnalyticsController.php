<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Http\Request;

class GuestAnalyticsController extends Controller
{
    public function dashboard(Request $request)
    {
        $pageTitle = 'Analytics Dashboard';
        return view('owner.analytics.dashboard', compact('pageTitle'));
    }

    public function index(Request $request)
    {
        $pageTitle = 'Guest Analytics';
        $from = $request->get('from');
        $to = $request->get('to');
        $hotelId = session()->get('active_hotel_id');

        $q = Booking::ownerOnly()
            ->when($hotelId, function($x) use ($hotelId){ $x->where('hotel_id', $hotelId); })
            ->when($from, function($x) use ($from){ $x->whereDate('created_at','>=',$from); })
            ->when($to, function($x) use ($to){ $x->whereDate('created_at','<=',$to); });

        $totalGuests = (clone $q)->distinct('guest_id')->count('guest_id');
        $repeatGuests = (clone $q)->select('guest_id')->groupBy('guest_id')->havingRaw('COUNT(*) > 1')->get()->count();
        $avgSpend = (clone $q)->avg('paid_amount');
        $topGuests = (clone $q)->selectRaw('guest_id, SUM(paid_amount) as total_paid')->groupBy('guest_id')->orderByDesc('total_paid')->limit(10)->get();

        return view('owner.analytics.guests', compact('pageTitle','from','to','totalGuests','repeatGuests','avgSpend','topGuests'));
    }
}

