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

        if ($request->has('format') && strtolower($request->input('format')) === 'json') {
            return $this->handleGstr1JsonExport($period['from'], $period['to']);
        }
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
        // Web requests authenticate via the session 'owner' guard;
        // API requests authenticate via a Sanctum token whose
        // tokenable is the Owner model (guard('owner') is null there).
        // authOwner() covers both, in that order.
        return (int) (authOwner()?->id ?? 0);
    }

    private function getPeriodInvoices(Carbon $from, Carbon $to): array
    {
        $invoices = [];
        $ownerId = $this->ownerId();

        // 1. Hotel Bookings
        // NOTE (GST position, decided): credit notes (gst_credit_notes)
        // are intentionally NOT netted off here. The Section 34(2)
        // proviso bars any output-tax reduction where the tax incidence
        // was passed on to the guest — on a cancelled B2C booking the GST
        // is retained, so the original invoice stands as filed. Never
        // declare a credit note in this report (see CN-2627-000001).
        $bookings = Booking::where('owner_id', $ownerId)
            ->whereBetween('created_at', [$from, $to])
            ->where('status', '!=', 0)
            ->get();
        foreach ($bookings as $b) {
            $tax = (float) $b->tax_charge;
            $taxable = (float) $b->booking_daily_price;
            $gross = $b->total_amount;
            $invoices[] = [
                'type' => 'accommodation',
                'invoice_number' => $b->gst_invoice_number ?: $b->booking_number,
                'date' => $b->created_at,
                'taxable_value' => $taxable,
                'tax_amount' => $tax,
                'cgst' => (float) ($b->cgst_amount ?? 0),
                'sgst' => (float) ($b->sgst_amount ?? 0),
                'igst' => (float) ($b->igst_amount ?? 0),
                'vat' => 0.0,
                'customer_gstin' => $b->customer_gstin,
                'place_of_supply' => $b->place_of_supply ?: optional(optional($b->owner)->hotelSetting)->state_code ?: '22',
                'tax_rate' => $taxable > 0 ? round(($tax / $taxable) * 100, 2) : 12.0,
                'gross_value' => $gross
            ];
        }

        // 2. Restaurant Orders
        if (Schema::hasTable('restaurant_orders')) {
            $rOrders = DB::table('restaurant_orders')
                ->whereBetween('created_at', [$from, $to])
                ->where('status', '!=', 'cancelled');
            if (Schema::hasColumn('restaurant_orders', 'owner_id')) {
                $rOrders->where('owner_id', $ownerId);
            }
            foreach ($rOrders->get() as $ro) {
                $tax = (float) $ro->tax_total;
                $taxable = (float) $ro->subtotal;
                $gross = (float) $ro->grand_total;
                $invoices[] = [
                    'type' => 'restaurant',
                    'invoice_number' => 'REST-' . $ro->id,
                    'date' => Carbon::parse($ro->created_at),
                    'taxable_value' => $taxable,
                    'tax_amount' => $tax,
                    'cgst' => (float) ($ro->cgst_amount ?? 0),
                    'sgst' => (float) ($ro->sgst_amount ?? 0),
                    'igst' => (float) ($ro->igst_amount ?? 0),
                    'vat' => 0.0,
                    'customer_gstin' => $ro->customer_gstin ?? null,
                    'place_of_supply' => $ro->place_of_supply ?? '22',
                    'tax_rate' => $ro->tax_percent ?? 5.0,
                    'gross_value' => $gross
                ];
            }
        }

        // 3. Bar Orders
        if (Schema::hasTable('bar_orders')) {
            $bOrders = DB::table('bar_orders')
                ->whereBetween('created_at', [$from, $to])
                ->where('status', '!=', 'cancelled');
            if (Schema::hasColumn('bar_orders', 'owner_id')) {
                $bOrders->where('owner_id', $ownerId);
            }
            foreach ($bOrders->get() as $bo) {
                // bar_orders has no tax_total column; the tax column
                // is `tax` (cgst/sgst/igst are split out separately).
                $tax = (float) $bo->tax;
                $taxable = (float) $bo->subtotal;
                $gross = (float) $bo->total_amount;
                $invoices[] = [
                    'type' => 'bar',
                    'invoice_number' => 'BAR-' . $bo->id,
                    'date' => Carbon::parse($bo->created_at),
                    'taxable_value' => $taxable,
                    'tax_amount' => $tax,
                    'cgst' => (float) ($bo->cgst_amount ?? 0),
                    'sgst' => (float) ($bo->sgst_amount ?? 0),
                    'igst' => (float) ($bo->igst_amount ?? 0),
                    'vat' => (float) ($bo->vat_amount ?? 0),
                    'customer_gstin' => $bo->customer_gstin ?? null,
                    'place_of_supply' => $bo->place_of_supply ?? '22',
                    'tax_rate' => $bo->tax_percent ?? 18.0,
                    'gross_value' => $gross
                ];
            }
        }

        // 4. Resort Bookings
        if (Schema::hasTable('resort_bookings')) {
            $resBookings = DB::table('resort_bookings')
                ->whereBetween('created_at', [$from, $to])
                ->where('status', '!=', 'cancelled');
            if (Schema::hasColumn('resort_bookings', 'owner_id')) {
                $resBookings->where('owner_id', $ownerId);
            }
            foreach ($resBookings->get() as $rb) {
                $tax = (float) $rb->tax_amount;
                $taxable = (float) ($rb->total_amount - $tax);
                $gross = (float) $rb->total_amount;
                $invoices[] = [
                    'type' => 'resort',
                    'invoice_number' => ($rb->gst_invoice_number ?? null) ?: ($rb->booking_number ?? ('RESORT-' . $rb->id)),
                    'date' => Carbon::parse($rb->created_at),
                    'taxable_value' => $taxable,
                    'tax_amount' => $tax,
                    'cgst' => (float) ($rb->cgst_amount ?? 0),
                    'sgst' => (float) ($rb->sgst_amount ?? 0),
                    'igst' => (float) ($rb->igst_amount ?? 0),
                    'vat' => 0.0,
                    'customer_gstin' => $rb->customer_gstin ?? null,
                    'place_of_supply' => $rb->place_of_supply ?? '22',
                    'tax_rate' => $rb->tax_percent ?? 18.0,
                    'gross_value' => $gross
                ];
            }
        }

        // 5. Event Bookings
        if (Schema::hasTable('event_bookings')) {
            $evtBookings = DB::table('event_bookings')
                ->whereBetween('created_at', [$from, $to])
                ->where('status', '!=', 'cancelled');
            if (Schema::hasColumn('event_bookings', 'owner_id')) {
                $evtBookings->where('owner_id', $ownerId);
            }
            foreach ($evtBookings->get() as $eb) {
                $tax = (float) $eb->tax;
                $taxable = (float) $eb->subtotal - (float) $eb->discount;
                $gross = (float) $eb->total_amount;
                $invoices[] = [
                    'type' => 'event',
                    'invoice_number' => ($eb->gst_invoice_number ?? null) ?: ($eb->booking_number ?? ('EVENT-' . $eb->id)),
                    'date' => Carbon::parse($eb->created_at),
                    'taxable_value' => $taxable,
                    'tax_amount' => $tax,
                    'cgst' => (float) ($eb->cgst_amount ?? 0),
                    'sgst' => (float) ($eb->sgst_amount ?? 0),
                    'igst' => (float) ($eb->igst_amount ?? 0),
                    'vat' => 0.0,
                    'customer_gstin' => $eb->customer_gstin ?? null,
                    'place_of_supply' => $eb->place_of_supply ?? '22',
                    'tax_rate' => $eb->tax_percent ?? 18.0,
                    'gross_value' => $gross
                ];
            }
        }

        return $invoices;
    }

    private function handleGstr1JsonExport(Carbon $from, Carbon $to)
    {
        $invoices = $this->getPeriodInvoices($from, $to);
        $owner = \App\Models\Owner::where('id', $this->ownerId())->with('hotelSetting')->first();
        $ownerGstin = $owner->hotelSetting->gstin ?? '';
        
        $b2b = [];
        $b2cs = [];

        foreach ($invoices as $inv) {
            $stateCode = $inv['place_of_supply'] ?: '22';
            if (!empty($inv['customer_gstin'])) {
                // B2B
                $custGstin = $inv['customer_gstin'];
                if (!isset($b2b[$custGstin])) {
                    $b2b[$custGstin] = [
                        'ctin' => $custGstin,
                        'inv' => []
                    ];
                }
                $b2b[$custGstin]['inv'][] = [
                    'inum' => $inv['invoice_number'],
                    'idt' => $inv['date']->format('d-m-Y'),
                    'val' => round($inv['gross_value'], 2),
                    'pos' => $stateCode,
                    'rchrg' => 'N',
                    'inv_ty' => 'R',
                    'itms' => [
                        [
                            'num' => 1,
                            'itm_det' => [
                                'rt' => (float)$inv['tax_rate'],
                                'txval' => round($inv['taxable_value'], 2),
                                'iamt' => round($inv['igst'], 2),
                                'camt' => round($inv['cgst'], 2),
                                'samt' => round($inv['sgst'], 2)
                            ]
                        ]
                    ]
                ];
            } else {
                // B2CS
                $key = $stateCode . '_' . $inv['tax_rate'];
                if (!isset($b2cs[$key])) {
                    $b2cs[$key] = [
                        'sply_ty' => 'INTRA',
                        'pos' => $stateCode,
                        'rt' => (float)$inv['tax_rate'],
                        'txval' => 0.0,
                        'camt' => 0.0,
                        'samt' => 0.0,
                        'iamt' => 0.0
                    ];
                }
                $b2cs[$key]['txval'] += $inv['taxable_value'];
                $b2cs[$key]['camt'] += $inv['cgst'];
                $b2cs[$key]['samt'] += $inv['sgst'];
                $b2cs[$key]['iamt'] += $inv['igst'];
            }
        }

        // Format B2CS values
        $b2csFormatted = [];
        foreach ($b2cs as $b) {
            $b['txval'] = round($b['txval'], 2);
            $b['camt'] = round($b['camt'], 2);
            $b['samt'] = round($b['samt'], 2);
            $b['iamt'] = round($b['iamt'], 2);
            $b2csFormatted[] = $b;
        }

        // Gross turnover: cur_gt is the taxable value of this
        // period's invoices (the same txval summed into b2b/b2cs
        // above); gt is the taxable value of the previous financial
        // year (Apr-Mar), from the same invoice sources.
        $curGt = round(array_sum(array_column($invoices, 'taxable_value')), 2);
        $fyStartYear = $from->month >= 4 ? $from->year : $from->year - 1;
        $prevFyInvoices = $this->getPeriodInvoices(
            Carbon::create($fyStartYear - 1, 4, 1)->startOfDay(),
            Carbon::create($fyStartYear, 3, 31)->endOfDay()
        );
        $gt = round(array_sum(array_column($prevFyInvoices, 'taxable_value')), 2);

        $payload = [
            'gstin' => $ownerGstin,
            'fp' => $from->format('mY'),
            'gt' => $gt,
            'cur_gt' => $curGt,
            'b2b' => array_values($b2b),
            'b2cs' => $b2csFormatted
        ];

        $filename = sprintf('gstr1_offline_%s_%s.json', $from->format('Ymd'), $to->format('Ymd'));
        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Type' => 'application/json'
        ]);
    }

    private function aggregateDaily(Carbon $from, Carbon $to): array
    {
        $invoices = $this->getPeriodInvoices($from, $to);
        $grouped = [];
        foreach ($invoices as $inv) {
            $dateKey = $inv['date']->format('Y-m-d');
            if (!isset($grouped[$dateKey])) {
                $grouped[$dateKey] = [
                    'period' => $dateKey,
                    'invoice_count' => 0,
                    'accommodation_taxable' => 0.0,
                    'accommodation_tax' => 0.0,
                    'accommodation_gross' => 0.0,
                    'fnb_taxable' => 0.0,
                    'fnb_tax' => 0.0,
                    'fnb_gross' => 0.0,
                    'taxable_total' => 0.0,
                    'tax_total' => 0.0,
                    'gross_total' => 0.0,
                    'cgst' => 0.0,
                    'sgst' => 0.0,
                    'igst' => 0.0,
                    'vat' => 0.0,
                ];
            }

            $grouped[$dateKey]['invoice_count']++;
            if ($inv['type'] === 'accommodation' || $inv['type'] === 'resort' || $inv['type'] === 'event') {
                $grouped[$dateKey]['accommodation_taxable'] += $inv['taxable_value'];
                $grouped[$dateKey]['accommodation_tax'] += $inv['tax_amount'];
                $grouped[$dateKey]['accommodation_gross'] += $inv['gross_value'];
            } else {
                // restaurant / bar F&B
                $grouped[$dateKey]['fnb_taxable'] += $inv['taxable_value'];
                $grouped[$dateKey]['fnb_tax'] += $inv['tax_amount'] + $inv['vat'];
                $grouped[$dateKey]['fnb_gross'] += $inv['gross_value'];
            }

            $grouped[$dateKey]['taxable_total'] += $inv['taxable_value'];
            $grouped[$dateKey]['tax_total'] += $inv['tax_amount'] + $inv['vat'];
            $grouped[$dateKey]['gross_total'] += $inv['gross_value'];
            $grouped[$dateKey]['cgst'] += $inv['cgst'];
            $grouped[$dateKey]['sgst'] += $inv['sgst'];
            $grouped[$dateKey]['igst'] += $inv['igst'];
            $grouped[$dateKey]['vat'] += $inv['vat'];
        }

        ksort($grouped);
        return array_values($grouped);
    }

    private function aggregateMonthly(Carbon $from, Carbon $to): array
    {
        $invoices = $this->getPeriodInvoices($from, $to);
        $grouped = [];
        foreach ($invoices as $inv) {
            $monthKey = $inv['date']->format('Y-m');
            if (!isset($grouped[$monthKey])) {
                $grouped[$monthKey] = [
                    'period' => $monthKey,
                    'invoice_count' => 0,
                    'accommodation_taxable' => 0.0,
                    'accommodation_tax' => 0.0,
                    'accommodation_gross' => 0.0,
                    'fnb_taxable' => 0.0,
                    'fnb_tax' => 0.0,
                    'fnb_gross' => 0.0,
                    'taxable_total' => 0.0,
                    'tax_total' => 0.0,
                    'gross_total' => 0.0,
                    'cgst' => 0.0,
                    'sgst' => 0.0,
                    'igst' => 0.0,
                    'vat' => 0.0,
                ];
            }

            $grouped[$monthKey]['invoice_count']++;
            if ($inv['type'] === 'accommodation' || $inv['type'] === 'resort' || $inv['type'] === 'event') {
                $grouped[$monthKey]['accommodation_taxable'] += $inv['taxable_value'];
                $grouped[$monthKey]['accommodation_tax'] += $inv['tax_amount'];
                $grouped[$monthKey]['accommodation_gross'] += $inv['gross_value'];
            } else {
                // restaurant / bar F&B
                $grouped[$monthKey]['fnb_taxable'] += $inv['taxable_value'];
                $grouped[$monthKey]['fnb_tax'] += $inv['tax_amount'] + $inv['vat'];
                $grouped[$monthKey]['fnb_gross'] += $inv['gross_value'];
            }

            $grouped[$monthKey]['taxable_total'] += $inv['taxable_value'];
            $grouped[$monthKey]['tax_total'] += $inv['tax_amount'] + $inv['vat'];
            $grouped[$monthKey]['gross_total'] += $inv['gross_value'];
            $grouped[$monthKey]['cgst'] += $inv['cgst'];
            $grouped[$monthKey]['sgst'] += $inv['sgst'];
            $grouped[$monthKey]['igst'] += $inv['igst'];
            $grouped[$monthKey]['vat'] += $inv['vat'];
        }

        ksort($grouped);
        return array_values($grouped);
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
        // No-op since aggregateDaily/Monthly already set CGST, SGST, IGST and total values.
        return $rows;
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
            'vat'                   => 0.0,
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
