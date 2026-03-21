<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelManageController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        $hotels = $owner->hotels()->with('setting')->orderBy('id', 'desc')->get();

        return responseSuccess('hotels_data', ['Hotels fetched'], [
            'hotels' => $hotels
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'city_id'  => 'nullable|integer',
        ]);

        $owner = auth()->user();

        $hotel = new Hotel();
        $hotel->owner_id = $owner->id;
        $hotel->name     = $request->name;
        $hotel->slug     = \Str::slug($request->name);
        $hotel->city_id  = $request->city_id ?? 0;
        $hotel->status   = 1;
        $hotel->save();

        return responseSuccess('hotel_created', ['Hotel created successfully'], [
            'hotel' => $hotel
        ]);
    }

    public function show($id)
    {
        $owner = auth()->user();
        $hotel = $owner->hotels()->where('id', $id)->with(['setting', 'roomTypes', 'rooms'])->first();

        if (!$hotel) {
            return responseError('hotel_not_found', ['Hotel not found'], 404);
        }

        return responseSuccess('hotel_details', ['Hotel details fetched'], [
            'hotel' => $hotel
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
        ]);

        $owner = auth()->user();
        $hotel = $owner->hotels()->where('id', $id)->first();

        if (!$hotel) {
            return responseError('hotel_not_found', ['Hotel not found'], 404);
        }

        $hotel->name    = $request->name;
        $hotel->slug    = \Str::slug($request->name);
        $hotel->city_id = $request->city_id ?? $hotel->city_id;
        $hotel->save();

        return responseSuccess('hotel_updated', ['Hotel updated successfully'], [
            'hotel' => $hotel
        ]);
    }

    public function toggleActive($id)
    {
        $owner = auth()->user();
        $hotel = $owner->hotels()->where('id', $id)->first();

        if (!$hotel) {
            return responseError('hotel_not_found', ['Hotel not found'], 404);
        }

        $hotel->status = $hotel->status ? 0 : 1;
        $hotel->save();

        return responseSuccess('hotel_toggled', ['Hotel status updated'], ['hotel' => $hotel]);
    }

    public function setDefault($id)
    {
        $owner = auth()->user();

        // Remove default from all
        $owner->hotels()->update(['is_default' => 0]);

        $hotel = $owner->hotels()->where('id', $id)->first();

        if (!$hotel) {
            return responseError('hotel_not_found', ['Hotel not found'], 404);
        }

        $hotel->is_default = 1;
        $hotel->save();

        return responseSuccess('hotel_default_set', ['Default hotel set'], ['hotel' => $hotel]);
    }

    public function destroy($id)
    {
        $owner = auth()->user();
        $hotel = $owner->hotels()->where('id', $id)->first();

        if (!$hotel) {
            return responseError('hotel_not_found', ['Hotel not found'], 404);
        }

        if ($hotel->is_default) {
            return responseError('cannot_delete_default', ['Cannot delete default hotel']);
        }

        $hotel->delete();

        return responseSuccess('hotel_deleted', ['Hotel deleted successfully']);
    }

    public function switchHotel($id)
    {
        $owner = auth()->user();
        $hotel = $owner->hotels()->where('id', $id)->first();

        if (!$hotel) {
            return responseError('hotel_not_found', ['Hotel not found'], 404);
        }

        // Set as current active hotel in session/preference
        $owner->hotels()->update(['is_default' => 0]);
        $hotel->is_default = 1;
        $hotel->save();

        return responseSuccess('hotel_switched', ['Switched to hotel: ' . $hotel->name], [
            'hotel' => $hotel
        ]);
    }
}
