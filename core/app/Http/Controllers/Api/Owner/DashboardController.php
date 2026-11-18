<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\BookingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

    /**
     * Revenue across every outlet that records money actually paid.
     */
    private function ownerRevenue($owner, $start = null, $end = null): float
    {
        $total = 0.0;
        $sources = [
            ['bookings', 'paid_amount'],
            ['restaurant_orders', 'paid_amount'],
            ['bar_orders', 'paid_amount'],
            ['event_bookings', 'paid_amount'],
            ['resort_bookings', 'paid_amount'],
        ];
        foreach ($sources as [$table, $column]) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                continue;
            }
            $q = DB::table($table)->where('owner_id', $owner->id);
            if ($start && $end) {
                $q->whereBetween('created_at', [$start, $end]);
            }
            $total += (float) $q->sum($column);
        }
        return $total;
    }

    private function revenueBySource($owner, $start, $end): array
    {
        $out = [];
        foreach ([
            'hotel_bookings' => ['bookings', 'paid_amount'],
            'restaurant_orders' => ['restaurant_orders', 'paid_amount'],
            'bar_orders' => ['bar_orders', 'paid_amount'],
            'banquet_bookings' => ['event_bookings', 'paid_amount'],
            'resort_bookings' => ['resort_bookings', 'paid_amount'],
        ] as $key => [$table, $column]) {
            if (!Schema::hasTable($table)) {
                $out[$key] = 0.0;
                continue;
            }
            $out[$key] = round((float) DB::table($table)->where('owner_id', $owner->id)
                ->whereBetween('created_at', [$start, $end])->sum($column), 2);
        }
        return $out;
    }

    public function index()
    {
        $owner = auth()->user();

        $totalRooms = $owner->roomTypes()->withCount('rooms')->get()->sum('rooms_count');
        $today = now()->toDateString();

        return response()->json(['status' => 'success', 'data' => [
            'total_bookings' => $owner->bookings()->count(),
            'running_bookings' => $owner->bookings()->where('status', Status::BOOKING_ACTIVE)->count(),
            'revenue' => round($this->ownerRevenue($owner), 2),
            'revenue_today' => round($this->ownerRevenue($owner, $today . ' 00:00:00', $today . ' 23:59:59'), 2),
            'total_rooms' => $totalRooms,
            'today_checkins' => $owner->bookings()->active()->whereDate('check_in', $today)->count(),
            'today_checkouts' => $owner->bookings()->active()->whereDate('check_out', $today)->count(),
        ]]);
    }

    public function advancedAnalytics(Request $request)
    {
        $owner = auth()->user();
        $months = max(1, min(12, (int) $request->get('months', 6)));
        $end = now();
        $start = $end->copy()->subMonths($months)->startOfMonth();

        // Monthly bookings + revenue from real rows.
        $monthly = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $mStart = $end->copy()->subMonths($i)->startOfMonth();
            $mEnd = $mStart->copy()->endOfMonth();
            $monthly[] = [
                'month' => $mStart->format('Y-m'),
                'bookings' => Booking::where('owner_id', $owner->id)->whereBetween('created_at', [$mStart, $mEnd])->count(),
                'revenue' => round($this->ownerRevenue($owner, $mStart, $mEnd), 2),
            ];
        }

        return response()->json(['status' => 'success', 'data' => [
            'monthly' => $monthly,
            'revenue_by_source' => $this->revenueBySource($owner, $start, $end),
            'total_bookings' => $owner->bookings()->count(),
            'running_bookings' => $owner->bookings()->where('status', Status::BOOKING_ACTIVE)->count(),
            'total_revenue' => round($this->ownerRevenue($owner), 2),
        ]]);
    }

    public function realTimeMetrics()
    {
        $owner = auth()->user();
        $today = now()->toDateString();

        $totalRooms = $owner->roomTypes()->withCount('rooms')->get()->sum('rooms_count');
        $occupiedRoomIds = BookedRoom::active()
            ->whereHas('booking', fn ($q) => $q->where('owner_id', $owner->id))
            ->where('booked_for', $today)
            ->distinct('room_id')->count('room_id');

        return response()->json(['status' => 'success', 'data' => [
            'today_checkins' => $owner->bookings()->active()->whereDate('check_in', $today)->count(),
            'today_checkouts' => $owner->bookings()->active()->whereDate('check_out', $today)->count(),
            'revenue_today' => round($this->ownerRevenue($owner, $today . ' 00:00:00', $today . ' 23:59:59'), 2),
            'active_bookings' => $owner->bookings()->where('status', Status::BOOKING_ACTIVE)->count(),
            'pending_booking_requests' => BookingRequest::where('owner_id', $owner->id)->where('status', Status::BOOKING_REQUEST_PENDING)->count(),
            'open_restaurant_orders' => Schema::hasTable('restaurant_orders')
                ? (int) DB::table('restaurant_orders')->where('owner_id', $owner->id)->whereIn('status', ['open', 'in_kitchen', 'served', 'billed'])->count()
                : 0,
            'occupancy_today' => [
                'total_rooms' => $totalRooms,
                'occupied_rooms' => $occupiedRoomIds,
                'rate' => $totalRooms > 0 ? round(($occupiedRoomIds / $totalRooms) * 100, 1) : 0,
            ],
            'timestamp' => now()->toDateTimeString(),
        ]]);
    }

    public function revenueAnalytics(Request $request)
    {
        $owner = auth()->user();
        $months = max(1, min(12, (int) $request->get('months', 6)));
        $end = now();
        $start = $end->copy()->subMonths($months)->startOfMonth();

        $monthly = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $mStart = $end->copy()->subMonths($i)->startOfMonth();
            $mEnd = $mStart->copy()->endOfMonth();
            $monthly[] = [
                'month' => $mStart->format('Y-m'),
                'revenue' => round($this->ownerRevenue($owner, $mStart, $mEnd), 2),
                'by_source' => $this->revenueBySource($owner, $mStart, $mEnd),
            ];
        }

        return response()->json(['status' => 'success', 'data' => [
            'monthly' => $monthly,
            'revenue_by_source' => $this->revenueBySource($owner, $start, $end),
            'total_revenue' => round($this->ownerRevenue($owner), 2),
        ]]);
    }

    public function occupancyAnalytics(Request $request)
    {
        $owner = auth()->user();
        $days = max(1, min(90, (int) $request->get('days', 30)));

        $totalRooms = $owner->roomTypes()->withCount('rooms')->get()->sum('rooms_count');

        // Daily occupancy from real booked rooms (one row per room-night).
        $daily = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $occupied = BookedRoom::active()
                ->whereHas('booking', fn ($q) => $q->where('owner_id', $owner->id))
                ->where('booked_for', $date)
                ->distinct('room_id')->count('room_id');
            $daily[] = [
                'date' => $date,
                'occupied_rooms' => $occupied,
                'total_rooms' => $totalRooms,
                'rate' => $totalRooms > 0 ? round(($occupied / $totalRooms) * 100, 1) : 0,
            ];
        }

        // Per room-type occupancy today.
        $byRoomType = $owner->roomTypes()->withCount('rooms')->get()->map(function ($rt) use ($owner) {
            $occupied = BookedRoom::active()
                ->where('room_type_id', $rt->id)
                ->whereHas('booking', fn ($q) => $q->where('owner_id', $owner->id))
                ->where('booked_for', now()->toDateString())
                ->distinct('room_id')->count('room_id');
            return [
                'room_type_id' => $rt->id,
                'room_type' => $rt->name,
                'total_rooms' => $rt->rooms_count,
                'occupied_rooms' => $occupied,
                'rate' => $rt->rooms_count > 0 ? round(($occupied / $rt->rooms_count) * 100, 1) : 0,
            ];
        })->all();

        $todayOccupied = $daily ? $daily[count($daily) - 1]['occupied_rooms'] : 0;

        return response()->json(['status' => 'success', 'data' => [
            'total_rooms' => $totalRooms,
            'occupied_rooms_today' => $todayOccupied,
            'occupancy_rate_today' => $totalRooms > 0 ? round(($todayOccupied / $totalRooms) * 100, 1) : 0,
            'daily_occupancy' => $daily,
            'by_room_type' => $byRoomType,
        ]]);
    }
}
