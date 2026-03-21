<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function all()
    {
        $pageTitle = 'All Locations';
        $countries = Country::orderBy('name')->with('cities')->get();
        $locations = Location::searchable(['name', 'city:name', 'city.country:name'])->latest()->with('city.country')->paginate(getPaginate());

        return view('admin.locations', compact('pageTitle', 'countries', 'locations'));
    }

    public function add(Request $request, $id = 0)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'name' => 'required',
            'is_popular' => 'nullable|in:on',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'formatted_address' => 'nullable|string|max:500',
            'place_id' => 'nullable|string|max:255'
        ]);

        if ($id) {
            $location = Location::findOrFail($id);
            $message = 'Location updated successfully';
        } else {
            $location = new Location;
            $message = 'Location added successfully';
        }

        $location->city_id = $request->city_id;
        $location->name = $request->name;
        $location->is_popular = $request->is_popular ? 1 : 0;
        
        // Handle Google Maps data
        if ($request->latitude && $request->longitude) {
            $location->latitude = $request->latitude;
            $location->longitude = $request->longitude;
            $location->formatted_address = $request->formatted_address;
            $location->place_id = $request->place_id;
        } elseif ($id) {
            // Clear Google Maps data if not provided for updates
            $location->latitude = null;
            $location->longitude = null;
            $location->formatted_address = null;
            $location->place_id = null;
        }
        
        $location->save();

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }
}
