<?php

namespace App\Http\Controllers\Api\Public;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\City;
use App\Models\Country;
use App\Models\HotelSetting;
use App\Models\Location;
use App\Models\Owner;
use Illuminate\Http\Request;

/**
 * Phase 8 (A5): vendor self onboarding over JSON, for the vendor app
 * and any website form. Mirrors the web application
 * (OwnerRequestController::sendRequest) with the same checks — email
 * and mobile must be unused, country / city must exist, PAN and GST
 * must match their formats when given — plus optional document
 * uploads (PAN card, GST certificate, trade licence) stored under
 * storage/app/vendor-documents and recorded on the application.
 *
 * Approval stays a one-click admin step in the existing review queue
 * (admin web + admin API); approval itself now provisions the hotel
 * and outlet (VendorOnboardingService), so no manual record creation
 * is needed anywhere in the flow.
 *
 * POST /api/public/vendor-onboarding/apply
 * GET  /api/public/vendor-onboarding/status?email=
 */
class VendorOnboardingController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'business_modes' => 'required|array|min:1',
            'business_modes.*' => 'in:hotel,restaurant,bar,banquet',
            'hotel_name' => 'required|string|max:255',
            'star_rating' => 'nullable|integer|min:0|max:7',
            'country' => 'required|integer|exists:countries,id',
            'mobile_code' => 'required|string',
            'country_code' => 'required|string',
            'city' => 'nullable|integer|exists:cities,id',
            'city_name' => 'required|string|max:255',
            'location' => 'nullable|integer|exists:locations,id',
            'location_name' => 'nullable|string|max:255',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|unique:owners,email',
            'mobile' => 'required|regex:/^[0-9]{6,15}$/|unique:owners,mobile',
            'pan_number' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
            'gst_number' => 'nullable|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/',
            'pan_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'gst_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'trade_licence' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if (!Country::active()->where('id', $request->country)->exists()) {
            return responseError('validation_error', ['Country is not active.'], 422);
        }

        // One transaction: a failure (bad city, disk error) must not
        // leave an orphan owner row that blocks re-applying.
        $owner = \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $owner = new Owner();
            $owner->firstname = $request->firstname;
            $owner->lastname = $request->lastname;
            $owner->email = $request->email;
            $owner->country_code = $request->country_code;
            $owner->dial_code = $request->mobile_code;
            $owner->mobile = $request->mobile;
            $owner->business_modes = $request->business_modes;
            $owner->pan_number = $request->pan_number;
            $owner->gst_number = $request->gst_number;
            $owner->req_step = 1;
            $owner->status = Status::USER_REQUEST; // sits in the admin review queue
            $owner->save();

            $setting = new HotelSetting();
            $setting->owner_id = $owner->id;
            $setting->name = $request->hotel_name;
            $setting->star_rating = $request->star_rating ?? 0;
            $setting->country_id = $request->country;
            $setting->city_id = $this->resolveCityId($request);
            $setting->location_id = $this->resolveLocationId($request, $setting->city_id);
            $setting->save();

            $adminNotification = new AdminNotification();
            $adminNotification->owner_id = $owner->id;
            $adminNotification->title = 'New vendor application: ' . $request->hotel_name;
            $adminNotification->click_url = urlPath('admin.vendor.request.detail', $owner->id);
            $adminNotification->save();

            return $owner;
        });

        $documents = [];
        foreach (['pan_document', 'gst_document', 'trade_licence'] as $field) {
            if ($request->hasFile($field)) {
                $documents[$field] = $request->file($field)->store('vendor-documents/' . $owner->id);
            }
        }
        if ($documents) {
            $formData = (array) ($owner->form_data ?? []);
            $formData['documents'] = $documents;
            $owner->form_data = $formData;
            $owner->save();
        }

        return responseSuccess('vendor_application_received', ['Application received. The review team will approve it shortly.'], [
            'application_id' => $owner->id,
            'status' => 'under_review',
        ]);
    }

    /** Application status by email — no password or document data returned. */
    public function status(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $owner = Owner::where('email', $request->email)->first();
        if (!$owner) {
            return responseError('not_found', ['No application found for this email.'], 404);
        }
        return responseSuccess('vendor_application_status', ['Application status fetched'], [
            'application_id' => $owner->id,
            'status' => $owner->status == Status::USER_ACTIVE ? 'approved' : 'under_review',
            'business_name' => $owner->hotelSetting?->name,
        ]);
    }

    private function resolveCityId(Request $request): int
    {
        if ($request->city) {
            return (int) $request->city;
        }
        $city = City::whereRaw('LOWER(name) = ?', [strtolower(trim($request->city_name))])
            ->where('country_id', $request->country)->first();
        if (!$city) {
            $city = new City();
            $city->country_id = $request->country;
            $city->name = trim($request->city_name);
            $city->save();
        }
        return $city->id;
    }

    private function resolveLocationId(Request $request, int $cityId): int
    {
        if ($request->location) {
            return (int) $request->location;
        }
        $name = $request->location_name ?: $request->city_name;
        $location = Location::whereRaw('LOWER(name) = ?', [strtolower(trim($name))])
            ->where('city_id', $cityId)->first();
        if (!$location) {
            $location = new Location();
            $location->city_id = $cityId;
            $location->name = trim($name);
            $location->save();
        }
        return $location->id;
    }
}
