<header class="premium-nav" id="premiumNav">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Brand -->
            <a class="nav-brand" href="{{ route('home') }}">
                <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" id="navLogo">
            </a>

            <!-- Desktop Nav -->
            <div class="d-none d-lg-flex align-items-center gap-2">
                <a class="nav-link-premium" href="{{ route('home') }}">@lang('Home')</a>
                <div class="dropdown">
                    <a class="nav-link-premium dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @lang('Explore Now')
                    </a>
                    <ul class="dropdown-menu glass-card border-0 shadow-2xl mt-2 p-2" style="background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border-radius: 15px;">
                        <li><a class="dropdown-item rounded-pill px-3 py-2 text-color" href="{{ route('solutions.hotels') }}">@lang('Hotels')</a></li>
                        <li><a class="dropdown-item rounded-pill px-3 py-2 text-color" href="{{ route('solutions.restaurant') }}">@lang('Restaurant')</a></li>
                        <li><a class="dropdown-item rounded-pill px-3 py-2 text-color" href="{{ route('solutions.bar') }}">@lang('Bar')</a></li>
                        <li><a class="dropdown-item rounded-pill px-3 py-2 text-color" href="{{ route('solutions.banquet') }}">@lang('Banquet Hall & Lawn')</a></li>
                        <li><a class="dropdown-item rounded-pill px-3 py-2 text-color" href="{{ route('solutions.resort') }}">@lang('Resort')</a></li>
                    </ul>
                </div>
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
                <button class="nav-toggle d-lg-none" onclick="openMobileNav()" aria-label="Open menu">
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
            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" style="height:44px;">
        </a>
        <button class="nav-toggle" onclick="closeMobileNav()" aria-label="Close menu">
            <i class="las la-times"></i>
        </button>
    </div>
    <nav class="d-flex flex-column gap-2">
        <a class="nav-link-premium" href="{{ route('home') }}">@lang('Home')</a>
        <div class="ms-1 border-start border-secondary ps-3 my-2 d-flex flex-column gap-2">
            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">@lang('Explore Solutions')</small>
            <a class="nav-link-premium py-1" href="{{ route('solutions.hotels') }}">@lang('Hotels')</a>
            <a class="nav-link-premium py-1" href="{{ route('solutions.restaurant') }}">@lang('Restaurant')</a>
            <a class="nav-link-premium py-1" href="{{ route('solutions.bar') }}">@lang('Bar')</a>
            <a class="nav-link-premium py-1" href="{{ route('solutions.banquet') }}">@lang('Banquet Hall & Lawn')</a>
            <a class="nav-link-premium py-1" href="{{ route('solutions.resort') }}">@lang('Resort')</a>
        </div>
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
