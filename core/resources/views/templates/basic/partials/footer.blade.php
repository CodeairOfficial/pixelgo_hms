@php
    $policyPages = getContent('policy_pages.element', false, null, true);
    $socialElements = getContent('social_icon.element', orderById: true);
@endphp

<footer id="footer" class="pg-footer">
    <div class="footer-top">
        <div class="f-brand">
            <a href="{{ route('home') }}" class="f-logo">
                <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="f-logo-icon">
            </a>
            <p class="f-brand-desc">
                India's unified Hospitality Operating System. Built to run Hotels, Restaurants, Bars, Resorts, and Banquets from one platform.
            </p>
            <div class="f-socials">
                @foreach ($socialElements as $socialElement)
                    <a class="f-social" href="{{ @$socialElement->data_values->url }}" target="_blank" rel="noopener">
                        @php echo $socialElement->data_values->social_icon @endphp
                    </a>
                @endforeach
            </div>
        </div>

        <div>
            <div class="f-col-title">Product</div>
            <ul class="f-links">
                <li><a href="{{ route('marketing.show', 'hotel-management') }}">Hotel Management</a></li>
                <li><a href="{{ route('marketing.show', 'restaurant-pos') }}">Restaurant POS</a></li>
                <li><a href="{{ route('marketing.show', 'bar-system') }}">Bar System</a></li>
                <li><a href="{{ route('marketing.show', 'banquet-events') }}">Banquet & Events</a></li>
                <li><a href="{{ route('marketing.show', 'resort-management') }}">Resort Management</a></li>
                <li><a href="{{ route('marketing.show', 'mobile-app') }}">Mobile App</a></li>
                <li><a href="{{ route('marketing.show', 'analytics-dashboard') }}">Analytics Dashboard</a></li>
            </ul>
        </div>

        <div>
            <div class="f-col-title">Company</div>
            <ul class="f-links">
                <li><a href="{{ route('marketing.show', 'about') }}">About PixelGo</a></li>
                <li><a href="{{ route('marketing.show', 'mission') }}">Our Mission</a></li>
                <li><a href="{{ route('marketing.show', 'careers') }}">Careers</a></li>
                <li><a href="{{ route('marketing.show', 'partner-program') }}">Partner Program</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
                <li><a href="{{ route('marketing.show', 'support-center') }}">Support Center</a></li>
            </ul>
        </div>

        <div>
            <div class="f-col-title">Get Started</div>
            <ul class="f-links">
                <li><a href="{{ route('vendor.request') }}">Register Your Business</a></li>
                <li><a href="{{ route('owner.login') }}">Business Login</a></li>
                <li><a href="{{ route('reseller.register') }}">Reseller Register</a></li>
                <li><a href="{{ route('reseller.login') }}">Reseller Login</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="fb-copy">© {{ date('Y') }} {{ gs('site_name') }}. All rights reserved.</div>
        <div class="fb-links">
            @foreach ($policyPages as $policy)
                <a href="{{ route('policy.pages', $policy->slug) }}">{{ __($policy->data_values->title) }}</a>
            @endforeach
            <a href="{{ route('cookie.policy') }}">Cookie Policy</a>
        </div>
        <div class="fb-made">Built in India <span>♥</span> for India</div>
    </div>
</footer>
