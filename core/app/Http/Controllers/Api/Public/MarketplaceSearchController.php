<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\BookedRoom;
use App\Models\BookingHold;
use App\Models\Review;
use App\Models\Testimonial;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarketplaceSearchController extends Controller
{
    /**
     * GET /api/public/search
     * Multi-vendor marketplace search across properties and outlets.
     */
    public function search(Request $request)
    {
        $city = $request->get('city');
        $module = $request->get('vertical', $request->get('module', 'hotel'));
        $checkInStr = $request->get('check_in');
        $checkOutStr = $request->get('check_out');
        $guests = (int) $request->get('guests', 1);
        $rooms = (int) $request->get('rooms', 1);
        $minPrice = $request->has('min_price') ? (float) $request->min_price : null;
        $maxPrice = $request->has('max_price') ? (float) $request->max_price : null;
        $sort = $request->get('sort', 'popular');
        $perPage = min((int) $request->get('per_page', 20), 50);
        // S4-17: free-text query from the search box — property name,
        // hotel name, landmark/address or city.
        $query = $request->get('search', $request->get('q', ''));
        $query = is_string($query) ? trim($query) : '';

        [$checkIn, $rangeEnd] = $this->parseDateRange($checkInStr, $checkOutStr);

        $outletsQuery = BusinessOutlet::where('is_active', 1);

        if ($module) {
            $outletsQuery->where('module', $module);
        }

        if ($city && trim($city) !== '') {
            $cityTrimmed = trim($city);
            $outletsQuery->where(function ($q) use ($cityTrimmed) {
                $q->where('city', 'like', "%{$cityTrimmed}%")
                  ->orWhere('state', 'like', "%{$cityTrimmed}%")
                  ->orWhere('address', 'like', "%{$cityTrimmed}%")
                  ->orWhere('name', 'like', "%{$cityTrimmed}%")
                  ->orWhereHas('hotel.city', function ($cq) use ($cityTrimmed) {
                      $cq->where('name', 'like', "%{$cityTrimmed}%");
                  })
                  ->orWhereHas('hotel.setting', function ($sq) use ($cityTrimmed) {
                      $sq->where('hotel_address', 'like', "%{$cityTrimmed}%")
                         ->orWhere('name', 'like', "%{$cityTrimmed}%");
                  });
            });
        }

        $outlets = $outletsQuery->get();
        $results = [];
        // S4-40: owner_id -> vendor subdomain, filled lazily per owner.
        $vendorSlugs = [];

        foreach ($outlets as $outlet) {
            $hotel = $outlet->hotel_id ? Hotel::find($outlet->hotel_id) : null;
            if (!$hotel && ($module === 'hotel' || $module === 'resort')) {
                $hotel = $outlet->property_id ? Hotel::find($outlet->property_id) : null;
            }

            // Room types for this outlet/hotel
            $roomTypesQuery = RoomType::where('status', 1);
            if ($hotel) {
                $roomTypesQuery->where(function ($q) use ($hotel, $outlet) {
                    $q->where('hotel_id', $hotel->id)
                      ->orWhere('outlet_id', $outlet->id)
                      ->orWhere('owner_id', $hotel->owner_id);
                });
            } else {
                $roomTypesQuery->where(function ($q) use ($outlet) {
                    $q->where('outlet_id', $outlet->id)
                      ->orWhere('owner_id', $outlet->owner_id);
                });
            }

            if ($guests > 0) {
                $roomTypesQuery->whereRaw('(total_adult + total_child) >= ?', [max(1, ceil($guests / max(1, $rooms)))]);
            }

            $roomTypes = $roomTypesQuery->withCount(['rooms as physical_rooms_count' => function ($q) {
                $q->active();
            }])->get();

            if ($roomTypes->isEmpty() && ($module === 'hotel' || $module === 'resort')) {
                continue;
            }

            // Calculate availability and min fare per room type
            $availableRoomTypes = [];
            $minFare = null;
            $totalAvailableRooms = 0;

            foreach ($roomTypes as $rt) {
                $availableCount = $this->calculateAvailableRooms($rt, $checkIn, $rangeEnd);
                if ($availableCount >= $rooms || !$checkIn) {
                    $fare = (float) ($rt->daily_price ?: $rt->base_price ?: 0);
                    if ($minPrice !== null && $fare < $minPrice) continue;
                    if ($maxPrice !== null && $fare > $maxPrice) continue;

                    if ($minFare === null || ($fare > 0 && $fare < $minFare)) {
                        $minFare = $fare;
                    }
                    $totalAvailableRooms += $availableCount;

                    $availableRoomTypes[] = [
                        'id' => $rt->id,
                        'name' => $rt->name,
                        'slug' => $rt->slug,
                        'daily_price' => $fare,
                        'hourly_price' => (float) ($rt->hourly_price ?? 0),
                        'monthly_price' => (float) ($rt->monthly_price ?? 0),
                        'adults' => (int) $rt->total_adult,
                        'children' => (int) $rt->total_child,
                        'available_rooms' => $availableCount,
                        'beds' => $rt->beds,
                        'room_size' => $rt->room_size,
                        'amenities' => $rt->keywords ? array_map('trim', explode(',', $rt->keywords)) : [],
                        'cancellation_policy' => $rt->cancellation_policy ?? 'Free cancellation up to 24 hours before check-in',
                    ];
                }
            }

            // If dates are specified and no room types have enough available rooms, skip
            if ($checkIn && empty($availableRoomTypes) && ($module === 'hotel' || $module === 'resort')) {
                continue;
            }

            // Rating
            $ratingData = $this->getOutletRating($outlet, $hotel);

            // S4-40: vendor identity for the search screen's vendor
            // grouping — the vendor slug is the VendorWebsite subdomain
            // for the hotel's owner (cached per owner, one query each).
            $vendorSlug = null;
            $vendorName = null;
            $ownerId = $hotel ? (int) $hotel->owner_id : (int) $outlet->owner_id;
            $hotelSetting = $hotel?->setting;
            $displayName = $hotelSetting?->name ?: ($outlet->business_name ?: ($hotel?->name ?: $outlet->name));
            $branchName = $outlet->name ?: ($hotelSetting?->name ?: $displayName);

            if ($ownerId > 0) {
                if (!isset($vendorSlugs[$ownerId])) {
                    $website = \App\Models\VendorWebsite::where('owner_id', $ownerId)->first(['subdomain']);
                    $vendorSlugs[$ownerId] = $website?->subdomain;
                }
                $vendorSlug = $vendorSlugs[$ownerId];
                $vendorName = $displayName;
            }

            // Images
            $logoUrl = null;
            if ($outlet->logo) {
                if (str_starts_with($outlet->logo, 'http')) {
                    $logoUrl = $outlet->logo;
                } elseif (file_exists(public_path('assets/images/hotel/image/' . $outlet->logo))) {
                    $logoUrl = asset('assets/images/hotel/image/' . $outlet->logo);
                } elseif (file_exists(public_path('storage/' . $outlet->logo))) {
                    $logoUrl = asset('storage/' . $outlet->logo);
                } else {
                    $logoUrl = asset('assets/images/hotel/image/' . $outlet->logo);
                }
            }
            if (!$logoUrl && $hotelSetting?->image) {
                $logoUrl = $hotelSetting->image_url ?: asset('assets/images/hotel/image/' . $hotelSetting->image);
            }

            $displayCity = $outlet->city ?: ($hotel?->city?->name ?? ($hotelSetting?->city_id ? \App\Models\City::find($hotelSetting->city_id)?->name : ''));
            $displayAddress = $outlet->address ?: ($hotelSetting?->hotel_address ?? '');

            $results[] = [
                'id' => $outlet->id,
                'hotel_id' => $hotel?->id,
                'name' => $displayName,
                'branch_name' => $branchName,
                '_vendor_slug' => $vendorSlug,
                '_vendor_name' => $vendorName,
                'module' => $outlet->module,
                'city' => $displayCity,
                'state' => $outlet->state ?? '',
                'address' => $displayAddress,
                'latitude' => $outlet->latitude,
                'longitude' => $outlet->longitude,
                'phone' => $outlet->phone ?: ($hotelSetting?->owner?->mobile ?? ''),
                'email' => $outlet->email ?: ($hotelSetting?->owner?->email ?? ''),
                'image' => $logoUrl,
                'rating' => $ratingData['average'] ?? null,
                'reviews_count' => $ratingData['count'] ?? 0,
                'starting_price' => $minFare ?: 0,
                'total_available_rooms' => $totalAvailableRooms,
                'available_room_types_count' => count($availableRoomTypes),
                'room_types' => $availableRoomTypes,
                'free_cancellation' => true,
                'pay_at_property' => true,
            ];
        }

        // S4-17: free-text match against the names the guest actually
        // sees (property/hotel name, branch, address, city). Applied
        // after the per-outlet build because the hotel name lives on the
        // related Hotel row, not on the outlet query.
        if ($query !== '') {
            $needle = mb_strtolower($query);
            $results = array_values(array_filter($results, function ($r) use ($needle) {
                foreach (['name', 'branch_name', 'address', 'city'] as $field) {
                    if (str_contains(mb_strtolower((string) ($r[$field] ?? '')), $needle)) {
                        return true;
                    }
                }
                return false;
            }));
        }

        // Sorting
        if ($sort === 'price_low') {
            usort($results, fn($a, $b) => $a['starting_price'] <=> $b['starting_price']);
        } elseif ($sort === 'price_high') {
            usort($results, fn($a, $b) => $b['starting_price'] <=> $a['starting_price']);
        } elseif ($sort === 'rating') {
            usort($results, fn($a, $b) => ($b['rating'] ?? 0) <=> ($a['rating'] ?? 0));
        }

        // A6: analytics — every search is a funnel event; an empty result
        // set is a no-result search (the feed for the summary endpoint).
        $analytics = app(\App\Services\MarketplaceAnalyticsService::class);
        $analytics->record(
            \App\Models\MarketplaceAnalyticsEvent::EVENT_SEARCH,
            auth('sanctum')->id(),
            ['city' => $city, 'vertical' => $module, 'results' => count($results), 'guests' => $guests]
        );
        if (empty($results)) {
            $analytics->record(
                \App\Models\MarketplaceAnalyticsEvent::EVENT_SEARCH_NO_RESULT,
                auth('sanctum')->id(),
                ['city' => $city, 'vertical' => $module]
            );
        }

        // Pagination
        $total = count($results);
        $page = max(1, (int) $request->get('page', 1));
        $offset = ($page - 1) * $perPage;
        $pagedResults = array_slice($results, $offset, $perPage);

        return response()->json([
            'status' => 'success',
            'data' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => ceil($total / max(1, $perPage)),
                'results' => $pagedResults,
            ],
        ]);
    }

    /**
     * GET /api/public/outlets/{id}/availability
     * Detailed room-type availability for a date range
     */
    public function availability(Request $request, $id)
    {
        // C13: reject past check-ins and inverted ranges instead of
        // silently rewriting check_out. Validated only when supplied, so
        // dateless availability calls keep working as before.
        $request->validate([
            'check_in' => ['sometimes', 'date', 'after_or_equal:today'],
            'check_out' => ['sometimes', 'date', 'after:check_in'],
        ]);

        $outlet = BusinessOutlet::findOrFail($id);
        $hotel = $outlet->hotel_id ? Hotel::find($outlet->hotel_id) : null;
        if (!$hotel && $outlet->property_id) {
            $hotel = Hotel::find($outlet->property_id);
        }

        [$checkIn, $rangeEnd] = $this->parseDateRange($request->check_in, $request->check_out);

        $roomTypesQuery = RoomType::where('status', 1);
        if ($hotel) {
            $roomTypesQuery->where(function ($q) use ($hotel, $outlet) {
                $q->where('hotel_id', $hotel->id)
                  ->orWhere('outlet_id', $outlet->id)
                  ->orWhere('owner_id', $hotel->owner_id);
            });
        } else {
            $roomTypesQuery->where(function ($q) use ($outlet) {
                $q->where('outlet_id', $outlet->id)
                  ->orWhere('owner_id', $outlet->owner_id);
            });
        }

        $roomTypes = $roomTypesQuery->withCount(['rooms as physical_rooms_count' => function ($q) {
            $q->active();
        }])->get();

        $availability = $roomTypes->map(function ($rt) use ($checkIn, $rangeEnd) {
            $avail = $this->calculateAvailableRooms($rt, $checkIn, $rangeEnd);
            return [
                'room_type_id' => $rt->id,
                'name' => $rt->name,
                'total_rooms' => (int) $rt->physical_rooms_count,
                'available_rooms' => $avail,
                'daily_price' => (float) ($rt->daily_price ?: 0),
                'hourly_price' => (float) ($rt->hourly_price ?: 0),
                'monthly_price' => (float) ($rt->monthly_price ?: 0),
                'adults' => (int) $rt->total_adult,
                'children' => (int) $rt->total_child,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'outlet_id' => $outlet->id,
                'hotel_id' => $hotel?->id,
                'check_in' => $checkIn?->toDateString(),
                'check_out' => $rangeEnd ? $rangeEnd->copy()->addDay()->toDateString() : null,
                'room_types' => $availability,
            ],
        ]);
    }

    private function parseDateRange(?string $checkInStr, ?string $checkOutStr): array
    {
        if (!$checkInStr || !$checkOutStr) {
            return [null, null];
        }
        try {
            $checkIn = Carbon::parse($checkInStr);
            $rangeEnd = Carbon::parse($checkOutStr)->subDay();
            if ($rangeEnd->lt($checkIn)) {
                $rangeEnd = $checkIn->copy();
            }
            return [$checkIn, $rangeEnd];
        } catch (\Throwable $e) {
            return [null, null];
        }
    }

    private function calculateAvailableRooms(RoomType $roomType, ?Carbon $checkIn, ?Carbon $rangeEnd): int
    {
        $total = (int) ($roomType->physical_rooms_count ?? $roomType->rooms()->active()->count());
        if (!$checkIn || !$rangeEnd) {
            return $total;
        }

        // Subtract occupied rooms in BookedRoom
        $booked = BookedRoom::where('room_type_id', $roomType->id)
            ->whereBetween('booked_for', [$checkIn, $rangeEnd])
            ->active()
            ->distinct()
            ->count('room_id');

        // Subtract active inventory holds
        $held = 0;
        if (\Illuminate\Support\Facades\Schema::hasTable('booking_holds')) {
            $held = (int) BookingHold::where('room_type_id', $roomType->id)
                ->where('status', BookingHold::STATUS_ACTIVE)
                ->where('expires_at', '>', now())
                ->where(function ($q) use ($checkIn, $rangeEnd) {
                    $q->whereBetween('check_in', [$checkIn, $rangeEnd])
                      ->orWhereBetween('check_out', [$checkIn, $rangeEnd])
                      ->orWhere(function ($sub) use ($checkIn, $rangeEnd) {
                          $sub->where('check_in', '<=', $checkIn)->where('check_out', '>=', $rangeEnd);
                      });
                })
                ->sum('rooms');
        }

        return max(0, $total - $booked - $held);
    }

    private function getOutletRating(BusinessOutlet $outlet, ?Hotel $hotel): ?array
    {
        $ownerId = $outlet->owner_id;
        $t = Testimonial::where('owner_id', $ownerId)->where('is_approved', true)
            ->selectRaw('COUNT(*) as c, COALESCE(SUM(rating), 0) as s')->first();

        $count = (int) ($t?->c ?? 0);
        $sum = (float) ($t?->s ?? 0);

        if (\Illuminate\Support\Facades\Schema::hasTable('reviews')) {
            $rQuery = Review::where('status', 'approved');
            if ($hotel) {
                $rQuery->where('hotel_id', $hotel->id);
            } else {
                $rQuery->where('owner_id', $outlet->owner_id);
            }
            $r = $rQuery->selectRaw('COUNT(*) as c, COALESCE(SUM(rating), 0) as s')->first();
            $count += (int) ($r?->c ?? 0);
            $sum += (float) ($r?->s ?? 0);
        }

        if ($count === 0) {
            return null;
        }

        return [
            'average' => round($sum / $count, 1),
            'count' => $count,
        ];
    }
}
