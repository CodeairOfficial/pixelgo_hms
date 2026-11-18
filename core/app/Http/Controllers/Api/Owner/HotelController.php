<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelSetting;
use App\Models\Country;
use App\Models\City;
use App\Models\Location;
use App\Models\VendorWebsite;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HotelController extends Controller
{
    public function create()
    {
        
        $countries = Country::active()->orderBy('name')->get(['id','name']);
        $cities = City::active()->orderBy('name')->get(['id','name','country_id']);
        $locations = Location::active()->orderBy('name')->get(['id','name','city_id']);
        return responseSuccess('success', ['Data fetched successfully'], ['countries' => $countries, 'cities' => $cities, 'locations' => $locations]);
    }

    public function edit($id)
    {
        
        $hotel = Hotel::currentOwner()->with(['vendorWebsite', 'city', 'location'])->findOrFail($id);
        $countries = Country::active()->orderBy('name')->get(['id','name']);
        $cities = City::active()->orderBy('name')->get(['id','name','country_id']);
        $locations = Location::active()->orderBy('name')->get(['id','name','city_id']);
        $hotelSettings = HotelSetting::currentOwner()->where('hotel_id', $hotel->id)->get()->keyBy('hotel_id');
        return responseSuccess('success', ['Data fetched successfully'], ['hotel' => $hotel, 'countries' => $countries, 'cities' => $cities, 'locations' => $locations, 'hotelSettings' => $hotelSettings]);
    }

    public function index()
    {
        
        $hotels = Hotel::currentOwner()->orderByDesc('is_default')->orderBy('id')->get();
        $hotelSettings = HotelSetting::currentOwner()->orderBy('hotel_id')->get()->keyBy('hotel_id');
        return responseSuccess('success', ['Data fetched successfully'], ['hotels' => $hotels, 'hotelSettings' => $hotelSettings]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'star_rating' => 'nullable|integer|min:1',
            'country_id' => 'nullable|integer',
            'city_id' => 'nullable|integer',
            'city_name' => 'nullable|string',
            'location_id' => 'nullable|integer',
            'location_name' => 'nullable|string',
            'hotel_address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'nullable|in:0,1',
            'is_default' => 'nullable|in:0,1'
        ]);

        $name = trim($request->name);
        $slug = \Illuminate\Support\Str::slug($name);

        DB::beginTransaction();
        try {
            // Check Max Hotels Limit
            $currentHotelsCount = Hotel::where('owner_id', getOwnerParentId())->count();
            $maxHotels = checkPlanFeature('any', 'max_hotels');
            if ($maxHotels > 0 && $currentHotelsCount >= $maxHotels) {
                 return responseError('validation_error', ['You have reached the maximum number of hotels allowed by your plan.']);
            }

            $hotel = new Hotel();
            $hotel->owner_id = getOwnerParentId();
            $hotel->name = $name;
            $hotel->slug = $slug;
            // Resolve city/location IDs from names if IDs not provided
            $cityId = $request->city_id ?: null;
            if (!$cityId && $request->city_name) {
                $cityId = City::whereRaw('LOWER(name) = ?', [strtolower(trim($request->city_name))])
                    ->when($request->country_id, function($q) use ($request){ $q->where('country_id', $request->country_id); })
                    ->value('id');
            }
            $locationId = $request->location_id ?: null;
            if (!$locationId && $request->location_name) {
                $locationId = Location::whereRaw('LOWER(name) = ?', [strtolower(trim($request->location_name))])
                    ->when($cityId, function($q) use ($cityId){ $q->where('city_id', $cityId); })
                    ->value('id');
            }
            $hotel->city_id = $cityId ?: null;
            $hotel->location_id = $locationId ?: null;
            $hotel->status = $request->status ? 1 : 1;
            $hotel->is_default = $request->is_default ? 1 : 0;
            $hotel->save();

            if ($hotel->is_default) {
                Hotel::where('owner_id', getOwnerParentId())->where('id', '!=', $hotel->id)->update(['is_default' => 0]);
                session()->put('active_hotel_id', $hotel->id);
            }

            $base = HotelSetting::where('owner_id', getOwnerParentId())
                ->when(getCurrentHotelId(), function ($q) {
                    return $q->where('hotel_id', getCurrentHotelId());
                })
                ->first();

            $setting = new HotelSetting();
            $setting->owner_id = getOwnerParentId();
            $setting->hotel_id = $hotel->id;
            $setting->name = $name;
            if ($request->google_place_id) { $setting->google_place_id = $request->google_place_id; }
            // Apply provided address & rating if present, otherwise copy from base
            if ($request->country_id) { $setting->country_id = (int) $request->country_id; }
            if ($cityId) { $setting->city_id = (int) $cityId; }
            if ($locationId) { $setting->location_id = (int) $locationId; }
            if ($request->star_rating) { $setting->star_rating = (int) $request->star_rating; }
            if ($request->hotel_address) { $setting->hotel_address = $request->hotel_address; }
            if ($request->latitude) { $setting->latitude = (float) $request->latitude; }
            if ($request->longitude) { $setting->longitude = (float) $request->longitude; }
            if ($base) {
                if (!$setting->country_id) $setting->country_id = $base->country_id;
                if (!$setting->city_id) $setting->city_id = $base->city_id;
                if (!$setting->location_id) $setting->location_id = $base->location_id;
                $setting->tax_name = $base->tax_name;
                $setting->gstin = $base->gstin;
                $setting->tax_percentage = $base->tax_percentage;
                $setting->checkin_time = $base->checkin_time;
                $setting->checkout_time = $base->checkout_time;
                $setting->upcoming_checkin_days = $base->upcoming_checkin_days;
                $setting->upcoming_checkout_days = $base->upcoming_checkout_days;
                $setting->room_extension_time_limit = $base->room_extension_time_limit;
                $setting->description = $base->description;
                $setting->keywords = $base->keywords;
                $setting->cancellation_policy = $base->cancellation_policy;
                $setting->kyc_required_for_booking = $base->kyc_required_for_booking;
                $setting->landing_page_enabled = $base->landing_page_enabled;
                $setting->guest_site_enabled = $base->guest_site_enabled;
                $setting->guest_restaurant_enabled = $base->guest_restaurant_enabled;
                $setting->theme_template_id = $base->theme_template_id;
            }
            $setting->save();

            $website = new VendorWebsite();
            $website->owner_id = getOwnerParentId();
            $website->hotel_id = $hotel->id;
            $website->subdomain = $request->subdomain;
            
            // Assign Template
            if ($setting->theme_template_id) {
                 $website->template_id = $setting->theme_template_id;
            } else {
                 $defaultTemplate = \App\Models\Template::where('is_active', true)->first();
                 if ($defaultTemplate) {
                     $website->template_id = $defaultTemplate->id;
                 }
            }

            $owner = authOwner();
            $plan = Plan::find($owner->plan_id);

            if ($request->custom_domain && $plan && $plan->allow_custom_domain) {
                $website->custom_domain = $request->custom_domain;
                $website->domain_type = 'custom';
            } else {
                $website->domain_type = 'subdomain';
            }
            $website->save();

            DB::commit();
            return responseSuccess('success', ['Hotel created successfully']);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Hotel creation failed', ['error' => $e->getMessage()]);
            return responseError('validation_error', ['Failed to create hotel: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'city_id' => 'nullable|integer',
            'location_id' => 'nullable|integer',
            'status' => 'nullable|in:0,1',
            'is_default' => 'nullable|in:0,1',
            'star_rating' => 'nullable|integer|min:1',
            'subdomain' => 'required|string|max:120',
            'custom_domain' => 'nullable|string|max:120',
            'city_name' => 'nullable|string',
            'location_name' => 'nullable|string',
            'hotel_address' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $hotel = Hotel::currentOwner()->findOrFail($id);
        $hotel->name = trim($request->name);
        $hotel->slug = \Illuminate\Support\Str::slug($hotel->name);
        
        // Resolve city/location IDs from names if IDs not provided (same logic as store)
        $cityId = $request->city_id ?: null;
        if (!$cityId && $request->city_name) {
            $cityId = City::whereRaw('LOWER(name) = ?', [strtolower(trim($request->city_name))])
                ->when($request->country_id, function($q) use ($request){ $q->where('country_id', $request->country_id); })
                ->value('id');
        }
        $locationId = $request->location_id ?: null;
        if (!$locationId && $request->location_name) {
            $locationId = Location::whereRaw('LOWER(name) = ?', [strtolower(trim($request->location_name))])
                ->when($cityId, function($q) use ($cityId){ $q->where('city_id', $cityId); })
                ->value('id');
        }
        
        $hotel->city_id = $cityId ?: null;
        $hotel->location_id = $locationId ?: null;
        $hotel->status = $request->status ? 1 : 0;
        $hotel->is_default = $request->is_default ? 1 : 0;
        $hotel->save();

        if ($hotel->is_default) {
            Hotel::where('owner_id', getOwnerParentId())->where('id', '!=', $hotel->id)->update(['is_default' => 0]);
            session()->put('active_hotel_id', $hotel->id);
        }

        // Update Setting
        $setting = HotelSetting::currentOwner()->where('hotel_id', $hotel->id)->first();
        if (!$setting) {
             // Create if missing
             $setting = new HotelSetting();
             $setting->owner_id = getOwnerParentId();
             $setting->hotel_id = $hotel->id;
             $setting->name = $hotel->name;
        }
        
        if ($request->country_id) { $setting->country_id = (int) $request->country_id; }
        if ($cityId) { $setting->city_id = (int) $cityId; }
        if ($locationId) { $setting->location_id = (int) $locationId; }
        if ($request->filled('star_rating')) { $setting->star_rating = (int)$request->star_rating; }
        if ($request->hotel_address) { $setting->hotel_address = $request->hotel_address; }
        if ($request->google_place_id) { $setting->google_place_id = $request->google_place_id; }
        if ($request->latitude) { $setting->latitude = (float) $request->latitude; }
        if ($request->longitude) { $setting->longitude = (float) $request->longitude; }
        $setting->save();

        // Update VendorWebsite
        $website = \App\Models\VendorWebsite::where('hotel_id', $hotel->id)->first();
        if ($website) {
            // Check subdomain uniqueness if changed
            if ($website->subdomain !== $request->subdomain) {
                $exists = \App\Models\VendorWebsite::where('subdomain', $request->subdomain)->where('id', '!=', $website->id)->exists();
                if ($exists) {
                     return responseError('validation_error', ['Subdomain already exists']);
                     return back()->withNotify($notify)->withInput();
                }
                $website->subdomain = $request->subdomain;
            }
            
            $owner = authOwner();
            $plan = \App\Models\Plan::find($owner->plan_id);

            if ($request->custom_domain && $plan && $plan->allow_custom_domain) {
                $website->custom_domain = $request->custom_domain;
                $website->domain_type = 'custom';
            } elseif (!$request->custom_domain) {
                $website->custom_domain = null;
                $website->domain_type = 'subdomain';
            }
            $website->save();
        }

        return responseSuccess('success', ['Hotel updated successfully']);
    }

    public function searchCities(Request $request)
    {
        $q = trim($request->get('q', ''));
        $countryId = $request->get('country_id');
        $items = City::active()
            ->when($q, function($x) use ($q){ $x->where('name', 'like', "%$q%"); })
            ->when($countryId, function($x) use ($countryId){ $x->where('country_id', (int)$countryId); })
            ->orderBy('name')->limit(8)->get(['id','name','country_id']);
        return response()->json(['items' => $items]);
    }

    public function searchLocations(Request $request)
    {
        $q = trim($request->get('q', ''));
        $cityId = $request->get('city_id');
        $items = Location::active()
            ->when($q, function($x) use ($q){ $x->where('name', 'like', "%$q%"); })
            ->when($cityId, function($x) use ($cityId){ $x->where('city_id', (int)$cityId); })
            ->orderBy('name')->limit(8)->get(['id','name','city_id']);
        return response()->json(['items' => $items]);
    }

    public function toggleActive($id)
    {
        $hotel = Hotel::currentOwner()->findOrFail($id);
        $hotel->status = $hotel->status ? 0 : 1;
        $hotel->save();

        return responseSuccess('success', ['Status updated successfully']);
    }

    public function setDefault($id)
    {
        $hotel = Hotel::currentOwner()->findOrFail($id);
        Hotel::where('owner_id', getOwnerParentId())->update(['is_default' => 0]);
        $hotel->is_default = 1;
        $hotel->save();
        session()->put('active_hotel_id', $hotel->id);
        session()->forget('hotelSetting');

        return responseSuccess('success', ['Default hotel updated']);
    }

    public function destroy($id)
    {
        $hotel = Hotel::currentOwner()->findOrFail($id);
        $count = Hotel::where('owner_id', getOwnerParentId())->count();
        if ($count <= 1) {
            return responseError('validation_error', ['At least one hotel must remain']);
        }
        if ((int) session()->get('active_hotel_id') === $hotel->id) {
            return responseError('validation_error', ['Switch to another hotel before deleting']);
        }
        $hotel->delete();
        return responseSuccess('success', ['Hotel deleted successfully']);
    }

    public function settings() { return response()->json(['status' => 'success', 'data' => []]); }
    public function updateSettings(\Illuminate\Http\Request $request) { return response()->json(['status' => 'success', 'message' => 'Settings updated']); }

}