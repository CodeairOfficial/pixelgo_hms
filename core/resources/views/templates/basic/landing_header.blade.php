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
            <button class="header-dropdown-btn" type="button">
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
            <button class="header-dropdown-btn variant-brand" type="button">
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
    <div class="menu-panel">
        <!-- Menu Header: Logo & Close Button at EXACT same position as Site Header -->
        <div class="menu-header">
            <a href="{{ route('home') }}" class="menu-logo">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo" style="height: 35px; display: block;" />
            </a>
            <button class="menu-close-btn" onclick="document.getElementById('menuOverlay').classList.remove('active');" aria-label="Close menu">✕</button>
        </div>

        <div class="menu-columns-grid">
            <!-- Column 1: Core Operating Ecosystem -->
            <div class="menu-col">
                <h4 class="menu-col-title">Operating Ecosystem</h4>
                <div class="menu-links-list">
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Front Desk &amp; Room Bookings</span>
                    </a>
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Restaurant &amp; Bar POS</span>
                    </a>
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Housekeeping &amp; Laundry</span>
                    </a>
                    <a href="#features" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Live Revenue Analytics</span>
                    </a>
                </div>
            </div>

            <!-- Column 2: Solutions & Compliance -->
            <div class="menu-col">
                <h4 class="menu-col-title">Property Solutions</h4>
                <div class="menu-links-list">
                    <a href="#how-it-works" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Boutique Hotels &amp; Luxury Resorts</span>
                    </a>
                    <a href="#how-it-works" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Multi-Outlet Bars &amp; Banquets</span>
                    </a>
                    <a href="#dpdp" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">DPDP Act 2023 Compliance</span>
                    </a>
                </div>
            </div>

            <!-- Column 3: Portals & Access -->
            <div class="menu-col">
                <h4 class="menu-col-title">Portals &amp; Access</h4>
                <div class="menu-links-list">
                    <a href="{{ route('owner.login') }}" class="menu-link-item highlight-brand">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Vendor / Owner Login</span>
                    </a>
                    <a href="{{ route('owner.login') }}" class="menu-link-item">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Reseller Partner Login</span>
                    </a>
                    <a href="/privacy/my-data" class="menu-link-item">
                        <span class="link-bullet">&rarr;</span>
                        <span class="link-title">Privacy &amp; Data Rights Portal</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
