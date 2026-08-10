<?php

namespace App\Http\Controllers\Api\Owner\Restaurant;

use App\Http\Controllers\Controller;

use App\Models\Restaurant\RestaurantArea;
use App\Services\RestaurantDataService;
use Illuminate\Http\Request;

class RestaurantAreaController extends Controller
{
    public function index()
    {
        
        
        $areas = RestaurantArea::currentOwner()->latest()->paginate(getPaginate());
        $predefinedAreas = RestaurantDataService::getAreas();
        return responseSuccess('success', ['Data fetched successfully'], ['areas' => $areas, 'predefinedAreas' => $predefinedAreas]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'areas' => 'required|array',
            'areas.*' => 'required|string|max:255',
        ]);

        $vendorId = getOwnerParentId();
        $hotelId = getCurrentHotelId();
        $count = 0;

        foreach ($request->areas as $areaName) {
            $exists = RestaurantArea::where('vendor_id', $vendorId)
                ->when($hotelId, function ($q) use ($hotelId) {
                    $q->where('hotel_id', $hotelId);
                })
                ->where('name', $areaName)
                ->exists();

            if (!$exists) {
                $area = new RestaurantArea();
                $area->vendor_id = $vendorId;
                if (\Illuminate\Support\Facades\Schema::hasColumn($area->getTable(), 'owner_id')) {
                    $area->owner_id = $vendorId;
                }
                if ($hotelId) {
                    $area->hotel_id = $hotelId;
                }
                $area->name = $areaName;
                $area->is_active = 1;
                $area->save();
                $count++;
            }
        }

        return responseSuccess('success', ["$count areas generated successfully."]);
    }

    public function save(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_areas,name,' . $id,
        ]);

        $area = $id ? RestaurantArea::findOrFail($id) : new RestaurantArea();
        if (!$id) {
            $area->vendor_id = getOwnerParentId();
            if (\Illuminate\Support\Facades\Schema::hasColumn($area->getTable(), 'hotel_id')) { $area->hotel_id = getCurrentHotelId(); }
        }
        $area->name = $request->name;
        $area->save();

        return responseSuccess('success', ['Area has been saved.']);
    }

    public function status(Request $request, $id)
    {
        $area = RestaurantArea::currentOwner()->findOrFail($id);
        $area->is_active = !$area->is_active;
        $area->save();

        return responseSuccess('success', ['Status has been updated.']);
    }

    public function delete($id)
    {
        $area = RestaurantArea::currentOwner()->findOrFail($id);
        $area->delete();

        return responseSuccess('success', ['Area has been deleted.']);
    }
}
