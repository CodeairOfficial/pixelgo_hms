<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeasonalPricingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'outlet_id',
        // Polymorphic target — pricable_type can be "room_type",
        // "resort_package", or "event_venue". room_type_id remains for
        // backward compatibility with older Flutter builds.
        'pricable_type',
        'pricable_id',
        'room_type_id',
        'name',
        'description',
        'start_date',
        'end_date',
        'pricing_type',
        'daily_adjustment',
        'hourly_adjustment',
        'monthly_adjustment',
        'applicable_days',
        'priority',
        'is_active'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'daily_adjustment' => 'decimal:2',
        'hourly_adjustment' => 'decimal:2',
        'monthly_adjustment' => 'decimal:2',
        'applicable_days' => 'array',
        'is_active' => 'boolean',
        'priority' => 'integer'
    ];

    /**
     * Get the owner that owns the seasonal pricing rule.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Get the outlet this rule applies to. Pricing is per-outlet within a vendor.
     */
    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class);
    }

    /**
     * Get the room type that this rule applies to. Retained for back-compat;
     * new code should use the polymorphic [pricable] relation below.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Polymorphic owner of this pricing rule — the thing being priced.
     * Aliases registered in AppServiceProvider::boot map "room_type",
     * "resort_package", and "event_venue" to their respective model classes.
     */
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
     * Scope to get rules for a specific date range.
     */
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->where('start_date', '<=', $endDate)
              ->where('end_date', '>=', $startDate);
        });
    }

    /**
     * Scope to get rules for a specific owner.
     */
    public function scopeForOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    /**
     * Scope to get rules for a specific outlet (preferred over owner-only scope).
     */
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
     * Check if this rule applies to a specific day of the week.
     */
    public function appliesToDay($dayOfWeek)
    {
        if (empty($this->applicable_days)) {
            return true; // Applies to all days
        }

        return in_array(strtolower($dayOfWeek), $this->applicable_days);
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