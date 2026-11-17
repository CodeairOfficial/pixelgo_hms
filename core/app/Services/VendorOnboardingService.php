<?php

namespace App\Services;

use App\Constants\Status;
use App\Models\BusinessOutlet;
use App\Models\City;
use App\Models\Hotel;
use App\Models\HotelSetting;
use App\Models\Location;
use App\Models\Owner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Phase 8 (A5): vendor self onboarding, approval side.
 *
 * The application itself already existed (web form + admin review
 * queue); what was missing is what approval DOES. Approving used to
 * only flip the owner active and email a password — the vendor had no
 * property and no outlet, so it could never appear in marketplace
 * search. Approval now provisions both in one transaction, from the
 * HotelSetting the application already captured, so the vendor is
 * live in search as soon as it adds its first room type.
 * Idempotent: re-approving reuses the existing hotel / outlet.
 */
class VendorOnboardingService
{
    public static function approve(Owner $owner): array
    {
        return DB::transaction(function () use ($owner) {
            $password = generateStrongPassword();
            $owner->password = Hash::make($password);
            $owner->status = Status::USER_ACTIVE;
            $owner->save();

            $setting = HotelSetting::where('owner_id', $owner->id)->first();
            $name = $setting?->name ?: trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? '')) ?: 'Hotel';
            $modes = is_array($owner->business_modes) ? $owner->business_modes : ['hotel'];
            $module = in_array($modes[0] ?? '', ['hotel', 'restaurant', 'bar', 'banquet'], true) ? $modes[0] : 'hotel';

            $hotel = Hotel::firstOrCreate(
                ['owner_id' => $owner->id],
                [
                    'name' => $name,
                    'slug' => Str::slug($name . '-' . $owner->id) ?: ('hotel-' . $owner->id),
                    'business_type' => $module,
                    'city_id' => $setting?->city_id,
                    'location_id' => $setting?->location_id,
                    'is_default' => 1,
                    'status' => 1,
                ]
            );

            $city = $setting?->city_id ? City::find($setting->city_id) : null;
            $location = $setting?->location_id ? Location::find($setting->location_id) : null;

            $outlet = BusinessOutlet::firstOrCreate(
                ['owner_id' => $owner->id, 'is_default' => 1],
                [
                    'module' => $module,
                    'name' => $name,
                    'slug' => Str::slug($name . '-' . $owner->id) ?: ('outlet-' . $owner->id),
                    'business_name' => $name,
                    'email' => $owner->email,
                    'phone' => $owner->mobile,
                    'hotel_id' => $hotel->id,
                    'property_id' => $hotel->id,
                    'city' => $city?->name,
                    'state' => $location?->name,
                    'is_active' => 1,
                ]
            );

            return ['password' => $password, 'hotel' => $hotel, 'outlet' => $outlet];
        });
    }
}
