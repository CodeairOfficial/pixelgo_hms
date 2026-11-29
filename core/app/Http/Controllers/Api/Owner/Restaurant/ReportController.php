<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderItem;
use App\Models\Restaurant\RestaurantOrderPayment;
use App\Models\Restaurant\RestaurantInventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{
    public function dailySales(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $allHotels = (bool) $request->get('all_hotels');
        $query = RestaurantOrder::forCurrentVendor($allHotels);
        if (!$allHotels && function_exists('getCurrentHotelId') && getCurrentHotelId() && Schema::hasColumn('restaurant_orders', 'hotel_id')) {
            $query->where('hotel_id', getCurrentHotelId());
        }
        if ($from) { $query->whereDate('created_at', '>=', $from); }
        if ($to) { $query->whereDate('created_at', '<=', $to); }
        $orders = $query->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(grand_total) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc')
            ->paginate(getPaginate());
        if ($request->get('export') === 'csv') {
            $lines = ["date,orders,total"];
            foreach ($orders as $row) {
                $lines[] = sprintf('%s,%d,%.2f', date('Y-m-d', strtotime($row->date)), $row->count, (float)$row->total);
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="daily_sales.csv"'
            ]);
        }
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['orders' => $orders, 'general' => $general, 'from' => $from, 'to' => $to]);
    }

    public function orderTypeSummary(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $allHotels = (bool) $request->get('all_hotels');
        $query = RestaurantOrder::forCurrentVendor($allHotels);
        if (!$allHotels && function_exists('getCurrentHotelId') && getCurrentHotelId() && Schema::hasColumn('restaurant_orders', 'hotel_id')) {
            $query->where('hotel_id', getCurrentHotelId());
        }
        if ($from) { $query->whereDate('created_at', '>=', $from); }
        if ($to) { $query->whereDate('created_at', '<=', $to); }
        $summary = $query->select('mode', DB::raw('COUNT(*) as count'), DB::raw('SUM(grand_total) as total'))
            ->groupBy('mode')
            ->orderBy('mode')
            ->get();
        if ($request->get('export') === 'csv') {
            $lines = ["mode,orders,total"];
            foreach ($summary as $row) {
                $lines[] = sprintf('%s,%d,%.2f', $row->mode, $row->count, (float)$row->total);
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="order_type_summary.csv"'
            ]);
        }
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['summary' => $summary, 'general' => $general, 'from' => $from, 'to' => $to]);
    }

    public function topItems(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $allHotels = (bool) $request->get('all_hotels');
        $items = RestaurantOrderItem::select('item_id', DB::raw('SUM(qty) as qty_sum'), DB::raw('SUM(total) as total_sum'))
            ->whereHas('order', function($q) use ($allHotels){
                $q->forCurrentVendor($allHotels);
                if (!$allHotels && function_exists('getCurrentHotelId') && getCurrentHotelId() && Schema::hasColumn('restaurant_orders', 'hotel_id')) {
                    $q->where('hotel_id', getCurrentHotelId());
                }
            })
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->groupBy('item_id')
            ->orderByDesc('qty_sum')
            ->paginate(getPaginate());
        if ($request->get('export') === 'csv') {
            $names = \App\Models\Restaurant\RestaurantItem::currentOwner()->pluck('name', 'id');
            $lines = ["item,quantity,revenue"];
            foreach ($items as $row) {
                $lines[] = sprintf('"%s",%d,%.2f', str_replace('"','""', $names[$row->item_id] ?? ''), $row->qty_sum, (float)$row->total_sum);
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="top_items.csv"'
            ]);
        }
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['items' => $items, 'general' => $general, 'from' => $from, 'to' => $to]);
    }

    public function inventoryConsumption(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $allHotels = (bool) $request->get('all_hotels');
        $movements = RestaurantInventoryMovement::when($allHotels, fn($q) => $q->ownerOnly(), fn($q) => $q->currentOwner())
            ->where('type', 'sale')
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->select('inventory_item_id', DB::raw('SUM(qty) as qty_sum'))
            ->groupBy('inventory_item_id')
            ->orderByDesc('qty_sum')
            ->paginate(getPaginate());
        if ($request->get('export') === 'csv') {
            $names = \App\Models\Restaurant\RestaurantInventoryItem::currentOwner()->pluck('name', 'id');
            $lines = ["inventory_item,consumed_qty"];
            foreach ($movements as $row) {
                $lines[] = sprintf('"%s",%.4f', str_replace('"','""', $names[$row->inventory_item_id] ?? ''), (float)$row->qty_sum);
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="inventory_consumption.csv"'
            ]);
        }
        
        // Group 9 (FA-305): the app reads item_name / qty_used /
        // unit per row. The paginator rows carried only
        // inventory_item_id + qty_sum.
        $itemMeta = \App\Models\Restaurant\RestaurantInventoryItem::currentOwner()->get(['id', 'name', 'unit'])->keyBy('id');
        $movements->getCollection()->transform(function ($row) use ($itemMeta) {
            $row->item_name = $itemMeta[$row->inventory_item_id]->name ?? ('Item #' . $row->inventory_item_id);
            $row->qty_used = (float) $row->qty_sum;
            $row->unit = $itemMeta[$row->inventory_item_id]->unit ?? null;
            return $row;
        });

        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['movements' => $movements, 'general' => $general, 'from' => $from, 'to' => $to]);
    }

    public function stockOnHand(Request $request)
    {
        $allHotels = (bool) $request->get('all_hotels');
        $items = \App\Models\Restaurant\RestaurantInventoryItem::when($allHotels, fn($q) => $q->ownerOnly(), fn($q) => $q->currentOwner())
            ->orderBy('name')
            ->paginate(getPaginate());
        if ($request->get('export') === 'csv') {
            $lines = ["item,unit,current_qty,min_alert"];
            foreach ($items as $it) {
                $lines[] = sprintf('"%s","%s",%.4f,%s', str_replace('"','""', $it->name), $it->unit, (float)$it->current_qty, $it->min_stock_alert !== null ? (float)$it->min_stock_alert : '');
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="stock_on_hand.csv"'
            ]);
        }
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['items' => $items, 'general' => $general]);
    }

    public function movementSummary(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $allHotels = (bool) $request->get('all_hotels');
        $summary = \App\Models\Restaurant\RestaurantInventoryMovement::when($allHotels, fn($q) => $q->ownerOnly(), fn($q) => $q->currentOwner())
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->select('inventory_item_id', DB::raw("SUM(CASE WHEN type IN ('purchase', 'return_in') THEN qty ELSE 0 END) as in_qty"), DB::raw("SUM(CASE WHEN type IN ('sale', 'damage', 'waste', 'return_out') THEN qty ELSE 0 END) as out_qty"), DB::raw('COUNT(*) as entries'))
            ->groupBy('inventory_item_id')
            ->orderBy('inventory_item_id')
            ->get();
        $itemMeta = \App\Models\Restaurant\RestaurantInventoryItem::currentOwner()->get(['id', 'name', 'unit'])->keyBy('id');
        // Group 9 (FA-306): the app reads one row per item (item_name,
        // in_qty, out_qty, balance). The old rows were grouped by TYPE,
        // so no item ever appeared.
        $summary->transform(function ($row) use ($itemMeta) {
            $row->item_name = $itemMeta[$row->inventory_item_id]->name ?? ('Item #' . $row->inventory_item_id);
            $row->unit = $itemMeta[$row->inventory_item_id]->unit ?? null;
            $row->in_qty = (float) $row->in_qty;
            $row->out_qty = (float) $row->out_qty;
            $row->balance = (float) $row->in_qty - (float) $row->out_qty;
            return $row;
        });
        if ($request->get('export') === 'csv') {
            $lines = ["item_name,in_qty,out_qty,balance,entries"];
            foreach ($summary as $row) {
                $lines[] = sprintf('"%s",%.4f,%.4f,%.4f,%d', str_replace('"','""', $row->item_name), $row->in_qty, $row->out_qty, $row->balance, $row->entries);
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="movement_summary.csv"'
            ]);
        }
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['summary' => $summary, 'general' => $general, 'from' => $from, 'to' => $to]);
    }

    public function cogsSummary(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $allHotels = (bool) $request->get('all_hotels');
        $consumption = \App\Models\Restaurant\RestaurantInventoryMovement::when($allHotels, fn($q) => $q->ownerOnly(), fn($q) => $q->currentOwner())
            ->where('type', 'sale')
            ->when($from, fn($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('created_at', '<=', $to))
            ->select('inventory_item_id', DB::raw('SUM(qty) as qty_sum'))
            ->groupBy('inventory_item_id')
            ->get();
        $avgCosts = \DB::table('restaurant_purchase_items')
            ->join('restaurant_purchases', 'restaurant_purchases.id', '=', 'restaurant_purchase_items.purchase_id')
            ->where('restaurant_purchases.vendor_id', getOwnerParentId())
            ->when(!$allHotels && function_exists('getCurrentOutletId') && getCurrentOutletId() && Schema::hasColumn('restaurant_purchases', 'outlet_id'), function($q){
                $q->where('restaurant_purchases.outlet_id', getCurrentOutletId());
            })
            ->when(!$allHotels && function_exists('getCurrentHotelId') && getCurrentHotelId() && Schema::hasColumn('restaurant_purchases', 'hotel_id'), function($q){
                $q->where('restaurant_purchases.hotel_id', getCurrentHotelId());
            })
            ->select('restaurant_purchase_items.inventory_item_id', DB::raw('SUM(restaurant_purchase_items.total_cost)/NULLIF(SUM(restaurant_purchase_items.qty),0) as avg_cost'))
            ->groupBy('restaurant_purchase_items.inventory_item_id')
            ->get()->keyBy('inventory_item_id');
        $names = \App\Models\Restaurant\RestaurantInventoryItem::when($allHotels, fn($q) => $q->ownerOnly(), fn($q) => $q->currentOwner())->pluck('name', 'id');
        $rows = [];
        $grand = 0;
        foreach ($consumption as $row) {
            $avg = (float)($avgCosts[$row->inventory_item_id]->avg_cost ?? 0);
            $cogs = (float)$row->qty_sum * $avg;
            $grand += $cogs;
            $rows[] = [
                'inventory_item_id' => $row->inventory_item_id,
                'name' => $names[$row->inventory_item_id] ?? '',
                'qty_sum' => (float)$row->qty_sum,
                'avg_cost' => $avg,
                'cogs' => $cogs,
            ];
        }
        if ($request->get('export') === 'csv') {
            $lines = ["inventory_item,qty,avg_cost,cogs"];
            foreach ($rows as $r) {
                $lines[] = sprintf('"%s",%.4f,%.6f,%.2f', str_replace('"','""', $r['name']), $r['qty_sum'], $r['avg_cost'], $r['cogs']);
            }
            $lines[] = sprintf('"%s",,,%.2f', 'TOTAL', $grand);
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="cogs_summary.csv"'
            ]);
        }
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['rows' => $rows, 'grand' => $grand, 'general' => $general, 'from' => $from, 'to' => $to]);
    }

    public function purchasesSummary(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $supplierId = $request->get('supplier_id');
        $allHotels = (bool) $request->get('all_hotels');
        $query = \DB::table('restaurant_purchases')->where('vendor_id', getOwnerParentId());
        if (!$allHotels && function_exists('getCurrentOutletId') && getCurrentOutletId() && Schema::hasColumn('restaurant_purchases', 'outlet_id')) {
            $query->where('outlet_id', getCurrentOutletId());
        }
        if (!$allHotels && function_exists('getCurrentHotelId') && getCurrentHotelId() && Schema::hasColumn('restaurant_purchases', 'hotel_id')) {
            $query->where('hotel_id', getCurrentHotelId());
        }
        if ($from) { $query->whereDate('created_at', '>=', $from); }
        if ($to) { $query->whereDate('created_at', '<=', $to); }
        if ($supplierId) { $query->where('supplier_id', $supplierId); }
        $rows = $query->select('supplier_name', 'supplier_id', \DB::raw('COUNT(*) as receipts'), \DB::raw('SUM(total_cost) as total_cost'))
            ->groupBy('supplier_name', 'supplier_id')
            ->orderBy('supplier_name')
            ->get();
        $suppliers = \DB::table('restaurant_suppliers')->where('vendor_id', getOwnerParentId())
            ->when(!$allHotels && function_exists('getCurrentOutletId') && getCurrentOutletId() && Schema::hasColumn('restaurant_suppliers', 'outlet_id'), function($q){ $q->where('outlet_id', getCurrentOutletId()); })
            ->when(!$allHotels && function_exists('getCurrentHotelId') && getCurrentHotelId() && Schema::hasColumn('restaurant_suppliers', 'hotel_id'), function($q){ $q->where('hotel_id', getCurrentHotelId()); })
            ->orderBy('name')->get(['id','name']);
        if ($request->get('export') === 'csv') {
            $lines = ["supplier,receipts,total_cost"];
            foreach ($rows as $r) {
                $lines[] = sprintf('"%s",%d,%.2f', str_replace('"','""', $r->supplier_name), $r->receipts, (float)$r->total_cost);
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="purchases_summary.csv"'
            ]);
        }
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['rows' => $rows, 'suppliers' => $suppliers, 'general' => $general, 'from' => $from, 'to' => $to, 'supplierId' => $supplierId]);
    }

    public function guestRoomPayments(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $allHotels = (bool) $request->get('all_hotels');
        $query = RestaurantOrderPayment::when($allHotels, fn($q) => $q->ownerOnly(), fn($q) => $q->currentOwner())
            ->where('method', 'room')
            ->whereHas('order', function($q) use ($allHotels){
                $q->forCurrentVendor($allHotels)->where('charge_to_room', true);
            });
        if ($from) { $query->whereDate('created_at', '>=', $from); }
        if ($to) { $query->whereDate('created_at', '<=', $to); }
        $payments = $query->with('order')->orderByDesc('created_at')->paginate(getPaginate());
        
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['payments' => $payments, 'general' => $general, 'from' => $from, 'to' => $to]);
    }
}
