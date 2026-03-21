<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;

class BarOrderController extends Controller
{
    public function index()
    {
        $pageTitle = 'Bar Orders (POS)';
        $owner_id = auth()->user()->id;
        $orders = BarOrder::where('owner_id', $owner_id)->with('items')->latest()->paginate(getPaginate());
        return view('owner.bar.orders.index', compact('pageTitle', 'orders'));
    }

    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,served,cancelled',
            'payment_status' => 'required|in:pending,paid,room_charge'
        ]);

        $order = BarOrder::where('owner_id', auth()->user()->id)->findOrFail($id);
        $order->status = $request->status;
        $order->payment_status = $request->payment_status;
        $order->save();

        $notify[] = ['success', 'Order status updated successfully.'];
        return back()->withNotify($notify);
    }
}
