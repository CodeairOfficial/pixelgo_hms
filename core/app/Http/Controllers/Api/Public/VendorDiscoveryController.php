<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\HotelFeature;
use App\Models\Testimonial;
use App\Models\Review;
use App\Models\WebsiteSlider;
use App\Models\WebsiteFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorDiscoveryController extends Controller
{
    // Group 7 (FA-073): the real rating for a vendor is the pooled average
    // of approved testimonials and approved guest reviews for that owner's
    // hotels — the same testimonial aggregate vendorDetail() already used,
    // extended to the new reviews table. Null (no rating field value) until
    // at least one real review exists; never a hardcoded number.
    private function ratingForOwner(int $ownerId): ?array
    {
        $t = Testimonial::where('owner_id', $ownerId)->where('is_approved', true)
            ->selectRaw('COUNT(*) as c, COALESCE(SUM(rating), 0) as s')->first();
        $hotelIds = Hotel::where('owner_id', $ownerId)->pluck('id');
        $r = Review::whereIn('hotel_id', $hotelIds)->approved()
            ->selectRaw('COUNT(*) as c, COALESCE(SUM(rating), 0) as s')->first();

        $count = (int) $t->c + (int) $r->c;
        if ($count === 0) {
            return null;
        }
        return ['average' => round(((float) $t->s + (float) $r->s) / $count, 1), 'count' => $count];
    }

    public function locations()
    {
        $cities = BusinessOutlet::where('is_active', true)
            ->whereNotNull('city')
            // S4-10: average outlet coordinates per city so the guest
            // app can match "use current location" to the nearest city.
            ->select('city', 'state', 'country', DB::raw('COUNT(*) as vendor_count'), DB::raw('AVG(latitude) as latitude'), DB::raw('AVG(longitude) as longitude'))
            ->groupBy('city', 'state', 'country')
            ->orderByDesc('vendor_count')
            ->limit(50)
            ->get()
            ->map(function ($item) {
                return [
                    'city' => $item->city,
                    'state' => $item->state,
                    'country' => $item->country,
                    'label' => $item->city . ($item->state ? ', ' . $item->state : ''),
                    'vendor_count' => (int) $item->vendor_count,
                    'latitude' => $item->latitude !== null ? (float) $item->latitude : null,
                    'longitude' => $item->longitude !== null ? (float) $item->longitude : null,
                ];
            });

        return response()->json(['status' => 'success', 'data' => $cities]);
    }

    public function searchCities(Request $request)
    {
        $query = $request->get('q', '');
        if (strlen($query) < 2) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        $cities = BusinessOutlet::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('city', 'like', "%{$query}%")
                    ->orWhere('state', 'like', "%{$query}%");
            })
            // S4-10: average outlet coordinates per city so the guest
            // app can match "use current location" to the nearest city.
            ->select('city', 'state', 'country', DB::raw('COUNT(*) as vendor_count'), DB::raw('AVG(latitude) as latitude'), DB::raw('AVG(longitude) as longitude'))
            ->groupBy('city', 'state', 'country')
            ->orderByDesc('vendor_count')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'city' => $item->city,
                    'state' => $item->state,
                    // Group 10 (D-07): the query already selected
                    // 'country' but the map dropped it, so the app's
                    // location picker read city['country'] as null. The
                    // sibling locations() endpoint includes it.
                    'country' => $item->country,
                    'label' => $item->city . ', ' . $item->state,
                    'vendor_count' => (int) $item->vendor_count,
                ];
            });

        return response()->json(['status' => 'success', 'data' => $cities]);
    }

    public function vendors(Request $request)
    {
        $perPage = min((int) $request->get('per_page', 20), 50);

        $query = VendorWebsite::query()
            ->where('is_active', true)
            ->where('is_domain_verified', true)
            ->with([
                'owner' => function ($q) {
                    $q->select('id', 'firstname', 'lastname', 'username', 'email');
                },
                'activeModules.outlets.outlet',
                'template',
            ]);

        if ($request->city) {
            $cityOwnerIds = BusinessOutlet::where('city', $request->city)
                ->where('is_active', true)
                ->pluck('owner_id')
                ->unique();

            $query->whereIn('owner_id', $cityOwnerIds);
        }

        if ($request->module) {
            $moduleOwnerIds = VendorWebsiteModule::where('module', $request->module)
                ->where('is_active', true)
                ->pluck('website_id');

            $query->whereIn('id', $moduleOwnerIds);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('seo_title', 'like', "%{$search}%")
                    ->orWhereHas('owner', function ($oq) use ($search) {
                        $oq->where('firstname', 'like', "%{$search}%")
                            ->orWhere('lastname', 'like', "%{$search}%");
                    });
            });
        }

        $websites = $query->orderByDesc('created_at')->paginate($perPage);

        $vendors = $websites->map(function ($website) {
            $modules = $website->activeModules->map(function ($mod) {
                return [
                    'module' => $mod->module,
                    'label' => $mod->label,
                    'slug' => $mod->section_slug,
                    'outlets_count' => $mod->outlets()->count(),
                ];
            });

            $totalOutlets = $website->activeModules->sum(function ($m) {
                return $m->outlets()->count();
            });

            $rating = $this->ratingForOwner($website->owner_id);

            return [
                'id' => $website->id,
                'owner_name' => $website->owner ? $website->owner->fullname : '',
                'slug' => $website->subdomain,
                'logo' => $website->logo_image ? asset('storage/' . $website->logo_image) : null,
                'title' => $website->seo_title ?? $website->owner->fullname ?? '',
                'description' => $website->seo_description ?? '',
                'domain_url' => $website->domain_url,
                'template' => $website->template ? $website->template->slug : 'basic',
                'modules' => $modules,
                'total_outlets' => $totalOutlets,
                'rating' => $rating['average'] ?? null,
                'review_count' => $rating['count'] ?? 0,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $vendors,
            'meta' => [
                'current_page' => $websites->currentPage(),
                'last_page' => $websites->lastPage(),
                'total' => $websites->total(),
            ],
        ]);
    }

    public function vendorDetail($slug)
    {
        $website = VendorWebsite::where('subdomain', $slug)
            ->orWhere('custom_domain', $slug)
            ->with([
                'owner',
                'activeModules.outlets.outlet',
                'template',
                'features',
                'testimonials' => function ($q) {
                    $q->where('is_approved', true)->latest()->limit(10);
                },
                'sliders' => function ($q) {
                    $q->where('is_active', true)->with('images');
                },
                'faqs' => function ($q) {
                    $q->where('is_active', true)->orderBy('position')->limit(10);
                },
            ])
            ->where('is_active', true)
            ->first();

        if (!$website) {
            return response()->json(['status' => 'error', 'message' => 'Vendor not found'], 404);
        }

        $modules = $website->activeModules->map(function ($mod) {
            $outlets = $mod->outlets->map(function ($outletLink) {
                $outlet = $outletLink->outlet;
                if (!$outlet) return null;
                return [
                    'id' => $outlet->id,
                    'name' => $outlet->display_name,
                    'module' => $outlet->module,
                    'address' => $outlet->full_address,
                    'city' => $outlet->city,
                    'phone' => $outlet->phone,
                    'email' => $outlet->email,
                    'is_primary' => $outletLink->is_primary,
                    'logo' => $outlet->logo ? asset('storage/' . $outlet->logo) : null,
                ];
            })->filter()->values();

            return [
                'module' => $mod->module,
                'label' => $mod->label,
                'slug' => $mod->section_slug,
                'description' => $mod->section_description,
                'hero_image' => $mod->hero_image ? asset('storage/' . $mod->hero_image) : null,
                'outlets' => $outlets,
            ];
        });

        $sliders = $website->sliders->map(function ($slider) {
            return [
                'id' => $slider->id,
                'name' => $slider->name,
                'title' => $slider->title,
                'images' => $slider->images->map(function ($img) {
                    return [
                        'id' => $img->id,
                        'url' => $img->image ? asset('storage/' . $img->image) : null,
                        'title' => $img->title,
                        'description' => $img->description,
                    ];
                }),
            ];
        });

        $testimonials = $website->testimonials->map(function ($t) {
            return [
                'id' => $t->id,
                'guest_name' => $t->guest_name,
                'title' => $t->title,
                'rating' => (int) $t->rating,
                'review' => $t->review_text,
                'created_at' => $t->created_at?->format('M Y'),
            ];
        });

        $faqs = $website->faqs->map(function ($f) {
            return ['id' => $f->id, 'question' => $f->question, 'answer' => $f->answer];
        });

        $features = $website->features->map(function ($f) {
            return ['id' => $f->id, 'name' => $f->name, 'icon' => $f->icon, 'description' => $f->description];
        });

        // Group 7 (FA-073): same pooled aggregate as discovery — approved
        // testimonials + approved guest reviews. Null rating until a real
        // review exists; the old code returned 0, which reads as a rating.
        $rating = $this->ratingForOwner($website->owner_id);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $website->id,
                'owner_name' => $website->owner ? $website->owner->fullname : '',
                'slug' => $website->subdomain,
                'logo' => $website->logo_image ? asset('storage/' . $website->logo_image) : null,
                'title' => $website->seo_title ?? $website->owner->fullname ?? '',
                'description' => $website->seo_description ?? '',
                'domain_url' => $website->domain_url,
                'primary_color' => $website->primary_color,
                'modules' => $modules,
                'sliders' => $sliders,
                'testimonials' => $testimonials,
                'faqs' => $faqs,
                'features' => $features,
                'allow_guest_booking' => $website->allow_guest_booking,
                'total_reviews' => $rating['count'] ?? 0,
                'rating' => $rating['average'] ?? null,
            ],
        ]);
    }

    public function outletDetail(Request $request, $id)
    {
        $outlet = BusinessOutlet::findOrFail($id);

        $data = [
            'id' => $outlet->id,
            'owner_id' => $outlet->owner_id,
            'module' => $outlet->module,
            'name' => $outlet->display_name,
            'business_name' => $outlet->business_name,
            'address' => $outlet->full_address,
            'city' => $outlet->city,
            'state' => $outlet->state,
            'country' => $outlet->country,
            'phone' => $outlet->phone,
            'email' => $outlet->email,
            'website' => $outlet->website,
            'logo' => $outlet->logo ? asset('storage/' . $outlet->logo) : null,
            'description' => $outlet->description,
            // Group 1 (E05/P-19): gst_number and the raw settings blob were
            // removed from this public response. They are not listing data.
        ];

        // Add module-specific data
        if ($outlet->module === 'hotel' || $outlet->module === 'resort') {
            // Group 5: the hotel link is business_outlets.hotel_id (hotels
            // has no outlet_id column; the old query threw on every call).
            $hotel = $outlet->hotel_id ? Hotel::find($outlet->hotel_id) : null;

            if ($hotel) {
                $data['hotel_id'] = $hotel->id;
                $data['hotel_name'] = $hotel->name;
                $data['setting'] = $hotel->setting ? [
                    'checkin_time' => $hotel->setting->checkin_time,
                    'checkout_time' => $hotel->setting->checkout_time,
                    'address' => $hotel->setting->hotel_address,
                ] : null;

                // Group 5 (FA-020): rooms_available is real now. With
                // check_in/check_out it counts rooms free for those nights
                // (BookedRoom rows are one per night, check-in..check-out-1);
                // without dates it is the active room count. The old code
                // returned total_room, a column that does not exist.
                [$checkIn, $rangeEnd] = $this->availabilityRange($request);

                $data['room_types'] = RoomType::where('hotel_id', $hotel->id)
                    ->where('status', 1)
                    ->withCount(['rooms as total_rooms' => function ($q) {
                        $q->active();
                    }])
                    ->get()
                    ->map(function ($rt) use ($checkIn, $rangeEnd) {
                        return [
                            'id' => $rt->id,
                            'name' => $rt->name,
                            'fare' => (float) $rt->fare,
                            'adults' => $rt->total_adult,
                            'children' => $rt->total_child,
                            'rooms_available' => $this->availableRooms($rt, $checkIn, $rangeEnd),
                        ];
                    });
            }
        }

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    /**
     * Night range from optional check_in/check_out query params. BookedRoom
     * rows are one per night, check-in..check-out-1, so the check-out day
     * is free. Returns [null, null] when no dates are given.
     */
    private function availabilityRange(Request $request): array
    {
        if (!$request->check_in || !$request->check_out) {
            return [null, null];
        }
        $checkIn = \Carbon\Carbon::parse($request->check_in);
        $rangeEnd = \Carbon\Carbon::parse($request->check_out)->subDay();
        if ($rangeEnd->lt($checkIn)) {
            $rangeEnd = $checkIn->copy();
        }
        return [$checkIn, $rangeEnd];
    }

    /** Active rooms of this type minus rooms booked for the nights in range. */
    private function availableRooms(RoomType $roomType, $checkIn, $rangeEnd): int
    {
        $total = (int) ($roomType->total_rooms ?? 0);
        if (!$checkIn || !$rangeEnd) {
            return $total;
        }
        $booked = \App\Models\BookedRoom::where('room_type_id', $roomType->id)
            ->whereBetween('booked_for', [$checkIn, $rangeEnd])
            ->active()
            ->distinct()
            ->count('room_id');
        return max(0, $total - $booked);
    }

    public function outletRooms(Request $request, $outletId)
    {
        $outlet = BusinessOutlet::findOrFail($outletId);
        // Group 5: the hotel link is business_outlets.hotel_id (hotels has
        // no outlet_id column; the old query threw on every call).
        $hotel = $outlet->hotel_id ? Hotel::find($outlet->hotel_id) : null;

        if (!$hotel) {
            return response()->json(['status' => 'error', 'message' => 'No hotel found for this outlet'], 404);
        }

        [$checkIn, $rangeEnd] = $this->availabilityRange($request);

        // Group 5 (FA-072): room_types has no `fare` column; order by the
        // real per-night rate, daily_price (RoomType::fare is a PHP
        // accessor, not a column).
        $rooms = RoomType::where('hotel_id', $hotel->id)
            ->where('status', 1)
            ->when($request->adults, function ($q, $v) {
                $q->where('total_adult', '>=', (int) $v);
            })
            // Group 5: RoomType has no `bedType` relation (the old
            // with(['images', 'amenities', 'bedType']) threw on every
            // call once the fare ordering stopped throwing first). Bed
            // names live in the `beds` JSON column, e.g. ["King Size Bed"].
            ->with(['images', 'amenities'])
            ->withCount(['rooms as total_rooms' => function ($q) {
                $q->active();
            }])
            ->orderBy('daily_price')
            ->get()
            ->map(function ($room) use ($checkIn, $rangeEnd) {
                return [
                    'id' => $room->id,
                    'name' => $room->name,
                    'fare' => (float) $room->fare,
                    'hourly_price' => $room->hourly_price ? (float) $room->hourly_price : null,
                    'adults' => $room->total_adult,
                    'children' => $room->total_child,
                    'rooms_available' => $this->availableRooms($room, $checkIn, $rangeEnd),
                    'description' => $room->description,
                    'is_featured' => $room->is_featured,
                    'amenities' => $room->amenities->map(function ($a) {
                        return ['id' => $a->id, 'name' => $a->name];
                    }),
                    'images' => $room->images->map(function ($img) {
                        return ['id' => $img->id, 'url' => $img->image ? asset('storage/' . $img->image) : null];
                    }),
                    'bed_type' => is_array($room->beds) && $room->beds ? $room->beds[0] : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => [
                'hotel_id' => $hotel->id,
                'hotel_name' => $hotel->name,
                'rooms' => $rooms,
            ],
        ]);
    }
}
