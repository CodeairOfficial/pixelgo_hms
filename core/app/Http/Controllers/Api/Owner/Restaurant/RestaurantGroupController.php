<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantGroup;
use App\Services\RestaurantDataService;
use Illuminate\Http\Request;

class RestaurantGroupController extends Controller
{
    public function index()
    {
        
        
        $groups = RestaurantGroup::currentOwner()->latest()->paginate(getPaginate());
        $predefinedGroups = RestaurantDataService::getGroups();
        return responseSuccess('success', ['Data fetched successfully'], ['groups' => $groups, 'predefinedGroups' => $predefinedGroups]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'groups' => 'required|array',
            'groups.*' => 'required|string|max:255',
        ]);

        $vendorId = getOwnerParentId();
        $hotelId = getCurrentHotelId();
        $count = 0;

        foreach ($request->groups as $groupName) {
            $exists = RestaurantGroup::where('vendor_id', $vendorId)
                ->when($hotelId, function ($q) use ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                })
                ->where('name', $groupName)
                ->exists();

            if (!$exists) {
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
                $count++;
            }
        }

        return responseSuccess('success', ["$count groups generated successfully."]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_groups,name,' . $id,
        ]);

        $group = $id ? RestaurantGroup::findOrFail($id) : new RestaurantGroup();
        if (!$id) {
            $group->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($group->getTable(), 'hotel_id')) { $group->hotel_id = getCurrentHotelId(); }
        }
        $group->name = $request->name;
        $group->save();

        return responseSuccess('success', ['Group has been saved.']);
    }

    public function status($id)
    {
        $group = RestaurantGroup::currentOwner()->findOrFail($id);
        $group->is_active = !$group->is_active;
        $group->save();

        return responseSuccess('success', ['Status has been updated.']);
    }

    public function delete($id)
    {
        $group = RestaurantGroup::currentOwner()->findOrFail($id);
        $group->delete();

        return responseSuccess('success', ['Group has been deleted.']);
    }
}
