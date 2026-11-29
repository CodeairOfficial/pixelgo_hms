<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingBillSplit extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'booking_id', 'owner_id', 'payer_name', 'amount', 'method',
        'reference', 'status', 'paid_at',
    ];

    protected $casts = ['amount' => 'float', 'paid_at' => 'datetime'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
