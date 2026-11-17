<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NightAudit extends Model
{
    use CurrentOwner;

    protected $table = 'night_audits';

    protected $fillable = [
        'owner_id',
        'hotel_id',
        'outlet_id',
        'audit_date',
        'total_rooms',
        'occupied_rooms',
        'occupancy_rate',
        'room_revenue',
        'fnb_revenue',
        'other_revenue',
        'total_revenue',
        'total_tax',
        'total_payments_collected',
        'folio_posted_total',
        'variance_amount',
        'ota_cleared_total',
        'pending_checkouts_count',
        'no_shows_count',
        'performed_by',
        'status',
        'notes',
        'audit_summary',
    ];

    protected $casts = [
        'audit_date' => 'date',
        'occupancy_rate' => 'float',
        'room_revenue' => 'float',
        'fnb_revenue' => 'float',
        'other_revenue' => 'float',
        'total_revenue' => 'float',
        'total_tax' => 'float',
        'total_payments_collected' => 'float',
        'folio_posted_total' => 'float',
        'variance_amount' => 'float',
        'ota_cleared_total' => 'float',
        'audit_summary' => 'array',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class, 'outlet_id');
    }
}
