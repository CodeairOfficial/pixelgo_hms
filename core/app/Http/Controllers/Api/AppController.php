<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\Frontend;
use App\Models\City;
use App\Models\Country;
use App\Models\Language;
use Illuminate\Support\Facades\Cookie;
use App\Models\Owner;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function generalSetting()
    {
        $notify[] = 'General setting data';

        $generalSetting = $this->sanitizePublicSettings(gs());

        $data = [
            'general_setting' => $generalSetting,
            'social_login_redirect' => route('user.social.login.callback', ''),
        ];
        return responseSuccess('general_setting', $notify, $data);
    }

    /**
     * Strip server-only secrets from the public general-setting payload.
     * Mobile/web clients only need public identifiers (Firebase project config,
     * OAuth client_id). Anything ending in _secret / _key (server-only) is removed.
     */
    private function sanitizePublicSettings($settings)
    {
        // gs() returns an Eloquent model — convert to a mutable array.
        $arr = is_object($settings) ? $settings->toArray() : (array) $settings;

        // 1. Sanitize socialite_credentials: drop client_secret per provider.
        if (!empty($arr['socialite_credentials'])) {
            $creds = $arr['socialite_credentials'];
            if (is_string($creds)) {
                $decoded = json_decode($creds, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $creds = $decoded;
                }
            }
            if (is_object($creds)) {
                $creds = json_decode(json_encode($creds), true);
            }
            if (is_array($creds)) {
                foreach ($creds as $provider => $cfg) {
                    if (is_array($cfg)) {
                        unset(
                            $cfg['client_secret'],
                            $cfg['secret'],
                            $cfg['secret_key'],
                            $cfg['api_secret']
                        );
                        $creds[$provider] = $cfg;
                    }
                }
                $arr['socialite_credentials'] = $creds;
            }
        }

        // 2. Drop any other top-level server-only secret keys.
        $blockedKeys = [
            'firebase_server_key',
            'push_notify_config',
            'sms_config',
            'email_config',
            'mail_config',
            'gateway_credentials',
        ];
        foreach ($blockedKeys as $k) {
            unset($arr[$k]);
        }

        return $arr;
    }

    public function getCountries()
    {
        $countries = Country::active()->orderBy('name')->get();
        $notify[] = 'All countries';

        return responseSuccess('country_data', $notify, [
            'countries' => $countries,
        ]);
    }

    public function getStates()
    {
        $states = \App\Lib\TaxHelper::getStateList();
        $list = [];
        foreach ($states as $code => $name) {
            $list[] = [
                'code' => (string) $code,
                'name' => (string) $name,
            ];
        }
        $notify[] = 'All Indian States and Union Territories';

        return responseSuccess('state_data', $notify, [
            'states' => $list,
        ]);
    }

    public function getLanguage($code = null)
    {
        $languages = Language::get();
        $languageCodes = $languages->pluck('code')->toArray();

        if (($code && !in_array($code, $languageCodes))) {
            $notify[] = 'Invalid code given';
            return responseError('validation_error', $notify);
        }

        if (!$code) {
            $code = Language::where('is_default', Status::YES)->first()?->code ?? 'en';
        }

        $jsonFile = file_get_contents(resource_path('lang/' . $code . '.json'));

        $notify[] = 'Language';

        return responseSuccess('language', $notify, [
            'languages' => $languages,
            'file' => json_decode($jsonFile) ?? [],
            'code' => $code,
            'image_path' => getFilePath('language')
        ]);
    }

    public function policies()
    {
        $policies = getContent('policy_pages.element', orderById: true);
        $notify[] = 'All policies';

        return responseSuccess('policy_data', $notify, [
            'policies' => $policies,
        ]);
    }

    public function policyContent($slug)
    {
        $policy = Frontend::where('slug', $slug)->where('data_keys', 'policy_pages.element')->first();
        if (!$policy) {
            $notify[] = 'Policy not found';
            return responseError('policy_not_found', $notify);
        }
        $seoContents = $policy->seo_content;
        $seoImage = @$seoContents->image ? frontendImage('policy_pages', $seoContents->image, getFileSize('seo'), true) : null;
        $notify[] = 'Policy content';
        return responseSuccess('policy_content', $notify, [
            'policy' => $policy,
            'seo_content' => $seoContents,
            'seo_image' => $seoImage
        ]);
    }


    public function faq()
    {
        $faq = getContent('faq.element', orderById: true);
        $notify[] = 'FAQ';
        return responseSuccess('faq', $notify, ['faq' => $faq]);
    }
    public function cookie()
    {
        $cookie = Frontend::where('data_keys', 'cookie.data')->first();
        $notify[] = 'Cookie policy';
        return responseSuccess('cookie_data', $notify, [
            'cookie' => $cookie
        ]);
    }
    public function cookieAccept()
    {
        Cookie::queue('gdpr_cookie', gs('site_name'), 43200);
        $notify[] = 'Cookie accepted';
        return responseSuccess('cookie_accepted', $notify);
    }


    /**
     * Public listing shape for an Owner in popular/featured hotel responses.
     *
     * Group 1 (P-19/P-27): the old code returned full Owner models, leaking
     * owner email, mobile and full address to unauthenticated callers.
     * Only public listing fields are returned here.
     */
    private function publicHotel(Owner $owner): array
    {
        $setting = $owner->hotelSetting;
        $hotel = [
            'id' => $owner->id,
            'name' => $setting?->name,
            'hotel_address' => $setting?->hotel_address,
            'city_id' => $setting?->city_id,
            'country_id' => $setting?->country_id,
            'image' => $setting?->image,
            'image_url' => $setting?->image_url,
        ];
        if (isset($owner->minimum_fare)) {
            $hotel['minimum_fare'] = $owner->minimum_fare;
        }
        if (isset($owner->total_bookings)) {
            $hotel['total_bookings'] = $owner->total_bookings;
        }
        return $hotel;
    }

    private function presentPublicHotels($owners)
    {
        $map = fn ($owner) => $this->publicHotel($owner);
        if ($owners instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) {
            $owners->setCollection($owners->getCollection()->map($map));
            return $owners;
        }
        if ($owners instanceof \Illuminate\Support\Collection) {
            return $owners->map($map);
        }
        return $owners;
    }

    public function getPopularHotels()
    {
        $owners = Owner::active()->notExpired()->whereHas('hotelSetting')
            ->withCount(['bookings as total_bookings' => function ($query) {
                $query->where('status', Status::BOOKING_ACTIVE)->whereDate('created_at', '>=', Carbon::now()->subDays(gs('popularity_count_from')));
            }])->having('total_bookings', '>', 0)->orderBy('total_bookings')->with('hotelSetting')->withMin(['roomTypes as minimum_fare' => function ($query) {
                $query->active();
            }], 'daily_price')->apiQuery();

        $owners = $this->presentPublicHotels($owners);

        $notify[] = 'Popular hotels';

        return responseSuccess('popular_hotels', $notify, [
            'owners' => $owners
        ]);
    }

    public function popularCities()
    {
        $popularCities = City::active()->popular()->withCount(['hotelSettings as total_hotel' => function ($hotelSetting) {
            $hotelSetting->whereHas('owner', function ($owner) {
                $owner->where('status', Status::USER_ACTIVE)->whereDate('owners.expire_at', '>=', now())->whereHas('roomTypes', function ($roomTypes) {
                    $roomTypes->where('status', Status::ROOM_TYPE_ACTIVE);
                });
            });
        }])->having('total_hotel', '>', 0)->with('country:id,name')->orderBy('total_hotel', 'DESC')->apiQuery();


        $notify[] = 'Popular destination';

        return responseSuccess('popular_destinations', $notify, [
            'popular_cities' => $popularCities
        ]);
    }

    public function searchCities(Request $request)
    {
        $search = $request->keywords;
        $cities = City::active()->select('id', 'name', 'country_id', 'image')->where(function ($city) use ($search) {
            $city->where('name', 'like', "%$search%")
                ->orWhereHas('country', function ($country) use ($search) {
                    $country->where('name', 'like', "%$search%");
                });
        })->withCount(['hotelSettings as total_hotel' => function ($hotelSetting) {
            $hotelSetting->whereHas('owner', function ($owner) {
                $owner->where('status', Status::USER_ACTIVE)->whereDate('owners.expire_at', '>=', now())->whereHas('roomTypes', function ($roomTypes) {
                    $roomTypes->where('status', Status::ROOM_TYPE_ACTIVE);
                });
            });
        }])->with('country:id,name')->orderBy('total_hotel', 'DESC')->apiQuery();

        $notify[] = 'Search destinations';

        return responseSuccess('search_destinations', $notify, [
            'cities' => $cities
        ]);
    }

    public function featuredHotels()
    {
        $featuredHotels = Owner::owner()->active()->notExpired()->featured()->whereHas('hotelSetting')->with('hotelSetting')->apiQuery();
        $featuredHotels = $this->presentPublicHotels($featuredHotels);
        $notify[] = 'Featured hotels';

        return responseSuccess('featured_hotels', $notify, [
            'featured_hotels' => $featuredHotels
        ]);
    }
}
