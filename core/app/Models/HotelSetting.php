<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class HotelSetting extends Model
{
    use CurrentOwner;

            protected $fillable = [
                'name',
                'latitude',
                'longitude',
                'hotel_address',
                'country_id',
                'city_id',
                'location_id',
                'tax_name',
                'gstin',
                'tax_percentage',
                'checkin_time',
                'checkout_time',
                'upcoming_checkin_days',
                'upcoming_checkout_days',
                'room_extension_time_limit',
                'confirmation_amount_percentage',
                'description',
                'keywords',
                'cancellation_policy',
                'image',
                'kyc_required_for_booking',
                'landing_page_enabled',
                'guest_site_enabled',
                'guest_restaurant_enabled',
                'theme_template_id',
                'google_place_id',
                // Sprint 4 India compliance — bill / GST tier inputs.
                'is_specified_premises',
                'fssai_licence_number',
                'liquor_licence_number',
                'liquor_permit_holder',
                'state_code',
            ];

            protected $casts = [
                'keywords' => 'array',
                'kyc_required_for_booking' => 'boolean',
                'landing_page_enabled' => 'boolean',
                'guest_site_enabled' => 'boolean',
                'guest_restaurant_enabled' => 'boolean',
                'is_specified_premises' => 'boolean',
            ];

    protected $appends = ['image_url'];

    public function owner(){
        return $this->belongsTo(Owner::class);
    }

    public function hotel(){
        return $this->belongsTo(Hotel::class);
    }

    public function country(){
        return $this->belongsTo(Country::class);
    }

    public function city(){
        return $this->belongsTo(City::class);
    }

    public function location(){
        return $this->belongsTo(Location::class);
    }

    public function imageUrl(): Attribute
    {
        return new Attribute(
            get: function () {
                return getImage(getFilePath('hotelImage') . '/' . $this->image);
            }
        );
    }

    protected static function boot()
    {
        parent::boot();
        static::saved(function () {
            session()->forget('hotelSetting');
        });
    }
}
