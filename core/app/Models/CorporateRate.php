<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Carbon\Carbon;

class CorporateRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'outlet_id',
        // Polymorphic target — see SeasonalPricingRule for rationale.
        'pricable_type',
        'pricable_id',
        'room_type_id',
        'company_name',
        'company_email',
        'company_phone',
        'contact_person',
        'company_address',
        'contract_number',
        'rate_type',
        'daily_rate',
        'hourly_rate',
        'monthly_rate',
        'discount_percentage',
        'minimum_nights',
        'minimum_rooms',
        'contract_start_date',
        'contract_end_date',
        'applicable_booking_types',
        'applicable_days',
        'requires_approval',
        'terms_and_conditions',
        'notes',
        'is_active'
    ];

    protected $casts = [
        'daily_rate' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'monthly_rate' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'minimum_nights' => 'integer',
        'minimum_rooms' => 'integer',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'applicable_booking_types' => 'array',
        'applicable_days' => 'array',
        'requires_approval' => 'boolean',
        'is_active' => 'boolean'
    ];

    /**
     * Get the owner that owns the corporate rate.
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
     * Get the room type that this rate applies to. Back-compat.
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
     * Scope to get active rates.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get rates for a specific owner.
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
     * Scope to get rates for a specific room type.
     */
    public function scopeForRoomType($query, $roomTypeId)
    {
        return $query->where(function ($q) use ($roomTypeId) {
            $q->where('room_type_id', $roomTypeId)
              ->orWhereNull('room_type_id');
        });
    }

    /**
     * Scope to get rates for a specific company.
     */
    public function scopeForCompany($query, $companyName)
    {
        return $query->where('company_name', 'like', '%' . $companyName . '%');
    }

    /**
     * Scope to get rates valid for a specific date.
     */
    public function scopeValidForDate($query, $date)
    {
        return $query->where(function ($q) use ($date) {
            $q->where(function ($subQ) use ($date) {
                $subQ->whereNull('contract_start_date')
                     ->orWhere('contract_start_date', '<=', $date);
            })->where(function ($subQ) use ($date) {
                $subQ->whereNull('contract_end_date')
                     ->orWhere('contract_end_date', '>=', $date);
            });
        });
    }

    /**
     * Check if this rate applies to a specific booking type.
     */
    public function appliesToBookingType($bookingType)
    {
        if (empty($this->applicable_booking_types)) {
            return true; // Applies to all booking types
        }

        return in_array($bookingType, $this->applicable_booking_types);
    }

    /**
     * Check if this rate applies to a specific day of the week.
     */
    public function appliesToDay($dayOfWeek)
    {
        if (empty($this->applicable_days)) {
            return true; // Applies to all days
        }

        return in_array(strtolower($dayOfWeek), $this->applicable_days);
    }

    /**
     * Check if the contract is currently valid.
     */
    public function isContractValid($date = null)
    {
        $date = $date ?? Carbon::now();

        $startValid = !$this->contract_start_date || $this->contract_start_date <= $date;
        $endValid = !$this->contract_end_date || $this->contract_end_date >= $date;

        return $startValid && $endValid;
    }

    /**
     * Check if booking meets minimum requirements.
     */
    public function meetsMinimumRequirements($numberOfNights, $numberOfRooms)
    {
        $nightsOk = !$this->minimum_nights || $numberOfNights >= $this->minimum_nights;
        $roomsOk = !$this->minimum_rooms || $numberOfRooms >= $this->minimum_rooms;

        return $nightsOk && $roomsOk;
    }

    /**
     * Get the rate for a specific booking type.
     */
    public function getRateForBookingType($bookingType)
    {
        switch ($bookingType) {
            case 'daily':
                return $this->daily_rate;
            case 'hourly':
                return $this->hourly_rate;
            case 'monthly':
                return $this->monthly_rate;
            default:
                return null;
        }
    }

    /**
     * Calculate the corporate price based on rate type.
     */
    public function calculateCorporatePrice($basePrice, $bookingType)
    {
        if ($this->rate_type === 'fixed') {
            return $this->getRateForBookingType($bookingType) ?? $basePrice;
        } elseif ($this->rate_type === 'discount' && $this->discount_percentage) {
            return $basePrice - ($basePrice * ($this->discount_percentage / 100));
        }

        return $basePrice;
    }

    /**
     * Get the contract status.
     */
    public function getContractStatus()
    {
        $now = Carbon::now();

        if (!$this->contract_start_date && !$this->contract_end_date) {
            return 'no_contract';
        }

        if ($this->contract_start_date && $this->contract_start_date > $now) {
            return 'not_started';
        }

        if ($this->contract_end_date && $this->contract_end_date < $now) {
            return 'expired';
        }

        return 'active';
    }
}