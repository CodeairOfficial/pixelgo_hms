<?php

namespace App\Models;

use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LinenMovement extends Model
{
    use CurrentOwner;

    public const TYPES = ['issue', 'return', 'laundry_out', 'laundry_in', 'damage', 'discard', 'purchase'];

    protected $fillable = [
        'linen_item_id', 'owner_id', 'movement_type', 'quantity',
        'room_id', 'booking_id', 'notes', 'recorded_by',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(LinenItem::class, 'linen_item_id');
    }
}
