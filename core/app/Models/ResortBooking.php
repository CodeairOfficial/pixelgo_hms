<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResortBooking extends Model
{
    use HasFactory, CurrentOwner;

    protected $guarded = ['id'];

    
    protected $casts = [
        'date' => 'date',
    ];

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(ResortPackage::class, 'resort_package_id');
    }

    public function bookingActivities()
    {
        return $this->hasMany(ResortBookingActivity::class);
    }
}
