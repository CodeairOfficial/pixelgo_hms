<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantInventoryMovement;
use App\Models\Restaurant\RestaurantInventoryItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class RestaurantInventoryMovementController extends Controller
{
    public function index()
    {
        
        
        $inventories = RestaurantInventoryMovement::currentOwner()->with('inventoryItem')->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['inventories' => $inventories, 'items' => $items]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'type' => 'required|in:purchase,sale',
            'item_id' => 'required|exists:restaurant_inventory_items,id',
            'quantity' => 'required|numeric|min:0',
        ]);

        $movement = $id ? RestaurantInventoryMovement::currentOwner()->findOrFail($id) : new RestaurantInventoryMovement();
        if (!$id) {
            $movement->vendor_id = getOwnerParentId();
            if (Schema::hasColumn($movement->getTable(), 'outlet_id')) {
                $movement->outlet_id = getCurrentOutletId() ?: null;
            }
            if (Schema::hasColumn($movement->getTable(), 'hotel_id')) {
                $movement->hotel_id = getCurrentHotelId();
            }
        }
        $movement->type = $request->type;
        $movement->inventory_item_id = $request->item_id;
        $movement->qty = $request->quantity;
        $movement->save();

        return responseSuccess('success', ['Inventory movement has been saved.']);
    }

    public function status($id)
    {
        $movement = RestaurantInventoryMovement::currentOwner()->findOrFail($id);
        $movement->is_active = !$movement->is_active;
        $movement->save();

        return responseSuccess('success', ['Status has been updated.']);
    }
}
