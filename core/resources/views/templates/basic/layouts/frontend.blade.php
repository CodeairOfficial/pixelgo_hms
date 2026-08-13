<!DOCTYPE html>
<html itemscope itemtype="http://schema.org/WebPage" lang="{{ config('app.locale') }}" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{ gs()->siteName(__($pageTitle)) }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.seo')

    <!-- Fonts (loaded in premium-ui.css via @import, but preconnect for speed) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Core CSS -->
    <link href="{{ asset($activeTemplateTrue . 'css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/line-awesome.min.css') }}" rel="stylesheet">

    @stack('style-lib')
    @stack('style')

    <!-- Design System (overrides everything) -->
    <link href="{{ asset($activeTemplateTrue . 'css/premium-ui.css') }}?v={{ time() }}" rel="stylesheet">

    <!-- Inline: Apply saved theme before paint to prevent flash -->
    <script>
        (function() {
            var t = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    <style>
        /* Hide elements before GSAP reveals them to prevent FOUC */
        .reveal, .gsap-reveal {
            opacity: 0;
            visibility: hidden;
            transform: translateY(30px);
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/templates/basic/new_landing/style.css') }}?v={{ time() }}">
</head>
@php echo loadExtension('google-analytics') @endphp

<body class="premium-body">
    <!-- Scroll Progress -->
    <div class="scroll-progress-bar" id="scrollProgress"></div>

    <!-- Preloader -->
    <div class="premium-preloader" id="preloader">
        <div class="preloader-spinner"></div>
    </div>

    <!-- Header -->
    @include('templates.basic.landing_header')

    <!-- Main Content -->
    @php
        $showHero = request()->routeIs('policy.pages') || request()->routeIs('cookie.policy');
    @endphp
    <main style="{{ !$showHero ? 'padding-top: 76px;' : '' }}">
        @if ($showHero)
            <div class="page-hero">
                <h1>{{ @$pageTitle }}</h1>
                <p class="breadcrumb-text">
                    <a href="{{ route('home') }}">@lang('Home')</a> <i class="las la-angle-right" style="font-size:0.75rem;"></i> {{ @$pageTitle }}
                </p>
            </div>
        @endif

        @yield('content')
    </main>


    <!-- Footer -->
    @include('templates.basic.landing_footer')

    <!-- Cookie Consent (Dark Luxury Obsidian & Gold Theme) -->
    <style>
    .cookies-card {
        position: fixed !important;
        bottom: 24px !important;
        left: 24px !important;
        width: 420px !important;
        max-width: calc(100vw - 48px) !important;
        padding: 26px !important;
        background: #0d0f1d !important;
        border: 1px solid rgba(201, 168, 76, 0.45) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.85), 0 0 30px rgba(201, 168, 76, 0.12) !important;
        z-index: 999999 !important;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        text-align: center !important;
    }
    .cookies-card.hide {
        bottom: -450px !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }
    .cookies-card .cookies-card__icon {
        width: 52px !important;
        height: 52px !important;
        border-radius: 14px !important;
        background: rgba(201, 168, 76, 0.15) !important;
        border: 1px solid rgba(201, 168, 76, 0.4) !important;
        color: #ffd700 !important;
        font-size: 26px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        margin: 0 auto 16px !important;
    }
    .cookies-card .cookies-card__content {
        font-size: 0.92rem !important;
        color: #cbd5e1 !important;
        line-height: 1.6 !important;
        margin-bottom: 20px !important;
    }
    .cookies-card .cookies-card__content a {
        color: #ffd700 !important;
        text-decoration: underline !important;
        font-weight: 600 !important;
    }
    .cookies-card .cookies-card__btn a.policy,
    .cookies-card .cookies-card__btn .glow-btn {
        background: linear-gradient(135deg, #c9a84c, #ffd700) !important;
        color: #080b18 !important;
        font-weight: 700 !important;
        font-size: 0.95rem !important;
        padding: 12px 24px !important;
        border-radius: 10px !important;
        display: block !important;
        width: 100% !important;
        text-decoration: none !important;
        box-shadow: 0 6px 20px rgba(201, 168, 76, 0.25) !important;
        border: none !important;
        transition: transform 0.2s, box-shadow 0.2s !important;
    }
    .cookies-card .cookies-card__btn a.policy:hover,
    .cookies-card .cookies-card__btn .glow-btn:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 10px 25px rgba(201, 168, 76, 0.4) !important;
    }
    </style>
    @php
        $cookie = App\Models\Frontend::where('data_keys', 'cookie.data')->first();
    @endphp
    @if ($cookie->data_values->status == Status::ENABLE && !\Cookie::get('gdpr_cookie') && !Route::is('deposit.*'))
        <div class="cookies-card custom-card hide text-center">
            <div class="cookies-card__icon mb-3">
                <i class="las la-cookie-bite"></i>
            </div>
            <p class="cookies-card__content mb-3">
                {{ $cookie->data_values->short_desc }}
                <a class="text-accent" href="{{ route('cookie.policy') }}" target="_blank">@lang('learn more')</a>
            </p>
            <div class="cookies-card__btn">
                <a class="glow-btn glow-btn-sm w-100 policy" href="javascript:void(0)">@lang('Allow')</a>
            </div>
        </div>
    @endif

    <!-- Scroll to Top -->
    <button class="scroll-top-btn" id="scrollTopBtn">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Core JS -->
    <script src="{{ asset('assets/global/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/bootstrap.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue . 'js/popper.min.js') }}"></script>

    <!-- GSAP & Lenis -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/lenis@1.1.9/dist/lenis.min.js"></script>

    @stack('script-lib')

    @php echo loadExtension('tawk-chat') @endphp

    @include('partials.notify')

    @if (gs('pn'))
        @include('partials.push_script')
    @endif
    @stack('script')

    <script>
        // ── Global Functions ──
        window.toggleTheme = function() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            
            const icon = document.getElementById('themeIcon');
            if (icon) {
                icon.className = next === 'dark' ? 'las la-sun' : 'las la-moon';
            }
        };

        window.openMobileNav = function() {
            const drawer = document.getElementById('mobileDrawer');
            const overlay = document.getElementById('mobileOverlay');
            if (drawer) drawer.classList.add('active');
            if (overlay) overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        window.closeMobileNav = function() {
            const drawer = document.getElementById('mobileDrawer');
            const overlay = document.getElementById('mobileOverlay');
            if (drawer) drawer.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
            document.body.style.overflow = '';
        };

        (function($) {
            "use strict";

            // Set initial theme icon
            $(function() {
                const t = document.documentElement.getAttribute('data-theme');
                const icon = document.getElementById('themeIcon');
                if (icon) {
                    icon.className = t === 'dark' ? 'las la-sun' : 'las la-moon';
                }
            });

            // ── Preloader ──
            $(window).on('load', function() {
                $('#preloader').addClass('loaded');
            });
            // Failsafe: remove preloader after 4s
            setTimeout(function() { $('#preloader').addClass('loaded'); }, 4000);

            // ── Language Selector ──
            $(".langSel").on("change", function() {
                window.location.href = "{{ route('home') }}/change/" + $(this).val();
            });

            // ── Disable Double Submit ──
            let disableSubmission = false;
            $('.disableSubmission').on('submit', function(e) {
                if (disableSubmission) {
                    e.preventDefault()
                } else {
                    disableSubmission = true;
                }
            });

            // ── Cookie Accept ──
            $('.policy').on('click', function() {
                $.get('{{ route('cookie.accept') }}', function(response) {
                    $('.cookies-card').addClass('d-none');
                });
            });
            setTimeout(function() { $('.cookies-card').removeClass('hide'); }, 2000);

            // ── Form Labeling ──
            var inputElements = $('[type=text],[type=password],select,textarea');
            $.each(inputElements, function(index, element) {
                element = $(element);
                element.closest('.form-group').find('label').attr('for', element.attr('name'));
                element.attr('id', element.attr('name'));
            });

            // ── s-break Text Styling ──
            let elements = document.querySelectorAll('[s-break]');
            Array.from(elements).forEach(element => {
                let html = element.innerHTML;
                if (typeof html != 'string') return false;
                let breakFrom = parseInt(element.getAttribute('s-break'));
                html = html.split(" ");
                let breakLength = element.getAttribute('s-length') != null ? parseInt(element.getAttribute('s-length')) : html.length;
                var prepend = [], styledText = [], append = [];
                if (breakFrom < 0) {
                    var startFrom = html.length + breakFrom;
                    prepend = html.slice(0, startFrom);
                    styledText = html.slice(startFrom, breakLength);
                    append = html.slice(startFrom + breakLength, html.length);
                } else {
                    breakFrom = breakFrom - 1;
                    prepend = html.slice(0, breakFrom);
                    styledText = html.slice(breakFrom, breakFrom + breakLength);
                    append = html.slice(breakFrom + breakLength, html.length);
                }
                var classLists = element.getAttribute('s-class') || "gradient-text";
                styledText = `<span class="${classLists}">${styledText.toString().replaceAll(',', ' ')}</span>`;
                prepend = prepend.toString().replaceAll(',', ' ');
                append = append.toString().replaceAll(',', ' ');
                element.innerHTML = `${prepend} ${styledText} ${append}`;
            });

            // Native Smooth Scroll & Trigger Sync
            window.addEventListener('scroll', () => {
                ScrollTrigger.update();
            }, { passive: true });

            // ── Scroll Progress ──
            window.addEventListener('scroll', () => {
                const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
                const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scrolled = (winScroll / height) * 100;
                document.getElementById("scrollProgress").style.width = scrolled + "%";

                // Scroll to top visibility
                if (winScroll > 400) {
                    document.getElementById("scrollTopBtn").classList.add('visible');
                } else {
                    document.getElementById("scrollTopBtn").classList.remove('visible');
                }
            });

            // ── Scroll to Top ──
            document.getElementById("scrollTopBtn").addEventListener("click", function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            // ── GSAP ScrollTrigger: Reveal ──
            gsap.registerPlugin(ScrollTrigger);
            gsap.utils.toArray('.reveal, .gsap-reveal').forEach(el => {
                gsap.to(el, {
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 85%',
                        end: 'bottom 20%',
                        toggleActions: 'play none none reverse',
                        markers: false
                    },
                    autoAlpha: 1, // handles both opacity and visibility
                    y: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                });
            });

            // ── Mobile Nav Overlay Click ──
            document.getElementById('mobileOverlay')?.addEventListener('click', closeMobileNav);

            // ── Payment Form Spinner ──
            $('#payment-form').on('submit', function() {
                $(this).find('button[type=submit]').html(`<span class="spinner-border spinner-border-sm"></span>`);
            });

        })(jQuery);
    </script>
</body>

</html>
