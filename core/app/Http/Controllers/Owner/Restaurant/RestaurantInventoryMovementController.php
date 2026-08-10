<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantInventoryMovement;
use App\Models\Restaurant\RestaurantInventoryItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

class RestaurantInventoryMovementController extends Controller
{
    public function index()
    {
        $pageTitle = 'Restaurant Inventory Movements';
        $emptyMessage = 'No inventory movements found.';
        $inventories = RestaurantInventoryMovement::currentOwner()->with('inventoryItem')->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->get();
        return view('owner.restaurant.inventory.index', compact('pageTitle', 'emptyMessage', 'inventories', 'items'));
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

        $notify[] = ['success', 'Inventory movement has been saved.'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $movement = RestaurantInventoryMovement::currentOwner()->findOrFail($id);
        $movement->is_active = !$movement->is_active;
        $movement->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }
}
