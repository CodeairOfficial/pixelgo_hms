<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestPreference extends Model
{
    protected $table = 'guest_preferences';

    protected $fillable = [
        'guest_account_id', 'preferred_room_type', 'preferred_floor',
        'dietary_restrictions', 'special_requests', 'receive_promotional_emails',
        'receive_booking_updates', 'receive_loyalty_updates'
    ];

    protected $casts = [
        'receive_promotional_emails' => 'boolean',
        'receive_booking_updates' => 'boolean',
        'receive_loyalty_updates' => 'boolean',
    ];

    public function guest(): BelongsTo
    {
        return $this->belongsTo(GuestAccount::class, 'guest_account_id');
    }
}