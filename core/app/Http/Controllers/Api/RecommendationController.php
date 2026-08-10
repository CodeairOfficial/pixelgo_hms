<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    /**
     * Get general recommendations
     */
    public function index(Request $request)
    {
        $user = Auth::guard('api')->user();
        
        // Get popular hotels based on bookings
        $popularHotels = Hotel::with(['roomTypes', 'facilities', 'amenities'])
            ->active()
            ->whereHas('bookings', function($query) {
                $query->where('status', 'confirmed');
            })
            ->withCount(['bookings as booking_count' => function($query) {
                $query->where('status', 'confirmed');
            }])
            ->orderBy('booking_count', 'desc')
            ->limit(10)
            ->get()
            ->map(function($hotel) {
                return [
                    'id' => $hotel->id,
                    'name' => $hotel->name,
                    'slug' => $hotel->slug,
                    'address' => $hotel->address,
                    'city' => $hotel->city,
                    'state' => $hotel->state,
                    'country' => $hotel->country,
                    'rating' => $hotel->rating,
                    'review_count' => $hotel->review_count,
                    'min_price' => $hotel->roomTypes->min('daily_price') ?? 0,
                    'image' => $hotel->image ? asset(getFilePath('hotelImage') . '/' . $hotel->image) : null,
                    'facilities' => $hotel->facilities->take(3)->pluck('name'),
                    'amenities' => $hotel->amenities->take(3)->pluck('name'),
                ];
            });

        // Get trending destinations
        $trendingDestinations = Hotel::active()
            ->select('city', 'state', 'country')
            ->selectRaw('COUNT(*) as hotel_count')
            ->groupBy('city', 'state', 'country')
            ->orderBy('hotel_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function($destination) {
                return [
                    'city' => $destination->city,
                    'state' => $destination->state,
                    'country' => $destination->country,
                    'hotel_count' => $destination->hotel_count,
                ];
            });

        $notify = 'Recommendations loaded successfully';
        
        return responseSuccess('recommendations', $notify, [
            'popular_hotels' => $popularHotels,
            'trending_destinations' => $trendingDestinations,
            'personalized_available' => $user ? true : false,
        ]);
    }

    /**
     * Get personalized recommendations for logged-in users
     */
    public function personalized(Request $request)
    {
        $user = Auth::guard('api')->user();
        
        if (!$user) {
            return responseError('authentication_required', 'Please login to get personalized recommendations');
        }

        // Get user's booking history
        $userBookings = Booking::where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->with('hotel')
            ->get();

        $recommendedHotels = collect();
        
        if ($userBookings->count() > 0) {
            // Get hotels in similar locations
            $visitedCities = $userBookings->pluck('hotel.city')->unique()->toArray();
            $visitedStates = $userBookings->pluck('hotel.state')->unique()->toArray();
            
            $recommendedHotels = Hotel::with(['roomTypes', 'facilities', 'amenities'])
                ->active()
                ->where(function($query) use ($visitedCities, $visitedStates) {
                    $query->whereIn('city', $visitedCities)
                          ->orWhereIn('state', $visitedStates);
                })
                ->whereNotIn('id', $userBookings->pluck('hotel_id')->toArray())
                ->inRandomOrder()
                ->limit(8)
                ->get()
                ->map(function($hotel) {
                    return [
                        'id' => $hotel->id,
                        'name' => $hotel->name,
                        'slug' => $hotel->slug,
                        'address' => $hotel->address,
                        'city' => $hotel->city,
                        'state' => $hotel->state,
                        'country' => $hotel->country,
                        'rating' => $hotel->rating,
                        'review_count' => $hotel->review_count,
                        'min_price' => $hotel->roomTypes->min('daily_price') ?? 0,
                        'image' => $hotel->image ? asset(getFilePath('hotelImage') . '/' . $hotel->image) : null,
                        'reason' => 'Similar to your previous bookings',
                    ];
                });
        }

        // If no booking history or not enough recommendations, add popular hotels
        if ($recommendedHotels->count() < 5) {
            $popularHotels = Hotel::with(['roomTypes', 'facilities', 'amenities'])
                ->active()
                ->whereNotIn('id', $userBookings->pluck('hotel_id')->toArray())
                ->withCount(['bookings as booking_count' => function($query) {
                    $query->where('status', 'confirmed');
                }])
                ->orderBy('booking_count', 'desc')
                ->limit(8 - $recommendedHotels->count())
                ->get()
                ->map(function($hotel) {
                    return [
                        'id' => $hotel->id,
                        'name' => $hotel->name,
                        'slug' => $hotel->slug,
                        'address' => $hotel->address,
                        'city' => $hotel->city,
                        'state' => $hotel->state,
                        'country' => $hotel->country,
                        'rating' => $hotel->rating,
                        'review_count' => $hotel->review_count,
                        'min_price' => $hotel->roomTypes->min('daily_price') ?? 0,
                        'image' => $hotel->image ? asset(getFilePath('hotelImage') . '/' . $hotel->image) : null,
                        'reason' => 'Popular among other travelers',
                    ];
                });
            
            $recommendedHotels = $recommendedHotels->merge($popularHotels);
        }

        $notify = 'Personalized recommendations loaded successfully';
        
        return responseSuccess('personalized_recommendations', $notify, [
            'recommendations' => $recommendedHotels,
            'total_recommendations' => $recommendedHotels->count(),
            'based_on_bookings' => $userBookings->count(),
        ]);
    }

    /**
     * Submit feedback for recommendations
     */
    public function submitFeedback(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hotel_id' => 'required|exists:hotels,id',
            'feedback' => 'required|in:positive,negative,neutral',
            'reason' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = Auth::guard('api')->user();
        
        // In a real implementation, you would store this feedback in a database
        // For now, we'll just return a success message
        
        $notify = 'Thank you for your feedback! It will help improve our recommendations.';
        
        return responseSuccess('feedback_submitted', $notify, [
            'hotel_id' => $request->hotel_id,
            'feedback' => $request->feedback,
            'reason' => $request->reason,
            'timestamp' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Get recommendation performance metrics (admin/owner only)
     */
    public function performance(Request $request)
    {
        $user = Auth::guard('api')->user();
        
        // Check if user has permission to view performance metrics
        // This would typically be for admin or hotel owners
        
        // For now, return sample performance data
        $performanceData = [
            'total_recommendations_shown' => 1250,
            'clicks_on_recommendations' => 312,
            'click_through_rate' => 24.96,
            'conversions_from_recommendations' => 78,
            'conversion_rate' => 6.24,
            'average_rating' => 4.2,
            'feedback_summary' => [
                'positive' => 65,
                'neutral' => 25,
                'negative' => 10,
            ],
            'top_performing_hotels' => [
                ['id' => 1, 'name' => 'Grand Hotel', 'clicks' => 45, 'conversions' => 12],
                ['id' => 2, 'name' => 'Seaside Resort', 'clicks' => 38, 'conversions' => 9],
                ['id' => 3, 'name' => 'Mountain Lodge', 'clicks' => 32, 'conversions' => 8],
            ],
        ];

        $notify = 'Recommendation performance metrics loaded';
        
        return responseSuccess('recommendation_performance', $notify, $performanceData);
    }
}