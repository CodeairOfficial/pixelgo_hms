<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventVenue;

class EventVenueController extends Controller
{
    public function index()
    {
        $pageTitle = 'Event Venues (Banquet & Lawn)';
        $owner_id = getOwnerParentId() ?? authOwner()->id;
        $venues = EventVenue::where('owner_id', $owner_id)->latest()->paginate(getPaginate());
        return view('owner.events.venues.index', compact('pageTitle', 'venues'));
    }

    public function create()
    {
        $pageTitle = 'Add New Event Venue';
        return view('owner.events.venues.create', compact('pageTitle'));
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
        $venue->owner_id = getOwnerParentId() ?? authOwner()->id;
        $venue->name = $request->name;
        $venue->type = $request->type;
        $venue->capacity = $request->capacity;
        $venue->hourly_rate = $request->hourly_rate ?? 0;
        $venue->daily_rate = $request->daily_rate ?? 0;
        $venue->description = $request->description;
        $venue->amenities = $request->amenities ? json_encode($request->amenities) : json_encode([]);
        $venue->status = $request->status ? 1 : 0;
        $venue->save();

        $notify[] = ['success', 'Event venue added successfully.'];
        return redirect()->route('owner.features.events.venues.index')->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Event Venue';
        $owner_id = getOwnerParentId() ?? authOwner()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->findOrFail($id);
        return view('owner.events.venues.edit', compact('pageTitle', 'venue'));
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

        $owner_id = getOwnerParentId() ?? authOwner()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->findOrFail($id);
        $venue->name = $request->name;
        $venue->type = $request->type;
        $venue->capacity = $request->capacity;
        $venue->hourly_rate = $request->hourly_rate ?? 0;
        $venue->daily_rate = $request->daily_rate ?? 0;
        $venue->description = $request->description;
        $venue->amenities = $request->amenities ? json_encode($request->amenities) : json_encode([]);
        $venue->status = $request->status ? 1 : 0;
        $venue->save();

        $notify[] = ['success', 'Event venue updated successfully.'];
        return redirect()->route('owner.features.events.venues.index')->withNotify($notify);
    }
}
