<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Owner-facing GST reports.
 *
 * Schema limitations as of this writing:
 *   - bookings.tax_charge is a single decimal; there is no CGST/SGST/IGST split column.
 *   - There is no HSN/SAC column per line; we assume 996311 for accommodation, 996331 for F&B.
 *   - Customer GSTIN is not stored per booking, so every row is treated as B2C.
 *   - Place of supply is not tracked; intra-state is assumed (CGST/SGST 50/50 split, IGST = 0).
 *
 * These are documented in the blade views' footnote so accountants can adjust before filing.
 */
class GstReportController extends Controller
{
    private const HSN_ACCOMMODATION = '996311';
    private const HSN_RESTAURANT    = '996331';

    public function gstr1(Request $request)
    {
        $pageTitle = 'GSTR-1 Report (Sales)';
        $period    = $this->resolvePeriod($request);
        $rows      = $this->aggregateDaily($period['from'], $period['to']);
        $totals    = $this->totalsFromRows($rows);

        if ($this->wantsExport($request)) {
            return $this->handleExport($request, 'gstr1', $rows, $totals, $period);
        }
        if ($request->wantsJson()) {
            return $this->jsonPayload('gstr1', $rows, $totals, $period);
        }

        return view('owner.reports.gst.gstr1', compact('pageTitle', 'rows', 'totals', 'period'));
    }

    public function gstr3b(Request $request)
    {
        $pageTitle = 'GSTR-3B Report (Summary)';
        $period    = $this->resolvePeriod($request);
        $rows      = $this->aggregateDaily($period['from'], $period['to']);
        $totals    = $this->totalsFromRows($rows);
        $summary   = $this->summary3b($totals);

        if ($this->wantsExport($request)) {
            return $this->handleExport($request, 'gstr3b', $rows, $totals, $period, $summary);
        }
        if ($request->wantsJson()) {
            return $this->jsonPayload('gstr3b', $rows, $totals, $period, $summary);
        }

        return view('owner.reports.gst.gstr3b', compact('pageTitle', 'rows', 'totals', 'summary', 'period'));
    }

    public function gstr9(Request $request)
    {
        $pageTitle = 'GSTR-9 Report (Annual)';
        $period    = $this->resolveFinancialYear($request);
        $rows      = $this->aggregateMonthly($period['from'], $period['to']);
        $totals    = $this->totalsFromRows($rows);

        if ($this->wantsExport($request)) {
            return $this->handleExport($request, 'gstr9', $rows, $totals, $period);
        }
        if ($request->wantsJson()) {
            return $this->jsonPayload('gstr9', $rows, $totals, $period);
        }

        return view('owner.reports.gst.gstr9', compact('pageTitle', 'rows', 'totals', 'period'));
    }

    public function cmp08(Request $request)
    {
        $pageTitle = 'CMP-08 Report (Composition)';
        $period    = $this->resolvePeriod($request);
        $rows      = $this->aggregateDaily($period['from'], $period['to']);
        $totals    = $this->totalsFromRows($rows);

        if ($this->wantsExport($request)) {
            return $this->handleExport($request, 'cmp08', $rows, $totals, $period);
        }
        if ($request->wantsJson()) {
            return $this->jsonPayload('cmp08', $rows, $totals, $period);
        }

        return view('owner.reports.gst.cmp08', compact('pageTitle', 'rows', 'totals', 'period'));
    }

    public function gstr4(Request $request)
    {
        $pageTitle = 'GSTR-4 Report (Composition Annual)';
        $period    = $this->resolveFinancialYear($request);
        $rows      = $this->aggregateMonthly($period['from'], $period['to']);
        $totals    = $this->totalsFromRows($rows);

        if ($this->wantsExport($request)) {
            return $this->handleExport($request, 'gstr4', $rows, $totals, $period);
        }
        if ($request->wantsJson()) {
            return $this->jsonPayload('gstr4', $rows, $totals, $period);
        }

        return view('owner.reports.gst.gstr4', compact('pageTitle', 'rows', 'totals', 'period'));
    }

