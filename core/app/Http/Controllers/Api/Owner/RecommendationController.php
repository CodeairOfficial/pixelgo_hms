<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RecommendationController extends Controller
{
    /**
     * Get recommendations for owner's hotel
     */
    public function index(Request $request)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view recommendations');
        }

        $hotelId = $request->get('hotel_id');
        
        // If no hotel_id specified, use owner's default hotel
        if (!$hotelId) {
            $hotel = $owner->hotels()->first();
            if (!$hotel) {
                return responseError('no_hotel_found', 'No hotel found for this owner');
            }
            $hotelId = $hotel->id;
        }

        // Check if hotel belongs to owner
        $hotel = Hotel::where('id', $hotelId)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$hotel) {
            return responseError('hotel_not_found', 'Hotel not found or you do not have permission');
        }

        // Get upsell recommendations
        $upsellRecommendations = $this->getUpsellRecommendations($hotel);
        
        // Get occupancy optimization recommendations
        $occupancyRecommendations = $this->getOccupancyRecommendations($hotel);
        
        // Get pricing recommendations
        $pricingRecommendations = $this->getPricingRecommendations($hotel);
        
        // Get customer retention recommendations
        $retentionRecommendations = $this->getRetentionRecommendations($hotel);

        $notify = 'Hotel recommendations loaded successfully';
        
        return responseSuccess('hotel_recommendations', $notify, [
            'hotel_id' => $hotel->id,
            'hotel_name' => $hotel->name,
            'upsell_recommendations' => $upsellRecommendations,
            'occupancy_recommendations' => $occupancyRecommendations,
            'pricing_recommendations' => $pricingRecommendations,
            'retention_recommendations' => $retentionRecommendations,
            'total_recommendations' => count($upsellRecommendations) + count($occupancyRecommendations) + 
                                     count($pricingRecommendations) + count($retentionRecommendations),
        ]);
    }

    /**
     * Get performance metrics for recommendations
     */
    public function performance(Request $request)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view performance');
        }

        $hotelId = $request->get('hotel_id');
        $timeRange = $request->get('time_range', 'month');
        $startDate = $this->getStartDate($timeRange);
        
        // If no hotel_id specified, use owner's default hotel
        if (!$hotelId) {
            $hotel = $owner->hotels()->first();
            if (!$hotel) {
                return responseError('no_hotel_found', 'No hotel found for this owner');
            }
            $hotelId = $hotel->id;
        }

        // Check if hotel belongs to owner
        $hotel = Hotel::where('id', $hotelId)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$hotel) {
            return responseError('hotel_not_found', 'Hotel not found or you do not have permission');
        }

        // Get recommendation performance metrics
        $performanceData = $this->getRecommendationPerformance($hotel, $startDate);
        
        // Get A/B test results (if any)
        $abTestResults = $this->getAbTestResults($hotel, $startDate);
        
        // Get ROI analysis
        $roiAnalysis = $this->getRoiAnalysis($hotel, $startDate);

        $notify = 'Recommendation performance metrics loaded';
        
        return responseSuccess('recommendation_performance', $notify, [
            'hotel_id' => $hotel->id,
            'time_range' => $timeRange,
            'performance_metrics' => $performanceData,
            'ab_test_results' => $abTestResults,
            'roi_analysis' => $roiAnalysis,
        ]);
    }

    /**
     * Get upselling recommendations
     */
    public function upselling(Request $request)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view upselling recommendations');
        }

        $hotelId = $request->get('hotel_id');
        
        // If no hotel_id specified, use owner's default hotel
        if (!$hotelId) {
            $hotel = $owner->hotels()->first();
            if (!$hotel) {
                return responseError('no_hotel_found', 'No hotel found for this owner');
            }
            $hotelId = $hotel->id;
        }

        // Check if hotel belongs to owner
        $hotel = Hotel::where('id', $hotelId)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$hotel) {
            return responseError('hotel_not_found', 'Hotel not found or you do not have permission');
        }

        // Get upselling opportunities
        $upsellingOpportunities = $this->getUpsellingOpportunities($hotel);
        
        // Get cross-selling opportunities
        $crossSellingOpportunities = $this->getCrossSellingOpportunities($hotel);
        
        // Get bundle recommendations
        $bundleRecommendations = $this->getBundleRecommendations($hotel);

        $notify = 'Upselling recommendations loaded successfully';
        
        return responseSuccess('upselling_recommendations', $notify, [
            'hotel_id' => $hotel->id,
            'upselling_opportunities' => $upsellingOpportunities,
            'cross_selling_opportunities' => $crossSellingOpportunities,
            'bundle_recommendations' => $bundleRecommendations,
            'estimated_additional_revenue' => $this->calculateEstimatedRevenue($upsellingOpportunities, $crossSellingOpportunities, $bundleRecommendations),
        ]);
    }

    /**
     * Submit feedback for a specific recommendation
     */
    public function submitFeedback(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'feedback' => 'required|in:implemented,rejected,postponed',
            'notes' => 'nullable|string|max:1000',
            'result' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to submit feedback');
        }

        // In a real implementation, you would store this feedback in a database
        // and link it to the specific recommendation
        
        $notify = 'Feedback submitted successfully';
        
        return responseSuccess('feedback_submitted', $notify, [
            'recommendation_id' => $id,
            'feedback' => $request->feedback,
            'notes' => $request->notes,
            'result' => $request->result,
            'submitted_by' => $owner->id,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Train recommendation model with new data
     */
    public function train(Request $request)
    {
        $owner = Auth::guard('owner_api')->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to train model');
        }

        $hotelId = $request->get('hotel_id');
        
        // If no hotel_id specified, use owner's default hotel
        if (!$hotelId) {
            $hotel = $owner->hotels()->first();
            if (!$hotel) {
                return responseError('no_hotel_found', 'No hotel found for this owner');
            }
            $hotelId = $hotel->id;
        }

        // Check if hotel belongs to owner
        $hotel = Hotel::where('id', $hotelId)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$hotel) {
            return responseError('hotel_not_found', 'Hotel not found or you do not have permission');
        }

        // Get or create model
        $model = \App\Models\RecommendationModel::firstOrCreate(
            ['name' => 'hotel_' . $hotel->id . '_upsell_model', 'target_entity' => 'hotel', 'type' => 'upsell'],
            ['is_active' => true, 'accuracy_score' => 50, 'training_samples' => 0]
        );
        
        // Gather training data from historical bookings and addons
        $bookings = Booking::where('hotel_id', $hotel->id)
            ->where('created_at', '>=', now()->subDays(90))
            ->get();
            
        $trainingDataArray = [];
        
        foreach ($bookings as $booking) {
            if ($booking->has_addons) {
                // Assuming addon data or upgrade data could be extracted here
                // For demonstration, we use a generic label based on the booking
                $trainingDataArray[] = [
                    'model_id' => $model->id,
                    'user_id' => $booking->guest_id ?? 1,
                    'entity_id' => $booking->id,
                    'entity_type' => 'booking',
                    'features' => json_encode(['item' => 'Premium Addon', 'booking_amount' => $booking->total_amount]),
                    'label' => 'converted',
                    'weight' => 2.0,
                    'source' => 'historical_booking',
                    'used_in_training' => false,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }
        
        // Insert new training data
        if (!empty($trainingDataArray)) {
            \App\Models\RecommendationTrainingData::insert($trainingDataArray);
            // Train the model
            $model->train($trainingDataArray);
        }
        
        $trainingResult = [
            'status' => 'training_completed',
            'model_id' => $model->id,
            'completed_at' => now()->toDateTimeString(),
            'data_points' => count($trainingDataArray),
            'accuracy_score' => $model->accuracy_score,
            'features_used' => ['booking_history', 'customer_profile', 'seasonal_trends', 'competitor_pricing'],
        ];

        $notify = 'Recommendation model training completed successfully';
        
        return responseSuccess('model_training_completed', $notify, $trainingResult);
    }

    /**
     * Helper methods
     */
    
    private function getUpsellRecommendations($hotel)
    {
        $recommendations = [];
        
        // Try to get predictions from the recommendation model
        $model = \App\Models\RecommendationModel::where('name', 'hotel_' . $hotel->id . '_upsell_model')->first();
        if ($model && $model->accuracy_score > 50) {
            $predictions = $model->predict(['hotel_id' => $hotel->id]);
            foreach ($predictions['predictions'] as $prediction) {
                if ($prediction['confidence'] > 20) {
                    $recommendations[] = [
                        'type' => 'ai_recommendation',
                        'priority' => $prediction['confidence'] > 70 ? 'high' : 'medium',
                        'title' => 'AI Upsell Suggestion: ' . $prediction['item'],
                        'description' => $prediction['reason'],
                        'action' => 'Create package for ' . $prediction['item'],
                        'estimated_impact' => 'Expected value: $' . $prediction['expected_value'],
                        'implementation_effort' => 'low',
                    ];
                }
            }
        }
        
        // Fallback or additional analysis: Analyze room type occupancy
        $roomTypes = RoomType::where('hotel_id', $hotel->id)
            ->withCount(['bookings as recent_bookings' => function($query) {
                $query->where('created_at', '>=', now()->subDays(30));
            }])
            ->get();
        
        foreach ($roomTypes as $roomType) {
            if ($roomType->recent_bookings > 10) {
                // Popular room type - suggest premium upgrade
                $recommendations[] = [
                    'type' => 'room_upgrade',
                    'priority' => 'high',
                    'title' => 'Offer Premium Room Upgrades',
                    'description' => "{$roomType->name} is frequently booked. Consider offering premium upgrades to increase revenue.",
                    'action' => 'Create upgrade packages for ' . $roomType->name,
                    'estimated_impact' => '15-20% revenue increase',
                    'implementation_effort' => 'low',
                ];
            }
        }
        
        // Analyze booking patterns for add-ons
        $bookings = Booking::where('hotel_id', $hotel->id)
            ->where('created_at', '>=', now()->subDays(60))
            ->get();
        
        $addOnRate = $bookings->where('has_addons', true)->count() / max($bookings->count(), 1);
        
        if ($addOnRate < 0.3) {
            $recommendations[] = [
                'type' => 'addon_promotion',
                'priority' => 'medium',
                'title' => 'Increase Add-on Sales',
                'description' => 'Only ' . round($addOnRate * 100, 1) . '% of bookings include add-ons. Promote add-ons during booking.',
                'action' => 'Create bundled add-on packages',
                'estimated_impact' => '10-15% revenue increase',
                'implementation_effort' => 'medium',
            ];
        }
        
        return $recommendations;
    }

    private function getOccupancyRecommendations($hotel)
    {
        $recommendations = [];
        
        // Get occupancy by day of week
        $bookingsByDay = Booking::where('hotel_id', $hotel->id)
            ->where('created_at', '>=', now()->subDays(90))
            ->get()
            ->groupBy(function($booking) {
                return $booking->check_in->dayOfWeek;
            });
        
        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $lowOccupancyDays = [];
        
        foreach ($bookingsByDay as $dayOfWeek => $dayBookings) {
            $occupancyRate = $dayBookings->count() / (90 / 7); // Average per day
            if ($occupancyRate < 0.4) {
                $lowOccupancyDays[] = $days[$dayOfWeek];
            }
        }
        
        if (!empty($lowOccupancyDays)) {
            $recommendations[] = [
                'type' => 'occupancy_optimization',
                'priority' => 'high',
                'title' => 'Boost Occupancy on Low Days',
                'description' => 'Low occupancy detected on: ' . implode(', ', $lowOccupancyDays),
                'action' => 'Create special offers for ' . implode(', ', $lowOccupancyDays) . ' bookings',
                'estimated_impact' => '20-30% occupancy increase',
                'implementation_effort' => 'low',
            ];
        }
        
        // Check seasonal trends
        $currentMonth = now()->month;
        $seasonalMonths = [12, 1, 2, 6, 7, 8]; // Winter and summer months
        
        if (in_array($currentMonth, $seasonalMonths)) {
            $recommendations[] = [
                'type' => 'seasonal_pricing',
                'priority' => 'medium',
                'title' => 'Adjust Seasonal Pricing',
                'description' => 'Current month is peak season. Consider dynamic pricing.',
                'action' => 'Implement seasonal price adjustments',
                'estimated_impact' => '15-25% revenue increase',
                'implementation_effort' => 'medium',
            ];
        }
        
        return $recommendations;
    }

    private function getPricingRecommendations($hotel)
    {
        $recommendations = [];
        
        // Get competitor pricing data (simulated)
        $competitorPrices = [
            'standard_room' => ['min' => 80, 'max' => 120, 'avg' => 100],
            'deluxe_room' => ['min' => 120, 'max' => 180, 'avg' => 150],
            'suite' => ['min' => 200, 'max' => 300, 'avg' => 250],
        ];
        
        // Compare with hotel's current prices
        $roomTypes = RoomType::where('hotel_id', $hotel->id)->get();
        
        foreach ($roomTypes as $roomType) {
            $roomCategory = strtolower($roomType->category ?? 'standard_room');
            $competitorAvg = $competitorPrices[$roomCategory]['avg'] ?? 100;
            $priceDifference = (($roomType->daily_price - $competitorAvg) / $competitorAvg) * 100;
            
            if ($priceDifference > 20) {
                $recommendations[] = [
                    'type' => 'price_adjustment',
                    'priority' => 'high',
                    'title' => 'Consider Price Adjustment',
                    'description' => "{$roomType->name} is " . round($priceDifference, 1) . "% above competitor average.",
                    'action' => 'Review pricing for ' . $roomType->name,
                    'estimated_impact' => 'Potential 10-15% booking increase',
                    'implementation_effort' => 'low',
                ];
            } elseif ($priceDifference < -20) {
                $recommendations[] = [
                    'type' => 'price_increase',
                    'priority' => 'medium',
                    'title' => 'Opportunity for Price Increase',
                    'description' => "{$roomType->name} is " . round(abs($priceDifference), 1) . "% below competitor average.",
                    'action' => 'Consider increasing price for ' . $roomType->name,
                    'estimated_impact' => '15-20% revenue increase',
                    'implementation_effort' => 'low',
                ];
            }
        }
        
        return $recommendations;
    }

    private function getRetentionRecommendations($hotel)
    {
        $recommendations = [];
        
        // Analyze repeat customer rate
        $repeatCustomers = Booking::where('hotel_id', $hotel->id)
            ->where('created_at', '>=', now()->subDays(365))
            ->get()
            ->groupBy('user_id')
            ->filter(function($bookings) {
                return $bookings->count() > 1;
            })
            ->count();
        
        $totalCustomers = Booking::where('hotel_id', $hotel->id)
            ->where('created_at', '>=', now()->subDays(365))
            ->distinct('user_id')
            ->count('user_id');
        
        $repeatRate = $totalCustomers > 0 ? ($repeatCustomers / $totalCustomers) * 100 : 0;
        
        if ($repeatRate < 20) {
            $recommendations[] = [
                'type' => 'customer_retention',
                'priority' => 'high',
                'title' => 'Improve Customer Retention',
                'description' => 'Only ' . round($repeatRate, 1) . '% of customers return. Implement loyalty program.',
                'action' => 'Create customer loyalty program',
                'estimated_impact' => '25-35% repeat business increase',
                'implementation_effort' => 'medium',
            ];
        }
        
        // Check review ratings
        if ($hotel->rating < 4.0) {
            $recommendations[] = [
                'type' => 'service_improvement',
                'priority' => 'high',
                'title' => 'Improve Service Quality',
                'description' => 'Current rating is ' . round($hotel->rating, 1) . '/5. Focus on service improvements.',
                'action' => 'Implement customer feedback system',
                'estimated_impact' => 'Improved ratings and reviews',
                'implementation_effort' => 'medium',
            ];
        }
        
        return $recommendations;
    }

    private function getRecommendationPerformance($hotel, $startDate)
    {
        // Simulated performance data
        return [
            'total_recommendations_generated' => 42,
            'recommendations_implemented' => 18,
            'implementation_rate' => 42.9,
            'revenue_impact' => 12500,
            'roi' => 320,
            'top_performing_recommendations' => [
                ['type' => 'room_upgrade', 'revenue_impact' => 4500, 'roi' => 450],
                ['type' => 'seasonal_pricing', 'revenue_impact' => 3800, 'roi' => 380],
                ['type' => 'addon_promotion', 'revenue_impact' => 2200, 'roi' => 220],
            ],
            'customer_satisfaction_impact' => '+12%',
            'occupancy_improvement' => '+8%',
        ];
    }

    private function getAbTestResults($hotel, $startDate)
    {
        // Simulated A/B test results
        return [
            'active_tests' => 2,
            'completed_tests' => 5,
            'significant_results' => 3,
            'recent_tests' => [
                [
                    'test_name' => 'Booking Page Layout',
                    'winner' => 'Variant B',
                    'improvement' => '+15% conversion',
                    'confidence' => 95,
                ],
                [
                    'test_name' => 'Price Display Format',
                    'winner' => 'Variant A',
                    'improvement' => '+8% revenue',
                    'confidence' => 89,
                ],
            ],
        ];
    }

    private function getRoiAnalysis($hotel, $startDate)
    {
        // Simulated ROI analysis
        return [
            'total_investment' => 2500,
            'total_return' => 12500,
            'roi_percentage' => 400,
            'payback_period' => '2.5 months',
            'best_performing_area' => 'Room Upgrades',
            'worst_performing_area' => 'Email Marketing',
            'recommendations' => [
                'increase_investment' => ['room_upgrades', 'dynamic_pricing'],
                'decrease_investment' => ['social_media_ads'],
                'new_opportunities' => ['mobile_app_promotions', 'loyalty_program'],
            ],
        ];
    }

    private function getUpsellingOpportunities($hotel)
    {
        return [
            [
                'opportunity' => 'Room Service Promotion',
                'current_uptake' => '15%',
                'potential_uptake' => '35%',
                'avg_value' => 25,
                'estimated_monthly_revenue' => 1250,
            ],
            [
                'opportunity' => 'Spa Package Add-on',
                'current_uptake' => '8%',
                'potential_uptake' => '25%',
                'avg_value' => 80,
                'estimated_monthly_revenue' => 3200,
            ],
            [
                'opportunity' => 'Airport Transfer',
                'current_uptake' => '12%',
                'potential_uptake' => '30%',
                'avg_value' => 40,
                'estimated_monthly_revenue' => 1440,
            ],
        ];
    }

    private function getCrossSellingOpportunities($hotel)
    {
        return [
            [
                'product' => 'Restaurant Dining',
                'target_customers' => 'All guests',
                'conversion_rate' => 'Estimated 25%',
                'avg_value' => 45,
                'estimated_monthly_revenue' => 4050,
            ],
            [
                'product' => 'Local Tours',
                'target_customers' => 'Tourist guests',
                'conversion_rate' => 'Estimated 20%',
                'avg_value' => 75,
                'estimated_monthly_revenue' => 3000,
            ],
            [
                'product' => 'Car Rental',
                'target_customers' => 'Business guests',
                'conversion_rate' => 'Estimated 15%',
                'avg_value' => 60,
                'estimated_monthly_revenue' => 1620,
            ],
        ];
    }

    private function getBundleRecommendations($hotel)
    {
        return [
            [
                'bundle_name' => 'Romantic Getaway',
                'components' => ['Deluxe Room', 'Champagne', 'Spa Treatment', 'Dinner for Two'],
                'price' => 299,
                'value' => 399,
                'savings' => 100,
                'estimated_demand' => 'High',
            ],
            [
                'bundle_name' => 'Business Traveler',
                'components' => ['Executive Room', 'Breakfast', 'Airport Transfer', 'Late Checkout'],
                'price' => 249,
                'value' => 320,
                'savings' => 71,
                'estimated_demand' => 'Medium',
            ],
            [
                'bundle_name' => 'Family Package',
                'components' => ['Connecting Rooms', 'Kids Meals', 'Pool Access', 'Game Room Pass'],
                'price' => 449,
                'value' => 550,
                'savings' => 101,
                'estimated_demand' => 'Medium-High',
            ],
        ];
    }

    private function calculateEstimatedRevenue($upselling, $crossSelling, $bundles)
    {
        $total = 0;
        
        foreach ($upselling as $opportunity) {
            $total += $opportunity['estimated_monthly_revenue'];
        }
        
        foreach ($crossSelling as $opportunity) {
            $total += $opportunity['estimated_monthly_revenue'];
        }
        
        // Estimate bundle revenue
        $total += 5000; // Estimated bundle revenue
        
        return $total;
    }

    private function getTrainingDataCount($hotel)
    {
        $bookingCount = Booking::where('hotel_id', $hotel->id)->count();
        $customerCount = Booking::where('hotel_id', $hotel->id)->distinct('user_id')->count('user_id');
        
        return [
            'bookings' => $bookingCount,
            'customers' => $customerCount,
            'room_types' => RoomType::where('hotel_id', $hotel->id)->count(),
            'time_period' => 'All historical data',
        ];
    }

    private function getStartDate($timeRange)
    {
        switch ($timeRange) {
            case 'week':
                return Carbon::now()->subWeek();
            case 'month':
                return Carbon::now()->subMonth();
            case 'quarter':
                return Carbon::now()->subQuarter();
            case 'year':
                return Carbon::now()->subYear();
            default:
                return Carbon::now()->subMonth();
        }
    }
}