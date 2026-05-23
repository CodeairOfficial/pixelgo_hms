<?php

namespace App\Http\Controllers\Owner;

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
        $pageTitle    = 'Transaction Logs';
        $transactions = Transaction::currentOwner()->searchable(['trx'])->filter(['trx_type', 'remark'])->dateFilter()->orderBy('id', 'desc')->paginate(getPaginate());
        return view('owner.reports.transactions', compact('pageTitle', 'transactions'));
    }

    public function emailDetails($id)
    {
        $pageTitle = 'Email Details';
        $email = NotificationLog::findOrFail($id);
        return view('owner.reports.email_details', compact('pageTitle', 'email'));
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
        $pageTitle  = 'Booking Actions';
        $history    = BookingActionHistory::currentOwner();
        $remarks    = (clone $history)->groupBy('remark')->orderBy('remark')->get('remark');
        $bookingLog = (clone $history)->searchable(['booking:booking_number'])->filter(['remark'])->with('booking', 'actionBy')->orderBy('id', 'desc')->paginate(getPaginate());
        return view('owner.reports.booking_actions', compact('pageTitle', 'bookingLog', 'remarks'));
    }

    public function bookings(Request $request)
    {
        $pageTitle = 'Bookings';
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
        $rooms = Room::currentOwner()->orderByRaw('room_number * 1 ASC')->get();
        $roomTypes = RoomType::currentOwner()->get();

        return view('owner.reports.bookings', compact('pageTitle', 'bookings', 'roomTypes', 'rooms', 'insights'));
    }

    public function lateCheckouts(Request $request)
    {
        $pageTitle = 'Late Checkout Report';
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

        // Calculate insights
        $insightBookings = (clone $bookings)->get();
        $insights['total_late_checkouts'] = $insightBookings->count();
        $insights['hourly_checkouts'] = $insightBookings->where('late_checkout_type', 'hourly')->count();
        $insights['daily_checkouts'] = $insightBookings->where('late_checkout_type', 'daily')->count();
        $insights['total_late_charges'] = $insightBookings->sum('late_checkout_charge');

        $bookings = $bookings->latest()->with('bookedRooms.roomType', 'user', 'guest')->paginate(getPaginate());
        $roomTypes = RoomType::currentOwner()->get();
        $general = gs();

        return view('owner.reports.late_checkouts', compact('pageTitle', 'bookings', 'roomTypes', 'insights', 'general'));
    }

    public function waivedAmounts(Request $request)
    {
        $pageTitle = 'Waived Amounts Report';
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
        }

        // Calculate insights
        $insightBookings = (clone $bookings)->get();
        $insights['total_waivers'] = $insightBookings->count();
        $insights['total_waived_amount'] = $insightBookings->sum('waived_off_amount');
        $insights['avg_waiver_amount'] = $insightBookings->count() > 0 ? $insightBookings->avg('waived_off_amount') : 0;

        $bookings = $bookings->latest()->with('bookedRooms.roomType', 'user', 'guest', 'actionHistory.actionBy')->paginate(getPaginate());
        $staff = \App\Models\Owner::where('parent_id', getOwnerParentId())->get();
        $general = gs();

        return view('owner.reports.waived_amounts', compact('pageTitle', 'bookings', 'staff', 'insights', 'general'));
    }

    public function loyaltyTracking(Request $request)
    {
        $pageTitle = 'Loyalty Tracking Report';
        
        // Get guests with multiple bookings or waived amounts
        $loyalGuests = Booking::currentOwner()
            ->selectRaw('user_id, guest_id, COUNT(*) as booking_count, SUM(waived_off_amount) as total_waived, MAX(created_at) as last_booking')
            ->where(function ($q) {
                $q->whereNotNull('user_id')->orWhereNotNull('guest_id');
            })
            ->groupBy('user_id', 'guest_id')
            ->having('booking_count', '>=', 2)
            ->orHaving('total_waived', '>', 0)
            ->with('user', 'guest')
            ->orderBy('booking_count', 'desc')
            ->paginate(getPaginate());

        // Calculate insights
        $insights['total_loyal_guests'] = $loyalGuests->total();
        $insights['total_repeat_bookings'] = Booking::currentOwner()
            ->whereIn('user_id', $loyalGuests->pluck('user_id')->filter())
            ->orWhereIn('guest_id', $loyalGuests->pluck('guest_id')->filter())
            ->count();
        $insights['total_loyalty_waivers'] = $loyalGuests->sum('total_waived');
        $general = gs();

        return view('owner.reports.loyalty_tracking', compact('pageTitle', 'loyalGuests', 'insights', 'general'));
    }

    protected function getPaymentData($type, $pageTitle)
    {
        $paymentLog = PaymentLog::currentOwner()->where('type', $type)->searchable(['booking:booking_number', 'booking.user:username'])->with('booking.user', 'actionBy')->orderBy('id', 'desc')->paginate(getPaginate());

        return view('owner.reports.payment_history', compact('pageTitle', 'paymentLog', 'pageTitle'));
    }

    public function aggregatedOverview(Request $request)
    {
        $pageTitle = 'Aggregated Overview';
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

        return view('owner.reports.aggregated_overview', compact('pageTitle', 'kpis', 'hotels', 'hotelId', 'from', 'to', 'hotelMetrics'));
    }

    public function hotelComparison(Request $request)
    {
        $pageTitle = 'Hotel Comparison';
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

        return view('owner.reports.hotel_comparison', compact('pageTitle', 'rows', 'from', 'to'));
    }

    /**
     * Phase B3 — cross-outlet vendor analytics rollup (Blade).
     */
    public function vendorSummary(Request $request)
    {
        $ownerId = getOwnerParentId();
        $from = $request->get('from');
        $to = $request->get('to');
        $pageTitle = 'Vendor Summary (Cross-Outlet)';

        $bookingQuery = Booking::ownerOnly()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to));

        $bookings = (clone $bookingQuery)->count();
        $bookingRevenue = (float) ((clone $bookingQuery)
            ->selectRaw('SUM(booking_daily_price + tax_charge + service_cost + extra_charge + cancellation_fee - extra_charge_subtracted - total_discount) as revenue')
            ->value('revenue') ?? 0);
        $bookingPaid = (float) (clone $bookingQuery)->sum('paid_amount');
        $bookingDue = max(0, $bookingRevenue - $bookingPaid);

        $restaurantRevenue = (float) RestaurantOrderPayment::ownerOnly()
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->sum('amount');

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

        $kpis = compact('bookings', 'bookingRevenue', 'bookingPaid', 'bookingDue', 'restaurantRevenue', 'loyaltyEarned', 'loyaltyRedeemed', 'pendingRedemptions');
        $kpis['combinedRevenue'] = $bookingPaid + $restaurantRevenue;

        $outlets = BusinessOutlet::ownerOnly()->orderBy('name')->get();

        $bookingByOutlet = collect();
        if (Schema::hasColumn('bookings', 'outlet_id')) {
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
        if (Schema::hasTable('restaurant_order_payments') && Schema::hasColumn('restaurant_orders', 'outlet_id')) {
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

        $outletMetrics = [];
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

        return view('owner.reports.vendor_summary', compact('pageTitle', 'kpis', 'outletMetrics', 'from', 'to'));
    }
}
