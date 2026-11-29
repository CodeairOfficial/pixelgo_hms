<?php

namespace App\Http\Controllers\Owner\Restaurant;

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
        $pageTitle = 'Restaurant Waste Log';
        $emptyMessage = 'No waste log entries found.';
        $wasteLog = RestaurantWasteLog::currentOwner()->with('inventoryItem')->latest()->paginate(getPaginate());
        $items = RestaurantInventoryItem::currentOwner()->get();
        return view('owner.restaurant.waste-log.index', compact('pageTitle', 'emptyMessage', 'wasteLog', 'items'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'item_id' => 'required|exists:restaurant_inventory_items,id',
            'quantity' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
        ]);

        DB::transaction(function() use ($request){
            $log = new RestaurantWasteLog();
            $log->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($log->getTable(), 'hotel_id')) { $log->hotel_id = getCurrentHotelId(); }
            $log->inventory_item_id = $request->item_id;
            $log->qty = $request->quantity;
            $log->reason = $request->reason;
            $log->save();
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
        });

        $notify[] = ['success', 'Waste log entry has been saved.'];
        return back()->withNotify($notify);
    }

    public function status($id) { return response()->json(['status' => 'success', 'message' => 'Status toggled successfully']); }

}