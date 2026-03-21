<?php

namespace App\Services;

use App\Models\RoomType;
use App\Models\SeasonalPricingRule;
use App\Models\DemandPricingRule;
use App\Models\DiscountRule;
use App\Models\CorporateRate;
use App\Models\PricingLog;
use Carbon\Carbon;

class PricingEngine
{
    protected $seasonalPricingService;
    protected $demandPricingService;
    protected $discountService;
    protected $corporateRateService;

    public function __construct(
        SeasonalPricingService $seasonalPricingService,
        DemandPricingService $demandPricingService,
        DiscountService $discountService,
        CorporateRateService $corporateRateService
    ) {
        $this->seasonalPricingService = $seasonalPricingService;
        $this->demandPricingService = $demandPricingService;
        $this->discountService = $discountService;
        $this->corporateRateService = $corporateRateService;
    }

    /**
     * Calculate the final price for a booking.
     */
    public function calculatePrice($params)
    {
        $ownerId = $params['owner_id'];
        $roomTypeId = $params['room_type_id'];
        $checkInDate = Carbon::parse($params['check_in_date']);
        $checkOutDate = Carbon::parse($params['check_out_date']);
        $bookingType = $params['booking_type'] ?? 'daily';
        $numberOfRooms = $params['number_of_rooms'] ?? 1;
        $companyName = $params['company_name'] ?? null;
        $bookingId = $params['booking_id'] ?? null;

        // Get base price from room type
        $roomType = RoomType::find($roomTypeId);
        if (!$roomType) {
            throw new \Exception('Room type not found');
        }

        $basePrice = $this->getBasePriceForBookingType($roomType, $bookingType);
        $currentPrice = $basePrice;
        $appliedRules = [];
        $calculationDetails = [];

        // Step 1: Check for corporate rates first (highest priority)
        if ($companyName) {
            $corporateResult = $this->corporateRateService->applyCorporateRate([
                'owner_id' => $ownerId,
                'room_type_id' => $roomTypeId,
                'company_name' => $companyName,
                'booking_type' => $bookingType,
                'check_in_date' => $checkInDate,
                'number_of_rooms' => $numberOfRooms,
                'number_of_nights' => $checkInDate->diffInDays($checkOutDate),
                'base_price' => $currentPrice
            ]);

            if ($corporateResult['applied']) {
                $currentPrice = $corporateResult['final_price'];
                $appliedRules[] = $corporateResult['rule_info'];
                $calculationDetails[] = $corporateResult['calculation_details'];
            }
        }

        // Step 2: Apply seasonal pricing (if no corporate rate applied)
        if (empty($appliedRules) || !$this->hasCorporateRate($appliedRules)) {
            $seasonalResult = $this->seasonalPricingService->applySeasonalPricing([
                'owner_id' => $ownerId,
                'room_type_id' => $roomTypeId,
                'check_in_date' => $checkInDate,
                'check_out_date' => $checkOutDate,
                'booking_type' => $bookingType,
                'base_price' => $currentPrice
            ]);

            if ($seasonalResult['applied']) {
                $currentPrice = $seasonalResult['final_price'];
                $appliedRules = array_merge($appliedRules, $seasonalResult['applied_rules']);
                $calculationDetails[] = $seasonalResult['calculation_details'];
            }
        }

        // Step 3: Apply demand-based pricing
        $demandResult = $this->demandPricingService->applyDemandPricing([
            'owner_id' => $ownerId,
            'room_type_id' => $roomTypeId,
            'check_in_date' => $checkInDate,
            'booking_type' => $bookingType,
            'base_price' => $currentPrice,
            'days_in_advance' => Carbon::now()->diffInDays($checkInDate)
        ]);

        if ($demandResult['applied']) {
            $currentPrice = $demandResult['final_price'];
            $appliedRules = array_merge($appliedRules, $demandResult['applied_rules']);
            $calculationDetails[] = $demandResult['calculation_details'];
        }

        // Step 4: Apply discounts (last step)
        $discountResult = $this->discountService->applyDiscounts([
            'owner_id' => $ownerId,
            'room_type_id' => $roomTypeId,
            'check_in_date' => $checkInDate,
            'booking_type' => $bookingType,
            'number_of_rooms' => $numberOfRooms,
            'number_of_nights' => $checkInDate->diffInDays($checkOutDate),
            'days_in_advance' => Carbon::now()->diffInDays($checkInDate),
            'hours_before_checkin' => Carbon::now()->diffInHours($checkInDate),
            'base_price' => $currentPrice,
            'applied_rules' => $appliedRules
        ]);

        if ($discountResult['applied']) {
            $currentPrice = $discountResult['final_price'];
            $appliedRules = array_merge($appliedRules, $discountResult['applied_rules']);
            $calculationDetails[] = $discountResult['calculation_details'];
        }

        // Log the pricing calculation
        $this->logPricingCalculation([
            'booking_id' => $bookingId,
            'room_type_id' => $roomTypeId,
            'owner_id' => $ownerId,
            'booking_date' => $checkInDate,
            'booking_type' => $bookingType,
            'base_price' => $basePrice,
            'final_price' => $currentPrice,
            'applied_rules' => $appliedRules,
            'calculation_details' => $calculationDetails
        ]);

        return [
            'base_price' => $basePrice,
            'final_price' => $currentPrice,
            'total_adjustment' => $basePrice - $currentPrice,
            'discount_percentage' => $basePrice > 0 ? (($basePrice - $currentPrice) / $basePrice) * 100 : 0,
            'applied_rules' => $appliedRules,
            'calculation_details' => $calculationDetails,
            'pricing_breakdown' => $this->generatePricingBreakdown($basePrice, $currentPrice, $appliedRules)
        ];
    }

