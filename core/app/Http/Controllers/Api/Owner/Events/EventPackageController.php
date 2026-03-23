<?php

namespace App\Http\Controllers\Api\Owner\Events;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventPackage;
use App\Models\EventVenue;

class EventPackageController extends Controller
{
    public function index()
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $packages = EventPackage::where('owner_id', $owner_id)->with('venue')->latest()->get();
        return responseSuccess('Event packages fetched successfully', [
            'packages' => $packages
        ]);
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

        return responseSuccess('event_package_added', ['Event package added successfully'], [
            'package' => $package
        ]);
    }

    public function show($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $package = EventPackage::where('owner_id', $owner_id)->with('venue')->find($id);
        
        if (!$package) {
            return responseError('Package not found');
        }

        return responseSuccess('Event package fetched successfully', [
            'package' => $package
        ]);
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
        $package = EventPackage::where('owner_id', $owner_id)->find($id);

        if (!$package) {
            return responseError('validation_error', ['Package not found']);
        }

        $package->venue_id = $request->venue_id;
        $package->name = $request->name;
        $package->price = $request->price;
        $package->duration_hours = $request->duration_hours;
        $package->includes_catering = $request->has('includes_catering') ? 1 : 0;
        $package->includes_decoration = $request->has('includes_decoration') ? 1 : 0;
        $package->description = $request->description;
        $package->status = $request->status ? 1 : 0;
        $package->save();

        return responseSuccess('event_package_updated', ['Event package updated successfully'], [
            'package' => $package
        ]);
    }

    public function destroy($id)
    {
        $owner_id = getOwnerParentId() ?? auth()->user()->id;
        $package = EventPackage::where('owner_id', $owner_id)->find($id);

        if (!$package) {
            return responseError('validation_error', ['Package not found']);
        }

        $package->delete();
        return responseSuccess('event_package_deleted', ['Event package deleted successfully']);
    }
}
