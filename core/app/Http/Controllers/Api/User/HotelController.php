<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HotelController extends Controller
{
    /**
     * Search hotels
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location' => 'nullable|string|max:255',
            'check_in' => 'nullable|date|after_or_equal:today',
            'check_out' => 'nullable|date|after:check_in',
            'adults' => 'nullable|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'rooms' => 'nullable|integer|min:1',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'amenities' => 'nullable|array',
            'amenities.*' => 'string',
            'sort_by' => 'nullable|in:price_low,price_high,rating,popular',
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $query = Hotel::where('status', 1)->with(['owner', 'amenities']);
        
        // Location search
        if ($request->has('location') && $request->location) {
            $query->where(function($q) use ($request) {
                $q->where('city', 'like', '%' . $request->location . '%')
                  ->orWhere('state', 'like', '%' . $request->location . '%')
                  ->orWhere('country', 'like', '%' . $request->location . '%')
                  ->orWhere('address', 'like', '%' . $request->location . '%');
            });
        }
        
        // Price range
        if ($request->has('min_price')) {
            $query->whereHas('roomTypes', function($q) use ($request) {
                $q->where('price_per_night', '>=', $request->min_price);
            });
        }
        
        if ($request->has('max_price')) {
            $query->whereHas('roomTypes', function($q) use ($request) {
                $q->where('price_per_night', '<=', $request->max_price);
            });
        }
        
        // Amenities filter
        if ($request->has('amenities') && is_array($request->amenities)) {
            foreach ($request->amenities as $amenity) {
                $query->whereHas('amenities', function($q) use ($amenity) {
                    $q->where('name', 'like', '%' . $amenity . '%');
                });
            }
        }
        
        // Sorting
        $sortBy = $request->input('sort_by', 'popular');
        switch ($sortBy) {
            case 'price_low':
                $query->orderByRaw('(SELECT MIN(price_per_night) FROM room_types WHERE room_types.hotel_id = hotels.id) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('(SELECT MAX(price_per_night) FROM room_types WHERE room_types.hotel_id = hotels.id) DESC');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'popular':
            default:
                $query->orderBy('views', 'desc');
                break;
        }
        
        $limit = $request->input('limit', 20);
        $page = $request->input('page', 1);
        
        $hotels = $query->paginate($limit, ['*'], 'page', $page);
        
        return response()->json([
            'success' => true,
            'message' => 'Hotels retrieved successfully',
            'data' => [
                'hotels' => $hotels->items(),
                'pagination' => [
                    'total' => $hotels->total(),
                    'per_page' => $hotels->perPage(),
                    'current_page' => $hotels->currentPage(),
                    'last_page' => $hotels->lastPage(),
                    'has_more_pages' => $hotels->hasMorePages(),
                ]
            ]
        ]);
    }

    /**
     * Get featured hotels
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function featured(Request $request)
    {
        $limit = $request->input('limit', 10);
        
        $hotels = Hotel::where('status', 1)
            ->where('featured', 1)
            ->with(['owner', 'amenities'])
            ->orderBy('rating', 'desc')
            ->limit($limit)
            ->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Featured hotels retrieved successfully',
            'data' => [
                'hotels' => $hotels
            ]
        ]);
    }

    /**
     * Get popular hotels
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function popular(Request $request)
    {
        $limit = $request->input('limit', 10);
        
        $hotels = Hotel::where('status', 1)
            ->with(['owner', 'amenities'])
            ->orderBy('views', 'desc')
            ->limit($limit)
            ->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Popular hotels retrieved successfully',
            'data' => [
                'hotels' => $hotels
            ]
        ]);
    }

    /**
     * Get hotel detail
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function detail(Request $request, $id)
    {
        $hotel = Hotel::where('status', 1)
            ->with(['owner', 'amenities', 'roomTypes', 'reviews.user'])
            ->find($id);
        
        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel not found'
            ], 404);
        }
        
        // Increment views
        $hotel->increment('views');
        
        return response()->json([
            'success' => true,
            'message' => 'Hotel detail retrieved successfully',
            'data' => [
                'hotel' => $hotel
            ]
        ]);
    }

    /**
     * Get hotel rooms
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function rooms(Request $request, $id)
    {
        $hotel = Hotel::where('status', 1)->find($id);
        
        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel not found'
            ], 404);
        }
        
        $rooms = RoomType::where('hotel_id', $id)
            ->where('status', 1)
            ->with(['amenities', 'rooms'])
            ->get();
        
        return response()->json([
            'success' => true,
            'message' => 'Hotel rooms retrieved successfully',
            'data' => [
                'hotel' => $hotel,
                'rooms' => $rooms
            ]
        ]);
    }

    /**
     * Get hotel reviews
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function reviews(Request $request, $id)
    {
        $hotel = Hotel::where('status', 1)->find($id);
        
        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel not found'
            ], 404);
        }
        
        $limit = $request->input('limit', 20);
        $page = $request->input('page', 1);
        
        $reviews = Review::where('hotel_id', $id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($limit, ['*'], 'page', $page);
        
        // Calculate rating summary
        $ratingSummary = [
            'total' => $reviews->total(),
            'average' => $reviews->avg('rating') ?? 0,
            '5_star' => $reviews->where('rating', 5)->count(),
            '4_star' => $reviews->where('rating', 4)->count(),
            '3_star' => $reviews->where('rating', 3)->count(),
            '2_star' => $reviews->where('rating', 2)->count(),
            '1_star' => $reviews->where('rating', 1)->count(),
        ];
        
        return response()->json([
            'success' => true,
            'message' => 'Hotel reviews retrieved successfully',
            'data' => [
                'hotel' => $hotel,
                'rating_summary' => $ratingSummary,
                'reviews' => $reviews->items(),
                'pagination' => [
                    'total' => $reviews->total(),
                    'per_page' => $reviews->perPage(),
                    'current_page' => $reviews->currentPage(),
                    'last_page' => $reviews->lastPage(),
                    'has_more_pages' => $reviews->hasMorePages(),
                ]
            ]
        ]);
    }

    /**
     * Submit review
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function submitReview(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $hotel = Hotel::where('status', 1)->find($id);
        
        if (!$hotel) {
            return response()->json([
                'success' => false,
                'message' => 'Hotel not found'
            ], 404);
        }
        
        // Check if user has stayed at this hotel
        $hasBooking = \App\Models\Booking::where('user_id', $user->id)
            ->where('hotel_id', $id)
            ->where('status', 'completed')
            ->exists();
            
        if (!$hasBooking) {
            return response()->json([
                'success' => false,
                'message' => 'You must have completed a stay at this hotel to submit a review'
            ], 403);
        }
        
        // Check if user already reviewed
        $existingReview = Review::where('user_id', $user->id)
            ->where('hotel_id', $id)
            ->first();
            
        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this hotel'
            ], 400);
        }
        
        // Create review
        $review = new Review();
        $review->user_id = $user->id;
        $review->hotel_id = $id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();
        
        // Update hotel rating
        $averageRating = Review::where('hotel_id', $id)->avg('rating');
        $hotel->rating = $averageRating;
        $hotel->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
            'data' => [
                'review' => $review
            ]
        ]);
    }
}