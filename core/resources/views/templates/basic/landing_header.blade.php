<!-- Site Header (Permanently Sticky Top Layer) -->
<header class="site-sticky-header">
    <!-- Logo (Left) -->
    <a href="{{ route('home') }}" class="header-logo-wrap" id="headerLogo">
        <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo" style="display: block; height: 35px; width: auto;" />
    </a>

    <!-- Nav & Actions (Right Vertically Centered) -->
    <div class="header-actions-wrap">
        
                        <!-- Reseller Dropdown Button -->
        <div class="header-dropdown-wrap">
            <button class="header-dropdown-btn" type="button" onclick="event.stopPropagation(); const w=this.closest('.header-dropdown-wrap'); const isA=w.classList.contains('active'); document.querySelectorAll('.header-dropdown-wrap').forEach(x=>x.classList.remove('active')); if(!isA) w.classList.add('active');">
                <span class="btn-text-flex">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="header-btn-icon"><path d="M11 17l-5-5 5-5M18 17l-5-5 5-5"/></svg>
                    Reseller
                </span>
                <svg class="dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="header-dropdown-menu">
                <a href="{{ route('owner.login') }}" class="dropdown-item">
                    <span class="item-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    </span>
                    <div>
                        <span class="item-title">Reseller Login</span>
                        <span class="item-sub">Access partner dashboard</span>
                    </div>
                </a>
                <a href="#partner" class="dropdown-item js-menu-link">
                    <span class="item-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    </span>
                    <div>
                        <span class="item-title">Join Partner Program</span>
                        <span class="item-sub">Earn recurring commission</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- Vendor Dropdown Button -->
        <div class="header-dropdown-wrap">
            <button class="header-dropdown-btn variant-brand" type="button" onclick="event.stopPropagation(); const w=this.closest('.header-dropdown-wrap'); const isA=w.classList.contains('active'); document.querySelectorAll('.header-dropdown-wrap').forEach(x=>x.classList.remove('active')); if(!isA) w.classList.add('active');">
                <span class="btn-text-flex">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="header-btn-icon"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    Vendor
                </span>
                <svg class="dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="header-dropdown-menu">
                @if(auth()->guard('owner')->check())
                    <a href="{{ route('owner.dashboard') }}" class="dropdown-item">
                        <span class="item-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                        </span>
                        <div>
                            <span class="item-title">Vendor Dashboard</span>
                            <span class="item-sub">Manage your active property</span>
                        </div>
                    </a>
                @else
                    <a href="{{ route('owner.login') }}" class="dropdown-item">
                        <span class="item-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <div>
                            <span class="item-title">Vendor Login</span>
                            <span class="item-sub">Hotel, Restaurant &amp; Bar PMS</span>
                        </div>
                    </a>
                @endif
                <button type="button" class="dropdown-item js-book-visit-btn" data-overlay="signup" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                    <span class="item-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </span>
                    <div>
                        <span class="item-title">Register Business</span>
                        <span class="item-sub">Start 14-day free trial</span>
                    </div>
                </button>
            </div>
        </div>

        <!-- Restored Circular Burger Menu Button -->
        <button class="burger-btn" id="burgerBtn" aria-label="Open menu" onclick="document.getElementById('menuOverlay').classList.add('active');">
            <span class="burger-line"></span>
            <span class="burger-line"></span>
        </button>
    </div>
</header>

<!-- Full-Screen Translucent Glass Off-Canvas Menu Overlay -->
<div class="menu-overlay" id="menuOverlay">
    <div class="menu-backdrop" onclick="document.getElementById('menuOverlay').classList.remove('active');"></div>
    <div class="menu-panel" style="padding-bottom: 160px !important;">
        <!-- Menu Header -->
        <div class="menu-header">
            <a href="{{ route('home') }}" class="menu-logo">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo" style="height: 35px; display: block;" />
            </a>
            <button class="menu-close-btn" onclick="document.getElementById('menuOverlay').classList.remove('active');" aria-label="Close menu">✕</button>
        </div>

        <!-- Accordion Columns Grid -->
        <div class="menu-columns-grid">
            <!-- Accordion 1: Core Operating Ecosystem (OPEN BY DEFAULT) -->
            <details class="menu-accordion-item" open>
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Operating Ecosystem</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Hotel &amp; Room Bookings</span>
                    </a>
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Restaurant &amp; Bar POS</span>
                    </a>
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Banquet &amp; Event BEO</span>
                    </a>
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Live Revenue Analytics</span>
                    </a>
                </div>
            </details>

            <!-- Accordion 2: Property Solutions -->
            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Property Solutions</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="#modules" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Boutique Hotels &amp; Resorts</span>
                    </a>
                    <a href="#modules" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Multi-Outlet Bars &amp; Dining</span>
                    </a>
                    <a href="#mobile" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Flutter Mobile Staff App</span>
                    </a>
                </div>
            </details>

            <!-- Accordion 3: Portals & Access -->
            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Portals &amp; Access</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ route('owner.login') }}" class="menu-link-item highlight-brand">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Vendor / Owner Login</span>
                    </a>
                    <a href="#register" class="menu-link-item js-book-visit-btn" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Register Business (14-Day Free)</span>
                    </a>
                    <a href="{{ route('owner.login') }}" class="menu-link-item">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Reseller Partner Login</span>
                    </a>
                </div>
            </details>

            <!-- Accordion 4: Legal & Compliance -->
            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Legal &amp; Compliance</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="#privacy" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Privacy Policy</span>
                    </a>
                    <a href="#terms" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Terms &amp; Conditions</span>
                    </a>
                    <a href="#refund" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Refund &amp; Cancellation Policy</span>
                    </a>
                    <a href="#disclaimer" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Disclaimer &amp; DPDP Act</span>
                    </a>
                </div>
            </details>
        </div>

        <!-- CodeAir Official Social Links & Powered by CodeAir Branding -->
        <div class="codeair-menu-footer" style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.12); text-align: center;">
            <div style="display: flex; justify-content: center; gap: 1rem; margin-bottom: 0.75rem;">
                <!-- LinkedIn -->
                <a href="https://linkedin.com/company/CodeAirOfficial" target="_blank" rel="noopener noreferrer" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.08); display: inline-flex; align-items: center; justify-content: center; color: #ffffff; transition: background 0.2s;" aria-label="CodeAir LinkedIn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                </a>
                <!-- Instagram -->
                <a href="https://instagram.com/CodeAirOfficial" target="_blank" rel="noopener noreferrer" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.08); display: inline-flex; align-items: center; justify-content: center; color: #ffffff; transition: background 0.2s;" aria-label="CodeAir Instagram">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                </a>
                <!-- Facebook -->
                <a href="https://facebook.com/CodeAirOfficial" target="_blank" rel="noopener noreferrer" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.08); display: inline-flex; align-items: center; justify-content: center; color: #ffffff; transition: background 0.2s;" aria-label="CodeAir Facebook">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                </a>
                <!-- GitHub -->
                <a href="https://github.com/CodeAirOfficial" target="_blank" rel="noopener noreferrer" style="width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.08); display: inline-flex; align-items: center; justify-content: center; color: #ffffff; transition: background 0.2s;" aria-label="CodeAir GitHub">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>
                </a>
            </div>
            <p style="color: rgba(255,255,255,0.7); font-size: 0.82rem; font-weight: 500; margin: 0;">Powered by CodeAir Software Solutions</p>
        </div>
    </div>
</div>