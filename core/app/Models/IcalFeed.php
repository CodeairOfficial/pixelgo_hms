<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;

class IcalFeed extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'hotel_id', 'room_type_id', 'source', 'feed_url',
        'direction', 'last_synced_at', 'last_success_at', 'last_error',
        'blocked_dates_imported', 'is_active',
    ];

    protected $casts = [
        'last_synced_at' => 'datetime',
        'last_success_at' => 'datetime',
        'is_active' => 'boolean',
    ];
}
