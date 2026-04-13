<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantItemVariant;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantGroup;
use App\Services\RestaurantDataService;
use Illuminate\Http\Request;

class RestaurantItemVariantController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Restaurant Item Variants';
        $emptyMessage = 'No variants found.';
        $allowed = RestaurantDataService::getVariants();
        
        $query = RestaurantItemVariant::currentOwner('item')
                    ->whereIn('name', $allowed)
                    ->with('item.category', 'item.group');

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhereHas('item', function($itemQ) use ($search) {
                      $itemQ->where('name', 'like', "%$search%");
                  });
            });
        }

        if ($request->category_id) {
            $query->whereHas('item', function($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->group_id) {
            $query->whereHas('item', function($q) use ($request) {
                $q->where('group_id', $request->group_id);
            });
        }

        if ($request->item_id) {
            $query->where('item_id', $request->item_id);
        }

        $variants = $query->latest()->paginate(getPaginate());
        $general = gs();
        $items = RestaurantItem::currentOwner()->orderBy('name')->get();
        $categories = RestaurantCategory::currentOwner()->orderBy('name')->get();
        $groups = RestaurantGroup::currentOwner()->orderBy('name')->get();
        return view('owner.restaurant.variant.index', compact('pageTitle', 'emptyMessage', 'variants', 'general', 'items', 'allowed', 'categories', 'groups'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'variants' => 'required|array',
            'variants.*' => 'required|string',
            'categories' => 'nullable|array',
            'groups' => 'nullable|array',
        ]);

        $vendorId = getOwnerParentId();
        $hotelId = getCurrentHotelId();

        $itemsQuery = RestaurantItem::where('vendor_id', $vendorId)
             ->when($hotelId, function ($q) use ($hotelId) {
                 $q->where('hotel_id', $hotelId);
             });

        if ($request->categories) {
            $itemsQuery->whereIn('category_id', $request->categories);
        }
        if ($request->groups) {
             $itemsQuery->whereIn('group_id', $request->groups);
        }
        
        // If no filter selected, apply to all items?
        // To be safe, if no categories/groups selected, we should probably verify if user intended "All".
        // But for now, let's assume if no filter, it applies to all.
        
        $items = $itemsQuery->get(['id', 'price']);
        $count = 0;
        
        $insertData = [];
        $timestamp = now();
        $ownerId = getOwnerParentId();
        
        // Optimize: Fetch existing variants for these items in one go to avoid N+1 queries
        $existingVariants = RestaurantItemVariant::whereIn('item_id', $items->pluck('id'))
            ->whereIn('name', $request->variants)
            ->select('item_id', 'name')
            ->get()
            ->groupBy('item_id')
            ->map(function ($group) {
                return $group->pluck('name')->toArray();
            });

        foreach ($items as $item) {
             foreach ($request->variants as $variantName) {
                 // Check if this specific variant already exists for this item
                 $itemVariants = $existingVariants->get($item->id, []);
                 
                 if (!in_array($variantName, $itemVariants)) {
                     $insertData[] = [
                         'item_id' => $item->id,
                         'name' => $variantName,
                         'price' => $item->price, 
                         'owner_id' => $ownerId,
                         'is_active' => 1,
                         'created_at' => $timestamp,
                         'updated_at' => $timestamp,
                     ];
                     $count++;
                 }
             }
             
             // Batch insert every 500 records to prevent memory issues
             if (count($insertData) >= 500) {
                 RestaurantItemVariant::insert($insertData);
                 $insertData = [];
             }
        }
        
        // Insert remaining
        if (count($insertData) > 0) {
            RestaurantItemVariant::insert($insertData);
        }

        $notify[] = ['success', "$count variants generated successfully."];
        return back()->withNotify($notify);
    }


    public function save(Request $request, $id = 0)
    {
        $allowed = implode(',', RestaurantDataService::getVariants());
        $request->validate([
            'item_id' => 'required|exists:restaurant_items,id',
            'name' => 'required|string|in:' . $allowed,
            'price' => 'required|numeric|min:0',
        ]);

        $variant = $id ? RestaurantItemVariant::findOrFail($id) : new RestaurantItemVariant();
        $variant->item_id = $request->item_id;
        $variant->name = $request->name;
        $variant->price = $request->price;
        if (!$id) {
            $variant->owner_id = getOwnerParentId();
        }
        $variant->save();

        $notify[] = ['success', 'Variant has been saved.'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $variant = RestaurantItemVariant::currentOwner('item')->findOrFail($id);
        $variant->is_active = !$variant->is_active;
        $variant->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $variant = RestaurantItemVariant::currentOwner('item')->findOrFail($id);
        $variant->delete();

        $notify[] = ['success', 'Variant has been deleted.'];
        return back()->withNotify($notify);
    }
}
