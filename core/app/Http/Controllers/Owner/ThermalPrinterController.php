<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;
use App\Models\Restaurant\RestaurantOrder;

class ThermalPrinterController extends Controller
{
    public function printBarBill($id)
    {
        $parentOwnerId = getOwnerParentId() ?? authOwner()->id;
        $vendor = \App\Models\Owner::find($parentOwnerId) ?? authOwner();
        $order = BarOrder::where('owner_id', $parentOwnerId)->with('items')->findOrFail($id);

        if ($order->booking_id) {
            return redirect()->route('owner.bar.orders.index')
                ->withNotify([['info', 'Bar order #' . $order->id . ' is consolidated into Booking #' . $order->booking_id . '. Print the main booking invoice.']]);
        }

        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $parentOwnerId)->where('hotel_id', $order->hotel_id)->where('module', 'bar')->first();

        return view('owner.partials.thermal_receipt', [
            'vendor' => $vendor,
            'order' => $order,
            'moduleSetting' => $moduleSetting,
            'module' => 'bar',
        ]);
    }

    public function printRestaurantBill($id)
    {
        $parentOwnerId = getOwnerParentId() ?? authOwner()->id;
        $vendor = \App\Models\Owner::find($parentOwnerId) ?? authOwner();
        $order = RestaurantOrder::where('owner_id', $parentOwnerId)
            ->with(['items.item', 'items.variant', 'table', 'payments'])
            ->findOrFail($id);

        if ($order->booking_id) {
            return redirect()->route('owner.restaurant.order.bill', $order->id)
                ->withNotify([['info', 'This order is part of Booking #' . $order->booking_id . '. Print the main booking invoice instead.']]);
        }

        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $parentOwnerId)->where('hotel_id', $order->hotel_id)->where('module', 'restaurant')->first();

        return view('owner.partials.thermal_receipt', [
            'vendor' => $vendor,
            'order' => $order,
            'moduleSetting' => $moduleSetting,
            'module' => 'restaurant',
        ]);
    }
}
