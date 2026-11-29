<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantWasteLog;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class RestaurantWasteLogController extends Controller
{
    public function index()
    {
        
        
        $wasteLog = RestaurantWasteLog::currentOwner()->with('inventoryItem')->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['wasteLog' => $wasteLog, 'items' => $items]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'item_id' => 'required|exists:restaurant_inventory_items,id',
            'quantity' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
        ]);

        DB::transaction(function() use ($request, $id){
            // Group 9: same $id bug as damage — the old body always
            // inserted, so "Edit" duplicated the entry and deducted stock
            // twice. Edit updates the row and adjusts stock by the delta
            // (or reverses/applies when the item is swapped); the
            // movement mirror is written on create only.
            $isNew = !$id;
            $log = $isNew ? new RestaurantWasteLog() : RestaurantWasteLog::currentOwner()->findOrFail($id);
            $oldQty = $isNew ? 0 : (float) $log->qty;
            $oldItemId = $isNew ? null : (int) $log->inventory_item_id;
            if ($isNew) {
                $log->vendor_id = getOwnerParentId();
                if (\Illuminate\Support\Facades\Schema::hasColumn($log->getTable(), 'hotel_id')) { $log->hotel_id = getCurrentHotelId(); }
            }
            $log->inventory_item_id = $request->item_id;
            $log->qty = $request->quantity;
            $log->reason = $request->reason;
            $log->save();
            if ($isNew) {
                RestaurantInventoryMovement::create([
                    'vendor_id' => getOwnerParentId(),
                    'hotel_id' => \Illuminate\Support\Facades\Schema::hasColumn('restaurant_inventory_movements', 'hotel_id') ? getCurrentHotelId() : null,
                    'inventory_item_id' => $request->item_id,
                    'type' => 'waste',
                    'qty' => $request->quantity,
                    'reference_order_id' => null,
                    'notes' => $request->reason,
                ]);
                $inv = RestaurantInventoryItem::find($request->item_id);
                if ($inv) {
                    $inv->current_qty = (float) $inv->current_qty - (float) $request->quantity;
                    $inv->save();
                }
            } elseif ((int) $request->item_id !== $oldItemId) {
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

        return responseSuccess('success', ['Waste log entry has been saved.']);
    }
}
