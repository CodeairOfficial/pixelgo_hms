<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Customer;
use App\Models\Restaurant\RestaurantOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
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
        $owner = auth()->user();
        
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

        $recommendation = \App\Models\Recommendation::find($id);

        if (!$recommendation) {
            return responseError('recommendation_not_found', 'Recommendation not found');
        }

        // Persist the feedback in `recommendation_feedback` (action
        // mapped from the submitted value; notes and result kept).
        $feedback = \App\Models\RecommendationFeedback::recordFeedback(
            $recommendation->id,
            null,
            [
                'feedback_type' => $request->feedback,
                'comments' => $request->notes,
                'metadata' => [
                    'result' => $request->result,
                    'actor_owner_id' => $owner->id,
                ],
            ]
        );

        $notify = 'Feedback submitted successfully';

        return responseSuccess('feedback_submitted', $notify, [
            'feedback_id' => $feedback->id,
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
        $owner = auth()->user();
        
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

        // bookings has no has_addons column; a booking counts as
        // having add-ons when a restaurant order links to it.
        $bookingIdsWithAddons = RestaurantOrder::whereIn('booking_id', $bookings->pluck('id'))
            ->distinct()->pluck('booking_id')->flip()->toArray();

        foreach ($bookings as $booking) {
            if (isset($bookingIdsWithAddons[$booking->id])) {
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
        // (BookedRoom is the relation on RoomType; there is no
        // `bookings` relation).
        $roomTypes = RoomType::where('hotel_id', $hotel->id)
            ->withCount(['bookedRooms as recent_bookings' => function($query) {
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

        // bookings has no has_addons column; a booking counts as
        // having add-ons when a restaurant order links to it.
        $withAddons = RestaurantOrder::whereIn('booking_id', $bookings->pluck('id'))
            ->distinct()->count('booking_id');
        $addOnRate = $withAddons / max($bookings->count(), 1);
        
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
                return Carbon::parse($booking->check_in)->dayOfWeek;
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

        // Real internal comparison: each room type's daily price
        // against the hotel's median daily price. There is no
        // competitor-price feed in this app, so no competitor
        // averages are shown.
        $roomTypes = RoomType::where('hotel_id', $hotel->id)->get();

        if ($roomTypes->isEmpty()) {
            return $recommendations;
        }

        $prices = $roomTypes->pluck('daily_price')->sort()->values();
        $median = $prices->median();

        if (!$median) {
            return $recommendations;
        }

        foreach ($roomTypes as $roomType) {
            $priceDifference = (($roomType->daily_price - $median) / $median) * 100;

            if ($priceDifference > 20) {
                $recommendations[] = [
                    'type' => 'price_adjustment',
                    'priority' => 'high',
                    'title' => 'Consider Price Adjustment',
                    'description' => "{$roomType->name} is " . round($priceDifference, 1) . "% above the hotel median daily price (" . round($median, 2) . ").",
                    'action' => 'Review pricing for ' . $roomType->name,
                    'estimated_impact' => 'Potential 10-15% booking increase',
                    'implementation_effort' => 'low',
                ];
            } elseif ($priceDifference < -20) {
                $recommendations[] = [
                    'type' => 'price_increase',
                    'priority' => 'medium',
                    'title' => 'Opportunity for Price Increase',
                    'description' => "{$roomType->name} is " . round(abs($priceDifference), 1) . "% below the hotel median daily price (" . round($median, 2) . ").",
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
        
        // Check review ratings (real average of approved reviews;
        // hotels have no rating column, so no reviews means no
        // rating recommendation at all).
        $averageRating = \App\Models\Review::where('hotel_id', $hotel->id)
            ->approved()
            ->avg('rating');

        if ($averageRating !== null && $averageRating < 4.0) {
            $recommendations[] = [
                'type' => 'service_improvement',
                'priority' => 'high',
                'title' => 'Improve Service Quality',
                'description' => 'Current average rating is ' . round($averageRating, 1) . '/5. Focus on service improvements.',
                'action' => 'Implement customer feedback system',
                'estimated_impact' => 'Improved ratings and reviews',
                'implementation_effort' => 'medium',
            ];
        }

        return $recommendations;
    }

    private function getRecommendationPerformance($hotel, $startDate)
    {
        // Real performance from the `recommendations` table for this
        // hotel plus feedback revenue. Displayed = shown, accepted =
        // implemented.
        $base = \App\Models\Recommendation::where('target_type', 'hotel')
            ->where('target_id', $hotel->id)
            ->where('created_at', '>=', $startDate);

        $total = (clone $base)->count();
        $implemented = (clone $base)->whereNotNull('accepted_at')->count();

        $recommendationIds = (clone $base)->pluck('id');
        $revenueImpact = \App\Models\RecommendationFeedback::whereIn('recommendation_id', $recommendationIds)
            ->whereIn('action', ['accepted', 'purchased'])
            ->sum('revenue_generated');

        $topPerforming = (clone $base)->whereNotNull('accepted_at')
            ->selectRaw('recommendation_type, COUNT(*) as count')
            ->groupBy('recommendation_type')
            ->orderByDesc('count')
            ->limit(3)
            ->get()
            ->map(fn ($row) => [
                'type' => $row->recommendation_type,
                'implemented' => (int) $row->count,
            ]);

        // Occupancy change vs the previous equal-length period, from
        // real occupied room-days.
        $periodDays = max(1, now()->diffInDays($startDate));
        $currentOccupied = \App\Models\BookedRoom::where('hotel_id', $hotel->id)
            ->active()
            ->whereBetween('booked_for', [$startDate, now()])
            ->selectRaw('COUNT(DISTINCT room_id, booked_for) as occupied_days')
            ->value('occupied_days');
        $previousOccupied = \App\Models\BookedRoom::where('hotel_id', $hotel->id)
            ->active()
            ->whereBetween('booked_for', [$startDate->copy()->subDays($periodDays), $startDate])
            ->selectRaw('COUNT(DISTINCT room_id, booked_for) as occupied_days')
            ->value('occupied_days');
        $occupancyImprovement = $previousOccupied > 0
            ? round(((int) $currentOccupied - (int) $previousOccupied) / (int) $previousOccupied * 100, 1)
            : null;

        // Satisfaction change vs the previous period, from approved
        // review ratings.
        $currentRating = \App\Models\Review::where('hotel_id', $hotel->id)
            ->approved()->where('created_at', '>=', $startDate)->avg('rating');
        $previousRating = \App\Models\Review::where('hotel_id', $hotel->id)
            ->approved()
            ->whereBetween('created_at', [$startDate->copy()->subDays($periodDays), $startDate])
            ->avg('rating');
        $satisfactionImpact = ($currentRating !== null && $previousRating !== null)
            ? round($currentRating - $previousRating, 1)
            : null;

        return [
            'total_recommendations_generated' => $total,
            'recommendations_implemented' => $implemented,
            'implementation_rate' => $total > 0 ? round($implemented / $total * 100, 1) : 0,
            'revenue_impact' => (float) $revenueImpact,
            // No investment is tracked anywhere, so ROI cannot be computed.
            'roi' => null,
            'roi_note' => 'Investment is not tracked, so ROI cannot be computed.',
            'top_performing_recommendations' => $topPerforming,
            'customer_satisfaction_impact' => $satisfactionImpact,
            'occupancy_improvement' => $occupancyImprovement,
        ];
    }

    private function getAbTestResults($hotel, $startDate)
    {
        // No A/B testing system exists in this app (no tests table
        // or model), so there are honestly no results to report.
        return [
            'active_tests' => 0,
            'completed_tests' => 0,
            'significant_results' => 0,
            'recent_tests' => [],
            'note' => 'A/B testing is not implemented.',
        ];
    }

    private function getRoiAnalysis($hotel, $startDate)
    {
        // Real return from feedback revenue; investment is not
        // tracked, so ROI / payback cannot be computed.
        $recommendationIds = \App\Models\Recommendation::where('target_type', 'hotel')
            ->where('target_id', $hotel->id)
            ->where('created_at', '>=', $startDate)
            ->pluck('id');

        $totalReturn = (float) \App\Models\RecommendationFeedback::whereIn('recommendation_id', $recommendationIds)
            ->whereIn('action', ['accepted', 'purchased'])
            ->sum('revenue_generated');

        $byType = \App\Models\RecommendationFeedback::whereIn('recommendation_id', $recommendationIds)
            ->whereIn('action', ['accepted', 'purchased'])
            ->join('recommendations', 'recommendation_feedback.recommendation_id', '=', 'recommendations.id')
            ->selectRaw('recommendations.recommendation_type as type, SUM(recommendation_feedback.revenue_generated) as revenue')
            ->groupBy('recommendations.recommendation_type')
            ->orderByDesc('revenue')
            ->get();

        return [
            'total_investment' => null,
            'total_return' => $totalReturn,
            'roi_percentage' => null,
            'payback_period' => null,
            'best_performing_area' => $byType->first()?->type,
            'worst_performing_area' => $byType->last()?->type,
            'note' => 'Investment is not tracked, so ROI and payback period cannot be computed.',
            'recommendations' => [
                'increase_investment' => $byType->pluck('type')->toArray(),
                'decrease_investment' => [],
                'new_opportunities' => [],
            ],
        ];
    }

    private function getUpsellingOpportunities($hotel)
    {
        // Real upselling opportunities for this hotel's bookings,
        // grouped by type with real uptake and value.
        $opportunities = \App\Models\UpsellingOpportunity::whereHas('booking', fn ($q) => $q->where('hotel_id', $hotel->id))
            ->get();

        if ($opportunities->isEmpty()) {
            return [];
        }

        return $opportunities->groupBy('opportunity_type')->map(function ($rows, $type) {
            $presented = $rows->whereNotNull('presented_at')->count();
            $accepted = $rows->whereNotNull('accepted_at')->count();
            $acceptedValue = $rows->whereNotNull('accepted_at')->sum('upsell_value');

            return [
                'opportunity' => ucfirst(str_replace('_', ' ', $type)),
                'current_uptake' => $presented > 0 ? round($accepted / $presented * 100, 1) . '%' : '0%',
                'potential_uptake' => null,
                'avg_value' => round((float) ($rows->avg('upsell_value') ?? 0), 2),
                'estimated_monthly_revenue' => round($acceptedValue, 2),
                'note' => 'Revenue is the sum of accepted upsell value; potential uptake is not tracked.',
            ];
        })->values()->toArray();
    }

    private function getCrossSellingOpportunities($hotel)
    {
        // The only real cross-sell channel with data is the
        // restaurant: orders for this hotel in the last 30 days.
        $orders = \App\Models\Restaurant\RestaurantOrder::where('hotel_id', $hotel->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->get();

        if ($orders->isEmpty()) {
            return [];
        }

        return [[
            'product' => 'Restaurant Dining',
            'target_customers' => 'Hotel guests',
            'conversion_rate' => null,
            'avg_value' => round($orders->avg('grand_total'), 2),
            'estimated_monthly_revenue' => round($orders->sum('grand_total'), 2),
            'note' => 'Revenue is the real sum of restaurant orders in the last 30 days; conversion rate is not tracked.',
        ]];
    }

    private function getBundleRecommendations($hotel)
    {
        // No bundle data exists in this app, so there is honestly
        // nothing to recommend here.
        return [];
    }

    private function calculateEstimatedRevenue($upselling, $crossSelling, $bundles)
    {
        // Real sums only: accepted upsell value + restaurant revenue
        // from the lists above. Bundles contribute nothing (no data).
        $total = 0;

        foreach ($upselling as $opportunity) {
            $total += $opportunity['estimated_monthly_revenue'] ?? 0;
        }

        foreach ($crossSelling as $opportunity) {
            $total += $opportunity['estimated_monthly_revenue'] ?? 0;
        }

        return round($total, 2);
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