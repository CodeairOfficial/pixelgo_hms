<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BarOrder;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\Hotel;
use App\Models\NightAudit;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NightAuditController extends Controller
{
    private function resolveHotelId(Request $request, $ownerId)
    {
        $hotelId = $request->header('X-Property-Id') ?: $request->header('X-Hotel-Id');
        if (!$hotelId) {
            $hotel = Hotel::where('owner_id', $ownerId)->first();
            $hotelId = $hotel ? $hotel->id : null;
        }
        return $hotelId;
    }

    /**
     * GET /api/owner/night-audit/status
     * Returns real-time metrics for today's end-of-day audit readiness.
     */
    public function status(Request $request)
    {
        $owner = auth('sanctum')->user();
        $hotelId = $this->resolveHotelId($request, $owner->id);
        $today = now()->toDateString();

        // Total active physical rooms
        $roomQuery = Room::active();
        if ($hotelId) {
            $roomTypeIds = RoomType::where('hotel_id', $hotelId)->pluck('id');
            $roomQuery->whereIn('room_type_id', $roomTypeIds);
        } else {
            $roomQuery->where('owner_id', $owner->id);
        }
        $totalRooms = $roomQuery->count();

        // Currently occupied rooms
        $bookingQuery = Booking::where(function ($q) use ($owner, $hotelId) {
            if ($hotelId) {
                $q->where('hotel_id', $hotelId);
            } else {
                $q->where('owner_id', $owner->id);
            }
        })
        ->where('status', Status::BOOKING_ACTIVE)
        ->where('check_in', '<=', $today)
        ->where('check_out', '>=', $today);

        $activeBookings = (clone $bookingQuery)->get();
        $occupiedRooms = $activeBookings->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0.00;

        // Pending checkouts for today (checkout date reached but guest hasn't checked out)
        $pendingCheckouts = Booking::where(function ($q) use ($owner, $hotelId) {
            if ($hotelId) {
                $q->where('hotel_id', $hotelId);
            } else {
                $q->where('owner_id', $owner->id);
            }
        })
        ->where('status', Status::BOOKING_ACTIVE)
        ->where('check_out', '<=', $today)
        ->count();

        // Today's room revenue from occupied bookings
        $roomRevenue = 0.0;
        foreach ($activeBookings as $b) {
            $nights = max(1, (strtotime($b->check_out) - strtotime($b->check_in)) / 86400);
            $dailyRate = $nights > 0 ? ($b->total_amount / $nights) : $b->total_amount;
            $roomRevenue += $dailyRate;
        }
        $roomRevenue = round($roomRevenue, 2);

        // Today's F&B revenue
        $fnbRevenue = RestaurantOrder::where('owner_id', $owner->id)
            ->whereDate('created_at', $today)
            ->sum('grand_total');

        // Today's Bar revenue
        $barRevenue = BarOrder::where('owner_id', $owner->id)
            ->whereDate('created_at', $today)
            ->sum('total_amount');

        // Payments collected today
        $paymentsCollected = Deposit::where('owner_id', $owner->id)
            ->whereDate('created_at', $today)
            ->sum('amount');

        // Last completed audit
        $lastAudit = NightAudit::where('owner_id', $owner->id)
            ->orderByDesc('audit_date')
            ->first();

        $alreadyAuditedToday = NightAudit::where('owner_id', $owner->id)
            ->where('audit_date', $today)
            ->exists();

        return responseSuccess('audit_status', ['Audit status fetched'], [
            'audit_date' => $today,
            'is_audited_today' => $alreadyAuditedToday,
            'total_rooms' => $totalRooms,
            'occupied_rooms' => $occupiedRooms,
            'occupancy_rate' => $occupancyRate,
            'pending_checkouts' => $pendingCheckouts,
            'room_revenue' => round((float) $roomRevenue, 2),
            'fnb_revenue' => round((float) ($fnbRevenue + $barRevenue), 2),
            'payments_collected' => round((float) $paymentsCollected, 2),
            'last_audit' => $lastAudit ? [
                'audit_date' => $lastAudit->audit_date->toDateString(),
                'status' => $lastAudit->status,
                'total_revenue' => $lastAudit->total_revenue,
                'occupancy_rate' => $lastAudit->occupancy_rate,
            ] : null,
        ]);
    }

    /**
     * POST /api/owner/night-audit/run
     * Executes the daily night audit, posts room charges, reconciles revenue, and stores audit report.
     */
    public function run(Request $request)
    {
        $owner = auth('sanctum')->user();
        $hotelId = $this->resolveHotelId($request, $owner->id);
        $auditDate = $request->input('audit_date', now()->toDateString());

        return DB::transaction(function () use ($owner, $hotelId, $auditDate, $request) {
            // Count total active rooms
            $roomQuery = Room::active();
            if ($hotelId) {
                $roomTypeIds = RoomType::where('hotel_id', $hotelId)->pluck('id');
                $roomQuery->whereIn('room_type_id', $roomTypeIds);
            } else {
                $roomQuery->where('owner_id', $owner->id);
            }
            $totalRooms = $roomQuery->count();

            // Active bookings covering the audit date
            $bookings = Booking::where(function ($q) use ($owner, $hotelId) {
                if ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                } else {
                    $q->where('owner_id', $owner->id);
                }
            })
            ->where('status', Status::BOOKING_ACTIVE)
            ->where('check_in', '<=', $auditDate)
            ->where('check_out', '>=', $auditDate)
            ->get();

            $occupiedRooms = $bookings->count();
            $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0.00;

            // Room revenue
            $roomRevenue = 0.0;
            foreach ($bookings as $b) {
                $nights = max(1, (strtotime($b->check_out) - strtotime($b->check_in)) / 86400);
                $dailyRate = $nights > 0 ? ($b->total_amount / $nights) : $b->total_amount;
                $roomRevenue += $dailyRate;
            }
            $roomRevenue = round($roomRevenue, 2);

            // F&B & Bar revenue for audit date
            $restoRevenue = RestaurantOrder::where('owner_id', $owner->id)
                ->whereDate('created_at', $auditDate)
                ->sum('grand_total');

            $barRevenue = BarOrder::where('owner_id', $owner->id)
                ->whereDate('created_at', $auditDate)
                ->sum('total_amount');

            $fnbRevenue = round((float) ($restoRevenue + $barRevenue), 2);
            $totalTax = round(($roomRevenue * 0.12) + ($restoRevenue * 0.05), 2);
            $totalRevenue = round($roomRevenue + $fnbRevenue, 2);

            // Payments collected
            $payments = Deposit::where('owner_id', $owner->id)
                ->whereDate('created_at', $auditDate)
                ->sum('amount');
            $totalPayments = round((float) $payments, 2);

            // Pending checkouts
            $pendingCheckouts = Booking::where(function ($q) use ($owner, $hotelId) {
                if ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                } else {
                    $q->where('owner_id', $owner->id);
                }
            })
            ->where('status', Status::BOOKING_ACTIVE)
            ->where('check_out', '<=', $auditDate)
            ->count();

            $summaryData = [
                'audit_date' => $auditDate,
                'run_at' => now()->toIso8601String(),
                'hotel_id' => $hotelId,
                'total_rooms' => $totalRooms,
                'occupied_rooms' => $occupiedRooms,
                'occupancy_rate' => $occupancyRate,
                'revenue_breakdown' => [
                    'room_charges' => $roomRevenue,
                    'restaurant' => round((float) $restoRevenue, 2),
                    'bar' => round((float) $barRevenue, 2),
                    'total_fnb' => $fnbRevenue,
                    'taxes' => $totalTax,
                    'gross_revenue' => $totalRevenue,
                ],
                'payments' => [
                    'collected' => $totalPayments,
                ],
                'departures' => [
                    'pending_checkouts' => $pendingCheckouts,
                ],
            ];

            $audit = NightAudit::updateOrCreate(
                [
                    'owner_id' => $owner->id,
                    'hotel_id' => $hotelId,
                    'audit_date' => $auditDate,
                ],
                [
                    'outlet_id' => $request->header('X-Outlet-Id') ?: null,
                    'total_rooms' => $totalRooms,
                    'occupied_rooms' => $occupiedRooms,
                    'occupancy_rate' => $occupancyRate,
                    'room_revenue' => $roomRevenue,
                    'fnb_revenue' => $fnbRevenue,
                    'other_revenue' => 0.00,
                    'total_revenue' => $totalRevenue,
                    'total_tax' => $totalTax,
                    'total_payments_collected' => $totalPayments,
                    'pending_checkouts_count' => $pendingCheckouts,
                    'no_shows_count' => 0,
                    'performed_by' => $owner->id,
                    'status' => 'completed',
                    'notes' => $request->input('notes'),
                    'audit_summary' => $summaryData,
                ]
            );

            return responseSuccess('night_audit_completed', ['Night audit completed successfully!'], [
                'audit' => $audit,
                'summary' => $summaryData,
            ]);
        });
    }

    /**
     * GET /api/owner/night-audit/history
     * Returns past night audit records.
     */
    public function history(Request $request)
    {
        $owner = auth('sanctum')->user();
        $hotelId = $this->resolveHotelId($request, $owner->id);

        $audits = NightAudit::where('owner_id', $owner->id)
            ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
            ->orderByDesc('audit_date')
            ->paginate(15);

        return responseSuccess('audit_history', ['Night audit history fetched'], [
            'audits' => $audits,
        ]);
    }
}