    private function wantsExport(Request $request): bool
    {
        return $request->has('format') && in_array(strtolower((string) $request->input('format')), ['csv', 'excel'], true);
    }

    private function jsonPayload(string $report, array $rows, array $totals, array $period, array $summary = [])
    {
        return response()->json([
            'status'  => 'success',
            'message' => strtoupper($report) . ' report retrieved',
            'data'    => [
                'report'  => $report,
                'period'  => [
                    'from' => $period['from']->toIso8601String(),
                    'to'   => $period['to']->toIso8601String(),
                ],
                'rows'    => $rows,
                'totals'  => $totals,
                'summary' => $summary,
                'notes'   => [
                    'GSTIN per booking is not stored — rows treated as B2C.',
                    'HSN 996311 (accommodation), 996331 (F&B) assumed.',
                    'Intra-state assumed: CGST/SGST 50/50 of tax_total, IGST = 0.',
                ],
            ],
        ]);
    }

    private function resolvePeriod(Request $request): array
    {
        $from = $request->input('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : Carbon::now()->startOfMonth();
        $to = $request->input('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : Carbon::now()->endOfMonth();
        return ['from' => $from, 'to' => $to];
    }

    private function resolveFinancialYear(Request $request): array
    {
        if ($request->input('from') && $request->input('to')) {
            return $this->resolvePeriod($request);
        }
        $now = Carbon::now();
        $startYear = $now->month >= 4 ? $now->year : $now->year - 1;
        return [
            'from' => Carbon::create($startYear, 4, 1)->startOfDay(),
            'to'   => Carbon::create($startYear + 1, 3, 31)->endOfDay(),
        ];
    }

    private function ownerId(): int
    {
        return (int) auth()->guard('owner')->id();
    }

    private function aggregateDaily(Carbon $from, Carbon $to): array
    {
        $bookings = Booking::where('owner_id', $this->ownerId())
            ->whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 0)
            ->select(
                DB::raw('DATE(created_at) as period'),
                DB::raw('COUNT(*) as invoice_count'),
                DB::raw('COALESCE(SUM(booking_daily_price), 0) as taxable_value'),
                DB::raw('COALESCE(SUM(tax_charge), 0) as tax_total'),
                DB::raw('COALESCE(SUM(booking_daily_price + tax_charge + COALESCE(service_cost,0) + COALESCE(extra_charge,0) - COALESCE(extra_charge_subtracted,0) - COALESCE(waived_off_amount,0)), 0) as gross_total')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $restaurant = $this->aggregateRestaurantDaily($from, $to);

        $merged = [];
        foreach ($bookings as $b) {
            $key                  = (string) $b->period;
            $merged[$key]         = $this->blankRow($key);
            $merged[$key]['accommodation_taxable'] = (float) $b->taxable_value;
            $merged[$key]['accommodation_tax']     = (float) $b->tax_total;
            $merged[$key]['accommodation_gross']   = (float) $b->gross_total;
            $merged[$key]['invoice_count']         += (int) $b->invoice_count;
        }
        foreach ($restaurant as $r) {
            $key                 = (string) $r->period;
            $merged[$key]        = $merged[$key] ?? $this->blankRow($key);
            $merged[$key]['fnb_taxable']  = (float) $r->taxable_value;
            $merged[$key]['fnb_tax']      = (float) $r->tax_total;
            $merged[$key]['fnb_gross']    = (float) $r->gross_total;
            $merged[$key]['invoice_count']+= (int) $r->invoice_count;
        }

        return $this->postProcessRows($merged);
    }

    private function aggregateMonthly(Carbon $from, Carbon $to): array
    {
        $bookings = Booking::where('owner_id', $this->ownerId())
            ->whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 0)
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as period"),
                DB::raw('COUNT(*) as invoice_count'),
                DB::raw('COALESCE(SUM(booking_daily_price), 0) as taxable_value'),
                DB::raw('COALESCE(SUM(tax_charge), 0) as tax_total'),
                DB::raw('COALESCE(SUM(booking_daily_price + tax_charge + COALESCE(service_cost,0) + COALESCE(extra_charge,0) - COALESCE(extra_charge_subtracted,0) - COALESCE(waived_off_amount,0)), 0) as gross_total')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $restaurant = $this->aggregateRestaurantMonthly($from, $to);

        $merged = [];
        foreach ($bookings as $b) {
            $key                  = (string) $b->period;
            $merged[$key]         = $this->blankRow($key);
            $merged[$key]['accommodation_taxable'] = (float) $b->taxable_value;
            $merged[$key]['accommodation_tax']     = (float) $b->tax_total;
            $merged[$key]['accommodation_gross']   = (float) $b->gross_total;
            $merged[$key]['invoice_count']         += (int) $b->invoice_count;
        }
        foreach ($restaurant as $r) {
            $key                 = (string) $r->period;
            $merged[$key]        = $merged[$key] ?? $this->blankRow($key);
            $merged[$key]['fnb_taxable']  = (float) $r->taxable_value;
            $merged[$key]['fnb_tax']      = (float) $r->tax_total;
            $merged[$key]['fnb_gross']    = (float) $r->gross_total;
            $merged[$key]['invoice_count']+= (int) $r->invoice_count;
        }

        return $this->postProcessRows($merged);
    }

    private function aggregateRestaurantDaily(Carbon $from, Carbon $to)
    {
        if (!Schema::hasTable('restaurant_orders')) {
            return collect();
        }
        $query = DB::table('restaurant_orders')
            ->whereBetween('created_at', [$from, $to])
            ->select(
                DB::raw('DATE(created_at) as period'),
                DB::raw('COUNT(*) as invoice_count'),
                DB::raw('COALESCE(SUM(subtotal), 0) as taxable_value'),
                DB::raw('COALESCE(SUM(tax_total), 0) as tax_total'),
                DB::raw('COALESCE(SUM(grand_total), 0) as gross_total')
            )
            ->groupBy('period')
            ->orderBy('period');

        if (Schema::hasColumn('restaurant_orders', 'owner_id')) {
            $query->where('owner_id', $this->ownerId());
        }
        return $query->get();
    }

    private function aggregateRestaurantMonthly(Carbon $from, Carbon $to)
    {
        if (!Schema::hasTable('restaurant_orders')) {
            return collect();
        }
        $query = DB::table('restaurant_orders')
            ->whereBetween('created_at', [$from, $to])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as period"),
                DB::raw('COUNT(*) as invoice_count'),
                DB::raw('COALESCE(SUM(subtotal), 0) as taxable_value'),
                DB::raw('COALESCE(SUM(tax_total), 0) as tax_total'),
                DB::raw('COALESCE(SUM(grand_total), 0) as gross_total')
            )
            ->groupBy('period')
            ->orderBy('period');

        if (Schema::hasColumn('restaurant_orders', 'owner_id')) {
            $query->where('owner_id', $this->ownerId());
        }
        return $query->get();
    }

