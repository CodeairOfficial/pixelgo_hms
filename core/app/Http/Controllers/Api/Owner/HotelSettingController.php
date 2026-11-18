<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\CoverPhoto;
use App\Models\HotelSetting;
use App\Models\PaymentSystem;
use App\Models\Owner;
use App\Models\GeneralSetting;
use App\Models\Plan;
use App\Models\VendorWebsite;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class HotelSettingController extends Controller
{
    public function index()
    {
        
        $setting = HotelSetting::where('owner_id', getOwnerParentId())->where('hotel_id', getCurrentHotelId())->with('city')->first();
        $generalSetting = GeneralSetting::first();
        $coverPhotos = CoverPhoto::where('owner_id', getOwnerParentId())->get();

        $images      = [];
        foreach ($coverPhotos as $key => $image) {
            $img['id']  = $image->id;
            $img['src'] = getImage(getFilePath('coverPhoto') . '/' . $image->cover_photo);
            $images[]   = $img;
        }

        return responseSuccess('success', ['Data fetched successfully'], ['setting' => $setting, 'generalSetting' => $generalSetting, 'images' => $images]);
    }

    public function update(Request $request, $id)
    {
        $this->validation($request);
        $hotelSetting = HotelSetting::currentOwner()->findOrFail($id);

        $reservedSubdomains = ['admin', 'www', 'mail', 'ftp', 'cpanel', 'webmail', 'public', 'root', 'api', 'vendor', 'owner'];
        if (in_array($request->subdomain, $reservedSubdomains)) {
            throw ValidationException::withMessages(['subdomain' => 'This subdomain is reserved.']);
        }

        $mainDomain = parse_url(config('app.url'), PHP_URL_HOST);
        if ($request->custom_domain && $request->custom_domain == $mainDomain) {
            throw ValidationException::withMessages(['custom_domain' => 'You cannot use the main system domain as your custom domain.']);
        }

        $request->validate([
            'subdomain' => 'required|alpha_dash|unique:vendor_websites,subdomain,' . $hotelSetting->hotel_id . ',hotel_id',
            'custom_domain' => 'nullable|string|unique:vendor_websites,custom_domain,' . $hotelSetting->hotel_id . ',hotel_id',
        ]);

        $website = VendorWebsite::where('hotel_id', $hotelSetting->hotel_id)->first();
        if (!$website) {
            $website = new VendorWebsite();
            $website->owner_id = getOwnerParentId();
            $website->hotel_id = $hotelSetting->hotel_id;
            
            // Assign Default Template
            if ($hotelSetting->theme_template_id) {
                 $website->template_id = $hotelSetting->theme_template_id;
            } else {
                 $defaultTemplate = \App\Models\Template::where('is_active', true)->first();
                 if ($defaultTemplate) {
                     $website->template_id = $defaultTemplate->id;
                 }
            }
        }
        $website->subdomain = $request->subdomain;

        $owner = authOwner();
        $plan = Plan::find($owner->plan_id);
        $hotel = \App\Models\Hotel::find($hotelSetting->hotel_id);

        if ($request->custom_domain && $plan && $plan->allow_custom_domain) {
            if ($hotel && $hotel->is_default) {
                $website->custom_domain = $request->custom_domain;
                $website->domain_type = 'custom';
            } else {
                $notify[] = ['warning', 'Custom domain assignment is restricted to the main hotel only. This hotel will use a subdomain.'];
                $website->domain_type = 'subdomain';
                $website->custom_domain = null;
            }
        } else {
            $website->domain_type = 'subdomain';
            if (!$request->custom_domain) {
                $website->custom_domain = null;
            }
        }
        $website->save();

        // Handle address from autocomplete or manual input
        $hotelSetting->hotel_address           = $request->hotel_address_autocomplete ?? $request->hotel_address;
        $hotelSetting->latitude                = $request->latitude;
        $hotelSetting->longitude               = $request->longitude;
        $hotelSetting->google_place_id         = $request->google_place_id;
        
        // Handle address components from Google Maps autocomplete
        if ($request->filled('country_name') || $request->filled('city_name')) {
            $this->handleAddressComponents($request, $hotelSetting);
        }
        $hotelSetting->tax_name                = $request->tax_name;
        $hotelSetting->gstin                   = $request->gstin;
        $hotelSetting->tax_percentage          = $request->tax_percentage;
        // Sprint 4 India compliance fields — all guarded by Schema check so
        // they don't blow up on a server that hasn't run the migration yet.
        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'is_specified_premises')) {
            $hotelSetting->is_specified_premises = $request->boolean('is_specified_premises') ? 1 : 0;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'fssai_licence_number')) {
            $hotelSetting->fssai_licence_number = $request->input('fssai_licence_number');
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'liquor_licence_number')) {
            $hotelSetting->liquor_licence_number = $request->input('liquor_licence_number');
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'liquor_permit_holder')) {
            $hotelSetting->liquor_permit_holder = $request->input('liquor_permit_holder');
        }
        $hotelSetting->checkin_time            = $request->checkin_time;
        $hotelSetting->checkout_time           = $request->checkout_time;
        $hotelSetting->upcoming_checkin_days   = (int) $request->upcoming_checkin_days;
        $hotelSetting->upcoming_checkout_days  = (int) $request->upcoming_checkout_days;
        $hotelSetting->room_extension_time_limit = (int) $request->room_extension_time_limit;
        $hotelSetting->description             = $request->description;
        $hotelSetting->cancellation_policy     = $request->cancellation_policy;
        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'kyc_required_for_booking')) {
            $hotelSetting->kyc_required_for_booking = $request->has('kyc_required_for_booking') ? 1 : 0;
        }
        $hotelFeatures = $plan ? ($plan->hotel_features ?? []) : [];

        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'landing_page_enabled')) {
            if (in_array('guest_landing_page', $hotelFeatures) || in_array('all', $hotelFeatures)) {
                $hotelSetting->landing_page_enabled = $request->has('landing_page_enabled') ? 1 : 0;
            } else {
                $hotelSetting->landing_page_enabled = 0;
            }
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'guest_site_enabled')) {
            if (in_array('full_guest_site', $hotelFeatures) || in_array('all', $hotelFeatures)) {
                $hotelSetting->guest_site_enabled = $request->has('guest_site_enabled') ? 1 : 0;
            } else {
                $hotelSetting->guest_site_enabled = 0;
            }
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('hotel_settings', 'guest_restaurant_enabled')) {
            $hotelSetting->guest_restaurant_enabled = $request->has('guest_restaurant_enabled') ? 1 : 0;
        }

        if ($request->hasFile('image')) {
            try {
                $hotelSetting->image = fileUploader($request->image, getFilePath('hotelImage'), null, @$hotelSetting->image);
            } catch (\Exception $exp) {
                return responseError('validation_error', ['Couldn\'t upload the logo']);
            }
        }

        $this->uploadCoverPhoto($request);
        $hotelSetting->save();

        // Update grace period settings in general_settings table
        $generalSetting = GeneralSetting::first();
        if ($generalSetting) {
            $generalSetting->default_grace_period_minutes = $request->default_grace_period_minutes ?? 30;
            $generalSetting->late_checkout_hourly_limit = $request->late_checkout_hourly_limit ?? 4;
            $generalSetting->save();
        }

        return responseSuccess('success', ['Hotel setting updated successfully']);
    }

    public function delete($id)
    {
        // Deletes ONLY the hotel setting row identified by {id}, scoped to the
        // authenticated owner. Never the hotel, room types, bookings, reviews,
        // cover photos, or the owner row itself.
        $hotelSetting = HotelSetting::currentOwner()->findOrFail($id);
        $hotelSetting->delete();

        return responseSuccess('success', ['Hotel setting deleted successfully']);
    }

    private function validation($request)
    {
        $request->validate([
            'hotel_address'             => 'required_without:hotel_address_autocomplete|string',
            'hotel_address_autocomplete' => 'required_without:hotel_address|string',
            'latitude'                  => 'required|numeric|between:-90,90',
            'longitude'                 => 'required|numeric|between:-180,180',
            'country_name'              => 'nullable|string',
            'city_name'                 => 'nullable|string',
            'state_name'                => 'nullable|string',
            'zip_code'                  => 'nullable|string',
            'google_place_id'           => 'nullable|string',
            'tax_name'                  => 'required',
            'gstin'                     => 'nullable|string|max:15',
            'tax_percentage'            => 'required|numeric|gte:0',
            // Sprint 4 — India compliance: all nullable so existing payloads
            // that don't include these keys keep working.
            'is_specified_premises'     => 'nullable|boolean',
            'fssai_licence_number'      => 'nullable|string|max:32',
            'liquor_licence_number'     => 'nullable|string|max:64',
            'liquor_permit_holder'      => 'nullable|string|max:191',
            'checkin_time'              => 'required|date_format:H:i',
            'checkout_time'             => 'required|date_format:H:i',
            'upcoming_checkin_days'     => 'required|numeric|min:1',
            'upcoming_checkout_days'    => 'required|numeric|min:1',
            'room_extension_time_limit' => 'required|numeric|min:1|max:168',
            'default_grace_period_minutes' => 'nullable|numeric|min:0|max:1440',
            'late_checkout_hourly_limit' => 'nullable|numeric|min:1|max:24',
            'description'               => 'required|string',
            'image'                     => ['nullable', 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'cover_photos'              => 'nullable|array',
            'cover_photos.*'            => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'cancellation_policy'       => 'required',
            'kyc_required_for_booking'  => 'nullable',
            'landing_page_enabled'      => 'nullable',
            'guest_site_enabled'        => 'nullable',
            'guest_restaurant_enabled'  => 'nullable'
        ]);
    }
    
    private function handleAddressComponents($request, $hotelSetting)
    {
        // For now, we'll store the address components as additional data
        // In the future, these can be used to populate country/city/location dropdowns
        // or create new entries in the respective tables
        
        // You can extend this method to:
        // 1. Find or create country records based on country_name
        // 2. Find or create city records based on city_name and country
        // 3. Find or create location records based on state_name/zip_code
        // 4. Update the hotelSetting with the appropriate IDs
        
        // For backward compatibility, we'll keep the existing structure
        // but you can uncomment and modify the following code as needed:
        
        /*
        if ($request->filled('country_name')) {
            $country = Country::firstOrCreate(['name' => $request->country_name]);
            $hotelSetting->country_id = $country->id;
        }
        
        if ($request->filled('city_name') && isset($country)) {
            $city = City::firstOrCreate([
                'name' => $request->city_name,
                'country_id' => $country->id
            ]);
            $hotelSetting->city_id = $city->id;
        }
        
        if ($request->filled('state_name') && isset($city)) {
            $location = Location::firstOrCreate([
                'name' => $request->state_name,
                'city_id' => $city->id
            ]);
            $hotelSetting->location_id = $location->id;
        }
        */
    }

    private function uploadCoverPhoto($request)
    {
        $path = getFilePath('coverPhoto');
        $owner = Owner::where('id', getOwnerParentId())->with('coverPhotos')->first();
        $previousImages = $owner->coverPhotos->pluck('id')->toArray();
        $imageToRemove  = array_values(array_diff($previousImages, $request->old ?? []));

        // remove previous file
        foreach ($imageToRemove as $item) {
            $coverPhoto   = CoverPhoto::currentOwner()->find($item);
            @unlink($path . '/' . $coverPhoto->cover_photo);
            $coverPhoto->delete();
        }

        // upload updated file
        if ($request->hasFile('cover_photos')) {
            $size = getFileSize('coverPhoto');
            $coverPhotos = [];

            foreach ($request->file('cover_photos') as $file) {
                try {
                    $coverPhoto              = new CoverPhoto();
                    $coverPhoto->cover_photo = fileUploader($file, $path, $size);
                    $coverPhotos[]           = $coverPhoto;
                } catch (\Exception $e) {
                    throw ValidationException::withMessages(['error' =>  'Couldn\'t upload the cover photo']);
                }
            }

            $owner->coverPhotos()->saveMany($coverPhotos);
        }
    }

    public function paymentSystems()
    {
        
        $paymentSystems = PaymentSystem::currentOwner()->get();
        return responseSuccess('success', ['Data fetched successfully'], ['paymentSystems' => $paymentSystems]);
    }

    public function addPaymentSystem(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|string|'
        ]);

        $exist = PaymentSystem::currentOwner()->where('name', $request->name)->where('id', '!=', $id)->exists();
        if ($exist) {
            return responseError('validation_error', ['The name already exists']);
        }

        if ($id) {
            $paymentSystem = PaymentSystem::currentOwner()->findOrFail($id);
            $notification = 'Payment system updated successfully';
        } else {
            $paymentSystem = new PaymentSystem();
            $paymentSystem->owner_id = getOwnerParentId();
            $notification = 'Payment system added successfully';
        }

        $paymentSystem->name = $request->name;
        $paymentSystem->save();

        return responseSuccess('success', [$notification]);
    }

    public function updatePaymentSystemStatus($id)
    {
        $paymentSystem = PaymentSystem::currentOwner()->findOrFail($id);

        $paymentSystem->status = $paymentSystem->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        $paymentSystem->save();

        return responseSuccess('success', ['Status updated successfully']);
    }
}
