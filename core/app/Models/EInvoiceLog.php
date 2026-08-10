<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * Sprint 7.2 — IRN audit row. See the migration for the column-level contract.
 */
class EInvoiceLog extends Model
{
    use HasFactory;

    protected $table = 'e_invoice_logs';

    protected $guarded = ['id'];

    protected $casts = [
        'document_date'    => 'date',
        'ack_at'           => 'datetime',
        'cancelled_at'     => 'datetime',
        'request_payload'  => 'array',
        'response_payload' => 'array',
        'attempt_count'    => 'integer',
    ];

    /**
     * Source document — Booking, ResortBooking, EventBooking, RestaurantOrder, etc.
     */
    public function documentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
