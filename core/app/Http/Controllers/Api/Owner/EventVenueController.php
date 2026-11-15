<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventVenue;

class EventVenueController extends Controller
{
    public function index()
    {
        
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venues = EventVenue::where('owner_id', $owner_id)->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['venues' => $venues]);
    }

    public function create()
    {
        
        return responseSuccess('success', ['Data fetched successfully'], []);
    }

    public function store(Request $request)
    {
        // Real event_venues columns only: id, owner_id, outlet_id,
        // hotel_id, name, capacity, hourly_price, daily_price, status.
        // (Mirrors the web EventVenueController fix, fded8f0f3.)
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'hourly_price' => 'nullable|numeric|min:0',
            'daily_price' => 'nullable|numeric|min:0',
        ]);

        $venue = new EventVenue();
        $venue->owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue->name = $request->name;
        $venue->capacity = $request->capacity;
        $venue->hourly_price = $request->hourly_price ?? 0;
        $venue->daily_price = $request->daily_price ?? 0;
        $venue->status = $request->status ? 1 : 0;
        $venue->save();

        return responseSuccess('success', ['Event venue added successfully.']);
    }

    public function edit($id)
    {
        
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->findOrFail($id);
        return responseSuccess('success', ['Data fetched successfully'], ['venue' => $venue]);
    }

    public function update(Request $request, $id)
    {
        // Real event_venues columns only (see store()).
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'hourly_price' => 'nullable|numeric|min:0',
            'daily_price' => 'nullable|numeric|min:0',
        ]);

        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->findOrFail($id);
        $venue->name = $request->name;
        $venue->capacity = $request->capacity;
        $venue->hourly_price = $request->hourly_price ?? 0;
        $venue->daily_price = $request->daily_price ?? 0;
        $venue->status = $request->status ? 1 : 0;
        $venue->save();

        return responseSuccess('success', ['Event venue updated successfully.']);
    }

    public function destroy($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->find($id);
        if (!$venue) {
            return responseError('validation_error', ['Venue not found']);
        }
        $venue->delete();
        return responseSuccess('success', ['Event venue deleted successfully']);
    }
}
