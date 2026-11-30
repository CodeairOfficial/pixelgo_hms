<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingActionHistory;
use App\Models\NotificationLog;
use App\Models\PaymentLog;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\BookedRoom;
use App\Models\BusinessOutlet;
use App\Models\Restaurant\RestaurantOrderPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function transaction()
    {
        
        $transactions = Transaction::currentOwner()->searchable(['trx'])->filter(['trx_type', 'remark'])->dateFilter()->orderBy('id', 'desc')->paginate(getPaginate());
        // Group 9 (FA-098/099): the app reads flat type / reference /
        // booking_number. Transactions carry trx_type + trx and have no
        // booking link, so booking_number is null, not invented.
        $transactions->getCollection()->transform(function ($row) {
            $row->type = $row->trx_type;
            $row->reference = $row->trx;
            $row->booking_number = null;
            return $row;
        });
        return responseSuccess('success', ['Data fetched successfully'], ['transactions' => $transactions]);
    }

    public function emailDetails($id)
    {
        $ownerId = getOwnerParentId();
        $query = NotificationLog::query();
        if (Schema::hasColumn('notification_logs', 'owner_id')) {
            $query->where('owner_id', $ownerId);
        }
        $email = $query->findOrFail($id);
        return responseSuccess('success', ['Data fetched successfully'], ['email' => $email]);
    }

    public function paymentsReceived()
    {
        return $this->getPaymentData('BOOKING_PAYMENT_RECEIVED', 'Received Payments History');
    }

    public function paymentReturned()
    {
        return $this->getPaymentData('BOOKING_PAYMENT_RETURNED', 'Returned Payments History');
    }

    public function bookingSituationHistory()
    {
        $from = request()->get('from');
        $to = request()->get('to');
        $history    = BookingActionHistory::currentOwner();
        $remarks    = (clone $history)->groupBy('remark')->orderBy('remark')->get('remark');
        $bookingLog = (clone $history)->searchable(['booking:booking_number'])->filter(['remark'])->with('booking', 'actionBy')->orderBy('id', 'desc');
        // Group 9 (FA-291): honour the from/to range the app sends.
        if ($from) {
            $bookingLog = $bookingLog->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $bookingLog = $bookingLog->whereDate('created_at', '<=', $to);
        }
        $bookingLog = $bookingLog->paginate(getPaginate());
        // Group 9 (FA-292): the app reads flat keys (booking_number,
        // action_type, action_by_name, notes). The raw rows carry only
        // the booking + actionBy relations, so flatten them here.
        $bookingLog->getCollection()->transform(function ($row) {
            $row->booking_number = $row->booking->booking_number ?? null;
            $row->action_type = $row->remark;
            $by = $row->actionBy;
            $row->action_by_name = $by ? trim(($by->firstname ?? '') . ' ' . ($by->lastname ?? '')) : null;
            $row->notes = $row->details;
            return $row;
        });
        return responseSuccess('success', ['Data fetched successfully'], ['bookingLog' => $bookingLog, 'remarks' => $remarks]);
    }

    public function bookings(Request $request)
    {
        
        $bookings = Booking::currentOwner();

        if ($request->booking_number) {
            $bookings = $bookings->where('booking_number', $request->booking_number);
        }

        if ($request->guest) {
            $bookings = $bookings->where(function ($q) use ($request) {
                $q->whereHas('user', function ($user) use ($request) {
                    $user->where('firstname', 'like', "%$request->guest%")->orWhere('lastname', 'like', "%$request->guest%")->orWhere(function ($user) use ($request) {
                        $user->whereRaw("CONCAT(firstname, ' ',lastname) LIKE?", ["%$request->guest%"]);
                    })->orWhere('email', 'like', "%$request->guest%");
                })->orWhereHas('guest', function ($guest) use ($request) {
                    $guest->where('name', 'like', "%$request->guest%")->orWhere('email', 'like', "%$request->email%");
                });
            });
        }

        if ($request->room_type_id) {
            $bookings = $bookings->whereHas('bookedRooms', function ($bookedRooms) use ($request) {
                $bookedRooms->where('room_type_id', $request->room_type_id);
            });
        }

        if ($request->room_number) {
            $bookings = $bookings->whereHas('bookedRooms', function ($bookedRooms) use ($request) {
                $bookedRooms->where('room_number', $request->room_number);
            });
        }

        $bookings = $bookings->customDateFilter()->customDateFilter('check_in')->customDateFilter('check_out');

        $insights['total_bookings'] = (clone $bookings)->count();
        $insights['paid_amount'] = (clone $bookings)->sum('paid_amount');
        $insights['total_amount'] = (clone $bookings)
            ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
            ->value('revenue') ?? 0;
        $insights['due_amount'] = max(0, (float) $insights['total_amount'] - (float) $insights['paid_amount']);

        $bookings = $bookings->latest()->with('bookedRooms.roomType', 'user', 'guest')->paginate(getPaginate());
        // Group 9 (FA-293): the app reads total_amount + due_amount per
        // row, but Booking has no such columns or accessors. Flatten
        // them with the same revenue formula the insights use.
        $bookings->getCollection()->transform(function ($row) {
            $total = (float) $row->booking_daily_price + (float) $row->tax_charge + (float) $row->service_cost + (float) $row->extra_charge + (float) $row->cancellation_fee - (float) $row->extra_charge_subtracted - (float) $row->total_discount;
            $row->total_amount = $total;
            $row->due_amount = max(0, $total - (float) $row->paid_amount);
            return $row;
        });
        $rooms = Room::currentOwner()->orderByRaw('room_number * 1 ASC')->get();
        $roomTypes = RoomType::currentOwner()->get();

        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings, 'roomTypes' => $roomTypes, 'rooms' => $rooms, 'insights' => $insights]);
    }

    public function lateCheckouts(Request $request)
    {
        
        $bookings = Booking::currentOwner()->whereNotNull('late_checkout_type');

        // Filter by late checkout type
        if ($request->late_checkout_type) {
            $bookings = $bookings->where('late_checkout_type', $request->late_checkout_type);
        }

        // Filter by guest
        if ($request->guest) {
            $bookings = $bookings->where(function ($q) use ($request) {
                $q->whereHas('user', function ($user) use ($request) {
                    $user->where('firstname', 'like', "%$request->guest%")->orWhere('lastname', 'like', "%$request->guest%")->orWhere(function ($user) use ($request) {
                        $user->whereRaw("CONCAT(firstname, ' ',lastname) LIKE?", ["%$request->guest%"]);
                    })->orWhere('email', 'like', "%$request->guest%");
                })->orWhereHas('guest', function ($guest) use ($request) {
                    $guest->where('name', 'like', "%$request->guest%")->orWhere('email', 'like', "%$request->guest%");
                });
            });
        }

        // Filter by room type
        if ($request->room_type_id) {
            $bookings = $bookings->whereHas('bookedRooms', function ($bookedRooms) use ($request) {
                $bookedRooms->where('room_type_id', $request->room_type_id);
            });
        }

        $bookings = $bookings->customDateFilter('check_out');

        // Group 9 (FA-291): the app sends from/to; for this report the
        // range is the check-out date, not created_at.
        if (!request()->check_out) {
            $bookings = $bookings->when(request()->get('from'), fn($q, $f) => $q->whereDate('check_out', '>=', $f))
                ->when(request()->get('to'), fn($q, $t) => $q->whereDate('check_out', '<=', $t));
        }

        // Calculate insights
        $insightBookings = (clone $bookings)->get();
        $insights['total_late_checkouts'] = $insightBookings->count();
        $insights['hourly_checkouts'] = $insightBookings->where('late_checkout_type', 'hourly')->count();
        $insights['daily_checkouts'] = $insightBookings->where('late_checkout_type', 'daily')->count();
        $insights['total_late_charges'] = $insightBookings->sum('late_checkout_charge');

        $bookings = $bookings->latest()->with('bookedRooms.roomType', 'user', 'guest')->paginate(getPaginate());
        $bookings->getCollection()->transform(function ($row) {
            $row->room_numbers = $row->bookedRooms->map(fn($br) => $br->room_number)->filter()->values()->implode(', ');
            $row->checkout_time = $row->check_out_time ?? $row->checked_out_at;
            // Group 9 (FA-294): late hours are real, not stored — the
            // actual checkout time vs the hotel's standard checkout
            // time (same comparison Booking::isDelayed uses).
            $row->late_checkout_hours = null;
            try {
                $actual = \Carbon\Carbon::parse($row->check_out . ' ' . ($row->check_out_time ?: '00:00:00'));
                $standard = \Carbon\Carbon::parse($row->check_out . ' ' . (hotelSetting()?->checkout_time ?: '11:00:00'));
                $late = $actual->diffInMinutes($standard, false);
                $row->late_checkout_hours = $late > 0 ? round($late / 60, 1) : 0;
            } catch (\Throwable $e) {
                $row->late_checkout_hours = null;
            }
            return $row;
        });
        $roomTypes = RoomType::currentOwner()->get();
        $general = gs();

        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings, 'roomTypes' => $roomTypes, 'insights' => $insights, 'general' => $general]);
    }

    public function waivedAmounts(Request $request)
    {
        
        $bookings = Booking::currentOwner()->where('waived_off_amount', '>', 0);

        // Filter by guest
        if ($request->guest) {
            $bookings = $bookings->where(function ($q) use ($request) {
                $q->whereHas('user', function ($user) use ($request) {
                    $user->where('firstname', 'like', "%$request->guest%")->orWhere('lastname', 'like', "%$request->guest%")->orWhere(function ($user) use ($request) {
                        $user->whereRaw("CONCAT(firstname, ' ',lastname) LIKE?", ["%$request->guest%"]);
                    })->orWhere('email', 'like', "%$request->guest%");
                })->orWhereHas('guest', function ($guest) use ($request) {
                    $guest->where('name', 'like', "%$request->guest%")->orWhere('email', 'like', "%$request->guest%");
                });
            });
        }

        // Filter by staff who applied waiver
        if ($request->staff_id) {
            $bookings = $bookings->whereHas('actionHistory', function ($history) use ($request) {
                $history->where('remark', 'Waiver Applied')->where('action_by', $request->staff_id);
            });
        }

        // Apply date filtering
        if (request()->created_at) {
            $date = request()->created_at;
            try {
                $date = explode('-', $date);
                $startDate = \Carbon\Carbon::parse(trim($date[0]))->format('Y-m-d');
                $endDate = @$date[1] ? \Carbon\Carbon::parse(trim(@$date[1]))->format('Y-m-d') : $startDate;
                $bookings = $bookings->whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate);
            } catch (\Exception $e) {
                // If date parsing fails, continue without date filter
            }
        } elseif (request()->get('from') || request()->get('to')) {
            // Group 9 (FA-291): the app sends from/to, not the legacy
            // created_at dash-range.
            $bookings = $bookings->when(request()->get('from'), fn($q, $f) => $q->whereDate('created_at', '>=', $f))
                ->when(request()->get('to'), fn($q, $t) => $q->whereDate('created_at', '<=', $t));
        }

        // Calculate insights
        $insightBookings = (clone $bookings)->get();
        $insights['total_waivers'] = $insightBookings->count();
        $insights['total_waived_amount'] = $insightBookings->sum('waived_off_amount');
        $insights['avg_waiver_amount'] = $insightBookings->count() > 0 ? $insightBookings->avg('waived_off_amount') : 0;

        $bookings = $bookings->latest()->with('bookedRooms.roomType', 'user', 'guest', 'actionHistory.actionBy')->paginate(getPaginate());
        // Group 9 (FA-296): the app reads flat waiver_reason /
        // waived_by_name / waived_at. Take the LATEST 'Waiver Applied'
        // history row per booking.
        $bookings->getCollection()->transform(function ($row) {
            $waiver = $row->actionHistory->where('remark', 'Waiver Applied')->last();
            $row->waiver_reason = $waiver?->details;
            $by = $waiver?->actionBy;
            $row->waived_by_name = $by ? trim(($by->firstname ?? '') . ' ' . ($by->lastname ?? '')) : null;
            $row->waived_at = $waiver?->created_at;
            return $row;
        });
        $staff = \App\Models\Owner::where('parent_id', getOwnerParentId())->get();
        $general = gs();

        return responseSuccess('success', ['Data fetched successfully'], ['bookings' => $bookings, 'staff' => $staff, 'insights' => $insights, 'general' => $general]);
    }

    // Group 7 (FA-161/FA-295): rebuilt on the loyalty tables. The old
    // version never read any loyalty table — it grouped bookings by
    // repeat/waiver. Entries now carry earned/redeemed/expired/outstanding
    // per guest plus tier, bookings and lifetime value, in the shape the
    // vendor app's loyalty-tracking screen expects (dataKey 'entries',
    // fields guest.name/email, tier, points, total_bookings,
    // lifetime_value, last_visit). Booking stats stay as supplementary
    // columns, not the grouping.
    public function loyaltyTracking(Request $request)
    {
        $ownerId = getOwnerParentId();

        $loyalGuests = \App\Services\LoyaltyService::loyalGuestsReport($ownerId, getPaginate());
        $insights = \App\Services\LoyaltyService::loyaltyInsights($ownerId);

        $entries = $loyalGuests->through(function ($row) {
            $tier = \App\Services\LoyaltyService::tierFor((int) $row->total_points);
            return [
                'guest' => [
                    'name' => trim(($row->firstname ?? '') . ' ' . ($row->lastname ?? '')),
                    'email' => $row->email,
                ],
                'tier' => $tier['tier'],
                'points' => (int) $row->points_outstanding,
                'points_earned' => (int) $row->points_earned,
                'points_redeemed' => (int) $row->points_redeemed,
                'points_expired' => (int) $row->points_expired,
                'points_outstanding' => (int) $row->points_outstanding,
                'total_bookings' => (int) $row->booking_count,
                'total_waived' => (float) $row->total_waived,
                'lifetime_value' => (float) $row->lifetime_value,
                'last_visit' => $row->last_booking,
            ];
        });

        return responseSuccess('success', ['Data fetched successfully'], ['entries' => $entries, 'insights' => $insights]);
    }

    protected function getPaymentData($type, $pageTitle)
    {
        $from = request()->get('from');
        $to = request()->get('to');
        $paymentLog = PaymentLog::currentOwner()->where('type', $type)->searchable(['booking:booking_number', 'booking.user:username'])->with('booking.user', 'actionBy')->orderBy('id', 'desc');
        // Group 9 (FA-291): honour the from/to range the app sends.
        if ($from) {
            $paymentLog = $paymentLog->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $paymentLog = $paymentLog->whereDate('created_at', '<=', $to);
        }
        $paymentLog = $paymentLog->paginate(getPaginate());
        // Group 9 (FA-098/099): the app reads flat booking_number +
        // method. PaymentLog carries neither column — flatten them from
        // the booking relation and the payment_system/gateway_name.
        $paymentLog->getCollection()->transform(function ($row) {
            $row->booking_number = $row->booking->booking_number ?? null;
            $row->method = $row->payment_system ?? $row->gateway_name;
            return $row;
        });

        return responseSuccess('success', ['Data fetched successfully'], ['paymentLog' => $paymentLog]);
    }

    public function aggregatedOverview(Request $request)
    {
        
        $from = $request->get('from');
        $to = $request->get('to');
        $hotelId = $request->get('hotel_id');

        $hotels = Hotel::ownerOnly()->orderBy('name')->get();

        $bookingQuery = Booking::ownerOnly();
        if ($hotelId) { $bookingQuery->where('hotel_id', (int) $hotelId); }
        if ($from) { $bookingQuery->whereDate('created_at', '>=', $from); }
        if ($to) { $bookingQuery->whereDate('created_at', '<=', $to); }

        $kpis = [];
        $kpis['bookings'] = (clone $bookingQuery)->count();
        $kpis['booking_revenue'] = (clone $bookingQuery)
            ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
            ->value('revenue') ?? 0;
        $kpis['booking_paid'] = (clone $bookingQuery)->sum('paid_amount');
        $kpis['booking_due'] = max(0, (float) $kpis['booking_revenue'] - (float) $kpis['booking_paid']);

        $restTotal = RestaurantOrderPayment::ownerOnly();
        if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn((new RestaurantOrderPayment())->getTable(), 'hotel_id')) {
            $restTotal->where('hotel_id', (int) $hotelId);
        }
        if ($from) { $restTotal->whereDate('created_at', '>=', $from); }
        if ($to) { $restTotal->whereDate('created_at', '<=', $to); }
        $kpis['restaurant_revenue'] = (clone $restTotal)->sum('amount');

        $kpis['combined_revenue'] = (float) $kpis['booking_paid'] + (float) $kpis['restaurant_revenue'];

        $bookingByHotel = Booking::ownerOnly()
            ->when($from, function ($q) use ($from) { $q->whereDate('created_at', '>=', $from); })
            ->when($to, function ($q) use ($to) { $q->whereDate('created_at', '<=', $to); })
            ->select('hotel_id', DB::raw('COUNT(*) as bookings'), DB::raw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as booking_revenue'), DB::raw('SUM(paid_amount) as booking_paid'))
            ->groupBy('hotel_id')
            ->get();

        $restByHotel = DB::table('restaurant_order_payments as p')
            ->join('restaurant_orders as o', 'o.id', '=', 'p.order_id')
            ->where(function($q){ $q->where('o.owner_id', getOwnerParentId())->orWhere('o.vendor_id', getOwnerParentId()); })
            ->when($from, function ($q) use ($from) { $q->whereDate('p.created_at', '>=', $from); })
            ->when($to, function ($q) use ($to) { $q->whereDate('p.created_at', '<=', $to); })
            ->select('o.hotel_id', DB::raw('SUM(p.amount) as restaurant_revenue'))
            ->groupBy('o.hotel_id')
            ->get();

        $hotelMetrics = [];
        foreach ($hotels as $h) {
            $b = $bookingByHotel->firstWhere('hotel_id', $h->id);
            $r = $restByHotel->firstWhere('hotel_id', $h->id);
            $hotelMetrics[] = [
                'hotel' => $h,
                'bookings' => $b ? (int) $b->bookings : 0,
                'booking_revenue' => $b ? (float) $b->booking_revenue : 0,
                'booking_paid' => $b ? (float) $b->booking_paid : 0,
                'restaurant_revenue' => $r ? (float) $r->restaurant_revenue : 0,
                'combined_revenue' => ($b ? (float) $b->booking_paid : 0) + ($r ? (float) $r->restaurant_revenue : 0),
            ];
        }

        return responseSuccess('success', ['Data fetched successfully'], ['kpis' => $kpis, 'hotels' => $hotels, 'hotelId' => $hotelId, 'from' => $from, 'to' => $to, 'hotelMetrics' => $hotelMetrics]);
    }

    public function hotelComparison(Request $request)
    {
        
        $from = $request->get('from');
        $to = $request->get('to');
        $hotels = Hotel::ownerOnly()->orderBy('name')->get();

        $start = $from ? Carbon::parse($from)->startOfDay() : null;
        $end = $to ? Carbon::parse($to)->endOfDay() : null;

        $rows = [];
        foreach ($hotels as $h) {
            $bq = Booking::ownerOnly()->where('hotel_id', $h->id);
            if ($start) { $bq->whereDate('created_at', '>=', $start->toDateString()); }
            if ($end) { $bq->whereDate('created_at', '<=', $end->toDateString()); }
            $bookings = (clone $bq)->count();
            $bookingRevenue = (clone $bq)
                ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
                ->value('revenue') ?? 0;
            $bookingPaid = (clone $bq)->sum('paid_amount');

            $rq = DB::table('restaurant_order_payments as p')
                ->join('restaurant_orders as o', 'o.id', '=', 'p.order_id')
                ->where(function($q){ $q->where('o.owner_id', getOwnerParentId())->orWhere('o.vendor_id', getOwnerParentId()); })
                ->where('o.hotel_id', $h->id);
            if ($start) { $rq->whereDate('p.created_at', '>=', $start->toDateString()); }
            if ($end) { $rq->whereDate('p.created_at', '<=', $end->toDateString()); }
            $restaurantRevenue = (float) $rq->sum('p.amount');

            $roomsCount = Room::ownerOnly()->active()->where('hotel_id', $h->id)->count();
            $days = ($start && $end) ? max(1, $start->diffInDays($end) + 1) : 0;
            $bookedRoomsDays = 0;
            if ($days > 0) {
                $brq = BookedRoom::active()->ownerOnly()->where('hotel_id', $h->id)->when($start, function ($q) use ($start) { $q->whereDate('booked_for', '>=', $start->toDateString()); })->when($end, function ($q) use ($end) { $q->whereDate('booked_for', '<=', $end->toDateString()); });
                $bookedRoomsDays = (clone $brq)->count();
            }
            $occupancy = ($roomsCount > 0 && $days > 0) ? round(($bookedRoomsDays / ($roomsCount * $days)) * 100, 2) : null;

            $rows[] = [
                'hotel' => $h,
                'bookings' => $bookings,
                'booking_revenue' => (float) $bookingRevenue,
                'booking_paid' => (float) $bookingPaid,
                'restaurant_revenue' => (float) $restaurantRevenue,
                'combined_revenue' => (float) $bookingPaid + (float) $restaurantRevenue,
                'rooms' => $roomsCount,
                'days' => $days,
                'occupancy' => $occupancy,
            ];
        }

        return responseSuccess('success', ['Data fetched successfully'], ['rows' => $rows, 'from' => $from, 'to' => $to]);
    }

    /**
     * Phase B3 — cross-outlet vendor analytics rollup.
     *
     * Returns combined KPIs for the entire vendor (all outlets, no outlet
     * filter), plus a per-outlet breakdown so the UI can highlight which
     * outlet is driving the numbers.
     */
    public function vendorSummary(Request $request)
    {
        $ownerId = getOwnerParentId();
        $from = $request->get('from');
        $to = $request->get('to');

        // Group 10 (FA-497): the vendor app widget calls this endpoint
        // with NO from/to and reads bookings_yesterday /
        // revenue_yesterday / paid_yesterday / due_yesterday /
        // restaurant_yesterday to render "% vs yesterday" — but the
        // endpoint returned none of those keys, and with no window it
        // aggregated ALL time, so "today vs yesterday" was meaningless.
        // No window now means TODAY, and the *_yesterday keys cover the
        // same-length window immediately before it.
        if (!$from && !$to) {
            $from = $to = now()->toDateString();
        }
        $fromDate = \Carbon\Carbon::parse($from)->startOfDay();
        $toDate = $to ? \Carbon\Carbon::parse($to)->startOfDay() : $fromDate->copy();
        $windowDays = $fromDate->diffInDays($toDate) + 1;
        $prevTo = $fromDate->copy()->subDay();
        $prevFrom = $prevTo->copy()->subDays($windowDays - 1);

        $current = $this->computeWindowMetrics($fromDate->toDateString(), $toDate->toDateString());
        $previous = $this->computeWindowMetrics($prevFrom->toDateString(), $prevTo->toDateString());
        $from = $fromDate->toDateString();
        $to = $toDate->toDateString();

        // Loyalty rollup (vendor-wide)
        $loyaltyEarned = 0;
        $loyaltyRedeemed = 0;
        if (Schema::hasTable('loyalty_point_histories')) {
            $lph = DB::table('loyalty_point_histories')
                ->when(Schema::hasColumn('loyalty_point_histories', 'owner_id'), fn($q) => $q->where('owner_id', $ownerId))
                ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
                ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to));
            $loyaltyEarned = (int) (clone $lph)->where('type', 'earned')->sum('points');
            $loyaltyRedeemed = (int) abs((clone $lph)->where('type', 'redeemed')->sum('points'));
        }
        $pendingRedemptions = 0;
        if (Schema::hasTable('loyalty_redemptions') && Schema::hasColumn('loyalty_redemptions', 'owner_id')) {
            $pendingRedemptions = (int) DB::table('loyalty_redemptions')
                ->where('owner_id', $ownerId)
                ->where('status', 'pending')
                ->count();
        }

        $kpis = [
            'bookings'            => $current['bookings'],
            'booking_revenue'     => $current['booking_revenue'],
            'booking_paid'        => $current['booking_paid'],
            'booking_due'         => $current['booking_due'],
            'restaurant_revenue'  => $current['restaurant_revenue'],
            'combined_revenue'    => $current['booking_paid'] + $current['restaurant_revenue'],
            // Group 10 (FA-497): the previous same-length window, so the
            // vendor app can render "% vs yesterday" honestly.
            'bookings_yesterday'   => $previous['bookings'],
            'revenue_yesterday'    => $previous['booking_revenue'],
            'paid_yesterday'       => $previous['booking_paid'],
            'due_yesterday'        => $previous['booking_due'],
            'restaurant_yesterday' => $previous['restaurant_revenue'],
            'loyalty_earned'      => $loyaltyEarned,
            'loyalty_redeemed'    => $loyaltyRedeemed,
            'pending_redemptions' => $pendingRedemptions,
        ];

        // Per-outlet breakdown (booking + restaurant grouped by outlet_id)
        $outlets = BusinessOutlet::ownerOnly()->orderBy('name')->get(['id', 'name', 'module', 'is_default']);

        $outletMetrics = [];
        $bookingHasOutlet = Schema::hasColumn('bookings', 'outlet_id');
        $bookingByOutlet = collect();
        if ($bookingHasOutlet) {
            $bookingByOutlet = Booking::ownerOnly()
                ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
                ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
                ->select('outlet_id',
                    DB::raw('COUNT(*) as bookings'),
                    DB::raw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as booking_revenue'),
                    DB::raw('SUM(paid_amount) as booking_paid'))
                ->groupBy('outlet_id')
                ->get();
        }

        $restByOutlet = collect();
        if (Schema::hasTable('restaurant_order_payments') && Schema::hasTable('restaurant_orders') && Schema::hasColumn('restaurant_orders', 'outlet_id')) {
            $restByOutlet = DB::table('restaurant_order_payments as p')
                ->join('restaurant_orders as o', 'o.id', '=', 'p.order_id')
                ->where(function ($q) use ($ownerId) {
                    $q->where('o.owner_id', $ownerId)->orWhere('o.vendor_id', $ownerId);
                })
                ->when($from, fn($q) => $q->whereDate('p.created_at', '>=', $from))
                ->when($to, fn($q) => $q->whereDate('p.created_at', '<=', $to))
                ->select('o.outlet_id', DB::raw('SUM(p.amount) as restaurant_revenue'))
                ->groupBy('o.outlet_id')
                ->get();
        }

        foreach ($outlets as $o) {
            $b = $bookingByOutlet->firstWhere('outlet_id', $o->id);
            $r = $restByOutlet->firstWhere('outlet_id', $o->id);
            $outletMetrics[] = [
                'outlet'             => $o,
                'bookings'           => $b ? (int) $b->bookings : 0,
                'booking_revenue'    => $b ? (float) $b->booking_revenue : 0,
                'booking_paid'       => $b ? (float) $b->booking_paid : 0,
                'restaurant_revenue' => $r ? (float) $r->restaurant_revenue : 0,
                'combined_revenue'   => ($b ? (float) $b->booking_paid : 0) + ($r ? (float) $r->restaurant_revenue : 0),
            ];
        }

        // Rows lacking an outlet_id (legacy data) — surface so the vendor
        // can see the magnitude of unscoped activity.
        $windowBookingQuery = Booking::ownerOnly()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to));
        $unscoped = [
            'bookings'        => $bookingHasOutlet ? (int) ((clone $windowBookingQuery)->whereNull('outlet_id')->count()) : 0,
            'booking_revenue' => $bookingHasOutlet
                ? (float) ((clone $windowBookingQuery)->whereNull('outlet_id')
                    ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as r')
                    ->value('r') ?? 0)
                : 0,
        ];

        return responseSuccess('success', ['Vendor summary fetched'], [
            'kpis'           => $kpis,
            'outlet_metrics' => $outletMetrics,
            'unscoped'       => $unscoped,
            'from'           => $from,
            'to'             => $to,
        ]);
    }

    /**
     * Group 10 (FA-497): the five window metrics vendorSummary
     * reports, extracted so the current window and the previous
     * same-length window are computed by the same code.
     */
    private function computeWindowMetrics(string $from, string $to): array
    {
        $bookingQuery = Booking::ownerOnly()
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        $bookings = (clone $bookingQuery)->count();
        $bookingRevenue = (float) ((clone $bookingQuery)
            ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
            ->value('revenue') ?? 0);
        $bookingPaid = (float) (clone $bookingQuery)->sum('paid_amount');
        $bookingDue = max(0, $bookingRevenue - $bookingPaid);

        $restaurantRevenue = (float) RestaurantOrderPayment::ownerOnly()
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->sum('amount');

        return [
            'bookings'           => $bookings,
            'booking_revenue'    => $bookingRevenue,
            'booking_paid'       => $bookingPaid,
            'booking_due'        => $bookingDue,
            'restaurant_revenue' => $restaurantRevenue,
        ];
    }
}
