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

        DB::transaction(function() use ($request){
            $return = new RestaurantReturn();
            $return->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($return->getTable(), 'hotel_id')) { $return->hotel_id = getCurrentHotelId(); }
            $return->inventory_item_id = $request->item_id;
            $return->type = $request->type;
            $return->qty = $request->quantity;
            $return->reason = $request->reason;
            $return->save();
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
            $inv = RestaurantInventoryItem::find($request->item_id);
            if ($inv) {
                $delta = $request->type === 'in' ? (float) $request->quantity : -(float) $request->quantity;
                $inv->current_qty = (float) $inv->current_qty + $delta;
                $inv->save();
            }
        });

        return responseSuccess('success', ['Return log entry has been saved.']);
    }
}
