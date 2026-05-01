@php
    $headerContent = getContent('premium_header.content', true);
    $headerLinks = getContent('premium_header.element', false, null, true);

    $headerLogo = siteLogo();
    if (@$headerContent->data_values->logo) {
        $headerLogo = getImage('assets/images/frontend/premium_header/' . @$headerContent->data_values->logo, '180x50');
    }

    $loginText = __(@$headerContent->data_values->login_text ?? 'Login');
    $registerText = __(@$headerContent->data_values->register_text ?? 'Register');
    $logoAlt = __(@$headerContent->data_values->logo_alt ?? gs('site_name'));

    $modalTitleLogin = __(@$headerContent->data_values->modal_title_login ?? 'Login');
    $modalSubLogin = __(@$headerContent->data_values->modal_sub_login ?? 'Select your account type to login');
    $modalTitleRegister = __(@$headerContent->data_values->modal_title_register ?? 'Register');
    $modalSubRegister = __(@$headerContent->data_values->modal_sub_register ?? 'Select your account type to register');
    $businessLabel = __(@$headerContent->data_values->business_label ?? 'Business');
    $businessDesc = __(@$headerContent->data_values->business_desc ?? 'Hotel · Restaurant · Bar · Resort · Banquet');
    $resellerLabel = __(@$headerContent->data_values->reseller_label ?? 'Reseller');
    $resellerDesc = __(@$headerContent->data_values->reseller_desc ?? 'Refer vendors and earn recurring commissions');

    $defaultLinks = [
        ['label' => 'Home', 'url' => route('home')],
        ['label' => 'Solutions', 'url' => route('marketing.show', 'hotel-management')],
        ['label' => 'Mobile App', 'url' => route('marketing.show', 'mobile-app')],
        ['label' => 'Analytics', 'url' => route('marketing.show', 'analytics-dashboard')],
        ['label' => 'Contact', 'url' => route('contact')],
    ];

    $navLinks = [];
    foreach ($headerLinks as $lnk) {
        $label = trim((string) @$lnk->data_values->label);
        $url = trim((string) @$lnk->data_values->url);
        if ($label !== '' && $url !== '') {
            $navLinks[] = ['label' => $label, 'url' => $url];
        }
    }
    if (!count($navLinks)) {
        $navLinks = $defaultLinks;
    }
@endphp

<header id="header" class="pg-header">
    <div class="header-inner">
        <a href="{{ route('home') }}" class="h-logo">
            <img src="{{ $headerLogo }}" alt="{{ $logoAlt }}" class="logo-img">
        </a>

        <nav class="h-nav">
            @foreach ($navLinks as $link)
                <a href="{{ $link['url'] }}">{{ __($link['label']) }}</a>
            @endforeach
        </nav>

        <div class="h-controls">
            <a href="#" class="h-auth-btn" data-auth-action="login">{{ $loginText }}</a>
            <a href="#" class="h-auth-btn primary" data-auth-action="register">{{ $registerText }}</a>
            <button class="nav-burger" id="navBurger" aria-label="Open menu"><span>☰</span></button>
        </div>
    </div>
    <div id="progress-bar-wrap"><div id="progress-bar"></div></div>
</header>

<div class="offcanvas-backdrop" id="offcanvasBackdrop"></div>
<aside class="offcanvas" id="offcanvas">
    <div class="oc-top">
        <a href="{{ route('home') }}" class="h-logo">
            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" class="logo-img">
        </a>
        <button class="oc-close" id="offcanvasClose" aria-label="Close menu">✕</button>
    </div>
    <nav class="oc-nav">
        <a href="{{ route('home') }}"><span>Home</span><span>→</span></a>
        <a href="{{ route('marketing.show', 'hotel-management') }}"><span>Solutions</span><span>→</span></a>
        <a href="{{ route('marketing.show', 'mobile-app') }}"><span>Mobile App</span><span>→</span></a>
        <a href="{{ route('marketing.show', 'analytics-dashboard') }}"><span>Analytics</span><span>→</span></a>
        <a href="{{ route('contact') }}"><span>Contact</span><span>→</span></a>
    </nav>
    <div class="oc-actions">
        <a href="#" class="h-auth-btn" data-auth-action="login">Login</a>
        <a href="#" class="h-auth-btn primary" data-auth-action="register">Register</a>
    </div>
</aside>

