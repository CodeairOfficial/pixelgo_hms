<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Concerns\HandlesPricingScope;
use App\Http\Controllers\Controller;
use App\Models\CorporateRate;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CorporateRateController extends Controller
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

    public function index(Request $request)
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->guard('owner')->id());
        $type = $request->input('pricable_type', 'room_type');

        $query = CorporateRate::forOwner($ownerId)->with(['roomType', 'pricable']);
        $query->where(function ($q) use ($type) {
            $q->where('pricable_type', $type);
            if ($type === 'room_type') {
                $q->orWhere(function ($q2) {
                    $q2->whereNull('pricable_type')->whereNotNull('room_type_id');
                })->orWhereNull('room_type_id');
            }
        });

        $corporateRates = $query->orderBy('created_at', 'desc')->paginate(15);
        $options        = $this->pricableOptions($type, $ownerId);

        return responseSuccess('success', ['Data fetched successfully'], [
            'corporateRates' => $corporateRates,
            'roomTypes'      => $options,
            'options'        => $options,
            'pricable_type'  => $type,
        ]);
    }

    /**
     * Show the form for creating a new corporate rate.
     */
    public function create()
    {
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return responseSuccess('success', ['Data fetched successfully'], ['roomTypes' => $roomTypes]);
    }

    /**
     * Store a newly created corporate rate.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'room_type_id' => 'nullable|exists:room_types,id',
            'rate_type' => 'required|in:fixed,percentage_discount,tiered',
            'rate_value' => 'required|numeric|min:0',
            'min_rooms' => 'nullable|integer|min:1',
            'max_rooms' => 'nullable|integer',
            'min_nights' => 'nullable|integer|min:1',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'required|date|after:contract_start_date',
            'payment_terms' => 'nullable|in:immediate,net_15,net_30,net_45,net_60',
            'credit_limit' => 'nullable|numeric|min:0',
            'requires_approval' => 'boolean',
            'blackout_dates' => 'nullable|array',
            'blackout_dates.*' => 'date',
            'special_conditions' => 'nullable|string|max:1000',
            'priority' => 'required|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
            return back()->withNotify($notify)->withInput();
        }

        CorporateRate::create(array_merge([
            'owner_id'             => (int) (getOwnerParentId() ?? auth()->guard('owner')->id()),
            'company_name'         => $request->company_name,
            'contact_person'       => $request->contact_person,
            'company_email'        => $request->contact_email,
            'company_phone'        => $request->contact_phone,
            // Group 9: rate_type/rate_value translated to the
            // resolver's columns (see corporateRateColumns).
            ...$this->corporateRateColumns($request),
            'minimum_rooms'        => $request->min_rooms,
            'minimum_nights'       => $request->min_nights,
            'contract_start_date'  => $request->contract_start_date,
            'contract_end_date'    => $request->contract_end_date,
            'requires_approval'    => $request->boolean('requires_approval') ? 1 : 0,
            'special_conditions'   => $request->special_conditions,
            'notes'                => $request->notes,
            'is_active'            => $request->boolean('is_active') ? 1 : 0,
        ], $this->pricableColumns($request)));

        return responseSuccess('success', ['Corporate rate created successfully']);
        return redirect()->route('owner.pricing.corporate.index')->withNotify($notify);
    }

    /**
     * Translate the form's rate_type/rate_value into the columns the
     * PricingResolver reads.
     *
     * Group 9: the old code stored the raw form rate_type ('fixed')
     * and always put rate_value into daily_rate. The resolver only
     * applies 'fixed_rate' + daily_rate, 'percentage_discount' +
     * discount_percentage, and 'fixed_discount' + daily_rate — so a
     * 'fixed' rate never matched and a percentage discount sat in the
     * wrong column. 'tiered' has no resolver branch and stays stored
     * but unapplied (recorded limit).
     */
    private function corporateRateColumns(Request $request): array
    {
        return match ($request->rate_type) {
            'fixed' => [
                'rate_type' => 'fixed_rate',
                'daily_rate' => (float) $request->rate_value,
                'discount_percentage' => null,
            ],
            'percentage_discount' => [
                'rate_type' => 'percentage_discount',
                'daily_rate' => null,
                'discount_percentage' => (float) $request->rate_value,
            ],
            default => [
                'rate_type' => $request->rate_type,
                'daily_rate' => (float) $request->rate_value,
                'discount_percentage' => null,
            ],
        };
    }

    /**
     * Display the specified corporate rate.
     */
    public function show($id)
    {
        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->with(['roomType'])
            ->findOrFail($id);
        
        
        
        return responseSuccess('success', ['Data fetched successfully'], ['rate' => $rate]);
    }

    /**
     * Show the form for editing the specified corporate rate.
     */
    public function edit($id)
    {
        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);
        
        
        $roomTypes = RoomType::currentOwner()->active()->get();
        
        return responseSuccess('success', ['Data fetched successfully'], ['rate' => $rate, 'roomTypes' => $roomTypes]);
    }

    /**
     * Update the specified corporate rate.
     */
    public function update(Request $request, $id)
    {
        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'room_type_id' => 'nullable|exists:room_types,id',
            'rate_type' => 'required|in:fixed,percentage_discount,tiered',
            'rate_value' => 'required|numeric|min:0',
            'min_rooms' => 'nullable|integer|min:1',
            'max_rooms' => 'nullable|integer',
            'min_nights' => 'nullable|integer|min:1',
            'contract_start_date' => 'required|date',
            'contract_end_date' => 'required|date|after:contract_start_date',
            'payment_terms' => 'nullable|in:immediate,net_15,net_30,net_45,net_60',
            'credit_limit' => 'nullable|numeric|min:0',
            'requires_approval' => 'boolean',
            'blackout_dates' => 'nullable|array',
            'blackout_dates.*' => 'date',
            'special_conditions' => 'nullable|string|max:1000',
            'priority' => 'required|integer|min:1|max:10',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', [$validator->errors()->first()]);
            return back()->withNotify($notify)->withInput();
        }

        $rate->update(array_merge([
            'company_name'         => $request->company_name,
            'contact_person'       => $request->contact_person,
            'company_email'        => $request->contact_email,
            'company_phone'        => $request->contact_phone,
            // Group 9: rate_type/rate_value translated to the
            // resolver's columns (see corporateRateColumns).
            ...$this->corporateRateColumns($request),
            'minimum_rooms'        => $request->min_rooms,
            'minimum_nights'       => $request->min_nights,
            'contract_start_date'  => $request->contract_start_date,
            'contract_end_date'    => $request->contract_end_date,
            'requires_approval'    => $request->boolean('requires_approval') ? 1 : 0,
            'special_conditions'   => $request->special_conditions,
            'notes'                => $request->notes,
            'is_active'            => $request->boolean('is_active') ? 1 : 0,
        ], $this->pricableColumns($request)));

        return responseSuccess('success', ['Corporate rate updated successfully']);
        return redirect()->route('owner.pricing.corporate.index')->withNotify($notify);
    }

    /**
     * Remove the specified corporate rate.
     */
    public function destroy($id)
    {
        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);
        
        $rate->delete();

        return responseSuccess('success', ['Corporate rate deleted successfully']);
    }

    /**
     * Get preview of corporate rate.
     */
    public function getPreview($id)
    {
        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->with(['roomType'])
            ->findOrFail($id);

        $basePrice = $rate->roomType ? $rate->roomType->daily_fare : 100; // Default base price

        $corporatePrice = $this->calculateCorporatePrice($rate, $basePrice);

        return response()->json([
            'success' => true,
            'data' => [
                'rate' => $rate,
                'preview' => [
                    'base_price' => $basePrice,
                    'corporate_price' => $corporatePrice,
                    'discount_amount' => $basePrice - $corporatePrice,
                    'discount_percentage' => $basePrice > 0 ? (($basePrice - $corporatePrice) / $basePrice) * 100 : 0
                ]
            ]
        ]);
    }

    /**
     * Get statistics for corporate rates.
     */
    public function getStats()
    {
        $ownerId = (getOwnerParentId() ?? auth()->guard('owner')->id());
        
        $stats = [
            'total_rates' => CorporateRate::forOwner($ownerId)->count(),
            'active_rates' => CorporateRate::forOwner($ownerId)->active()->count(),
            'expired_rates' => CorporateRate::forOwner($ownerId)->where('contract_end_date', '<', now())->count(),
            'expiring_soon' => CorporateRate::forOwner($ownerId)
                ->where('contract_end_date', '>', now())
                ->where('contract_end_date', '<=', now()->addDays(30))
                ->count(),
            'fixed_rates' => CorporateRate::forOwner($ownerId)->where('rate_type', 'fixed')->count(),
            'percentage_discount_rates' => CorporateRate::forOwner($ownerId)->where('rate_type', 'percentage_discount')->count(),
            'tiered_rates' => CorporateRate::forOwner($ownerId)->where('rate_type', 'tiered')->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get applicable corporate rates.
     */
    public function getApplicableRates(Request $request)
    {
        $rates = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->when($request->company_name, function ($query) use ($request) {
                $query->where('company_name', 'like', '%' . $request->company_name . '%');
            })
            ->when($request->room_type_id, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('room_type_id', $request->room_type_id)
                      ->orWhereNull('room_type_id');
                });
            })
            ->when($request->checkin_date, function ($query) use ($request) {
                $query->where('contract_start_date', '<=', $request->checkin_date)
                      ->where('contract_end_date', '>=', $request->checkin_date);
            })
            ->when($request->rooms_count, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->whereNull('min_rooms')
                      ->orWhere('min_rooms', '<=', $request->rooms_count);
                })->where(function ($q) use ($request) {
                    $q->whereNull('max_rooms')
                      ->orWhere('max_rooms', '>=', $request->rooms_count);
                });
            })
            ->when($request->nights_count, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->whereNull('min_nights')
                      ->orWhere('min_nights', '<=', $request->nights_count);
                });
            })
            ->with(['roomType'])
            ->orderBy('priority', 'desc')
            ->get();

        // Filter out rates with blackout dates
        if ($request->checkin_date && $request->checkout_date) {
            $rates = $rates->filter(function ($rate) use ($request) {
                if (!$rate->blackout_dates) {
                    return true;
                }

                $blackoutDates = json_decode($rate->blackout_dates, true);
                $checkinDate = now()->parse($request->checkin_date);
                $checkoutDate = now()->parse($request->checkout_date);

                foreach ($blackoutDates as $blackoutDate) {
                    $blackout = now()->parse($blackoutDate);
                    if ($blackout->between($checkinDate, $checkoutDate)) {
                        return false;
                    }
                }

                return true;
            });
        }

        return response()->json([
            'success' => true,
            'data' => $rates->values()
        ]);
    }

    /**
     * Bulk update corporate rates.
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rate_ids' => 'required|array',
            'rate_ids.*' => 'exists:corporate_rates,id',
            'action' => 'required|in:activate,deactivate,delete,extend_contract'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $rates = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->whereIn('id', $request->rate_ids);

        switch ($request->action) {
            case 'activate':
                $rates->update(['is_active' => 1]);
                $message = 'Rates activated successfully';
                break;
            case 'deactivate':
                $rates->update(['is_active' => 0]);
                $message = 'Rates deactivated successfully';
                break;
            case 'delete':
                $rates->delete();
                $message = 'Rates deleted successfully';
                break;
            case 'extend_contract':
                if ($request->extend_months) {
                    $rates->get()->each(function ($rate) use ($request) {
                        $rate->update([
                            'contract_end_date' => now()->parse($rate->contract_end_date)->addMonths($request->extend_months)
                        ]);
                    });
                    $message = 'Contracts extended successfully';
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Extension period is required'
                    ], 422);
                }
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Duplicate a corporate rate.
     */
    public function duplicate($id)
    {
        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $newRate = $rate->replicate();
        $newRate->company_name = $rate->company_name . ' (Copy)';
        $newRate->is_active = 0;
        $newRate->save();

        return responseSuccess('success', ['Corporate rate duplicated successfully']);
    }

    /**
     * Toggle active status of a corporate rate.
     */
    public function toggleActive($id)
    {
        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $rate->update(['is_active' => !$rate->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Rate status updated successfully',
            'is_active' => $rate->is_active
        ]);
    }

    /**
     * Get corporate rates by company.
     */
    public function getRatesByCompany(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $rates = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->where('company_name', 'like', '%' . $request->company_name . '%')
            ->active()
            ->with(['roomType'])
            ->orderBy('priority', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $rates
        ]);
    }

    /**
     * Calculate corporate price based on rate configuration.
     */
    private function calculateCorporatePrice($rate, $basePrice, $roomsCount = 1)
    {
        switch ($rate->rate_type) {
            case 'fixed':
                return $rate->rate_value;
            
            case 'percentage_discount':
                return $basePrice * (1 - $rate->rate_value / 100);
            
            case 'tiered':
                // For tiered pricing, you might have different rates based on volume
                // This is a simplified implementation
                if ($roomsCount >= 10) {
                    $discountPercentage = min($rate->rate_value + 5, 50); // Max 50% discount
                } elseif ($roomsCount >= 5) {
                    $discountPercentage = $rate->rate_value;
                } else {
                    $discountPercentage = max($rate->rate_value - 5, 0); // Min 0% discount
                }
                return $basePrice * (1 - $discountPercentage / 100);
            
            default:
                return $basePrice;
        }
    }

    /**
     * Calculate corporate rate for booking.
     */
    public function calculateCorporateRate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string',
            'room_type_id' => 'required|exists:room_types,id',
            'base_price' => 'required|numeric|min:0',
            'checkin_date' => 'required|date',
            'checkout_date' => 'required|date|after:checkin_date',
            'rooms_count' => 'nullable|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $roomsCount = $request->rooms_count ?? 1;
        $checkinDate = now()->parse($request->checkin_date);
        $checkoutDate = now()->parse($request->checkout_date);
        $nightsCount = $checkinDate->diffInDays($checkoutDate);

        $applicableRate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->where('company_name', $request->company_name)
            ->where(function ($query) use ($request) {
                $query->where('room_type_id', $request->room_type_id)
                      ->orWhereNull('room_type_id');
            })
            ->where('contract_start_date', '<=', $request->checkin_date)
            ->where('contract_end_date', '>=', $request->checkin_date)
            ->where(function ($query) use ($roomsCount) {
                $query->whereNull('min_rooms')
                      ->orWhere('min_rooms', '<=', $roomsCount);
            })
            ->where(function ($query) use ($roomsCount) {
                $query->whereNull('max_rooms')
                      ->orWhere('max_rooms', '>=', $roomsCount);
            })
            ->where(function ($query) use ($nightsCount) {
                $query->whereNull('min_nights')
                      ->orWhere('min_nights', '<=', $nightsCount);
            })
            ->orderBy('priority', 'desc')
            ->first();

        if (!$applicableRate) {
            return response()->json([
                'success' => false,
                'message' => 'No applicable corporate rate found for this company'
            ], 404);
        }

        // Check blackout dates
        if ($applicableRate->blackout_dates) {
            $blackoutDates = json_decode($applicableRate->blackout_dates, true);
            foreach ($blackoutDates as $blackoutDate) {
                $blackout = now()->parse($blackoutDate);
                if ($blackout->between($checkinDate, $checkoutDate)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Corporate rate not available due to blackout dates'
                    ], 422);
                }
            }
        }

        $corporatePrice = $this->calculateCorporatePrice($applicableRate, $request->base_price, $roomsCount);
        $totalSavings = ($request->base_price - $corporatePrice) * $roomsCount * $nightsCount;

        return response()->json([
            'success' => true,
            'data' => [
                'rate' => $applicableRate,
                'base_price' => $request->base_price,
                'corporate_price' => $corporatePrice,
                'price_per_room_per_night' => $corporatePrice,
                'total_base_cost' => $request->base_price * $roomsCount * $nightsCount,
                'total_corporate_cost' => $corporatePrice * $roomsCount * $nightsCount,
                'total_savings' => $totalSavings,
                'savings_percentage' => $request->base_price > 0 ? (($request->base_price - $corporatePrice) / $request->base_price) * 100 : 0,
                'requires_approval' => $applicableRate->requires_approval,
                'payment_terms' => $applicableRate->payment_terms,
                'credit_limit' => $applicableRate->credit_limit
            ]
        ]);
    }

    /**
     * Get expiring contracts.
     */
    public function getExpiringContracts(Request $request)
    {
        $days = $request->days ?? 30;
        
        $expiringRates = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->where('contract_end_date', '>', now())
            ->where('contract_end_date', '<=', now()->addDays($days))
            ->with(['roomType'])
            ->orderBy('contract_end_date', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $expiringRates
        ]);
    }

    /**
     * Get expiring rates (alias for getExpiringContracts for route compatibility).
     */
    public function getExpiringRates(Request $request)
    {
        $days = $request->days ?? 30;
        
        $expiringRates = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->active()
            ->where('contract_end_date', '>', now())
            ->where('contract_end_date', '<=', now()->addDays($days))
            ->with(['roomType'])
            ->orderBy('contract_end_date', 'asc')
            ->get();

        // Add days_until_expiry for frontend compatibility
        $expiringRates->each(function ($rate) {
            $rate->days_until_expiry = now()->diffInDays($rate->contract_end_date, false);
        });

        return response()->json([
            'success' => true,
            'data' => $expiringRates
        ]);
    }

    /**
     * Extend contract for a corporate rate.
     */
    public function extendContract(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'extend_months' => 'required|integer|min:1|max:60',
            'new_rate_value' => 'nullable|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $rate = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->findOrFail($id);

        $updateData = [
            'contract_end_date' => now()->parse($rate->contract_end_date)->addMonths($request->extend_months)
        ];

        if ($request->new_rate_value !== null) {
            $updateData['rate_value'] = $request->new_rate_value;
        }

        $rate->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Contract extended successfully',
            'data' => $rate->fresh()
        ]);
    }

    /**
     * Renew a contract — alias for extendContract.
     */
    public function renewContract(Request $request, $id)
    {
        return $this->extendContract($request, $id);
    }

    /**
     * Get corporate rates for a specific company.
     */
    public function getByCompany(Request $request, $company)
    {
        $rates = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->forCompany($company)
            ->with(['roomType'])
            ->orderBy('contract_end_date', 'desc')
            ->get();

        return response()->json(['success' => true, 'data' => $rates]);
    }

    /**
     * Search corporate rates by company name, contract number, contact person, or email.
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'nullable|string|max:255',
            'rate_type' => 'nullable|in:percentage_discount,fixed_discount,fixed_rate',
            'status' => 'nullable|in:active,inactive,expired,expiring',
            'room_type_id' => 'nullable|exists:room_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $query = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))->with(['roomType']);

        if ($request->filled('q')) {
            $needle = '%' . $request->q . '%';
            $query->where(function ($sub) use ($needle) {
                $sub->where('company_name', 'like', $needle)
                    ->orWhere('contract_number', 'like', $needle)
                    ->orWhere('contact_person', 'like', $needle)
                    ->orWhere('company_email', 'like', $needle);
            });
        }
        if ($request->filled('rate_type')) {
            $query->where('rate_type', $request->rate_type);
        }
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }
        if ($request->status === 'active') {
            $query->active();
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($request->status === 'expired') {
            $query->where('contract_end_date', '<', now());
        } elseif ($request->status === 'expiring') {
            $query->active()
                  ->where('contract_end_date', '>', now())
                  ->where('contract_end_date', '<=', now()->addDays(30));
        }

        $results = $query->orderBy('company_name')->limit(100)->get();

        return response()->json(['success' => true, 'data' => $results]);
    }

    /**
     * List distinct companies with aggregated contract metadata.
     */
    public function getCompanies()
    {
        $companies = CorporateRate::forOwner((getOwnerParentId() ?? auth()->guard('owner')->id()))
            ->selectRaw('company_name, company_email, company_phone, COUNT(*) as rate_count, MAX(contract_end_date) as latest_contract_end, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->groupBy('company_name', 'company_email', 'company_phone')
            ->orderBy('company_name')
            ->get();

        return response()->json(['success' => true, 'data' => $companies]);
    }
}
