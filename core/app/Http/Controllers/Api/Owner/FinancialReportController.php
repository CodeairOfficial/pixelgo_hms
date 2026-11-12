<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\PaymentLog;
use App\Models\Transaction;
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

        // Group 9 (FA-095): the old response carried only booking +
        // restaurant revenue in camelCase, so the app (which reads
        // snake_case total_revenue / restaurant_revenue / bar_revenue /
        // pending_receivables / refunds / recent_transactions) showed 0
        // on every field. Add the snake_case keys the app reads, plus
        // bar revenue, restaurant + bar dues, refunds and recent
        // transactions, on the same from/to range.
        $restaurantDue = DB::table('restaurant_orders as o')
            ->where(function($q){ $q->where('o.owner_id', getOwnerParentId())->orWhere('o.vendor_id', getOwnerParentId()); })
            ->when(session()->get('active_hotel_id'), function($q){ $q->where('o.hotel_id', session()->get('active_hotel_id')); })
            ->when($from, function($q) use ($from){ $q->whereDate('o.created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('o.created_at','<=',$to); })
            ->sum(DB::raw('GREATEST(o.grand_total - o.paid_amount, 0)'));
        $barRevenue = DB::table('bar_orders')
            ->where('owner_id', getOwnerParentId())
            ->whereIn('payment_status', ['paid', 'room_charge'])
            ->when(session()->get('active_hotel_id'), function($q){ $q->where('hotel_id', session()->get('active_hotel_id')); })
            ->when($from, function($q) use ($from){ $q->whereDate('created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('created_at','<=',$to); })
            ->sum('total_amount');
        $barDue = DB::table('bar_orders')
            ->where('owner_id', getOwnerParentId())
            ->whereIn('payment_status', ['pending', 'room_charge'])
            ->when(session()->get('active_hotel_id'), function($q){ $q->where('hotel_id', session()->get('active_hotel_id')); })
            ->when($from, function($q) use ($from){ $q->whereDate('created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('created_at','<=',$to); })
            ->sum(DB::raw('GREATEST(total_amount - paid_amount, 0)'));
        $refunds = PaymentLog::currentOwner()
            ->where('type', 'BOOKING_PAYMENT_RETURNED')
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->sum('amount');
        $recentTransactions = Transaction::currentOwner()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->orderByDesc('id')
            ->take(10)
            ->get(['trx', 'trx_type', 'amount', 'details', 'created_at']);
        $totalRevenue = (float) $bookingRevenue + (float) $restaurantRevenue + (float) $barRevenue;
        $pendingReceivables = (float) $bookingDue + (float) $restaurantDue + (float) $barDue;

        return responseSuccess('success', ['Data fetched successfully'], ['hotels' => $hotels, 'from' => $from, 'to' => $to, 'bookingsCount' => $bookingsCount, 'bookingRevenue' => $bookingRevenue, 'bookingPaid' => $bookingPaid, 'bookingDue' => $bookingDue, 'restaurantRevenue' => $restaurantRevenue, 'combined' => $combined, 'total_revenue' => $totalRevenue, 'bar_revenue' => $barRevenue, 'pending_receivables' => $pendingReceivables, 'refunds' => $refunds, 'recent_transactions' => $recentTransactions]);
    }
}
