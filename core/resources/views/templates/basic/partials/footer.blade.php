@php
    $policyPages = getContent('policy_pages.element', false, null, true);
    $socialElements = getContent('social_icon.element', orderById: true);

    $footerContent = getContent('premium_footer.content', true);
    $footerLinks = getContent('premium_footer.element', false, null, true);

    $footerLogo = siteLogo();
    if (@$footerContent->data_values->logo) {
        $footerLogo = getImage('assets/images/frontend/premium_footer/' . @$footerContent->data_values->logo, '180x50');
    }

    $brandDesc = __(@$footerContent->data_values->brand_desc ?? "India's unified Hospitality Operating System. Built to run Hotels, Restaurants, Bars, Resorts, and Banquets from one platform.");
    $productTitle = __(@$footerContent->data_values->product_title ?? 'Product');
    $companyTitle = __(@$footerContent->data_values->company_title ?? 'Company');
    $getStartedTitle = __(@$footerContent->data_values->get_started_title ?? 'Get Started');
    $bottomCopy = __(@$footerContent->data_values->bottom_copy ?? ('© ' . date('Y') . ' ' . gs('site_name') . '. All rights reserved.'));
    $madeText = __(@$footerContent->data_values->made_text ?? 'Built in India');

    $groups = [
        'product' => [],
        'company' => [],
        'get_started' => [],
    ];
    foreach ($footerLinks as $lnk) {
        $group = (string) (@$lnk->data_values->group ?? '');
        $label = trim((string) @$lnk->data_values->label);
        $url = trim((string) @$lnk->data_values->url);
        if ($label === '' || $url === '' || !isset($groups[$group])) {
            continue;
        }
        $groups[$group][] = ['label' => $label, 'url' => $url];
    }

    if (!count($groups['product']) && !count($groups['company']) && !count($groups['get_started'])) {
        $groups['product'] = [
            ['label' => 'Hotel Management', 'url' => route('marketing.show', 'hotel-management')],
            ['label' => 'Restaurant POS', 'url' => route('marketing.show', 'restaurant-pos')],
            ['label' => 'Bar System', 'url' => route('marketing.show', 'bar-system')],
            ['label' => 'Banquet & Events', 'url' => route('marketing.show', 'banquet-events')],
            ['label' => 'Resort Management', 'url' => route('marketing.show', 'resort-management')],
            ['label' => 'Mobile App', 'url' => route('marketing.show', 'mobile-app')],
            ['label' => 'Analytics Dashboard', 'url' => route('marketing.show', 'analytics-dashboard')],
        ];
        $groups['company'] = [
            ['label' => 'About PixelGo', 'url' => route('marketing.show', 'about')],
            ['label' => 'Our Mission', 'url' => route('marketing.show', 'mission')],
            ['label' => 'Careers', 'url' => route('marketing.show', 'careers')],
            ['label' => 'Partner Program', 'url' => route('marketing.show', 'partner-program')],
            ['label' => 'Contact', 'url' => route('contact')],
            ['label' => 'Support Center', 'url' => route('marketing.show', 'support-center')],
        ];
        $groups['get_started'] = [
            ['label' => 'Register Your Business', 'url' => route('vendor.request')],
            ['label' => 'Business Login', 'url' => route('owner.login')],
            ['label' => 'Reseller Register', 'url' => route('reseller.register')],
            ['label' => 'Reseller Login', 'url' => route('reseller.login')],
            ['label' => 'Contact', 'url' => route('contact')],
        ];
    }
@endphp

<footer id="footer" class="pg-footer">
    <div class="footer-top">
        <div class="f-brand">
            <a href="{{ route('home') }}" class="f-logo">
                <img src="{{ $footerLogo }}" alt="{{ gs('site_name') }}" class="f-logo-icon">
            </a>
            <p class="f-brand-desc">{{ $brandDesc }}</p>
            <div class="f-socials">
                @foreach ($socialElements as $socialElement)
                    <a class="f-social" href="{{ @$socialElement->data_values->url }}" target="_blank" rel="noopener">
                        @php echo $socialElement->data_values->social_icon @endphp
                    </a>
                @endforeach
            </div>
        </div>

        <div>
            <div class="f-col-title">{{ $productTitle }}</div>
            <ul class="f-links">
                @foreach ($groups['product'] as $lnk)
                    <li><a href="{{ $lnk['url'] }}">{{ __($lnk['label']) }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <div class="f-col-title">{{ $companyTitle }}</div>
            <ul class="f-links">
                @foreach ($groups['company'] as $lnk)
                    <li><a href="{{ $lnk['url'] }}">{{ __($lnk['label']) }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <div class="f-col-title">{{ $getStartedTitle }}</div>
            <ul class="f-links">
                @foreach ($groups['get_started'] as $lnk)
                    <li><a href="{{ $lnk['url'] }}">{{ __($lnk['label']) }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="fb-copy">{{ $bottomCopy }}</div>
        <div class="fb-links">
            @foreach ($policyPages as $policy)
                <a href="{{ route('policy.pages', $policy->slug) }}">{{ __($policy->data_values->title) }}</a>
            @endforeach
            <a href="{{ route('cookie.policy') }}">Cookie Policy</a>
        </div>
        <div class="fb-made">{{ $madeText }} <span>♥</span> for India</div>
    </div>
</footer>
