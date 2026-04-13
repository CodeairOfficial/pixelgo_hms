<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;

class BarOrderController extends Controller
{
    public function pos()
    {
        $pageTitle = 'Bar POS';
        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $items = \App\Models\BarItem::where('owner_id', $owner_id)->where('status', 1)->with('category', 'variants')->get();
        $categories = \App\Models\Bar\BarCategory::currentOwner()->where('status', 1)->get();
        $bookings = \App\Models\Booking::currentOwner()->active()->with(['user', 'guest', 'activeBookedRooms.room'])->get();
        
        $tables = \App\Models\Restaurant\RestaurantTable::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })
            ->where('is_active', true)
            ->orderByRaw("CASE WHEN name REGEXP '.*[0-9]$' THEN CAST(SUBSTRING_INDEX(name, ' ', -1) AS UNSIGNED) ELSE 999999 END")
            ->orderBy('name')
            ->get();

        $general = gs();
        return view('owner.bar.pos.index', compact('pageTitle', 'items', 'categories', 'bookings', 'tables', 'general'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'table_no' => 'nullable|string',
            'guest_type' => 'required|in:new,hotel_guest',
            'booking_id' => 'nullable|exists:bookings,id',
            'payment_method' => 'required_if:guest_type,new|nullable|in:cash,online',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:bar_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $order = new \App\Models\BarOrder();
            $order->owner_id = getOwnerParentId() ?? authOwner()->id;
            $order->order_number = getTrx(8);
            $order->table_no = $request->table_no;
            
            if ($request->guest_type === 'hotel_guest') {
                $order->booking_id = $request->booking_id;
                $order->payment_status = 'room_charge';
            } else {
                $order->payment_status = $request->payment_method == 'online' ? 'paid' : 'pending';
            }
            
            $order->status = 'pending';
            $order->save();

            $subtotal = 0;

            foreach ($request->items as $cartItem) {
                $item = \App\Models\BarItem::find($cartItem['id']);
                if ($item) {
                    $variantName = '';
                    $itemPrice = $item->price;
                    if (isset($cartItem['variant_id']) && $cartItem['variant_id']) {
                        $variant = \App\Models\Bar\BarVariant::find($cartItem['variant_id']);
                        if ($variant) {
                            $variantName = ' - ' . $variant->name;
                            $itemPrice = $variant->price;
                        }
                    }

                    $lineTotal = $itemPrice * $cartItem['quantity'];
                    $subtotal += $lineTotal;

                    \App\Models\BarOrderItem::create([
                        'bar_order_id' => $order->id,
                        'bar_item_id' => $item->id,
                        'name' => $item->name . $variantName,
                        'qty' => $cartItem['quantity'],
                        'unit_price' => $itemPrice,
                        'total_price' => $lineTotal
                    ]);

                    if ($item->stock_qty >= $cartItem['quantity']) {
                        $item->decrement('stock_qty', $cartItem['quantity']);
                    }
                }
            }

            $order->subtotal = $subtotal;
            $order->total_amount = $subtotal; // Add tax logic if needed
            $order->save();

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'success' => 'Order placed successfully',
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function index()
    {
        $pageTitle = 'Bar Orders (POS)';
        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $orders = BarOrder::where('owner_id', $owner_id)->with('items')->latest()->paginate(getPaginate());
        return view('owner.bar.orders.index', compact('pageTitle', 'orders'));
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,served,cancelled',
            'payment_status' => 'required|in:pending,paid,room_charge'
        ]);

        $owner_id = getOwnerParentId();
        if (!$owner_id && authOwner()) {
            $owner_id = authOwner()->id;
        }
        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($id);
        $order->status = $request->status;
        $order->payment_status = $request->payment_status;
        $order->save();

        $notify[] = ['success', 'Order status updated successfully.'];
        return back()->withNotify($notify);
    }
}
