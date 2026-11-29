<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantDamage;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class RestaurantDamageController extends Controller
{
    public function index()
    {
        
        
        $damageLog = RestaurantDamage::currentOwner()->with('inventoryItem')->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['damageLog' => $damageLog, 'items' => $items]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'item_id' => 'required|exists:restaurant_inventory_items,id',
            'quantity' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
        ]);

        DB::transaction(function() use ($request, $id){
            // Group 9: the old body ignored $id and always inserted a new
            // row, so "Edit" duplicated the entry and deducted stock a
            // second time. An edit updates the row and adjusts stock by
            // the quantity DELTA only; the movement mirror is the audit
            // trail of the original event, so it is written on create only.
            $isNew = !$id;
            $damage = $isNew ? new RestaurantDamage() : RestaurantDamage::currentOwner()->findOrFail($id);
            $oldQty = $isNew ? 0 : (float) $damage->qty;
            $oldItemId = $isNew ? null : (int) $damage->inventory_item_id;
            if ($isNew) {
                $damage->vendor_id = getOwnerParentId();
                if (\Illuminate\Support\Facades\Schema::hasColumn($damage->getTable(), 'hotel_id')) { $damage->hotel_id = getCurrentHotelId(); }
            }
            $damage->inventory_item_id = $request->item_id;
            $damage->qty = $request->quantity;
            $damage->reason = $request->description;
            $damage->save();
            if ($isNew) {
                RestaurantInventoryMovement::create([
                    'vendor_id' => getOwnerParentId(),
                    'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                    'inventory_item_id' => $request->item_id,
                    'type' => 'damage',
                    'qty' => $request->quantity,
                    'reference_order_id' => null,
                    'notes' => $request->description,
                ]);
                $inv = RestaurantInventoryItem::find($request->item_id);
                if ($inv) {
                    $inv->current_qty = (float) $inv->current_qty - (float) $request->quantity;
                    $inv->save();
                }
            } elseif ((int) $request->item_id !== $oldItemId) {
                // Item swapped on edit: give the old qty back to the old
                // item, take the new qty from the new item.
                $oldInv = RestaurantInventoryItem::find($oldItemId);
                if ($oldInv) {
                    $oldInv->current_qty = (float) $oldInv->current_qty + $oldQty;
                    $oldInv->save();
                }
                $inv = RestaurantInventoryItem::find($request->item_id);
                if ($inv) {
                    $inv->current_qty = (float) $inv->current_qty - (float) $request->quantity;
                    $inv->save();
                }
            } else {
                $delta = (float) $request->quantity - $oldQty;
                $inv = RestaurantInventoryItem::find($request->item_id);
                if ($inv && $delta != 0) {
                    $inv->current_qty = (float) $inv->current_qty - $delta;
                    $inv->save();
                }
            }
        });

        return responseSuccess('success', ['Damage log entry has been saved.']);
    }
}
