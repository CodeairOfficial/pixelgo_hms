<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BarItem;
use App\Models\ExciseStockRegister;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

/**
 * Sprint 6.2 — excise stock register API.
 *
 * Endpoints:
 *   GET  /pricing/excise-register?from=YYYY-MM-DD&to=YYYY-MM-DD
 *        — read snapshots for the date range, grouped by date+brand
 *   POST /pricing/excise-register/generate {date}
 *        — compute today's snapshot from bar_order_items + bar_items
 *        — idempotent: re-running for the same date overwrites consumed_*
 *          based on the current order rows (handy when corrections happen)
 *   POST /pricing/excise-register/{id}/physical {physical_closing_qty,
 *        physical_closing_ml, wastage_ml, notes}
 *        — vendor enters physical count + wastage; variance is computed
 *   POST /pricing/excise-register/{id}/submit
 *        — marks the row ready for excise filing. Group 1 (BAR-EXC-04):
 *          there is NO state excise portal integration, so this does NOT
 *          file anything and must never be shown as a verified filing. The
 *          row is flagged ready-to-file and the vendor exports the register
 *          file (below) and files it with the excise department themselves.
 *   POST /pricing/excise-register/export-url {from, to}
 *        — mints a short-lived signed URL for the CSV export (the app opens
 *          it with launchUrl, same pattern as the KYC file download).
 *   GET  /excise-register-file/{owner}?from&to (web, signed middleware)
 *        — streams the statutory register CSV for the date range.
 *
 * Hard rule: only the vendor's own bar_items + rows are visible.
 */
