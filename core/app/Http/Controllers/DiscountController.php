<?php

namespace App\Http\Controllers;

use App\Models\DiscountRule;
use App\Services\DiscountService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DiscountController extends Controller
{
    protected $discountService;

    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
    }

    /**
     * Display a listing of discount rules.
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'discount_type' => 'nullable|in:early_bird,last_minute,group_booking,length_of_stay,day_of_week,percentage,fixed',
            'is_active' => 'nullable|boolean',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);

        try {
            $query = DiscountRule::forOwner($request->owner_id)
                ->with(['roomType']);

            if ($request->has('room_type_id')) {
                $query->forRoomType($request->room_type_id);
            }

            if ($request->has('discount_type')) {
                $query->forDiscountType($request->discount_type);
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            $rules = $query->orderBy('priority', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 20);

            return response()->json([
                'success' => true,
                'data' => $rules
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving discount rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created discount rule.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:early_bird,last_minute,group_booking,length_of_stay,day_of_week,percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'applicable_booking_types' => 'nullable|array',
            'applicable_booking_types.*' => 'in:daily,hourly,monthly',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'minimum_advance_days' => 'nullable|integer|min:0',
            'maximum_advance_days' => 'nullable|integer|min:0',
            'minimum_rooms' => 'nullable|integer|min:1',
            'minimum_nights' => 'nullable|integer|min:1',
            'maximum_discount_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        try {
            $rule = $this->discountService->createDiscountRule($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Discount rule created successfully',
                'data' => $rule->load('roomType')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating discount rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified discount rule.
     */
    public function show($id): JsonResponse
    {
        try {
            $rule = DiscountRule::with(['roomType'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $rule
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Discount rule not found'
            ], 404);
        }
    }

    /**
     * Update the specified discount rule.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'discount_type' => 'sometimes|in:early_bird,last_minute,group_booking,length_of_stay,day_of_week,percentage,fixed',
            'discount_value' => 'sometimes|numeric|min:0',
            'applicable_booking_types' => 'nullable|array',
            'applicable_booking_types.*' => 'in:daily,hourly,monthly',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'minimum_advance_days' => 'nullable|integer|min:0',
            'maximum_advance_days' => 'nullable|integer|min:0',
            'minimum_rooms' => 'nullable|integer|min:1',
            'minimum_nights' => 'nullable|integer|min:1',
            'maximum_discount_amount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'priority' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        try {
            $rule = $this->discountService->updateDiscountRule($id, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Discount rule updated successfully',
                'data' => $rule->load('roomType')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating discount rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified discount rule.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->discountService->deleteDiscountRule($id);

            return response()->json([
                'success' => true,
                'message' => 'Discount rule deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting discount rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get discount preview for a booking.
     */
    public function getPreview(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'check_in_date' => 'required|date',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'number_of_rooms' => 'required|integer|min:1',
            'number_of_nights' => 'required|integer|min:1',
            'base_price' => 'required|numeric|min:0',
            'booking_date' => 'nullable|date'
        ]);

        try {
            $params = [
                'owner_id' => $request->owner_id,
                'room_type_id' => $request->room_type_id,
                'check_in_date' => Carbon::parse($request->check_in_date),
                'booking_type' => $request->booking_type,
                'number_of_rooms' => $request->number_of_rooms,
                'number_of_nights' => $request->number_of_nights,
                'base_price' => $request->base_price,
                'booking_date' => $request->booking_date ? Carbon::parse($request->booking_date) : Carbon::now()
            ];

            $preview = $this->discountService->getDiscountPreview($params);

            return response()->json([
                'success' => true,
                'data' => $preview
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating discount preview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get discount statistics.
     */
    public function getStats(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        try {
            $stats = $this->discountService->getDiscountStats(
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
                'message' => 'Error retrieving discount statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get applicable discount rules for a booking scenario.
     */
    public function getApplicableRules(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'check_in_date' => 'required|date',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'number_of_rooms' => 'required|integer|min:1',
            'number_of_nights' => 'required|integer|min:1',
            'booking_date' => 'nullable|date'
        ]);

        try {
            $checkInDate = Carbon::parse($request->check_in_date);
            $bookingDate = $request->booking_date ? Carbon::parse($request->booking_date) : Carbon::now();
            $dayOfWeek = strtolower($checkInDate->format('l'));
            $advanceDays = $bookingDate->diffInDays($checkInDate);

            $rules = $this->discountService->getApplicableRules(
                $request->owner_id,
                $request->room_type_id,
                $checkInDate,
                $request->booking_type,
                $request->number_of_rooms,
                $request->number_of_nights,
                $advanceDays
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'booking_details' => [
                        'check_in_date' => $checkInDate->toDateString(),
                        'booking_date' => $bookingDate->toDateString(),
                        'day_of_week' => $dayOfWeek,
                        'advance_days' => $advanceDays,
                        'booking_type' => $request->booking_type,
                        'number_of_rooms' => $request->number_of_rooms,
                        'number_of_nights' => $request->number_of_nights
                    ],
                    'applicable_rules' => $rules->map(function ($rule) {
                        return [
                            'id' => $rule->id,
                            'name' => $rule->name,
                            'description' => $rule->description,
                            'discount_type' => $rule->discount_type,
                            'discount_value' => $rule->discount_value,
                            'priority' => $rule->priority,
                            'maximum_discount_amount' => $rule->maximum_discount_amount
                        ];
                    })->values()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving applicable discount rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get discount rules by type.
     */
    public function getByType(Request $request, $type): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'is_active' => 'nullable|boolean'
        ]);

        $validTypes = ['early_bird', 'last_minute', 'group_booking', 'length_of_stay', 'day_of_week', 'percentage', 'fixed'];
        
        if (!in_array($type, $validTypes)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid discount type'
            ], 400);
        }

        try {
            $query = DiscountRule::active()
                ->forOwner($request->owner_id)
                ->forDiscountType($type)
                ->with(['roomType']);

            if ($request->has('room_type_id')) {
                $query->forRoomType($request->room_type_id);
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            $rules = $query->orderBy('priority', 'desc')
                ->orderBy('discount_value', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'discount_type' => $type,
                    'total_rules' => $rules->count(),
                    'rules' => $rules
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving discount rules by type: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test discount calculation for different scenarios.
     */
    public function testDiscountCalculation(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'base_price' => 'required|numeric|min:0',
            'test_scenarios' => 'required|array',
            'test_scenarios.*.check_in_date' => 'required|date',
            'test_scenarios.*.booking_type' => 'required|in:daily,hourly,monthly',
            'test_scenarios.*.number_of_rooms' => 'required|integer|min:1',
            'test_scenarios.*.number_of_nights' => 'required|integer|min:1',
            'test_scenarios.*.booking_date' => 'nullable|date',
            'test_scenarios.*.scenario_name' => 'required|string'
        ]);

        try {
            $results = [];

            foreach ($request->test_scenarios as $scenario) {
                $params = [
                    'owner_id' => $request->owner_id,
                    'room_type_id' => $request->room_type_id,
                    'check_in_date' => Carbon::parse($scenario['check_in_date']),
                    'booking_type' => $scenario['booking_type'],
                    'number_of_rooms' => $scenario['number_of_rooms'],
                    'number_of_nights' => $scenario['number_of_nights'],
                    'base_price' => $request->base_price,
                    'booking_date' => isset($scenario['booking_date']) 
                        ? Carbon::parse($scenario['booking_date']) 
                        : Carbon::now()
                ];

                $discountResult = $this->discountService->applyDiscounts($params);

                $results[] = [
                    'scenario_name' => $scenario['scenario_name'],
                    'scenario_params' => $scenario,
                    'base_price' => $request->base_price,
                    'final_price' => $discountResult['final_price'],
                    'total_discount' => $request->base_price - $discountResult['final_price'],
                    'discount_percentage' => $request->base_price > 0 
                        ? (($request->base_price - $discountResult['final_price']) / $request->base_price) * 100 
                        : 0,
                    'applied_discounts' => $discountResult['applied_discounts'],
                    'calculation_details' => $discountResult['calculation_details']
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'test_results' => $results,
                    'test_date' => now()->toISOString(),
                    'base_parameters' => [
                        'owner_id' => $request->owner_id,
                        'room_type_id' => $request->room_type_id,
                        'base_price' => $request->base_price
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error testing discount calculation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of a discount rule.
     */
    public function toggleActive($id): JsonResponse
    {
        try {
            $rule = DiscountRule::findOrFail($id);
            $rule->is_active = !$rule->is_active;
            $rule->save();

            return response()->json([
                'success' => true,
                'message' => 'Discount rule status updated successfully',
                'data' => [
                    'id' => $rule->id,
                    'is_active' => $rule->is_active
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error toggling discount rule status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update discount rules.
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'rule_ids' => 'required|array',
            'rule_ids.*' => 'integer',
            'updates' => 'required|array',
            'updates.is_active' => 'sometimes|boolean',
            'updates.priority' => 'sometimes|integer|min:1|max:10',
            'updates.discount_value' => 'sometimes|numeric|min:0'
        ]);

        try {
            $updatedRules = [];
            
            foreach ($request->rule_ids as $ruleId) {
                $rule = $this->discountService->updateDiscountRule($ruleId, $request->updates);
                $updatedRules[] = $rule;
            }

            return response()->json([
                'success' => true,
                'message' => 'Discount rules updated successfully',
                'data' => [
                    'updated_count' => count($updatedRules),
                    'rules' => $updatedRules
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error bulk updating discount rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Duplicate a discount rule.
     */
    public function duplicate(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        try {
            $originalRule = DiscountRule::findOrFail($id);
            
            $newRuleData = $originalRule->toArray();
            unset($newRuleData['id'], $newRuleData['created_at'], $newRuleData['updated_at']);
            
            $newRuleData['name'] = $request->name;

            $newRule = $this->discountService->createDiscountRule($newRuleData);

            return response()->json([
                'success' => true,
                'message' => 'Discount rule duplicated successfully',
                'data' => $newRule->load('roomType')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error duplicating discount rule: ' . $e->getMessage()
            ], 500);
        }
    }
}