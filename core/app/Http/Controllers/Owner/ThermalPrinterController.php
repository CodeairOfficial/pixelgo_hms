<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;
use App\Models\RestaurantOrder;

class ThermalPrinterController extends Controller
{
    public function printBarBill($id)
    {
        $vendor = authOwner();
        $order = BarOrder::where('owner_id', $vendor->id)->with('items')->findOrFail($id);
        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $vendor->id)->where('hotel_id', $order->hotel_id)->where('module', 'bar')->first();
        
        return view('owner.partials.thermal_receipt', compact('vendor', 'order', 'moduleSetting'));
    }

    public function printRestaurantBill($id)
    {
        $vendor = authOwner();
        $order = RestaurantOrder::where('owner_id', $vendor->id)->with('items')->findOrFail($id);
        $moduleSetting = \App\Models\OwnerBusinessSetting::where('owner_id', $vendor->id)->where('hotel_id', $order->hotel_id)->where('module', 'restaurant')->first();
        
        return view('owner.partials.thermal_receipt', compact('vendor', 'order', 'moduleSetting'));
    }
}
