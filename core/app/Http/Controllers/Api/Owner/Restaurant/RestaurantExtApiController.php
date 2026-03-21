<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantArea;
use App\Models\Restaurant\RestaurantGroup;
use App\Models\Restaurant\RestaurantItemVariant;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use App\Models\Restaurant\RestaurantWasteLog;
use App\Models\Restaurant\RestaurantDamage;
use App\Models\Restaurant\RestaurantReturn;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RestaurantExtApiController extends Controller
{
    // ─── AREAS ─────────────────────────────────────────────────────────

    public function areas()
    {
        $data = RestaurantArea::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('areas', ['Areas fetched'], ['areas' => $data]);
    }

    public function storeArea(Request $request)
    {
        $validator = Validator::make($request->all(), ['name' => 'required|string|max:255']);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new RestaurantArea();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->capacity = $request->capacity;
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('area_created', ['Area created'], ['area' => $item]);
    }

    public function updateArea(Request $request, $id)
    {
        $item = RestaurantArea::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Area not found'], 404);
        $item->update($request->only(['name', 'capacity', 'description', 'status']));
        return responseSuccess('area_updated', ['Area updated'], ['area' => $item]);
    }

    public function destroyArea($id)
    {
        $item = RestaurantArea::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Area not found'], 404);
        $item->delete();
        return responseSuccess('area_deleted', ['Area deleted']);
    }

    // ─── GROUPS ────────────────────────────────────────────────────────

    public function groups()
    {
        $data = RestaurantGroup::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('groups', ['Groups fetched'], ['groups' => $data]);
    }

    public function storeGroup(Request $request)
    {
        $validator = Validator::make($request->all(), ['name' => 'required|string|max:255']);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new RestaurantGroup();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->description = $request->description;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('group_created', ['Group created'], ['group' => $item]);
    }

    public function updateGroup(Request $request, $id)
    {
        $item = RestaurantGroup::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Group not found'], 404);
        $item->update($request->only(['name', 'description', 'status']));
        return responseSuccess('group_updated', ['Group updated'], ['group' => $item]);
    }

    public function destroyGroup($id)
    {
        $item = RestaurantGroup::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Group not found'], 404);
        $item->delete();
        return responseSuccess('group_deleted', ['Group deleted']);
    }

    // ─── VARIANTS ──────────────────────────────────────────────────────

    public function variants()
    {
        $data = RestaurantItemVariant::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('variants', ['Variants fetched'], ['variants' => $data]);
    }

    public function storeVariant(Request $request)
    {
        $validator = Validator::make($request->all(), ['name' => 'required|string|max:255']);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new RestaurantItemVariant();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->type = $request->type;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('variant_created', ['Variant created'], ['variant' => $item]);
    }

    public function updateVariant(Request $request, $id)
    {
        $item = RestaurantItemVariant::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Variant not found'], 404);
        $item->update($request->only(['name', 'type', 'status']));
        return responseSuccess('variant_updated', ['Variant updated'], ['variant' => $item]);
    }

    public function destroyVariant($id)
    {
        $item = RestaurantItemVariant::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Variant not found'], 404);
        $item->delete();
        return responseSuccess('variant_deleted', ['Variant deleted']);
    }

    // ─── INVENTORY ITEMS ───────────────────────────────────────────────

    public function inventoryItems()
    {
        $data = RestaurantInventoryItem::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('inventory_items', ['Inventory items fetched'], ['inventory_items' => $data]);
    }

    public function storeInventoryItem(Request $request)
    {
        $validator = Validator::make($request->all(), ['name' => 'required|string|max:255']);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new RestaurantInventoryItem();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->name = $request->name;
        $item->unit = $request->unit;
        $item->current_stock = $request->current_stock ?? 0;
        $item->min_stock = $request->min_stock ?? 0;
        $item->cost_per_unit = $request->cost_per_unit ?? 0;
        $item->supplier_id = $request->supplier_id;
        $item->status = $request->status ?? 1;
        $item->save();

        return responseSuccess('item_created', ['Inventory item created'], ['inventory_item' => $item]);
    }

    public function updateInventoryItem(Request $request, $id)
    {
        $item = RestaurantInventoryItem::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Item not found'], 404);
        $item->update($request->only(['name', 'unit', 'current_stock', 'min_stock', 'cost_per_unit', 'supplier_id', 'status']));
        return responseSuccess('item_updated', ['Item updated'], ['inventory_item' => $item]);
    }

    public function destroyInventoryItem($id)
    {
        $item = RestaurantInventoryItem::currentOwner()->find($id);
        if (!$item) return responseError('not_found', ['Item not found'], 404);
        $item->delete();
        return responseSuccess('item_deleted', ['Item deleted']);
    }

    // ─── INVENTORY ALERTS (low stock) ──────────────────────────────────

    public function inventoryAlerts()
    {
        $data = RestaurantInventoryItem::currentOwner()
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->where('min_stock', '>', 0)
            ->paginate(getPaginate());
        return responseSuccess('alerts', ['Alerts fetched'], ['alerts' => $data]);
    }

    // ─── INVENTORY MOVEMENTS ───────────────────────────────────────────

    public function inventoryMovements()
    {
        $data = RestaurantInventoryMovement::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('movements', ['Movements fetched'], ['movements' => $data]);
    }

    // ─── WASTE LOG ─────────────────────────────────────────────────────

    public function wasteLog()
    {
        $data = RestaurantWasteLog::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('waste', ['Waste log fetched'], ['waste' => $data]);
    }

    public function storeWaste(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'inventory_item_id' => 'required|integer',
            'quantity'          => 'required|numeric|min:0.01',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new RestaurantWasteLog();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->inventory_item_id = $request->inventory_item_id;
        $item->quantity = $request->quantity;
        $item->reason = $request->reason;
        $item->date = $request->date ?? now()->toDateString();
        $item->save();

        return responseSuccess('waste_created', ['Waste entry created'], ['waste' => $item]);
    }

    // ─── DAMAGE LOG ────────────────────────────────────────────────────

    public function damageLog()
    {
        $data = RestaurantDamage::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('damage', ['Damage log fetched'], ['damage' => $data]);
    }

    public function storeDamage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'inventory_item_id' => 'required|integer',
            'quantity'          => 'required|numeric|min:0.01',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new RestaurantDamage();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->inventory_item_id = $request->inventory_item_id;
        $item->quantity = $request->quantity;
        $item->reason = $request->reason;
        $item->date = $request->date ?? now()->toDateString();
        $item->save();

        return responseSuccess('damage_created', ['Damage entry created'], ['damage' => $item]);
    }

    // ─── RETURN LOG ────────────────────────────────────────────────────

    public function returnLog()
    {
        $data = RestaurantReturn::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('returns', ['Returns fetched'], ['returns' => $data]);
    }

    public function storeReturn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'inventory_item_id' => 'required|integer',
            'quantity'          => 'required|numeric|min:0.01',
        ]);
        if ($validator->fails()) return responseError('validation_error', $validator->errors());

        $item = new RestaurantReturn();
        $item->owner_id = getOwnerParentId();
        $item->hotel_id = getCurrentHotelId();
        $item->inventory_item_id = $request->inventory_item_id;
        $item->quantity = $request->quantity;
        $item->supplier_id = $request->supplier_id;
        $item->reason = $request->reason;
        $item->date = $request->date ?? now()->toDateString();
        $item->save();

        return responseSuccess('return_created', ['Return entry created'], ['return' => $item]);
    }

    // ─── KITCHEN ───────────────────────────────────────────────────────

    public function kitchen()
    {
        $data = RestaurantOrder::currentOwner()
            ->whereIn('status', ['pending', 'preparing', 'ready'])
            ->with('items')
            ->latest()
            ->paginate(getPaginate());
        return responseSuccess('kitchen', ['Kitchen orders fetched'], ['orders' => $data]);
    }

    // ─── LIVE ORDERS ───────────────────────────────────────────────────

    public function liveOrders()
    {
        $data = RestaurantOrder::currentOwner()
            ->whereDate('created_at', today())
            ->with('items')
            ->latest()
            ->paginate(getPaginate());
        return responseSuccess('live_orders', ['Live orders fetched'], ['orders' => $data]);
    }

    // ─── POS ───────────────────────────────────────────────────────────

    public function pos()
    {
        $data = RestaurantOrderPayment::currentOwner()
            ->latest()
            ->paginate(getPaginate());
        return responseSuccess('pos', ['POS data fetched'], ['transactions' => $data]);
    }

    // ─── REPORTS ───────────────────────────────────────────────────────

    public function dailySales()
    {
        $data = RestaurantOrder::currentOwner()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total_orders, SUM(total_amount) as total_revenue')
            ->groupByRaw('DATE(created_at)')
            ->orderByDesc('date')
            ->paginate(getPaginate());
        return responseSuccess('daily_sales', ['Daily sales fetched'], ['sales' => $data]);
    }

    public function topItems()
    {
        $data = \DB::table('restaurant_order_items')
            ->join('restaurant_items', 'restaurant_order_items.restaurant_item_id', '=', 'restaurant_items.id')
            ->where('restaurant_items.owner_id', getOwnerParentId())
            ->selectRaw('restaurant_items.name, SUM(restaurant_order_items.quantity) as total_quantity, SUM(restaurant_order_items.total) as total_revenue')
            ->groupBy('restaurant_items.name')
            ->orderByDesc('total_quantity')
            ->limit(20)
            ->get();
        return responseSuccess('top_items', ['Top items fetched'], ['items' => $data]);
    }

    public function stockOnHand()
    {
        $data = RestaurantInventoryItem::currentOwner()
            ->selectRaw('name, current_stock, unit, (current_stock * cost_per_unit) as value')
            ->paginate(getPaginate());
        return responseSuccess('stock', ['Stock fetched'], ['stock' => $data]);
    }

    // ─── RESTAURANT SETTINGS ───────────────────────────────────────────

    public function getSettings()
    {
        $settings = hotelSetting();
        return responseSuccess('restaurant_settings', ['Settings fetched'], ['settings' => $settings]);
    }

    public function updateSettings(Request $request)
    {
        $ownerId = getOwnerParentId();
        $hotelId = getCurrentHotelId();

        $settings = \App\Models\HotelSetting::firstOrCreate([
            'owner_id' => $ownerId,
            'hotel_id' => $hotelId,
        ]);

        $settings->update($request->only([
            'restaurant_name', 'restaurant_phone', 'restaurant_tax',
            'restaurant_service_charge', 'restaurant_currency',
        ]));

        session()->forget('hotelSetting');
        return responseSuccess('settings_updated', ['Settings saved'], ['settings' => $settings]);
    }
}
