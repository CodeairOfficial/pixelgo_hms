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
use App\Models\WebsiteSlider;
use App\Models\WebsiteFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorDiscoveryController extends Controller
{
    public function locations()
    {
        $cities = BusinessOutlet::where('is_active', true)
            ->whereNotNull('city')
            ->select('city', 'state', 'country', DB::raw('COUNT(*) as vendor_count'))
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
            ->select('city', 'state', 'country', DB::raw('COUNT(*) as vendor_count'))
            ->groupBy('city', 'state', 'country')
            ->orderByDesc('vendor_count')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'city' => $item->city,
                    'state' => $item->state,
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
                'rating' => 4.0,
                'review_count' => Testimonial::where('owner_id', $website->owner_id)
                    ->where('is_approved', true)->count(),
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
                'total_reviews' => $website->testimonials->count(),
                'rating' => $website->testimonials->avg('rating') ?: 0,
            ],
        ]);
    }

    public function outletDetail($id)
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
            $hotel = Hotel::where('owner_id', $outlet->owner_id)
                ->where('outlet_id', $outlet->id)
                ->first();

            if ($hotel) {
                $data['hotel_id'] = $hotel->id;
                $data['hotel_name'] = $hotel->name;
                $data['setting'] = $hotel->setting ? [
                    'checkin_time' => $hotel->setting->checkin_time,
                    'checkout_time' => $hotel->setting->checkout_time,
                    'address' => $hotel->setting->hotel_address,
                ] : null;

                $data['room_types'] = RoomType::where('hotel_id', $hotel->id)
                    ->where('status', 1)
                    ->select('id', 'name', 'slug', 'fare', 'total_adult', 'total_child', 'total_room')
                    ->get()
                    ->map(function ($rt) {
                        return [
                            'id' => $rt->id,
                            'name' => $rt->name,
                            'slug' => $rt->slug,
                            'fare' => (float) $rt->fare,
                            'adults' => $rt->total_adult,
                            'children' => $rt->total_child,
                            'rooms_available' => $rt->total_room,
                        ];
                    });
            }
        }

        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function outletRooms(Request $request, $outletId)
    {
        $outlet = BusinessOutlet::findOrFail($outletId);
        $hotel = Hotel::where('owner_id', $outlet->owner_id)
            ->where('outlet_id', $outletId)
            ->first();

        if (!$hotel) {
            return response()->json(['status' => 'error', 'message' => 'No hotel found for this outlet'], 404);
        }

        $rooms = RoomType::where('hotel_id', $hotel->id)
            ->where('status', 1)
            ->when($request->adults, function ($q, $v) {
                $q->where('total_adult', '>=', (int) $v);
            })
            ->with(['images', 'amenities', 'bedType'])
            ->orderBy('fare')
            ->get()
            ->map(function ($room) {
                return [
                    'id' => $room->id,
                    'name' => $room->name,
                    'slug' => $room->slug,
                    'fare' => (float) $room->fare,
                    'hourly_price' => $room->hourly_price ? (float) $room->hourly_price : null,
                    'adults' => $room->total_adult,
                    'children' => $room->total_child,
                    'rooms_available' => $room->total_room,
                    'description' => $room->description,
                    'is_featured' => $room->is_featured,
                    'amenities' => $room->amenities->map(function ($a) {
                        return ['id' => $a->id, 'name' => $a->name];
                    }),
                    'images' => $room->images->map(function ($img) {
                        return ['id' => $img->id, 'url' => $img->image ? asset('storage/' . $img->image) : null];
                    }),
                    'bed_type' => $room->bedType ? $room->bedType->name : null,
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
