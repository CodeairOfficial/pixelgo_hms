<?php

namespace App\Http\Controllers\Api\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;

class BarOrderController extends Controller
{
    public function pos()
    {
        
        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $items = \App\Models\BarItem::where('owner_id', $owner_id)->where('status', 1)->get();
        $categories = $items->pluck('category')->unique();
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
        return responseSuccess('success', ['Data fetched successfully'], ['items' => $items, 'categories' => $categories, 'bookings' => $bookings, 'tables' => $tables, 'general' => $general]);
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
            $order->owner_id = getOwnerParentId() ?? auth()->user()->id;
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
                    $lineTotal = $item->price * $cartItem['quantity'];
                    $subtotal += $lineTotal;

                    \App\Models\BarOrderItem::create([
                        'bar_order_id' => $order->id,
                        'bar_item_id' => $item->id,
                        'name' => $item->name,
                        'qty' => $cartItem['quantity'],
                        'unit_price' => $item->price,
                        'total_price' => $lineTotal
                    ]);

                    if ($item->stock_quantity >= $cartItem['quantity']) {
                        $item->decrement('stock_quantity', $cartItem['quantity']);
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
        
        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $orders = BarOrder::where('owner_id', $owner_id)->with('items')->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['orders' => $orders]);
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,served,cancelled',
            'payment_status' => 'required|in:pending,paid,room_charge'
        ]);

        $owner_id = getOwnerParentId();
        if (!$owner_id && auth()->user()) {
            $owner_id = auth()->user()->id;
        }
        $order = BarOrder::where('owner_id', $owner_id)->findOrFail($id);
        $order->status = $request->status;
        $order->payment_status = $request->payment_status;
        $order->save();

        return responseSuccess('success', ['Order status updated successfully.']);
    }
}
