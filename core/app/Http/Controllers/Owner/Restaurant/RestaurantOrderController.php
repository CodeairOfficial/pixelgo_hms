<?php

namespace App\Http\Controllers\Owner\Restaurant;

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
    public function index()
    {
        $pageTitle = 'Restaurant Orders';
        $emptyMessage = 'No orders found.';
        $orders = RestaurantOrder::with('table')
            ->forCurrentVendor()
            ->latest()
            ->paginate(getPaginate());
        $general = gs();
        return view('owner.restaurant.order.index', compact('pageTitle', 'emptyMessage', 'orders', 'general'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'table_id' => 'required|exists:restaurant_tables,id',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $order = $id ? RestaurantOrder::findOrFail($id) : new RestaurantOrder();
        $order->table_id = $request->table_id;
        $order->total_amount = $request->total_amount;
        $order->save();

        $notify[] = ['success', 'Order has been saved.'];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Order status has been updated.'];
        return back()->withNotify($notify);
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
        $notify[] = ['success', 'Order extras updated.'];
        return back()->withNotify($notify);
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
        $pageTitle = 'Order Bill';
        $order = RestaurantOrder::with(['items.item', 'items.variant', 'table', 'payments'])
            ->forCurrentVendor()
            ->findOrFail($id);
        $general = gs();
        $hotel = \App\Models\HotelSetting::where('owner_id', getOwnerParentId())->where('hotel_id', getCurrentHotelId())->first();
        $parentOwnerId = getOwnerParentId() ?? authOwner()->id;
        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $parentOwnerId)->where('hotel_id', $order->hotel_id)->where('module', 'restaurant')->first();

        // Booking-bound orders consolidate into the main hotel/resort/banquet
        // invoice — show a banner pointing to the parent booking instead of a
        // standalone bill.
        if ($order->booking_id) {
            $booking = \App\Models\Booking::find($order->booking_id);
            return view('owner.restaurant.order.bill_bound', compact(
                'pageTitle', 'order', 'general', 'hotel', 'moduleSetting', 'booking'
            ));
        }

        // Standalone orders print as a 3-inch thermal receipt.
        $vendor = \App\Models\Owner::find($parentOwnerId) ?? authOwner();
        return view('owner.partials.thermal_receipt', [
            'order' => $order,
            'vendor' => $vendor,
            'moduleSetting' => $moduleSetting,
            'module' => 'restaurant',
        ]);
    }

    public function printBill($id)
    {
        $order = RestaurantOrder::with(['items.item', 'items.variant', 'table', 'payments'])
            ->forCurrentVendor()
            ->findOrFail($id);
        $parentOwnerId = getOwnerParentId() ?? authOwner()->id;

        // Booking-bound orders cannot be printed as standalone bills — they
        // are charged through the main booking invoice.
        if ($order->booking_id) {
            return redirect()->route('owner.restaurant.order.bill', $order->id)
                ->withNotify([['info', 'This order is part of Booking #' . $order->booking_id . '. Print the main booking invoice instead.']]);
        }

        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $parentOwnerId)->where('hotel_id', $order->hotel_id)->where('module', 'restaurant')->first();
        $vendor = \App\Models\Owner::find($parentOwnerId) ?? authOwner();
        $pdf = PDF::loadView('owner.partials.thermal_receipt', [
            'order' => $order,
            'vendor' => $vendor,
            'moduleSetting' => $moduleSetting,
            'module' => 'restaurant',
        ]);
        // 80mm-wide thermal page (≈ 226 × 800 pt)
        $pdf->setPaper([0, 0, 226.77, 800], 'portrait');
        return $pdf->download('order_bill_' . $order->id . '.pdf');
    }

    public function convertToBill($id)
    {
        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($id);
        if ($order->status !== 'paid') {
            $order->status = 'billed';
            if (!$order->billed_at) { $order->billed_at = now(); }
            $order->save();
        }
        return redirect()->route('owner.restaurant.order.bill', $order->id)->withNotify([['success','Bill generated.']]);
    }

    public function live()
    {
        $pageTitle = 'Live Orders';
        $general = gs();
        return view('owner.restaurant.order.live', compact('pageTitle', 'general'));
    }

    public function liveData()
    {
        $orders = RestaurantOrder::with('table')
            ->forCurrentVendor()
            ->whereIn('status', ['open','in_kitchen','served','billed'])
            ->latest()
            ->take(100)
            ->get();
        return $orders->map(function($order){
            return [
                'id' => $order->id,
                'mode' => $order->mode,
                'status' => $order->status,
                'table' => optional($order->table)->name,
                'guest' => $order->guest_name_snapshot,
                'grand_total' => (float) $order->grand_total,
            ];
        });
    }

    public function catalog()
    {
        $items = \App\Models\Restaurant\RestaurantItem::currentOwner()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id','name','price']);
        return $items->map(fn($i) => ['id' => $i->id, 'name' => $i->name, 'price' => (float) $i->price]);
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
            return back()->withNotify([['error','Cannot modify a paid order.']]);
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
        $notify[] = ['success', 'Item added to order.'];
        return back()->withNotify($notify);
    }

    public function removeItem($id, $lineId)
    {
        $order = RestaurantOrder::forCurrentVendor()
            ->findOrFail($id);
        $line = RestaurantOrderItem::where('order_id', $order->id)->findOrFail($lineId);
        if (in_array($order->status, ['paid'])) {
            return back()->withNotify([['error','Cannot modify a paid order.']]);
        }
        \DB::transaction(function() use ($order, $line){
            $lineTotal = (float) $line->total;
            $line->delete();
            $order->subtotal = max(0, (float) $order->subtotal - $lineTotal);
            $order->grand_total = (float) $order->subtotal + (float) $order->tax_total - (float) $order->discount_total + (float) ($order->tip_amount ?? 0) + (float) ($order->service_charge_amount ?? 0);
            $order->save();
        });
        $notify[] = ['success', 'Item removed from order.'];
        return back()->withNotify($notify);
    }
}
