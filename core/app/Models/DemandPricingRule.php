<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DemandPricingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'outlet_id',
        // Polymorphic — see SeasonalPricingRule for the rationale.
        'pricable_type',
        'pricable_id',
        'room_type_id',
        'name',
        'description',
        // E1: demand_type / start_date / end_date are stored (migration
        // 2026_11_18_000008) so the read side + stats can filter on them;
        // the trigger itself still maps to the occupancy band via
        // HandlesPricingScope::demandThresholds(). applicable_days holds
        // the request's days_of_week.
        'demand_type',
        'start_date',
        'end_date',
        'applicable_days',
        'occupancy_threshold_min',
        'occupancy_threshold_max',
        'pricing_type',
        'daily_adjustment',
        'hourly_adjustment',
        'monthly_adjustment',
        'days_in_advance',
        'priority',
        'is_active'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'applicable_days' => 'array',
        'occupancy_threshold_min' => 'integer',
        'occupancy_threshold_max' => 'integer',
        'daily_adjustment' => 'decimal:2',
        'hourly_adjustment' => 'decimal:2',
        'monthly_adjustment' => 'decimal:2',
        'days_in_advance' => 'integer',
        'is_active' => 'boolean',
        'priority' => 'integer'
    ];

    /**
     * Get the owner that owns the demand pricing rule.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class);
    }

    /**
     * Get the room type — back-compat. Prefer [pricable].
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    public function pricable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope to get active rules.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get rules for a specific owner.
     */
    public function scopeForOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    public function scopeForOutlet($query, $outletId)
    {
        return $query->where('outlet_id', $outletId);
    }

    /**
     * Scope to get rules for a specific room type.
     */
    public function scopeForRoomType($query, $roomTypeId)
    {
        return $query->where(function ($q) use ($roomTypeId) {
            $q->where('room_type_id', $roomTypeId)
              ->orWhereNull('room_type_id');
        });
    }

    /**
     * Check if this rule applies to the given occupancy percentage.
     */
    public function appliesToOccupancy($occupancyPercentage)
    {
        return $occupancyPercentage >= $this->occupancy_threshold_min 
            && $occupancyPercentage <= $this->occupancy_threshold_max;
    }

    /**
     * Calculate the adjusted price based on this rule.
     */
    public function calculateAdjustedPrice($basePrice, $bookingType)
    {
        $adjustmentField = $bookingType . '_adjustment';
        $adjustment = $this->$adjustmentField ?? 0;

        if ($this->pricing_type === 'percentage') {
            return $basePrice + ($basePrice * ($adjustment / 100));
        } else {
            return $basePrice + $adjustment;
        }
    }
}