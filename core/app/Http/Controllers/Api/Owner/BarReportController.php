<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\BarItem;
use App\Models\BarOrder;
use App\Models\BarOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarReportController extends Controller
{
    /**
     * Daily sales grouped by date, with order count, gross / tax / net totals.
     * Accepts ?start_date= & ?end_date= (Y-m-d). Defaults to last 30 days.
     */
    public function dailySales(Request $request)
    {
        $ownerId = getOwnerParentId() ?? auth()->user()->id;
        [$start, $end] = $this->dateRange($request);

        $rows = BarOrder::where('owner_id', $ownerId)
            ->whereBetween('created_at', [$start, $end])
            ->where('payment_status', 'paid')
            ->selectRaw('DATE(created_at) as date,
                COUNT(*) as orders,
                COALESCE(SUM(subtotal),0)     as gross_total,
                COALESCE(SUM(tax_amount),0)   as tax_total,
                COALESCE(SUM(total_amount),0) as net_total')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->get();

        $totals = [
            'orders'      => (int) $rows->sum('orders'),
            'gross_total' => round((float) $rows->sum('gross_total'), 2),
            'tax_total'   => round((float) $rows->sum('tax_total'), 2),
            'net_total'   => round((float) $rows->sum('net_total'), 2),
        ];

        return responseSuccess('success', ['Bar daily sales report retrieved'], [
            'totals' => $totals,
            'sales'  => $rows,
            'range'  => ['start' => $start->toDateString(), 'end' => $end->toDateString()],
        ]);
    }

    /**
     * Top-selling bar items by qty + revenue over the date range.
     * Optional ?limit= (default 20).
     */
    public function topItems(Request $request)
    {
        $ownerId = getOwnerParentId() ?? auth()->user()->id;
        [$start, $end] = $this->dateRange($request);
        $limit = max(1, min(200, (int) $request->get('limit', 20)));

        $items = BarOrderItem::query()
            ->join('bar_orders', 'bar_orders.id', '=', 'bar_order_items.bar_order_id')
            ->where('bar_orders.owner_id', $ownerId)
            ->where('bar_orders.payment_status', 'paid')
            ->whereBetween('bar_orders.created_at', [$start, $end])
            ->selectRaw('
                bar_order_items.bar_item_id as item_id,
                MAX(bar_order_items.name)   as name,
                SUM(bar_order_items.qty)    as qty_sold,
                SUM(bar_order_items.total_price) as revenue')
            ->groupBy('bar_order_items.bar_item_id')
            ->orderByDesc('qty_sold')
            ->limit($limit)
            ->get();

        return responseSuccess('success', ['Bar top items report retrieved'], [
            'items' => $items,
            'range' => ['start' => $start->toDateString(), 'end' => $end->toDateString()],
        ]);
    }

    /**
     * Stock movement summary — current stock, qty sold in range, replenish flag.
     * Bar inventory variance (ideal vs physical pour) is a future addition;
     * for now this exposes the inventory_movements + current snapshot.
     */
    public function inventoryConsumption(Request $request)
    {
        $ownerId = getOwnerParentId() ?? auth()->user()->id;
        [$start, $end] = $this->dateRange($request);

        $sold = BarOrderItem::query()
            ->join('bar_orders', 'bar_orders.id', '=', 'bar_order_items.bar_order_id')
            ->where('bar_orders.owner_id', $ownerId)
            ->where('bar_orders.payment_status', 'paid')
            ->whereBetween('bar_orders.created_at', [$start, $end])
            ->selectRaw('bar_order_items.bar_item_id as item_id, SUM(bar_order_items.qty) as qty_sold')
            ->groupBy('bar_order_items.bar_item_id')
            ->pluck('qty_sold', 'item_id');

        $items = BarItem::where('owner_id', $ownerId)
            ->orderBy('name')
            ->get(['id', 'name', 'category', 'stock_quantity', 'price', 'volume_ml', 'abv_percent']);

        $consumption = $items->map(function ($it) use ($sold) {
            $qtySold = (int) ($sold[$it->id] ?? 0);
            return [
                'item_id'        => $it->id,
                'name'           => $it->name,
                'category'       => $it->category,
                'stock_quantity' => $it->stock_quantity,
                'qty_sold'       => $qtySold,
                'low_stock'      => $it->stock_quantity < ($qtySold > 0 ? $qtySold : 5),
                'volume_ml'      => $it->volume_ml,
                'abv_percent'    => $it->abv_percent,
            ];
        });

        return responseSuccess('success', ['Bar inventory consumption report retrieved'], [
            'consumption' => $consumption,
            'range'       => ['start' => $start->toDateString(), 'end' => $end->toDateString()],
        ]);
    }

    /**
     * Resolve ?start_date / ?end_date — fall back to last 30 days.
     */
    protected function dateRange(Request $request): array
    {
        $end = $request->filled('end_date')
            ? \Carbon\Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfDay();
        $start = $request->filled('start_date')
            ? \Carbon\Carbon::parse($request->start_date)->startOfDay()
            : (clone $end)->subDays(30)->startOfDay();

        if ($start->gt($end)) {
            $start = (clone $end)->subDays(30)->startOfDay();
        }
        return [$start, $end];
    }
}
