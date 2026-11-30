<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderItem;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use App\Models\Restaurant\RestaurantInventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class RestaurantOrderController extends Controller
{
    public function index(Request $request)
    {
        // Sprint 5.2 follow-up (G2) — query params for the channel-filter
        // chips and the aggregator reconciliation report:
        //   ?source_channel=zomato     — only that channel
        //   ?from=YYYY-MM-DD&to=…      — created_at window
        //   ?per_page=500              — bumped for reports
        $query = RestaurantOrder::with('table')->forCurrentVendor()->latest();

        if ($request->filled('source_channel')) {
            $query->where('source_channel', $request->source_channel);
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $perPage = (int) $request->input('per_page', getPaginate());
        // Hard cap so a hostile per_page can't dump the table.
        if ($perPage > 1000) $perPage = 1000;
        if ($perPage < 1)    $perPage = getPaginate();

        $orders = $query->paginate($perPage);
        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['orders' => $orders, 'general' => $general]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'table_id' => 'required|exists:restaurant_tables,id',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $ownerId = getOwnerParentId();
        $outletId = getCurrentOutletId();
        $table = \App\Models\Restaurant\RestaurantTable::where(function ($q) use ($ownerId) {
                $q->where('owner_id', $ownerId)->orWhere('vendor_id', $ownerId);
            })
            ->when($outletId > 0 && \Illuminate\Support\Facades\Schema::hasColumn('restaurant_tables', 'outlet_id'), fn ($q) => $q->where('outlet_id', $outletId))
            ->find($request->table_id);

        if (!$table) {
            return responseError('unauthorized_table', ['Selected table does not belong to your outlet.'], 403);
        }

        $order = $id ? RestaurantOrder::forCurrentVendor()->findOrFail($id) : new RestaurantOrder();
        if (!$id) {
            $order->vendor_id = $ownerId;
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'owner_id')) {
                $order->owner_id = $ownerId;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($order->getTable(), 'outlet_id')) {
                $order->outlet_id = $outletId ?: null;
            }
        }
        $order->table_id = $table->id;
        $order->total_amount = $request->total_amount;
        $order->save();

        return responseSuccess('success', ['Order has been saved.']);
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:open,in_kitchen,served,billed,paid,hold,void',
            'reason' => 'nullable|string',
        ]);
        $order = RestaurantOrder::forCurrentVendor()->findOrFail($id);
        DB::transaction(function() use ($order, $request){
            $status = $request->status;
            // Read before the assignment below: checking $order->status
            // after overwriting it with 'void' could never see 'paid'.
            $wasPaid = $order->status === 'paid';
            $order->status = $status;
            if ($status === 'in_kitchen') {
                $order->in_kitchen_at = now();
            }
            if ($status === 'served') {
                $order->served_at = now();
                $lines = RestaurantOrderItem::where('order_id', $order->id)->get();
                foreach ($lines as $line) {
                    $item = RestaurantItem::find($line->item_id);
                    if ($item && $item->primary_inventory_item_id && $item->consumption_qty_per_unit) {
                        $consumeQty = (float) $item->consumption_qty_per_unit * (int) $line->qty;
                        RestaurantInventoryMovement::create([
                            'vendor_id' => getOwnerParentId(),
                            'outlet_id' => getCurrentOutletId() ?: null,
                            'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                            'inventory_item_id' => $item->primary_inventory_item_id,
                            'type' => 'sale',
                            'qty' => $consumeQty,
                            'reference_order_id' => $order->id,
                            'notes' => null,
                        ]);
                        $line->inventory_consumption_qty = $consumeQty;
                        $line->save();
                        $inv = RestaurantInventoryItem::find($item->primary_inventory_item_id);
                        if ($inv) {
                            $inv->current_qty = (float) $inv->current_qty - $consumeQty;
                            $inv->save();
                        }
                    }
                }
            }
            if ($status === 'billed') {
                $order->billed_at = now();
            }
            if ($status === 'paid') {
                $order->paid_at = now();
                if ($order->table_id) {
                    $table = \App\Models\Restaurant\RestaurantTable::find($order->table_id);
                    if ($table) {
                        $table->is_occupied = false;
                        $table->save();
                    }
                }
            }
            if ($status === 'hold') {
                $order->hold_at = now();
            }
            if ($status === 'void') {
                if ($wasPaid) {
                    throw new \Exception('Cannot void a paid order.');
                }
                $order->void_at = now();
                $order->void_reason = $request->reason;
                $sales = RestaurantInventoryMovement::where('vendor_id', getOwnerParentId())
                    ->when(getCurrentOutletId(), fn($q, $oid) => $q->where('outlet_id', $oid))
                    ->where('reference_order_id', $order->id)
                    ->where('type', 'sale')
                    ->get();
                foreach ($sales as $mv) {
                    RestaurantInventoryMovement::create([
                        'vendor_id' => getOwnerParentId(),
                        'outlet_id' => getCurrentOutletId() ?: null,
                        'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                        'inventory_item_id' => $mv->inventory_item_id,
                        'type' => 'return_in',
                        'qty' => (float) $mv->qty,
                        'reference_order_id' => $order->id,
                        'notes' => 'Void reversal',
                    ]);
                    $inv = RestaurantInventoryItem::find($mv->inventory_item_id);
                    if ($inv) {
                        $inv->current_qty = (float) $inv->current_qty + (float) $mv->qty;
                        $inv->save();
                    }
                }
                if ($order->table_id) {
                    $table = \App\Models\Restaurant\RestaurantTable::find($order->table_id);
                    if ($table) {
                        $table->is_occupied = false;
                        $table->save();
                    }
                }
            }
            $order->save();
        });

        // B4: void (and hold) of a bill is audited with actor + outlet.
        if (in_array($request->status, ['void', 'hold'], true)) {
            \App\Services\AuditLogger::log($request->status === 'void' ? 'pos_order_voided' : 'pos_order_drafted', [
                'entity_type' => 'restaurant_order',
                'entity_id' => $order->id,
                'outlet_id' => $order->outlet_id ?? null,
                'details' => ['reason' => $request->reason, 'grand_total' => $order->grand_total],
            ]);
        }

        return responseSuccess('success', ['Order status has been updated.']);
    }

    public function extras(Request $request, $id)
    {
        $request->validate([
            'tip_amount' => 'nullable|numeric|min:0',
            'service_charge_amount' => 'nullable|numeric|min:0',
        ]);
        $order = RestaurantOrder::forCurrentVendor()->findOrFail($id);
        $order->tip_amount = $request->tip_amount ?? null;
        $order->service_charge_amount = $request->service_charge_amount ?? null;
        $subtotal = (float) $order->subtotal;
        $tax = (float) $order->tax_total;
        $discount = (float) $order->discount_total;
        $tip = (float) ($order->tip_amount ?? 0);
        $service = (float) ($order->service_charge_amount ?? 0);
        $order->grand_total = $subtotal + $tax - $discount + $tip + $service;
        $order->save();
        return responseSuccess('success', ['Order extras updated.']);
    }

    public function details($id)
    {
        $order = RestaurantOrder::with(['items.item', 'items.variant', 'table'])
            ->forCurrentVendor()
            ->findOrFail($id);

        return response()->json([
            'id' => $order->id,
            'mode' => $order->mode,
            'status' => $order->status,
            'table' => optional($order->table)->name,
            'guest' => $order->guest_name_snapshot,
            'subtotal' => (float) $order->subtotal,
            'grand_total' => (float) $order->grand_total,
            'items' => $order->items->map(function($line){
                $name = optional($line->item)->name;
                if ($line->variant) {
                    $name .= ' - ' . $line->variant->name;
                }
                return [
                    'name' => $name,
                    'qty' => (int) $line->qty,
                    'price' => (float) $line->price,
                    'total' => (float) $line->total,
                ];
            }),
        ]);
    }

    public function bill($id)
    {
        $order = RestaurantOrder::with(['items.item', 'items.variant', 'table', 'payments'])
            ->forCurrentVendor()
            ->findOrFail($id);
        $general = gs();
        $hotel = \App\Models\HotelSetting::where('owner_id', getOwnerParentId())->where('hotel_id', getCurrentHotelId())->first();
        $parentOwnerId = getOwnerParentId() ?? authOwner()->id;
        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $parentOwnerId)
            ->where('hotel_id', $order->hotel_id)
            ->where('module', 'restaurant')
            ->first();
        return responseSuccess('success', ['Data fetched successfully'], [
            'order' => $order,
            'general' => $general,
            'hotel' => $hotel,
            'module_setting' => $moduleSetting,
            'is_bound_to_booking' => (bool) $order->booking_id,
            'parent_booking_id' => $order->booking_id,
        ]);
    }

    public function printBill($id)
    {
        $order = RestaurantOrder::with(['items.item', 'items.variant', 'table', 'payments'])
            ->forCurrentVendor()
            ->findOrFail($id);
        $parentOwnerId = getOwnerParentId() ?? authOwner()->id;

        if ($order->booking_id) {
            return responseError('error', ['This order is consolidated into Booking #' . $order->booking_id . '. Print the main booking invoice.']);
        }

        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $parentOwnerId)->where('hotel_id', $order->hotel_id)->where('module', 'restaurant')->first();
        $vendor = \App\Models\Owner::find($parentOwnerId) ?? authOwner();
        $pdf = PDF::loadView('owner.partials.thermal_receipt', [
            'order' => $order,
            'vendor' => $vendor,
            'moduleSetting' => $moduleSetting,
            'module' => 'restaurant',
        ]);
        $pdf->setPaper([0, 0, 226.77, 800], 'portrait');
        return $pdf->download('order_bill_' . $order->id . '.pdf');
    }

    public function convertToBill(Request $request, $id)
    {
        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($id);
        if ($order->status !== 'paid') {
            $order->status = 'billed';
            if (!$order->billed_at) { $order->billed_at = now(); }
            $order->save();
        }
        if ($request->expectsJson()) {
            return responseSuccess('success', ['Bill generated.'], ['order_id' => $order->id, 'status' => $order->status]);
        }

        return redirect()->route('owner.restaurant.order.bill', $order->id)->withNotify([['success','Bill generated.']]);
    }

    public function live()
    {

        $general = gs();
        return responseSuccess('success', ['Data fetched successfully'], ['general' => $general]);
    }

    public function liveData()
    {
        $orders = RestaurantOrder::with('table')
            ->forCurrentVendor()
            ->whereIn('status', ['open','in_kitchen','served','billed'])
            ->latest()
            ->take(100)
            ->get();
        $rows = $orders->map(function($order){
            return [
                'id' => $order->id,
                'mode' => $order->mode,
                'status' => $order->status,
                // Always emit the table as a {name} map so clients can index
                // it consistently regardless of which endpoint they hit.
                'table' => $order->table ? ['id' => $order->table->id, 'name' => $order->table->name] : null,
                'guest' => $order->guest_name_snapshot,
                'guest_name_snapshot' => $order->guest_name_snapshot,
                'booking_id' => $order->booking_id,
                'grand_total' => (float) $order->grand_total,
            ];
        });
        return responseSuccess('success', ['Data fetched successfully'], ['orders' => $rows]);
    }

    public function catalog()
    {
        $items = \App\Models\Restaurant\RestaurantItem::currentOwner()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id','name','price']);
        $rows = $items->map(fn($i) => ['id' => $i->id, 'name' => $i->name, 'price' => (float) $i->price]);
        return responseSuccess('success', ['Data fetched successfully'], ['items' => $rows]);
    }

    public function addItem(Request $request, $id)
    {
        $request->validate([
            'item_id' => 'required|exists:restaurant_items,id',
            'qty' => 'required|integer|min:1',
        ]);
        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($id);
        if (in_array($order->status, ['paid'])) {
            return responseSuccess('success', ['Action completed']);
        }
        $item = \App\Models\Restaurant\RestaurantItem::currentOwner()->findOrFail($request->item_id);
        \DB::transaction(function() use ($order, $item, $request){
            $lineTotal = (float) $item->price * (int) $request->qty;
            RestaurantOrderItem::create([
                'order_id' => $order->id,
                'item_id' => $item->id,
                'qty' => (int) $request->qty,
                'price' => $item->price,
                'total' => $lineTotal,
            ]);
            $order->subtotal = (float) $order->subtotal + $lineTotal;
            $order->grand_total = (float) $order->subtotal + (float) $order->tax_total - (float) $order->discount_total + (float) ($order->tip_amount ?? 0) + (float) ($order->service_charge_amount ?? 0);
            $order->save();
        });
        return responseSuccess('success', ['Item added to order.']);
    }

    public function removeItem($id, $lineId)
    {
        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($id);
        $line = RestaurantOrderItem::where('order_id', $order->id)->findOrFail($lineId);
        if (in_array($order->status, ['paid'])) {
            return responseSuccess('success', ['Action completed']);
        }
        \DB::transaction(function() use ($order, $line){
            $lineTotal = (float) $line->total;
            $line->delete();
            $order->subtotal = max(0, (float) $order->subtotal - $lineTotal);
            $order->grand_total = (float) $order->subtotal + (float) $order->tax_total - (float) $order->discount_total + (float) ($order->tip_amount ?? 0) + (float) ($order->service_charge_amount ?? 0);
            $order->save();
        });
        return responseSuccess('success', ['Item removed from order.']);
    }
}
