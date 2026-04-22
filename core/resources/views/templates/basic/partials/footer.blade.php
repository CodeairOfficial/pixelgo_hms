@php
    $policyPages = getContent('policy_pages.element', false, null, true);
    $socialElements = getContent('social_icon.element', orderById: true);
    $contact = getContent('contact_us.content', true);
@endphp

@include($activeTemplate . 'sections.cta')

<footer class="premium-footer" style="padding-top: 5rem;">
    <!-- Divider above footer -->
    <div style="height:1px; background: linear-gradient(90deg, transparent, var(--border-color), transparent); margin-bottom: 5rem;"></div>

    <div class="container">
        <!-- Top Row: 4 Columns -->
        <div class="row gy-5 mb-5 reveal">
            <!-- Column 1: About & Contact -->
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('home') }}" class="d-inline-block mb-4">
                    <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" style="height: 42px;">
                </a>
                <p class="text-muted-premium mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                    @lang('Next-generation holistic hotel management system, bringing digital excellence to global hospitality.')
                </p>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li class="d-flex align-items-center gap-2 text-muted-premium" style="font-size: 0.9rem;">
                        <i class="las la-envelope" style="color:var(--accent-1); font-size:1.1rem;"></i>
                        <a href="mailto:{{ @$contact->data_values->email }}" class="text-muted-premium hover-text-white">{{ @$contact->data_values->email }}</a>
                    </li>
                    <li class="d-flex align-items-center gap-2 text-muted-premium" style="font-size: 0.9rem;">
                        <i class="las la-phone" style="color:var(--accent-1); font-size:1.1rem;"></i>
                        <a href="tel:{{ @$contact->data_values->phone }}" class="text-muted-premium hover-text-white">{{ @$contact->data_values->phone }}</a>
                    </li>
                </ul>
            </div>

            <!-- Column 2: Guests -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4 text-white">@lang('Guests')</h5>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0 footer-link-list">
                    <li><a href="{{ Route::has('guest.login') ? route('guest.login') : '#' }}">@lang('Guest Login')</a></li>
                    <li><a href="{{ Route::has('guest.booking') ? route('guest.booking') : '#' }}">@lang('Book a Room')</a></li>
                    <li><a href="{{ Route::has('guest.kyc') ? route('guest.kyc') : '#' }}">@lang('Quick KYC')</a></li>
                    <li><a href="{{ Route::has('guest.restaurant.menu') ? route('guest.restaurant.menu') : '#' }}">@lang('Restaurant Menu')</a></li>
                </ul>
            </div>

            <!-- Column 3: Vendors & Partners -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4 text-white">@lang('Partners')</h5>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0 footer-link-list">
                    <li><a href="{{ Route::has('vendor.request') ? route('vendor.request') : '#' }}">@lang('Register Business')</a></li>
                    <li><a href="{{ Route::has('owner.login') ? route('owner.login') : '#' }}">@lang('Vendor Login')</a></li>
                    <li><a href="{{ Route::has('reseller.login') ? route('reseller.login') : '#' }}">@lang('Reseller Login')</a></li>
                    <li><a href="{{ Route::has('admin.login') ? route('admin.login') : '#' }}">@lang('Super Admin')</a></li>
                </ul>
            </div>

            <!-- Column 4: Legal -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4 text-white">@lang('Legal')</h5>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0 footer-link-list">
                    @foreach ($policyPages as $policy)
                        <li>
                            <a href="{{ route('policy.pages', $policy->slug) }}">
                                {{ __($policy->data_values->title) }}
                            </a>
                        </li>
                    @endforeach
                    <li><a href="{{ route('cookie.policy') }}">@lang('Cookie Policy')</a></li>
                </ul>
            </div>
        </div>

        <hr style="border-color: rgba(255,255,255,0.05); margin: 0 0 40px;">

        <!-- Bottom Row: 2 Columns -->
        <div class="row gy-5 align-items-center mb-5 reveal">
            <!-- Left: Mini Reviews/Trust -->
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-4">
                    <div class="d-flex">
                        <img src="https://ui-avatars.com/api/?name=H1&background=6366f1&color=fff&size=40" class="rounded-circle border border-2 border-dark" width="40" alt="Avatar">
                        <img src="https://ui-avatars.com/api/?name=H2&background=a855f7&color=fff&size=40" class="rounded-circle border border-2 border-dark" style="margin-left:-15px;" width="40" alt="Avatar">
                        <img src="https://ui-avatars.com/api/?name=H3&background=10b981&color=fff&size=40" class="rounded-circle border border-2 border-dark" style="margin-left:-15px;" width="40" alt="Avatar">
                    </div>
                    <div>
                        <div class="d-flex text-warning mb-1" style="font-size: 0.9rem;">
                            <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        </div>
                        <p class="text-white mb-0 fw-bold" style="font-size: 0.9rem;">@lang('Trusted by 500+ Hotels')</p>
                    </div>
                </div>
            </div>

            <!-- Right: Social -->
            <div class="col-lg-6">
                <div class="d-flex justify-content-lg-end align-items-center gap-4">
                    <div class="d-flex gap-3">
                        @foreach ($socialElements as $socialElement)
                            <a class="social-link-premium d-flex align-items-center justify-content-center" href="{{ @$socialElement->data_values->url }}" target="_blank" rel="noopener" style="width:40px; height:40px; background: rgba(255,255,255,0.05); border-radius: 50%; color: var(--text-color); transition: all 0.3s ease;">
                                @php echo $socialElement->data_values->social_icon @endphp
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Credits Bar -->
        <hr style="border-color: rgba(255,255,255,0.05); margin: 0 0 20px;">
        <div class="row py-3">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted-premium mb-0" style="font-size: 0.85rem;">
                    @lang('Copyright') &copy; {{ date('Y') }} <span style="color: var(--text-color) !important;">{{ __(gs()->site_name) }}</span>. @lang('All Rights Reserved.')
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <p class="text-muted-premium mb-0" style="font-size: 0.85rem;">
                    @lang('Developed by') <a href="https://codeair.tech" class="text-accent text-decoration-none">CodeAir</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-link-list li a {
        color: var(--text-muted);
        text-decoration: none;
        transition: all 0.3s var(--ease-out);
        display: inline-flex;
        align-items: center;
        font-size: 0.95rem;
    }
    .footer-link-list li a::before {
        content: '\f105';
        font-family: 'Line Awesome Free';
        font-weight: 900;
        margin-right: 8px;
        font-size: 0.8rem;
        color: var(--accent-1);
        opacity: 0;
        transform: translateX(-10px);
        transition: all 0.3s var(--ease-out);
    }
    .footer-link-list li a:hover {
        color: var(--text-color);
        transform: translateX(5px);
    }
    .footer-link-list li a:hover::before {
        opacity: 1;
        transform: translateX(0);
    }
    .hover-text-white {
        transition: color 0.3s;
    }
    .hover-text-white:hover {
        color: var(--text-color) !important;
    }
</style>
