<?php

namespace App\Services;

use App\Models\DemandPricingRule;
use App\Models\Booking;
use App\Models\RoomType;
use Carbon\Carbon;

class DemandPricingService
{
    /**
     * Apply demand-based pricing rules to a booking.
     */
    public function applyDemandPricing($params)
    {
        $ownerId = $params['owner_id'];
        $roomTypeId = $params['room_type_id'];
        $checkInDate = Carbon::parse($params['check_in_date']);
        $bookingType = $params['booking_type'];
        $basePrice = $params['base_price'];
        $daysInAdvance = $params['days_in_advance'] ?? 0;

        // Calculate current occupancy for the check-in date
        $occupancyPercentage = $this->calculateOccupancyPercentage($ownerId, $roomTypeId, $checkInDate);

        // Get applicable demand pricing rules
        $rules = $this->getApplicableRules($ownerId, $roomTypeId, $occupancyPercentage, $daysInAdvance);

        if ($rules->isEmpty()) {
            return [
                'applied' => false,
                'final_price' => $basePrice,
                'applied_rules' => [],
                'calculation_details' => [],
                'occupancy_percentage' => $occupancyPercentage
            ];
        }

        $currentPrice = $basePrice;
        $appliedRules = [];
        $calculationDetails = [];

        // Apply rules in priority order
        foreach ($rules as $rule) {
            $priceBeforeRule = $currentPrice;
            $adjustedPrice = $rule->calculateAdjustedPrice($currentPrice, $bookingType);
            
            if ($adjustedPrice != $currentPrice) {
                $currentPrice = $adjustedPrice;
                
                $appliedRules[] = [
                    'type' => 'demand',
                    'rule_id' => $rule->id,
                    'name' => $rule->name,
                    'description' => $rule->description,
                    'occupancy_threshold' => [
                        'min' => $rule->occupancy_threshold_min,
                        'max' => $rule->occupancy_threshold_max
                    ],
                    'current_occupancy' => $occupancyPercentage,
                    'adjustment_type' => $rule->pricing_type,
                    'adjustment_value' => $this->getAdjustmentValue($rule, $bookingType),
                    'price_before' => $priceBeforeRule,
                    'price_after' => $currentPrice,
                    'days_in_advance' => $daysInAdvance
                ];

                $calculationDetails[] = [
                    'rule_type' => 'demand',
                    'rule_name' => $rule->name,
                    'calculation' => $this->getCalculationDescription($rule, $bookingType, $priceBeforeRule, $currentPrice, $occupancyPercentage),
                    'applied_at' => now()->toISOString()
                ];
            }
        }

        return [
            'applied' => !empty($appliedRules),
            'final_price' => $currentPrice,
            'applied_rules' => $appliedRules,
            'calculation_details' => $calculationDetails,
            'occupancy_percentage' => $occupancyPercentage
        ];
    }

    /**
     * Calculate occupancy percentage for a specific date and room type.
     */
    protected function calculateOccupancyPercentage($ownerId, $roomTypeId, $date)
    {
        // Get total rooms of this type for the owner
        $roomType = RoomType::where('id', $roomTypeId)
            ->where('owner_id', $ownerId)
            ->first();

        if (!$roomType) {
            return 0;
        }

        $totalRooms = $roomType->total_room ?? 1;

        // Count booked rooms for the specific date
        $bookedRooms = Booking::where('owner_id', $ownerId)
            ->where('room_type_id', $roomTypeId)
            ->where('check_in_date', '<=', $date)
            ->where('check_out_date', '>', $date)
            ->whereIn('status', ['active', 'confirmed', 'checked_in'])
            ->sum('number_of_rooms') ?? 0;

        return $totalRooms > 0 ? ($bookedRooms / $totalRooms) * 100 : 0;
    }

