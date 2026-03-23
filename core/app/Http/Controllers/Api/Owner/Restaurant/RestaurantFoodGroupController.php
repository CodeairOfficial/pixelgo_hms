<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantFoodGroup;
use Illuminate\Http\Request;

class RestaurantFoodGroupController extends Controller
{
    public function index()
    {
        
        
        $groups = RestaurantFoodGroup::latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['groups' => $groups]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_food_groups,name,' . $id,
        ]);

        $group = $id ? RestaurantFoodGroup::findOrFail($id) : new RestaurantFoodGroup();
        $group->name = $request->name;
        $group->save();

        return responseSuccess('success', ['Food group has been saved.']);
    }

    public function status(Request $request, $id)
    {
        $group = RestaurantFoodGroup::findOrFail($id);
        $group->is_active = !$group->is_active;
        $group->save();

        return responseSuccess('success', ['Status has been updated.']);
    }
}
