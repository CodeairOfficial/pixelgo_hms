<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantReturn;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class RestaurantReturnController extends Controller
{
    public function index()
    {
        
        
        $returnLog = RestaurantReturn::currentOwner()->with('inventoryItem')->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['returnLog' => $returnLog, 'items' => $items]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'item_id' => 'required|exists:restaurant_inventory_items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|numeric|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        DB::transaction(function() use ($request, $id){
            // Group 9: same $id bug as damage/waste — the old body always
            // inserted, so "Edit" duplicated the entry and moved stock
            // twice. Edit updates the row and reverses the old stock
            // effect before applying the new one (type-aware: 'in' adds,
            // 'out' removes); the movement mirror is written on create
            // only.
            $isNew = !$id;
            $return = $isNew ? new RestaurantReturn() : RestaurantReturn::currentOwner()->findOrFail($id);
            $oldQty = $isNew ? 0 : (float) $return->qty;
            $oldType = $isNew ? null : $return->type;
            $oldItemId = $isNew ? null : (int) $return->inventory_item_id;
            if ($isNew) {
                $return->vendor_id = getOwnerParentId();
                if (\Illuminate\Support\Facades\Schema::hasColumn($return->getTable(), 'hotel_id')) { $return->hotel_id = getCurrentHotelId(); }
            }
            $return->inventory_item_id = $request->item_id;
            $return->type = $request->type;
            $return->qty = $request->quantity;
            $return->reason = $request->reason;
            $return->save();
            $apply = function ($itemId, $type, $qty) {
                $inv = RestaurantInventoryItem::find($itemId);
                if ($inv) {
                    $delta = $type === 'in' ? (float) $qty : -(float) $qty;
                    $inv->current_qty = (float) $inv->current_qty + $delta;
                    $inv->save();
                }
            };
            if ($isNew) {
                $movementType = $request->type === 'in' ? 'return_in' : 'return_out';
                RestaurantInventoryMovement::create([
                    'vendor_id' => getOwnerParentId(),
                    'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                    'inventory_item_id' => $request->item_id,
                    'type' => $movementType,
                    'qty' => $request->quantity,
                    'reference_order_id' => null,
                    'notes' => $request->reason,
                ]);
                $apply((int) $request->item_id, $request->type, $request->quantity);
            } else {
                // Reverse the old effect (on the old item if swapped),
                // then apply the new one.
                $reverseType = $oldType === 'in' ? 'out' : 'in';
                $apply($oldItemId, $reverseType, $oldQty);
                $apply((int) $request->item_id, $request->type, $request->quantity);
            }
        });

        return responseSuccess('success', ['Return log entry has been saved.']);
    }
}
