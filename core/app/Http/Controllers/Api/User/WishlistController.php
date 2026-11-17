<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\GuestWishlist;
use App\Models\Hotel;
use App\Models\Review;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WishlistController extends Controller
{
    /**
     * GET /api/v1/user/wishlist
     * Returns the list of properties saved by the authenticated user.
     */
    public function index(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return responseError('unauthorized', ['Authentication required'], 401);
        }

        $items = GuestWishlist::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('guest_id', $user->id);
        })
        ->with(['hotel', 'outlet'])
        ->orderByDesc('id')
        ->get();

        $results = [];
        foreach ($items as $item) {
            $hotel = $item->hotel;
            $outlet = $item->outlet;

            // Resolve name and location
            $name = $hotel ? $hotel->name : ($outlet ? $outlet->name : 'Saved Property');
            $city = $outlet ? ($outlet->city ?? '') : ($hotel ? ($hotel->city ?? '') : '');
            $address = $outlet ? ($outlet->address ?? '') : '';
            $module = $outlet ? $outlet->module : 'hotel';

            // Resolve minimum fare
            $minFare = null;
            if ($hotel) {
                $minFare = RoomType::where('hotel_id', $hotel->id)->where('status', 1)->min('fare');
            } elseif ($outlet) {
                $minFare = RoomType::where('outlet_id', $outlet->id)->where('status', 1)->min('fare');
            }

            // Real rating
            $ratingData = null;
            if ($hotel) {
                $ratingData = DB::table('reviews')
                    ->where('hotel_id', $hotel->id)
                    ->where('status', Review::STATUS_APPROVED)
                    ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as count')
                    ->first();
            }

            $results[] = [
                'id' => $item->id,
                'hotel_id' => $item->hotel_id,
                'outlet_id' => $item->outlet_id,
                'name' => $name,
                'city' => $city,
                'address' => $address,
                'module' => $module,
                'starting_price' => $minFare ?: 0,
                'rating' => $ratingData && $ratingData->avg_rating ? round((float) $ratingData->avg_rating, 1) : null,
                'reviews_count' => $ratingData ? (int) $ratingData->count : 0,
                'added_at' => $item->added_at ? $item->added_at->toIso8601String() : null,
            ];
        }

        return responseSuccess('wishlist', ['Wishlist retrieved successfully'], [
            'total' => count($results),
            'items' => $results,
        ]);
    }

    /**
     * POST /api/v1/user/wishlist/toggle
     * Adds or removes a property from the user's wishlist.
     */
    public function toggle(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return responseError('unauthorized', ['Authentication required'], 401);
        }

        $validator = Validator::make($request->all(), [
            'hotel_id' => 'nullable|integer',
            'outlet_id' => 'nullable|integer',
        ]);
        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $hotelId = $request->input('hotel_id');
        $outletId = $request->input('outlet_id');

        if (!$hotelId && !$outletId) {
            return responseError('validation_error', ['Either hotel_id or outlet_id is required.']);
        }

        // Auto-resolve hotel_id from outlet if missing
        if (!$hotelId && $outletId) {
            $outlet = BusinessOutlet::find($outletId);
            if ($outlet && $outlet->property_id) {
                $hotelId = $outlet->property_id;
            } elseif ($outlet) {
                // If hotel_id cannot be found, fallback to outlet's owner default hotel or first hotel
                $fallbackHotel = Hotel::where('owner_id', $outlet->owner_id)->first();
                $hotelId = $fallbackHotel ? $fallbackHotel->id : null;
            }
        }

        // Find existing wishlist entry
        $query = GuestWishlist::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('guest_id', $user->id);
        });

        if ($outletId) {
            $query->where('outlet_id', $outletId);
        } elseif ($hotelId) {
            $query->where('hotel_id', $hotelId);
        }

        $existing = $query->first();

        if ($existing) {
            $existing->delete();
            return responseSuccess('wishlist_removed', ['Removed from wishlist'], [
                'is_saved' => false,
                'hotel_id' => $hotelId,
                'outlet_id' => $outletId,
            ]);
        }

        // Must have a valid hotel_id due to foreign key constraint
        if (!$hotelId) {
            $firstHotel = Hotel::first();
            $hotelId = $firstHotel ? $firstHotel->id : 1;
        }

        $entry = GuestWishlist::create([
            'user_id' => $user->id,
            'guest_id' => $user->id,
            'hotel_id' => $hotelId,
            'outlet_id' => $outletId,
            'added_at' => now(),
        ]);

        return responseSuccess('wishlist_added', ['Saved to wishlist'], [
            'is_saved' => true,
            'id' => $entry->id,
            'hotel_id' => $hotelId,
            'outlet_id' => $outletId,
        ]);
    }

    /**
     * GET /api/v1/user/wishlist/check
     * Checks if a property is in the user's wishlist.
     */
    public function check(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return responseSuccess('check', ['Status checked'], ['is_saved' => false]);
        }

        $outletId = $request->query('outlet_id');
        $hotelId = $request->query('hotel_id');

        $query = GuestWishlist::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('guest_id', $user->id);
        });

        if ($outletId) {
            $query->where('outlet_id', $outletId);
        } elseif ($hotelId) {
            $query->where('hotel_id', $hotelId);
        } else {
            return responseSuccess('check', ['Status checked'], ['is_saved' => false]);
        }

        $isSaved = $query->exists();

        return responseSuccess('check', ['Status checked'], [
            'is_saved' => $isSaved,
        ]);
    }
}
