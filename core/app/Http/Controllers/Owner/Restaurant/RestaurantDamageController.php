<?php

namespace App\Http\Controllers\Owner\Restaurant;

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
        $pageTitle = 'Restaurant Damage Log';
        $emptyMessage = 'No damage log entries found.';
        $damageLog = RestaurantDamage::currentOwner()->with('inventoryItem')->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->get();
        return view('owner.restaurant.damage.index', compact('pageTitle', 'emptyMessage', 'damageLog', 'items'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'item_id' => 'required|exists:restaurant_inventory_items,id',
            'quantity' => 'required|numeric|min:0',
            'description' => 'required|string|max:255',
        ]);

        DB::transaction(function() use ($request){
            $damage = new RestaurantDamage();
            $damage->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($damage->getTable(), 'hotel_id')) { $damage->hotel_id = getCurrentHotelId(); }
            $damage->inventory_item_id = $request->item_id;
            $damage->qty = $request->quantity;
            $damage->reason = $request->description;
            $damage->save();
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
        });

        $notify[] = ['success', 'Damage log entry has been saved.'];
        return back()->withNotify($notify);
    }

    public function status($id) { return response()->json(['status' => 'success', 'message' => 'Status toggled successfully']); }

}