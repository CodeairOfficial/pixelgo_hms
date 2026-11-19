<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use CurrentOwner, GlobalStatus;

    protected $fillable = [
        'owner_id',
        'business_type',
        'name',
        'slug',
        'city_id',
        'location_id',
        'is_default',
        'status'
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    protected static function booted()
    {
        static::saved(function ($hotel) {
            try {
                $setting = $hotel->setting;
                $cityName = $hotel->city?->name ?? ($setting?->city_id ? City::find($setting->city_id)?->name : null);
                $outletName = $setting?->name ?: $hotel->name;

                $outlet = BusinessOutlet::firstOrNew([
                    'hotel_id' => $hotel->id,
                ]);

                if (!$outlet->exists) {
                    $outlet->owner_id = $hotel->owner_id;
                    $outlet->property_id = $hotel->id;
                    $outlet->module = $hotel->business_type ?: 'hotel';
                    $outlet->is_default = $hotel->is_default ?? 1;
                }

                $outlet->name = $outletName;
                if (!$outlet->slug) {
                    $outlet->slug = \Illuminate\Support\Str::slug($outletName . '-' . $hotel->id) ?: ('outlet-' . $hotel->id);
                }
                $outlet->business_name = $outletName;
                if ($cityName) $outlet->city = $cityName;
                if ($setting?->hotel_address) $outlet->address = $setting->hotel_address;
                if ($setting?->image) $outlet->logo = $setting->image;
                $outlet->is_active = $hotel->status == 1 ? 1 : 0;
                $outlet->save();
            } catch (\Throwable $e) {
                \Log::warning('Auto sync outlet for hotel failed: ' . $e->getMessage());
            }
        });
    }

    /**
     * All outlets/branches belonging to this property.
     */
    public function outlets()
    {
        return $this->hasMany(BusinessOutlet::class, 'property_id');
    }

    public function setting()
    {
        return $this->hasOne(HotelSetting::class, 'hotel_id');
    }

    public function roomTypes()
    {
        return $this->hasMany(RoomType::class, 'hotel_id');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class, 'hotel_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'hotel_id');
    }

    public function vendorWebsite()
    {
        return $this->hasOne(VendorWebsite::class, 'hotel_id');
    }

    /**
     * Get all vendor websites linked through website modules
     */
    public function vendorWebsiteModules()
    {
        return $this->hasMany(VendorWebsiteModule::class, 'hotel_id');
    }

    // ── Resort Relationships ────────────────────────────────────────

    public function resortSetting()
    {
        return $this->hasOne(ResortSetting::class, 'hotel_id');
    }

    public function resortPackages()
    {
        return $this->hasMany(ResortPackage::class, 'hotel_id');
    }

    public function resortActivities()
    {
        return $this->hasMany(ResortActivity::class, 'hotel_id');
    }

    public function resortBookings()
    {
        return $this->hasMany(ResortBooking::class, 'hotel_id');
    }

    // ── Event / Banquet ─────────────────────────────────────────────

    public function eventVenues()
    {
        return $this->hasMany(EventVenue::class, 'hotel_id');
    }

    public function eventPackages()
    {
        return $this->hasMany(EventPackage::class, 'hotel_id');
    }

    public function eventBookings()
    {
        return $this->hasMany(EventBooking::class, 'hotel_id');
    }

    // ── Bar ─────────────────────────────────────────────────────────

    public function barItems()
    {
        return $this->hasMany(BarItem::class, 'hotel_id');
    }

    public function barOrders()
    {
        return $this->hasMany(BarOrder::class, 'hotel_id');
    }

    // ── Restaurant ──────────────────────────────────────────────────

    public function restaurantOrders()
    {
        return $this->hasMany(Restaurant\RestaurantOrder::class, 'hotel_id');
    }

    public function restaurantItems()
    {
        return $this->hasMany(Restaurant\RestaurantItem::class, 'hotel_id');
    }

    // ── Other ───────────────────────────────────────────────────────

    public function carParkingZones()
    {
        return $this->hasMany(ParkingZone::class, 'hotel_id');
    }

    /**
     * Get the display label for the business type
     */
    public function getBusinessTypeLabelAttribute(): string
    {
        $labels = [
            'hotel' => 'Hotel',
            'restaurant' => 'Restaurant',
            'bar' => 'Bar',
            'banquet' => 'Banquet Hall',
            'resort' => 'Resort',
        ];
        return $labels[$this->business_type] ?? ucfirst($this->business_type ?? 'Hotel');
    }
}
