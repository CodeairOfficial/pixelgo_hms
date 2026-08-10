<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BarItem;
use App\Models\ExciseStockRegister;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
 *        — marks submitted_to_excise=true (export-side integration is a
 *          state-specific follow-up)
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

        return responseSuccess('success', ['Marked submitted to excise.'], ['row' => $row]);
    }
}
