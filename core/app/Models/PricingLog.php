<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'room_type_id',
        'owner_id',
        'booking_date',
        'booking_type',
        'base_price',
        'final_price',
        'total_adjustment',
        'applied_rules',
        'calculation_details',
        'session_id'
    ];

    protected $casts = [
        'booking_date' => 'date',
        'base_price' => 'decimal:2',
        'final_price' => 'decimal:2',
        'total_adjustment' => 'decimal:2',
        'applied_rules' => 'array',
        'calculation_details' => 'array'
    ];

    /**
     * Get the booking that this log belongs to.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the room type that this log is for.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Get the owner that this log belongs to.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Scope to get logs for a specific owner.
     */
    public function scopeForOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    /**
     * Scope to get logs for a specific room type.
     */
    public function scopeForRoomType($query, $roomTypeId)
    {
        return $query->where('room_type_id', $roomTypeId);
    }

    /**
     * Scope to get logs for a specific booking type.
     */
    public function scopeForBookingType($query, $bookingType)
    {
        return $query->where('booking_type', $bookingType);
    }

    /**
     * Scope to get logs for a specific date range.
     */
    public function scopeForDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('booking_date', [$startDate, $endDate]);
    }

    /**
     * Scope to get logs for a specific session.
     */
    public function scopeForSession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    /**
     * Get the discount amount applied.
     */
    public function getDiscountAmount()
    {
        return $this->base_price - $this->final_price;
    }

    /**
     * Get the discount percentage applied.
     */
    public function getDiscountPercentage()
    {
        if ($this->base_price == 0) {
            return 0;
        }

        return (($this->base_price - $this->final_price) / $this->base_price) * 100;
    }

    /**
     * Check if any seasonal rules were applied.
     */
    public function hasSeasonalRules()
    {
        return collect($this->applied_rules)->contains(function ($rule) {
            return isset($rule['type']) && $rule['type'] === 'seasonal';
        });
    }

    /**
     * Check if any demand rules were applied.
     */
    public function hasDemandRules()
    {
        return collect($this->applied_rules)->contains(function ($rule) {
            return isset($rule['type']) && $rule['type'] === 'demand';
        });
    }

    /**
     * Check if any discount rules were applied.
     */
    public function hasDiscountRules()
    {
        return collect($this->applied_rules)->contains(function ($rule) {
            return isset($rule['type']) && $rule['type'] === 'discount';
        });
    }

    /**
     * Check if any corporate rates were applied.
     */
    public function hasCorporateRates()
    {
        return collect($this->applied_rules)->contains(function ($rule) {
            return isset($rule['type']) && $rule['type'] === 'corporate';
        });
    }

    /**
     * Get rules of a specific type.
     */
    public function getRulesByType($type)
    {
        return collect($this->applied_rules)->filter(function ($rule) use ($type) {
            return isset($rule['type']) && $rule['type'] === $type;
        });
    }

    /**
     * Get a summary of applied rules.
     */
    public function getRulesSummary()
    {
        $summary = [
            'seasonal' => 0,
            'demand' => 0,
            'discount' => 0,
            'corporate' => 0,
            'total_rules' => count($this->applied_rules ?? [])
        ];

        foreach ($this->applied_rules ?? [] as $rule) {
            if (isset($rule['type'])) {
                $summary[$rule['type']] = ($summary[$rule['type']] ?? 0) + 1;
            }
        }

        return $summary;
    }

    /**
     * Create a pricing log entry.
     */
    public static function createLog($data)
    {
        return self::create([
            'booking_id' => $data['booking_id'] ?? null,
            'room_type_id' => $data['room_type_id'],
            'owner_id' => $data['owner_id'],
            'booking_date' => $data['booking_date'],
            'booking_type' => $data['booking_type'],
            'base_price' => $data['base_price'],
            'final_price' => $data['final_price'],
            'total_adjustment' => $data['total_adjustment'] ?? ($data['base_price'] - $data['final_price']),
            'applied_rules' => $data['applied_rules'] ?? [],
            'calculation_details' => $data['calculation_details'] ?? [],
            'session_id' => $data['session_id'] ?? session()->getId()
        ]);
    }
}