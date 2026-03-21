<?php

namespace App\Http\Controllers\Owner\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\RestaurantGroup;
use App\Services\RestaurantDataService;
use Illuminate\Http\Request;

class RestaurantGroupController extends Controller
{
    public function index()
    {
        $pageTitle = 'Restaurant Groups';
        $emptyMessage = 'No groups found.';
        $groups = RestaurantGroup::currentOwner()->latest()->paginate(getPaginate());
        $predefinedGroups = RestaurantDataService::getGroups();
        return view('owner.restaurant.group.index', compact('pageTitle', 'emptyMessage', 'groups', 'predefinedGroups'));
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

        $notify[] = ['success', "$count groups generated successfully."];
        return back()->withNotify($notify);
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

        $notify[] = ['success', 'Group has been saved.'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $group = RestaurantGroup::currentOwner()->findOrFail($id);
        $group->is_active = !$group->is_active;
        $group->save();

        $notify[] = ['success', 'Status has been updated.'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $group = RestaurantGroup::currentOwner()->findOrFail($id);
        $group->delete();

        $notify[] = ['success', 'Group has been deleted.'];
        return back()->withNotify($notify);
    }
}