    private function blankRow(string $period): array
    {
        return [
            'period'                => $period,
            'invoice_count'         => 0,
            'accommodation_taxable' => 0.0,
            'accommodation_tax'     => 0.0,
            'accommodation_gross'   => 0.0,
            'fnb_taxable'           => 0.0,
            'fnb_tax'               => 0.0,
            'fnb_gross'             => 0.0,
        ];
    }

    private function postProcessRows(array $rows): array
    {
        ksort($rows);
        return array_map(function ($r) {
            $taxableTotal = $r['accommodation_taxable'] + $r['fnb_taxable'];
            $taxTotal     = $r['accommodation_tax'] + $r['fnb_tax'];
            $grossTotal   = $r['accommodation_gross'] + $r['fnb_gross'];
            $r['taxable_total'] = $taxableTotal;
            $r['tax_total']     = $taxTotal;
            $r['gross_total']   = $grossTotal;
            $r['cgst']          = round($taxTotal / 2, 2);
            $r['sgst']          = round($taxTotal / 2, 2);
            $r['igst']          = 0.0;
            return $r;
        }, array_values($rows));
    }

    private function totalsFromRows(array $rows): array
    {
        $totals = [
            'invoice_count'         => 0,
            'accommodation_taxable' => 0.0,
            'accommodation_tax'     => 0.0,
            'accommodation_gross'   => 0.0,
            'fnb_taxable'           => 0.0,
            'fnb_tax'               => 0.0,
            'fnb_gross'             => 0.0,
            'taxable_total'         => 0.0,
            'tax_total'             => 0.0,
            'gross_total'           => 0.0,
            'cgst'                  => 0.0,
            'sgst'                  => 0.0,
            'igst'                  => 0.0,
        ];
        foreach ($rows as $r) {
            foreach ($totals as $k => $_) {
                $totals[$k] += $r[$k] ?? 0;
            }
        }
        return $totals;
    }