class ExciseRegisterController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $from    = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : Carbon::now()->subDays(7)->startOfDay();
        $to      = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : Carbon::now()->endOfDay();

        $rows = ExciseStockRegister::where('owner_id', $ownerId)
            ->whereBetween('register_date', [$from->toDateString(), $to->toDateString()])
            ->with('barItem:id,name,category,volume_ml')
            ->orderByDesc('register_date')
            ->orderBy('bar_item_id')
            ->get();

        return responseSuccess('success', ['Excise register fetched'], [
            'rows'  => $rows,
            'from'  => $from->toDateString(),
            'to'    => $to->toDateString(),
            'total_volume_consumed_ml' => (int) $rows->sum('consumed_ml'),
            'total_qty_consumed'       => (int) $rows->sum('consumed_qty'),
        ]);
    }

    /**
     * Build (or rebuild) the register row for one date. Pulls consumption
     * from bar_order_items + items received from inventory movements (if
     * the project tracks them; we tolerate the column being absent).
     */
    public function generate(Request $request)
    {
        $request->validate(['date' => 'required|date']);
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $date    = Carbon::parse($request->date);

        $items = BarItem::where('owner_id', $ownerId)->where('status', 1)->get();

        $created = 0;
        foreach ($items as $item) {
            // Consumption rolled up from order lines that day.
            $consumption = DB::table('bar_order_items as oi')
                ->join('bar_orders as o', 'o.id', '=', 'oi.bar_order_id')
                ->where('o.owner_id', $ownerId)
                ->where('oi.bar_item_id', $item->id)
                ->whereDate('o.created_at', $date)
                ->whereIn('o.payment_status', ['paid', 'room_charge'])
                ->selectRaw('COALESCE(SUM(oi.qty),0) as qty, COALESCE(SUM(oi.pour_total_ml),0) as ml')
                ->first();

            $consumedQty = (int) ($consumption->qty ?? 0);
            $consumedMl  = (int) ($consumption->ml ?? 0);

            // Opening: take yesterday's physical_closing if present, else
            // closing, else fall back to today's current stock + consumption.
            $prev = ExciseStockRegister::where('owner_id', $ownerId)
                ->where('bar_item_id', $item->id)
                ->whereDate('register_date', $date->copy()->subDay())
                ->first();

            $openingQty = $prev?->physical_closing_qty ?? $prev?->closing_qty ?? ((int) $item->stock_qty + $consumedQty);
            $openingMl  = $prev?->physical_closing_ml  ?? $prev?->closing_ml  ?? ((int) ($item->stock_ml ?? 0) + $consumedMl);

            $closingQty = max(0, $openingQty - $consumedQty);
            $closingMl  = max(0, $openingMl - $consumedMl);

            $register = ExciseStockRegister::updateOrCreate(
                ['owner_id' => $ownerId, 'bar_item_id' => $item->id, 'register_date' => $date->toDateString()],
                [
                    'opening_qty'  => $openingQty,
                    'opening_ml'   => $openingMl,
                    'consumed_qty' => $consumedQty,
                    'consumed_ml'  => $consumedMl,
                    'closing_qty'  => $closingQty,
                    'closing_ml'   => $closingMl,
                ]
            );
            if ($register->wasRecentlyCreated) $created++;
        }

        return responseSuccess('success', ["Register generated for {$date->toDateString()}."], [
            'date'       => $date->toDateString(),
            'rows_total' => $items->count(),
            'rows_new'   => $created,
        ]);
    }

    public function physical(Request $request, $id)
    {
        $request->validate([
            'physical_closing_qty' => 'required|integer|min:0',
            'physical_closing_ml'  => 'nullable|integer|min:0',
            'wastage_ml'           => 'nullable|integer|min:0',
            'notes'                => 'nullable|string',
        ]);

        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $row = ExciseStockRegister::where('owner_id', $ownerId)->find($id);
        if (!$row) {
            return responseError('validation_error', ['Register row not found.']);
        }

        $row->physical_closing_qty = (int) $request->physical_closing_qty;
        $row->physical_closing_ml  = $request->physical_closing_ml !== null ? (int) $request->physical_closing_ml : null;
        $row->wastage_ml           = (int) ($request->wastage_ml ?? 0);
        if ($row->closing_ml !== null && $row->physical_closing_ml !== null) {
            $row->variance_ml = $row->closing_ml - $row->physical_closing_ml - (int) $row->wastage_ml;
        }
        $row->notes = $request->notes;
        $row->save();

        return responseSuccess('success', ['Physical count saved.'], ['row' => $row]);
    }

    /**
     * Mark a register row ready for excise filing.
     *
     * Group 1 (BAR-EXC-04): there is no state excise portal integration,
     * so this files nothing. The row is flagged ready-to-file; the vendor
     * exports the register CSV (exportUrl/exportFile) and files it with the
     * excise department themselves. The submitted_to_excise column name is
     * kept (no migration in Group 1) but it now means "ready for filing".
     */
    public function submit($id)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $row = ExciseStockRegister::where('owner_id', $ownerId)->find($id);
        if (!$row) {
            return responseError('validation_error', ['Register row not found.']);
        }
        $row->submitted_to_excise = true;
        $row->submitted_at        = now();
        $row->save();

        return responseSuccess('success', ['Marked ready for excise filing. Export the register file and file it with the state excise department.'], ['row' => $row]);
    }

    /**
     * Mint a short-lived signed URL for the register CSV export.
     * Same pattern as KycController::signedUrl: the app cannot pass its
     * Bearer token through launchUrl, so the signed URL (10 minutes)
     * is the download credential.
     */
    public function exportUrl(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date',
        ]);
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $from = $request->filled('from') ? Carbon::parse($request->from)->toDateString() : Carbon::now()->subDays(7)->toDateString();
        $to = $request->filled('to') ? Carbon::parse($request->to)->toDateString() : Carbon::now()->toDateString();

        $url = URL::temporarySignedRoute(
            'excise.register.file',
            now()->addMinutes(10),
            ['owner' => $ownerId, 'from' => $from, 'to' => $to]
        );

        return responseSuccess('signed_url', ['Export link issued'], ['url' => $url]);
    }

    /**
     * Stream the statutory excise register CSV for one owner + date range.
     * Reached only through the signed web route (middleware 'signed').
     */
    public function exportFile(Request $request, $ownerId)
    {
        $from = $request->filled('from') ? Carbon::parse($request->from)->startOfDay() : Carbon::now()->subDays(7)->startOfDay();
        $to = $request->filled('to') ? Carbon::parse($request->to)->endOfDay() : Carbon::now()->endOfDay();

        $rows = ExciseStockRegister::where('owner_id', (int) $ownerId)
            ->whereBetween('register_date', [$from->toDateString(), $to->toDateString()])
            ->with('barItem:id,name,category,volume_ml')
            ->orderBy('register_date')
            ->orderBy('bar_item_id')
            ->get();

        $filename = 'excise-register-' . $from->toDateString() . '_to_' . $to->toDateString() . '.csv';
        $headers = [
            'register_date', 'bar_item', 'category', 'volume_ml',
            'opening_qty', 'opening_ml', 'consumed_qty', 'consumed_ml',
            'closing_qty', 'closing_ml', 'physical_closing_qty',
            'physical_closing_ml', 'wastage_ml', 'variance_ml',
            'ready_for_filing', 'marked_ready_at', 'notes',
        ];

        return response()->streamDownload(function () use ($rows, $headers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->register_date,
                    $row->barItem?->name,
                    $row->barItem?->category,
                    $row->barItem?->volume_ml,
                    $row->opening_qty,
                    $row->opening_ml,
                    $row->consumed_qty,
                    $row->consumed_ml,
                    $row->closing_qty,
                    $row->closing_ml,
                    $row->physical_closing_qty,
                    $row->physical_closing_ml,
                    $row->wastage_ml,
                    $row->variance_ml,
                    $row->submitted_to_excise ? 'yes' : 'no',
                    $row->submitted_at,
                    $row->notes,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
