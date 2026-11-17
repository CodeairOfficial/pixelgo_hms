<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingInstalment extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'booking_id', 'owner_id', 'instalment_no', 'amount', 'due_date',
        'status', 'paid_at', 'payment_reference',
    ];

    protected $casts = ['amount' => 'float', 'due_date' => 'date', 'paid_at' => 'datetime'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
