<?php

namespace App\Services;

use App\Models\DiscountRule;
use Carbon\Carbon;

class DiscountService
{
    /**
     * Apply discount rules to a booking.
     */
    public function applyDiscounts($params)
    {
        $ownerId = $params['owner_id'];
        $roomTypeId = $params['room_type_id'];
        $checkInDate = Carbon::parse($params['check_in_date']);
        $bookingType = $params['booking_type'];
        $numberOfRooms = $params['number_of_rooms'];
        $numberOfNights = $params['number_of_nights'];
        $daysInAdvance = $params['days_in_advance'];
        $hoursBeforeCheckin = $params['hours_before_checkin'];
        $basePrice = $params['base_price'];
        $appliedRules = $params['applied_rules'] ?? [];

        // Get applicable discount rules
        $rules = $this->getApplicableRules(
            $ownerId, 
            $roomTypeId, 
            $checkInDate, 
            $bookingType, 
            $numberOfRooms, 
            $numberOfNights, 
            $daysInAdvance, 
            $hoursBeforeCheckin,
            $appliedRules
        );

        if ($rules->isEmpty()) {
            return [
                'applied' => false,
                'final_price' => $basePrice,
                'applied_rules' => [],
                'calculation_details' => []
            ];
        }

        $currentPrice = $basePrice;
        $appliedDiscountRules = [];
        $calculationDetails = [];
        $totalDiscount = 0;

        // Apply rules in priority order
        foreach ($rules as $rule) {
            $priceBeforeRule = $currentPrice;
            $discountAmount = $rule->calculateDiscount($currentPrice);
            
            if ($discountAmount > 0) {
                $currentPrice = max(0, $currentPrice - $discountAmount);
                $totalDiscount += $discountAmount;
                
                $appliedDiscountRules[] = [
                    'type' => 'discount',
                    'rule_id' => $rule->id,
                    'name' => $rule->name,
                    'description' => $rule->description,
                    'discount_type' => $rule->discount_type,
                    'adjustment_type' => $rule->pricing_type,
                    'adjustment_value' => $rule->discount_value,
                    'discount_amount' => $discountAmount,
                    'price_before' => $priceBeforeRule,
                    'price_after' => $currentPrice,
                    'combinable' => $rule->combinable_with_other_discounts
                ];

                $calculationDetails[] = [
                    'rule_type' => 'discount',
                    'rule_name' => $rule->name,
                    'calculation' => $this->getCalculationDescription($rule, $priceBeforeRule, $currentPrice, $discountAmount),
                    'applied_at' => now()->toISOString()
                ];

                // If rule is not combinable, stop applying further discounts
                if (!$rule->combinable_with_other_discounts) {
                    break;
                }
            }
        }

        return [
            'applied' => !empty($appliedDiscountRules),
            'final_price' => $currentPrice,
            'applied_rules' => $appliedDiscountRules,
            'calculation_details' => $calculationDetails,
            'total_discount' => $totalDiscount
        ];
    }

