<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id',
        'outlet_id',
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

    /**
     * Get the business outlet associated with this hotel.
     */
    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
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

    // ── Scopes ──────────────────────────────────────────────────────

    public function scopeOfType($query, $type)
    {
        return $query->where('business_type', $type);
    }
}

