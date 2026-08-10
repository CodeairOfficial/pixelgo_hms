<?php

namespace App\Services;

use App\Models\SeasonalPricingRule;
use Carbon\Carbon;

class SeasonalPricingService
{
    /**
     * Apply seasonal pricing rules to a booking.
     */
    public function applySeasonalPricing($params)
    {
        $ownerId = $params['owner_id'];
        $roomTypeId = $params['room_type_id'];
        $checkInDate = Carbon::parse($params['check_in_date']);
        $checkOutDate = Carbon::parse($params['check_out_date']);
        $bookingType = $params['booking_type'];
        $basePrice = $params['base_price'];

        // Get applicable seasonal rules
        $rules = $this->getApplicableRules($ownerId, $roomTypeId, $checkInDate, $checkOutDate, $bookingType);

        if ($rules->isEmpty()) {
            return [
                'applied' => false,
                'final_price' => $basePrice,
                'applied_rules' => [],
                'calculation_details' => []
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
                    'type' => 'seasonal',
                    'rule_id' => $rule->id,
                    'name' => $rule->name,
                    'description' => $rule->description,
                    'season_name' => $rule->season_name,
                    'adjustment_type' => $rule->pricing_type,
                    'adjustment_value' => $this->getAdjustmentValue($rule, $bookingType),
                    'price_before' => $priceBeforeRule,
                    'price_after' => $currentPrice,
                    'date_range' => [
                        'start' => $rule->start_date->toDateString(),
                        'end' => $rule->end_date->toDateString()
                    ]
                ];

                $calculationDetails[] = [
                    'rule_type' => 'seasonal',
                    'rule_name' => $rule->name,
                    'calculation' => $this->getCalculationDescription($rule, $bookingType, $priceBeforeRule, $currentPrice),
                    'applied_at' => now()->toISOString()
                ];
            }
        }

        return [
            'applied' => !empty($appliedRules),
            'final_price' => $currentPrice,
            'applied_rules' => $appliedRules,
            'calculation_details' => $calculationDetails
        ];
    }

    /**
     * Get applicable seasonal pricing rules.
     */
    protected function getApplicableRules($ownerId, $roomTypeId, $checkInDate, $checkOutDate, $bookingType)
    {
        return SeasonalPricingRule::active()
            ->forOwner($ownerId)
            ->forRoomType($roomTypeId)
            ->where(function ($query) use ($checkInDate, $checkOutDate) {
                // Rule applies if it overlaps with the booking period
                $query->where(function ($q) use ($checkInDate, $checkOutDate) {
                    $q->where('start_date', '<=', $checkOutDate)
                      ->where('end_date', '>=', $checkInDate);
                });
            })
            ->where(function ($query) use ($checkInDate) {
                // Check if rule applies to the day of the week
                $dayOfWeek = strtolower($checkInDate->format('l'));
                $query->whereJsonContains('applicable_days', $dayOfWeek)
                      ->orWhereNull('applicable_days')
                      ->orWhere('applicable_days', '[]');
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
    protected function getCalculationDescription($rule, $bookingType, $priceBefore, $priceAfter)
    {
        $adjustmentValue = $this->getAdjustmentValue($rule, $bookingType);
        $adjustmentType = $rule->pricing_type;

        if ($adjustmentType === 'percentage') {
            $sign = $adjustmentValue >= 0 ? '+' : '';
            return "Applied {$rule->name}: {$priceBefore} {$sign}{$adjustmentValue}% = {$priceAfter}";
        } else {
            $sign = $adjustmentValue >= 0 ? '+' : '';
            return "Applied {$rule->name}: {$priceBefore} {$sign}{$adjustmentValue} = {$priceAfter}";
        }
    }

    /**
     * Get seasonal pricing preview for a date range.
     */
    public function getSeasonalPricingPreview($ownerId, $roomTypeId, $startDate, $endDate, $bookingType = 'daily')
    {
        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);
        $preview = [];

        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $rules = $this->getApplicableRules(
                $ownerId, 
                $roomTypeId, 
                $currentDate, 
                $currentDate->copy()->addDay(), 
                $bookingType
            );

            $preview[$currentDate->toDateString()] = [
                'date' => $currentDate->toDateString(),
                'day_of_week' => $currentDate->format('l'),
                'applicable_rules' => $rules->map(function ($rule) use ($bookingType) {
                    return [
                        'id' => $rule->id,
                        'name' => $rule->name,
                        'season_name' => $rule->season_name,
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
     * Create a new seasonal pricing rule.
     */
    public function createSeasonalRule($data)
    {
        // Validate date ranges
        $startDate = Carbon::parse($data['start_date']);
        $endDate = Carbon::parse($data['end_date']);

        if ($startDate->gte($endDate)) {
            throw new \InvalidArgumentException('Start date must be before end date');
        }

        // Check for overlapping rules with same priority
        $overlappingRules = SeasonalPricingRule::active()
            ->forOwner($data['owner_id'])
            ->forRoomType($data['room_type_id'] ?? null)
            ->where('priority', $data['priority'])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->where('start_date', '<=', $endDate)
                      ->where('end_date', '>=', $startDate);
                });
            })
            ->exists();

        if ($overlappingRules) {
            throw new \InvalidArgumentException('A rule with the same priority already exists for this date range');
        }

        return SeasonalPricingRule::create($data);
    }

    /**
     * Update an existing seasonal pricing rule.
     */
    public function updateSeasonalRule($ruleId, $data)
    {
        $rule = SeasonalPricingRule::findOrFail($ruleId);

        // If dates are being changed, validate them
        if (isset($data['start_date']) || isset($data['end_date'])) {
            $startDate = Carbon::parse($data['start_date'] ?? $rule->start_date);
            $endDate = Carbon::parse($data['end_date'] ?? $rule->end_date);

            if ($startDate->gte($endDate)) {
                throw new \InvalidArgumentException('Start date must be before end date');
            }
        }

        $rule->update($data);
        return $rule->fresh();
    }

    /**
     * Delete a seasonal pricing rule.
     */
    public function deleteSeasonalRule($ruleId)
    {
        $rule = SeasonalPricingRule::findOrFail($ruleId);
        return $rule->delete();
    }

    /**
     * Get seasonal pricing statistics.
     */
    public function getSeasonalPricingStats($ownerId, $startDate = null, $endDate = null)
    {
        $startDate = $startDate ? Carbon::parse($startDate) : Carbon::now()->subDays(30);
        $endDate = $endDate ? Carbon::parse($endDate) : Carbon::now();

        $rules = SeasonalPricingRule::forOwner($ownerId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->where('start_date', '<=', $endDate)
                      ->where('end_date', '>=', $startDate);
                });
            })
            ->get();

        return [
            'total_rules' => $rules->count(),
            'active_rules' => $rules->where('is_active', true)->count(),
            'inactive_rules' => $rules->where('is_active', false)->count(),
            'rules_by_season' => $rules->groupBy('season_name')->map(function ($group) {
                return $group->count();
            }),
            'average_daily_adjustment' => $rules->avg('daily_adjustment'),
            'average_hourly_adjustment' => $rules->avg('hourly_adjustment'),
            'average_monthly_adjustment' => $rules->avg('monthly_adjustment'),
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => $endDate->toDateString()
            ]
        ];
    }
}