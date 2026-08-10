<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\CorporateRate;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CorporateRateController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'company_name' => 'required|string|max:255',
            'company_email' => 'nullable|email|max:255',
            'company_phone' => 'nullable|string|max:30',
            'contact_person' => 'nullable|string|max:255',
            'company_address' => 'nullable|string|max:1000',
            'contract_number' => 'nullable|string|max:100',
            'room_type_id' => 'nullable|exists:room_types,id',
            'rate_type' => 'required|in:percentage_discount,fixed_discount,fixed_rate',
            'daily_rate' => 'nullable|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'monthly_rate' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'minimum_nights' => 'nullable|integer|min:1',
            'minimum_rooms' => 'nullable|integer|min:1',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after_or_equal:contract_start_date',
            'applicable_booking_types' => 'nullable|array',
            'applicable_booking_types.*' => 'in:daily,hourly,monthly',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'requires_approval' => 'nullable|boolean',
            'terms_and_conditions' => 'nullable|string|max:5000',
            'notes' => 'nullable|string|max:2000',
            'is_active' => 'nullable|boolean',
        ];
    }

    private function payload(Request $request): array
    {
        return [
            'room_type_id' => $request->room_type_id,
            'company_name' => $request->company_name,
            'company_email' => $request->company_email,
            'company_phone' => $request->company_phone,
            'contact_person' => $request->contact_person,
            'company_address' => $request->company_address,
            'contract_number' => $request->contract_number,
            'rate_type' => $request->rate_type,
            'daily_rate' => $request->daily_rate,
            'hourly_rate' => $request->hourly_rate,
            'monthly_rate' => $request->monthly_rate,
            'discount_percentage' => $request->discount_percentage,
            'minimum_nights' => $request->minimum_nights,
            'minimum_rooms' => $request->minimum_rooms,
            'contract_start_date' => $request->contract_start_date,
            'contract_end_date' => $request->contract_end_date,
            'applicable_booking_types' => $request->applicable_booking_types ?: null,
            'applicable_days' => $request->applicable_days ?: null,
            'requires_approval' => $request->boolean('requires_approval'),
            'terms_and_conditions' => $request->terms_and_conditions,
            'notes' => $request->notes,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    public function index(Request $request)
    {
        $pageTitle = 'Corporate Rates';
        $ownerId = auth()->guard('owner')->id();

        $query = CorporateRate::forOwner($ownerId)->with(['roomType']);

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

        if ($request->filled('company')) {
            $query->forCompany($request->company);
        }

        $corporateRates = $query->orderBy('created_at', 'desc')->paginate(15);
        $roomTypes = RoomType::currentOwner()->active()->get();

        return view('owner.pricing.corporate.index', compact('pageTitle', 'corporateRates', 'roomTypes'));
    }

    public function create()
    {
        $pageTitle = 'Create Corporate Rate';
        $roomTypes = RoomType::currentOwner()->active()->get();
        return view('owner.pricing.corporate.create', compact('pageTitle', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules());

        if ($validator->fails()) {
            $notify[] = ['error', $validator->errors()->first()];
            return back()->withNotify($notify)->withInput();
        }

        $data = $this->payload($request);
        $data['owner_id'] = auth()->guard('owner')->id();

        CorporateRate::create($data);

        $notify[] = ['success', 'Corporate rate created successfully'];
        return redirect()->route('owner.pricing.corporate.index')->withNotify($notify);
    }

    public function show($id)
    {
        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->findOrFail($id);

        $pageTitle = 'Corporate Rate Details';
        return view('owner.pricing.corporate.show', compact('pageTitle', 'rate'));
    }

    public function edit($id)
    {
        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())->findOrFail($id);
        $pageTitle = 'Edit Corporate Rate';
        $roomTypes = RoomType::currentOwner()->active()->get();
        return view('owner.pricing.corporate.edit', compact('pageTitle', 'rate', 'roomTypes'));
    }

    public function update(Request $request, $id)
    {
        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())->findOrFail($id);

        $validator = Validator::make($request->all(), $this->rules(true));

        if ($validator->fails()) {
            $notify[] = ['error', $validator->errors()->first()];
            return back()->withNotify($notify)->withInput();
        }

        $rate->update($this->payload($request));

        $notify[] = ['success', 'Corporate rate updated successfully'];
        return redirect()->route('owner.pricing.corporate.index')->withNotify($notify);
    }

    public function destroy($id)
    {
        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())->findOrFail($id);
        $rate->delete();

        $notify[] = ['success', 'Corporate rate deleted successfully'];
        return back()->withNotify($notify);
    }

    public function getPreview($id)
    {
        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->with(['roomType'])
            ->findOrFail($id);

        $basePrice = $rate->roomType
            ? ($rate->roomType->daily_fare ?? $rate->roomType->fare ?? 100)
            : 100;

        $corporatePrice = $rate->calculateCorporatePrice($basePrice, 'daily');
        $discountAmount = $basePrice - $corporatePrice;

        return response()->json([
            'success' => true,
            'data' => [
                'rate' => $rate,
                'preview' => [
                    'base_price' => round($basePrice, 2),
                    'corporate_price' => round($corporatePrice, 2),
                    'discount_amount' => round($discountAmount, 2),
                    'discount_percentage' => $basePrice > 0 ? round(($discountAmount / $basePrice) * 100, 2) : 0,
                ],
            ],
        ]);
    }

    public function getStats()
    {
        $ownerId = auth()->guard('owner')->id();

        $stats = [
            'total_rates' => CorporateRate::forOwner($ownerId)->count(),
            'active_rates' => CorporateRate::forOwner($ownerId)->active()->count(),
            'expired_rates' => CorporateRate::forOwner($ownerId)->where('contract_end_date', '<', now())->count(),
            'expiring_soon' => CorporateRate::forOwner($ownerId)
                ->where('contract_end_date', '>', now())
                ->where('contract_end_date', '<=', now()->addDays(30))
                ->count(),
            'fixed_rates' => CorporateRate::forOwner($ownerId)->where('rate_type', 'fixed_rate')->count(),
            'percentage_discount_rates' => CorporateRate::forOwner($ownerId)->where('rate_type', 'percentage_discount')->count(),
            'fixed_discount_rates' => CorporateRate::forOwner($ownerId)->where('rate_type', 'fixed_discount')->count(),
        ];

        return response()->json(['success' => true, 'data' => $stats]);
    }

    public function getExpiringRates(Request $request)
    {
        $days = (int) ($request->days ?? 30);

        $expiringRates = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->active()
            ->where('contract_end_date', '>', now())
            ->where('contract_end_date', '<=', now()->addDays($days))
            ->with(['roomType'])
            ->orderBy('contract_end_date', 'asc')
            ->get();

        $expiringRates->each(function ($rate) {
            $rate->days_until_expiry = (int) round(now()->diffInDays(Carbon::parse($rate->contract_end_date), false));
        });

        return response()->json(['success' => true, 'data' => $expiringRates]);
    }

    public function toggleActive($id)
    {
        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())->findOrFail($id);
        $rate->update(['is_active' => !$rate->is_active]);

        return response()->json([
            'success' => true,
            'message' => 'Rate status updated successfully',
            'is_active' => $rate->is_active,
        ]);
    }

    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rate_ids' => 'required|array',
            'rate_ids.*' => 'exists:corporate_rates,id',
            'action' => 'required|in:activate,deactivate,delete,extend_contract',
            'extend_months' => 'required_if:action,extend_contract|nullable|integer|min:1|max:60',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $rates = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->whereIn('id', $request->rate_ids);

        switch ($request->action) {
            case 'activate':
                $rates->update(['is_active' => true]);
                $message = 'Rates activated successfully';
                break;
            case 'deactivate':
                $rates->update(['is_active' => false]);
                $message = 'Rates deactivated successfully';
                break;
            case 'delete':
                $rates->delete();
                $message = 'Rates deleted successfully';
                break;
            case 'extend_contract':
                $months = (int) $request->extend_months;
                $rates->get()->each(function ($rate) use ($months) {
                    $rate->update([
                        'contract_end_date' => Carbon::parse($rate->contract_end_date)->addMonths($months),
                    ]);
                });
                $message = 'Contracts extended successfully';
                break;
            default:
                $message = 'No action taken';
        }

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function duplicate($id)
    {
        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())->findOrFail($id);

        $newRate = $rate->replicate();
        $newRate->company_name = $rate->company_name . ' (Copy)';
        $newRate->contract_number = null;
        $newRate->is_active = false;
        $newRate->save();

        $notify[] = ['success', 'Corporate rate duplicated successfully'];
        return back()->withNotify($notify);
    }

    public function getApplicableRates(Request $request)
    {
        $rates = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->active()
            ->when($request->company_name, fn ($q) => $q->forCompany($request->company_name))
            ->when($request->room_type_id, fn ($q) => $q->forRoomType($request->room_type_id))
            ->when($request->checkin_date, fn ($q) => $q->validForDate($request->checkin_date))
            ->when($request->rooms_count, function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->whereNull('minimum_rooms')->orWhere('minimum_rooms', '<=', $request->rooms_count);
                });
            })
            ->when($request->nights_count, function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->whereNull('minimum_nights')->orWhere('minimum_nights', '<=', $request->nights_count);
                });
            })
            ->with(['roomType'])
            ->orderBy('discount_percentage', 'desc')
            ->get();

        return response()->json(['success' => true, 'data' => $rates->values()]);
    }

    public function calculateCorporateRate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string',
            'room_type_id' => 'required|exists:room_types,id',
            'base_price' => 'required|numeric|min:0',
            'checkin_date' => 'required|date',
            'checkout_date' => 'required|date|after:checkin_date',
            'rooms_count' => 'nullable|integer|min:1',
            'booking_type' => 'nullable|in:daily,hourly,monthly',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $roomsCount = (int) ($request->rooms_count ?? 1);
        $checkin = Carbon::parse($request->checkin_date);
        $checkout = Carbon::parse($request->checkout_date);
        $nights = max(1, (int) $checkin->diffInDays($checkout));
        $bookingType = $request->booking_type ?? 'daily';

        $applicableRate = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->active()
            ->forCompany($request->company_name)
            ->forRoomType($request->room_type_id)
            ->validForDate($request->checkin_date)
            ->where(function ($q) use ($roomsCount) {
                $q->whereNull('minimum_rooms')->orWhere('minimum_rooms', '<=', $roomsCount);
            })
            ->where(function ($q) use ($nights) {
                $q->whereNull('minimum_nights')->orWhere('minimum_nights', '<=', $nights);
            })
            ->orderBy('discount_percentage', 'desc')
            ->first();

        if (!$applicableRate) {
            return response()->json([
                'success' => false,
                'message' => 'No applicable corporate rate found for this company',
            ], 404);
        }

        if (!$applicableRate->appliesToBookingType($bookingType)) {
            return response()->json([
                'success' => false,
                'message' => 'Corporate rate does not apply to ' . $bookingType . ' bookings',
            ], 422);
        }

        $corporatePrice = $applicableRate->calculateCorporatePrice($request->base_price, $bookingType);
        $totalBase = $request->base_price * $roomsCount * $nights;
        $totalCorporate = $corporatePrice * $roomsCount * $nights;

        return response()->json([
            'success' => true,
            'data' => [
                'rate' => $applicableRate,
                'base_price' => $request->base_price,
                'corporate_price' => round($corporatePrice, 2),
                'total_base_cost' => round($totalBase, 2),
                'total_corporate_cost' => round($totalCorporate, 2),
                'total_savings' => round($totalBase - $totalCorporate, 2),
                'savings_percentage' => $request->base_price > 0
                    ? round((($request->base_price - $corporatePrice) / $request->base_price) * 100, 2)
                    : 0,
                'requires_approval' => $applicableRate->requires_approval,
            ],
        ]);
    }

    public function extendContract(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'extend_months' => 'required|integer|min:1|max:60',
            'new_discount_percentage' => 'nullable|numeric|min:0|max:100',
            'new_daily_rate' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $rate = CorporateRate::forOwner(auth()->guard('owner')->id())->findOrFail($id);

        $update = [
            'contract_end_date' => Carbon::parse($rate->contract_end_date)->addMonths((int) $request->extend_months),
        ];

        if ($request->filled('new_discount_percentage')) {
            $update['discount_percentage'] = $request->new_discount_percentage;
        }
        if ($request->filled('new_daily_rate')) {
            $update['daily_rate'] = $request->new_daily_rate;
        }

        $rate->update($update);

        return response()->json([
            'success' => true,
            'message' => 'Contract extended successfully',
            'data' => $rate->fresh(),
        ]);
    }

    public function renewContract(Request $request, $id)
    {
        return $this->extendContract($request, $id);
    }

    public function getByCompany(Request $request, $company)
    {
        $rates = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->forCompany($company)
            ->with(['roomType'])
            ->orderBy('contract_end_date', 'desc')
            ->get();

        return response()->json(['success' => true, 'data' => $rates]);
    }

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

        $query = CorporateRate::forOwner(auth()->guard('owner')->id())->with(['roomType']);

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

    public function getCompanies()
    {
        $companies = CorporateRate::forOwner(auth()->guard('owner')->id())
            ->selectRaw('company_name, company_email, company_phone, COUNT(*) as rate_count, MAX(contract_end_date) as latest_contract_end, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->groupBy('company_name', 'company_email', 'company_phone')
            ->orderBy('company_name')
            ->get();

        return response()->json(['success' => true, 'data' => $companies]);
    }
}
