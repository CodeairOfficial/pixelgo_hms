<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Services\Reporting\OperationsDashboardService;
use Illuminate\Http\Request;

class FinancialReportController extends Controller
{
    public function __construct(private readonly OperationsDashboardService $dashboardService)
    {
    }

    public function index(Request $request)
    {
        $from     = $request->get('from');
        $to       = $request->get('to');
        $ownerId  = getOwnerParentId();
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());
        $hotels   = Hotel::ownerOnly()->orderBy('name')->get();

        $booking = Booking::currentOwner()
            ->where('status', '!=', Status::BOOKING_CANCELED)
            ->when(session()->get('active_hotel_id'), fn ($q) => $q->where('hotel_id', session()->get('active_hotel_id')))
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));

        $bookingsCount  = (clone $booking)->count();
        $bookingRevenue = (float) ((clone $booking)
            ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
            ->value('revenue') ?? 0);

        $netSummary = $this->dashboardService->getNetRevenueSummary($ownerId, $outletId, $from, $to);
        $bookingPaid = $netSummary['hotel'];
        $bookingDue  = max(0.0, round($bookingRevenue - $bookingPaid, 2));

        return responseSuccess('success', ['Data fetched successfully'], [
            'hotels'            => $hotels,
            'from'              => $from,
            'to'                => $to,
            'bookingsCount'     => $bookingsCount,
            'bookingRevenue'    => $bookingRevenue,
            'bookingPaid'       => $bookingPaid,
            'bookingDue'        => $bookingDue,
            'restaurantRevenue' => $netSummary['restaurant'],
            'resortRevenue'     => $netSummary['resort'],
            'barRevenue'        => $netSummary['bar'],
            'banquetRevenue'    => $netSummary['banquet'],
            'refunded'          => $netSummary['refunded'],
            'combined'          => $netSummary['net_revenue'],
        ]);
    }
}
