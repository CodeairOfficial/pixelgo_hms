<?php

namespace App\Services;

use App\Models\CorporateRate;
use Carbon\Carbon;

class CorporateRateService
{
    /**
     * Apply corporate rate to a booking.
     */
    public function applyCorporateRate($params)
    {
        $ownerId = $params['owner_id'];
        $roomTypeId = $params['room_type_id'];
        $companyName = $params['company_name'];
        $bookingType = $params['booking_type'];
        $checkInDate = Carbon::parse($params['check_in_date']);
        $numberOfRooms = $params['number_of_rooms'];
        $numberOfNights = $params['number_of_nights'];
        $basePrice = $params['base_price'];

        // Find applicable corporate rate
        $corporateRate = $this->getApplicableCorporateRate(
            $ownerId, 
            $roomTypeId, 
            $companyName, 
            $checkInDate, 
            $bookingType, 
            $numberOfRooms, 
            $numberOfNights
        );

        if (!$corporateRate) {
            return [
                'applied' => false,
                'final_price' => $basePrice,
                'rule_info' => null,
                'calculation_details' => null
            ];
        }

        $finalPrice = $corporateRate->calculateCorporatePrice($basePrice, $bookingType);

        return [
            'applied' => true,
            'final_price' => $finalPrice,
            'rule_info' => [
                'type' => 'corporate',
                'rate_id' => $corporateRate->id,
                'name' => "Corporate Rate - {$corporateRate->company_name}",
                'description' => "Special rate for {$corporateRate->company_name}",
                'company_name' => $corporateRate->company_name,
                'rate_type' => $corporateRate->rate_type,
                'adjustment_type' => $corporateRate->rate_type === 'discount' ? 'percentage' : 'fixed',
                'adjustment_value' => $corporateRate->rate_type === 'discount' 
                    ? $corporateRate->discount_percentage 
                    : $corporateRate->getRateForBookingType($bookingType),
                'price_before' => $basePrice,
                'price_after' => $finalPrice,
                'contract_number' => $corporateRate->contract_number,
                'requires_approval' => $corporateRate->requires_approval
            ],
            'calculation_details' => [
                'rule_type' => 'corporate',
                'rule_name' => "Corporate Rate - {$corporateRate->company_name}",
                'calculation' => $this->getCalculationDescription($corporateRate, $bookingType, $basePrice, $finalPrice),
                'applied_at' => now()->toISOString()
            ]
        ];
    }

    /**
     * Get applicable corporate rate for a booking.
     */
    protected function getApplicableCorporateRate($ownerId, $roomTypeId, $companyName, $checkInDate, $bookingType, $numberOfRooms, $numberOfNights)
    {
        $dayOfWeek = strtolower($checkInDate->format('l'));

        return CorporateRate::active()
            ->forOwner($ownerId)
            ->forRoomType($roomTypeId)
            ->forCompany($companyName)
            ->validForDate($checkInDate)
            ->where(function ($query) use ($bookingType) {
                // Check if rate applies to this booking type
                $query->whereJsonContains('applicable_booking_types', $bookingType)
                      ->orWhereNull('applicable_booking_types')
                      ->orWhere('applicable_booking_types', '[]');
            })
            ->where(function ($query) use ($dayOfWeek) {
                // Check if rate applies to the day of the week
                $query->whereJsonContains('applicable_days', $dayOfWeek)
                      ->orWhereNull('applicable_days')
                      ->orWhere('applicable_days', '[]');
            })
            ->where(function ($query) use ($numberOfRooms, $numberOfNights) {
                // Check minimum requirements
                $query->where(function ($q) use ($numberOfRooms) {
                    $q->whereNull('minimum_rooms')
                      ->orWhere('minimum_rooms', '<=', $numberOfRooms);
                })->where(function ($q) use ($numberOfNights) {
                    $q->whereNull('minimum_nights')
                      ->orWhere('minimum_nights', '<=', $numberOfNights);
                });
            })
            ->orderBy('created_at', 'desc')
            ->first();
    }

    /**
     * Get a human-readable calculation description.
     */
    protected function getCalculationDescription($corporateRate, $bookingType, $priceBefore, $priceAfter)
    {
        $companyName = $corporateRate->company_name;
        
        if ($corporateRate->rate_type === 'fixed') {
            $fixedRate = $corporateRate->getRateForBookingType($bookingType);
            return "Applied Corporate Rate for {$companyName}: Fixed rate ${fixedRate}";
        } elseif ($corporateRate->rate_type === 'discount') {
            $discountPercentage = $corporateRate->discount_percentage;
            return "Applied Corporate Rate for {$companyName}: {$priceBefore} -{$discountPercentage}% = {$priceAfter}";
        }

        return "Applied Corporate Rate for {$companyName}: {$priceBefore} → {$priceAfter}";
    }