    /**
     * Get applicable discount rules.
     */
    protected function getApplicableRules($ownerId, $roomTypeId, $checkInDate, $bookingType, $numberOfRooms, $numberOfNights, $daysInAdvance, $hoursBeforeCheckin, $appliedRules)
    {
        $dayOfWeek = strtolower($checkInDate->format('l'));

        return DiscountRule::active()
            ->forOwner($ownerId)
            ->forRoomType($roomTypeId)
            ->validForDate($checkInDate)
            ->where(function ($query) use ($bookingType) {
                // Check if rule applies to this booking type
                $query->whereJsonContains('applicable_booking_types', $bookingType)
                      ->orWhereNull('applicable_booking_types')
                      ->orWhere('applicable_booking_types', '[]');
            })
            ->where(function ($query) use ($dayOfWeek) {
                // Check if rule applies to the day of the week
                $query->whereJsonContains('applicable_days', $dayOfWeek)
                      ->orWhereNull('applicable_days')
                      ->orWhere('applicable_days', '[]');
            })
            ->where(function ($query) use ($numberOfRooms, $numberOfNights, $daysInAdvance, $hoursBeforeCheckin) {
                $query->where(function ($q) use ($daysInAdvance) {
                    // Early bird discount
                    $q->where('discount_type', 'early_bird')
                      ->where('days_in_advance_min', '<=', $daysInAdvance)
                      ->where(function ($subQ) use ($daysInAdvance) {
                          $subQ->whereNull('days_in_advance_max')
                               ->orWhere('days_in_advance_max', '>=', $daysInAdvance);
                      });
                })->orWhere(function ($q) use ($hoursBeforeCheckin) {
                    // Last minute discount
                    $q->where('discount_type', 'last_minute')
                      ->where('hours_before_checkin', '>=', $hoursBeforeCheckin);
                })->orWhere(function ($q) use ($numberOfRooms) {
                    // Group booking discount
                    $q->where('discount_type', 'group_booking')
                      ->where('minimum_rooms', '<=', $numberOfRooms);
                })->orWhere(function ($q) use ($numberOfNights) {
                    // Length of stay discount
                    $q->where('discount_type', 'length_of_stay')
                      ->where('minimum_nights', '<=', $numberOfNights);
                })->orWhere(function ($q) {
                    // General discount (no specific conditions)
                    $q->where('discount_type', 'general');
                });
            })
            ->where(function ($query) use ($appliedRules) {
                // Check if we can combine with already applied rules
                if (!empty($appliedRules)) {
                    $hasCorporateRate = collect($appliedRules)->contains(function ($rule) {
                        return isset($rule['type']) && $rule['type'] === 'corporate';
                    });

                    if ($hasCorporateRate) {
                        // If corporate rate is applied, only allow combinable discounts
                        $query->where('combinable_with_other_discounts', true);
                    }
                }
            })
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get a human-readable calculation description.
     */
    protected function getCalculationDescription($rule, $priceBefore, $priceAfter, $discountAmount)
    {
        $discountType = ucfirst(str_replace('_', ' ', $rule->discount_type));
        
        if ($rule->pricing_type === 'percentage') {
            return "Applied {$discountType} ({$rule->discount_value}%): {$priceBefore} - {$discountAmount} = {$priceAfter}";
        } else {
            return "Applied {$discountType} (${$rule->discount_value}): {$priceBefore} - {$discountAmount} = {$priceAfter}";
        }
    }

    /**
     * Get discount preview for a booking.
     */
    public function getDiscountPreview($params)
    {
        $ownerId = $params['owner_id'];
        $roomTypeId = $params['room_type_id'];
        $checkInDate = Carbon::parse($params['check_in_date']);
        $bookingType = $params['booking_type'] ?? 'daily';
        $numberOfRooms = $params['number_of_rooms'] ?? 1;
        $numberOfNights = $params['number_of_nights'] ?? 1;
        $daysInAdvance = Carbon::now()->diffInDays($checkInDate);
        $hoursBeforeCheckin = Carbon::now()->diffInHours($checkInDate);

        $rules = $this->getApplicableRules(
            $ownerId, 
            $roomTypeId, 
            $checkInDate, 
            $bookingType, 
            $numberOfRooms, 
            $numberOfNights, 
            $daysInAdvance, 
            $hoursBeforeCheckin,
            []
        );

        return [
            'available_discounts' => $rules->map(function ($rule) use ($params) {
                $basePrice = $params['base_price'] ?? 100; // Default for preview
                $discountAmount = $rule->calculateDiscount($basePrice);
                
                return [
                    'id' => $rule->id,
                    'name' => $rule->name,
                    'description' => $rule->description,
                    'discount_type' => $rule->discount_type,
                    'discount_type_label' => ucfirst(str_replace('_', ' ', $rule->discount_type)),
                    'pricing_type' => $rule->pricing_type,
                    'discount_value' => $rule->discount_value,
                    'estimated_discount' => $discountAmount,
                    'estimated_percentage' => $basePrice > 0 ? ($discountAmount / $basePrice) * 100 : 0,
                    'combinable' => $rule->combinable_with_other_discounts,
                    'priority' => $rule->priority,
                    'valid_from' => $rule->valid_from?->toDateString(),
                    'valid_until' => $rule->valid_until?->toDateString(),
                    'conditions' => $this->getDiscountConditions($rule)
                ];
            })->toArray(),
            'booking_details' => [
                'check_in_date' => $checkInDate->toDateString(),
                'booking_type' => $bookingType,
                'number_of_rooms' => $numberOfRooms,
                'number_of_nights' => $numberOfNights,
                'days_in_advance' => $daysInAdvance,
                'hours_before_checkin' => $hoursBeforeCheckin
            ]
        ];
    }

    /**
     * Get discount conditions for display.
     */
    protected function getDiscountConditions($rule)
    {
        $conditions = [];

        switch ($rule->discount_type) {
            case 'early_bird':
                $conditions[] = "Book at least {$rule->days_in_advance_min} days in advance";
                if ($rule->days_in_advance_max) {
                    $conditions[] = "Book no more than {$rule->days_in_advance_max} days in advance";
                }
                break;

            case 'last_minute':
                $conditions[] = "Book within {$rule->hours_before_checkin} hours of check-in";
                break;

            case 'group_booking':
                $conditions[] = "Minimum {$rule->minimum_rooms} rooms";
                break;

            case 'length_of_stay':
                $conditions[] = "Minimum {$rule->minimum_nights} nights";
                break;
        }

        if ($rule->minimum_rooms && $rule->discount_type !== 'group_booking') {
            $conditions[] = "Minimum {$rule->minimum_rooms} rooms";
        }

        if ($rule->minimum_nights && $rule->discount_type !== 'length_of_stay') {
            $conditions[] = "Minimum {$rule->minimum_nights} nights";
        }

        if (!empty($rule->applicable_booking_types)) {
            $conditions[] = "Applies to: " . implode(', ', $rule->applicable_booking_types);
        }

        if (!empty($rule->applicable_days)) {
            $conditions[] = "Valid on: " . implode(', ', array_map('ucfirst', $rule->applicable_days));
        }

        if ($rule->valid_from || $rule->valid_until) {
            $dateRange = '';
            if ($rule->valid_from) {
                $dateRange .= "from " . $rule->valid_from->format('M j, Y');
            }
            if ($rule->valid_until) {
                $dateRange .= ($dateRange ? ' ' : '') . "until " . $rule->valid_until->format('M j, Y');
            }
            $conditions[] = "Valid " . $dateRange;
        }

        return $conditions;
    }

    /**
     * Create a new discount rule.
     */
    public function createDiscountRule($data)
    {
        // Validate date ranges if provided
        if (isset($data['valid_from']) && isset($data['valid_until'])) {
            $validFrom = Carbon::parse($data['valid_from']);
            $validUntil = Carbon::parse($data['valid_until']);

            if ($validFrom->gte($validUntil)) {
                throw new \InvalidArgumentException('Valid from date must be before valid until date');
            }
        }

        // Validate discount type specific fields
        $this->validateDiscountTypeFields($data);

        return DiscountRule::create($data);
    }

    /**
     * Update an existing discount rule.
     */
    public function updateDiscountRule($ruleId, $data)
    {
        $rule = DiscountRule::findOrFail($ruleId);

        // Validate date ranges if they're being changed
        if (isset($data['valid_from']) || isset($data['valid_until'])) {
            $validFrom = Carbon::parse($data['valid_from'] ?? $rule->valid_from);
            $validUntil = Carbon::parse($data['valid_until'] ?? $rule->valid_until);

            if ($validFrom && $validUntil && $validFrom->gte($validUntil)) {
                throw new \InvalidArgumentException('Valid from date must be before valid until date');
            }
        }

        // Validate discount type specific fields
        if (isset($data['discount_type'])) {
            $this->validateDiscountTypeFields(array_merge($rule->toArray(), $data));
        }

        $rule->update($data);
        return $rule->fresh();
    }

    /**
     * Validate discount type specific fields.
     */
    protected function validateDiscountTypeFields($data)
    {
        switch ($data['discount_type']) {
            case 'early_bird':
                if (!isset($data['days_in_advance_min']) || $data['days_in_advance_min'] < 1) {
                    throw new \InvalidArgumentException('Early bird discount requires minimum days in advance');
                }
                break;

            case 'last_minute':
                if (!isset($data['hours_before_checkin']) || $data['hours_before_checkin'] < 1) {
                    throw new \InvalidArgumentException('Last minute discount requires hours before check-in');
                }
                break;

            case 'group_booking':
                if (!isset($data['minimum_rooms']) || $data['minimum_rooms'] < 2) {
                    throw new \InvalidArgumentException('Group booking discount requires minimum 2 rooms');
                }
                break;

            case 'length_of_stay':
                if (!isset($data['minimum_nights']) || $data['minimum_nights'] < 2) {
                    throw new \InvalidArgumentException('Length of stay discount requires minimum 2 nights');
                }
                break;
        }
    }

    /**
     * Delete a discount rule.
     */
    public function deleteDiscountRule($ruleId)
    {
        $rule = DiscountRule::findOrFail($ruleId);
        return $rule->delete();
    }

    /**
     * Get discount statistics.
     */
    public function getDiscountStats($ownerId, $startDate = null, $endDate = null)
    {
        $startDate = $startDate ? Carbon::parse($startDate) : Carbon::now()->subDays(30);
        $endDate = $endDate ? Carbon::parse($endDate) : Carbon::now();

        $rules = DiscountRule::forOwner($ownerId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->whereNull('valid_from')
                      ->orWhere('valid_from', '<=', $endDate);
                })->where(function ($q) use ($startDate, $endDate) {
                    $q->whereNull('valid_until')
                      ->orWhere('valid_until', '>=', $startDate);
                });
            })
            ->get();

        return [
            'total_rules' => $rules->count(),
            'active_rules' => $rules->where('is_active', true)->count(),
            'inactive_rules' => $rules->where('is_active', false)->count(),
            'rules_by_type' => $rules->groupBy('discount_type')->map(function ($group) {
                return $group->count();
            }),
            'combinable_rules' => $rules->where('combinable_with_other_discounts', true)->count(),
            'non_combinable_rules' => $rules->where('combinable_with_other_discounts', false)->count(),
            'average_discount_percentage' => $rules->where('pricing_type', 'percentage')->avg('discount_value'),
            'average_discount_amount' => $rules->where('pricing_type', 'fixed')->avg('discount_value'),
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => $endDate->toDateString()
            ]
        ];
    }
}