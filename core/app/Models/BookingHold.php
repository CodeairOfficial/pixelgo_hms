<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingHold extends Model
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_CONSUMED = 2;
    public const STATUS_RELEASED = 3;

    protected $fillable = [
        'user_id',
        'room_type_id',
        'hotel_id',
        'outlet_id',
        'check_in',
        'check_out',
        'booking_type',
        'rooms',
        'hold_token',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'expires_at' => 'datetime',
        'status' => 'integer',
        'rooms' => 'integer',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function outlet()
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
                     ->where('expires_at', '>', now());
    }

    public function isExpired(): bool
    {
        return $this->expires_at ? $this->expires_at->isPast() : true;
    }
}
