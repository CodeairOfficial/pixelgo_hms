<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingShortLink extends Model
{
    use CurrentOwner;

    protected $fillable = ['owner_id', 'booking_id', 'code', 'created_by'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
