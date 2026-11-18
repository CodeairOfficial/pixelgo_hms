<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Concerns\HandlesPricingScope;
use App\Http\Controllers\Controller;
use App\Models\DiscountRule;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DiscountController extends Controller
{
    use HandlesPricingScope;
    /**
     * Display a listing of discount rules.
     */
    public function index()
    {
        $pageTitle = 'Discount Rules';
        
        $discountRules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return view('owner.pricing.discounts.index', compact('pageTitle', 'discountRules', 'roomTypes'));
    }

    /**
     * Show the form for creating a new discount rule.
     */
    public function create()
    {
        $pageTitle = 'Create Discount Rule';
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return view('owner.pricing.discounts.create', compact('pageTitle', 'roomTypes'));
    }

    /**
     * Store a newly created discount rule.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'room_type_id' => 'nullable|exists:room_types,id',
            'discount_type' => 'required|in:early_bird,last_minute,group_booking,loyalty,length_of_stay,advance_booking',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric|min:0',
            'min_days_advance' => 'nullable|integer|min:1',
            'max_days_advance' => 'nullable|integer|min:1',
            'min_stay_duration' => 'nullable|integer|min:1',
            'min_group_size' => 'nullable|integer|min:2',
            'max_group_size' => 'nullable|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'priority' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            $notify[] = ['error', $validator->errors()->first()];
            return back()->withNotify($notify)->withInput();
        }

        // S5: same column mapping as the Api copy — the request keys
        // min_days_advance / max_days_advance / min_stay_duration /
        // min_group_size / adjustment_type / adjustment_value have no
        // columns; max_group_size is dropped (no column).
        DiscountRule::create(array_merge([
            'owner_id'            => auth()->guard('owner')->id(),
            'name'                => $request->name,
            'description'         => $request->description,
            'discount_type'       => $request->discount_type,
            'pricing_type'        => $this->normalisePricingType($request->adjustment_type),
            'discount_value'      => (float) $request->adjustment_value,
            'days_in_advance_min' => $request->min_days_advance,
            'days_in_advance_max' => $request->max_days_advance,
            'minimum_nights'      => $request->min_stay_duration,
            'minimum_rooms'       => $request->min_group_size,
            'valid_from'          => $request->start_date,
            'valid_until'         => $request->end_date,
            'priority'            => $request->priority,
            'is_active'           => $request->has('is_active') ? 1 : 0,
        ], $this->pricableColumns($request)));

        $notify[] = ['success', 'Discount rule created successfully'];
        return redirect()->route('owner.pricing.discounts.index')->withNotify($notify);
    }

    /**
     * Display the specified discount rule.
     */
    public function show($id)
    {
        $rule = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->findOrFail($id);
        
        $pageTitle = 'Discount Rule Details';
        
        return view('owner.pricing.discounts.show', compact('pageTitle', 'rule'));
    }

    /**
     * Show the form for editing the specified discount rule.
     */
    public function edit($id)
    {
        $rule = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);
        
        $pageTitle = 'Edit Discount Rule';
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return view('owner.pricing.discounts.edit', compact('pageTitle', 'rule', 'roomTypes'));
    }

    /**
     * Update the specified discount rule.
     */
    public function update(Request $request, $id)
    {
        $rule = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'room_type_id' => 'nullable|exists:room_types,id',
            'discount_type' => 'required|in:early_bird,last_minute,group_booking,loyalty,length_of_stay,advance_booking',
            'adjustment_type' => 'required|in:percentage,fixed',
            'adjustment_value' => 'required|numeric|min:0',
            'min_days_advance' => 'nullable|integer|min:1',
            'max_days_advance' => 'nullable|integer|min:1',
            'min_stay_duration' => 'nullable|integer|min:1',
            'min_group_size' => 'nullable|integer|min:2',
            'max_group_size' => 'nullable|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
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
            'name'                => $request->name,
            'description'         => $request->description,
            'discount_type'       => $request->discount_type,
            'pricing_type'        => $this->normalisePricingType($request->adjustment_type),
            'discount_value'      => (float) $request->adjustment_value,
            'days_in_advance_min' => $request->min_days_advance,
            'days_in_advance_max' => $request->max_days_advance,
            'minimum_nights'      => $request->min_stay_duration,
            'minimum_rooms'       => $request->min_group_size,
            'valid_from'          => $request->start_date,
            'valid_until'         => $request->end_date,
            'priority'            => $request->priority,
            'is_active'           => $request->has('is_active') ? 1 : 0,
        ], $this->pricableColumns($request)));

        $notify[] = ['success', 'Discount rule updated successfully'];
        return redirect()->route('owner.pricing.discounts.index')->withNotify($notify);
    }

    /**
     * Remove the specified discount rule.
     */
    public function destroy($id)
    {
        $rule = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);
        
        $rule->delete();

        $notify[] = ['success', 'Discount rule deleted successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Get preview of discount rule.
     */
    public function getPreview($id)
    {
        $rule = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->findOrFail($id);

        $basePrice = $rule->roomType ? $rule->roomType->daily_price : 100; // Default base price

        return response()->json([
            'success' => true,
            'data' => [
                'rule' => $rule,
                'preview' => [
                    'base_price' => $basePrice,
                    'discount_amount' => $rule->pricing_type === 'percentage' 
                        ? $basePrice * ($rule->discount_value / 100)
                        : $rule->discount_value,
                    'final_price' => $rule->pricing_type === 'percentage'
                        ? $basePrice * (1 - $rule->discount_value / 100)
                        : $basePrice - $rule->discount_value
                ]
            ]
        ]);
    }

    /**
     * Get statistics for discount rules.
     */
    public function getStats()
    {
        $ownerId = auth()->guard('owner')->id();
        
        $stats = [
            'total_rules' => DiscountRule::forOwner($ownerId)->count(),
            'active_rules' => DiscountRule::forOwner($ownerId)->active()->count(),
            'early_bird_rules' => DiscountRule::forOwner($ownerId)->where('discount_type', 'early_bird')->count(),
            'last_minute_rules' => DiscountRule::forOwner($ownerId)->where('discount_type', 'last_minute')->count(),
            'group_booking_rules' => DiscountRule::forOwner($ownerId)->where('discount_type', 'group_booking')->count(),
            'length_of_stay_rules' => DiscountRule::forOwner($ownerId)->where('discount_type', 'length_of_stay')->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get applicable discount rules.
     */
    public function getApplicableRules(Request $request)
    {
        $rules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->active()
            ->when($request->room_type_id, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('room_type_id', $request->room_type_id)
                      ->orWhereNull('room_type_id');
                });
            })
            ->when($request->discount_type, function ($query) use ($request) {
                $query->where('discount_type', $request->discount_type);
            })
            ->when($request->booking_date && $request->checkin_date, function ($query) use ($request) {
                $daysAdvance = now()->parse($request->booking_date)->diffInDays($request->checkin_date);
                $query->where(function ($q) use ($daysAdvance) {
                    $q->where(function ($subQ) use ($daysAdvance) {
                        $subQ->whereNotNull('days_in_advance_min')
                             ->where('days_in_advance_min', '<=', $daysAdvance);
                    })->where(function ($subQ) use ($daysAdvance) {
                        $subQ->whereNull('days_in_advance_max')
                             ->orWhere('days_in_advance_max', '>=', $daysAdvance);
                    });
                });
            })
            ->when($request->stay_duration, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->whereNull('minimum_nights')
                      ->orWhere('minimum_nights', '<=', $request->stay_duration);
                });
            })
            ->when($request->group_size, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where(function ($subQ) use ($request) {
                        $subQ->whereNotNull('minimum_rooms')
                             ->where('minimum_rooms', '<=', $request->group_size);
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
     * Bulk update discount rules.
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rule_ids' => 'required|array',
            'rule_ids.*' => 'exists:discount_rules,id',
            'action' => 'required|in:activate,deactivate,delete'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $rules = DiscountRule::forOwner(auth()->guard('owner')->id())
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
     * Duplicate a discount rule.
     */
    public function duplicate($id)
    {
        $rule = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);

        $newRule = $rule->replicate();
        $newRule->name = $rule->name . ' (Copy)';
        $newRule->is_active = 0;
        $newRule->save();

        $notify[] = ['success', 'Discount rule duplicated successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Toggle active status of a discount rule.
     */
    public function toggleActive($id)
    {
        $rule = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->findOrFail($id);

        $rule->update(['is_active' => !$rule->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Rule status updated successfully',
            'is_active' => $rule->is_active
        ]);
    }

    /**
     * Get early bird discount rules.
     */
    public function getEarlyBirdRules()
    {
        $rules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->where('discount_type', 'early_bird')
            ->active()
            ->with(['roomType'])
            ->orderBy('priority', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rules
        ]);
    }

    /**
     * Get last minute discount rules.
     */
    public function getLastMinuteRules()
    {
        $rules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->where('discount_type', 'last_minute')
            ->active()
            ->with(['roomType'])
            ->orderBy('priority', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rules
        ]);
    }

    /**
     * Get group booking discount rules.
     */
    public function getGroupBookingRules()
    {
        $rules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->where('discount_type', 'group_booking')
            ->active()
            ->with(['roomType'])
            ->orderBy('priority', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rules
        ]);
    }

    /**
     * Get discount rules filtered by discount type.
     */
    public function getByType($type)
    {
        $rules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->where('discount_type', $type)
            ->with(['roomType'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rules,
            'type' => $type,
            'count' => $rules->count(),
        ]);
    }

    /**
     * Calculate discount for a booking.
     */
    public function calculateDiscount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|exists:room_types,id',
            'base_price' => 'required|numeric|min:0',
            'checkin_date' => 'required|date',
            'checkout_date' => 'required|date|after:checkin_date',
            'group_size' => 'nullable|integer|min:1',
            'booking_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $bookingDate = $request->booking_date ? now()->parse($request->booking_date) : now();
        $checkinDate = now()->parse($request->checkin_date);
        $checkoutDate = now()->parse($request->checkout_date);
        
        $daysAdvance = $bookingDate->diffInDays($checkinDate);
        $stayDuration = $checkinDate->diffInDays($checkoutDate);
        $groupSize = $request->group_size ?? 1;

        $applicableRules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->active()
            ->where(function ($query) use ($request) {
                $query->where('room_type_id', $request->room_type_id)
                      ->orWhereNull('room_type_id');
            })
            ->where(function ($query) use ($daysAdvance) {
                $query->where(function ($q) use ($daysAdvance) {
                    $q->whereNull('days_in_advance_min')
                      ->orWhere('days_in_advance_min', '<=', $daysAdvance);
                })->where(function ($q) use ($daysAdvance) {
                    $q->whereNull('days_in_advance_max')
                      ->orWhere('days_in_advance_max', '>=', $daysAdvance);
                });
            })
            ->where(function ($query) use ($stayDuration) {
                $query->whereNull('minimum_nights')
                      ->orWhere('minimum_nights', '<=', $stayDuration);
            })
            ->where(function ($query) use ($groupSize) {
                $query->where(function ($q) use ($groupSize) {
                    $q->whereNull('minimum_rooms')
                      ->orWhere('minimum_rooms', '<=', $groupSize);
                });
            })
            ->orderBy('priority', 'desc')
            ->get();

        $totalDiscount = 0;
        $appliedRules = [];

        foreach ($applicableRules as $rule) {
            $discountAmount = $rule->pricing_type === 'percentage'
                ? $request->base_price * ($rule->discount_value / 100)
                : $rule->discount_value;

            $totalDiscount += $discountAmount;
            $appliedRules[] = [
                'id' => $rule->id,
                'name' => $rule->name,
                'discount_type' => $rule->discount_type,
                'adjustment_type' => $rule->pricing_type,
                'adjustment_value' => $rule->discount_value,
                'discount_amount' => $discountAmount
            ];
        }

        $finalPrice = max(0, $request->base_price - $totalDiscount);

        return response()->json([
            'success' => true,
            'data' => [
                'base_price' => $request->base_price,
                'total_discount' => $totalDiscount,
                'final_price' => $finalPrice,
                'applied_rules' => $appliedRules,
                'savings_percentage' => $request->base_price > 0 ? ($totalDiscount / $request->base_price) * 100 : 0
            ]
        ]);
    }

    /**
     * Test discount calculation with given parameters.
     */
    public function testDiscountCalculation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_type_id' => 'required|exists:room_types,id',
            'base_price' => 'required|numeric|min:0',
            'checkin_date' => 'required|date',
            'checkout_date' => 'required|date|after:checkin_date',
            'rooms' => 'required|integer|min:1',
            'booking_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $bookingDate = $request->booking_date ? now()->parse($request->booking_date) : now();
        $checkinDate = now()->parse($request->checkin_date);
        $checkoutDate = now()->parse($request->checkout_date);
        
        $daysAdvance = $bookingDate->diffInDays($checkinDate);
        $stayDuration = $checkinDate->diffInDays($checkoutDate);
        $nights = $stayDuration;
        $rooms = $request->rooms;

        $applicableRules = DiscountRule::forOwner(auth()->guard('owner')->id())
            ->active()
            ->where(function ($query) use ($request) {
                $query->where('room_type_id', $request->room_type_id)
                      ->orWhereNull('room_type_id');
            })
            ->where(function ($query) use ($daysAdvance) {
                $query->where(function ($q) use ($daysAdvance) {
                    $q->whereNull('days_in_advance_min')
                      ->orWhere('days_in_advance_min', '<=', $daysAdvance);
                })->where(function ($q) use ($daysAdvance) {
                    $q->whereNull('days_in_advance_max')
                      ->orWhere('days_in_advance_max', '>=', $daysAdvance);
                });
            })
            ->where(function ($query) use ($stayDuration) {
                $query->whereNull('minimum_nights')
                      ->orWhere('minimum_nights', '<=', $stayDuration);
            })
            ->where(function ($query) use ($rooms) {
                $query->where(function ($q) use ($rooms) {
                    $q->whereNull('minimum_rooms')
                      ->orWhere('minimum_rooms', '<=', $rooms);
                });
            })
            ->orderBy('priority', 'desc')
            ->get();

        $originalTotal = $request->base_price * $nights * $rooms;
        $totalDiscount = 0;
        $appliedDiscounts = [];

        foreach ($applicableRules as $rule) {
            $discountAmount = $rule->pricing_type === 'percentage'
                ? $originalTotal * ($rule->discount_value / 100)
                : $rule->discount_value;

            $totalDiscount += $discountAmount;
            $appliedDiscounts[] = [
                'id' => $rule->id,
                'name' => $rule->name,
                'type' => $rule->discount_type,
                'discount_display' => $rule->pricing_type === 'percentage' 
                    ? $rule->discount_value . '%' 
                    : '$' . $rule->discount_value,
                'amount' => $discountAmount
            ];
        }

        $finalPrice = max(0, $originalTotal - $totalDiscount);
        $savingsPercentage = $originalTotal > 0 ? round(($totalDiscount / $originalTotal) * 100, 2) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'base_price' => $request->base_price,
                'nights' => $nights,
                'rooms' => $rooms,
                'original_total' => $originalTotal,
                'total_discount' => $totalDiscount,
                'final_price' => $finalPrice,
                'applicable_discounts' => $appliedDiscounts,
                'savings_percentage' => $savingsPercentage
            ]
        ]);
    }
}
