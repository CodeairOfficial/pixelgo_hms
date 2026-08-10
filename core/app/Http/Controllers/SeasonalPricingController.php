<?php

namespace App\Http\Controllers;

use App\Models\SeasonalPricingRule;
use App\Services\SeasonalPricingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class SeasonalPricingController extends Controller
{
    protected $seasonalPricingService;

    public function __construct(SeasonalPricingService $seasonalPricingService)
    {
        $this->seasonalPricingService = $seasonalPricingService;
    }

    /**
     * Display a listing of seasonal pricing rules.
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
            $query = SeasonalPricingRule::forOwner($request->owner_id)
                ->with(['roomType']);

            if ($request->has('room_type_id')) {
                $query->forRoomType($request->room_type_id);
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            $rules = $query->orderBy('start_date')
                ->paginate($request->per_page ?? 20);

            return response()->json([
                'success' => true,
                'data' => $rules
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving seasonal pricing rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created seasonal pricing rule.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'minimum_stay' => 'nullable|integer|min:1',
            'maximum_stay' => 'nullable|integer|min:1',
            'priority' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        try {
            $rule = $this->seasonalPricingService->createSeasonalRule($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Seasonal pricing rule created successfully',
                'data' => $rule->load('roomType')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating seasonal pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified seasonal pricing rule.
     */
    public function show($id): JsonResponse
    {
        try {
            $rule = SeasonalPricingRule::with(['roomType'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $rule
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Seasonal pricing rule not found'
            ], 404);
        }
    }

    /**
     * Update the specified seasonal pricing rule.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
            'adjustment_type' => 'sometimes|in:percentage,fixed',
            'adjustment_value' => 'sometimes|numeric',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'minimum_stay' => 'nullable|integer|min:1',
            'maximum_stay' => 'nullable|integer|min:1',
            'priority' => 'nullable|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        try {
            $rule = $this->seasonalPricingService->updateSeasonalRule($id, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Seasonal pricing rule updated successfully',
                'data' => $rule->load('roomType')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating seasonal pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified seasonal pricing rule.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->seasonalPricingService->deleteSeasonalRule($id);

            return response()->json([
                'success' => true,
                'message' => 'Seasonal pricing rule deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting seasonal pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get seasonal pricing preview for a date range.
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
            $preview = $this->seasonalPricingService->getSeasonalPricingPreview([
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
                'message' => 'Error generating seasonal pricing preview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get seasonal pricing statistics.
     */
    public function getStats(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        try {
            $stats = $this->seasonalPricingService->getSeasonalPricingStats(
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
                'message' => 'Error retrieving seasonal pricing statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get applicable seasonal rules for a specific date.
     */
    public function getApplicableRules(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'date' => 'required|date',
            'stay_length' => 'nullable|integer|min:1'
        ]);

        try {
            $date = Carbon::parse($request->date);
            $stayLength = $request->stay_length ?? 1;

            $rules = $this->seasonalPricingService->getApplicableRules(
                $request->owner_id,
                $request->room_type_id,
                $date,
                $stayLength
            );

            return response()->json([
                'success' => true,
                'data' => $rules->map(function ($rule) {
                    return [
                        'id' => $rule->id,
                        'name' => $rule->name,
                        'description' => $rule->description,
                        'adjustment_type' => $rule->adjustment_type,
                        'adjustment_value' => $rule->adjustment_value,
                        'start_date' => $rule->start_date->toDateString(),
                        'end_date' => $rule->end_date->toDateString(),
                        'applicable_days' => $rule->applicable_days,
                        'priority' => $rule->priority
                    ];
                })
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving applicable seasonal rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update seasonal pricing rules.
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
                $rule = $this->seasonalPricingService->updateSeasonalRule($ruleId, $request->updates);
                $updatedRules[] = $rule;
            }

            return response()->json([
                'success' => true,
                'message' => 'Seasonal pricing rules updated successfully',
                'data' => [
                    'updated_count' => count($updatedRules),
                    'rules' => $updatedRules
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error bulk updating seasonal pricing rules: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Duplicate a seasonal pricing rule.
     */
    public function duplicate(Request $request, $id): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date'
        ]);

        try {
            $originalRule = SeasonalPricingRule::findOrFail($id);
            
            $newRuleData = $originalRule->toArray();
            unset($newRuleData['id'], $newRuleData['created_at'], $newRuleData['updated_at']);
            
            $newRuleData['name'] = $request->name;
            $newRuleData['start_date'] = $request->start_date;
            $newRuleData['end_date'] = $request->end_date;

            $newRule = $this->seasonalPricingService->createSeasonalRule($newRuleData);

            return response()->json([
                'success' => true,
                'message' => 'Seasonal pricing rule duplicated successfully',
                'data' => $newRule->load('roomType')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error duplicating seasonal pricing rule: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of a seasonal pricing rule.
     */
    public function toggleActive($id): JsonResponse
    {
        try {
            $rule = SeasonalPricingRule::findOrFail($id);
            $rule->is_active = !$rule->is_active;
            $rule->save();

            return response()->json([
                'success' => true,
                'message' => 'Seasonal pricing rule status updated successfully',
                'data' => [
                    'id' => $rule->id,
                    'is_active' => $rule->is_active
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error toggling seasonal pricing rule status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get seasonal pricing calendar view.
     */
    public function getCalendarView(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'year' => 'required|integer|min:2020|max:2030',
            'month' => 'nullable|integer|min:1|max:12'
        ]);

        try {
            $year = $request->year;
            $month = $request->month;
            
            $startDate = $month ? Carbon::create($year, $month, 1) : Carbon::create($year, 1, 1);
            $endDate = $month ? $startDate->copy()->endOfMonth() : Carbon::create($year, 12, 31);

            $query = SeasonalPricingRule::active()
                ->forOwner($request->owner_id)
                ->where(function ($q) use ($startDate, $endDate) {
                    $q->where(function ($subQ) use ($startDate, $endDate) {
                        $subQ->whereBetween('start_date', [$startDate, $endDate])
                             ->orWhereBetween('end_date', [$startDate, $endDate]);
                    })->orWhere(function ($subQ) use ($startDate, $endDate) {
                        $subQ->where('start_date', '<=', $startDate)
                             ->where('end_date', '>=', $endDate);
                    });
                });

            if ($request->room_type_id) {
                $query->forRoomType($request->room_type_id);
            }

            $rules = $query->with(['roomType'])->get();

            $calendar = [];
            $current = $startDate->copy();
            
            while ($current->lte($endDate)) {
                $dayRules = $rules->filter(function ($rule) use ($current) {
                    return $current->between($rule->start_date, $rule->end_date) &&
                           $rule->appliesToDay($current->format('l'));
                });

                $calendar[$current->toDateString()] = [
                    'date' => $current->toDateString(),
                    'day_of_week' => $current->format('l'),
                    'rules' => $dayRules->map(function ($rule) {
                        return [
                            'id' => $rule->id,
                            'name' => $rule->name,
                            'adjustment_type' => $rule->adjustment_type,
                            'adjustment_value' => $rule->adjustment_value,
                            'room_type' => $rule->roomType ? $rule->roomType->name : 'All Room Types',
                            'priority' => $rule->priority
                        ];
                    })->values()
                ];

                $current->addDay();
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'calendar' => $calendar,
                    'period' => [
                        'start_date' => $startDate->toDateString(),
                        'end_date' => $endDate->toDateString(),
                        'year' => $year,
                        'month' => $month
                    ],
                    'total_rules' => $rules->count()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating calendar view: ' . $e->getMessage()
            ], 500);
        }
    }
}