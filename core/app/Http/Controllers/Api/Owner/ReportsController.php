<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\BookingShortLink;
use App\Models\Budget;
use App\Models\DemandPricingRule;
use App\Models\GuestFrroCompliance;
use App\Models\NightAuditLock;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Phase 10 G4 — reports and pricing (competitor rows 803, 805, 808,
 * 752, 1142, 1126, 830, 1183, 784).
 *
 * - city-tax: tax due per hotel for a range at the rate the hotel
 *   passes in. The rate is NOT defaulted in code: a hotel with no city
 *   tax passes 0 and the report says so.
 * - expected-revenue: amounts still due on active bookings arriving in
 *   the next N days, grouped by week (row 805).
 * - breakfast: covers and revenue from the breakfast menu group
 *   (row 808). When no breakfast group is configured the report says
 *   so instead of inventing numbers.
 * - guest-origins: guest nationalities from Form C records (row 1183,
 *   Swiss police forms aside: India Form C is the source that exists).
 * - price-calendar: one price per day for a room type, from the base
 *   daily price plus the active demand rules that match that day's
 *   occupancy (row 752), with single/double occupancy prices (row 1126).
 * - budgets: monthly budgets by category, copyable from the prior year
 *   with an optional percentage adjustment (row 1142).
 * - short links: one short public link per booking (row 830).
 */
