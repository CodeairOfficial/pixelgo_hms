<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventPackage;
use App\Models\EventVenue;

class EventPackageController extends Controller
{
    public function index()
    {
        
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $packages = EventPackage::where('owner_id', $owner_id)->with('venue')->latest()->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['packages' => $packages]);
    }

    public function create()
    {
        
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $venues = EventVenue::where('owner_id', $owner_id)->where('status', 1)->get();
        return responseSuccess('success', ['Data fetched successfully'], ['venues' => $venues]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'venue_id' => 'required|exists:event_venues,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_hours' => 'nullable|integer|min:1',
            'includes_catering' => 'boolean',
            'includes_decoration' => 'boolean',
            'description' => 'nullable|string'
        ]);

        $package = new EventPackage();
        $package->owner_id = getOwnerParentId() ?? auth()->user()->id;
        $package->venue_id = $request->venue_id;
        $package->name = $request->name;
        $package->price = $request->price;
        $package->duration_hours = $request->duration_hours;
        $package->includes_catering = $request->has('includes_catering') ? 1 : 0;
        $package->includes_decoration = $request->has('includes_decoration') ? 1 : 0;
        $package->description = $request->description;
        $package->status = $request->status ? 1 : 0;
        $package->save();

        return responseSuccess('success', ['Event package added successfully.']);
        return redirect()->route('owner.features.events.packages.index')->withNotify($notify);
    }

    public function edit($id)
    {
        
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $package = EventPackage::where('owner_id', $owner_id)->findOrFail($id);
        $venues = EventVenue::where('owner_id', $owner_id)->where('status', 1)->get();
        return responseSuccess('success', ['Data fetched successfully'], ['package' => $package, 'venues' => $venues]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'venue_id' => 'required|exists:event_venues,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_hours' => 'nullable|integer|min:1',
            'includes_catering' => 'boolean',
            'includes_decoration' => 'boolean',
            'description' => 'nullable|string'
        ]);

        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $package = EventPackage::where('owner_id', $owner_id)->findOrFail($id);
        $package->venue_id = $request->venue_id;
        $package->name = $request->name;
        $package->price = $request->price;
        $package->duration_hours = $request->duration_hours;
        $package->includes_catering = $request->has('includes_catering') ? 1 : 0;
        $package->includes_decoration = $request->has('includes_decoration') ? 1 : 0;
        $package->description = $request->description;
        $package->status = $request->status ? 1 : 0;
        $package->save();

        return responseSuccess('success', ['Event package updated successfully.']);
        return redirect()->route('owner.features.events.packages.index')->withNotify($notify);
    }

    public function destroy($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $package = EventPackage::where('owner_id', $owner_id)->find($id);
        if (!$package) {
            return responseError('validation_error', ['Package not found']);
        }
        $package->delete();
        return responseSuccess('success', ['Event package deleted successfully']);
    }
}
