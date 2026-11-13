<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ gs()->siteName($pageTitle ?? '') }}</title>
    <link rel="manifest" href="{{ route('global.manifest') }}">
    <meta name="theme-color" content="{{ gs()->pwa_theme_color ?? '#4C6FFF' }}">
    @include('partials.seo')

    <link href="{{ siteFavicon() }}" rel="shortcut icon" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/global/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/owner/css/vendor/bootstrap-toggle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/line-awesome.min.css') }}" rel="stylesheet">

    @stack('style-lib')

    <link href="{{ asset('assets/owner/css/vendor/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/owner/css/vendor/jquery-jvectormap-2.0.5.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/owner/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/owner/css/custom.css') }}" rel="stylesheet">
    
    @include('owner.partials.theme')
    
    @stack('style')

    {{-- 390px: Bootstrap rows bleed ~2px past the viewport; clip page-level horizontal overflow. --}}
    <style>html, body { overflow-x: hidden; }</style>
</head>

<body>
    @yield('content')

    @include('components.changelog-popup')

    <script src="{{ asset('assets/global/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/vendor/bootstrap-toggle.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/vendor/jquery.slimscroll.min.js') }}"></script>

    @include('partials.notify')

    @stack('script-lib')

    <script src="{{ asset('assets/owner/js/nicEdit.js') }}"></script>

    <script src="{{ asset('assets/owner/js/vendor/select2.min.js') }}"></script>
    <script src="{{ asset('assets/owner/js/app.js') }}"></script>
    <script src="{{ asset('assets/owner/js/cu-modal.js') }}"></script>
    <script src="{{ asset('assets/owner/js/room-selection.js') }}"></script>
    <script src="{{ asset('assets/global/js/google-maps.js') }}"></script>

    {{-- LOAD NIC EDIT --}}
    <script>
        "use strict";

        var curText = "{{ __(gs()->cur_text) }}";
        var needChanged = false;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        bkLib.onDomLoaded(function() {
            $(".nicEdit").each(function(index) {
                $(this).attr("id", "nicEditor" + index);
                new nicEditor({
                    fullPanel: true
                }).panelInstance('nicEditor' + index, {
                    hasPanel: true
                });
            });
        });

        (function($) {
            $(document).on('mouseover ', '.nicEdit-main,.nicEdit-panelContain', function() {
                $('.nicEdit-main').focus();
            });
        })(jQuery);
    </script>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        window.razorpayKey = "{{ config('razorpay.key', env('RAZORPAY_KEY')) }}";
        window.AppRoutes = window.AppRoutes || {};
        window.AppRoutes.bookingPaymentInitiate = "{{ route('booking.payment.initiate') }}";
        window.AppRoutes.bookingPaymentVerify = "{{ route('booking.payment.verify') }}";
        window.AppRoutes.bookingApproved = "{{ route('owner.booking.active') }}";

        function switchBusinessMode(mode) {
            $.ajax({
                url: "{{ route('owner.switch.mode') }}",
                type: "POST",
                data: {
                    mode: mode,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if(response.status === 'success') {
                        window.location.href = response.redirect;
                    } else {
                        notify('error', response.message);
                    }
                }
            });
        }
    </script>
    @if(auth()->guard('owner')->check() && (!isset($is_launcher) || !$is_launcher) && !request()->routeIs('owner.login') && !request()->routeIs('owner.password.*') && !request()->routeIs('owner.authorization.*'))
    @if(!request()->routeIs('owner.dashboard'))
        @include('owner.partials.onboarding_modal')
    @endif

    <!-- Floating Action Orb -->
    <button type="button" class="custom-floating-nav-orb shadow-lg" data-bs-toggle="modal" data-bs-target="#bottomFlyoutNavModal" title="Quick Navigation & Help">
        <i class="las la-compass text-white" style="font-size: 2rem;"></i>
    </button>
    <style>
    @keyframes pulseOrb {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.7); }
        70% { transform: scale(1.06); box-shadow: 0 0 0 16px rgba(67, 97, 238, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
    }
    .custom-floating-nav-orb {
        width: 56px !important;
        height: 56px !important;
        border-radius: 50% !important;
        border: 3px solid rgba(255,255,255,0.3) !important;
        background: linear-gradient(135deg, #4361ee, #3a0ca3) !important;
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4) !important;
        cursor: pointer !important;
        position: fixed !important;
        bottom: 24px !important;
        right: 24px !important;
        z-index: 999999 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        animation: pulseOrb 2.5s infinite !important;
        transition: all 0.3s ease !important;
    }
    .custom-floating-nav-orb:hover {
        transform: scale(1.12) rotate(15deg) !important;
        box-shadow: 0 12px 30px rgba(67, 97, 238, 0.6) !important;
    }
    .flyout-card:hover {
        transform: translateY(-5px);
        border-color: #4361ee !important;
        background: #ffffff !important;
        box-shadow: 0 12px 24px rgba(67, 97, 238, 0.12) !important;
    }
    </style>

    <!-- Bottom Flyout Navigation Modal -->
    <div class="modal fade" id="bottomFlyoutNavModal" tabindex="-1" aria-labelledby="bottomFlyoutNavModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-bottom modal-lg" style="position: fixed; bottom: 0; left: 0; right: 0; margin: 0 auto; max-width: 650px;">
            <div class="modal-content shadow-lg border-0" style="border-radius: 24px 24px 0 0; background: #ffffff; padding: 24px;">
                <div class="modal-header border-0 pb-3 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold text-dark" id="bottomFlyoutNavModalLabel"><i class="las la-compass text--primary me-2"></i>Quick Navigation & Help</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-4">
                        <!-- Column 1: App Launcher -->
                        <div class="col-6">
                            <a href="{{ route('owner.dashboard', ['launcher' => 1]) }}" class="d-flex flex-column align-items-center justify-content-center p-4 text-center text-decoration-none rounded-4 shadow-sm flyout-card" style="background: #f8f9fa; border: 2px solid #e9ecef; height: 100%; transition: all 0.3s;">
                                <div class="icon-wrapper mb-3 d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 68px; height: 68px; background: rgba(67, 97, 238, 0.1); color: #4361ee;">
                                    <i class="las la-th-large" style="font-size: 2.4rem;"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1 fs-5">App Launcher</h6>
                                <p class="text-muted small mb-0">Return to Business OS home</p>
                            </a>
                        </div>
                        <!-- Column 2: Documentation Modal Trigger -->
                        <div class="col-6">
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#onboardingModal" data-bs-dismiss="modal" class="d-flex flex-column align-items-center justify-content-center p-4 text-center text-decoration-none rounded-4 shadow-sm flyout-card" style="background: #f8f9fa; border: 2px solid #e9ecef; height: 100%; transition: all 0.3s;">
                                <div class="icon-wrapper mb-3 d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 68px; height: 68px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                    <i class="las la-book-open" style="font-size: 2.4rem;"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1 fs-5">Documentation</h6>
                                <p class="text-muted small mb-0">View guides & tutorials</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @stack('script')
    @include('partials.pwa_install_banner')
</body>

</html>