    /**
     * Get applicable demand pricing rules.
     */
    protected function getApplicableRules($ownerId, $roomTypeId, $occupancyPercentage, $daysInAdvance)
    {
        return DemandPricingRule::active()
            ->forOwner($ownerId)
            ->forRoomType($roomTypeId)
            ->where(function ($query) use ($occupancyPercentage) {
                $query->where('occupancy_threshold_min', '<=', $occupancyPercentage)
                      ->where('occupancy_threshold_max', '>=', $occupancyPercentage);
            })
            ->where(function ($query) use ($daysInAdvance) {
                // If days_in_advance is specified, check if booking meets the criteria
                $query->whereNull('days_in_advance')
                      ->orWhere('days_in_advance', '<=', $daysInAdvance);
            })
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get the adjustment value for a specific booking type.
     */
    protected function getAdjustmentValue($rule, $bookingType)
    {
        switch ($bookingType) {
            case 'hourly':
                return $rule->hourly_adjustment;
            case 'monthly':
                return $rule->monthly_adjustment;
            case 'daily':
            default:
                return $rule->daily_adjustment;
        }
    }

    /**
     * Get a human-readable calculation description.
     */
    protected function getCalculationDescription($rule, $bookingType, $priceBefore, $priceAfter, $occupancyPercentage)
    {
        $adjustmentValue = $this->getAdjustmentValue($rule, $bookingType);
        $adjustmentType = $rule->pricing_type;

        $occupancyText = "Occupancy: {$occupancyPercentage}%";
        
        if ($adjustmentType === 'percentage') {
            $sign = $adjustmentValue >= 0 ? '+' : '';
            return "Applied {$rule->name} ({$occupancyText}): {$priceBefore} {$sign}{$adjustmentValue}% = {$priceAfter}";
        } else {
            $sign = $adjustmentValue >= 0 ? '+' : '';
            return "Applied {$rule->name} ({$occupancyText}): {$priceBefore} {$sign}{$adjustmentValue} = {$priceAfter}";
        }
    }

    /**
     * Get demand pricing preview for a date range.
     */
    public function getDemandPricingPreview($ownerId, $roomTypeId, $startDate, $endDate, $bookingType = 'daily')
    {
        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);
        $preview = [];

        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $occupancyPercentage = $this->calculateOccupancyPercentage($ownerId, $roomTypeId, $currentDate);
            $daysInAdvance = Carbon::now()->diffInDays($currentDate);
            
            $rules = $this->getApplicableRules($ownerId, $roomTypeId, $occupancyPercentage, $daysInAdvance);

            $preview[$currentDate->toDateString()] = [
                'date' => $currentDate->toDateString(),
                'day_of_week' => $currentDate->format('l'),
                'occupancy_percentage' => $occupancyPercentage,
                'days_in_advance' => $daysInAdvance,
                'applicable_rules' => $rules->map(function ($rule) use ($bookingType) {
                    return [
                        'id' => $rule->id,
                        'name' => $rule->name,
                        'occupancy_threshold' => [
                            'min' => $rule->occupancy_threshold_min,
                            'max' => $rule->occupancy_threshold_max
                        ],
                        'adjustment_type' => $rule->pricing_type,
                        'adjustment_value' => $this->getAdjustmentValue($rule, $bookingType),
                        'priority' => $rule->priority
                    ];
                })->toArray()
            ];

            $currentDate->addDay();
        }

