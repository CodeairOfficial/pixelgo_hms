<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalKey extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function bookedRoom()
    {
        return $this->belongsTo(BookedRoom::class);
    }

    public function shares()
    {
        return $this->hasMany(DigitalKeyShare::class);
    }
}