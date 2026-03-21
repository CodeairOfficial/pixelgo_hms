<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventBooking extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    public function venue()
    {
        return $this->belongsTo(EventVenue::class, 'venue_id');
    }

    public function package()
    {
        return $this->belongsTo(EventPackage::class, 'package_id');
    }

    public function items()
    {
        return $this->hasMany(EventBookingItem::class, 'event_booking_id');
    }

    public function hotelBooking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