        return $preview;
    }

    /**
     * Create a new demand pricing rule.
     */
    public function createDemandRule($data)
    {
        // Validate occupancy thresholds
        if ($data['occupancy_threshold_min'] >= $data['occupancy_threshold_max']) {
            throw new \InvalidArgumentException('Minimum occupancy threshold must be less than maximum');
        }

        if ($data['occupancy_threshold_min'] < 0 || $data['occupancy_threshold_max'] > 100) {
            throw new \InvalidArgumentException('Occupancy thresholds must be between 0 and 100');
        }

        // Check for overlapping rules with same priority
        $overlappingRules = DemandPricingRule::active()
            ->forOwner($data['owner_id'])
            ->forRoomType($data['room_type_id'] ?? null)
            ->where('priority', $data['priority'])
            ->where(function ($query) use ($data) {
                $query->where(function ($q) use ($data) {
                    $q->where('occupancy_threshold_min', '<', $data['occupancy_threshold_max'])
                      ->where('occupancy_threshold_max', '>', $data['occupancy_threshold_min']);
                });
            })
            ->exists();

        if ($overlappingRules) {
            throw new \InvalidArgumentException('A rule with the same priority already exists for this occupancy range');
        }

        return DemandPricingRule::create($data);
    }

    /**
     * Update an existing demand pricing rule.
     */
    public function updateDemandRule($ruleId, $data)
    {
        $rule = DemandPricingRule::findOrFail($ruleId);

        // Validate occupancy thresholds if they're being changed
        if (isset($data['occupancy_threshold_min']) || isset($data['occupancy_threshold_max'])) {
            $minThreshold = $data['occupancy_threshold_min'] ?? $rule->occupancy_threshold_min;
            $maxThreshold = $data['occupancy_threshold_max'] ?? $rule->occupancy_threshold_max;

            if ($minThreshold >= $maxThreshold) {
                throw new \InvalidArgumentException('Minimum occupancy threshold must be less than maximum');
            }

            if ($minThreshold < 0 || $maxThreshold > 100) {
                throw new \InvalidArgumentException('Occupancy thresholds must be between 0 and 100');
            }
        }

        $rule->update($data);
        return $rule->fresh();
    }

    /**
     * Delete a demand pricing rule.
     */
    public function deleteDemandRule($ruleId)
    {
        $rule = DemandPricingRule::findOrFail($ruleId);
        return $rule->delete();
    }

    /**
     * Get demand pricing statistics.
     */
    public function getDemandPricingStats($ownerId, $roomTypeId = null, $startDate = null, $endDate = null)
    {
        $startDate = $startDate ? Carbon::parse($startDate) : Carbon::now()->subDays(30);
        $endDate = $endDate ? Carbon::parse($endDate) : Carbon::now();

        $query = DemandPricingRule::forOwner($ownerId);
        
        if ($roomTypeId) {
            $query->forRoomType($roomTypeId);
        }

        $rules = $query->get();

        // Calculate average occupancy for the period
        $occupancyData = [];
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            if ($roomTypeId) {
                $occupancyData[] = $this->calculateOccupancyPercentage($ownerId, $roomTypeId, $currentDate);
            }
            $currentDate->addDay();
        }

        return [
            'total_rules' => $rules->count(),
            'active_rules' => $rules->where('is_active', true)->count(),
            'inactive_rules' => $rules->where('is_active', false)->count(),
            'average_daily_adjustment' => $rules->avg('daily_adjustment'),
            'average_hourly_adjustment' => $rules->avg('hourly_adjustment'),
            'average_monthly_adjustment' => $rules->avg('monthly_adjustment'),
            'occupancy_stats' => $roomTypeId ? [
                'average_occupancy' => collect($occupancyData)->avg(),
                'max_occupancy' => collect($occupancyData)->max(),
                'min_occupancy' => collect($occupancyData)->min(),
            ] : null,
            'rules_by_occupancy_range' => $rules->groupBy(function ($rule) {
                return "{$rule->occupancy_threshold_min}-{$rule->occupancy_threshold_max}%";
            })->map(function ($group) {
                return $group->count();
            }),
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => $endDate->toDateString()
            ]
        ];
    }

    /**
     * Get real-time occupancy data for dashboard.
     */
    public function getRealTimeOccupancy($ownerId, $roomTypeId = null)
    {
        $today = Carbon::today();
        $next7Days = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $today->copy()->addDays($i);
            
            if ($roomTypeId) {
                $occupancy = $this->calculateOccupancyPercentage($ownerId, $roomTypeId, $date);
                $next7Days[] = [
                    'date' => $date->toDateString(),
                    'day_name' => $date->format('l'),
                    'occupancy_percentage' => $occupancy
                ];
            } else {
                // Calculate average occupancy across all room types
                $roomTypes = RoomType::where('owner_id', $ownerId)->get();
                $totalOccupancy = 0;
                $roomTypeCount = $roomTypes->count();

                foreach ($roomTypes as $roomType) {
                    $totalOccupancy += $this->calculateOccupancyPercentage($ownerId, $roomType->id, $date);
                }

                $averageOccupancy = $roomTypeCount > 0 ? $totalOccupancy / $roomTypeCount : 0;

                $next7Days[] = [
                    'date' => $date->toDateString(),
                    'day_name' => $date->format('l'),
                    'occupancy_percentage' => $averageOccupancy
                ];
            }
        }

        return $next7Days;
    }
}