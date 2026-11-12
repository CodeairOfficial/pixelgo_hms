<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantInventoryMovement;
use App\Models\Restaurant\RestaurantInventoryItem;
use Illuminate\Support\Facades\DB;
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
            'notes' => 'nullable|string|max:255',
        ]);

        // Group 9: the old body never stored notes and never touched
        // stock, so a manual movement was a ledger row with no effect.
        // It also ignored $id for stock purposes. A purchase adds to
        // stock, a sale removes; an edit reverses the old effect first.
        // System rows (damage/waste/return_*) are written by their own
        // screens and are not editable here.
        $isNew = !$id;
        $movement = $isNew ? new RestaurantInventoryMovement() : RestaurantInventoryMovement::currentOwner()->findOrFail($id);
        if (!$isNew && !in_array($movement->type, ['purchase', 'sale'], true)) {
            return responseError('validation_error', ['Only manual purchase/sale movements can be edited here.']);
        }
        $oldQty = $isNew ? 0 : (float) $movement->qty;
        $oldType = $isNew ? null : $movement->type;
        $oldItemId = $isNew ? null : (int) $movement->inventory_item_id;

        DB::transaction(function () use ($request, $movement, $isNew, $oldQty, $oldType, $oldItemId) {
            if ($isNew) {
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
            $movement->notes = $request->notes;
            $movement->save();

            $apply = function ($itemId, $type, $qty) {
                $inv = RestaurantInventoryItem::find($itemId);
                if ($inv) {
                    $delta = $type === 'purchase' ? (float) $qty : -(float) $qty;
                    $inv->current_qty = (float) $inv->current_qty + $delta;
                    $inv->save();
                }
            };
            if ($isNew) {
                $apply((int) $request->item_id, $request->type, $request->quantity);
            } else {
                // Reverse the old effect, then apply the new one.
                $apply($oldItemId, $oldType === 'purchase' ? 'sale' : 'purchase', $oldQty);
                $apply((int) $request->item_id, $request->type, $request->quantity);
            }
        });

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
