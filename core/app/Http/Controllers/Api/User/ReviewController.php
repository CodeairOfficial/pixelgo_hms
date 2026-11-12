<?php

namespace App\Http\Controllers\Api\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

// Group 7 (FA-036/037/038): guest hotel reviews. The v1 HotelController
// that used to host these endpoints was deleted in Group 5 (zero callers);
// this is a new controller, not a resurrection of it. Reviews are
// manual-moderation: a submission sits pending until an owner approves it,
// and only approved reviews are ever listed or counted.
class ReviewController extends Controller
{
    // GET /api/v1/user/hotels/{id}/reviews — approved reviews + summary.
    // Empty list (not a 500) when nobody has reviewed yet.
    public function index($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return responseError('validation_error', ['Hotel not found']);
        }

        $base = Review::approved()->where('hotel_id', $hotel->id);

        $summary = [
            'total' => (clone $base)->count(),
            'average' => round((float) (clone $base)->avg('rating') ?: 0, 1),
            'stars' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        ];
        foreach ((clone $base)->selectRaw('rating, COUNT(*) as c')->groupBy('rating')->get() as $row) {
            $summary['stars'][(int) $row->rating] = (int) $row->c;
        }

        $reviews = $base->with('user:id,firstname,lastname')
            ->orderByDesc('created_at')
            ->paginate(20);

        return responseSuccess('reviews', ['Reviews retrieved successfully'], [
            'hotel_id' => $hotel->id,
            'summary' => $summary,
            'reviews' => $reviews,
        ]);
    }

    // POST /api/v1/user/hotels/{id}/review — one review per user per hotel,
    // only after a completed stay (checked-out booking for this hotel).
    public function store(Request $request, $id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return responseError('validation_error', ['Hotel not found']);
        }

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
            'booking_id' => 'nullable|integer|exists:bookings,id',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth('sanctum')->user();

        if (Review::where('user_id', $user->id)->where('hotel_id', $hotel->id)->exists()) {
            return responseError('validation_error', ['You have already reviewed this hotel'], 422);
        }

        // Completed stay: a checked-out booking for this hotel. An explicit
        // booking_id must be the guest's own checked-out booking; otherwise
        // take their latest checked-out booking for the hotel.
        $bookingQuery = Booking::where('user_id', $user->id)
            ->where('hotel_id', $hotel->id)
            ->where('status', Status::BOOKING_CHECKOUT);
        if ($request->filled('booking_id')) {
            $booking = (clone $bookingQuery)->where('id', $request->booking_id)->first();
            if (!$booking) {
                return responseError('validation_error', ['That booking is not a completed stay for this hotel'], 422);
            }
        } else {
            $booking = $bookingQuery->latest('id')->first();
        }
        if (!$booking) {
            return responseError('validation_error', ['You can review only after a completed stay at this hotel'], 422);
        }

        $review = Review::create([
            'user_id' => $user->id,
            'hotel_id' => $hotel->id,
            'booking_id' => $booking->id,
            'owner_id' => $hotel->owner_id,
            'rating' => (int) $request->rating,
            'comment' => $request->comment,
            'status' => Review::STATUS_PENDING,
            'is_verified' => true,
        ]);

        return responseSuccess('review_submitted', ['Review submitted for moderation'], [
            'review' => $review,
        ]);
    }
}
