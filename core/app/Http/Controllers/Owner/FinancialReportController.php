<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\OwnerBusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Financial Reports';
        $from = $request->get('from');
        $to = $request->get('to');
        $hotels = Hotel::ownerOnly()->orderBy('name')->get();
        $selectedHotel = $request->get('hotel_id', session()->get('active_hotel_id'));

        // Apply filters dynamically based on selected outlet (hotel_id)
        $booking = Booking::ownerOnly()
            ->when($selectedHotel && $selectedHotel !== 'all', function($q) use ($selectedHotel){ $q->where('hotel_id', $selectedHotel); })
            ->when($from, function($q) use ($from){ $q->whereDate('created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('created_at','<=',$to); });

        $bookingsCount = (clone $booking)->count();
        $bookingRevenue = (clone $booking)
            ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
            ->value('revenue') ?? 0;
        $bookingPaid = (clone $booking)->sum('paid_amount');
        $bookingDue = max(0, (float)$bookingRevenue - (float)$bookingPaid);

        $restaurantRevenue = DB::table('restaurant_orders as o')
            ->where(function($q){ $q->where('o.owner_id', getOwnerParentId())->orWhere('o.vendor_id', getOwnerParentId()); })
            ->when($selectedHotel && $selectedHotel !== 'all', function($q) use ($selectedHotel){ $q->where('o.hotel_id', $selectedHotel); })
            ->when($from, function($q) use ($from){ $q->whereDate('o.created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('o.created_at','<=',$to); })
            ->sum('o.paid_amount');

        $barRevenue = DB::table('bar_orders as o')
            ->where('o.owner_id', getOwnerParentId())
            ->when($selectedHotel && $selectedHotel !== 'all', function($q) use ($selectedHotel){ $q->where('o.hotel_id', $selectedHotel); })
            ->when($from, function($q) use ($from){ $q->whereDate('o.created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('o.created_at','<=',$to); })
            ->sum('o.paid_amount');

        $banquetRevenue = DB::table('event_bookings as b')
            ->where('b.owner_id', getOwnerParentId())
            ->when($selectedHotel && $selectedHotel !== 'all', function($q) use ($selectedHotel){ $q->where('b.hotel_id', $selectedHotel); })
            ->when($from, function($q) use ($from){ $q->whereDate('b.created_at','>=',$from); })
            ->when($to, function($q) use ($to){ $q->whereDate('b.created_at','<=',$to); })
            ->sum('b.paid_amount');

        $combined = (float)$bookingPaid + (float)$restaurantRevenue + (float)$barRevenue + (float)$banquetRevenue;

        return view('owner.reports.financial', compact('pageTitle','hotels','from','to','bookingsCount','bookingRevenue','bookingPaid','bookingDue','restaurantRevenue','barRevenue','banquetRevenue','combined', 'selectedHotel'));
    }

    public function exportPdf(Request $request)
    {
        $ownerId = getOwnerParentId() ?? authOwner()->id;
        $from = $request->get('from');
        $to = $request->get('to');
        $selectedHotel = $request->get('hotel_id', 'all');

        $query = Hotel::where('owner_id', $ownerId)->orderBy('name');
        if ($selectedHotel && $selectedHotel !== 'all') {
            $query->where('id', $selectedHotel);
        }
        $outlets = $query->get();

        $reportData = [];
        $grandTotal = 0;

        foreach ($outlets as $outlet) {
            $hotelId = $outlet->id;

            // Fetch dynamic business setting for this outlet's hotel module
            $setting = OwnerBusinessSetting::where('owner_id', $ownerId)
                ->where('hotel_id', $hotelId)
                ->where('module', 'hotel')
                ->first();

            $bName = $setting?->business_name ?? $outlet->name;
            $gst = $setting?->gst_number ?? 'N/A';

            $hotelRev = DB::table('bookings')->where('owner_id', $ownerId)->where('hotel_id', $hotelId)
                ->when($from, fn($q) => $q->whereDate('created_at','>=',$from))
                ->when($to, fn($q) => $q->whereDate('created_at','<=',$to))
                ->sum('paid_amount');

            $restoRev = DB::table('restaurant_orders')->where(function($q) use ($ownerId) {
                    $q->where('owner_id', $ownerId)->orWhere('vendor_id', $ownerId);
                })->where('hotel_id', $hotelId)
                ->when($from, fn($q) => $q->whereDate('created_at','>=',$from))
                ->when($to, fn($q) => $q->whereDate('created_at','<=',$to))
                ->sum('paid_amount');

            $barRev = DB::table('bar_orders')->where('owner_id', $ownerId)->where('hotel_id', $hotelId)
                ->when($from, fn($q) => $q->whereDate('created_at','>=',$from))
                ->when($to, fn($q) => $q->whereDate('created_at','<=',$to))
                ->sum('paid_amount');

            $banquetRev = DB::table('event_bookings')->where('owner_id', $ownerId)->where('hotel_id', $hotelId)
                ->when($from, fn($q) => $q->whereDate('created_at','>=',$from))
                ->when($to, fn($q) => $q->whereDate('created_at','<=',$to))
                ->sum('paid_amount');

            $subTotal = (float)$hotelRev + (float)$restoRev + (float)$barRev + (float)$banquetRev;

            if ($subTotal > 0 || $selectedHotel !== 'all') {
                $reportData[] = [
                    'outlet_name' => $outlet->name,
                    'business_name' => $bName,
                    'gst' => $gst,
                    'hotel_revenue' => $hotelRev,
                    'restaurant_revenue' => $restoRev,
                    'bar_revenue' => $barRev,
                    'banquet_revenue' => $banquetRev,
                    'sub_total' => $subTotal
                ];
                $grandTotal += $subTotal;
            }
        }

        $pdf = Pdf::loadView('owner.reports.financial_pdf', [
            'reportData' => $reportData,
            'grandTotal' => $grandTotal,
            'from' => $from,
            'to' => $to,
            'owner' => authOwner()
        ]);

        return $pdf->download('Financial_Consolidated_Report.pdf');
    }
}
