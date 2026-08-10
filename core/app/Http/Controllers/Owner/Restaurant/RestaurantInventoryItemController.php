<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantItem;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class RestaurantInventoryItemController extends Controller
{
    public function index()
    {
        $pageTitle = 'Restaurant Inventory Items';
        $emptyMessage = 'No inventory items found.';
        if (\Illuminate\Support\Facades\Schema::hasColumn((new RestaurantInventoryItem())->getTable(), 'owner_id')) {
            \Illuminate\Support\Facades\DB::table((new RestaurantInventoryItem())->getTable())
                ->where(function($q){ $q->whereNull('owner_id')->orWhere('owner_id', 0); })
                ->where('vendor_id', getOwnerParentId())
                ->update(['owner_id' => getOwnerParentId()]);
        }
        $items = RestaurantInventoryItem::currentOwner()->latest()->paginate(getPaginate());
        return view('owner.restaurant.inventory-item.index', compact('pageTitle', 'emptyMessage', 'items'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'nullable|string|max:20',
            'min_stock_alert' => 'nullable|numeric|min:0',
        ]);

        $item = $id ? RestaurantInventoryItem::currentOwner()->findOrFail($id) : new RestaurantInventoryItem();
        if (!$id) {
            $item->vendor_id = getOwnerParentId();
            if (Schema::hasColumn($item->getTable(), 'owner_id')) {
                $item->owner_id = getOwnerParentId();
            }
            if (Schema::hasColumn($item->getTable(), 'outlet_id')) {
                $item->outlet_id = getCurrentOutletId() ?: null;
            }
            if (Schema::hasColumn($item->getTable(), 'hotel_id')) { $item->hotel_id = getCurrentHotelId(); }
        }
        $item->name = $request->name;
        $item->unit = $request->unit;
        $item->current_qty = $request->quantity;
        $item->min_stock_alert = $request->min_stock_alert;
        if (!$id) {
            $item->opening_qty = $request->quantity;
        }
        $item->save();

        $notify[] = ['success', 'Inventory item has been saved.'];
        return back()->withNotify($notify);
    }

    public function alerts()
    {
        $pageTitle = 'Low Stock Alerts';
        $emptyMessage = 'No low stock items.';
        $items = RestaurantInventoryItem::currentOwner()
            ->whereNotNull('min_stock_alert')
            ->whereColumn('current_qty', '<=', 'min_stock_alert')
            ->latest()
            ->paginate(getPaginate());
        return view('owner.restaurant.inventory-item.alerts', compact('pageTitle', 'emptyMessage', 'items'));
    }

    public function status($id)
    {
        $item = RestaurantInventoryItem::currentOwner()->findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $item = RestaurantInventoryItem::currentOwner()->findOrFail($id);
        $item->delete();

        $notify[] = ['success', 'Inventory item has been deleted.'];
        return back()->withNotify($notify);
    }

    public function seedFromMenu()
    {
        $existing = RestaurantInventoryItem::currentOwner()->pluck('name')->map(function($n){ return strtolower(trim($n)); })->toArray();
        $menuItems = RestaurantItem::currentOwner()->select('name','category_id')->get();
        $created = 0;
        // basic unit mapping by category name
        $categoryNames = \App\Models\Restaurant\RestaurantCategory::currentOwner()->pluck('name','id');
        $unitMap = [
            'Beverages' => 'ml',
            'Drinks' => 'ml',
            'Soups' => 'ml',
            'Soup' => 'ml',
            'Breads' => 'pcs',
            'Desserts' => 'pcs',
            'Appetizers' => 'pcs',
            'Main Course' => 'pcs',
            'Tandoori' => 'pcs',
            'Seafood' => 'pcs',
            'Chicken' => 'pcs',
            'Mutton' => 'pcs',
            'Fish' => 'pcs',
        ];
        foreach ($menuItems as $mi) {
            $n = strtolower(trim($mi->name));
            if (!in_array($n, $existing)) {
                $item = new RestaurantInventoryItem();
                $item->vendor_id = getOwnerParentId();
                if (Schema::hasColumn($item->getTable(), 'owner_id')) {
                    $item->owner_id = getOwnerParentId();
                }
                if (Schema::hasColumn($item->getTable(), 'outlet_id')) {
                    $item->outlet_id = getCurrentOutletId() ?: null;
                }
                if (Schema::hasColumn($item->getTable(), 'hotel_id')) { $item->hotel_id = getCurrentHotelId(); }
                $item->name = $mi->name;
                $catName = $categoryNames[$mi->category_id] ?? null;
                $item->unit = $unitMap[$catName] ?? 'pcs';
                $item->opening_qty = 0;
                $item->current_qty = 0;
                $item->min_stock_alert = null;
                $item->is_active = 1;
                try {
                    $item->save();
                } catch (\Illuminate\Database\QueryException $qe) {
                    if (str_contains($qe->getMessage(), "Duplicate entry '0' for key 'PRIMARY'")) {
                        $nextId = (int) DB::table('restaurant_inventory_items')->max('id') + 1;
                        $item->id = $nextId > 0 ? $nextId : 1;
                        $item->save();
                    } else {
                        throw $qe;
                    }
                }
                $existing[] = $n;
                $created++;
            }
        }
        if (Schema::hasColumn((new RestaurantInventoryItem())->getTable(), 'owner_id')) {
            DB::table((new RestaurantInventoryItem())->getTable())
                ->whereNull('owner_id')
                ->where('vendor_id', getOwnerParentId())
                ->update(['owner_id' => getOwnerParentId()]);
        }
        $notify[] = ['success', $created > 0 ? (string)$created . ' inventory items created from menu' : 'All menu items already exist as inventory items'];
        return back()->withNotify($notify);
    }
}
