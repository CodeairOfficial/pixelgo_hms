<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Reporting\OperationsDashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly OperationsDashboardService $dashboardService)
    {
    }

    public function dashboard()
    {
        $actor    = authOwner() ?? auth()->user();
        $ownerId  = getOwnerParentId() ?: (int) $actor->id;
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());

        $summary = $this->dashboardService->getOwnerDailySummary($ownerId, $outletId);
        $recentBookings = Booking::currentOwner()
            ->with(['user', 'guest', 'bookedRooms.room', 'bookedRooms.roomType'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        $data = [
            'page_title' => 'Dashboard',
            'user'       => $actor,
            'stats'      => array_merge($summary, [
                'total_bookings'   => Booking::currentOwner()->count(),
                'running_bookings' => $summary['active_bookings'],
                'booking_requests' => $summary['pending_tasks'],
                'recent_bookings'  => $recentBookings,
            ]),
        ];

        return responseSuccess('dashboard_data', ['Dashboard Data'], $data);
    }

    public function index()
    {
        $ownerId  = getOwnerParentId() ?: (int) auth()->id();
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());
        $summary  = $this->dashboardService->getOwnerDailySummary($ownerId, $outletId);

        return response()->json([
            'status' => 'success',
            'data'   => array_merge($summary, [
                'total_bookings' => Booking::currentOwner()->count(),
            ]),
        ]);
    }

    public function advancedAnalytics()
    {
        return $this->index();
    }

    public function realTimeMetrics()
    {
        return $this->index();
    }

    public function revenueAnalytics(Request $request)
    {
        $ownerId  = getOwnerParentId() ?: (int) auth()->id();
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());
        $revenue  = $this->dashboardService->getNetRevenueSummary(
            $ownerId,
            $outletId,
            $request->get('from'),
            $request->get('to')
        );

        return response()->json(['status' => 'success', 'data' => $revenue]);
    }

    public function occupancyAnalytics()
    {
        $ownerId  = getOwnerParentId() ?: (int) auth()->id();
        $outletId = (int) (session('active_outlet_id') ?: getCurrentOutletId());
        $summary  = $this->dashboardService->getOwnerDailySummary($ownerId, $outletId);

        return response()->json([
            'status' => 'success',
            'data'   => [
                'total_rooms'     => $summary['total_rooms'],
                'occupied_rooms'  => $summary['occupied_rooms'],
                'available_rooms' => $summary['available_rooms'],
                'occupancy_rate'  => $summary['occupancy_rate'],
            ],
        ]);
    }
}
