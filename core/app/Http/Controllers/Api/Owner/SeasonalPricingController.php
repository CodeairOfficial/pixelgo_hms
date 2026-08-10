<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Concerns\HandlesPricingScope;
use App\Http\Controllers\Controller;
use App\Models\SeasonalPricingRule;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SeasonalPricingController extends Controller
{
    use HandlesPricingScope;

    /**
     * Sprint 2.1: this controller now serves all three business modes.
     * Pass `?pricable_type=resort_package` (or `event_venue`) to scope the
     * list and `GET /pricing/seasonal/scope-options?type=...` for dropdown
     * data. Hotel mode (room_type) remains the default for back-compat.
     */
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
     * Display a listing of seasonal pricing rules.
     */
    public function index(Request $request)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());
        // Filter by pricable_type so resort/banquet vendors only see their
        // own rules, not the hotel ones. Defaults to room_type for back-compat
        // with the existing hotel-only Flutter screen.
        $type = $request->input('pricable_type', 'room_type');

        $query = SeasonalPricingRule::forOwner($ownerId)
            ->with(['roomType', 'pricable']);
        if ($type) {
            $query->where(function ($q) use ($type) {
                $q->where('pricable_type', $type);
                if ($type === 'room_type') {
                    // Old rows backfilled by the polymorphic migration; tolerate
                    // any with null pricable_type and non-null room_type_id.
                    $q->orWhere(function ($q2) {
                        $q2->whereNull('pricable_type')->whereNotNull('room_type_id');
                    });
                }
            });
        }

        $seasonalRules = $query->orderBy('created_at', 'desc')->paginate(15);
        $options       = $this->pricableOptions($type, $ownerId);

        return responseSuccess('success', ['Data fetched successfully'], [
            'seasonalRules' => $seasonalRules,
            'roomTypes'     => $options, // back-compat key the old Flutter UI reads
            'options'       => $options,
            'pricable_type' => $type,
        ]);
    }

    /**
     * Show the form for creating a new seasonal pricing rule.
     */
    public function create()
    {
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return responseSuccess('success', ['Data fetched successfully'], ['roomTypes' => $roomTypes]);
    }

    /**
     * Store a newly created seasonal pricing rule.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            // Either polymorphic pricable_type+pricable_id OR legacy room_type_id.
            'pricable_type'    => 'nullable|in:room_type,resort_package,event_venue',
            'pricable_id'      => 'nullable|integer',
            'room_type_id'     => 'nullable|exists:room_types,id',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'adjustment_type'  => 'required|in:percentage,fixed,fixed_amount',
            'adjustment_value' => 'required|numeric|min:0',
            'priority'         => 'required|integer|min:1|max:10',
            'description'      => 'nullable|string|max:500',
            'is_active'        => 'boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
        }

        $payload = array_merge([
            'owner_id'     => (int) (getOwnerParentId() ?? auth()->guard('owner')->id()),
            'name'         => $request->name,
            'description'  => $request->description,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'pricing_type' => $this->normalisePricingType($request->adjustment_type),
            'priority'     => (int) $request->priority,
            'is_active'    => $request->boolean('is_active') ? 1 : 0,
        ], $this->pricableColumns($request), $this->pricingAdjustments($request));

        SeasonalPricingRule::create($payload);

        return responseSuccess('success', ['Seasonal pricing rule created successfully']);
    }

    /**
     * Display the specified seasonal pricing rule.
     */
    public function show($id)
    {
        $rule = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->with(['roomType'])
            ->findOrFail($id);
        
        
        
        return responseSuccess('success', ['Data fetched successfully'], ['rule' => $rule]);
    }

    /**
     * Show the form for editing the specified seasonal pricing rule.
     */
    public function edit($id)
    {
        $rule = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);
        
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return responseSuccess('success', ['Data fetched successfully'], ['rule' => $rule, 'roomTypes' => $roomTypes]);
    }

    /**
     * Update the specified seasonal pricing rule.
     */
    public function update(Request $request, $id)
    {
        $rule = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'pricable_type'    => 'nullable|in:room_type,resort_package,event_venue',
            'pricable_id'      => 'nullable|integer',
            'room_type_id'     => 'nullable|exists:room_types,id',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after:start_date',
            'adjustment_type'  => 'required|in:percentage,fixed,fixed_amount',
            'adjustment_value' => 'required|numeric|min:0',
            'priority'         => 'required|integer|min:1|max:10',
            'description'      => 'nullable|string|max:500',
            'is_active'        => 'boolean',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
        }

        $payload = array_merge([
            'name'         => $request->name,
            'description'  => $request->description,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'pricing_type' => $this->normalisePricingType($request->adjustment_type),
            'priority'     => (int) $request->priority,
            'is_active'    => $request->boolean('is_active') ? 1 : 0,
        ], $this->pricableColumns($request), $this->pricingAdjustments($request));

        $rule->update($payload);

        return responseSuccess('success', ['Seasonal pricing rule updated successfully']);
    }

    /**
     * Remove the specified seasonal pricing rule.
     */
    public function destroy($id)
    {
        $rule = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);
        
        $rule->delete();

        return responseSuccess('success', ['Seasonal pricing rule deleted successfully']);
    }

    /**
     * Get preview of seasonal pricing rule.
     */
    public function getPreview($id)
    {
        $rule = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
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
     * Get statistics for seasonal pricing rules.
     */
    public function getStats()
    {
        $ownerId = (getOwnerParentId() ?? auth()->guard('owner')->id());
        
        $stats = [
            'total_rules' => SeasonalPricingRule::forOwner($ownerId)->count(),
            'active_rules' => SeasonalPricingRule::forOwner($ownerId)->active()->count(),
            'current_active' => SeasonalPricingRule::forOwner($ownerId)
                ->active()
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->count(),
            'upcoming_rules' => SeasonalPricingRule::forOwner($ownerId)
                ->active()
                ->where('start_date', '>', now())
                ->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get applicable seasonal pricing rules.
     */
    public function getApplicableRules(Request $request)
    {
        $rules = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->when($request->room_type_id, function ($query) use ($request) {
                $query->forRoomType($request->room_type_id);
            })
            ->when($request->date, function ($query) use ($request) {
                $query->where('start_date', '<=', $request->date)
                      ->where('end_date', '>=', $request->date);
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
     * Bulk update seasonal pricing rules.
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rule_ids' => 'required|array',
            'rule_ids.*' => 'exists:seasonal_pricing_rules,id',
            'action' => 'required|in:activate,deactivate,delete'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $rules = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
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
     * Duplicate a seasonal pricing rule.
     */
    public function duplicate($id)
    {
        $rule = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $newRule = $rule->replicate();
        $newRule->name = $rule->name . ' (Copy)';
        $newRule->is_active = 0;
        $newRule->save();

        return responseSuccess('success', ['Seasonal pricing rule duplicated successfully']);
    }

    /**
     * Toggle active status of a seasonal pricing rule.
     */
    public function toggleActive($id)
    {
        $rule = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $rule->update(['is_active' => !$rule->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Rule status updated successfully',
            'is_active' => $rule->is_active
        ]);
    }

    /**
     * Get calendar view of seasonal pricing rules.
     */
    public function getCalendarView(Request $request)
    {
        $rules = SeasonalPricingRule::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->with(['roomType'])
            ->get();

        $events = $rules->map(function ($rule) {
            return [
                'id' => $rule->id,
                'title' => $rule->name,
                'start' => $rule->start_date,
                'end' => $rule->end_date,
                'backgroundColor' => $rule->adjustment_type === 'percentage' ? '#28a745' : '#007bff',
                'borderColor' => $rule->adjustment_type === 'percentage' ? '#28a745' : '#007bff',
                'extendedProps' => [
                    'room_type' => $rule->roomType->name,
                    'adjustment_type' => $rule->adjustment_type,
                    'adjustment_value' => $rule->adjustment_value,
                    'priority' => $rule->priority
                ]
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }
}
