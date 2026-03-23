<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        
        $from = $request->get('from');
        $to = $request->get('to');
        $hotels = Hotel::ownerOnly()->orderBy('name')->get();

        $booking = Booking::ownerOnly()
            ->when(session()->get('active_hotel_id'), function($q){ $q->where('hotel_id', session()->get('active_hotel_id')); })
            ->when($from, function($q) use ($from){ $q->whereDate('created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('created_at','<=',$to); });

        $bookingsCount = (clone $booking)->count();
        $bookingRevenue = (clone $booking)
            ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
            ->value('revenue') ?? 0;
        $bookingPaid = (clone $booking)->sum('paid_amount');
        $bookingDue = max(0, (float)$bookingRevenue - (float)$bookingPaid);

        $restaurantRevenue = DB::table('restaurant_order_payments as p')
            ->join('restaurant_orders as o', 'o.id','=','p.order_id')
            ->where(function($q){ $q->where('o.owner_id', getOwnerParentId())->orWhere('o.vendor_id', getOwnerParentId()); })
            ->when(session()->get('active_hotel_id'), function($q){ $q->where('o.hotel_id', session()->get('active_hotel_id')); })
            ->when($from, function($q) use ($from){ $q->whereDate('p.created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('p.created_at','<=',$to); })
            ->sum('p.amount');

        $combined = (float)$bookingPaid + (float)$restaurantRevenue;

        return responseSuccess('success', ['Data fetched successfully'], ['hotels' => $hotels, 'from' => $from, 'to' => $to, 'bookingsCount' => $bookingsCount, 'bookingRevenue' => $bookingRevenue, 'bookingPaid' => $bookingPaid, 'bookingDue' => $bookingDue, 'restaurantRevenue' => $restaurantRevenue, 'combined' => $combined]);
    }
}