    /**
     * Get corporate rates for a company.
     */
    public function getCorporateRatesForCompany($ownerId, $companyName)
    {
        return CorporateRate::active()
            ->forOwner($ownerId)
            ->forCompany($companyName)
            ->with(['roomType'])
            ->get()
            ->map(function ($rate) {
                return [
                    'id' => $rate->id,
                    'company_name' => $rate->company_name,
                    'room_type' => $rate->roomType ? $rate->roomType->name : 'All Room Types',
                    'rate_type' => $rate->rate_type,
                    'daily_rate' => $rate->daily_rate,
                    'hourly_rate' => $rate->hourly_rate,
                    'monthly_rate' => $rate->monthly_rate,
                    'discount_percentage' => $rate->discount_percentage,
                    'contract_status' => $rate->getContractStatus(),
                    'contract_start_date' => $rate->contract_start_date?->toDateString(),
                    'contract_end_date' => $rate->contract_end_date?->toDateString(),
                    'minimum_nights' => $rate->minimum_nights,
                    'minimum_rooms' => $rate->minimum_rooms,
                    'requires_approval' => $rate->requires_approval,
                    'applicable_booking_types' => $rate->applicable_booking_types,
                    'applicable_days' => $rate->applicable_days
                ];
            });
    }

    /**
     * Get corporate rate preview for a booking.
     */
    public function getCorporateRatePreview($params)
    {
        $ownerId = $params['owner_id'];
        $roomTypeId = $params['room_type_id'];
        $companyName = $params['company_name'];
        $checkInDate = Carbon::parse($params['check_in_date']);
        $bookingType = $params['booking_type'] ?? 'daily';
        $numberOfRooms = $params['number_of_rooms'] ?? 1;
        $numberOfNights = $params['number_of_nights'] ?? 1;
        $basePrice = $params['base_price'] ?? 100;

        $corporateRate = $this->getApplicableCorporateRate(
            $ownerId, 
            $roomTypeId, 
            $companyName, 
            $checkInDate, 
            $bookingType, 
            $numberOfRooms, 
            $numberOfNights
        );

        if (!$corporateRate) {
            return [
                'applicable' => false,
                'message' => 'No corporate rate found for this company and booking criteria',
                'available_rates' => $this->getCorporateRatesForCompany($ownerId, $companyName)
            ];
        }

        $finalPrice = $corporateRate->calculateCorporatePrice($basePrice, $bookingType);
        $savings = $basePrice - $finalPrice;
        $savingsPercentage = $basePrice > 0 ? ($savings / $basePrice) * 100 : 0;

        return [
            'applicable' => true,
            'corporate_rate' => [
                'id' => $corporateRate->id,
                'company_name' => $corporateRate->company_name,
                'rate_type' => $corporateRate->rate_type,
                'contract_number' => $corporateRate->contract_number,
                'contract_status' => $corporateRate->getContractStatus(),
                'requires_approval' => $corporateRate->requires_approval
            ],
            'pricing' => [
                'base_price' => $basePrice,
                'corporate_price' => $finalPrice,
                'savings' => $savings,
                'savings_percentage' => $savingsPercentage
            ],
            'booking_details' => [
                'check_in_date' => $checkInDate->toDateString(),
                'booking_type' => $bookingType,
                'number_of_rooms' => $numberOfRooms,
                'number_of_nights' => $numberOfNights
            ],
            'requirements_met' => [
                'minimum_nights' => !$corporateRate->minimum_nights || $numberOfNights >= $corporateRate->minimum_nights,
                'minimum_rooms' => !$corporateRate->minimum_rooms || $numberOfRooms >= $corporateRate->minimum_rooms,
                'contract_valid' => $corporateRate->isContractValid($checkInDate),
                'booking_type_allowed' => $corporateRate->appliesToBookingType($bookingType),
                'day_allowed' => $corporateRate->appliesToDay($checkInDate->format('l'))
            ]
        ];
    }

    /**
     * Create a new corporate rate.
     */
    public function createCorporateRate($data)
    {
        // Validate contract dates if provided
        if (isset($data['contract_start_date']) && isset($data['contract_end_date'])) {
            $startDate = Carbon::parse($data['contract_start_date']);
            $endDate = Carbon::parse($data['contract_end_date']);

            if ($startDate->gte($endDate)) {
                throw new \InvalidArgumentException('Contract start date must be before end date');
            }
        }

        // Validate rate type and corresponding fields
        $this->validateRateTypeFields($data);

        // Check for duplicate corporate rates
        $existingRate = CorporateRate::active()
            ->forOwner($data['owner_id'])
            ->forRoomType($data['room_type_id'] ?? null)
            ->where('company_name', $data['company_name'])
            ->exists();

        if ($existingRate) {
            throw new \InvalidArgumentException('A corporate rate already exists for this company and room type');
        }

        return CorporateRate::create($data);
    }

