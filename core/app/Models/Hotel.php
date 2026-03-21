<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id',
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
}

