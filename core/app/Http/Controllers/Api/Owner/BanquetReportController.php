<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\EventBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BanquetReportController extends Controller
{
    /**
     * Per-booking report with venue, package, date, guests, totals, status.
     */
    public function bookings(Request $request)
    {
        $ownerId = getOwnerParentId() ?? auth()->user()->id;
        [$start, $end] = $this->dateRange($request);

        $bookings = EventBooking::where('owner_id', $ownerId)
            ->whereBetween('event_date', [$start->toDateString(), $end->toDateString()])
            ->with(['venue', 'package'])
            ->orderByDesc('event_date')
            ->get();

        $rows = $bookings->map(function ($b) {
            return [
                'booking_number' => $b->booking_number,
                'invoice_number' => $b->invoice_number,
                'event_name'     => $b->event_name,
                'event_date'     => $b->event_date,
                'start_time'     => $b->start_time,
                'end_time'       => $b->end_time,
                'venue'          => optional($b->venue)->name,
                'package'        => optional($b->package)->name,
                'guests'         => $b->guest_count,
                'subtotal'       => $b->subtotal,
                'discount'       => $b->discount,
                'tax'            => $b->tax,
                'total'          => $b->total_amount,
                'paid'           => $b->paid_amount,
                'due'            => round(((float) $b->total_amount) - ((float) $b->paid_amount), 2),
                'status'         => $b->status,
            ];
        });

        return responseSuccess('success', ['Banquet booking report retrieved'], [
            'bookings' => $rows,
            'totals'   => [
                'count'   => $rows->count(),
                'revenue' => round((float) $bookings->sum('total_amount'), 2),
                'paid'    => round((float) $bookings->sum('paid_amount'), 2),
            ],
            'range'    => ['start' => $start->toDateString(), 'end' => $end->toDateString()],
        ]);
    }

    /**
     * Monthly revenue + event counts grouped by year-month.
     */
    public function revenue(Request $request)
    {
        $ownerId = getOwnerParentId() ?? auth()->user()->id;
        [$start, $end] = $this->dateRange($request);

        $monthly = EventBooking::where('owner_id', $ownerId)
            ->whereBetween('event_date', [$start->toDateString(), $end->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->selectRaw("
                DATE_FORMAT(event_date, '%Y-%m') as period,
                COUNT(*) as events,
                COALESCE(SUM(subtotal),0)     as gross_total,
                COALESCE(SUM(tax),0)          as tax_total,
                COALESCE(SUM(total_amount),0) as net_total,
                COALESCE(SUM(paid_amount),0)  as collected")
            ->groupBy(DB::raw("DATE_FORMAT(event_date, '%Y-%m')"))
            ->orderByDesc('period')
            ->get();

        $totals = [
            'events'      => (int) $monthly->sum('events'),
            'gross_total' => round((float) $monthly->sum('gross_total'), 2),
            'tax_total'   => round((float) $monthly->sum('tax_total'), 2),
            'net_total'   => round((float) $monthly->sum('net_total'), 2),
            'collected'   => round((float) $monthly->sum('collected'), 2),
        ];

        return responseSuccess('success', ['Banquet revenue report retrieved'], [
            'totals'  => $totals,
            'revenue' => $monthly,
            'range'   => ['start' => $start->toDateString(), 'end' => $end->toDateString()],
        ]);
    }

    protected function dateRange(Request $request): array
    {
        // Group 9 (FA-291): the app sends from/to; accept them as
        // aliases for start_date/end_date.
        $end = $request->filled('end_date')
            ? \Carbon\Carbon::parse($request->end_date)->endOfDay()
            : ($request->filled('to') ? \Carbon\Carbon::parse($request->to)->endOfDay() : now()->endOfDay());
        $start = $request->filled('start_date')
            ? \Carbon\Carbon::parse($request->start_date)->startOfDay()
            : ($request->filled('from') ? \Carbon\Carbon::parse($request->from)->startOfDay() : (clone $end)->subYear()->startOfDay());

        if ($start->gt($end)) {
            $start = (clone $end)->subYear()->startOfDay();
        }
        return [$start, $end];
    }
}