    private function summary3b(array $totals): array
    {
        return [
            'outward_taxable_supplies' => $totals['taxable_total'],
            'outward_supplies_total'   => $totals['gross_total'],
            'integrated_tax'           => $totals['igst'],
            'central_tax'              => $totals['cgst'],
            'state_tax'                => $totals['sgst'],
            'cess'                     => 0.0,
            'itc_available'            => 0.0,
            'tax_payable'              => $totals['tax_total'],
        ];
    }

    private function handleExport(Request $request, string $report, array $rows, array $totals, array $period, array $summary = []): StreamedResponse
    {
        $format = strtolower($request->input('format', 'csv'));
        $filename = sprintf(
            '%s_%s_to_%s.csv',
            $report,
            $period['from']->format('Y-m-d'),
            $period['to']->format('Y-m-d')
        );

        return new StreamedResponse(function () use ($rows, $totals, $report, $summary) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Period', 'Invoices', 'HSN/SAC',
                'Accommodation Taxable', 'Accommodation Tax',
                'F&B Taxable', 'F&B Tax',
                'Taxable Total', 'CGST', 'SGST', 'IGST', 'Gross Total',
            ]);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r['period'], $r['invoice_count'],
                    self::HSN_ACCOMMODATION . '/' . self::HSN_RESTAURANT,
                    number_format($r['accommodation_taxable'], 2, '.', ''),
                    number_format($r['accommodation_tax'], 2, '.', ''),
                    number_format($r['fnb_taxable'], 2, '.', ''),
                    number_format($r['fnb_tax'], 2, '.', ''),
                    number_format($r['taxable_total'], 2, '.', ''),
                    number_format($r['cgst'], 2, '.', ''),
                    number_format($r['sgst'], 2, '.', ''),
                    number_format($r['igst'], 2, '.', ''),
                    number_format($r['gross_total'], 2, '.', ''),
                ]);
            }
            fputcsv($out, []);
            fputcsv($out, [
                'TOTAL', $totals['invoice_count'], '',
                number_format($totals['accommodation_taxable'], 2, '.', ''),
                number_format($totals['accommodation_tax'], 2, '.', ''),
                number_format($totals['fnb_taxable'], 2, '.', ''),
                number_format($totals['fnb_tax'], 2, '.', ''),
                number_format($totals['taxable_total'], 2, '.', ''),
                number_format($totals['cgst'], 2, '.', ''),
                number_format($totals['sgst'], 2, '.', ''),
                number_format($totals['igst'], 2, '.', ''),
                number_format($totals['gross_total'], 2, '.', ''),
            ]);
            if ($report === 'gstr3b' && !empty($summary)) {
                fputcsv($out, []);
                fputcsv($out, ['GSTR-3B Summary']);
                foreach ($summary as $k => $v) {
                    fputcsv($out, [str_replace('_', ' ', ucfirst($k)), is_numeric($v) ? number_format($v, 2, '.', '') : $v]);
                }
            }
            fclose($out);
        }, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
