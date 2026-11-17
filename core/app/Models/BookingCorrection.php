<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingCorrection extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'booking_id', 'correction_type', 'old_value',
        'new_value', 'reason', 'corrected_by', 'corrected_by_role',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
