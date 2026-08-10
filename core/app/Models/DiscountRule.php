<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Carbon\Carbon;

class DiscountRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'outlet_id',
        // Polymorphic target — see SeasonalPricingRule for rationale.
        'pricable_type',
        'pricable_id',
        'room_type_id',
        'name',
        'description',
        'discount_type',
        'days_in_advance_min',
        'days_in_advance_max',
        'hours_before_checkin',
        'minimum_rooms',
        'minimum_nights',
        'pricing_type',
        'discount_value',
        'maximum_discount_amount',
        'valid_from',
        'valid_until',
        'applicable_booking_types',
        'applicable_days',
        'combinable_with_other_discounts',
        'priority',
        'is_active'
    ];

    protected $casts = [
        'days_in_advance_min' => 'integer',
        'days_in_advance_max' => 'integer',
        'hours_before_checkin' => 'integer',
        'minimum_rooms' => 'integer',
        'minimum_nights' => 'integer',
        'discount_value' => 'decimal:2',
        'maximum_discount_amount' => 'decimal:2',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'applicable_booking_types' => 'array',
        'applicable_days' => 'array',
        'combinable_with_other_discounts' => 'boolean',
        'is_active' => 'boolean',
        'priority' => 'integer'
    ];

    /**
     * Get the owner that owns the discount rule.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(BusinessOutlet::class);
    }

    public function pricable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the room type that this rule applies to. Back-compat.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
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
     * Scope to get rules for a specific discount type.
     */
    public function scopeOfType($query, $discountType)
    {
        return $query->where('discount_type', $discountType);
    }

    /**
     * Scope to get rules valid for a specific date.
     */
    public function scopeValidForDate($query, $date)
    {
        return $query->where(function ($q) use ($date) {
            $q->where(function ($subQ) use ($date) {
                $subQ->whereNull('valid_from')
                     ->orWhere('valid_from', '<=', $date);
            })->where(function ($subQ) use ($date) {
                $subQ->whereNull('valid_until')
                     ->orWhere('valid_until', '>=', $date);
            });
        });
    }

    /**
     * Check if this rule applies to a specific booking type.
     */
    public function appliesToBookingType($bookingType)
    {
        if (empty($this->applicable_booking_types)) {
            return true; // Applies to all booking types
        }

        return in_array($bookingType, $this->applicable_booking_types);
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
     * Check if this rule applies to early bird bookings.
     */
    public function appliesToEarlyBird($daysInAdvance)
    {
        if ($this->discount_type !== 'early_bird') {
            return false;
        }

        return $daysInAdvance >= ($this->days_in_advance_min ?? 0) 
            && $daysInAdvance <= ($this->days_in_advance_max ?? 999);
    }

    /**
     * Check if this rule applies to last-minute bookings.
     */
    public function appliesToLastMinute($hoursBeforeCheckin)
    {
        if ($this->discount_type !== 'last_minute') {
            return false;
        }

        return $hoursBeforeCheckin <= ($this->hours_before_checkin ?? 0);
    }

    /**
     * Check if this rule applies to group bookings.
     */
    public function appliesToGroupBooking($numberOfRooms)
    {
        if ($this->discount_type !== 'group_booking') {
            return false;
        }

        return $numberOfRooms >= ($this->minimum_rooms ?? 1);
    }

    /**
     * Check if this rule applies to length of stay.
     */
    public function appliesToLengthOfStay($numberOfNights)
    {
        if ($this->discount_type !== 'length_of_stay') {
            return false;
        }

        return $numberOfNights >= ($this->minimum_nights ?? 1);
    }

    /**
     * Calculate the discount amount based on this rule.
     */
    public function calculateDiscount($basePrice)
    {
        if ($this->pricing_type === 'percentage') {
            $discount = $basePrice * ($this->discount_value / 100);
            
            // Apply maximum discount cap if set
            if ($this->maximum_discount_amount && $discount > $this->maximum_discount_amount) {
                $discount = $this->maximum_discount_amount;
            }
            
            return $discount;
        } else {
            return $this->discount_value;
        }
    }
}