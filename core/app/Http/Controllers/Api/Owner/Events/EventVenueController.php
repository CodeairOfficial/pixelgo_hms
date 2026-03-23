<?php

namespace App\Http\Controllers\Api\Owner\Events;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventVenue;

class EventVenueController extends Controller
{
    public function index()
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venues = EventVenue::where('owner_id', $owner_id)->latest()->get();
        return responseSuccess('Event venues fetched successfully', [
            'venues' => $venues
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:banquet,lawn,meeting_room',
            'capacity' => 'required|integer|min:1',
            'hourly_rate' => 'nullable|numeric|min:0',
            'daily_rate' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'amenities' => 'nullable|array'
        ]);

        $venue = new EventVenue();
        $venue->owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue->name = $request->name;
        $venue->type = $request->type;
        $venue->capacity = $request->capacity;
        $venue->hourly_rate = $request->hourly_rate ?? 0;
        $venue->daily_rate = $request->daily_rate ?? 0;
        $venue->description = $request->description;
        $venue->amenities = $request->amenities ? json_encode($request->amenities) : json_encode([]);
        $venue->status = $request->status ? 1 : 0;
        $venue->save();

        return responseSuccess('event_venue_added', ['Event venue added successfully'], [
            'venue' => $venue
        ]);
    }

    public function show($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->find($id);
        
        if (!$venue) {
            return responseError('validation_error', ['Venue not found']);
        }

        return responseSuccess('event_venue_data', ['Event venue fetched successfully'], [
            'venue' => $venue
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:banquet,lawn,meeting_room',
            'capacity' => 'required|integer|min:1',
            'hourly_rate' => 'nullable|numeric|min:0',
            'daily_rate' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'amenities' => 'nullable|array'
        ]);

        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->find($id);

        if (!$venue) {
            return responseError('validation_error', ['Venue not found']);
        }

        $venue->name = $request->name;
        $venue->type = $request->type;
        $venue->capacity = $request->capacity;
        $venue->hourly_rate = $request->hourly_rate ?? 0;
        $venue->daily_rate = $request->daily_rate ?? 0;
        $venue->description = $request->description;
        $venue->amenities = $request->amenities ? json_encode($request->amenities) : json_encode([]);
        $venue->status = $request->status ? 1 : 0;
        $venue->save();

        return responseSuccess('event_venue_updated', ['Event venue updated successfully'], [
            'venue' => $venue
        ]);
    }

    public function destroy($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->find($id);

        if (!$venue) {
            return responseError('validation_error', ['Venue not found']);
        }

        $venue->delete();
        return responseSuccess('event_venue_deleted', ['Event venue deleted successfully']);
    }
}
