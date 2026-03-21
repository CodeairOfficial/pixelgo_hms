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
        $vendor = auth()->user();
        $order = BarOrder::where('owner_id', $vendor->id)->with('items')->findOrFail($id);
        
        return view('owner.partials.thermal_receipt', compact('vendor', 'order'));
    }

    public function printRestaurantBill($id)
    {
        $vendor = auth()->user();
        $order = RestaurantOrder::where('owner_id', $vendor->id)->with('items')->findOrFail($id);
        
        return view('owner.partials.thermal_receipt', compact('vendor', 'order'));
    }
}
