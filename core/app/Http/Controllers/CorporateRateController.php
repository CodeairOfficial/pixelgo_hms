<?php

namespace App\Http\Controllers;

use App\Models\CorporateRate;
use App\Services\CorporateRateService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class CorporateRateController extends Controller
{
    protected $corporateRateService;

    public function __construct(CorporateRateService $corporateRateService)
    {
        $this->corporateRateService = $corporateRateService;
    }

    /**
     * Display a listing of corporate rates.
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'company_name' => 'nullable|string',
            'rate_type' => 'nullable|in:fixed,discount',
            'is_active' => 'nullable|boolean',
            'contract_status' => 'nullable|in:active,expired,not_started,no_contract',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);

        try {
            $query = CorporateRate::forOwner($request->owner_id)
                ->with(['roomType']);

            if ($request->has('room_type_id')) {
                $query->forRoomType($request->room_type_id);
            }

            if ($request->has('company_name')) {
                $query->where('company_name', 'like', '%' . $request->company_name . '%');
            }

            if ($request->has('rate_type')) {
                $query->where('rate_type', $request->rate_type);
            }

            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            if ($request->has('contract_status')) {
                $now = Carbon::now();
                switch ($request->contract_status) {
                    case 'active':
                        $query->where(function ($q) use ($now) {
                            $q->where(function ($subQ) use ($now) {
                                $subQ->whereNull('contract_start_date')
                                     ->orWhere('contract_start_date', '<=', $now);
                            })->where(function ($subQ) use ($now) {
                                $subQ->whereNull('contract_end_date')
                                     ->orWhere('contract_end_date', '>=', $now);
                            });
                        });
                        break;
                    case 'expired':
                        $query->where('contract_end_date', '<', $now);
                        break;
                    case 'not_started':
                        $query->where('contract_start_date', '>', $now);
                        break;
                    case 'no_contract':
                        $query->whereNull('contract_start_date')
                              ->whereNull('contract_end_date');
                        break;
                }
            }

            $rates = $query->orderBy('company_name')
                ->orderBy('created_at', 'desc')
                ->paginate($request->per_page ?? 20);

            return response()->json([
                'success' => true,
                'data' => $rates
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving corporate rates: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created corporate rate.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'nullable|integer',
            'company_name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'rate_type' => 'required|in:fixed,discount',
            'daily_rate' => 'nullable|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'monthly_rate' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'contract_number' => 'nullable|string|max:100',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after_or_equal:contract_start_date',
            'applicable_booking_types' => 'nullable|array',
            'applicable_booking_types.*' => 'in:daily,hourly,monthly',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'minimum_nights' => 'nullable|integer|min:1',
            'minimum_rooms' => 'nullable|integer|min:1',
            'requires_approval' => 'boolean',
            'notes' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        try {
            $rate = $this->corporateRateService->createCorporateRate($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Corporate rate created successfully',
                'data' => $rate->load('roomType')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating corporate rate: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified corporate rate.
     */
    public function show($id): JsonResponse
    {
        try {
            $rate = CorporateRate::with(['roomType'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $rate
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Corporate rate not found'
            ], 404);
        }
    }

    /**
     * Update the specified corporate rate.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'company_name' => 'sometimes|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'rate_type' => 'sometimes|in:fixed,discount',
            'daily_rate' => 'nullable|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'monthly_rate' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'contract_number' => 'nullable|string|max:100',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after_or_equal:contract_start_date',
            'applicable_booking_types' => 'nullable|array',
            'applicable_booking_types.*' => 'in:daily,hourly,monthly',
            'applicable_days' => 'nullable|array',
            'applicable_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'minimum_nights' => 'nullable|integer|min:1',
            'minimum_rooms' => 'nullable|integer|min:1',
            'requires_approval' => 'boolean',
            'notes' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        try {
            $rate = $this->corporateRateService->updateCorporateRate($id, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Corporate rate updated successfully',
                'data' => $rate->load('roomType')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating corporate rate: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified corporate rate.
     */
    public function destroy($id): JsonResponse
    {
        try {
            $this->corporateRateService->deleteCorporateRate($id);

            return response()->json([
                'success' => true,
                'message' => 'Corporate rate deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting corporate rate: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get corporate rate preview for a booking.
     */
    public function getPreview(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'room_type_id' => 'required|integer',
            'company_name' => 'required|string',
            'check_in_date' => 'required|date',
            'booking_type' => 'required|in:daily,hourly,monthly',
            'number_of_rooms' => 'required|integer|min:1',
            'number_of_nights' => 'required|integer|min:1',
            'base_price' => 'required|numeric|min:0'
        ]);

        try {
            $preview = $this->corporateRateService->getCorporateRatePreview([
                'owner_id' => $request->owner_id,
                'room_type_id' => $request->room_type_id,
                'company_name' => $request->company_name,
                'check_in_date' => $request->check_in_date,
                'booking_type' => $request->booking_type,
                'number_of_rooms' => $request->number_of_rooms,
                'number_of_nights' => $request->number_of_nights,
                'base_price' => $request->base_price
            ]);

            return response()->json([
                'success' => true,
                'data' => $preview
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating corporate rate preview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get corporate rate statistics.
     */
    public function getStats(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        try {
            $stats = $this->corporateRateService->getCorporateRateStats(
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
                'message' => 'Error retrieving corporate rate statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get corporate rates for a specific company.
     */
    public function getByCompany(Request $request, $companyName): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer'
        ]);

        try {
            $rates = $this->corporateRateService->getCorporateRatesForCompany(
                $request->owner_id,
                $companyName
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'company_name' => $companyName,
                    'total_rates' => count($rates),
                    'rates' => $rates
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving corporate rates for company: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search corporate rates.
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'search_term' => 'required|string|min:2',
            'filters' => 'nullable|array',
            'filters.room_type_id' => 'nullable|integer',
            'filters.rate_type' => 'nullable|in:fixed,discount',
            'filters.is_active' => 'nullable|boolean',
            'filters.requires_approval' => 'nullable|boolean',
            'filters.contract_status' => 'nullable|in:active,expired,not_started,no_contract'
        ]);

        try {
            $results = $this->corporateRateService->searchCorporateRates(
                $request->owner_id,
                $request->search_term,
                $request->filters ?? []
            );

            return response()->json([
                'success' => true,
                'data' => [
                    'search_term' => $request->search_term,
                    'total_results' => count($results),
                    'results' => $results
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching corporate rates: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get expiring corporate rates.
     */
    public function getExpiringRates(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'days_ahead' => 'nullable|integer|min:1|max:365'
        ]);

        try {
            $daysAhead = $request->days_ahead ?? 30;
            $expirationDate = Carbon::now()->addDays($daysAhead);

            $expiringRates = CorporateRate::active()
                ->forOwner($request->owner_id)
                ->whereNotNull('contract_end_date')
                ->where('contract_end_date', '<=', $expirationDate)
                ->where('contract_end_date', '>=', Carbon::now())
                ->with(['roomType'])
                ->orderBy('contract_end_date')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'days_ahead' => $daysAhead,
                    'expiration_date' => $expirationDate->toDateString(),
                    'total_expiring' => $expiringRates->count(),
                    'expiring_rates' => $expiringRates->map(function ($rate) {
                        return [
                            'id' => $rate->id,
                            'company_name' => $rate->company_name,
                            'room_type' => $rate->roomType ? $rate->roomType->name : 'All Room Types',
                            'contract_end_date' => $rate->contract_end_date->toDateString(),
                            'days_until_expiry' => Carbon::now()->diffInDays($rate->contract_end_date),
                            'contact_person' => $rate->contact_person,
                            'contact_email' => $rate->contact_email,
                            'contract_number' => $rate->contract_number
                        ];
                    })
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving expiring corporate rates: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Renew a corporate rate contract.
     */
    public function renewContract(Request $request, $id): JsonResponse
    {
        $request->validate([
            'new_end_date' => 'required|date|after:today',
            'update_rates' => 'nullable|array',
            'update_rates.daily_rate' => 'nullable|numeric|min:0',
            'update_rates.hourly_rate' => 'nullable|numeric|min:0',
            'update_rates.monthly_rate' => 'nullable|numeric|min:0',
            'update_rates.discount_percentage' => 'nullable|numeric|min:0|max:100'
        ]);

        try {
            $rate = CorporateRate::findOrFail($id);
            
            $updateData = [
                'contract_end_date' => $request->new_end_date
            ];

            if ($request->has('update_rates')) {
                $updateData = array_merge($updateData, $request->update_rates);
            }

            $renewedRate = $this->corporateRateService->updateCorporateRate($id, $updateData);

            return response()->json([
                'success' => true,
                'message' => 'Corporate rate contract renewed successfully',
                'data' => [
                    'id' => $renewedRate->id,
                    'company_name' => $renewedRate->company_name,
                    'old_end_date' => $rate->contract_end_date?->toDateString(),
                    'new_end_date' => $renewedRate->contract_end_date->toDateString(),
                    'contract_status' => $renewedRate->getContractStatus()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error renewing corporate rate contract: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle active status of a corporate rate.
     */
    public function toggleActive($id): JsonResponse
    {
        try {
            $rate = CorporateRate::findOrFail($id);
            $rate->is_active = !$rate->is_active;
            $rate->save();

            return response()->json([
                'success' => true,
                'message' => 'Corporate rate status updated successfully',
                'data' => [
                    'id' => $rate->id,
                    'is_active' => $rate->is_active
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error toggling corporate rate status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk update corporate rates.
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'rate_ids' => 'required|array',
            'rate_ids.*' => 'integer',
            'updates' => 'required|array',
            'updates.is_active' => 'sometimes|boolean',
            'updates.requires_approval' => 'sometimes|boolean',
            'updates.discount_percentage' => 'sometimes|numeric|min:0|max:100'
        ]);

        try {
            $updatedRates = [];
            
            foreach ($request->rate_ids as $rateId) {
                $rate = $this->corporateRateService->updateCorporateRate($rateId, $request->updates);
                $updatedRates[] = $rate;
            }

            return response()->json([
                'success' => true,
                'message' => 'Corporate rates updated successfully',
                'data' => [
                    'updated_count' => count($updatedRates),
                    'rates' => $updatedRates
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error bulk updating corporate rates: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get companies with corporate rates.
     */
    public function getCompanies(Request $request): JsonResponse
    {
        $request->validate([
            'owner_id' => 'required|integer',
            'is_active' => 'nullable|boolean'
        ]);

        try {
            $query = CorporateRate::forOwner($request->owner_id);

            if ($request->has('is_active')) {
                $query->where('is_active', $request->is_active);
            }

            $companies = $query->select('company_name', 'contact_person', 'contact_email')
                ->distinct('company_name')
                ->orderBy('company_name')
                ->get()
                ->groupBy('company_name')
                ->map(function ($rates, $companyName) {
                    $firstRate = $rates->first();
                    return [
                        'company_name' => $companyName,
                        'contact_person' => $firstRate->contact_person,
                        'contact_email' => $firstRate->contact_email,
                        'total_rates' => $rates->count()
                    ];
                })
                ->values();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_companies' => $companies->count(),
                    'companies' => $companies
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving companies: ' . $e->getMessage()
            ], 500);
        }
    }
}