<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\OwnerBusinessSetting;
use Illuminate\Http\Request;

class BusinessSettingController extends Controller
{
    public function index()
    {
        $pageTitle = 'Business Settings';
        $vendor = authOwner();
        
        $activeModes = $vendor->business_modes ?? [];
        if (empty($activeModes)) {
            $activeModes = ['hotel']; // fallback
        }
        
        $settings = OwnerBusinessSetting::where('owner_id', $vendor->id)->get()->keyBy('module');

        return view('owner.business_settings.index', compact('pageTitle', 'activeModes', 'settings'));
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

        $setting = OwnerBusinessSetting::firstOrNew([
            'owner_id' => $vendorId,
            'module' => $request->module
        ]);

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
