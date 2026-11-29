<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use Illuminate\Support\Facades\Schema;

class RestaurantPurchaseController extends Controller
{
    public function index(Request $request)
    {
        
        
        $supplierId = $request->get('supplier_id');
        $from = $request->get('from');
        $to = $request->get('to');
        $query = DB::table('restaurant_purchases')->where('vendor_id', getOwnerParentId());
        if (function_exists('getCurrentOutletId') && getCurrentOutletId() && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'outlet_id')) {
            $query->where('outlet_id', getCurrentOutletId());
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'hotel_id')) { $query->where('hotel_id', getCurrentHotelId()); }
        if ($supplierId) { $query->where('supplier_id', $supplierId); }
        if ($from) { $query->whereDate('created_at', '>=', $from); }
        if ($to) { $query->whereDate('created_at', '<=', $to); }
        $receipts = $query->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->orderBy('name')->get(['id','name','unit']);
        $suppliers = DB::table('restaurant_suppliers')->where('vendor_id', getOwnerParentId())
            ->when(function_exists('getCurrentOutletId') && getCurrentOutletId() && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'outlet_id'), function($q){ $q->where('outlet_id', getCurrentOutletId()); })
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'hotel_id'), function($q){ $q->where('hotel_id', getCurrentHotelId()); })
            ->where('is_active', 1)->orderBy('name')->get(['id','name']);
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['receipts' => $receipts, 'items' => $items, 'suppliers' => $suppliers, 'general' => $general, 'supplierId' => $supplierId, 'from' => $from, 'to' => $to]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'supplier_id' => 'nullable|exists:restaurant_suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_invoice_no' => 'nullable|string|max:120',
            'items' => 'required|array|min:1',
            'items.*.inventory_item_id' => 'required|exists:restaurant_inventory_items,id',
            'items.*.qty' => 'required|numeric|min:0.0001',
            'items.*.unit_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request){
            // Group 9: supplier_name is NOT NULL but the field is
            // optional — a supplier-less purchase 500d on insert.
            $supplierName = $request->supplier_name ?? '';
            $supplierId = $request->supplier_id;
            if ($supplierId) {
                $s = DB::table('restaurant_suppliers')->where('vendor_id', getOwnerParentId())->where('id', $supplierId)->first();
                if ($s) { $supplierName = $s->name; }
            }
            $totalCost = 0;
            foreach ($request->items as $row) {
                $totalCost += ((float)($row['unit_cost'] ?? 0)) * (float)$row['qty'];
            }
            $purchaseId = DB::table('restaurant_purchases')->insertGetId([
                'vendor_id' => getOwnerParentId(),
                'outlet_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'outlet_id') ? (getCurrentOutletId() ?: null) : null,
                'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'hotel_id') ? getCurrentHotelId() : null,
                'supplier_id' => $supplierId,
                'supplier_name' => $supplierName,
                'supplier_invoice_no' => $request->supplier_invoice_no,
                'total_cost' => $totalCost,
                'notes' => $request->notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach ($request->items as $row) {
                $qty = (float) $row['qty'];
                $unitCost = (float) ($row['unit_cost'] ?? 0);
                DB::table('restaurant_purchase_items')->insert([
                    'purchase_id' => $purchaseId,
                    'inventory_item_id' => (int) $row['inventory_item_id'],
                    'qty' => $qty,
                    'unit_cost' => $unitCost,
                    'total_cost' => $qty * $unitCost,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                RestaurantInventoryMovement::create([
                    'vendor_id' => getOwnerParentId(),
                    'outlet_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'outlet_id') ? (getCurrentOutletId() ?: null) : null,
                    'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                    'inventory_item_id' => (int) $row['inventory_item_id'],
                    'type' => 'purchase',
                    'qty' => $qty,
                    'reference_order_id' => null,
                    'notes' => 'Supplier: '.$request->supplier_name.' Invoice: '.($request->supplier_invoice_no ?? ''),
                ]);
                $inv = RestaurantInventoryItem::find((int) $row['inventory_item_id']);
                if ($inv) {
                    $inv->current_qty = (float) $inv->current_qty + $qty;
                    $inv->save();
                }
            }
        });
        return responseSuccess('success', ['Purchase receipt saved. Stock updated.']);
    }

    public function details($id)
    {
            $receipt = DB::table('restaurant_purchases')
            ->where('vendor_id', getOwnerParentId())
            ->when(function_exists('getCurrentOutletId') && getCurrentOutletId() && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'outlet_id'), function($q){ $q->where('outlet_id', getCurrentOutletId()); })
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'hotel_id'), function($q){ $q->where('hotel_id', getCurrentHotelId()); })
            ->where('id', $id)
            ->first();
        abort_unless($receipt, 404);
        $items = DB::table('restaurant_purchase_items')
            ->where('purchase_id', $id)->get();
        $invNames = RestaurantInventoryItem::currentOwner()->pluck('name', 'id');
        $invList = RestaurantInventoryItem::currentOwner()->orderBy('name')->get(['id','name','unit']);
            $suppliers = DB::table('restaurant_suppliers')->where('vendor_id', getOwnerParentId())
                ->when(function_exists('getCurrentOutletId') && getCurrentOutletId() && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'outlet_id'), function($q){ $q->where('outlet_id', getCurrentOutletId()); })
                ->when(\Illuminate\Support\Facades\Schema::hasColumn('restaurant_suppliers', 'hotel_id'), function($q){ $q->where('hotel_id', getCurrentHotelId()); })
                ->orderBy('name')->get(['id','name']);
        $general = gs();
        
        return responseSuccess('success', ['Data fetched successfully'], ['receipt' => $receipt, 'items' => $items, 'invNames' => $invNames, 'invList' => $invList, 'suppliers' => $suppliers, 'general' => $general]);
    }

    public function edit($id)
    {
        return $this->details($id);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'supplier_id' => 'nullable|exists:restaurant_suppliers,id',
            'supplier_name' => 'nullable|string|max:255',
            'supplier_invoice_no' => 'nullable|string|max:120',
            'items' => 'required|array|min:1',
            'items.*.inventory_item_id' => 'required|exists:restaurant_inventory_items,id',
            'items.*.qty' => 'required|numeric|min:0.0001',
            'items.*.unit_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);
        DB::transaction(function() use ($request, $id){
            $existing = DB::table('restaurant_purchase_items')->where('purchase_id', $id)->get();
            $oldQty = [];
            foreach ($existing as $ex) { $oldQty[$ex->inventory_item_id] = ($oldQty[$ex->inventory_item_id] ?? 0) + (float)$ex->qty; }
            $newQty = [];
            foreach ($request->items as $row) { $newQty[$row['inventory_item_id']] = ($newQty[$row['inventory_item_id']] ?? 0) + (float)$row['qty']; }
            foreach ($newQty + $oldQty as $itemId => $v) {
                $prev = $oldQty[$itemId] ?? 0; $next = $newQty[$itemId] ?? 0; $delta = (float)$next - (float)$prev;
                if ($delta > 0) {
                RestaurantInventoryMovement::create([
                    'vendor_id' => getOwnerParentId(),
                    'outlet_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'outlet_id') ? (getCurrentOutletId() ?: null) : null,
                    'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                    'inventory_item_id' => (int)$itemId,
                    'type' => 'purchase',
                    'qty' => $delta,
                    'reference_order_id' => null,
                    'notes' => 'Purchase edit increase',
                ]);
                    $inv = RestaurantInventoryItem::find((int)$itemId); if ($inv) { $inv->current_qty = (float)$inv->current_qty + $delta; $inv->save(); }
                } elseif ($delta < 0) {
                    $d = abs($delta);
                    RestaurantInventoryMovement::create([
                        'vendor_id' => getOwnerParentId(),
                        'outlet_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'outlet_id') ? (getCurrentOutletId() ?: null) : null,
                        'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                        'inventory_item_id' => (int)$itemId,
                        'type' => 'return_out',
                        'qty' => $d,
                        'reference_order_id' => null,
                        'notes' => 'Purchase edit decrease',
                    ]);
                    $inv = RestaurantInventoryItem::find((int)$itemId); if ($inv) { $inv->current_qty = max(0, (float)$inv->current_qty - $d); $inv->save(); }
                }
            }
            DB::table('restaurant_purchase_items')->where('purchase_id', $id)->delete();
            $totalCost = 0;
            foreach ($request->items as $row) {
                $qty = (float)$row['qty']; $unitCost = (float)($row['unit_cost'] ?? 0);
                DB::table('restaurant_purchase_items')->insert([
                    'purchase_id' => $id,
                    'inventory_item_id' => (int)$row['inventory_item_id'],
                    'qty' => $qty,
                    'unit_cost' => $unitCost,
                    'total_cost' => $qty * $unitCost,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $totalCost += $qty * $unitCost;
            }
            $supplierName = $request->supplier_name ?? ''; $supplierId = $request->supplier_id;
            if ($supplierId) { $s = DB::table('restaurant_suppliers')->where('vendor_id', getOwnerParentId())->where('id', $supplierId)->first(); if ($s) { $supplierName = $s->name; } }
            DB::table('restaurant_purchases')->where('id', $id)->update([
                'supplier_id' => $supplierId,
                'supplier_name' => $supplierName,
                'supplier_invoice_no' => $request->supplier_invoice_no,
                'notes' => $request->notes,
                'total_cost' => $totalCost,
                'updated_at' => now(),
            ]);
        });
        return responseSuccess('success', ['Purchase receipt updated. Stock adjusted.']);
    }

    public function delete($id)
    {
        $purchase = \DB::table('restaurant_purchases')
            ->where('vendor_id', getOwnerParentId())
            ->when(function_exists('getCurrentOutletId') && getCurrentOutletId() && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'outlet_id'), function($q){ $q->where('outlet_id', getCurrentOutletId()); })
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchases', 'hotel_id'), function($q){ $q->where('hotel_id', getCurrentHotelId()); })
            ->where('id', $id)
            ->first();
        abort_unless($purchase, 404);

        \DB::transaction(function() use ($id) {
            $items = \DB::table('restaurant_purchase_items')->where('purchase_id', $id)->get();
            foreach ($items as $item) {
                RestaurantInventoryMovement::create([
                    'vendor_id' => getOwnerParentId(),
                    'outlet_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'outlet_id') ? (getCurrentOutletId() ?: null) : null,
                    'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                    'inventory_item_id' => (int) $item->inventory_item_id,
                    'type' => 'return_out',
                    'qty' => (float) $item->qty,
                    'reference_order_id' => null,
                    'notes' => 'Purchase deletion reversal',
                ]);
                $inv = RestaurantInventoryItem::find((int) $item->inventory_item_id);
                if ($inv) {
                    $inv->current_qty = max(0, (float) $inv->current_qty - (float) $item->qty);
                    $inv->save();
                }
            }

            if (Schema::hasTable('restaurant_purchase_audits')) {
                $audit = [
                    'purchase_id' => $id,
                    'vendor_id' => getOwnerParentId(),
                    'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchase_audits', 'hotel_id') ? getCurrentHotelId() : null,
                    'deleted_by' => auth()->user()->id,
                    'deleted_at' => now(),
                    'notes' => 'Purchase receipt deleted',
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('restaurant_purchase_audits', 'outlet_id')) {
                    $audit['outlet_id'] = getCurrentOutletId() ?: null;
                }
                \DB::table('restaurant_purchase_audits')->insert($audit);
            }

            \DB::table('restaurant_purchase_items')->where('purchase_id', $id)->delete();
            \DB::table('restaurant_purchases')->where('id', $id)->delete();
        });

        return responseSuccess('success', ['Purchase receipt deleted. Stock adjusted.']);
    }
}
