<?php

namespace App\Http\Controllers;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Models\AdminNotification;
use App\Models\City;
use App\Models\Country;
use App\Models\Form;
use App\Models\HotelSetting;
use App\Models\Location;
use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerRequestController extends Controller
{

    public function ownerRequest()
    {
        $pageTitle  = "Register Your Business";

        $ownerId    = session()->get('OWNER_ID');
        $step       = session()->get('STEP');

        if ($step == 2) {
            $view = 'Template::marketing.registration_completed';
        } elseif ($step == 1 && $ownerId != null) {
            $view = 'Template::marketing.request_form_data';
        } else {
            $view = 'Template::marketing.vendor_request';
        }

        $info       = json_decode(json_encode(getIpInfo()), true);
        $mobileCode = @implode(',', $info['code']);

        $countries  = Country::active()->with(['cities:id,name,country_id', 'cities.locations:id,name,city_id'])->whereHas('cities', function ($cities) {
            $cities->whereHas('locations');
        })->orderBy('name')->get(['id', 'name', 'code', 'dial_code']);

        $cities     = City::active()->orderBy('name')->get(['id', 'name', 'country_id']);
        $locations  = Location::active()->orderBy('name')->get(['id', 'name', 'city_id']);

        // Add SEO support for vendor registration page
        $seoContents = null;
        $seoImage = null;

        return view($view, compact('pageTitle', 'mobileCode', 'countries', 'cities', 'locations', 'seoContents', 'seoImage'));
    }

    public function checkOwner(Request $request)
    {
        $exist['data'] = false;
        $exist['type'] = null;
        if ($request->email) {
            $exist['data'] = Owner::where('email', $request->email)->exists();
            $exist['type'] = 'email';
        }
        if ($request->mobile) {
            $exist['data'] = Owner::where('mobile', $request->mobile)->exists();
            $exist['type'] = 'mobile';
        }
        return response($exist);
    }

    public function sendRequest(Request $request)
    {
        if(!gs('is_enable_owner_request')){
            $notify[]  = ['error', 'Registration has been disabled currently'];
            return back()->withNotify($notify);
        }

        $countries    = Country::active()->get();
        $countryIds   = $countries->pluck('id')->toArray();
        $countryCodes = $countries->pluck('code')->toArray();
        $mobileCodes  = $countries->pluck('dial_code')->toArray();
        $cityIds      = City::active()->pluck('id')->toArray();
        $locationIds  = Location::active()->pluck('id')->toArray();

        $request->validate([
            'business_modes' => 'required|array|min:1',
            'business_modes.*' => 'in:hotel,restaurant,bar,banquet',
            'hotel_name'   => 'required|string',
            'star_rating'  => 'nullable|integer|max:' . gs('max_star_rating'),  
            'country'      => 'required|in:' . implode(",", $countryIds),       
            'mobile_code'  => 'required|in:' . implode(",", $mobileCodes),      
            'country_code' => 'required|in:' . implode(",", $countryCodes),     
            'city'         => 'nullable|in:' . implode(",", $cityIds),
            'city_name'    => 'required|string|max:255',
            'location'     => 'nullable|in:' . implode(",", $locationIds),
            'location_name' => 'nullable|string|max:255',
            'firstname'    => 'required|string',
            'lastname'     => 'required|string',
            'captcha'      => 'sometimes|required',
            'email'        => 'required|email|unique:owners',
            'mobile'       => 'required|regex:/^([0-9]*)$/',
            'referral_code' => 'nullable|string|exists:resellers,referral_code'
        ], [
            'business_modes.required' => 'Please select at least one business mode',
            'referral_code.exists'   => 'The provided referral code is invalid'
        ]);

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $exist = Owner::where('mobile', $request->mobile)->first();

        if ($exist) {
            $notify[] = ['error', 'The mobile number already exists'];
            return back()->withNotify($notify)->withInput();
        }

        $owner               = new Owner();
        $owner->firstname    = $request->firstname;
        $owner->lastname     = $request->lastname;
        $owner->email        = $request->email;
        $owner->country_code = $request->country_code;
        $owner->dial_code    = $request->mobile_code;
        $owner->mobile       = $request->mobile;
        $owner->business_modes = $request->business_modes;
        $owner->req_step     = 1;
        $owner->status       = 5;

        if ($request->referral_code) {
            $reseller = \App\Models\Reseller::where('referral_code', $request->referral_code)->first();
            if ($reseller) {
                $owner->reseller_id = $reseller->id;
            }
        }

        $owner->save();

        session()->put('OWNER_ID', $owner->id);
        session()->put('STEP', 1);

        $hotelSetting              = new HotelSetting();
        $hotelSetting->owner_id    = $owner->id;
        $hotelSetting->name        = $request->hotel_name;
        $hotelSetting->star_rating = $request->star_rating ?? 0;
        $hotelSetting->country_id  = $request->country;
        // Resolve or auto-create City
        $cityId = $request->city ?: null;
        if (!$cityId && $request->city_name) {
            $city = City::whereRaw('LOWER(name) = ?', [strtolower(trim($request->city_name))])
                ->where('country_id', $request->country)
                ->first();
            if ($city) {
                $cityId = $city->id;
            } else {
                // Auto-create the city for this country
                $city = new City();
                $city->country_id = $request->country;
                $city->name       = trim($request->city_name);
                $city->status     = 1;
                $city->save();
                $cityId = $city->id;
            }
        }

        // Resolve or auto-create Location
        $locationId = $request->location ?: null;
        if (!$locationId && $cityId) {
            $locationName = $request->location_name ?: $request->city_name;
            if ($locationName) {
                $location = Location::whereRaw('LOWER(name) = ?', [strtolower(trim($locationName))])
                    ->where('city_id', $cityId)
                    ->first();
                if ($location) {
                    $locationId = $location->id;
                } else {
                    // Auto-create the location for this city
                    $location = new Location();
                    $location->city_id = $cityId;
                    $location->name    = trim($locationName);
                    $location->status  = 1;
                    $location->save();
                    $locationId = $location->id;
                }
            }
        }

        $hotelSetting->city_id     = $cityId ?: 0;
        $hotelSetting->location_id = $locationId ?: 0;
        $hotelSetting->save();

        return back();
    }

    public function storeFormData(Request $request, $id)
    {
        $owner = Owner::where('status', 5)->findOrFail($id);
        $form  = Form::where('act', 'owner_form')->first();

        $formData           = $form->form_data;
        $formProcessor      = new FormProcessor();
        $formValidationRule = $formProcessor->valueValidation($formData);

        $request->validate($formValidationRule);
        $ownerData = $formProcessor->processFormData($request, $formData);

        $owner->form_data = $ownerData;
        $owner->req_step  = 2;
        $owner->status    = 2;
        $owner->save();

        session()->put('STEP', 2);

        $adminNotification            = new AdminNotification();
        $adminNotification->owner_id  = $owner->id;
        $adminNotification->title     = 'One person requested to be an owner';
        $adminNotification->click_url = urlPath('admin.vendor.request.detail', $owner->id);
        $adminNotification->save();

        $notify[] = ['success', 'Your hotel registration request send successfully'];
        return back()->withNotify($notify);
    }
}
