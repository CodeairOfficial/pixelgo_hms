<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantGroup;
use App\Models\Restaurant\RestaurantArea;
use App\Models\Restaurant\RestaurantTable;
use App\Models\Restaurant\RestaurantItemVariant;
use App\Services\RestaurantDataService;
use Illuminate\Http\Request;

class RestaurantItemController extends Controller
{
    public function index()
    {
        $pageTitle = 'Restaurant Items';
        $emptyMessage = 'No items found.';
        $items = RestaurantItem::currentOwner()->latest()->paginate(getPaginate());
        $categories = RestaurantCategory::currentOwner()->get();
        $groups = RestaurantGroup::currentOwner()->get();
        $general = gs();
        $allowedVariants = ['Half', 'Full', 'Plate', 'Item', 'Butter', 'Plain'];
        $itemVariants = \App\Models\Restaurant\RestaurantItemVariant::currentOwner('item')
            ->select('item_id', 'name', 'price')
            ->get()
            ->groupBy('item_id');
        $predefinedItems = RestaurantDataService::getItems();
        return view('owner.restaurant.item.index', compact('pageTitle', 'emptyMessage', 'items', 'categories', 'groups', 'general', 'allowedVariants', 'itemVariants', 'predefinedItems'));
    }

    public function seedDefaultMenu(Request $request)
    {
        $vendorId = getOwnerParentId();
        $hotelId = getCurrentHotelId();

        $existingItems = RestaurantItem::currentOwner()->count();
        if ($existingItems > 0) {
            $notify[] = ['error', 'Restaurant data already exists! Cannot duplicate.'];
            return back()->withNotify($notify);
        }
        
        $areas = RestaurantDataService::getAreas();
        $categories = RestaurantDataService::getCategories();
        $groups = RestaurantDataService::getGroups();
        $items = RestaurantDataService::getItems();
        $variantRules = RestaurantDataService::getVariantRules();

        $countArea = 0;
        $countTable = 0;
        $countCategory = 0;
        $countGroup = 0;
        $countItem = 0;
        $countVariant = 0;

        // 1. Seed Areas
        $firstArea = null;
        foreach ($areas as $areaName) {
            $area = RestaurantArea::where('vendor_id', $vendorId)->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))->where('name', $areaName)->first();
            if (!$area) {
                $area = new RestaurantArea();
                $area->vendor_id = $vendorId;
                if (\Illuminate\Support\Facades\Schema::hasColumn($area->getTable(), 'owner_id')) { $area->owner_id = $vendorId; }
                if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($area->getTable(), 'hotel_id')) { $area->hotel_id = $hotelId; }
                $area->name = $areaName;
                $area->is_active = 1;
                $area->save();
                $countArea++;
            }
            if (!$firstArea) $firstArea = $area;
        }

        // 2. Seed Tables (Create 10 tables for the first area)
        if ($firstArea) {
            for ($i = 1; $i <= 10; $i++) {
                $tableName = 'Table ' . $i;
                $table = RestaurantTable::where('vendor_id', $vendorId)->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))->where('name', $tableName)->where('area_id', $firstArea->id)->first();
                if (!$table) {
                    $table = new RestaurantTable();
                    $table->vendor_id = $vendorId;
                    if (\Illuminate\Support\Facades\Schema::hasColumn($table->getTable(), 'owner_id')) { $table->owner_id = $vendorId; }
                    if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($table->getTable(), 'hotel_id')) { $table->hotel_id = $hotelId; }
                    $table->name = $tableName;
                    $table->area_id = $firstArea->id;
                    $table->capacity = 4;
                    $table->is_active = 1;
                    $table->save();
                    $countTable++;
                }
            }
        }

        // 3. Seed Categories, Groups, Items, Variants
        $dbCategories = [];
        $dbGroups = [];

        foreach ($items as $categoryName => $catGroups) {
            // Find or create Category
            if (!isset($dbCategories[$categoryName])) {
                $cat = RestaurantCategory::where('vendor_id', $vendorId)->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))->where('name', $categoryName)->first();
                if (!$cat) {
                    $cat = new RestaurantCategory();
                    $cat->vendor_id = $vendorId;
                    if (\Illuminate\Support\Facades\Schema::hasColumn($cat->getTable(), 'owner_id')) { $cat->owner_id = $vendorId; }
                    if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($cat->getTable(), 'hotel_id')) { $cat->hotel_id = $hotelId; }
                    $cat->name = $categoryName;
                    $cat->is_active = 1;
                    $cat->save();
                    $countCategory++;
                }
                $dbCategories[$categoryName] = $cat;
            }
            
            foreach ($catGroups as $groupName => $groupItems) {
                // Find or create Group
                if (!isset($dbGroups[$groupName])) {
                    $grp = RestaurantGroup::where('vendor_id', $vendorId)->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))->where('name', $groupName)->first();
                    if (!$grp) {
                        $grp = new RestaurantGroup();
                        $grp->vendor_id = $vendorId;
                        if (\Illuminate\Support\Facades\Schema::hasColumn($grp->getTable(), 'owner_id')) { $grp->owner_id = $vendorId; }
                        if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($grp->getTable(), 'hotel_id')) { $grp->hotel_id = $hotelId; }
                        $grp->name = $groupName;
                        $grp->is_active = 1;
                        $grp->save();
                        $countGroup++;
                    }
                    $dbGroups[$groupName] = $grp;
                }

                foreach ($groupItems as $itemName => $itemPrice) {
                    // Find or create Item
                    $item = RestaurantItem::where('vendor_id', $vendorId)
                        ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
                        ->where('name', $itemName)
                        ->where('category_id', $dbCategories[$categoryName]->id)
                        ->where('group_id', $dbGroups[$groupName]->id)
                        ->first();
                        
                    if (!$item) {
                        $item = new RestaurantItem();
                        $item->vendor_id = $vendorId;
                        if (\Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'owner_id')) { $item->owner_id = $vendorId; }
                        if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'hotel_id')) { $item->hotel_id = $hotelId; }
                        $item->name = $itemName;
                        $item->category_id = $dbCategories[$categoryName]->id;
                        $item->group_id = $dbGroups[$groupName]->id;
                        $item->price = $itemPrice;
                        $item->is_active = 1;
                        $item->save();
                        $countItem++;

                        // Apply variants based on rules
                        if (isset($variantRules[$categoryName])) {
                            foreach ($variantRules[$categoryName] as $vName => $vMultiplier) {
                                $vPrice = $itemPrice * $vMultiplier;
                                $variant = new RestaurantItemVariant();
                                $variant->item_id = $item->id;
                                $variant->name = $vName;
                                $variant->price = $vPrice;
                                $variant->owner_id = $vendorId;
                                $variant->is_active = 1;
                                $variant->save();
                                $countVariant++;
                            }
                        }
                    }
                }
            }
        }

        $notify[] = ['success', "Seeded $countArea Areas, $countTable Tables, $countCategory Categories, $countGroup Groups, $countItem Items, and $countVariant Variants."];
        return back()->withNotify($notify);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*' => 'required|string',
        ]);

        $vendorId = getOwnerParentId();
        $hotelId = getCurrentHotelId();
        $count = 0;

        foreach ($request->items as $itemString) {
            $parts = explode('|', $itemString);
            if (count($parts) !== 3) continue;
            
            [$categoryName, $groupName, $itemName] = $parts;

            $category = RestaurantCategory::where('vendor_id', $vendorId)
                ->when($hotelId, function ($q) use ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                })
                ->where('name', $categoryName)
                ->first();
            
            if (!$category) {
                $category = new RestaurantCategory();
                $category->vendor_id = $vendorId;
                if (\Illuminate\Support\Facades\Schema::hasColumn($category->getTable(), 'owner_id')) {
                    $category->owner_id = $vendorId;
                }
                if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($category->getTable(), 'hotel_id')) { 
                    $category->hotel_id = $hotelId; 
                }
                $category->name = $categoryName;
                $category->is_active = 1;
                $category->save();
            }

            $group = RestaurantGroup::where('vendor_id', $vendorId)
                ->when($hotelId, function ($q) use ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                })
                ->where('name', $groupName)
                ->first();

            if (!$group) {
                $group = new RestaurantGroup();
                $group->vendor_id = $vendorId;
                if (\Illuminate\Support\Facades\Schema::hasColumn($group->getTable(), 'owner_id')) {
                    $group->owner_id = $vendorId;
                }
                if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($group->getTable(), 'hotel_id')) { 
                    $group->hotel_id = $hotelId; 
                }
                $group->name = $groupName;
                $group->is_active = 1;
                $group->save();
            }

            $exists = RestaurantItem::where('vendor_id', $vendorId)
                ->when($hotelId, function ($q) use ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                })
                ->where('name', $itemName)
                ->where('category_id', $category->id)
                ->where('group_id', $group->id)
                ->exists();

            $predefinedItems = RestaurantDataService::getItems();
            $itemPrice = 0;
            if (isset($predefinedItems[$categoryName][$groupName][$itemName])) {
                $itemPrice = $predefinedItems[$categoryName][$groupName][$itemName];
            }

            if (!$exists) {
                $item = new RestaurantItem();
                $item->vendor_id = $vendorId;
                if (\Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'owner_id')) {
                    $item->owner_id = $vendorId;
                }
                if ($hotelId && \Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'hotel_id')) { 
                    $item->hotel_id = $hotelId; 
                }
                $item->name = $itemName;
                $item->category_id = $category->id;
                $item->group_id = $group->id;
                $item->price = $itemPrice;
                $item->is_active = 1;
                $item->save();
                $count++;
            }
        }

        $notify[] = ['success', "$count items generated successfully."];
        return back()->withNotify($notify);
    }


    public function save(Request $request, $id = 0)
    {
        $hasVariants = $request->has('has_variants');

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:restaurant_categories,id',
            'group_id' => 'required|exists:restaurant_groups,id',
            'price' => $hasVariants ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'variants' => 'nullable|array',
            'variants.*' => 'in:Half,Full,Plate,Item,Butter,Plain',
            'variant_prices' => 'nullable|array',
            'variant_prices.*' => 'nullable|numeric|min:0',
        ]);

        $item = $id ? RestaurantItem::findOrFail($id) : new RestaurantItem();
        if (!$id) {
            $item->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'owner_id')) {
                $item->owner_id = getOwnerParentId();
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'hotel_id')) { $item->hotel_id = getCurrentHotelId(); }
        }
        $item->name = $request->name;
        $item->category_id = $request->category_id;
        $item->group_id = $request->group_id;
        
        if (\Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'has_variants')) {
            $item->has_variants = $hasVariants ? 1 : 0;
        }

        if ($hasVariants) {
            $item->price = 0;
        } else {
            $item->price = $request->price;
        }
        
        $item->save();

        if ($hasVariants) {
            $selected = collect($request->input('variants', []))->unique()->values()->all();
            $allowed = ['Half', 'Full', 'Plate', 'Item', 'Butter', 'Plain'];

            if (!$selected) {
                // Default mapping if no selection provided
                $categoryName = RestaurantCategory::find($item->category_id)?->name;
                if ($categoryName === 'Main Course') {
                    $selected = ['Half', 'Full'];
                } elseif ($categoryName === 'Breads') {
                    $selected = ['Plain', 'Butter'];
                } elseif ($categoryName === 'Appetizers') {
                    $selected = ['Plate'];
                } else {
                    $selected = ['Item'];
                }
            }

            $selected = array_values(array_intersect($selected, $allowed));
            $inputPrices = $request->input('variant_prices', []);

            if ($selected) {
                // Remove variants not in selection or not allowed
                \App\Models\Restaurant\RestaurantItemVariant::currentOwner('item')
                    ->where('item_id', $item->id)
                    ->whereNotIn('name', $selected)
                    ->delete();

                foreach ($selected as $name) {
                    $price = isset($inputPrices[$name]) && $inputPrices[$name] !== ''
                        ? (int) round((float) $inputPrices[$name])
                        : 0;
                    if ($price < 0) { $price = 0; }

                    \App\Models\Restaurant\RestaurantItemVariant::updateOrCreate([
                        'item_id' => $item->id,
                        'name' => $name,
                        'owner_id' => getOwnerParentId(),
                    ], [
                        'price' => $price,
                        'is_active' => 1,
                    ]);
                }
            }
        } else {
            // Remove all variants if has_variants is false
            \App\Models\Restaurant\RestaurantItemVariant::currentOwner('item')
                ->where('item_id', $item->id)
                ->delete();
        }

        $notify[] = ['success', 'Item has been saved.'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $item = RestaurantItem::currentOwner()->findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $item = RestaurantItem::currentOwner()->findOrFail($id);
        $item->delete();

        $notify[] = ['success', 'Item has been deleted.'];
        return back()->withNotify($notify);
    }
}
