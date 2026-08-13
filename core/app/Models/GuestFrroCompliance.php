<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestFrroCompliance extends Model
{
    protected $table = 'guest_frro_compliances';

    protected $fillable = [
        'booking_id',
        'outlet_id',
        'nationality_type',
        'full_name',
        'mobile_phone',
        'email_address',
        'domestic_id_type',
        'domestic_id_number',
        'passport_number',
        'passport_expiry_date',
        'country_of_citizenship',
        'visa_number',
        'visa_type',
        'visa_expiry_date',
        'port_of_entry_in_india',
        'date_of_arrival_in_india',
        'address_in_home_country',
        'status',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
