<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantFoodGroup;
use Illuminate\Http\Request;

class RestaurantFoodGroupController extends Controller
{
    public function index()
    {
        $pageTitle = 'Food Groups';
        $emptyMessage = 'No food groups found.';
        $groups = RestaurantFoodGroup::latest()->paginate(getPaginate());
        return view('owner.restaurant.food-group.index', compact('pageTitle', 'emptyMessage', 'groups'));
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_food_groups,name,' . $id,
        ]);

        $group = $id ? RestaurantFoodGroup::findOrFail($id) : new RestaurantFoodGroup();
        $group->name = $request->name;
        $group->save();

        $notify[] = ['success', 'Food group has been saved.'];
        return back()->withNotify($notify);
    }

    public function status(Request $request, $id)
    {
        $group = RestaurantFoodGroup::findOrFail($id);
        $group->is_active = !$group->is_active;
        $group->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }
}
