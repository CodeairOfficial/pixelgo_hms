<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Sprint 2.2 — Muhurat calendar row. See the migration for context.
 *
 * `applies_to` is an array of polymorphic pricable_type keys
 * (room_type / resort_package / event_venue). Empty/null = applies to all.
 */
class MuhuratDate extends Model
{
    use HasFactory;

    protected $table = 'muhurat_dates';

    protected $guarded = ['id'];

    protected $casts = [
        'date'       => 'date',
        'multiplier' => 'decimal:3',
        'applies_to' => 'array',
    ];

    /**
     * Scope to rows visible to a vendor — their own overrides + global rows.
     */
    public function scopeVisibleTo($query, int $ownerId)
    {
        return $query->where(function ($q) use ($ownerId) {
            $q->whereNull('owner_id')->orWhere('owner_id', $ownerId);
        });
    }

    /**
     * Scope to rows that apply to a given pricable_type. Rows with a null
     * or empty applies_to array apply to everything.
     */
    public function scopeForPricableType($query, string $pricableType)
    {
        return $query->where(function ($q) use ($pricableType) {
            $q->whereNull('applies_to')
              ->orWhere('applies_to', '')
              ->orWhereJsonContains('applies_to', $pricableType);
        });
    }
}
