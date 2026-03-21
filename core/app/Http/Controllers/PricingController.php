<?php

namespace App\Http\Controllers;

use App\Services\PricingEngine;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class PricingController extends Controller
{
    protected $pricingEngine;

    public function __construct(PricingEngine $pricingEngine)
    {
        $this->pricingEngine = $pricingEngine;
    }

    /**
     * Calculate pricing for a booking.
     */
    public function calculatePricing(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_rooms' => 'required|integer|min:1',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'company_name' => 'nullable|string',
            'guest_count' => 'nullable|integer|min:1',
            'base_price' => 'required|numeric|min:0'
        ]);

        try {
            $checkInDate = Carbon::parse($request->check_in_date);
            $checkOutDate = Carbon::parse($request->check_out_date);
            $numberOfNights = $checkInDate->diffInDays($checkOutDate);

            $params = [
                'owner_id' => $request->owner_id,
                'room_type_id' => $request->room_type_id,
                'check_in_date' => $checkInDate,
                'check_out_date' => $checkOutDate,
                'number_of_rooms' => $request->number_of_rooms,
                'number_of_nights' => $numberOfNights,
                'booking_type' => $request->booking_type,
                'company_name' => $request->company_name,
                'guest_count' => $request->guest_count ?? 1,
                'base_price' => $request->base_price
            ];

            $result = $this->pricingEngine->calculateFinalPrice($params);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error calculating pricing: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pricing preview for multiple dates.
     */
    public function getPricingPreview(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'company_name' => 'nullable|string',
            'base_price' => 'required|numeric|min:0'
        ]);

        try {
            $params = [
                'owner_id' => $request->owner_id,
                'room_type_id' => $request->room_type_id,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
                'booking_type' => $request->booking_type,
                'company_name' => $request->company_name,
                'base_price' => $request->base_price
            ];

            $preview = $this->pricingEngine->getPricingPreview($params);

            return response()->json([
                'success' => true,
                'data' => $preview
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating pricing preview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pricing breakdown for a specific calculation.
     */
    public function getPricingBreakdown(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'check_in_date' => 'required|date',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'company_name' => 'nullable|string',
            'base_price' => 'required|numeric|min:0'
        ]);

        try {
            $params = [
                'owner_id' => $request->owner_id,
                'room_type_id' => $request->room_type_id,
                'check_in_date' => Carbon::parse($request->check_in_date),
                'booking_type' => $request->booking_type,
                'company_name' => $request->company_name,
                'base_price' => $request->base_price,
                'number_of_rooms' => $request->number_of_rooms ?? 1,
                'number_of_nights' => $request->number_of_nights ?? 1,
                'guest_count' => $request->guest_count ?? 1
            ];

            $breakdown = $this->pricingEngine->getPricingBreakdown($params);

            return response()->json([
                'success' => true,
                'data' => $breakdown
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating pricing breakdown: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pricing statistics for an owner.
     */
    public function getPricingStats(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        try {
            $stats = $this->pricingEngine->getPricingStats(
                $request->owner_id,
                $request->start_date,
                $request->end_date
            );

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving pricing statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pricing logs for an owner.
     */
    public function getPricingLogs(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'room_type_id' => 'nullable|integer',
            'booking_id' => 'nullable|integer',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);

        try {
            $query = \App\Models\PricingLog::forOwner($request->owner_id)
                ->with(['booking', 'roomType']);

            if ($request->start_date) {
                $query->where('created_at', '>=', Carbon::parse($request->start_date));
            }

            if ($request->end_date) {
                $query->where('created_at', '<=', Carbon::parse($request->end_date)->endOfDay());
            }

            if ($request->room_type_id) {
                $query->forRoomType($request->room_type_id);
            }

            if ($request->booking_id) {
                $query->forBooking($request->booking_id);
            }

            $logs = $query->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 20);

            return response()->json([
                'success' => true,
                'data' => $logs
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving pricing logs: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test pricing rules for a specific scenario.
     */
    public function testPricingRules(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'check_in_date' => 'required|date',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'company_name' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'test_scenarios' => 'nullable|array'
        ]);

        try {
            $baseParams = [
                'owner_id' => $request->owner_id,
                'room_type_id' => $request->room_type_id,
                'check_in_date' => Carbon::parse($request->check_in_date),
                'booking_type' => $request->booking_type,
                'company_name' => $request->company_name,
                'base_price' => $request->base_price,
                'number_of_rooms' => 1,
                'number_of_nights' => 1,
                'guest_count' => 1
            ];

            $results = [];

            // Test base scenario
            $results['base_scenario'] = $this->pricingEngine->calculateFinalPrice($baseParams);

            // Test additional scenarios if provided
            if ($request->test_scenarios) {
                foreach ($request->test_scenarios as $scenarioName => $scenarioParams) {
                    $testParams = array_merge($baseParams, $scenarioParams);
                    if (isset($testParams['check_in_date'])) {
                        $testParams['check_in_date'] = Carbon::parse($testParams['check_in_date']);
                    }
                    $results[$scenarioName] = $this->pricingEngine->calculateFinalPrice($testParams);
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'test_results' => $results,
                    'test_date' => now()->toISOString(),
                    'base_parameters' => $baseParams
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error testing pricing rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available pricing rules for an owner.
     */
    public function getAvailableRules(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer'
        ]);

        try {
            $rules = [
                'seasonal_rules' => \App\Models\SeasonalPricingRule::active()
                    ->forOwner($request->owner_id)
                    ->when($request->room_type_id, function ($query) use ($request) {
                        $query->forRoomType($request->room_type_id);
                    })
                    ->count(),
                
                'demand_rules' => \App\Models\DemandPricingRule::active()
                    ->forOwner($request->owner_id)
                    ->when($request->room_type_id, function ($query) use ($request) {
                        $query->forRoomType($request->room_type_id);
                    })
                    ->count(),
                
                'discount_rules' => \App\Models\DiscountRule::active()
                    ->forOwner($request->owner_id)
                    ->when($request->room_type_id, function ($query) use ($request) {
                        $query->forRoomType($request->room_type_id);
                    })
                    ->count(),
                
                'corporate_rates' => \App\Models\CorporateRate::active()
                    ->forOwner($request->owner_id)
                    ->when($request->room_type_id, function ($query) use ($request) {
                        $query->forRoomType($request->room_type_id);
                    })
                    ->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $rules
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving available rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate pricing configuration for an owner.
     */
    public function validatePricingConfig(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer'
        ]);

        try {
            $ownerId = $request->owner_id;
            $issues = [];
            $warnings = [];

            // Check for conflicting seasonal rules
            $seasonalRules = \App\Models\SeasonalPricingRule::active()
                ->forOwner($ownerId)
                ->get();

            foreach ($seasonalRules as $rule1) {
                foreach ($seasonalRules as $rule2) {
                    if ($rule1->id !== $rule2->id && 
                        $rule1->room_type_id === $rule2->room_type_id &&
                        $this->datesOverlap($rule1->start_date, $rule1->end_date, $rule2->start_date, $rule2->end_date)) {
                        $issues[] = "Overlapping seasonal rules found: {$rule1->name} and {$rule2->name}";
                    }
                }
            }

            // Check for very high demand pricing adjustments
            $demandRules = \App\Models\DemandPricingRule::active()
                ->forOwner($ownerId)
                ->where('adjustment_value', '>', 200)
                ->get();

            foreach ($demandRules as $rule) {
                $warnings[] = "High demand pricing adjustment ({$rule->adjustment_value}%) in rule: {$rule->name}";
            }

            // Check for very high discount percentages
            $discountRules = \App\Models\DiscountRule::active()
                ->forOwner($ownerId)
                ->where('discount_type', 'percentage')
                ->where('discount_value', '>', 50)
                ->get();

            foreach ($discountRules as $rule) {
                $warnings[] = "High discount percentage ({$rule->discount_value}%) in rule: {$rule->name}";
            }

            // Check for expired corporate rates
            $expiredRates = \App\Models\CorporateRate::active()
                ->forOwner($ownerId)
                ->where('contract_end_date', '<', now())
                ->get();

            foreach ($expiredRates as $rate) {
                $issues[] = "Expired corporate rate for {$rate->company_name}";
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'is_valid' => empty($issues),
                    'issues' => $issues,
                    'warnings' => $warnings,
                    'validation_date' => now()->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error validating pricing configuration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if two date ranges overlap.
     */
    private function datesOverlap($start1, $end1, $start2, $end2): bool
    {
        return Carbon::parse($start1)->lte(Carbon::parse($end2)) && 
               Carbon::parse($end1)->gte(Carbon::parse($start2));
    }
}