<div class="modal-backdrop" id="authModal"
     data-business-login="{{ route('owner.login') }}"
     data-reseller-login="{{ route('reseller.login') }}"
     data-business-register="{{ route('vendor.request') }}"
     data-reseller-register="{{ route('reseller.register') }}">
    <div class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
        <button class="auth-modal-close" id="authModalClose" aria-label="Close">✕</button>
        <div class="auth-modal-title" id="authModalTitle">{{ $modalTitleLogin }}</div>
        <div class="auth-modal-sub" id="authModalSub">{{ $modalSubLogin }}</div>
        <div class="auth-options">
            <button class="auth-option" type="button" data-auth-choice="business">
                <div class="ao-icon">🏨</div>
                <div class="ao-title">{{ $businessLabel }}</div>
                <div class="ao-desc">{{ $businessDesc }}</div>
                <div class="ao-arrow">Continue →</div>
            </button>
            <button class="auth-option" type="button" data-auth-choice="reseller">
                <div class="ao-icon">🤝</div>
                <div class="ao-title">{{ $resellerLabel }}</div>
                <div class="ao-desc">{{ $resellerDesc }}</div>
                <div class="ao-arrow">Continue →</div>
            </button>
        </div>
    </div>
</div>

@push('script')
<script>
    (function () {
        const header = document.getElementById('header');
        const progressBar = document.getElementById('progress-bar');
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY || 0;
            const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
            if (progressBar) progressBar.style.width = maxScroll > 0 ? ((scrolled / maxScroll) * 100) + '%' : '0%';
            if (header) header.classList.toggle('elevated', scrolled > 20);
        });

        const navBurger = document.getElementById('navBurger');
        const offcanvas = document.getElementById('offcanvas');
        const offcanvasBackdrop = document.getElementById('offcanvasBackdrop');
        const offcanvasClose = document.getElementById('offcanvasClose');

        function openOffcanvas() {
            if (!offcanvas || !offcanvasBackdrop) return;
            offcanvas.classList.add('open');
            offcanvasBackdrop.classList.add('open');
            document.body.classList.add('no-scroll');
        }
        function closeOffcanvas() {
            if (!offcanvas || !offcanvasBackdrop) return;
            offcanvas.classList.remove('open');
            offcanvasBackdrop.classList.remove('open');
            document.body.classList.remove('no-scroll');
        }

        if (navBurger) navBurger.addEventListener('click', openOffcanvas);
        if (offcanvasBackdrop) offcanvasBackdrop.addEventListener('click', closeOffcanvas);
        if (offcanvasClose) offcanvasClose.addEventListener('click', closeOffcanvas);

        const authModal = document.getElementById('authModal');
        const authModalClose = document.getElementById('authModalClose');
        const authModalTitle = document.getElementById('authModalTitle');
        const authModalSub = document.getElementById('authModalSub');
        let authMode = 'login';

        function openAuthModal(mode) {
            authMode = mode;
            if (authModalTitle) authModalTitle.textContent = mode === 'register' ? @json($modalTitleRegister) : @json($modalTitleLogin);
            if (authModalSub) authModalSub.textContent = mode === 'register' ? @json($modalSubRegister) : @json($modalSubLogin);
            if (authModal) authModal.classList.add('open');
            document.body.classList.add('no-scroll');
        }
        function closeAuthModal() {
            if (authModal) authModal.classList.remove('open');
            document.body.classList.remove('no-scroll');
        }

        if (authModalClose) authModalClose.addEventListener('click', closeAuthModal);
        if (authModal) authModal.addEventListener('click', (e) => { if (e.target === authModal) closeAuthModal(); });

        document.querySelectorAll('[data-auth-action]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                closeOffcanvas();
                openAuthModal(btn.getAttribute('data-auth-action') || 'login');
            });
        });

        document.querySelectorAll('[data-auth-choice]').forEach(btn => {
            btn.addEventListener('click', () => {
                if (!authModal) return;
                const choice = btn.getAttribute('data-auth-choice');
                const url = authMode === 'register'
                    ? (choice === 'reseller' ? authModal.dataset.resellerRegister : authModal.dataset.businessRegister)
                    : (choice === 'reseller' ? authModal.dataset.resellerLogin : authModal.dataset.businessLogin);
                if (url) window.location.href = url;
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeOffcanvas();
                closeAuthModal();
            }
        });
    })();
</script>
@endpush
