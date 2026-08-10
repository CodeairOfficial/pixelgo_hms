<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Concerns\HandlesPricingScope;
use App\Http\Controllers\Controller;
use App\Models\DemandPricingRule;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DemandPricingController extends Controller
{
    use HandlesPricingScope;

    public function scopeOptions(Request $request)
    {
        $type = $request->input('type', 'room_type');
        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());
        return responseSuccess('success', ['Data fetched successfully'], [
            'type'    => $type,
            'options' => $this->pricableOptions($type, $ownerId),
        ]);
    }

    /**
     * List demand pricing rules. Sprint 2.1: filterable by pricable_type so
     * resort/banquet vendors only see their own rules.
     */
    public function index(Request $request)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());
        $type = $request->input('pricable_type', 'room_type');

        $query = DemandPricingRule::forOwner($ownerId)->with(['roomType', 'pricable']);
        $query->where(function ($q) use ($type) {
            $q->where('pricable_type', $type);
            if ($type === 'room_type') {
                $q->orWhere(function ($q2) {
                    $q2->whereNull('pricable_type')->whereNotNull('room_type_id');
                });
            }
        });

        $demandRules = $query->orderBy('created_at', 'desc')->paginate(15);
        $options     = $this->pricableOptions($type, $ownerId);

        return responseSuccess('success', ['Data fetched successfully'], [
            'demandRules'   => $demandRules,
            'roomTypes'     => $options,
            'options'       => $options,
            'pricable_type' => $type,
        ]);
    }

    /**
     * Show the form for creating a new demand pricing rule.
     */
    public function create()
    {
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return responseSuccess('success', ['Data fetched successfully'], ['roomTypes' => $roomTypes]);
    }

    /**
     * Store a newly created demand pricing rule.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'              => 'required|string|max:255',
            'pricable_type'     => 'nullable|in:room_type,resort_package,event_venue',
            'pricable_id'       => 'nullable|integer',
            'room_type_id'      => 'nullable|exists:room_types,id',
            'demand_type'       => 'required|in:occupancy_based,booking_velocity,seasonal_demand,event_based,day_of_week',
            'trigger_condition' => 'required|in:greater_than,less_than,equal_to,between',
            'trigger_value'     => 'required|numeric|min:0',
            'trigger_value_max' => 'nullable|numeric|min:0',
            'adjustment_type'   => 'required|in:percentage,fixed,fixed_amount',
            'adjustment_value'  => 'required|numeric',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after:start_date',
            'days_of_week'      => 'nullable|array',
            'days_of_week.*'    => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'priority'          => 'required|integer|min:1|max:10',
            'description'       => 'nullable|string|max:500',
            'is_active'         => 'boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
        }

        $payload = array_merge([
            'owner_id'          => (int) (getOwnerParentId() ?? auth()->guard('owner')->id()),
            'name'              => $request->name,
            'description'       => $request->description,
            'demand_type'       => $request->demand_type,
            'trigger_condition' => $request->trigger_condition,
            'trigger_value'     => $request->trigger_value,
            'trigger_value_max' => $request->trigger_value_max,
            'pricing_type'      => $this->normalisePricingType($request->adjustment_type),
            'start_date'        => $request->start_date,
            'end_date'          => $request->end_date,
            'days_of_week'      => $request->days_of_week ? json_encode($request->days_of_week) : null,
            'priority'          => (int) $request->priority,
            'is_active'         => $request->boolean('is_active') ? 1 : 0,
        ], $this->pricableColumns($request), $this->pricingAdjustments($request));

        DemandPricingRule::create($payload);

        return responseSuccess('success', ['Demand pricing rule created successfully']);
    }

    /**
     * Display the specified demand pricing rule.
     */
    public function show($id)
    {
        $rule = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->with(['roomType'])
            ->findOrFail($id);
        
        
        
        return responseSuccess('success', ['Data fetched successfully'], ['rule' => $rule]);
    }

    /**
     * Show the form for editing the specified demand pricing rule.
     */
    public function edit($id)
    {
        $rule = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);
        
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return responseSuccess('success', ['Data fetched successfully'], ['rule' => $rule, 'roomTypes' => $roomTypes]);
    }

    /**
     * Update the specified demand pricing rule.
     */
    public function update(Request $request, $id)
    {
        $rule = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'              => 'required|string|max:255',
            'pricable_type'     => 'nullable|in:room_type,resort_package,event_venue',
            'pricable_id'       => 'nullable|integer',
            'room_type_id'      => 'nullable|exists:room_types,id',
            'demand_type'       => 'required|in:occupancy_based,booking_velocity,seasonal_demand,event_based,day_of_week',
            'trigger_condition' => 'required|in:greater_than,less_than,equal_to,between',
            'trigger_value'     => 'required|numeric|min:0',
            'trigger_value_max' => 'nullable|numeric|min:0',
            'adjustment_type'   => 'required|in:percentage,fixed,fixed_amount',
            'adjustment_value'  => 'required|numeric',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after:start_date',
            'days_of_week'      => 'nullable|array',
            'days_of_week.*'    => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'priority'          => 'required|integer|min:1|max:10',
            'description'       => 'nullable|string|max:500',
            'is_active'         => 'boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
        }

        $payload = array_merge([
            'name'              => $request->name,
            'description'       => $request->description,
            'demand_type'       => $request->demand_type,
            'trigger_condition' => $request->trigger_condition,
            'trigger_value'     => $request->trigger_value,
            'trigger_value_max' => $request->trigger_value_max,
            'pricing_type'      => $this->normalisePricingType($request->adjustment_type),
            'start_date'        => $request->start_date,
            'end_date'          => $request->end_date,
            'days_of_week'      => $request->days_of_week ? json_encode($request->days_of_week) : null,
            'priority'          => (int) $request->priority,
            'is_active'         => $request->boolean('is_active') ? 1 : 0,
        ], $this->pricableColumns($request), $this->pricingAdjustments($request));

        $rule->update($payload);

        return responseSuccess('success', ['Demand pricing rule updated successfully']);
    }

    /**
     * Remove the specified demand pricing rule.
     */
    public function destroy($id)
    {
        $rule = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);
        
        $rule->delete();

        return responseSuccess('success', ['Demand pricing rule deleted successfully']);
    }

    /**
     * Get preview of demand pricing rule.
     */
    public function getPreview($id)
    {
        $rule = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->with(['roomType'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'rule' => $rule,
                'preview' => [
                    'base_price' => $rule->roomType->daily_fare,
                    'adjusted_price' => $rule->adjustment_type === 'percentage' 
                        ? $rule->roomType->daily_fare * (1 + $rule->adjustment_value / 100)
                        : $rule->roomType->daily_fare + $rule->adjustment_value,
                    'adjustment_amount' => $rule->adjustment_type === 'percentage'
                        ? $rule->roomType->daily_fare * ($rule->adjustment_value / 100)
                        : $rule->adjustment_value
                ]
            ]
        ]);
    }

    /**
     * Get statistics for demand pricing rules.
     */
    public function getStats()
    {
        $ownerId = (getOwnerParentId() ?? auth()->guard('owner')->id());
        
        $stats = [
            'total_rules' => DemandPricingRule::forOwner($ownerId)->count(),
            'active_rules' => DemandPricingRule::forOwner($ownerId)->active()->count(),
            'occupancy_based' => DemandPricingRule::forOwner($ownerId)->where('demand_type', 'occupancy_based')->count(),
            'booking_velocity' => DemandPricingRule::forOwner($ownerId)->where('demand_type', 'booking_velocity')->count(),
            'seasonal_demand' => DemandPricingRule::forOwner($ownerId)->where('demand_type', 'seasonal_demand')->count(),
            'event_based' => DemandPricingRule::forOwner($ownerId)->where('demand_type', 'event_based')->count(),
            'day_of_week' => DemandPricingRule::forOwner($ownerId)->where('demand_type', 'day_of_week')->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get applicable demand pricing rules.
     */
    public function getApplicableRules(Request $request)
    {
        $rules = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->when($request->room_type_id, function ($query) use ($request) {
                $query->forRoomType($request->room_type_id);
            })
            ->when($request->date, function ($query) use ($request) {
                $dayOfWeek = strtolower(now()->parse($request->date)->format('l'));
                $query->where(function ($q) use ($request, $dayOfWeek) {
                    $q->where(function ($subQ) use ($request) {
                        $subQ->whereNull('start_date')
                             ->orWhere('start_date', '<=', $request->date);
                    })->where(function ($subQ) use ($request) {
                        $subQ->whereNull('end_date')
                             ->orWhere('end_date', '>=', $request->date);
                    })->where(function ($subQ) use ($dayOfWeek) {
                        $subQ->whereNull('days_of_week')
                             ->orWhereJsonContains('days_of_week', $dayOfWeek);
                    });
                });
            })
            ->when($request->occupancy_rate, function ($query) use ($request) {
                $query->where('demand_type', 'occupancy_based')
                      ->where(function ($q) use ($request) {
                          $occupancy = $request->occupancy_rate;
                          $q->where(function ($subQ) use ($occupancy) {
                              $subQ->where('trigger_condition', 'greater_than')
                                   ->where('trigger_value', '<', $occupancy);
                          })->orWhere(function ($subQ) use ($occupancy) {
                              $subQ->where('trigger_condition', 'less_than')
                                   ->where('trigger_value', '>', $occupancy);
                          })->orWhere(function ($subQ) use ($occupancy) {
                              $subQ->where('trigger_condition', 'equal_to')
                                   ->where('trigger_value', '=', $occupancy);
                          })->orWhere(function ($subQ) use ($occupancy) {
                              $subQ->where('trigger_condition', 'between')
                                   ->where('trigger_value', '<=', $occupancy)
                                   ->where('trigger_value_max', '>=', $occupancy);
                          });
                      });
            })
            ->with(['roomType'])
            ->orderBy('priority', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rules
        ]);
    }

    /**
     * Bulk update demand pricing rules.
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rule_ids' => 'required|array',
            'rule_ids.*' => 'exists:demand_pricing_rules,id',
            'action' => 'required|in:activate,deactivate,delete'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $rules = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->whereIn('id', $request->rule_ids);

        switch ($request->action) {
            case 'activate':
                $rules->update(['is_active' => 1]);
                $message = 'Rules activated successfully';
                break;
            case 'deactivate':
                $rules->update(['is_active' => 0]);
                $message = 'Rules deactivated successfully';
                break;
            case 'delete':
                $rules->delete();
                $message = 'Rules deleted successfully';
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Duplicate a demand pricing rule.
     */
    public function duplicate($id)
    {
        $rule = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $newRule = $rule->replicate();
        $newRule->name = $rule->name . ' (Copy)';
        $newRule->is_active = 0;
        $newRule->save();

        return responseSuccess('success', ['Demand pricing rule duplicated successfully']);
    }

    /**
     * Toggle active status of a demand pricing rule.
     */
    public function toggleActive($id)
    {
        $rule = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $rule->update(['is_active' => !$rule->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Rule status updated successfully',
            'is_active' => $rule->is_active
        ]);
    }

    /**
     * Get current occupancy rate for a room type.
     */
    public function getCurrentOccupancy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|exists:room_types,id',
            'date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $date = $request->date ? now()->parse($request->date) : now();
        $roomType = RoomType::currentOwner()->findOrFail($request->room_type_id);

        // Calculate occupancy rate (this would typically involve checking bookings)
        $totalRooms = $roomType->total_room ?? 1;
        $bookedRooms = 0; // This should be calculated from actual bookings
        
        $occupancyRate = $totalRooms > 0 ? ($bookedRooms / $totalRooms) * 100 : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'room_type' => $roomType->name,
                'date' => $date->format('Y-m-d'),
                'total_rooms' => $totalRooms,
                'booked_rooms' => $bookedRooms,
                'available_rooms' => $totalRooms - $bookedRooms,
                'occupancy_rate' => round($occupancyRate, 2)
            ]
        ]);
    }

    /**
     * Get booking velocity for a room type.
     */
    public function getBookingVelocity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|exists:room_types,id',
            'period' => 'nullable|in:daily,weekly,monthly',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after:date_from'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $period = $request->period ?? 'daily';
        $dateFrom = $request->date_from ? now()->parse($request->date_from) : now()->subDays(7);
        $dateTo = $request->date_to ? now()->parse($request->date_to) : now();

        $roomType = RoomType::currentOwner()->findOrFail($request->room_type_id);

        // Calculate booking velocity (this would typically involve checking booking patterns)
        $bookingCount = 0; // This should be calculated from actual bookings
        $days = $dateFrom->diffInDays($dateTo) + 1;
        
        $velocity = $days > 0 ? $bookingCount / $days : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'room_type' => $roomType->name,
                'period' => $period,
                'date_from' => $dateFrom->format('Y-m-d'),
                'date_to' => $dateTo->format('Y-m-d'),
                'total_bookings' => $bookingCount,
                'days_analyzed' => $days,
                'booking_velocity' => round($velocity, 2),
                'velocity_unit' => 'bookings per day'
            ]
        ]);
    }

    /**
     * Calculate demand-based pricing adjustment.
     */
    public function calculateDemandAdjustment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|exists:room_types,id',
            'base_price' => 'required|numeric|min:0',
            'date' => 'required|date',
            'occupancy_rate' => 'nullable|numeric|min:0|max:100',
            'booking_velocity' => 'nullable|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $date = now()->parse($request->date);
        $dayOfWeek = strtolower($date->format('l'));

        $applicableRules = DemandPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->forRoomType($request->room_type_id)
            ->where(function ($query) use ($request, $date, $dayOfWeek) {
                $query->where(function ($q) use ($date) {
                    $q->whereNull('start_date')
                      ->orWhere('start_date', '<=', $date);
                })->where(function ($q) use ($date) {
                    $q->whereNull('end_date')
                      ->orWhere('end_date', '>=', $date);
                })->where(function ($q) use ($dayOfWeek) {
                    $q->whereNull('days_of_week')
                      ->orWhereJsonContains('days_of_week', $dayOfWeek);
                });

                // Apply occupancy-based rules
                if ($request->occupancy_rate !== null) {
                    $occupancy = $request->occupancy_rate;
                    $query->orWhere(function ($q) use ($occupancy) {
                        $q->where('demand_type', 'occupancy_based')
                          ->where(function ($subQ) use ($occupancy) {
                              $subQ->where(function ($condQ) use ($occupancy) {
                                  $condQ->where('trigger_condition', 'greater_than')
                                        ->where('trigger_value', '<', $occupancy);
                              })->orWhere(function ($condQ) use ($occupancy) {
                                  $condQ->where('trigger_condition', 'less_than')
                                        ->where('trigger_value', '>', $occupancy);
                              })->orWhere(function ($condQ) use ($occupancy) {
                                  $condQ->where('trigger_condition', 'equal_to')
                                        ->where('trigger_value', '=', $occupancy);
                              })->orWhere(function ($condQ) use ($occupancy) {
                                  $condQ->where('trigger_condition', 'between')
                                        ->where('trigger_value', '<=', $occupancy)
                                        ->where('trigger_value_max', '>=', $occupancy);
                              });
                          });
                    });
                }

                // Apply booking velocity rules
                if ($request->booking_velocity !== null) {
                    $velocity = $request->booking_velocity;
                    $query->orWhere(function ($q) use ($velocity) {
                        $q->where('demand_type', 'booking_velocity')
                          ->where(function ($subQ) use ($velocity) {
                              $subQ->where(function ($condQ) use ($velocity) {
                                  $condQ->where('trigger_condition', 'greater_than')
                                        ->where('trigger_value', '<', $velocity);
                              })->orWhere(function ($condQ) use ($velocity) {
                                  $condQ->where('trigger_condition', 'less_than')
                                        ->where('trigger_value', '>', $velocity);
                              })->orWhere(function ($condQ) use ($velocity) {
                                  $condQ->where('trigger_condition', 'equal_to')
                                        ->where('trigger_value', '=', $velocity);
                              })->orWhere(function ($condQ) use ($velocity) {
                                  $condQ->where('trigger_condition', 'between')
                                        ->where('trigger_value', '<=', $velocity)
                                        ->where('trigger_value_max', '>=', $velocity);
                              });
                          });
                    });
                }
            })
            ->orderBy('priority', 'desc')
            ->get();

        $totalAdjustment = 0;
        $appliedRules = [];

        foreach ($applicableRules as $rule) {
            $adjustmentAmount = $rule->adjustment_type === 'percentage'
                ? $request->base_price * ($rule->adjustment_value / 100)
                : $rule->adjustment_value;

            $totalAdjustment += $adjustmentAmount;
            $appliedRules[] = [
                'id' => $rule->id,
                'name' => $rule->name,
                'demand_type' => $rule->demand_type,
                'adjustment_type' => $rule->adjustment_type,
                'adjustment_value' => $rule->adjustment_value,
                'adjustment_amount' => $adjustmentAmount
            ];
        }

        $finalPrice = max(0, $request->base_price + $totalAdjustment);

        return response()->json([
            'success' => true,
            'data' => [
                'base_price' => $request->base_price,
                'total_adjustment' => $totalAdjustment,
                'final_price' => $finalPrice,
                'applied_rules' => $appliedRules,
                'price_change_percentage' => $request->base_price > 0 ? ($totalAdjustment / $request->base_price) * 100 : 0
            ]
        ]);
    }

    /**
     * Get occupancy trends over a date range, optionally filtered by room type.
     */
    public function getOccupancyTrends(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'room_type_id' => 'nullable|exists:room_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $dateFrom = $request->date_from ? now()->parse($request->date_from) : now()->subDays(30);
        $dateTo = $request->date_to ? now()->parse($request->date_to) : now();

        $roomTypes = RoomType::currentOwner()->active()
            ->when($request->room_type_id, fn($q) => $q->where('id', $request->room_type_id))
            ->get();

        if ($roomTypes->isEmpty()) {
            return response()->json(['success' => true, 'data' => ['trends' => [], 'summary' => null]]);
        }

        $totalRoomsByType = [];
        foreach ($roomTypes as $rt) {
            $count = $rt->rooms()->active()->count();
            $totalRoomsByType[$rt->id] = $count > 0 ? $count : ($rt->total_room ?? 0);
        }

        $trends = [];
        $cursor = $dateFrom->copy()->startOfDay();
        $end = $dateTo->copy()->startOfDay();
        $totalAvail = 0;
        $totalBooked = 0;

        while ($cursor->lte($end)) {
            $dayBooked = 0;
            $dayAvail = 0;
            foreach ($roomTypes as $rt) {
                $rooms = $totalRoomsByType[$rt->id] ?? 0;
                if ($rooms <= 0) continue;
                $booked = \App\Models\BookedRoom::active()
                    ->whereHas('room', fn($q) => $q->where('room_type_id', $rt->id))
                    ->whereDate('booked_for', $cursor->format('Y-m-d'))
                    ->count();
                $dayAvail += $rooms;
                $dayBooked += $booked;
            }
            $rate = $dayAvail > 0 ? round(($dayBooked / $dayAvail) * 100, 2) : 0;
            $trends[] = [
                'date' => $cursor->format('Y-m-d'),
                'total_rooms' => $dayAvail,
                'booked_rooms' => $dayBooked,
                'available_rooms' => max(0, $dayAvail - $dayBooked),
                'occupancy_rate' => $rate,
            ];
            $totalAvail += $dayAvail;
            $totalBooked += $dayBooked;
            $cursor->addDay();
        }

        $summary = [
            'date_from' => $dateFrom->format('Y-m-d'),
            'date_to' => $dateTo->format('Y-m-d'),
            'days' => count($trends),
            'average_occupancy_rate' => $totalAvail > 0 ? round(($totalBooked / $totalAvail) * 100, 2) : 0,
            'peak_occupancy_rate' => count($trends) ? max(array_column($trends, 'occupancy_rate')) : 0,
            'lowest_occupancy_rate' => count($trends) ? min(array_column($trends, 'occupancy_rate')) : 0,
        ];

        return response()->json(['success' => true, 'data' => ['trends' => $trends, 'summary' => $summary]]);
    }

    /**
     * Simulate end-to-end pricing for a room type / date — combines demand, seasonal, and discount rules.
     */
    public function simulatePricing(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|exists:room_types,id',
            'base_price' => 'nullable|numeric|min:0',
            'date' => 'required|date',
            'booking_type' => 'nullable|in:daily,hourly,monthly',
            'number_of_nights' => 'nullable|integer|min:1',
            'number_of_rooms' => 'nullable|integer|min:1',
            'occupancy_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $ownerId = (getOwnerParentId() ?? auth()->guard('owner')->id());
        $roomType = RoomType::currentOwner()->findOrFail($request->room_type_id);
        $basePrice = $request->base_price !== null ? (float) $request->base_price : (float) $roomType->daily_fare;
        $date = now()->parse($request->date);
        $dayOfWeek = strtolower($date->format('l'));
        $bookingType = $request->booking_type ?: 'daily';
        $nights = (int) ($request->number_of_nights ?? 1);
        $rooms = (int) ($request->number_of_rooms ?? 1);

        $appliedRules = [];
        $price = $basePrice;

        // 1. Seasonal pricing
        if (class_exists(\App\Models\SeasonalPricingRule::class)) {
            $seasonal = \App\Models\SeasonalPricingRule::query()
                ->where('owner_id', $ownerId)
                ->where('is_active', true)
                ->where(function ($q) use ($request) {
                    $q->where('room_type_id', $request->room_type_id)->orWhereNull('room_type_id');
                })
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->orderByDesc('priority')
                ->get();

            foreach ($seasonal as $rule) {
                $amount = $rule->adjustment_type === 'percentage'
                    ? $price * ((float) $rule->adjustment_value / 100)
                    : (float) $rule->adjustment_value;
                $price += $amount;
                $appliedRules[] = [
                    'source' => 'seasonal',
                    'id' => $rule->id,
                    'name' => $rule->name,
                    'adjustment_type' => $rule->adjustment_type,
                    'adjustment_value' => $rule->adjustment_value,
                    'adjustment_amount' => round($amount, 2),
                ];
            }
        }

        // 2. Demand pricing
        $demand = DemandPricingRule::forOwner($ownerId)
            ->active()
            ->forRoomType($request->room_type_id)
            ->where(function ($q) use ($date, $dayOfWeek) {
                $q->where(function ($sub) use ($date) {
                    $sub->whereNull('start_date')->orWhere('start_date', '<=', $date);
                })->where(function ($sub) use ($date) {
                    $sub->whereNull('end_date')->orWhere('end_date', '>=', $date);
                })->where(function ($sub) use ($dayOfWeek) {
                    $sub->whereNull('days_of_week')->orWhereJsonContains('days_of_week', $dayOfWeek);
                });
            })
            ->orderByDesc('priority')
            ->get();

        foreach ($demand as $rule) {
            if ($rule->demand_type === 'occupancy_based' && $request->occupancy_rate === null) {
                continue;
            }
            $amount = $rule->adjustment_type === 'percentage'
                ? $price * ((float) $rule->adjustment_value / 100)
                : (float) $rule->adjustment_value;
            $price += $amount;
            $appliedRules[] = [
                'source' => 'demand',
                'id' => $rule->id,
                'name' => $rule->name,
                'adjustment_type' => $rule->adjustment_type,
                'adjustment_value' => $rule->adjustment_value,
                'adjustment_amount' => round($amount, 2),
            ];
        }

        // 3. Discounts
        if (class_exists(\App\Models\DiscountRule::class)) {
            $discounts = \App\Models\DiscountRule::query()
                ->where('owner_id', $ownerId)
                ->where('is_active', true)
                ->where(function ($q) use ($request) {
                    $q->where('room_type_id', $request->room_type_id)->orWhereNull('room_type_id');
                })
                ->where(function ($q) use ($date) {
                    $q->whereNull('valid_from')->orWhere('valid_from', '<=', $date);
                })
                ->where(function ($q) use ($date) {
                    $q->whereNull('valid_to')->orWhere('valid_to', '>=', $date);
                })
                ->orderByDesc('priority')
                ->get();

            foreach ($discounts as $d) {
                $applies = true;
                if (!empty($d->minimum_nights) && $nights < $d->minimum_nights) $applies = false;
                if (!empty($d->minimum_rooms) && $rooms < $d->minimum_rooms) $applies = false;
                if (!$applies) continue;

                $amount = $d->discount_type === 'percentage'
                    ? $price * ((float) $d->discount_value / 100)
                    : (float) $d->discount_value;
                $price = max(0, $price - $amount);
                $appliedRules[] = [
                    'source' => 'discount',
                    'id' => $d->id,
                    'name' => $d->name,
                    'discount_type' => $d->discount_type,
                    'discount_value' => $d->discount_value,
                    'discount_amount' => round($amount, 2),
                ];
            }
        }

        $finalPrice = max(0, round($price, 2));

        return response()->json([
            'success' => true,
            'data' => [
                'room_type' => $roomType->name,
                'date' => $date->format('Y-m-d'),
                'booking_type' => $bookingType,
                'base_price' => round($basePrice, 2),
                'final_price' => $finalPrice,
                'total_adjustment' => round($finalPrice - $basePrice, 2),
                'price_change_percentage' => $basePrice > 0 ? round((($finalPrice - $basePrice) / $basePrice) * 100, 2) : 0,
                'applied_rules' => $appliedRules,
            ],
        ]);
    }
}
