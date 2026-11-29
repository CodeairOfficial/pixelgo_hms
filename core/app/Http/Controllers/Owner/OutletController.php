<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\OwnerBusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OutletController extends Controller
{
    public function index()
    {
        $pageTitle = 'Manage Business Outlets';
        $vendor = authOwner();
        
        $outlets = BusinessOutlet::where('owner_id', $vendor->id)
            ->orderBy('module')
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->paginate(getPaginate());
        
        $businessModels = $vendor->business_modes ?? ['hotel', 'restaurant', 'bar', 'banquet', 'resort'];
        $emptyMessage = 'No business outlets found. Create your first outlet.';
        
        return view('owner.outlets.index', compact('pageTitle', 'outlets', 'businessModels', 'emptyMessage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'module' => 'required|string|in:hotel,restaurant,bar,banquet,resort',
            'business_name' => 'nullable|string|max:255',
            'gst_number' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:40',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'state_code' => 'nullable|string|max:2',
            'vat_percent' => 'nullable|numeric|min:0|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $vendor = authOwner();
        
        // Check if this will be the default outlet for this module
        if ($request->is_default) {
            // Remove default status from other outlets of same module
            BusinessOutlet::where('owner_id', $vendor->id)
                ->where('module', $request->module)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        $outlet = new BusinessOutlet();
        $outlet->owner_id = $vendor->id;
        $outlet->name = $request->name;
        $outlet->module = $request->module;
        $outlet->business_name = $request->business_name;
        $outlet->gst_number = $request->gst_number;
        $outlet->email = $request->email;
        $outlet->phone = $request->phone;
        $outlet->address = $request->address;
        $outlet->is_active = $request->boolean('is_active');
        $outlet->is_default = $request->boolean('is_default');
        $outlet->state_code = $request->state_code;
        $outlet->vat_percent = $request->vat_percent ?? 0;
        // S25 map pin: latitude/longitude live behind migration
        // 2026_11_14_000002 (NOT run yet — the deploy package carries
        // it). Guard so the save keeps working until the columns exist.
        if (Schema::hasColumn('business_outlets', 'latitude')) {
            $outlet->latitude = $request->latitude;
        }
        if (Schema::hasColumn('business_outlets', 'longitude')) {
            $outlet->longitude = $request->longitude;
        }
        $outlet->save();

        // If this is the first outlet for this module, set it as default
        if (BusinessOutlet::where('owner_id', $vendor->id)
            ->where('module', $request->module)
            ->where('is_default', true)
            ->count() == 0) {
            $outlet->is_default = true;
            $outlet->save();
        }

        $notify[] = ['success', 'Business outlet created successfully'];
        return back()->withNotify($notify);
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Business Outlet';
        $vendor = authOwner();
        
        $outlet = BusinessOutlet::where('owner_id', $vendor->id)
            ->findOrFail($id);
        
        return view('owner.outlets.edit', compact('pageTitle', 'outlet'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'gst_number' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:40',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
            'state_code' => 'nullable|string|max:2',
            'vat_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $vendor = authOwner();
        
        $outlet = BusinessOutlet::where('owner_id', $vendor->id)
            ->findOrFail($id);

        // Handle default outlet logic
        if ($request->is_default && !$outlet->is_default) {
            // Remove default status from other outlets of same module
            BusinessOutlet::where('owner_id', $vendor->id)
                ->where('module', $outlet->module)
                ->where('id', '!=', $outlet->id)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        $outlet->name = $request->name;
        $outlet->business_name = $request->business_name;
        $outlet->gst_number = $request->gst_number;
        $outlet->email = $request->email;
        $outlet->phone = $request->phone;
        $outlet->address = $request->address;
        $outlet->is_active = $request->boolean('is_active');
        $outlet->is_default = $request->boolean('is_default');
        $outlet->state_code = $request->state_code;
        $outlet->vat_percent = $request->vat_percent ?? 0;
        $outlet->save();

        $notify[] = ['success', 'Business outlet updated successfully'];
        return back()->withNotify($notify);
    }

    public function delete($id)
    {
        $vendor = authOwner();
        
        $outlet = BusinessOutlet::where('owner_id', $vendor->id)
            ->findOrFail($id);

        // Don't allow deleting default outlet
        if ($outlet->is_default) {
            $notify[] = ['error', 'Cannot delete default outlet. Set another outlet as default first.'];
            return back()->withNotify($notify);
        }

        // Check if outlet has any associated data
        $hasData = false;
        $module = $outlet->module;
        
        // Check for hotel data if module is hotel
        if ($module === 'hotel') {
            $hasData = DB::table('hotels')
                ->where('owner_id', $vendor->id)
                ->where('outlet_id', $outlet->id)
                ->exists();
        }
        // Add checks for other modules as needed

        if ($hasData) {
            $notify[] = ['error', 'Cannot delete outlet because it has associated data. Please delete or reassign the data first.'];
            return back()->withNotify($notify);
        }

        $outlet->delete();

        $notify[] = ['success', 'Business outlet deleted successfully'];
        return back()->withNotify($notify);
    }

    public function settings($id)
    {
        $pageTitle = 'Outlet Business Settings';
        $vendor = authOwner();
        
        $outlet = BusinessOutlet::where('owner_id', $vendor->id)
            ->findOrFail($id);
        
        // Get all active business modes for this vendor
        $activeModes = $vendor->business_modes ?? [];
        if (empty($activeModes)) {
            $activeModes = ['hotel']; // fallback
        }
        
        // Filter to only include modes that match the outlet's module
        $activeModes = array_filter($activeModes, function($mode) use ($outlet) {
            return $mode === $outlet->module;
        });
        
        if (empty($activeModes)) {
            $notify[] = ['error', 'No business settings available for this outlet module'];
            return back()->withNotify($notify);
        }
        
        // Get settings for this outlet
        $settings = OwnerBusinessSetting::where('owner_id', $vendor->id)
            ->where('outlet_id', $outlet->id)
            ->get()->keyBy('module');
        
        return view('owner.business_settings.index', compact('pageTitle', 'activeModes', 'settings', 'outlet'));
    }

    public function switchOutlet($id)
    {
        $vendor = authOwner();
        
        $outlet = BusinessOutlet::where('owner_id', $vendor->id)
            ->findOrFail($id);
        
        // Set active outlet in session
        session()->put('active_outlet_id', $outlet->id);
        
        // For hotel module, also set active hotel if there's a hotel for this outlet
        if ($outlet->module === 'hotel') {
            if ($outlet->hotel_id) {
                session()->put('active_hotel_id', $outlet->hotel_id);
            } else {
                $hotel = DB::table('hotels')
                    ->where('owner_id', $vendor->id)
                    ->first();
                
                if ($hotel) {
                    session()->put('active_hotel_id', $hotel->id);
                }
            }
        }
        
        $notify[] = ['success', 'Switched to outlet: ' . $outlet->name];
        return back()->withNotify($notify);
    }
}