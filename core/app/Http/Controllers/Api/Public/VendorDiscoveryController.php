<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\BusinessOutlet;
use App\Models\Hotel;
use App\Models\HotelSetting;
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

    /**
     * Resolve the authentic hospitality brand / property title.
     * Guests search by hotel, resort, restaurant, or brand name — NEVER by owner's personal name.
     */
    private function resolveBusinessTitle(VendorWebsite $website): string
    {
        $ownerFullName = $website->owner ? trim($website->owner->fullname) : '';

        // 1. Explicit SEO title on vendor website (if not the personal owner's name)
        if (!empty($website->seo_title) && trim($website->seo_title) !== $ownerFullName) {
            return trim($website->seo_title);
        }

        // 2. Name of the primary or first active business outlet
        $firstOutletName = $website->activeModules
            ->flatMap(function ($mod) {
                return $mod->outlets;
            })
            ->map(function ($outletLink) {
                return optional($outletLink->outlet)->name;
            })
            ->filter()
            ->first();

        if (!empty($firstOutletName)) {
            return trim($firstOutletName);
        }

        // 3. Hotel name configured in HotelSetting
        $hotelName = HotelSetting::where('owner_id', $website->owner_id)
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->value('name');

        if (!empty($hotelName)) {
            return trim($hotelName);
        }

        // 4. Formatted subdomain (e.g., "destiny" -> "Destiny Hotel", "grandindian" -> "Grand Indian")
        if (!empty($website->subdomain)) {
            $formatted = ucwords(str_replace(['-', '_'], ' ', $website->subdomain));
            return str_contains(strtolower($formatted), 'hotel') ? $formatted : $formatted . ' Hotel';
        }

        return 'Hospitality Property';
    }

    public function locations()
    {
        $cities = BusinessOutlet::where('is_active', true)
            ->whereNotNull('city')
            ->where('city', '!=', '')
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

        $existingCityNames = $cities->pluck('city')->map(fn($c) => strtolower($c))->toArray();
        $dbHotelsByCity = \App\Models\HotelSetting::whereNotNull('city_id')
            ->whereHas('city')
            ->with('city')
            ->get()
            ->groupBy(fn($hs) => $hs->city->name);

        foreach ($dbHotelsByCity as $cityName => $settings) {
            if (!in_array(strtolower($cityName), $existingCityNames)) {
                $first = $settings->first();
                $cities->push([
                    'city' => $cityName,
                    'state' => '',
                    'country' => 'India',
                    'label' => $cityName . ', India',
                    'vendor_count' => count($settings),
                    'latitude' => $first->latitude ? (float) $first->latitude : null,
                    'longitude' => $first->longitude ? (float) $first->longitude : null,
                ]);
                $existingCityNames[] = strtolower($cityName);
            }
        }

        return response()->json(['status' => 'success', 'data' => $cities]);
    }

    public function searchCities(Request $request)
    {
        $query = trim($request->get('q', $request->get('input', '')));
        if (strlen($query) < 2) {
            return response()->json(['status' => 'success', 'data' => []]);
        }

        // 1. Search local database (active business outlets with venues)
        $dbCities = BusinessOutlet::where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('city', 'like', "%{$query}%")
                    ->orWhere('state', 'like', "%{$query}%");
            })
            ->select('city', 'state', 'country', DB::raw('COUNT(*) as vendor_count'), DB::raw('AVG(latitude) as latitude'), DB::raw('AVG(longitude) as longitude'))
            ->groupBy('city', 'state', 'country')
            ->orderByDesc('vendor_count')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'city' => $item->city,
                    'name' => $item->city,
                    'state' => $item->state,
                    'country' => $item->country ?? 'India',
                    'label' => $item->city . ($item->state ? ', ' . $item->state : ''),
                    'vendor_count' => (int) $item->vendor_count,
                    'latitude' => $item->latitude !== null ? (float) $item->latitude : null,
                    'longitude' => $item->longitude !== null ? (float) $item->longitude : null,
                    'is_local' => true,
                ];
            })
            ->toArray();

        $matchedNames = array_map(function ($c) {
            return strtolower($c['city']);
        }, $dbCities);

        // Also query core City model so all active cities in database are found
        $coreCities = \App\Models\City::active()
            ->where('name', 'like', "%{$query}%")
            ->limit(5)
            ->get();
        foreach ($coreCities as $cc) {
            if (!in_array(strtolower($cc->name), $matchedNames)) {
                $matchedNames[] = strtolower($cc->name);
                $dbCities[] = [
                    'city' => $cc->name,
                    'name' => $cc->name,
                    'state' => '',
                    'country' => 'India',
                    'label' => $cc->name . ', India',
                    'vendor_count' => 1,
                    'latitude' => $cc->latitude ? (float) $cc->latitude : null,
                    'longitude' => $cc->longitude ? (float) $cc->longitude : null,
                    'is_local' => true,
                ];
            }
        }

        // 2. Query Google Places Autocomplete API if google_maps_api_key is configured
        $apiKey = gs('google_maps_api_key');
        $googleResults = [];

        if ($apiKey) {
            try {
                $googleUrl = 'https://maps.googleapis.com/maps/api/place/autocomplete/json?' . http_build_query([
                    'input' => $query,
                    'types' => '(cities)',
                    'components' => 'country:in',
                    'key' => $apiKey,
                ]);
                $resp = \Illuminate\Support\Facades\Http::timeout(3)->get($googleUrl);
                if ($resp->successful()) {
                    $json = $resp->json();
                    if (!empty($json['predictions'])) {
                        foreach ($json['predictions'] as $pred) {
                            $mainText = $pred['structured_formatting']['main_text'] ?? $pred['description'];
                            $secondaryText = $pred['structured_formatting']['secondary_text'] ?? '';

                            if (in_array(strtolower($mainText), $matchedNames)) {
                                continue;
                            }
                            $matchedNames[] = strtolower($mainText);

                            $parts = array_map('trim', explode(',', $secondaryText));
                            $state = $parts[0] ?? '';
                            $country = end($parts) ?: 'India';

                            $googleResults[] = [
                                'city' => $mainText,
                                'name' => $mainText,
                                'state' => $state,
                                'country' => $country,
                                'label' => $pred['description'],
                                'vendor_count' => 0,
                                'latitude' => null,
                                'longitude' => null,
                                'place_id' => $pred['place_id'] ?? null,
                                'is_local' => false,
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning('Google Places Autocomplete exception: ' . $e->getMessage());
            }
        }

        // 3. Photon (OpenStreetMap) Fallback if Google returns 0 or fails/billing-restricted
        $geoResults = [];
        if (empty($googleResults)) {
            try {
                $photonUrl = 'https://photon.komoot.io/api/?' . http_build_query([
                    'q' => $query,
                    'limit' => 6,
                ]);
                $photonResp = \Illuminate\Support\Facades\Http::timeout(3)
                    ->withHeaders(['User-Agent' => 'PixelGo-HMS/5.1.0'])
                    ->get($photonUrl);

                if ($photonResp->successful()) {
                    $features = $photonResp->json('features') ?? [];
                    foreach ($features as $f) {
                        $props = $f['properties'] ?? [];
                        $name = $props['name'] ?? null;
                        if (!$name || in_array(strtolower($name), $matchedNames)) continue;

                        $matchedNames[] = strtolower($name);
                        $state = $props['state'] ?? '';
                        $country = $props['country'] ?? 'India';
                        $coords = $f['geometry']['coordinates'] ?? [null, null];

                        $geoResults[] = [
                            'city' => $name,
                            'name' => $name,
                            'state' => $state,
                            'country' => $country,
                            'label' => $name . ($state ? ', ' . $state : '') . ', ' . $country,
                            'vendor_count' => 0,
                            'latitude' => isset($coords[1]) ? (float) $coords[1] : null,
                            'longitude' => isset($coords[0]) ? (float) $coords[0] : null,
                            'is_local' => false,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning('Photon fallback error: ' . $e->getMessage());
            }
        }

        // 4. Built-in Indian Cities Directory (Guarantees Indore, Bhopal, etc. are ALWAYS found)
        $directoryMatches = [];
        $indianCities = [
            ['city' => 'Indore', 'state' => 'Madhya Pradesh', 'lat' => 22.7196, 'lng' => 75.8577],
            ['city' => 'Bhopal', 'state' => 'Madhya Pradesh', 'lat' => 23.2599, 'lng' => 77.4126],
            ['city' => 'Ujjain', 'state' => 'Madhya Pradesh', 'lat' => 23.1765, 'lng' => 75.7885],
            ['city' => 'Jabalpur', 'state' => 'Madhya Pradesh', 'lat' => 23.1815, 'lng' => 79.9864],
            ['city' => 'Gwalior', 'state' => 'Madhya Pradesh', 'lat' => 26.2183, 'lng' => 78.1828],
            ['city' => 'Mumbai', 'state' => 'Maharashtra', 'lat' => 19.0760, 'lng' => 72.8777],
            ['city' => 'Pune', 'state' => 'Maharashtra', 'lat' => 18.5204, 'lng' => 73.8567],
            ['city' => 'Nagpur', 'state' => 'Maharashtra', 'lat' => 21.1458, 'lng' => 79.0882],
            ['city' => 'Nashik', 'state' => 'Maharashtra', 'lat' => 19.9975, 'lng' => 73.7898],
            ['city' => 'Delhi', 'state' => 'Delhi', 'lat' => 28.7041, 'lng' => 77.1025],
            ['city' => 'New Delhi', 'state' => 'Delhi', 'lat' => 28.6139, 'lng' => 77.2090],
            ['city' => 'Bengaluru', 'state' => 'Karnataka', 'lat' => 12.9716, 'lng' => 77.5946],
            ['city' => 'Hyderabad', 'state' => 'Telangana', 'lat' => 17.3850, 'lng' => 78.4867],
            ['city' => 'Ahmedabad', 'state' => 'Gujarat', 'lat' => 23.0225, 'lng' => 72.5714],
            ['city' => 'Surat', 'state' => 'Gujarat', 'lat' => 21.1702, 'lng' => 72.8311],
            ['city' => 'Chennai', 'state' => 'Tamil Nadu', 'lat' => 13.0827, 'lng' => 80.2707],
            ['city' => 'Kolkata', 'state' => 'West Bengal', 'lat' => 22.5726, 'lng' => 88.3639],
            ['city' => 'Jaipur', 'state' => 'Rajasthan', 'lat' => 26.9124, 'lng' => 75.7873],
            ['city' => 'Udaipur', 'state' => 'Rajasthan', 'lat' => 24.5854, 'lng' => 73.7125],
            ['city' => 'Lucknow', 'state' => 'Uttar Pradesh', 'lat' => 26.8467, 'lng' => 80.9462],
            ['city' => 'Kanpur', 'state' => 'Uttar Pradesh', 'lat' => 26.4499, 'lng' => 80.3319],
            ['city' => 'Varanasi', 'state' => 'Uttar Pradesh', 'lat' => 25.3176, 'lng' => 82.9739],
            ['city' => 'Agra', 'state' => 'Uttar Pradesh', 'lat' => 27.1767, 'lng' => 78.0081],
            ['city' => 'Chandigarh', 'state' => 'Chandigarh', 'lat' => 30.7333, 'lng' => 76.7794],
            ['city' => 'Goa', 'state' => 'Goa', 'lat' => 15.2993, 'lng' => 74.1240],
            ['city' => 'Kochi', 'state' => 'Kerala', 'lat' => 9.9312, 'lng' => 76.2673],
            ['city' => 'Patna', 'state' => 'Bihar', 'lat' => 25.5941, 'lng' => 85.1376],
        ];

        $qLower = strtolower($query);
        foreach ($indianCities as $c) {
            if (str_contains(strtolower($c['city']), $qLower) || str_contains(strtolower($c['state']), $qLower)) {
                if (!in_array(strtolower($c['city']), $matchedNames)) {
                    $matchedNames[] = strtolower($c['city']);
                    $directoryMatches[] = [
                        'city' => $c['city'],
                        'name' => $c['city'],
                        'state' => $c['state'],
                        'country' => 'India',
                        'label' => $c['city'] . ', ' . $c['state'] . ', India',
                        'vendor_count' => 0,
                        'latitude' => $c['lat'],
                        'longitude' => $c['lng'],
                        'is_local' => false,
                    ];
                }
            }
        }

        $combined = array_merge($dbCities, $googleResults, $geoResults, $directoryMatches);
        return response()->json(['status' => 'success', 'data' => $combined]);
    }

    public function reverseGeocode(Request $request)
    {
        $lat = $request->get('lat');
        $lng = $request->get('lng');

        if (!$lat || !$lng) {
            return response()->json(['status' => 'error', 'message' => 'Coordinates lat & lng are required'], 422);
        }

        $apiKey = gs('google_maps_api_key');
        $resolved = null;

        // 1. Google Reverse Geocode
        if ($apiKey) {
            try {
                $geoUrl = 'https://maps.googleapis.com/maps/api/geocode/json?' . http_build_query([
                    'latlng' => "{$lat},{$lng}",
                    'key' => $apiKey,
                ]);
                $resp = \Illuminate\Support\Facades\Http::timeout(3)->get($geoUrl);
                if ($resp->successful()) {
                    $json = $resp->json();
                    if (!empty($json['results'])) {
                        $result = $json['results'][0];
                        $city = null;
                        $state = null;
                        $country = null;

                        foreach ($result['address_components'] as $component) {
                            $types = $component['types'];
                            if (in_array('locality', $types)) {
                                $city = $component['long_name'];
                            } elseif (!$city && in_array('administrative_area_level_2', $types)) {
                                $city = $component['long_name'];
                            } elseif (!$city && in_array('sublocality', $types)) {
                                $city = $component['long_name'];
                            }

                            if (in_array('administrative_area_level_1', $types)) {
                                $state = $component['long_name'];
                            }
                            if (in_array('country', $types)) {
                                $country = $component['long_name'];
                            }
                        }

                        if ($city) {
                            $resolved = [
                                'city' => $city,
                                'name' => $city,
                                'state' => $state ?? '',
                                'country' => $country ?? 'India',
                                'formatted_address' => $result['formatted_address'] ?? $city,
                                'latitude' => (float) $lat,
                                'longitude' => (float) $lng,
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning('Google Reverse Geocode error: ' . $e->getMessage());
            }
        }

        // 2. OpenStreetMap Nominatim Fallback (Free, Global, Highly accurate)
        if (!$resolved) {
            try {
                $nomUrl = "https://nominatim.openstreetmap.org/reverse?lat={$lat}&lon={$lng}&format=json";
                $nomResp = \Illuminate\Support\Facades\Http::timeout(4)
                    ->withHeaders(['User-Agent' => 'PixelGo-HMS/5.1.0 (contact@pixelgo.live)'])
                    ->get($nomUrl);

                if ($nomResp->successful()) {
                    $nomData = $nomResp->json();
                    $addr = $nomData['address'] ?? [];
                    $city = $addr['city'] ?? $addr['town'] ?? $addr['city_district'] ?? $addr['county'] ?? $addr['state_district'] ?? null;
                    $state = $addr['state'] ?? '';
                    $country = $addr['country'] ?? 'India';

                    if ($city) {
                        $resolved = [
                            'city' => $city,
                            'name' => $city,
                            'state' => $state,
                            'country' => $country,
                            'formatted_address' => $nomData['display_name'] ?? ($city . ', ' . $state),
                            'latitude' => (float) $lat,
                            'longitude' => (float) $lng,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning('Nominatim Reverse Geocode error: ' . $e->getMessage());
            }
        }

        // 3. Database nearest outlet fallback if geocoding did not resolve
        if (!$resolved) {
            $nearest = BusinessOutlet::where('is_active', true)
                ->whereNotNull('city')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->select('city', 'state', 'country', 'latitude', 'longitude')
                ->get()
                ->map(function ($item) use ($lat, $lng) {
                    $dist = sqrt(pow($item->latitude - $lat, 2) + pow($item->longitude - $lng, 2));
                    $item->distance = $dist;
                    return $item;
                })
                ->sortBy('distance')
                ->first();

            if ($nearest) {
                $resolved = [
                    'city' => $nearest->city,
                    'name' => $nearest->city,
                    'state' => $nearest->state ?? '',
                    'country' => $nearest->country ?? 'India',
                    'formatted_address' => $nearest->city . ($nearest->state ? ', ' . $nearest->state : ''),
                    'latitude' => (float) $nearest->latitude,
                    'longitude' => (float) $nearest->longitude,
                ];
            }
        }

        if ($resolved) {
            return response()->json(['status' => 'success', 'data' => $resolved]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Unable to determine city for given coordinates',
        ], 404);
    }

    public function vendors(Request $request)
    {
        $perPage = min((int) $request->get('per_page', 20), 50);

        $query = VendorWebsite::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('is_domain_verified', true)
                  ->orWhere('domain_type', 'subdomain');
            })
            // A vendor in customer discovery MUST have at least 1 real outlet
            ->whereHas('activeModules.outlets.outlet')
            ->with([
                'owner' => function ($q) {
                    $q->select('id', 'firstname', 'lastname', 'username', 'email');
                },
                'activeModules.outlets.outlet',
                'template',
            ]);

        if ($request->city) {
            $cityTrimmed = trim($request->city);
            $query->where(function ($q) use ($cityTrimmed) {
                $q->whereHas('activeModules.outlets.outlet', function ($oq) use ($cityTrimmed) {
                    $oq->where('city', 'like', "%{$cityTrimmed}%")
                      ->orWhere('state', 'like', "%{$cityTrimmed}%")
                      ->orWhere('address', 'like', "%{$cityTrimmed}%");
                })->orWhereHas('activeModules.outlets.outlet.hotel.setting', function ($hq) use ($cityTrimmed) {
                    $hq->where('hotel_address', 'like', "%{$cityTrimmed}%")
                      ->orWhere('name', 'like', "%{$cityTrimmed}%")
                      ->orWhereHas('city', function ($cq) use ($cityTrimmed) {
                          $cq->where('name', 'like', "%{$cityTrimmed}%");
                      });
                });
            });
        }

        if ($request->module) {
            $moduleName = $request->module;
            $query->whereHas('activeModules', function ($mq) use ($moduleName) {
                $mq->where('module', $moduleName)
                  ->whereHas('outlets.outlet');
            });
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('seo_title', 'like', "%{$search}%")
                  ->orWhere('subdomain', 'like', "%{$search}%")
                  ->orWhereHas('activeModules.outlets.outlet', function ($oq) use ($search) {
                      $oq->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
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
            $businessTitle = $this->resolveBusinessTitle($website);

            return [
                'id' => $website->id,
                'owner_name' => $website->owner ? $website->owner->fullname : '',
                'slug' => $website->subdomain,
                'logo' => $website->logo_image ? asset('storage/' . $website->logo_image) : null,
                'title' => $businessTitle,
                'hotel_name' => $businessTitle,
                'business_name' => $businessTitle,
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

        // Determine vendor hero banner image
        $vendorCover = null;
        $firstSlider = $website->sliders->first();
        if ($firstSlider && $firstSlider->images && $firstSlider->images->isNotEmpty()) {
            $imgName = $firstSlider->images->first()->image;
            $vendorCover = $imgName ? asset('storage/' . $imgName) : null;
        }
        if (!$vendorCover) {
            $firstHeroMod = $website->activeModules->whereNotNull('hero_image')->first();
            if ($firstHeroMod) {
                $vendorCover = asset('storage/' . $firstHeroMod->hero_image);
            }
        }
        if (!$vendorCover) {
            $hs = HotelSetting::where('owner_id', $website->owner_id)->whereNotNull('image')->first();
            if ($hs && $hs->image) {
                $vendorCover = asset('assets/images/hotel/image/' . $hs->image);
            } elseif ($hs && $hs->image_url) {
                $vendorCover = $hs->image_url;
            }
        }

        $modules = $website->activeModules->map(function ($mod) use ($vendorCover) {
            $outlets = $mod->outlets->map(function ($outletLink) use ($vendorCover) {
                $outlet = $outletLink->outlet;
                if (!$outlet) return null;

                $outletImg = null;
                if (!empty($outlet->settings['image'])) {
                    $outletImg = str_starts_with($outlet->settings['image'], 'http')
                        ? $outlet->settings['image']
                        : asset('storage/' . $outlet->settings['image']);
                }
                if (!$outletImg && $outlet->hotel_id) {
                    $hs = HotelSetting::where('hotel_id', $outlet->hotel_id)->first();
                    if ($hs && $hs->image) {
                        $outletImg = asset('assets/images/hotel/image/' . $hs->image);
                    } elseif ($hs && $hs->image_url) {
                        $outletImg = $hs->image_url;
                    }
                }
                if (!$outletImg && $outlet->logo) {
                    $outletImg = str_starts_with($outlet->logo, 'http')
                        ? $outlet->logo
                        : (file_exists(public_path('assets/images/hotel/image/' . $outlet->logo))
                            ? asset('assets/images/hotel/image/' . $outlet->logo)
                            : asset('storage/' . $outlet->logo));
                }
                if (!$outletImg) {
                    $outletImg = $vendorCover;
                }

                return [
                    'id' => $outlet->id,
                    'name' => $outlet->display_name,
                    'module' => $outlet->module,
                    'address' => $outlet->full_address,
                    'city' => $outlet->city,
                    'phone' => $outlet->phone,
                    'email' => $outlet->email,
                    'is_primary' => $outletLink->is_primary,
                    'image' => $outletImg,
                    'cover' => $outletImg,
                    'banner' => $outletImg,
                    'photo' => $outletImg,
                    'logo' => $outlet->logo ? asset('storage/' . $outlet->logo) : $outletImg,
                ];
            })->filter()->values();

            return [
                'module' => $mod->module,
                'label' => $mod->label,
                'slug' => $mod->section_slug,
                'description' => $mod->section_description,
                'hero_image' => $mod->hero_image ? asset('storage/' . $mod->hero_image) : $vendorCover,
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

        // Resolve vendor primary contact and address
        $primaryHotelSetting = HotelSetting::where('owner_id', $website->owner_id)->first();
        $primaryOutlet = BusinessOutlet::where('owner_id', $website->owner_id)->where('is_default', 1)->first()
            ?: BusinessOutlet::where('owner_id', $website->owner_id)->first();

        $address = $primaryHotelSetting?->hotel_address ?: ($primaryOutlet?->full_address ?: ($website->owner?->address ?? ''));
        $phone = $website->owner?->mobile ?: ($primaryHotelSetting?->phone ?: ($primaryOutlet?->phone ?? ''));
        $email = $website->owner?->email ?: ($primaryHotelSetting?->email ?: ($primaryOutlet?->email ?? ''));
        $city = $primaryHotelSetting?->city?->name ?: ($primaryOutlet?->city ?? '');
        $description = $website->seo_description ?: ($primaryHotelSetting?->description ?: ($primaryOutlet?->description ?? ''));

        $businessTitle = $this->resolveBusinessTitle($website);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $website->id,
                'owner_name' => $website->owner ? $website->owner->fullname : '',
                'slug' => $website->subdomain,
                'logo' => $website->logo_image ? asset('storage/' . $website->logo_image) : null,
                'cover' => $vendorCover,
                'banner' => $vendorCover,
                'image' => $vendorCover,
                'title' => $businessTitle,
                'hotel_name' => $businessTitle,
                'business_name' => $businessTitle,
                'description' => $description,
                'address' => $address,
                'phone' => $phone,
                'email' => $email,
                'city' => $city,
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
        $hotel = $outlet->hotel_id ? Hotel::find($outlet->hotel_id) : ($outlet->property_id ? Hotel::find($outlet->property_id) : null);
        $hotelSetting = $hotel?->setting;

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

        $data = [
            'id' => $outlet->id,
            'owner_id' => $outlet->owner_id,
            'module' => $outlet->module,
            'name' => $hotelSetting?->name ?: ($outlet->business_name ?: ($hotel?->name ?: $outlet->display_name)),
            'business_name' => $hotelSetting?->name ?: ($outlet->business_name ?: $outlet->name),
            'address' => $outlet->address ?: ($hotelSetting?->hotel_address ?? $outlet->full_address),
            'city' => $outlet->city ?: ($hotel?->city?->name ?? ($hotelSetting?->city_id ? \App\Models\City::find($hotelSetting->city_id)?->name : '')),
            'state' => $outlet->state,
            'country' => $outlet->country,
            'phone' => $outlet->phone ?: ($hotelSetting?->owner?->mobile ?? ''),
            'email' => $outlet->email ?: ($hotelSetting?->owner?->email ?? ''),
            'website' => $outlet->website,
            'logo' => $logoUrl,
            'description' => $outlet->description ?: ($hotelSetting?->description ?? ''),
        ];

        // Add module-specific data
        if ($outlet->module === 'hotel' || $outlet->module === 'resort') {
            if ($hotel) {
                $data['hotel_id'] = $hotel->id;
                $data['hotel_name'] = $hotelSetting?->name ?: $hotel->name;
                $data['setting'] = $hotelSetting ? [
                    'checkin_time' => $hotelSetting->checkin_time,
                    'checkout_time' => $hotelSetting->checkout_time,
                    'address' => $hotelSetting->hotel_address,
                ] : null;

                [$checkIn, $rangeEnd] = $this->availabilityRange($request);

                $rawRoomTypes = RoomType::where(function ($q) use ($hotel, $outlet) {
                        $q->where('hotel_id', $hotel->id)
                          ->orWhere('outlet_id', $outlet->id)
                          ->orWhere('owner_id', $hotel->owner_id);
                    })
                    ->where('status', 1)
                    ->with(['images', 'amenities', 'facilities'])
                    ->withCount(['rooms as total_rooms' => function ($q) {
                        $q->active();
                    }])
                    ->get();

                $data['room_types'] = $rawRoomTypes->map(function ($rt) use ($checkIn, $rangeEnd, $logoUrl) {
                    $firstImg = $rt->images->first();
                    $firstImgUrl = $firstImg && $firstImg->image ? getImage(getFilePath('roomTypeImage') . '/' . $firstImg->image) : $logoUrl;

                    return [
                        'id' => $rt->id,
                        'name' => $rt->name,
                        'fare' => (float) $rt->fare,
                        'hourly_price' => $rt->hourly_price ? (float) $rt->hourly_price : null,
                        'adults' => $rt->total_adult,
                        'children' => $rt->total_child,
                        'rooms_available' => $this->availableRooms($rt, $checkIn, $rangeEnd),
                        'description' => $rt->description,
                        'image' => $firstImgUrl,
                        'photo' => $firstImgUrl,
                        'amenities' => $rt->amenities->map(function ($a) {
                            return ['id' => $a->id, 'name' => $a->name ?: ($a->title ?? '')];
                        })->values(),
                        'facilities' => $rt->facilities->map(function ($f) {
                            return ['id' => $f->id, 'name' => $f->name];
                        })->values(),
                        'images' => $rt->images->map(function ($img) {
                            return [
                                'id' => $img->id,
                                'url' => $img->image ? getImage(getFilePath('roomTypeImage') . '/' . $img->image) : null,
                            ];
                        })->values(),
                        'bed_type' => is_array($rt->beds) && $rt->beds ? $rt->beds[0] : null,
                    ];
                });

                // Property-level unique amenities & facilities
                $hotelAmenities = $rawRoomTypes->pluck('amenities')->flatten()->unique('id')->map(function ($a) {
                    return ['id' => $a->id, 'name' => $a->name ?: ($a->title ?? '')];
                })->values();

                if ($hotelAmenities->isEmpty()) {
                    $hotelAmenities = \App\Models\Amenity::take(8)->get()->map(function ($a) {
                        return ['id' => $a->id, 'name' => $a->name ?: ($a->title ?? '')];
                    })->values();
                }

                $hotelFacilities = $rawRoomTypes->pluck('facilities')->flatten()->unique('id')->map(function ($f) {
                    return ['id' => $f->id, 'name' => $f->name];
                })->values();

                if ($hotelFacilities->isEmpty()) {
                    $hotelFacilities = \App\Models\Facility::take(8)->get()->map(function ($f) {
                        return ['id' => $f->id, 'name' => $f->name];
                    })->values();
                }

                $data['amenities'] = $hotelAmenities;
                $data['facilities'] = $hotelFacilities;
            }
        }

        // Active Extra / Premium Services for this property owner
        $extraServices = \App\Models\ExtraService::where('owner_id', $outlet->owner_id)
            ->active()
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'cost' => (float) $s->cost,
                ];
            })
            ->values();

        $data['extra_services'] = $extraServices;
        $data['premium_services'] = $extraServices;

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
        $hotel = $outlet->hotel_id ? Hotel::find($outlet->hotel_id) : ($outlet->property_id ? Hotel::find($outlet->property_id) : null);

        if (!$hotel) {
            return response()->json(['status' => 'error', 'message' => 'No hotel found for this outlet'], 404);
        }

        [$checkIn, $rangeEnd] = $this->availabilityRange($request);

        $rooms = RoomType::where(function ($q) use ($hotel, $outlet) {
                $q->where('hotel_id', $hotel->id)
                  ->orWhere('outlet_id', $outlet->id)
                  ->orWhere('owner_id', $hotel->owner_id);
            })
            ->where('status', 1)
            ->when($request->adults, function ($q, $v) {
                $q->where('total_adult', '>=', (int) $v);
            })
            ->with(['images', 'amenities', 'facilities'])
            ->withCount(['rooms as total_rooms' => function ($q) {
                $q->active();
            }])
            ->orderBy('daily_price')
            ->get()
            ->map(function ($room) use ($checkIn, $rangeEnd) {
                $firstImg = $room->images->first();
                $firstImgUrl = $firstImg && $firstImg->image ? getImage(getFilePath('roomTypeImage') . '/' . $firstImg->image) : null;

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
                    'image' => $firstImgUrl,
                    'photo' => $firstImgUrl,
                    'amenities' => $room->amenities->map(function ($a) {
                        return ['id' => $a->id, 'name' => $a->name ?: ($a->title ?? '')];
                    })->values(),
                    'facilities' => $room->facilities->map(function ($f) {
                        return ['id' => $f->id, 'name' => $f->name];
                    })->values(),
                    'images' => $room->images->map(function ($img) {
                        return [
                            'id' => $img->id,
                            'url' => $img->image ? getImage(getFilePath('roomTypeImage') . '/' . $img->image) : null,
                        ];
                    })->values(),
                    'bed_type' => is_array($room->beds) && $room->beds ? $room->beds[0] : null,
                ];
            });

        $extraServices = \App\Models\ExtraService::where('owner_id', $outlet->owner_id)
            ->active()
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'cost' => (float) $s->cost,
                ];
            })
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => [
                'hotel_id' => $hotel->id,
                'hotel_name' => $hotel->setting?->name ?: $hotel->name,
                'rooms' => $rooms,
                'extra_services' => $extraServices,
                'premium_services' => $extraServices,
            ],
        ]);
    }
}
