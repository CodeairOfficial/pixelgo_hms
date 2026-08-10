<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantInventory;
use Illuminate\Http\Request;

class RestaurantInventoryController extends Controller
{
    public function index()
    {
        
        
        $inventory = RestaurantInventory::latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['inventory' => $inventory]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
        ]);

        $item = $id ? RestaurantInventory::findOrFail($id) : new RestaurantInventory();
        $item->name = $request->name;
        $item->quantity = $request->quantity;
        $item->unit = $request->unit;
        $item->save();

        return responseSuccess('success', ['Inventory item has been saved.']);
    }

    public function status($id)
    {
        return RestaurantInventory::changeStatus($id);
    }
}
