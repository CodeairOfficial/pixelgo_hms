<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $owner = auth()->user();
        
        $data['page_title'] = 'Dashboard';
        $data['user'] = $owner;
        
        // Stats
        $data['stats'] = [
            'total_bookings' => $owner->bookings()->count(),
            'running_bookings' => $owner->bookings()->where('status', Status::BOOKING_ACTIVE)->count(),
            'booking_requests' => BookingRequest::where('owner_id', $owner->id)->where('status', Status::BOOKING_REQUEST_PENDING)->count(),
            'total_rooms' => $owner->roomTypes()->withCount('rooms')->get()->sum('rooms_count'),
            'recent_bookings' => $owner->bookings()
                ->with(['user', 'guest', 'bookedRooms.room', 'bookedRooms.roomType'])
                ->orderBy('id', 'desc')
                ->take(5)
                ->get()
        ];
        
        $notify[] = 'Dashboard Data';
        return responseSuccess('dashboard_data', $notify, $data);
    }

    public function index() { return response()->json(['status' => 'success', 'data' => ['total_bookings' => 0, 'revenue' => 0]]); }
    public function advancedAnalytics() { return response()->json(['status' => 'success', 'data' => []]); }
    public function realTimeMetrics() { return response()->json(['status' => 'success', 'data' => []]); }
    public function revenueAnalytics() { return response()->json(['status' => 'success', 'data' => []]); }
    public function occupancyAnalytics() { return response()->json(['status' => 'success', 'data' => []]); }

}