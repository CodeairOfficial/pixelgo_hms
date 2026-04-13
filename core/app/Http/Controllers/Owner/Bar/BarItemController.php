<?php

namespace App\Http\Controllers\Owner\Bar;

use App\Http\Controllers\Controller;
use App\Models\BarItem;
use App\Models\Bar\BarStockLog;
use Illuminate\Http\Request;

class BarItemController extends Controller
{
    public function index()
    {
        $pageTitle = 'Bar Inventory';
        $owner_id = getOwnerParentId() ?? authOwner()->id;
        $items = BarItem::where('owner_id', $owner_id)->with('barCategory')->latest()->paginate(getPaginate());
        $categories = \App\Models\Bar\BarCategory::currentOwner()->where('status', 1)->get();
        return view('owner.bar.items.index', compact('pageTitle', 'items', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:bar_categories,id',
            'price' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'volume_ml' => 'nullable|integer',
            'abv_percent' => 'nullable|numeric'
        ]);

        $item = new BarItem();
        $item->owner_id = getOwnerParentId() ?? authOwner()->id;
        $item->name = $request->name;
        $item->category_id = $request->category_id;
        $item->is_alcohol = $request->is_alcohol ? 1 : 0;
        $item->price = $request->price;
        $item->stock_qty = $request->stock_qty;
        $item->volume_ml = $request->volume_ml;
        $item->abv_percent = $request->abv_percent;
        $item->status = $request->status ? 1 : 0;
        $item->save();

        $notify[] = ['success', 'Bar item added successfully.'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:bar_categories,id',
            'price' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'volume_ml' => 'nullable|integer',
            'abv_percent' => 'nullable|numeric'
        ]);

        $item = BarItem::where('owner_id', getOwnerParentId() ?? authOwner()->id)->findOrFail($id);
        $item->name = $request->name;
        $item->category_id = $request->category_id;
        $item->is_alcohol = $request->is_alcohol ? 1 : 0;
        $item->price = $request->price;
        $item->stock_qty = $request->stock_qty;
        $item->volume_ml = $request->volume_ml;
        $item->abv_percent = $request->abv_percent;
        $item->status = $request->status ? 1 : 0;
        $item->save();

        $notify[] = ['success', 'Bar item updated successfully.'];
        return back()->withNotify($notify);
    }

    public function stockLogs()
    {
        $pageTitle = 'Bar Inventory Stock Logs';
        $emptyMessage = 'No stock logs found.';
        $logs = BarStockLog::currentOwner()->with('item')->latest()->paginate(getPaginate());
        return view('owner.bar.items.stock', compact('pageTitle', 'emptyMessage', 'logs'));
    }

    public function addStock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:add,subtract',
            'remark' => 'nullable|string|max:255'
        ]);

        $item = BarItem::where('owner_id', getOwnerParentId() ?? authOwner()->id)->findOrFail($id);
        
        $preStock = $item->stock_qty;
        if ($request->type == 'add') {
            $postStock = $preStock + $request->quantity;
        } else {
            $postStock = $preStock - $request->quantity;
            if ($postStock < 0) {
                $notify[] = ['error', 'Insufficient stock to subtract'];
                return back()->withNotify($notify);
            }
        }

        $log = new BarStockLog();
        $log->owner_id = getOwnerParentId() ?? authOwner()->id;
        $log->item_id = $item->id;
        $log->type = $request->type;
        $log->quantity = $request->quantity;
        $log->pre_stock = $preStock;
        $log->post_stock = $postStock;
        $log->remark = $request->remark;
        $log->save();

        $item->stock_qty = $postStock;
        $item->save();

        $notify[] = ['success', 'Stock updated successfully.'];
        return back()->withNotify($notify);
    }

    public function seedDefaultMenu(Request $request)
    {
        $ownerId = getOwnerParentId() ?? authOwner()->id;

        $categories = \App\Services\BarDataService::getCategories();
        $items = \App\Services\BarDataService::getItems();
        $variantRules = \App\Services\BarDataService::getVariantRules();

        $countTable = 0;
        $countCategory = 0;
        $countItem = 0;
        $countVariant = 0;

        // 1. Seed 20 Tables
        for ($i = 1; $i <= 20; $i++) {
            $tableName = 'Table ' . $i;
            $table = \App\Models\Bar\BarTable::where('owner_id', $ownerId)->where('name', $tableName)->first();
            if (!$table) {
                $table = new \App\Models\Bar\BarTable();
                $table->owner_id = $ownerId;
                $table->name = $tableName;
                $table->capacity = 4;
                $table->status = 1;
                $table->save();
                $countTable++;
            }
        }

        // 2. Seed Categories, Items, Variants
        $dbCategories = [];
        foreach ($categories as $catName) {
            $cat = \App\Models\Bar\BarCategory::where('owner_id', $ownerId)->where('name', $catName)->first();
            if (!$cat) {
                $cat = new \App\Models\Bar\BarCategory();
                $cat->owner_id = $ownerId;
                $cat->name = $catName;
                $cat->status = 1;
                $cat->save();
                $countCategory++;
            }
            $dbCategories[$catName] = $cat;
        }

        foreach ($items as $categoryName => $catItems) {
            if (!isset($dbCategories[$categoryName])) continue;
            
            $isAlcohol = !in_array($categoryName, ['Mocktails', 'Soft Drinks', 'Bar Snacks', 'Cigarettes']);

            foreach ($catItems as $itemName => $itemPrice) {
                $item = BarItem::where('owner_id', $ownerId)
                            ->where('category_id', $dbCategories[$categoryName]->id)
                            ->where('name', $itemName)
                            ->first();
                if (!$item) {
                    $item = new BarItem();
                    $item->owner_id = $ownerId;
                    $item->name = $itemName;
                    $item->category_id = $dbCategories[$categoryName]->id;
                    $item->is_alcohol = $isAlcohol ? 1 : 0;
                    $item->price = $itemPrice;
                    $item->stock_qty = 100;
                    $item->status = 1;
                    $item->save();
                    $countItem++;

                    // Apply variants based on rules
                    if (isset($variantRules[$categoryName])) {
                        foreach ($variantRules[$categoryName] as $vName => $vMultiplier) {
                            $vPrice = $itemPrice * $vMultiplier;
                            $variant = new \App\Models\Bar\BarVariant();
                            $variant->item_id = $item->id;
                            $variant->owner_id = $ownerId;
                            $variant->name = $vName;
                            $variant->price = $vPrice;
                            $variant->status = 1;
                            $variant->save();
                            $countVariant++;
                        }
                    }
                }
            }
        }

        if ($countTable == 0 && $countCategory == 0 && $countItem == 0) {
            $notify[] = ['info', 'All data already exists. No missing items to add.'];
        } else {
            $notify[] = ['success', "Seeded $countTable Tables, $countCategory Categories, $countItem Items, and $countVariant Variants."];
        }
        return back()->withNotify($notify);
    }
}
