<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderPaymentController extends Controller
{
    public function index($id)
    {
        $order = RestaurantOrder::with('items')
            ->where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })
            ->findOrFail($id);
        $payments = RestaurantOrderPayment::currentOwner()->where('order_id', $order->id)->latest()->get();
        $pageTitle = 'Order Payments';
        $general = gs();
        return view('owner.restaurant.order.payments', compact('order', 'payments', 'pageTitle', 'general'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'method' => 'required|in:cash,upi,card,room',
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:190',
        ]);

        $order = RestaurantOrder::where(function($q){
                $q->where('owner_id', getOwnerParentId())
                  ->orWhere('vendor_id', getOwnerParentId());
            })
            ->findOrFail($id);

        DB::transaction(function() use ($request, $order){
            RestaurantOrderPayment::create([
                'vendor_id' => getOwnerParentId(),
                'order_id' => $order->id,
                'method' => $request->method,
                'amount' => $request->amount,
                'reference' => $request->reference,
            ]);

            $paid = (float) $order->paid_amount + (float) $request->amount;
            $order->paid_amount = $paid;
            if ($paid >= (float) $order->grand_total) {
                $order->status = 'paid';
                $order->paid_at = now();
            } else {
                if ($order->status === 'open') {
                    $order->status = 'billed';
                    $order->billed_at = now();
                }
            }
            $order->save();

            if ($request->method === 'room' && $order->booking_id && \Illuminate\Support\Facades\Schema::hasTable('booking_restaurant_charges')) {
                DB::table('booking_restaurant_charges')->insert([
                    'vendor_id' => getOwnerParentId(),
                    'booking_id' => $order->booking_id,
                    'room_no_snapshot' => $order->room_no_snapshot,
                    'guest_name_snapshot' => $order->guest_name_snapshot,
                    'order_id' => $order->id,
                    'amount' => $request->amount,
                    'description' => 'Restaurant POS order payment (room charge)',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $notify[] = ['success', 'Payment added.'];
        return back()->withNotify($notify);
    }
}
