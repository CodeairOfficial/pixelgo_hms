<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Booking;
use App\Models\Recommendation;
use App\Models\RecommendationFeedback;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
        $hotel = Hotel::findOrFail($request->hotel_id);

        // Persist the feedback in `recommendation_feedback`. The table
        // needs a recommendation row, so one is created for this hotel
        // the first time feedback arrives for it (target_type=hotel).
        $recommendation = Recommendation::firstOrCreate(
            [
                'target_type' => 'hotel',
                'target_id' => $hotel->id,
                'recommendation_type' => 'hotel_recommendation',
            ],
            [
                'owner_id' => $hotel->owner_id ?? null,
                'title' => $hotel->name,
                'confidence_score' => 0,
                'is_active' => true,
            ]
        );

        // The feedback table has no positive/negative column; the
        // sentiment is recorded as the action and kept in metadata.
        $feedback = RecommendationFeedback::create([
            'recommendation_id' => $recommendation->id,
            'owner_id' => $hotel->owner_id ?? null,
            'action' => match ($request->feedback) {
                'positive' => 'accepted',
                'negative' => 'rejected',
                default => 'viewed',
            },
            'feedback_notes' => $request->reason,
            'metadata' => [
                'feedback' => $request->feedback,
                'user_id' => $user?->id,
            ],
        ]);

        $notify = 'Thank you for your feedback! It will help improve our recommendations.';

        return responseSuccess('feedback_submitted', $notify, [
            'feedback_id' => $feedback->id,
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
        
        // Real performance from the `recommendations` and
        // `recommendation_feedback` tables. No ratings are recorded
        // anywhere, so average_rating is 0 when none exist.
        $shown = Recommendation::whereNotNull('displayed_at')->count();
        $clicked = RecommendationFeedback::where('action', 'clicked')->count();
        $accepted = Recommendation::whereNotNull('accepted_at')->count();
        $feedbackSummary = RecommendationFeedback::query()
            ->selectRaw('action, COUNT(*) as count')
            ->groupBy('action')
            ->pluck('count', 'action')
            ->toArray();

        $topHotels = Recommendation::where('target_type', 'hotel')
            ->whereNotNull('accepted_at')
            ->selectRaw('target_id, COUNT(*) as conversions')
            ->groupBy('target_id')
            ->orderByDesc('conversions')
            ->limit(3)
            ->get()
            ->map(function ($row) {
                $hotel = Hotel::find($row->target_id);
                $recommendationIds = Recommendation::where('target_type', 'hotel')
                    ->where('target_id', $row->target_id)
                    ->pluck('id');
                $clicks = RecommendationFeedback::whereIn('recommendation_id', $recommendationIds)
                    ->where('action', 'clicked')->count();

                return [
                    'id' => $row->target_id,
                    'name' => $hotel?->name,
                    'clicks' => $clicks,
                    'conversions' => (int) $row->conversions,
                ];
            });

        $performanceData = [
            'total_recommendations_shown' => $shown,
            'clicks_on_recommendations' => $clicked,
            'click_through_rate' => $shown > 0 ? round($clicked / $shown * 100, 2) : 0,
            'conversions_from_recommendations' => $accepted,
            'conversion_rate' => $shown > 0 ? round($accepted / $shown * 100, 2) : 0,
            'average_rating' => RecommendationFeedback::getAverageRating(),
            'feedback_summary' => [
                'positive' => $feedbackSummary['accepted'] ?? 0,
                'neutral' => $feedbackSummary['viewed'] ?? 0,
                'negative' => $feedbackSummary['rejected'] ?? 0,
            ],
            'top_performing_hotels' => $topHotels,
        ];

        $notify = 'Recommendation performance metrics loaded';
        
        return responseSuccess('recommendation_performance', $notify, $performanceData);
    }
}