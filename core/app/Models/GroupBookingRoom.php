<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupBookingRoom extends Model
{
    protected $fillable = [
        'group_booking_id', 'booking_id', 'room_type_id', 'room_id',
        'check_in', 'check_out', 'guest_name', 'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(GroupBooking::class, 'group_booking_id');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
