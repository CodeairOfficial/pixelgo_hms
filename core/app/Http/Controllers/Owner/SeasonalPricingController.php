<?php

namespace App\Http\Controllers\Owner;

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
     * Display a listing of seasonal pricing rules.
     */
    public function index()
    {
        $pageTitle = 'Seasonal Pricing Rules';
        
        $seasonalRules = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return view('owner.pricing.seasonal.index', compact('pageTitle', 'seasonalRules', 'roomTypes'));
    }

    /**
     * Show the form for creating a new seasonal pricing rule.
     */
    public function create()
    {
        $pageTitle = 'Create Seasonal Pricing Rule';
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return view('owner.pricing.seasonal.create', compact('pageTitle', 'roomTypes'));
    }

    /**
     * Store a newly created seasonal pricing rule.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'room_type_id' => 'required|exists:room_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric|min:0',
            'priority' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            $notify[] = ['error', $validator->errors()->first()];
            return back()->withNotify($notify)->withInput();
        }

        // S5: same column mapping as the Api copy — adjustment_type /
        // adjustment_value have no columns; the value is normalised
        // into daily/hourly/monthly_adjustment by the trait.
        SeasonalPricingRule::create(array_merge([
            'owner_id'     => auth()->guard('owner')->id(),
            'name'         => $request->name,
            'description'  => $request->description,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'pricing_type' => $this->normalisePricingType($request->adjustment_type),
            'priority'     => $request->priority,
            'is_active'    => $request->has('is_active') ? 1 : 0,
        ], $this->pricableColumns($request), $this->pricingAdjustments($request)));

        $notify[] = ['success', 'Seasonal pricing rule created successfully'];
        return redirect()->route('owner.pricing.seasonal.index')->withNotify($notify);
    }

    /**
     * Display the specified seasonal pricing rule.
     */
    public function show($id)
    {
        $rule = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->findOrFail($id);
        
        $pageTitle = 'Seasonal Pricing Rule Details';
        
        return view('owner.pricing.seasonal.show', compact('pageTitle', 'rule'));
    }

    /**
     * Show the form for editing the specified seasonal pricing rule.
     */
    public function edit($id)
    {
        $rule = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);
        
        $pageTitle = 'Edit Seasonal Pricing Rule';
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return view('owner.pricing.seasonal.edit', compact('pageTitle', 'rule', 'roomTypes'));
    }

    /**
     * Update the specified seasonal pricing rule.
     */
    public function update(Request $request, $id)
    {
        $rule = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'room_type_id' => 'required|exists:room_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric|min:0',
            'priority' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            $notify[] = ['error', $validator->errors()->first()];
            return back()->withNotify($notify)->withInput();
        }

        // S5: same mapping as store (see above).
        $rule->update(array_merge([
            'name'         => $request->name,
            'description'  => $request->description,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'pricing_type' => $this->normalisePricingType($request->adjustment_type),
            'priority'     => $request->priority,
            'is_active'    => $request->has('is_active') ? 1 : 0,
        ], $this->pricableColumns($request), $this->pricingAdjustments($request)));

        $notify[] = ['success', 'Seasonal pricing rule updated successfully'];
        return redirect()->route('owner.pricing.seasonal.index')->withNotify($notify);
    }

    /**
     * Remove the specified seasonal pricing rule.
     */
    public function destroy($id)
    {
        $rule = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);
        
        $rule->delete();

        $notify[] = ['success', 'Seasonal pricing rule deleted successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Get preview of seasonal pricing rule.
     */
    public function getPreview($id)
    {
        $rule = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'rule' => $rule,
                'preview' => [
                    'base_price' => $rule->roomType->daily_price,
                    'adjusted_price' => $rule->pricing_type === 'percentage' 
                        ? $rule->roomType->daily_price * (1 + $rule->daily_adjustment / 100)
                        : $rule->roomType->daily_price + $rule->daily_adjustment,
                    'adjustment_amount' => $rule->pricing_type === 'percentage'
                        ? $rule->roomType->daily_price * ($rule->daily_adjustment / 100)
                        : $rule->daily_adjustment
                ]
            ]
        ]);
    }

    /**
     * Get statistics for seasonal pricing rules.
     */
    public function getStats()
    {
        $ownerId = auth()->guard('owner')->id();
        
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
        $rules = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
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

        $rules = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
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
        $rule = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);

        $newRule = $rule->replicate();
        $newRule->name = $rule->name . ' (Copy)';
        $newRule->is_active = 0;
        $newRule->save();

        $notify[] = ['success', 'Seasonal pricing rule duplicated successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Toggle active status of a seasonal pricing rule.
     */
    public function toggleActive($id)
    {
        $rule = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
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
        $rules = SeasonalPricingRule::forOwner(auth()->guard('owner')->id())
            ->active()
            ->with(['roomType'])
            ->get();

        $events = $rules->map(function ($rule) {
            return [
                'id' => $rule->id,
                'title' => $rule->name,
                'start' => $rule->start_date,
                'end' => $rule->end_date,
                'backgroundColor' => $rule->pricing_type === 'percentage' ? '#28a745' : '#007bff',
                'borderColor' => $rule->pricing_type === 'percentage' ? '#28a745' : '#007bff',
                'extendedProps' => [
                    'room_type' => $rule->roomType->name,
                    'adjustment_type' => $rule->pricing_type,
                    'adjustment_value' => $rule->daily_adjustment,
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
