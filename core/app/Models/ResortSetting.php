<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class ResortSetting extends Model
{
    use CurrentOwner;

    protected $guarded = ['id'];

    protected $casts = [
        'amenities'             => 'array',
        'auto_confirm_bookings' => 'boolean',
        'razorpay_enabled'      => 'boolean',
        'cash_enabled'          => 'boolean',
        'tax_percentage'        => 'decimal:2',
        'cancellation_fee_percentage' => 'decimal:2',
        'latitude'              => 'decimal:7',
        'longitude'             => 'decimal:7',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }
}
