<?php

namespace App\Http\Controllers\Api\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;
use App\Models\BarOrderItem;
use App\Models\Booking;
use Illuminate\Support\Facades\Validator;

class BarOrderController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array',
            'items.*.product_id' => 'required|integer|exists:bar_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
            'booking_id' => 'nullable|integer|exists:bookings,id',
            'guest_name' => 'nullable|string',
            'table_number' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all(), 422);
        }

        $owner_id = auth()->user()->id;
        
        // Calculate totals
        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }
        $tax = $subtotal * 0.05; // 5% default tax
        $total = $subtotal + $tax;

        // Determine payment status based on booking_id (Master Bill Merging)
        $payment_status = 'pending';
        if ($request->filled('booking_id')) {
            $payment_status = 'room_charge'; // Route to master hotel folio
        }

        // Create Order
        $order = new BarOrder();
        $order->owner_id = $owner_id;
        $order->order_number = 'BAR-' . strtoupper(uniqid());
        $order->subtotal = $subtotal;
        $order->tax = $tax;
        $order->total_amount = $total;
        $order->booking_id = $request->booking_id;
        $order->guest_name = $request->guest_name;
        $order->table_number = $request->table_number;
        $order->payment_status = $payment_status;
        $order->status = 'completed';
        $order->save();

        // Save Items
        foreach ($request->items as $item) {
            $orderItem = new BarOrderItem();
            $orderItem->bar_order_id = $order->id;
            $orderItem->product_id = $item['product_id'];
            $orderItem->quantity = $item['quantity'];
            $orderItem->price = $item['price'];
            $orderItem->save();
        }

        return responseSuccess('bar_order_created', ['Bar order created successfully'], $order->load('items'));
    }

    public function index()
    {
        $owner_id = auth()->user()->id;
        $orders = BarOrder::where('owner_id', $owner_id)->with('items')->latest()->get();
        
        return responseSuccess('bar_orders_data', ['Bar orders fetched successfully'], $orders);
    }
}
