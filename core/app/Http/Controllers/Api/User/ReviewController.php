<?php

namespace App\Http\Controllers\Api\User;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    // GET /api/public/outlets/{id}/reviews or /api/v1/user/hotels/{id}/reviews
    public function index($id)
    {
        $hotel = Hotel::find($id);
        $outlet = null;
        if (!$hotel) {
            $outlet = BusinessOutlet::find($id);
            if ($outlet && $outlet->property_id) {
                $hotel = Hotel::find($outlet->property_id);
            }
        }

        if (!$hotel && !$outlet) {
            return responseError('validation_error', ['Property not found']);
        }

        $base = Review::approved()->where(function ($q) use ($hotel, $outlet) {
            if ($hotel) {
                $q->where('hotel_id', $hotel->id);
            }
            if ($outlet) {
                $q->orWhere('outlet_id', $outlet->id);
            }
        });

        $total = (clone $base)->count();
        $avg = round((float) ((clone $base)->avg('rating') ?: 0), 1);

        $summary = [
            'total' => $total,
            'average' => $avg,
            'stars' => [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0],
        ];
        foreach ((clone $base)->selectRaw('rating, COUNT(*) as c')->groupBy('rating')->get() as $row) {
            $summary['stars'][(int) $row->rating] = (int) $row->c;
        }

        $reviews = $base->with(['user:id,firstname,lastname,username'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return responseSuccess('reviews', ['Reviews retrieved successfully'], [
            'hotel_id' => $hotel?->id,
            'outlet_id' => $outlet?->id,
            'summary' => $summary,
            'reviews' => $reviews,
        ]);
    }

    // POST /api/v1/user/hotels/{id}/review or /api/v1/user/outlets/{id}/review
    public function store(Request $request, $id)
    {
        $hotel = Hotel::find($id);
        $outlet = null;
        if (!$hotel) {
            $outlet = BusinessOutlet::find($id);
            if ($outlet && $outlet->property_id) {
                $hotel = Hotel::find($outlet->property_id);
            }
        }

        if (!$hotel && !$outlet) {
            return responseError('validation_error', ['Property not found']);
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

        // Check if user already reviewed this hotel/outlet
        $existing = Review::where('user_id', $user->id)
            ->where(function ($q) use ($hotel, $outlet) {
                if ($hotel) $q->where('hotel_id', $hotel->id);
                if ($outlet) $q->orWhere('outlet_id', $outlet->id);
            })
            ->first();

        if ($existing) {
            return responseError('validation_error', ['You have already reviewed this property.'], 422);
        }

        // Completed stay check: booking must be checked-out or check-out date is past
        $bookingQuery = Booking::where('user_id', $user->id)
            ->where(function ($q) use ($hotel, $outlet) {
                if ($hotel) $q->where('hotel_id', $hotel->id);
                if ($outlet) $q->orWhere('outlet_id', $outlet->id);
            })
            ->where(function ($q) {
                $q->where('status', Status::BOOKING_CHECKOUT)
                  ->orWhere('check_out', '<=', now()->toDateString());
            });

        if ($request->filled('booking_id')) {
            $booking = (clone $bookingQuery)->where('id', $request->booking_id)->first();
            if (!$booking) {
                return responseError('validation_error', ['That booking is not a completed stay for this property.'], 422);
            }
        } else {
            $booking = $bookingQuery->latest('id')->first();
        }

        if (!$booking) {
            return responseError('validation_error', ['You can submit a review only after completing a stay at this property.'], 422);
        }

        $ownerId = $hotel ? $hotel->owner_id : ($outlet ? $outlet->owner_id : 0);

        $review = Review::create([
            'user_id' => $user->id,
            'hotel_id' => $hotel?->id,
            'outlet_id' => $outlet?->id,
            'booking_id' => $booking->id,
            'owner_id' => $ownerId,
            'rating' => (int) $request->rating,
            'comment' => $request->comment,
            'status' => Review::STATUS_PENDING,
            'is_verified' => 1,
        ]);

        return responseSuccess('review_submitted', ['Review submitted successfully for moderation.'], [
            'review' => $review,
        ]);
    }
}
