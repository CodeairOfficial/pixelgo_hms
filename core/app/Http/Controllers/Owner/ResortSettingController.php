<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ResortSetting;
use Illuminate\Http\Request;

class ResortSettingController extends Controller
{
    /**
     * View resort settings for current outlet.
     */
    public function index()
    {
        $pageTitle = 'Resort Settings';
        $setting = ResortSetting::currentOwner()->first();

        // Auto-create a default setting record if none exists
        if (!$setting) {
            $hotel = getCurrentHotel();
            $setting = new ResortSetting();
            $setting->owner_id    = getOwnerParentId();
            $setting->hotel_id    = getCurrentHotelId();
            $setting->resort_name = $hotel ? $hotel->name : 'My Resort';
            $setting->save();
        }

        return view('owner.resort.settings.index', compact('pageTitle', 'setting'));
    }

    /**
     * Update resort settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'resort_name'              => 'required|string|max:255',
            'description'              => 'nullable|string|max:2000',
            'resort_type'              => 'required|in:day_outing_only,overnight_only,mixed',
            'day_outing_start'         => 'nullable|date_format:H:i',
            'day_outing_end'           => 'nullable|date_format:H:i',
            'overnight_checkin_time'   => 'nullable|date_format:H:i',
            'overnight_checkout_time'  => 'nullable|date_format:H:i',
            'tax_name'                 => 'nullable|string|max:50',
            'gstin'                    => 'nullable|string|max:20',
            'state_code'               => 'nullable|string|max:2',
            'tax_percentage'           => 'nullable|numeric|min:0|max:100',
            'cancellation_policy'      => 'nullable|string|max:2000',
            'cancellation_hours_before'=> 'nullable|integer|min:0',
            'cancellation_fee_percentage' => 'nullable|numeric|min:0|max:100',
            'contact_phone'            => 'nullable|string|max:20',
            'contact_email'            => 'nullable|email|max:255',
            'address'                  => 'nullable|string|max:500',
            'latitude'                 => 'nullable|numeric',
            'longitude'                => 'nullable|numeric',
            'amenities'                => 'nullable|array',
        ]);

        $setting = ResortSetting::currentOwner()->first();

        if (!$setting) {
            $setting = new ResortSetting();
            $setting->owner_id = getOwnerParentId();
            $setting->hotel_id = getCurrentHotelId();
        }

        $setting->resort_name              = $request->resort_name;
        $setting->description              = $request->description;
        $setting->resort_type              = $request->resort_type;
        $setting->day_outing_start         = $request->day_outing_start;
        $setting->day_outing_end           = $request->day_outing_end;
        $setting->overnight_checkin_time   = $request->overnight_checkin_time;
        $setting->overnight_checkout_time  = $request->overnight_checkout_time;
        $setting->tax_name                 = $request->tax_name;
        $setting->gstin                    = $request->gstin;
        $setting->state_code               = $request->state_code;
        $setting->tax_percentage           = $request->tax_percentage ?? 0;
        $setting->cancellation_policy      = $request->cancellation_policy;
        $setting->cancellation_hours_before= $request->cancellation_hours_before ?? 24;
        $setting->cancellation_fee_percentage = $request->cancellation_fee_percentage ?? 0;
        $setting->auto_confirm_bookings    = $request->has('auto_confirm_bookings');
        $setting->razorpay_enabled         = $request->has('razorpay_enabled');
        $setting->cash_enabled             = $request->has('cash_enabled');
        $setting->contact_phone            = $request->contact_phone;
        $setting->contact_email            = $request->contact_email;
        $setting->address                  = $request->address;
        $setting->latitude                 = $request->latitude;
        $setting->longitude                = $request->longitude;
        $setting->amenities                = $request->amenities;
        $setting->save();

        $notify[] = ['success', 'Resort settings updated successfully'];
        return back()->withNotify($notify);
    }
}
