@php
    $html = null;
    $paths = [
        base_path('pixelgo-hms-premium.html'),
        base_path('../pixelgo-hms-premium.html'),
        public_path('pixelgo-hms-premium.html'),
    ];
    foreach ($paths as $p) {
        if (is_file($p)) {
            $html = file_get_contents($p);
            break;
        }
    }
    if (!is_string($html) || $html === '') {
        $html = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'
            . e(gs('site_name')) . '</title></head><body style="font-family:Arial,sans-serif;padding:24px;">Landing template file not found.</body></html>';
    }

    $policyPages = getContent('policy_pages.element', false, null, true);
    $policyLinks = '';
    foreach ($policyPages as $policy) {
        $policyLinks .= '<a href="' . route('policy.pages', $policy->slug) . '">' . e(__($policy->data_values->title)) . '</a>';
    }
    $policyLinks .= '<a href="' . route('cookie.policy') . '">Cookie Policy</a>';

    $marketingUrl = function (string $key, string $fallbackPath) {
        if (\Illuminate\Support\Facades\Route::has('marketing.show')) {
            return route('marketing.show', $key);
        }
        return url($fallbackPath);
    };
    $replacements = [
        '__SITE_LOGO__' => e(siteLogo()),
        '__SITE_NAME__' => e(gs('site_name')),
        '__URL_HOME__' => e(route('home')),
        '__URL_OWNER_LOGIN__' => e(route('owner.login')),
        '__URL_RESELLER_LOGIN__' => e(route('reseller.login')),
        '__URL_GUEST_LOGIN__' => e(route('guest.login')),
        '__URL_VENDOR_REQUEST__' => e(route('vendor.request')),
        '__URL_RESELLER_REGISTER__' => e(route('reseller.register')),
        '__URL_HOTEL_MANAGEMENT__' => e($marketingUrl('hotel-management', '/hotel-management')),
        '__URL_RESTAURANT_POS__' => e($marketingUrl('restaurant-pos', '/restaurant-pos')),
        '__URL_BAR_SYSTEM__' => e($marketingUrl('bar-system', '/bar-system')),
        '__URL_BANQUET_EVENTS__' => e($marketingUrl('banquet-events', '/banquet-events')),
        '__URL_RESORT_MANAGEMENT__' => e($marketingUrl('resort-management', '/resort-management')),
        '__URL_MOBILE_APP__' => e($marketingUrl('mobile-app', '/mobile-app')),
        '__URL_ANALYTICS_DASHBOARD__' => e($marketingUrl('analytics-dashboard', '/analytics-dashboard')),
        '__URL_ABOUT__' => e($marketingUrl('about', '/about')),
        '__URL_MISSION__' => e($marketingUrl('mission', '/mission')),
        '__URL_CAREERS__' => e($marketingUrl('careers', '/careers')),
        '__URL_PARTNER_PROGRAM__' => e($marketingUrl('partner-program', '/partner-program')),
        '__URL_CONTACT__' => e(route('contact')),
        '__URL_SUPPORT_CENTER__' => e($marketingUrl('support-center', '/support-center')),
        '__CURRENT_YEAR__' => date('Y'),
        '__POLICY_LINKS__' => $policyLinks,
    ];

    $html = str_replace(array_keys($replacements), array_values($replacements), $html);

    echo $html;
@endphp
