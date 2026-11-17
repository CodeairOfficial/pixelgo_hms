<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupBooking extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'hotel_id', 'group_code', 'group_name', 'contact_name',
        'contact_phone', 'contact_email', 'check_in', 'check_out',
        'group_discount_percent', 'status', 'notes',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'group_discount_percent' => 'float',
    ];

    public function rooms(): HasMany
    {
        return $this->hasMany(GroupBookingRoom::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
