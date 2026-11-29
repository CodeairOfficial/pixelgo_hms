<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupQuotation extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'group_booking_id', 'owner_id', 'lines', 'subtotal',
        'discount_percent', 'discount_amount', 'tax_amount', 'total',
        'valid_until', 'status', 'signer_name', 'signature_data', 'signed_at',
    ];

    protected $casts = [
        'lines' => 'array',
        'subtotal' => 'float',
        'discount_percent' => 'float',
        'discount_amount' => 'float',
        'tax_amount' => 'float',
        'total' => 'float',
        'valid_until' => 'date',
        'signed_at' => 'datetime',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(GroupBooking::class, 'group_booking_id');
    }
}
