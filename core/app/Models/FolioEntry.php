<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FolioEntry extends Model
{
    use CurrentOwner;

    protected $fillable = [
        'owner_id', 'booking_id', 'group_booking_id', 'audit_date', 'entry_type',
        'description', 'payer_name', 'amount', 'tax_amount', 'night_audit_id',
    ];

    protected $casts = [
        'audit_date' => 'date',
        'amount' => 'float',
        'tax_amount' => 'float',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function nightAudit(): BelongsTo
    {
        return $this->belongsTo(NightAudit::class);
    }
}
