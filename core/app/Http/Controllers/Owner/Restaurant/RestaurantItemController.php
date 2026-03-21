<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantGroup;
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
