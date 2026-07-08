<?php

namespace App\Http\Controllers\Api\Owner\Resort;

use App\Http\Controllers\Controller;
use App\Models\ResortPackage;
use App\Models\ResortActivity;
use Illuminate\Http\Request;

class ResortPackageApiController extends Controller
{
    public function index()
    {
        $packages = ResortPackage::currentOwner()->latest()->get();

        return response()->json([
            'status' => 'success',
            'data'   => ['packages' => $packages],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'type'       => 'required|in:day_outing,overnight',
            'price'      => 'required|numeric|min:0',
            // Accept either field name — UI labels it "Duration" but the DB
            // column is named `timings`. The controller used to write to a
            // non-existent `duration` attribute, which Eloquent shipped to
            // MySQL and crashed with "Unknown column 'duration'" → 500.
            'duration'   => 'nullable|string|max:100',
            'timings'    => 'nullable|string|max:100',
            'inclusions' => 'nullable|array',
        ]);

        $package = new ResortPackage();
        $package->owner_id   = getOwnerParentId();
        // getCurrentHotelId() returns 0 when no hotel resolves — that would
        // either FK-violate or persist ghost-row hotel_id=0. The column is
        // nullable; coerce 0 to null so the package stays vendor-scoped.
        $hotelId = getCurrentHotelId();
        $package->hotel_id   = $hotelId ?: null;
        $package->name       = $request->name;
        $package->type       = $request->type;
        $package->price      = $request->price;
        $package->timings    = $request->timings ?? $request->duration;
        $package->inclusions = $request->inclusions;
        $package->status     = 1;
        $package->save();

        return response()->json(['status' => 'success', 'message' => 'Package created', 'data' => ['package' => $package]]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'type'       => 'required|in:day_outing,overnight',
            'price'      => 'required|numeric|min:0',
            'duration'   => 'nullable|string|max:100',
            'timings'    => 'nullable|string|max:100',
            'inclusions' => 'nullable|array',
        ]);

        $package = ResortPackage::currentOwner()->findOrFail($id);
        $package->name       = $request->name;
        $package->type       = $request->type;
        $package->price      = $request->price;
        $package->timings    = $request->timings ?? $request->duration;
        $package->inclusions = $request->inclusions;
        $package->save();

        return response()->json(['status' => 'success', 'message' => 'Package updated']);
    }

    public function status($id)
    {
        $package = ResortPackage::currentOwner()->findOrFail($id);
        $package->status = $package->status == 1 ? 0 : 1;
        $package->save();

        return response()->json(['status' => 'success', 'message' => 'Status updated']);
    }

    public function activities()
    {
        $activities = ResortActivity::currentOwner()->latest()->get();

        return response()->json([
            'status' => 'success',
            'data'   => ['activities' => $activities],
        ]);
    }

    public function storeActivity(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'type'  => 'required|in:free,paid',
            'price' => 'required_if:type,paid|numeric|min:0',
        ]);

        $activity = new ResortActivity();
        $activity->owner_id = getOwnerParentId();
        $activity->hotel_id = getCurrentHotelId();
        $activity->name     = $request->name;
        $activity->type     = $request->type;
        $activity->price    = $request->type == 'paid' ? $request->price : 0;
        $activity->status   = 1;
        $activity->save();

        return response()->json(['status' => 'success', 'message' => 'Activity created']);
    }

    public function activityStatus($id)
    {
        $activity = ResortActivity::currentOwner()->findOrFail($id);
        $activity->status = $activity->status == 1 ? 0 : 1;
        $activity->save();

        return response()->json(['status' => 'success', 'message' => 'Activity status updated']);
    }
}