class ReportsController extends Controller
{
    /** GET /api/owner/reports/city-tax?from&to&rate= */
    public function cityTax(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'rate' => 'required|numeric|min:0|max:100',
        ]);

        $from = $request->from ?? now()->subDays(30)->toDateString();
        $to = $request->to ?? now()->toDateString();
        $rate = (float) $request->rate;

        $bookings = Booking::currentOwner()
            ->where('status', Status::BOOKING_ACTIVE)
            ->whereBetween('check_in', [$from, $to])
            ->with('hotel:id,name')
            ->get();

        $rows = [];
        foreach ($bookings->groupBy('hotel_id') as $hotelId => $set) {
            $base = round((float) $set->sum('booking_daily_price'), 2);
            $rows[] = [
                'hotel_id' => $hotelId,
                'hotel_name' => $set->first()->hotel?->name,
                'bookings' => $set->count(),
                'taxable_base' => $base,
                'tax_rate' => $rate,
                'city_tax_due' => round($base * $rate / 100, 2),
            ];
        }

        return responseSuccess('city_tax_report', ['City tax report fetched'], [
            'from' => $from,
            'to' => $to,
            'rate' => $rate,
            'note' => $rate == 0 ? 'No city tax rate configured for this report.' : null,
            'rows' => $rows,
            'total_due' => round(array_sum(array_column($rows, 'city_tax_due')), 2),
        ]);
    }

    /** GET /api/owner/reports/expected-revenue?days=30 */
    public function expectedRevenue(Request $request)
    {
        $request->validate(['days' => 'nullable|integer|min:1|max:365']);
        $days = (int) ($request->days ?? 30);
        $from = now()->toDateString();
        $to = now()->addDays($days)->toDateString();

        $bookings = Booking::currentOwner()
            ->where('status', Status::BOOKING_ACTIVE)
            ->whereBetween('check_in', [$from, $to])
            ->get();

        $weeks = [];
        $total = 0;
        foreach ($bookings as $booking) {
            $due = max(0, (float) $booking->total_amount - (float) $booking->paid_amount - (float) $booking->waived_off_amount);
            $total += $due;
            $week = Carbon::parse($booking->check_in)->startOfWeek()->toDateString();
            if (!isset($weeks[$week])) {
                $weeks[$week] = ['week_starting' => $week, 'bookings' => 0, 'expected_revenue' => 0];
            }
            $weeks[$week]['bookings']++;
            $weeks[$week]['expected_revenue'] = round($weeks[$week]['expected_revenue'] + $due, 2);
        }

        return responseSuccess('expected_revenue', ['Expected revenue fetched'], [
            'from' => $from,
            'to' => $to,
            'weeks' => array_values($weeks),
            'total_expected' => round($total, 2),
        ]);
    }

    /** GET /api/owner/reports/breakfast?date=YYYY-MM-DD */
    public function breakfast(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $rows = DB::table('restaurant_order_items as oi')
            ->join('restaurant_items as ri', 'ri.id', '=', 'oi.item_id')
            ->join('restaurant_groups as rg', 'rg.id', '=', 'ri.category_id')
            ->join('restaurant_orders as ro', 'ro.id', '=', 'oi.order_id')
            ->where('oi.owner_id', auth('sanctum')->user()->id)
            ->where('rg.name', 'like', '%breakfast%')
            ->whereDate('oi.created_at', $date)
            ->selectRaw('COUNT(DISTINCT oi.order_id) as orders, SUM(oi.qty) as covers, SUM(oi.total) as revenue')
            ->first();

        return responseSuccess('breakfast_report', ['Breakfast report fetched'], [
            'date' => $date,
            'orders' => (int) ($rows->orders ?? 0),
            'covers' => (int) ($rows->covers ?? 0),
            'revenue' => round((float) ($rows->revenue ?? 0), 2),
            'note' => ((int) ($rows->orders ?? 0)) === 0 ? 'No breakfast orders on this date (or no breakfast menu group configured).' : null,
        ]);
    }

    /** GET /api/owner/reports/guest-origins?from&to */
    public function guestOrigins(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $from = $request->from ?? now()->subDays(90)->toDateString();
        $to = $request->to ?? now()->toDateString();

        $rows = GuestFrroCompliance::query()
            ->join('bookings', 'bookings.id', '=', 'guest_frro_compliances.booking_id')
            ->where('bookings.owner_id', auth('sanctum')->user()->id)
            ->whereBetween('bookings.check_in', [$from, $to])
            ->selectRaw("COALESCE(NULLIF(guest_frro_compliances.country_of_citizenship, ''), 'India (domestic)') as origin, COUNT(*) as guests")
            ->groupBy('origin')
            ->orderByDesc('guests')
            ->get();

        return responseSuccess('guest_origins', ['Guest origins fetched'], [
            'from' => $from,
            'to' => $to,
            'origins' => $rows,
            'total_guests' => (int) $rows->sum('guests'),
        ]);
    }

    /**
     * GET /api/owner/room-types/{id}/price-calendar?month=YYYY-MM
     * One price per day: base daily price plus the active demand rules
     * whose occupancy band matches that day's real occupancy.
     */
    public function priceCalendar(Request $request, $id)
    {
        $request->validate(['month' => 'nullable|date_format:Y-m']);
        $roomType = RoomType::currentOwner()->findOrFail($id);
        $owner = auth('sanctum')->user();

        $month = $request->month ? Carbon::createFromFormat('Y-m', $request->month) : now();
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();
        $physical = Room::where('room_type_id', $roomType->id)->where('owner_id', $owner->id)->where('status', 1)->count();

        $rules = DemandPricingRule::active()->forOwner($owner->id)->forRoomType($roomType->id)
            ->orderBy('priority', 'desc')->orderBy('created_at', 'asc')->get();

        $days = [];
        $day = $start->copy();
        while ($day->lte($end)) {
            $date = $day->toDateString();
            $booked = $physical > 0
                ? BookedRoom::where('room_type_id', $roomType->id)->where('status', Status::ROOM_ACTIVE)
                    ->whereDate('booked_for', $date)->distinct('room_id')->count('room_id')
                : 0;
            $occupancy = $physical > 0 ? round($booked / $physical * 100, 2) : 0;
            $daysAhead = (int) now()->diffInDays($day, false);

            $price = (float) $roomType->daily_price;
            $applied = [];
            foreach ($rules as $rule) {
                if ($occupancy < $rule->occupancy_threshold_min || $occupancy > $rule->occupancy_threshold_max) {
                    continue;
                }
                if ((int) $rule->days_in_advance > $daysAhead) {
                    continue;
                }
                $adjustment = (float) $rule->daily_adjustment;
                $price = $rule->pricing_type === 'percentage'
                    ? round($price * (1 + $adjustment / 100), 2)
                    : round($price + $adjustment, 2);
                $applied[] = ['rule' => $rule->name, 'adjustment' => $adjustment, 'type' => $rule->pricing_type];
            }

            $days[] = [
                'date' => $date,
                'day' => $day->format('D'),
                'base_price' => (float) $roomType->daily_price,
                'price' => $price,
                'occupancy_percent' => $occupancy,
                'rooms_booked' => $booked,
                'rooms_total' => $physical,
                'applied_rules' => $applied,
            ];
            $day = $day->addDay();
        }

        return responseSuccess('price_calendar', ['Price calendar fetched'], [
            'room_type' => $roomType->name,
            'month' => $month->format('Y-m'),
            'single_occupancy_price' => (float) $roomType->single_occupancy_price,
            'double_occupancy_price' => (float) $roomType->double_occupancy_price,
            'days' => $days,
        ]);
    }

    /** GET /api/owner/budgets?year&month */
    public function budgets(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'month' => 'nullable|integer|min:1|max:12',
        ]);

        $rows = Budget::where('owner_id', auth('sanctum')->user()->id)
            ->when($request->filled('year'), fn ($q) => $q->where('year', $request->year))
            ->when($request->filled('month'), fn ($q) => $q->where('month', $request->month))
            ->orderBy('year')->orderBy('month')->orderBy('category')
            ->get();

        return responseSuccess('budgets', ['Budgets fetched'], [
            'budgets' => $rows,
            'total' => round((float) $rows->sum('amount'), 2),
        ]);
    }

    /** POST /api/owner/budgets */
    public function storeBudget(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'month' => 'required|integer|min:1|max:12',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'hotel_id' => 'nullable|integer|exists:hotels,id',
        ]);

        $owner = auth('sanctum')->user();
        $row = Budget::updateOrCreate(
            ['owner_id' => $owner->id, 'hotel_id' => $request->hotel_id, 'year' => $request->year, 'month' => $request->month, 'category' => $request->category],
            ['amount' => $request->amount]
        );

        return responseSuccess('budget_saved', ['Budget saved'], ['budget' => $row]);
    }

    /**
     * POST /api/owner/budgets/copy-prior-year — copy last year's budgets
     * into a target year, with an optional percentage adjustment
     * (row 1142: prior year budgets could not be copied).
     */
    public function copyPriorYear(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000|max:2100',
            'adjust_percent' => 'nullable|numeric|min:-100|max:1000',
        ]);

        $owner = auth('sanctum')->user();
        // Owner-wide lookup on purpose: budgets are stored per owner and
        // may have no hotel_id, so the CurrentOwner hotel scope would
        // hide them. Hotel filtering is a report concern, not a copy one.
        $prior = Budget::where('owner_id', $owner->id)->where('year', $request->year - 1)->get();
        if ($prior->isEmpty()) {
            return responseError('validation_error', ['No budgets exist for ' . ($request->year - 1) . ' to copy']);
        }

        $adjust = (float) ($request->adjust_percent ?? 0);
        $copied = 0;
        foreach ($prior as $row) {
            Budget::updateOrCreate(
                ['owner_id' => $owner->id, 'hotel_id' => $row->hotel_id, 'year' => $request->year, 'month' => $row->month, 'category' => $row->category],
                ['amount' => round((float) $row->amount * (1 + $adjust / 100), 2)]
            );
            $copied++;
        }

        return responseSuccess('budgets_copied', ["Copied {$copied} budgets from " . ($request->year - 1)], [
            'year' => (int) $request->year,
            'copied' => $copied,
            'adjust_percent' => $adjust,
        ]);
    }

    /** POST /api/owner/bookings/{id}/short-link */
    public function storeShortLink($id)
    {
        $booking = Booking::currentOwner()->findOrFail($id);
        $owner = auth('sanctum')->user();

        $existing = BookingShortLink::where('booking_id', $booking->id)->first();
        if ($existing) {
            return responseSuccess('short_link', ['Short link fetched'], ['short_link' => $existing]);
        }

        do {
            $code = strtoupper(Str::random(6));
        } while (BookingShortLink::where('code', $code)->exists());

        $link = BookingShortLink::create([
            'owner_id' => $owner->id,
            'booking_id' => $booking->id,
            'code' => $code,
            'created_by' => $owner->id,
        ]);

        return responseSuccess('short_link_created', ['Short link created'], ['short_link' => $link]);
    }

    /** GET /api/public/b/{code} — resolve a booking short link (no auth, no guest PII). */
    public function resolveShortLink($code)
    {
        $link = BookingShortLink::where('code', strtoupper($code))->with('booking.hotel:id,name')->firstOrFail();

        return response()->json([
            'booking_number' => $link->booking->booking_number,
            'hotel' => $link->booking->hotel?->name,
            'check_in' => $link->booking->check_in,
            'check_out' => $link->booking->check_out,
            'status' => $link->booking->status,
        ]);
    }
}
