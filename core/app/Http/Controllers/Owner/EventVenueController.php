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
        // Real event_venues columns only: id, owner_id, outlet_id,
        // hotel_id, name, capacity, hourly_price, daily_price, status.
        // The old code validated/assigned type, hourly_rate, daily_rate,
        // description and amenities — none of those columns exist, so
        // every create died with a QueryException.
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'hourly_price' => 'nullable|numeric|min:0',
            'daily_price' => 'nullable|numeric|min:0',
        ]);

        $venue = new EventVenue();
        $venue->owner_id = getOwnerParentId() ?? authOwner()->id;
        $venue->name = $request->name;
        $venue->capacity = $request->capacity;
        $venue->hourly_price = $request->hourly_price ?? 0;
        $venue->daily_price = $request->daily_price ?? 0;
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
            'capacity' => 'required|integer|min:1',
            'hourly_price' => 'nullable|numeric|min:0',
            'daily_price' => 'nullable|numeric|min:0',
        ]);

        $owner_id = getOwnerParentId() ?? authOwner()->id;
        $venue = EventVenue::where('owner_id', $owner_id)->findOrFail($id);
        $venue->name = $request->name;
        $venue->capacity = $request->capacity;
        $venue->hourly_price = $request->hourly_price ?? 0;
        $venue->daily_price = $request->daily_price ?? 0;
        $venue->status = $request->status ? 1 : 0;
        $venue->save();

        $notify[] = ['success', 'Event venue updated successfully.'];
        return redirect()->route('owner.features.events.venues.index')->withNotify($notify);
    }
}
