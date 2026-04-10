<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResortBookingActivity extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function booking()
    {
        return $this->belongsTo(ResortBooking::class, 'resort_booking_id');
    }

    public function activity()
    {
        return $this->belongsTo(ResortActivity::class, 'resort_activity_id');
    }
}
