<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LaundryOrder;

class LaundryController extends Controller
{
    public function index()
    {
        $orders = LaundryOrder::where('owner_id', getOwnerParentId())->latest()->get();
        return responseSuccess('laundry_orders', null, [
            'orders' => $orders
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Processing,Ready,Delivered'
        ]);

        $order = LaundryOrder::where('owner_id', getOwnerParentId())->findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return responseSuccess('status_updated', ['Laundry status updated successfully'], [
            'order' => $order
        ]);
    }
}
