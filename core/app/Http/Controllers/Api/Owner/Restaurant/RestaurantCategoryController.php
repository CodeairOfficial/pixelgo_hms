<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RestaurantCategoryController extends Controller
{
    public function index()
    {
        $categories = RestaurantCategory::currentOwner()->latest()->paginate(getPaginate());
        return responseSuccess('categories_fetched', ['Categories fetched successfully'], [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        $category = new RestaurantCategory();
        $category->vendor_id = getOwnerParentId();
        if (\Illuminate\Support\Facades\Schema::hasColumn($category->getTable(), 'hotel_id')) {
            $category->hotel_id = getCurrentHotelId();
        }
        $category->name = $request->name;
        $category->is_active = 1;
        
        if ($request->hasFile('image')) {
            try {
                $category->image = fileUploader($request->image, getFilePath('restaurantCategory'), getFileSize('restaurantCategory'));
            } catch (\Exception $exp) {
                return responseError('image_upload_failed', ['Could not upload the image.']);
            }
        }

        $category->save();

        return responseSuccess('category_created', ['Category created successfully'], [
            'category' => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = RestaurantCategory::currentOwner()->find($id);
        if (!$category) {
            return responseError('category_not_found', ['Category not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors()->all());
        }

        $category->name = $request->name;

        if ($request->hasFile('image')) {
            try {
                $path = getFilePath('restaurantCategory');
                $old = $category->image;
                $category->image = fileUploader($request->image, $path, getFileSize('restaurantCategory'), $old);
            } catch (\Exception $exp) {
                return responseError('image_upload_failed', ['Could not upload the image.']);
            }
        }

        $category->save();

        return responseSuccess('category_updated', ['Category updated successfully'], [
            'category' => $category
        ]);
    }

    public function toggleStatus($id)
    {
        $category = RestaurantCategory::currentOwner()->find($id);
        if (!$category) {
            return responseError('category_not_found', ['Category not found'], 404);
        }

        $category->is_active = !$category->is_active;
        $category->save();

        return responseSuccess('status_updated', ['Status updated successfully'], [
            'category' => $category
        ]);
    }

    public function destroy($id)
    {
        $category = RestaurantCategory::currentOwner()->find($id);
        if (!$category) {
            return responseError('category_not_found', ['Category not found'], 404);
        }

        if ($category->image) {
            fileManager()->removeFile(getFilePath('restaurantCategory') . '/' . $category->image);
        }
        
        $category->delete();

        return responseSuccess('category_deleted', ['Category deleted successfully']);
    }
}
