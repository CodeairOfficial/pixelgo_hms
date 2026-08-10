<?php

namespace App\Http\Controllers;

use App\Models\DemandPricingRule;
use App\Services\DemandPricingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DemandPricingController extends Controller
{
    protected $demandPricingService;

    public function __construct(DemandPricingService $demandPricingService)
    {
        $this->demandPricingService = $demandPricingService;
    }

    /**
     * Display a listing of demand pricing rules.
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);

        try {
            $query = DemandPricingRule::forOwner($request->owner_id)
                ->with(['roomType']);

            if ($request->has('room_type_id')) {
                $query->forRoomType($request->room_type_id);
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            $rules = $query->orderBy('occupancy_threshold_min')
                ->paginate($request->per_page ?? 20);

            return response()->json([
                'success' => true,
                'data' => $rules
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving demand pricing rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created demand pricing rule.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'occupancy_threshold_min' => 'required|numeric|min:0|max:100',
            'occupancy_threshold_max' => 'required|numeric|min:0|max:100|gte:occupancy_threshold_min',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'time_based_rules' => 'nullable|array',
            'priority' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        try {
            $rule = $this->demandPricingService->createDemandRule($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Demand pricing rule created successfully',
                'data' => $rule->load('roomType')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating demand pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified demand pricing rule.
     */
    public function show($id): JsonResponse
    {
        try {
            $rule = DemandPricingRule::with(['roomType'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $rule
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Demand pricing rule not found'
            ], 404);
        }
    }

    /**
     * Update the specified demand pricing rule.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'occupancy_threshold_min' => 'sometimes|numeric|min:0|max:100',
            'occupancy_threshold_max' => 'sometimes|numeric|min:0|max:100',
            'adjustment_type' => 'sometimes|in:percentage,fixed',
            'adjustment_value' => 'sometimes|numeric',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'time_based_rules' => 'nullable|array',
            'priority' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        try {
            $rule = $this->demandPricingService->updateDemandRule($id, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Demand pricing rule updated successfully',
                'data' => $rule->load('roomType')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating demand pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified demand pricing rule.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->demandPricingService->deleteDemandRule($id);

            return response()->json([
                'success' => true,
                'message' => 'Demand pricing rule deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting demand pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current occupancy data.
     */
    public function getCurrentOccupancy(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'date' => 'nullable|date'
        ]);

        try {
            $occupancyData = $this->demandPricingService->getRealTimeOccupancy(
                $request->owner_id,
                $request->room_type_id,
                $request->date ? Carbon::parse($request->date) : Carbon::now()
            );

            return response()->json([
                'success' => true,
                'data' => $occupancyData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving occupancy data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get demand pricing preview for a date range.
     */
    public function getPreview(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'base_price' => 'required|numeric|min:0'
        ]);

        try {
            $preview = $this->demandPricingService->getDemandPricingPreview([
                'owner_id' => $request->owner_id,
                'room_type_id' => $request->room_type_id,
                'start_date' => Carbon::parse($request->start_date),
                'end_date' => Carbon::parse($request->end_date),
                'base_price' => $request->base_price
            ]);

            return response()->json([
                'success' => true,
                'data' => $preview
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating demand pricing preview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get demand pricing statistics.
     */
    public function getStats(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        try {
            $stats = $this->demandPricingService->getDemandPricingStats(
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
                'message' => 'Error retrieving demand pricing statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get applicable demand rules for current occupancy.
     */
    public function getApplicableRules(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'date' => 'nullable|date',
            'current_occupancy' => 'nullable|numeric|min:0|max:100'
        ]);

        try {
            $date = $request->date ? Carbon::parse($request->date) : Carbon::now();
            $occupancy = $request->current_occupancy;

            // If occupancy not provided, calculate it
            if ($occupancy === null) {
                $occupancyData = $this->demandPricingService->getRealTimeOccupancy(
                    $request->owner_id,
                    $request->room_type_id,
                    $date
                );
                $occupancy = $occupancyData['occupancy_percentage'];
            }

            $rules = $this->demandPricingService->getApplicableRules(
                $request->owner_id,
                $request->room_type_id,
                $date,
                $occupancy
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'current_occupancy' => $occupancy,
                    'date' => $date->toDateString(),
                    'applicable_rules' => $rules->map(function ($rule) {
                        return [
                            'id' => $rule->id,
                            'name' => $rule->name,
                            'description' => $rule->description,
                            'occupancy_threshold_min' => $rule->occupancy_threshold_min,
                            'occupancy_threshold_max' => $rule->occupancy_threshold_max,
                            'adjustment_type' => $rule->adjustment_type,
                            'adjustment_value' => $rule->adjustment_value,
                            'priority' => $rule->priority
                        ];
                    })->values()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving applicable demand rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get occupancy trends for analytics.
     */
    public function getOccupancyTrends(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'interval' => 'nullable|in:daily,weekly,monthly'
        ]);

        try {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            $interval = $request->interval ?? 'daily';

            $trends = [];
            $current = $startDate->copy();

            while ($current->lte($endDate)) {
                $occupancyData = $this->demandPricingService->getRealTimeOccupancy(
                    $request->owner_id,
                    $request->room_type_id,
                    $current
                );

                $trends[] = [
                    'date' => $current->toDateString(),
                    'occupancy_percentage' => $occupancyData['occupancy_percentage'],
                    'total_rooms' => $occupancyData['total_rooms'],
                    'occupied_rooms' => $occupancyData['occupied_rooms'],
                    'available_rooms' => $occupancyData['available_rooms']
                ];

                switch ($interval) {
                    case 'weekly':
                        $current->addWeek();
                        break;
                    case 'monthly':
                        $current->addMonth();
                        break;
                    default:
                        $current->addDay();
                        break;
                }
            }

            // Calculate averages and insights
            $avgOccupancy = collect($trends)->avg('occupancy_percentage');
            $maxOccupancy = collect($trends)->max('occupancy_percentage');
            $minOccupancy = collect($trends)->min('occupancy_percentage');

            return response()->json([
                'success' => true,
                'data' => [
                    'trends' => $trends,
                    'summary' => [
                        'average_occupancy' => round($avgOccupancy, 2),
                        'maximum_occupancy' => $maxOccupancy,
                        'minimum_occupancy' => $minOccupancy,
                        'total_data_points' => count($trends)
                    ],
                    'period' => [
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'interval' => $interval
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving occupancy trends: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Simulate demand pricing for different occupancy scenarios.
     */
    public function simulatePricing(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'base_price' => 'required|numeric|min:0',
            'date' => 'nullable|date',
            'occupancy_scenarios' => 'required|array',
            'occupancy_scenarios.*' => 'numeric|min:0|max:100'
        ]);

        try {
            $date = $request->date ? Carbon::parse($request->date) : Carbon::now();
            $simulations = [];

            foreach ($request->occupancy_scenarios as $occupancy) {
                $params = [
                    'owner_id' => $request->owner_id,
                    'room_type_id' => $request->room_type_id,
                    'check_in_date' => $date,
                    'base_price' => $request->base_price,
                    'current_occupancy' => $occupancy
                ];

                $result = $this->demandPricingService->applyDemandPricing($params);

                $simulations[] = [
                    'occupancy_percentage' => $occupancy,
                    'base_price' => $request->base_price,
                    'adjusted_price' => $result['final_price'],
                    'price_change' => $result['final_price'] - $request->base_price,
                    'price_change_percentage' => $request->base_price > 0 
                        ? (($result['final_price'] - $request->base_price) / $request->base_price) * 100 
                        : 0,
                    'applied_rule' => $result['applied'] ? $result['rule_info'] : null
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'simulations' => $simulations,
                    'base_parameters' => [
                        'owner_id' => $request->owner_id,
                        'room_type_id' => $request->room_type_id,
                        'base_price' => $request->base_price,
                        'date' => $date->toDateString()
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error simulating demand pricing: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of a demand pricing rule.
     */
    public function toggleActive($id): JsonResponse
    {
        try {
            $rule = DemandPricingRule::findOrFail($id);
            $rule->is_active = !$rule->is_active;
            $rule->save();

            return response()->json([
                'success' => true,
                'message' => 'Demand pricing rule status updated successfully',
                'data' => [
                    'id' => $rule->id,
                    'is_active' => $rule->is_active
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error toggling demand pricing rule status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update demand pricing rules.
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'rule_ids' => 'required|array',
            'rule_ids.*' => 'integer',
            'updates' => 'required|array',
            'updates.is_active' => 'sometimes|boolean',
            'updates.priority' => 'sometimes|integer|min:1|max:10',
            'updates.adjustment_value' => 'sometimes|numeric'
        ]);

        try {
            $updatedRules = [];
            
            foreach ($request->rule_ids as $ruleId) {
                $rule = $this->demandPricingService->updateDemandRule($ruleId, $request->updates);
                $updatedRules[] = $rule;
            }

            return response()->json([
                'success' => true,
                'message' => 'Demand pricing rules updated successfully',
                'data' => [
                    'updated_count' => count($updatedRules),
                    'rules' => $updatedRules
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error bulk updating demand pricing rules: ' . $e->getMessage()
            ], 500);
        }
    }
}