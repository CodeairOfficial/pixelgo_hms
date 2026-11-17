<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePrepayment extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'booking_id', 'owner_id', 'service_name', 'amount', 'status',
        'paid_at', 'notes',
    ];

    protected $casts = ['amount' => 'float', 'paid_at' => 'datetime'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