    /**
     * Update an existing corporate rate.
     */
    public function updateCorporateRate($rateId, $data)
    {
        $rate = CorporateRate::findOrFail($rateId);

        // Validate contract dates if they're being changed
        if (isset($data['contract_start_date']) || isset($data['contract_end_date'])) {
            $startDate = Carbon::parse($data['contract_start_date'] ?? $rate->contract_start_date);
            $endDate = Carbon::parse($data['contract_end_date'] ?? $rate->contract_end_date);

            if ($startDate && $endDate && $startDate->gte($endDate)) {
                throw new \InvalidArgumentException('Contract start date must be before end date');
            }
        }

        // Validate rate type and corresponding fields
        if (isset($data['rate_type'])) {
            $this->validateRateTypeFields(array_merge($rate->toArray(), $data));
        }

        $rate->update($data);
        return $rate->fresh();
    }

    /**
     * Validate rate type specific fields.
     */
    protected function validateRateTypeFields($data)
    {
        if ($data['rate_type'] === 'fixed') {
            if (!isset($data['daily_rate']) && !isset($data['hourly_rate']) && !isset($data['monthly_rate'])) {
                throw new \InvalidArgumentException('Fixed rate type requires at least one rate (daily, hourly, or monthly)');
            }
        } elseif ($data['rate_type'] === 'discount') {
            if (!isset($data['discount_percentage']) || $data['discount_percentage'] <= 0 || $data['discount_percentage'] > 100) {
                throw new \InvalidArgumentException('Discount rate type requires a valid discount percentage (1-100)');
            }
        }
    }

    /**
     * Delete a corporate rate.
     */
    public function deleteCorporateRate($rateId)
    {
        $rate = CorporateRate::findOrFail($rateId);
        return $rate->delete();
    }

    /**
     * Get corporate rate statistics.
     */
    public function getCorporateRateStats($ownerId, $startDate = null, $endDate = null)
    {
        $startDate = $startDate ? Carbon::parse($startDate) : Carbon::now()->subDays(30);
        $endDate = $endDate ? Carbon::parse($endDate) : Carbon::now();

        $rates = CorporateRate::forOwner($ownerId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where(function ($q) use ($startDate, $endDate) {
                    $q->whereNull('contract_start_date')
                      ->orWhere('contract_start_date', '<=', $endDate);
                })->where(function ($q) use ($startDate, $endDate) {
                    $q->whereNull('contract_end_date')
                      ->orWhere('contract_end_date', '>=', $startDate);
                });
            })
            ->get();

        return [
            'total_rates' => $rates->count(),
            'active_rates' => $rates->where('is_active', true)->count(),
            'inactive_rates' => $rates->where('is_active', false)->count(),
            'rates_by_type' => $rates->groupBy('rate_type')->map(function ($group) {
                return $group->count();
            }),
            'rates_requiring_approval' => $rates->where('requires_approval', true)->count(),
            'contract_status' => [
                'active' => $rates->filter(function ($rate) {
                    return $rate->getContractStatus() === 'active';
                })->count(),
                'expired' => $rates->filter(function ($rate) {
                    return $rate->getContractStatus() === 'expired';
                })->count(),
                'not_started' => $rates->filter(function ($rate) {
                    return $rate->getContractStatus() === 'not_started';
                })->count(),
                'no_contract' => $rates->filter(function ($rate) {
                    return $rate->getContractStatus() === 'no_contract';
                })->count(),
            ],
            'average_discount_percentage' => $rates->where('rate_type', 'discount')->avg('discount_percentage'),
            'companies' => $rates->pluck('company_name')->unique()->count(),
            'date_range' => [
                'start' => $startDate->toDateString(),
                'end' => $endDate->toDateString()
            ]
        ];
    }

    /**
     * Search corporate rates by company name.
     */
    public function searchCorporateRates($ownerId, $searchTerm, $filters = [])
    {
        $query = CorporateRate::forOwner($ownerId)
            ->where('company_name', 'like', '%' . $searchTerm . '%');

        if (isset($filters['room_type_id'])) {
            $query->forRoomType($filters['room_type_id']);
        }

        if (isset($filters['rate_type'])) {
            $query->where('rate_type', $filters['rate_type']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['requires_approval'])) {
            $query->where('requires_approval', $filters['requires_approval']);
        }

        if (isset($filters['contract_status'])) {
            $now = Carbon::now();
            switch ($filters['contract_status']) {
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
            }
        }

        return $query->with(['roomType'])
            ->orderBy('company_name')
            ->get()
            ->map(function ($rate) {
                return [
                    'id' => $rate->id,
                    'company_name' => $rate->company_name,
                    'room_type' => $rate->roomType ? $rate->roomType->name : 'All Room Types',
                    'rate_type' => $rate->rate_type,
                    'contract_status' => $rate->getContractStatus(),
                    'is_active' => $rate->is_active,
                    'requires_approval' => $rate->requires_approval,
                    'created_at' => $rate->created_at->toDateString()
                ];
            });
    }
}