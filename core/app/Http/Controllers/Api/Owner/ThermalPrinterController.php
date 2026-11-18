<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarOrder;
use App\Models\Restaurant\RestaurantOrder;

class ThermalPrinterController extends Controller
{
    public function printBarBill($id)
    {
        $vendor = auth()->user();
        $order = BarOrder::where('owner_id', $vendor->id)->with('items')->findOrFail($id);
        
        return responseSuccess('success', ['Data fetched successfully'], ['vendor' => $vendor, 'order' => $order]);
    }

    public function printRestaurantBill($id)
    {
        $vendor = auth()->user();
        $order = RestaurantOrder::where('owner_id', $vendor->id)->with('items')->findOrFail($id);
        
        return responseSuccess('success', ['Data fetched successfully'], ['vendor' => $vendor, 'order' => $order]);
    }
}
