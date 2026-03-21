<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RestaurantItemController extends Controller
{
    public function index()
    {
        $items = RestaurantItem::currentOwner()->with(['category', 'group'])->latest()->paginate(getPaginate());
        return responseSuccess('items_fetched', ['Items fetched successfully'], [
            'items' => $items
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:restaurant_categories,id',
            'group_id' => 'nullable|exists:restaurant_groups,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'is_veg' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        $item = new RestaurantItem();
        $item->vendor_id = getOwnerParentId();
        if (\Illuminate\Support\Facades\Schema::hasColumn($item->getTable(), 'hotel_id')) {
            $item->hotel_id = getCurrentHotelId();
        }
        $item->category_id = $request->category_id;
        $item->group_id = $request->group_id;
        $item->name = $request->name;
        $item->price = $request->price;
        $item->description = $request->description;
        $item->is_veg = $request->is_veg;
        $item->is_active = 1;

        if ($request->hasFile('image')) {
            try {
                $item->image = fileUploader($request->image, getFilePath('restaurantItem'), getFileSize('restaurantItem'));
            } catch (\Exception $exp) {
                return responseError('image_upload_failed', ['Could not upload the image.']);
            }
        }

        $item->save();

        return responseSuccess('item_created', ['Item created successfully'], [
            'item' => $item
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = RestaurantItem::currentOwner()->find($id);
        if (!$item) {
            return responseError('item_not_found', ['Item not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:restaurant_categories,id',
            'group_id' => 'nullable|exists:restaurant_groups,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'is_veg' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        $item->category_id = $request->category_id;
        $item->group_id = $request->group_id;
        $item->name = $request->name;
        $item->price = $request->price;
        $item->description = $request->description;
        $item->is_veg = $request->is_veg;

        if ($request->hasFile('image')) {
            try {
                $path = getFilePath('restaurantItem');
                $old = $item->image;
                $item->image = fileUploader($request->image, $path, getFileSize('restaurantItem'), $old);
            } catch (\Exception $exp) {
                return responseError('image_upload_failed', ['Could not upload the image.']);
            }
        }

        $item->save();

        return responseSuccess('item_updated', ['Item updated successfully'], [
            'item' => $item
        ]);
    }

    public function toggleStatus($id)
    {
        $item = RestaurantItem::currentOwner()->find($id);
        if (!$item) {
            return responseError('item_not_found', ['Item not found'], 404);
        }

        $item->is_active = !$item->is_active;
        $item->save();

        return responseSuccess('status_updated', ['Status updated successfully'], [
            'item' => $item
        ]);
    }

    public function destroy($id)
    {
        $item = RestaurantItem::currentOwner()->find($id);
        if (!$item) {
            return responseError('item_not_found', ['Item not found'], 404);
        }

        if ($item->image) {
            fileManager()->removeFile(getFilePath('restaurantItem') . '/' . $item->image);
        }
        
        $item->delete();

        return responseSuccess('item_deleted', ['Item deleted successfully']);
    }
}