    /**
     * Get base price for a specific booking type.
     */
    protected function getBasePriceForBookingType($roomType, $bookingType)
    {
        switch ($bookingType) {
            case 'hourly':
                return $roomType->price_per_hour ?? $roomType->price;
            case 'monthly':
                return $roomType->price_per_month ?? ($roomType->price * 30);
            case 'daily':
            default:
                return $roomType->price;
        }
    }

    /**
     * Check if corporate rate was applied.
     */
    protected function hasCorporateRate($appliedRules)
    {
        return collect($appliedRules)->contains(function ($rule) {
            return isset($rule['type']) && $rule['type'] === 'corporate';
        });
    }

    /**
     * Log the pricing calculation.
     */
    protected function logPricingCalculation($data)
    {
        try {
            PricingLog::createLog($data);
        } catch (\Exception $e) {
            // Log error but don't fail the pricing calculation
            \Log::error('Failed to log pricing calculation: ' . $e->getMessage());
        }
    }

    /**
     * Generate a detailed pricing breakdown.
     */
    protected function generatePricingBreakdown($basePrice, $finalPrice, $appliedRules)
    {
        $breakdown = [
            'base_price' => $basePrice,
            'adjustments' => [],
            'final_price' => $finalPrice
        ];

        foreach ($appliedRules as $rule) {
            $adjustment = [
                'rule_type' => $rule['type'] ?? 'unknown',
                'rule_name' => $rule['name'] ?? 'Unknown Rule',
                'adjustment_type' => $rule['adjustment_type'] ?? 'unknown',
                'adjustment_value' => $rule['adjustment_value'] ?? 0,
                'price_before' => $rule['price_before'] ?? 0,
                'price_after' => $rule['price_after'] ?? 0
            ];

            $breakdown['adjustments'][] = $adjustment;
        }

        return $breakdown;
    }

    /**
     * Get pricing preview for multiple dates.
     */
    public function getPricingPreview($params)
    {
        $startDate = Carbon::parse($params['start_date']);
        $endDate = Carbon::parse($params['end_date']);
        $results = [];

        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $previewParams = array_merge($params, [
                'check_in_date' => $currentDate->toDateString(),
                'check_out_date' => $currentDate->copy()->addDay()->toDateString()
            ]);

            try {
                $pricing = $this->calculatePrice($previewParams);
                $results[$currentDate->toDateString()] = $pricing;
            } catch (\Exception $e) {
                $results[$currentDate->toDateString()] = [
                    'error' => $e->getMessage()
                ];
            }

            $currentDate->addDay();
        }

        return $results;
    }

    /**
     * Get pricing statistics for an owner.
     */
    public function getPricingStatistics($ownerId, $startDate = null, $endDate = null)
    {
        $startDate = $startDate ? Carbon::parse($startDate) : Carbon::now()->subDays(30);
        $endDate = $endDate ? Carbon::parse($endDate) : Carbon::now();

        $logs = PricingLog::forOwner($ownerId)
            ->forDateRange($startDate, $endDate)
            ->get();

        return [
            'total_calculations' => $logs->count(),
            'average_base_price' => $logs->avg('base_price'),
            'average_final_price' => $logs->avg('final_price'),
            'average_discount_percentage' => $logs->avg(function ($log) {
                return $log->getDiscountPercentage();
            }),
            'rules_usage' => [
                'seasonal' => $logs->filter(function ($log) { return $log->hasSeasonalRules(); })->count(),
                'demand' => $logs->filter(function ($log) { return $log->hasDemandRules(); })->count(),
                'discount' => $logs->filter(function ($log) { return $log->hasDiscountRules(); })->count(),
                'corporate' => $logs->filter(function ($log) { return $log->hasCorporateRates(); })->count(),
            ],
            'booking_types' => $logs->groupBy('booking_type')->map(function ($group) {
                return $group->count();
            }),
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => $endDate->toDateString()
            ]
        ];
    }
}