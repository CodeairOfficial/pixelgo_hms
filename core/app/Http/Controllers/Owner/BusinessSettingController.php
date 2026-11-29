<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\OwnerBusinessSetting;
use Illuminate\Http\Request;

class BusinessSettingController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Business Settings';
        $vendor = authOwner();
        
        $activeModes = $vendor->business_modes ?? [];
        if (empty($activeModes)) {
            $activeModes = ['hotel']; // fallback
        }
        
        // Check if we're viewing settings for a specific outlet
        $outlet = null;
        $outletId = $request->input('outlet_id') ?: session()->get('active_outlet_id');
        
        if ($outletId) {
            $outlet = BusinessOutlet::where('owner_id', $vendor->id)
                ->find($outletId);
            
            // Filter to only include modes that match the outlet's module
            if ($outlet) {
                $activeModes = array_filter($activeModes, function($mode) use ($outlet) {
                    return $mode === $outlet->module;
                });
            }
        }
        
        // Get hotel ID for backward compatibility
        $hotelId = getCurrentHotelId();
        
        // Get settings - prefer outlet_id if available, otherwise use hotel_id
        $query = OwnerBusinessSetting::where('owner_id', $vendor->id);
        
        if ($outletId && $outlet) {
            $query->where('outlet_id', $outletId);
        } else {
            $query->where('hotel_id', $hotelId);
        }
        
        $settings = $query->get()->keyBy('module');

        return view('owner.business_settings.index', compact('pageTitle', 'activeModes', 'settings', 'hotelId', 'outlet'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'module' => 'required|string',
            'business_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:40',
            'gst_number' => 'nullable|string|max:100',
            'address' => 'nullable|string',
        ]);

        $vendorId = authOwner()->id;
        $hotelId = getCurrentHotelId();
        
        // Check if we're updating settings for a specific outlet
        $outletId = $request->input('outlet_id') ?: session()->get('active_outlet_id');
        $outlet = null;
        
        if ($outletId) {
            $outlet = BusinessOutlet::where('owner_id', $vendorId)
                ->find($outletId);
        }

        // Create or update setting
        $settingData = [
            'owner_id' => $vendorId,
            'module' => $request->module
        ];
        
        if ($outlet) {
            $settingData['outlet_id'] = $outletId;
            $settingData['hotel_id'] = null; // Clear hotel_id when using outlet_id
        } else {
            $settingData['hotel_id'] = $hotelId;
            $settingData['outlet_id'] = null; // Clear outlet_id when using hotel_id
        }

        $setting = OwnerBusinessSetting::firstOrNew($settingData);

        $setting->business_name = $request->business_name;
        $setting->email = $request->email;
        $setting->phone = $request->phone;
        $setting->gst_number = $request->gst_number;
        $setting->address = $request->address;
        $setting->save();

        $notify[] = ['success', ucfirst($request->module) . ' settings updated successfully'];
        return back()->withNotify($notify);
    }
}
