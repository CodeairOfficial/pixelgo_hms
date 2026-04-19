<header class="premium-nav" id="premiumNav">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Brand -->
            <a class="nav-brand" href="{{ route('home') }}">
                <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" id="navLogo">
            </a>

            <!-- Desktop Nav -->
            <div class="d-none d-lg-flex align-items-center gap-2">
                <a class="nav-link-premium" href="{{ route('contact') }}">@lang('Contact')</a>
                <a class="nav-link-premium" href="{{ route('reseller.login') }}">@lang('Reseller')</a>
            </div>

            <!-- Actions -->
            <div class="d-flex align-items-center gap-3">
                <!-- Theme Toggle -->
                <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme">
                    <i id="themeIcon" class="las la-moon"></i>
                </button>

                <!-- Register CTA (desktop) -->
                <a class="glow-btn glow-btn-sm d-none d-lg-inline-flex" href="{{ route('vendor.request') }}">
                    <span><i class="las la-plus-circle me-1"></i> @lang('Register Business')</span>
                </a>

                <!-- Mobile Toggle -->
                <button class="nav-toggle" onclick="openMobileNav()" aria-label="Open menu">
                    <i class="las la-bars"></i>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Drawer -->
<div class="mobile-drawer" id="mobileDrawer">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('home') }}">
            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" style="height:32px;">
        </a>
        <button class="nav-toggle" onclick="closeMobileNav()" aria-label="Close menu">
            <i class="las la-times"></i>
        </button>
    </div>
    <nav>
        <a class="nav-link-premium" href="{{ route('home') }}">@lang('Home')</a>
        <a class="nav-link-premium" href="{{ route('contact') }}">@lang('Contact')</a>
        <a class="nav-link-premium" href="{{ route('reseller.login') }}">@lang('Reseller')</a>
    </nav>
    <div class="mt-4">
        <a class="glow-btn w-100 justify-content-center" href="{{ route('vendor.request') }}">
            <span><i class="las la-plus-circle me-1"></i> @lang('Register Business')</span>
        </a>
    </div>
</div>

@push('script')
<script>
    (function() {
        "use strict";
        const nav = document.getElementById('premiumNav');
        window.addEventListener('scroll', function() {
            if (window.scrollY >= 60) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    })();
</script>
@endpush
