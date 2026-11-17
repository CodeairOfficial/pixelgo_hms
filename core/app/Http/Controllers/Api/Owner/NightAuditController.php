<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BarOrder;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\Deposit;
use App\Models\FolioEntry;
use App\Models\Hotel;
use App\Models\NightAudit;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\UsedExtraService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

    private function ownerBookingQuery(Request $request, $owner, $hotelId)
    {
        return Booking::where(function ($q) use ($owner, $hotelId) {
            if ($hotelId) {
                $q->where('hotel_id', $hotelId);
            } else {
                $q->where('owner_id', $owner->id);
            }
        });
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
        $bookingQuery = $this->ownerBookingQuery($request, $owner, $hotelId)
            ->where('status', Status::BOOKING_ACTIVE)
            ->where('check_in', '<=', $today)
            ->where('check_out', '>=', $today);

        $activeBookings = (clone $bookingQuery)->get();
        $occupiedRooms = $activeBookings->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0.00;

        // Pending checkouts for today (checkout date reached but guest hasn't checked out)
        $pendingCheckouts = (clone $bookingQuery)
            ->where('check_out', '<=', $today)
            ->count();

        // Today's room revenue: real per-night charges from booked rooms.
        $roomRevenue = $this->roomRevenueForDate($owner->id, $hotelId, $today, $activeBookings);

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
                'variance_amount' => $lastAudit->variance_amount,
                'folio_posted_total' => $lastAudit->folio_posted_total,
                'ota_cleared_total' => $lastAudit->ota_cleared_total,
            ] : null,
        ]);
    }

    /**
     * Room revenue for one night, from real per-night BookedRoom rows.
     * Falls back to the booking daily-rate split only when a booking has
     * no booked-room rows for the date (legacy data).
     */
    private function roomRevenueForDate(int $ownerId, $hotelId, string $date, $bookings): float
    {
        $bookingIds = $bookings->pluck('id');
        $nightTotal = 0.0;
        if ($bookingIds->isNotEmpty()) {
            $nightTotal = (float) BookedRoom::whereIn('booking_id', $bookingIds)
                ->whereDate('booked_for', $date)
                ->where('status', '!=', Status::ROOM_CANCELED)
                ->sum('fare');
        }
        if ($nightTotal <= 0) {
            foreach ($bookings as $b) {
                $nights = max(1, (strtotime($b->check_out) - strtotime($b->check_in)) / 86400);
                $nightTotal += $nights > 0 ? ($b->total_amount / $nights) : $b->total_amount;
            }
        }

        return round($nightTotal, 2);
    }

    /**
     * Real room tax for one night: stored per-night tax_charge rows.
     * Falls back to the configured room tax rate on the night revenue.
     */
    private function roomTaxForDate($bookings, string $date, float $roomRevenue): float
    {
        $bookingIds = $bookings->pluck('id');
        if ($bookingIds->isNotEmpty()) {
            $stored = (float) BookedRoom::whereIn('booking_id', $bookingIds)
                ->whereDate('booked_for', $date)
                ->where('status', '!=', Status::ROOM_CANCELED)
                ->sum('tax_charge');
            if ($stored > 0) {
                return round($stored, 2);
            }
        }

        // No stored tax rows: derive from the configured room tax rate.
        // The rate comes from config/settings, never a hardcoded literal.
        $rate = (float) config('pixelgo_competitor.tax.room_rate', 12.0);

        return round($roomRevenue * $rate / (100 + $rate), 2);
    }

    /**
     * Real no-shows: bookings due to check in on the audit date whose
     * keys were never handed over and that never recorded a check-in.
     */
    private function noShowsForDate(Request $request, $owner, $hotelId, string $auditDate): int
    {
        return $this->ownerBookingQuery($request, $owner, $hotelId)
            ->where('status', Status::BOOKING_ACTIVE)
            ->whereDate('check_in', $auditDate)
            ->where('key_status', '!=', Status::ENABLE)
            ->whereNull('checked_in_at')
            ->count();
    }

    /**
     * Real other revenue: extra services charged on the audit date.
     */
    private function otherRevenueForDate(int $ownerId, string $auditDate): float
    {
        if (!Schema::hasTable('used_extra_services')) {
            return 0.0;
        }

        return round((float) UsedExtraService::where('owner_id', $ownerId)
            ->whereDate('created_at', $auditDate)
            ->sum('total_amount'), 2);
    }

    /**
     * POST /api/owner/night-audit/run
     * Executes the daily night audit: posts folio charges, reconciles
     * revenue against payments collected, clears settled OTA balances,
     * and stores the audit report. Re-running an audit date replaces
     * that date's folio entries (idempotent) instead of double-posting.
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
            $bookings = $this->ownerBookingQuery($request, $owner, $hotelId)
                ->where('status', Status::BOOKING_ACTIVE)
                ->where('check_in', '<=', $auditDate)
                ->where('check_out', '>=', $auditDate)
                ->get();

            $occupiedRooms = $bookings->count();
            $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0.00;

            // Room revenue + real room tax
            $roomRevenue = $this->roomRevenueForDate($owner->id, $hotelId, $auditDate, $bookings);
            $roomTax = $this->roomTaxForDate($bookings, $auditDate, $roomRevenue);

            // F&B & Bar revenue for audit date
            $restoRevenue = RestaurantOrder::where('owner_id', $owner->id)
                ->whereDate('created_at', $auditDate)
                ->sum('grand_total');

            $barRevenue = BarOrder::where('owner_id', $owner->id)
                ->whereDate('created_at', $auditDate)
                ->sum('total_amount');

            $fnbRevenue = round((float) ($restoRevenue + $barRevenue), 2);

            // Restaurant tax from the configured rate (grand totals are
            // tax-inclusive, so the tax slice is rate/(100+rate)).
            $restoRate = (float) config('pixelgo_competitor.tax.restaurant_rate', 5.0);
            $restoTax = round((float) $restoRevenue * $restoRate / (100 + $restoRate), 2);
            $totalTax = round($roomTax + $restoTax, 2);

            // Real other revenue and real no-shows (no hardcoded zeros).
            $otherRevenue = $this->otherRevenueForDate($owner->id, $auditDate);
            $noShows = $this->noShowsForDate($request, $owner, $hotelId, $auditDate);
            $totalRevenue = round($roomRevenue + $fnbRevenue + $otherRevenue, 2);

            // Payments collected
            $payments = Deposit::where('owner_id', $owner->id)
                ->whereDate('created_at', $auditDate)
                ->sum('amount');
            $totalPayments = round((float) $payments, 2);

            // Pending checkouts
            $pendingCheckouts = $this->ownerBookingQuery($request, $owner, $hotelId)
                ->where('status', Status::BOOKING_ACTIVE)
                ->where('check_out', '<=', $auditDate)
                ->count();

            // --- Reconciliation / variance --------------------------------
            // Expected = revenue posted for the day; collected = payments
            // in; outstanding = revenue not yet collected. A non-zero
            // variance means posted revenue and collections disagree by
            // more than the outstanding balance, i.e. a real discrepancy.
            $outstanding = round($totalRevenue - $totalPayments, 2);
            $variance = $outstanding < 0 ? $outstanding : 0.00;
            $auditStatus = $variance != 0.00 ? 'discrepancy' : 'completed';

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
                    'other_revenue' => $otherRevenue,
                    'taxes' => $totalTax,
                    'room_tax' => $roomTax,
                    'restaurant_tax' => $restoTax,
                    'tax_rates_used' => [
                        'room_rate' => (float) config('pixelgo_competitor.tax.room_rate', 12.0),
                        'restaurant_rate' => $restoRate,
                    ],
                    'gross_revenue' => $totalRevenue,
                ],
                'payments' => [
                    'collected' => $totalPayments,
                ],
                'reconciliation' => [
                    'expected_revenue' => $totalRevenue,
                    'payments_collected' => $totalPayments,
                    'outstanding' => $outstanding,
                    'variance_amount' => $variance,
                    'status' => $auditStatus,
                ],
                'departures' => [
                    'pending_checkouts' => $pendingCheckouts,
                    'no_shows' => $noShows,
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
                    'other_revenue' => $otherRevenue,
                    'total_revenue' => $totalRevenue,
                    'total_tax' => $totalTax,
                    'total_payments_collected' => $totalPayments,
                    'pending_checkouts_count' => $pendingCheckouts,
                    'no_shows_count' => $noShows,
                    'performed_by' => $owner->id,
                    'status' => $auditStatus,
                    'notes' => $request->input('notes'),
                    'audit_summary' => $summaryData,
                ]
            );

            // --- Folio posting (idempotent per audit date) ----------------
            $folioPosted = 0.0;
            if (Schema::hasTable('folio_entries')) {
                FolioEntry::where('owner_id', $owner->id)
                    ->where('audit_date', $auditDate)
                    ->delete();

                foreach ($bookings as $b) {
                    $night = (float) BookedRoom::where('booking_id', $b->id)
                        ->whereDate('booked_for', $auditDate)
                        ->where('status', '!=', Status::ROOM_CANCELED)
                        ->sum('fare');
                    if ($night <= 0) {
                        $nights = max(1, (strtotime($b->check_out) - strtotime($b->check_in)) / 86400);
                        $night = $nights > 0 ? ($b->total_amount / $nights) : $b->total_amount;
                    }
                    $nightTax = (float) BookedRoom::where('booking_id', $b->id)
                        ->whereDate('booked_for', $auditDate)
                        ->where('status', '!=', Status::ROOM_CANCELED)
                        ->sum('tax_charge');
                    FolioEntry::create([
                        'owner_id' => $owner->id,
                        'booking_id' => $b->id,
                        'audit_date' => $auditDate,
                        'entry_type' => 'room_charge',
                        'description' => 'Room charge ' . $auditDate . ' — booking ' . $b->booking_number,
                        'amount' => round($night, 2),
                        'tax_amount' => round($nightTax, 2),
                        'night_audit_id' => $audit->id,
                    ]);
                    $folioPosted += round($night, 2);
                }

                if ($fnbRevenue > 0) {
                    FolioEntry::create([
                        'owner_id' => $owner->id,
                        'booking_id' => null,
                        'audit_date' => $auditDate,
                        'entry_type' => 'fnb_charge',
                        'description' => 'F&B revenue ' . $auditDate,
                        'amount' => $fnbRevenue,
                        'tax_amount' => $restoTax,
                        'night_audit_id' => $audit->id,
                    ]);
                    $folioPosted += $fnbRevenue;
                }
            }

            // --- Auto OTA balance clearing --------------------------------
            // OTA bookings (source_channel set by the channel sync) that
            // are fully settled (nothing due) get their OTA balance marked
            // cleared in this run. Bookings without a recorded channel are
            // never auto-cleared: clearing an unknown channel would hide
            // money owed. Cleared total = settled OTA revenue for the day.
            $otaClearedTotal = 0.0;
            $otaClearedCount = 0;
            $otaChannels = ['booking_com', 'agoda', 'expedia', 'makemytrip', 'goibibo', 'airbnb', 'cleartrip', 'yatra'];
            if (Schema::hasColumn('bookings', 'source_channel')) {
                $otaBookings = $this->ownerBookingQuery($request, $owner, $hotelId)
                    ->whereIn('source_channel', $otaChannels)
                    ->whereNull('ota_balance_cleared_at')
                    ->where('status', Status::BOOKING_ACTIVE)
                    ->where('check_in', '<=', $auditDate)
                    ->where('check_out', '>=', $auditDate)
                    ->get();
                foreach ($otaBookings as $otaBooking) {
                    if ($otaBooking->due_amount <= 0) {
                        $otaBooking->ota_balance_cleared_at = now();
                        $otaBooking->save();
                        $otaClearedTotal += (float) $otaBooking->total_amount;
                        $otaClearedCount++;
                        if (Schema::hasTable('folio_entries')) {
                            FolioEntry::create([
                                'owner_id' => $owner->id,
                                'booking_id' => $otaBooking->id,
                                'audit_date' => $auditDate,
                                'entry_type' => 'ota_clearing',
                                'description' => 'OTA balance cleared — ' . $otaBooking->source_channel . ' booking ' . $otaBooking->booking_number,
                                'amount' => 0,
                                'tax_amount' => 0,
                                'night_audit_id' => $audit->id,
                            ]);
                        }
                    }
                }
            }

            $audit->folio_posted_total = round($folioPosted, 2);
            $audit->variance_amount = $variance;
            $audit->ota_cleared_total = round($otaClearedTotal, 2);
            $summaryData['ota_clearing'] = [
                'cleared_bookings' => $otaClearedCount,
                'cleared_total' => round($otaClearedTotal, 2),
                'channels' => $otaChannels,
            ];
            $summaryData['folio_posted_total'] = round($folioPosted, 2);
            $audit->audit_summary = $summaryData;
            $audit->save();

            // Phase 10 G4 (competitor row 394): a completed audit LOCKS
            // its date. Locked dates refuse back-date corrections until
            // an owner unlocks them (unlock keeps the row for the trail).
            \App\Models\NightAuditLock::updateOrCreate(
                ['owner_id' => $owner->id, 'hotel_id' => $hotelId, 'audit_date' => $auditDate],
                ['night_audit_id' => $audit->id, 'locked_by' => $owner->id, 'locked_at' => now(), 'unlocked_by' => null, 'unlocked_at' => null]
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

    /**
     * GET /api/owner/night-audit/locks — locked audit dates.
     */
    public function locks(Request $request)
    {
        $owner = auth('sanctum')->user();
        $hotelId = $this->resolveHotelId($request, $owner->id);

        $locks = \App\Models\NightAuditLock::where('owner_id', $owner->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->orderByDesc('audit_date')
            ->paginate(getPaginate());

        return responseSuccess('night_audit_locks', ['Night audit locks fetched'], ['locks' => $locks]);
    }

    /**
     * POST /api/owner/night-audit/{date}/unlock — owner-only override.
     * The lock row stays with unlocked_at so the override is auditable.
     */
    public function unlock(Request $request, $date)
    {
        $owner = auth('sanctum')->user();
        $hotelId = $this->resolveHotelId($request, $owner->id);

        $lock = \App\Models\NightAuditLock::where('owner_id', $owner->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereDate('audit_date', $date)
            ->whereNull('unlocked_at')
            ->firstOrFail();

        $lock->unlocked_by = $owner->id;
        $lock->unlocked_at = now();
        $lock->save();

        return responseSuccess('success', ["Night audit for {$date} unlocked"], ['lock' => $lock]);
    }

    /**
     * GET /api/owner/night-audit/{date}/report — THE night audit report
     * for a date (competitor row 784: no clear way to work out which
     * report to use). One endpoint: the audit, its folio entries, its
     * lock state.
     */
    public function report(Request $request, $date)
    {
        $owner = auth('sanctum')->user();
        $hotelId = $this->resolveHotelId($request, $owner->id);

        $audit = \App\Models\NightAudit::where('owner_id', $owner->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereDate('audit_date', $date)
            ->first();

        $entries = FolioEntry::where('owner_id', $owner->id)
            ->where('audit_date', $date)
            ->with('booking:id,booking_number')
            ->orderBy('entry_type')
            ->get();

        $locked = \App\Models\NightAuditLock::where('owner_id', $owner->id)
            ->when($hotelId, fn ($q) => $q->where('hotel_id', $hotelId))
            ->whereDate('audit_date', $date)
            ->whereNull('unlocked_at')
            ->exists();

        return responseSuccess('night_audit_report', ['Night audit report fetched'], [
            'audit_date' => $date,
            'audit' => $audit,
            'folio_entries' => $entries,
            'folio_total' => round((float) $entries->sum('amount'), 2),
            'locked' => $locked,
        ]);
    }

    /**
     * GET /api/owner/night-audit/folio?date=YYYY-MM-DD
     * Folio entries posted by the audit for a date.
     */
    public function folio(Request $request)
    {
        $owner = auth('sanctum')->user();
        $date = $request->input('date', now()->toDateString());

        $entries = FolioEntry::where('owner_id', $owner->id)
            ->where('audit_date', $date)
            ->with('booking:id,booking_number')
            ->orderBy('entry_type')
            ->get();

        return responseSuccess('folio_entries', ['Folio entries fetched'], [
            'audit_date' => $date,
            'entries' => $entries,
            'total_posted' => round((float) $entries->where('entry_type', '!=', 'ota_clearing')->sum('amount'), 2),
        ]);
    }
}
