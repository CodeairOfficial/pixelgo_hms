<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;

use App\Models\Restaurant\RestaurantCategory;
use App\Services\RestaurantDataService;
use Illuminate\Http\Request;

class RestaurantCategoryController extends Controller
{
    public function index()
    {
        $pageTitle = 'Restaurant Categories';
        $emptyMessage = 'No categories found.';
        $categories = RestaurantCategory::currentOwner()->latest()->paginate(getPaginate());
        $predefinedCategories = RestaurantDataService::getCategories();
        return view('owner.restaurant.category.index', compact('pageTitle', 'emptyMessage', 'categories', 'predefinedCategories'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'categories' => 'required|array',
            'categories.*' => 'required|string|max:255',
        ]);

        $vendorId = getOwnerParentId();
        $hotelId = getCurrentHotelId();
        $count = 0;

        foreach ($request->categories as $categoryName) {
            $exists = RestaurantCategory::where('vendor_id', $vendorId)
                ->when($hotelId, function ($q) use ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                })
                ->where('name', $categoryName)
                ->exists();

            if (!$exists) {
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
                $count++;
            }
        }

        $notify[] = ['success', "$count categories generated successfully."];
        return back()->withNotify($notify);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_categories,name,' . $id,
        ]);

        $category = $id ? RestaurantCategory::findOrFail($id) : new RestaurantCategory();
        if (!$id) {
            $category->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($category->getTable(), 'hotel_id')) { $category->hotel_id = getCurrentHotelId(); }
        }
        $category->name = $request->name;
        $category->save();

        $notify[] = ['success', 'Category has been saved.'];
        return back()->withNotify($notify);
    }

    public function status(Request $request, $id)
    {
        $category = RestaurantCategory::currentOwner()->findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $category = RestaurantCategory::currentOwner()->findOrFail($id);
        $category->delete();

        $notify[] = ['success', 'Category has been deleted.'];
        return back()->withNotify($notify);
    }
}
