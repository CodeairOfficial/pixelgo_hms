<?php

namespace App\Services\Reporting;

use App\Constants\Status;
use App\Models\BarOrder;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\EventBooking;
use App\Models\PaymentLog;
use App\Models\ResortBooking;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Provides outlet-isolated daily operational metrics and accurate net-revenue
 * reporting (actual received payments minus refunds, excluding cancelled bookings).
 */
class OperationsDashboardService
{
    public function getOwnerDailySummary(int $ownerId, int $outletId = 0): array
    {
        $today = now()->toDateString();

        $bookingBase = Booking::where('owner_id', $ownerId)
            ->when($outletId > 0 && Schema::hasColumn('bookings', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId));

        $activeBookings = (clone $bookingBase)->where('status', Status::BOOKING_ACTIVE)->count();
        $todayArrivals = (clone $bookingBase)
            ->where('status', '!=', Status::BOOKING_CANCELED)
            ->whereDate('check_in', $today)
            ->count();
        $todayDepartures = (clone $bookingBase)
            ->where('status', '!=', Status::BOOKING_CANCELED)
            ->whereDate('check_out', $today)
            ->count();

        $pendingPaymentsCount = (clone $bookingBase)
            ->where('status', '!=', Status::BOOKING_CANCELED)
            ->whereColumn('paid_amount', '<', 'total_amount')
            ->count();

        $totalRooms = Room::where('owner_id', $ownerId)
            ->when($outletId > 0 && Schema::hasColumn('rooms', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId))
            ->where('status', Status::ENABLE)
            ->count();

        $occupiedRooms = DB::table('booked_rooms')
            ->join('bookings', 'bookings.id', '=', 'booked_rooms.booking_id')
            ->where('bookings.owner_id', $ownerId)
            ->when($outletId > 0 && Schema::hasColumn('bookings', 'outlet_id'), fn ($q) => $q->where('bookings.outlet_id', $outletId))
            ->where('booked_rooms.status', Status::ROOM_ACTIVE)
            ->whereDate('booked_rooms.booked_for', $today)
            ->distinct('booked_rooms.room_id')
            ->count('booked_rooms.room_id');

        $availableRooms = max(0, $totalRooms - $occupiedRooms);
        $occupancyPct   = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0.0;

        $revenue = $this->getNetRevenueSummary($ownerId, $outletId);

        $pendingRequests = BookingRequest::where('owner_id', $ownerId)
            ->when($outletId > 0 && Schema::hasColumn('booking_requests', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId))
            ->where('status', Status::BOOKING_REQUEST_PENDING)
            ->count();

        return [
            'today_arrivals'   => $todayArrivals,
            'today_departures' => $todayDepartures,
            'active_bookings'  => $activeBookings,
            'pending_payments' => $pendingPaymentsCount,
            'total_rooms'      => $totalRooms,
            'occupied_rooms'   => $occupiedRooms,
            'available_rooms'  => $availableRooms,
            'occupancy_rate'   => $occupancyPct,
            'pending_tasks'    => $pendingRequests,
            'revenue'          => $revenue['net_revenue'],
            'revenue_breakdown' => $revenue,
        ];
    }

    public function getNetRevenueSummary(int $ownerId, int $outletId = 0, ?string $from = null, ?string $to = null): array
    {
        // Hotel bookings: actual received payments minus refunds, excluding cancelled bookings
        $receivedHotel = (float) PaymentLog::query()
            ->join('bookings', 'bookings.id', '=', 'payment_logs.booking_id')
            ->where('bookings.owner_id', $ownerId)
            ->where('bookings.status', '!=', Status::BOOKING_CANCELED)
            ->when($outletId > 0 && Schema::hasColumn('bookings', 'outlet_id'), fn ($q) => $q->where('bookings.outlet_id', $outletId))
            ->where('payment_logs.type', 'RECEIVED')
            ->where('payment_logs.status', 'completed')
            ->when($from, fn ($q) => $q->whereDate('payment_logs.created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('payment_logs.created_at', '<=', $to))
            ->sum('payment_logs.amount');

        $refundedHotel = (float) PaymentLog::query()
            ->join('bookings', 'bookings.id', '=', 'payment_logs.booking_id')
            ->where('bookings.owner_id', $ownerId)
            ->when($outletId > 0 && Schema::hasColumn('bookings', 'outlet_id'), fn ($q) => $q->where('bookings.outlet_id', $outletId))
            ->whereIn('payment_logs.type', ['RETURNED', 'REFUNDED'])
            ->when($from, fn ($q) => $q->whereDate('payment_logs.created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('payment_logs.created_at', '<=', $to))
            ->sum('payment_logs.amount');

        $hotelNet = max(0.0, round($receivedHotel - $refundedHotel, 2));

        // Restaurant received payments
        $restaurantNet = 0.0;
        if (Schema::hasTable('restaurant_order_payments')) {
            $restaurantNet = (float) DB::table('restaurant_order_payments as p')
                ->join('restaurant_orders as o', 'o.id', '=', 'p.order_id')
                ->where(function ($q) use ($ownerId) {
                    $q->where('o.owner_id', $ownerId)->orWhere('o.vendor_id', $ownerId);
                })
                ->where('o.status', '!=', 'cancelled')
                ->when($outletId > 0 && Schema::hasColumn('restaurant_orders', 'outlet_id'), fn ($q) => $q->where('o.outlet_id', $outletId))
                ->when($from, fn ($q) => $q->whereDate('p.created_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('p.created_at', '<=', $to))
                ->sum('p.amount');
        }

        // Resort received payments (sum paid_amount, not total_amount, excluding cancelled)
        $resortNet = 0.0;
        if (Schema::hasTable('resort_bookings')) {
            $resortNet = (float) ResortBooking::where('owner_id', $ownerId)
                ->where('status', '!=', ResortBooking::CANCELLED)
                ->when($outletId > 0 && Schema::hasColumn('resort_bookings', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId))
                ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
                ->sum('paid_amount');
        }

        // Bar received payments
        $barNet = 0.0;
        if (Schema::hasTable('bar_orders')) {
            $barNet = (float) BarOrder::where('owner_id', $ownerId)
                ->where('status', '!=', 'cancelled')
                ->when($outletId > 0 && Schema::hasColumn('bar_orders', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId))
                ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
                ->sum('paid_amount');
        }

        // Banquet received payments
        $banquetNet = 0.0;
        if (Schema::hasTable('event_bookings')) {
            $banquetNet = (float) EventBooking::where('owner_id', $ownerId)
                ->where('status', '!=', 'cancelled')
                ->when($outletId > 0 && Schema::hasColumn('event_bookings', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId))
                ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
                ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
                ->sum('paid_amount');
        }

        $totalNet = round($hotelNet + $restaurantNet + $resortNet + $barNet + $banquetNet, 2);

        return [
            'hotel'       => $hotelNet,
            'restaurant'  => round($restaurantNet, 2),
            'resort'      => round($resortNet, 2),
            'bar'         => round($barNet, 2),
            'banquet'     => round($banquetNet, 2),
            'refunded'    => round($refundedHotel, 2),
            'net_revenue' => $totalNet,
        ];
    }
}
