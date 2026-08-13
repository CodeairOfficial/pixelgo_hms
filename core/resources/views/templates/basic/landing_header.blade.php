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
                <span><i class="fa-solid fa-handshake" style="margin-right: 4px; color: #4C6FFF;"></i> Reseller</span>
                <svg class="dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="header-dropdown-menu">
                <a href="{{ route('owner.login') }}" class="dropdown-item">
                    <span class="item-icon"><i class="fa-solid fa-key" style="color: #4C6FFF;"></i></span>
                    <div>
                        <span class="item-title">Reseller Login</span>
                        <span class="item-sub">Access partner dashboard</span>
                    </div>
                </a>
                <a href="#partner" class="dropdown-item js-menu-link">
                    <span class="item-icon"><i class="fa-solid fa-handshake" style="color: #4C6FFF;"></i></span>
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
                <span><i class="fa-solid fa-bell-concierge" style="margin-right: 4px; color: #ffffff;"></i> Vendor</span>
                <svg class="dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div class="header-dropdown-menu">
                @if(auth()->guard('owner')->check())
                    <a href="{{ route('owner.dashboard') }}" class="dropdown-item">
                        <span class="item-icon"><i class="fa-solid fa-chart-line" style="color: #4C6FFF;"></i></span>
                        <div>
                            <span class="item-title">Vendor Dashboard</span>
                            <span class="item-sub">Manage your active property</span>
                        </div>
                    </a>
                @else
                    <a href="{{ route('owner.login') }}" class="dropdown-item">
                        <span class="item-icon"><i class="fa-solid fa-key" style="color: #4C6FFF;"></i></span>
                        <div>
                            <span class="item-title">Vendor Login</span>
                            <span class="item-sub">Hotel, Restaurant &amp; Bar PMS</span>
                        </div>
                    </a>
                @endif
                <button type="button" class="dropdown-item js-book-visit-btn" data-overlay="signup" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                    <span class="item-icon"><i class="fa-solid fa-pen-to-square" style="color: #4C6FFF;"></i></span>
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
        <div class="menu-header">
            <a href="{{ route('home') }}" class="menu-logo">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo" style="height: 35px; display: block;" />
            </a>
            <button class="menu-close-btn" onclick="document.getElementById('menuOverlay').classList.remove('active');" aria-label="Close menu">✕</button>
        </div>

        <div class="menu-columns-grid">
            <details class="menu-accordion-item" open>
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Product &amp; Solutions</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ route('solutions.hotels') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Hotel &amp; Room Bookings</span></a>
                    <a href="{{ route('solutions.restaurant') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Restaurant POS &amp; KOT</span></a>
                    <a href="{{ route('solutions.bar') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Bar &amp; Liquor System</span></a>
                    <a href="{{ route('solutions.banquet') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Banquet &amp; Event BEO</span></a>
                    <a href="{{ route('solutions.resort') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Resort Management</span></a>
                    <a href="{{ route('marketing.show', 'mobile-app') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Flutter Mobile Staff App</span></a>
                    <a href="{{ route('marketing.show', 'analytics-dashboard') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Live Revenue Analytics</span></a>
                </div>
            </details>

            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Company</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ route('marketing.show', 'about') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">About PixelGo</span></a>
                    <a href="{{ route('marketing.show', 'mission') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Our Mission</span></a>
                    <a href="{{ route('marketing.show', 'careers') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Careers</span></a>
                    <a href="{{ route('marketing.show', 'partner-program') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Partner Program</span></a>
                    <a href="{{ route('marketing.show', 'support-center') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Support Center</span></a>
                    <a href="{{ route('contact') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Contact Us</span></a>
                </div>
            </details>

            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Get Started &amp; Portals</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ route('vendor.request') }}" class="menu-link-item highlight-brand" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Register Business <small class="btn-stacked-sub">(14-Day Free Trial)</small></span></a>
                    <a href="{{ route('owner.login') }}" class="menu-link-item" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Vendor / Owner Login</span></a>
                    <a href="{{ route('marketing.show', 'partner-program') }}" class="menu-link-item" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Reseller Partner Register</span></a>
                    <a href="{{ route('owner.login') }}" class="menu-link-item" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Reseller Partner Login</span></a>
                </div>
            </details>

            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Legal &amp; Compliance</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ url('policy/privacy-policy') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Privacy Policy</span></a>
                    <a href="{{ url('policy/terms-and-conditions') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Terms &amp; Conditions</span></a>
                    <a href="{{ url('policy/refund-policy') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Refund &amp; Cancellation</span></a>
                    <a href="{{ route('cookie.policy') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Cookie Policy</span></a>
                    <a href="{{ route('dpdp.mydata') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">DPDP Act &amp; Data Security</span></a>
                </div>
            </details>
        </div>

        <div class="codeair-menu-footer">
            <div class="codeair-social-row">
                <a href="https://linkedin.com/company/CodeAirOfficial" target="_blank" rel="noopener noreferrer" class="codeair-social-btn" aria-label="CodeAir LinkedIn"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg></a>
                <a href="https://instagram.com/CodeAirOfficial" target="_blank" rel="noopener noreferrer" class="codeair-social-btn" aria-label="CodeAir Instagram"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a>
                <a href="https://facebook.com/CodeAirOfficial" target="_blank" rel="noopener noreferrer" class="codeair-social-btn" aria-label="CodeAir Facebook"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
                <a href="https://github.com/CodeAirOfficial" target="_blank" rel="noopener noreferrer" class="codeair-social-btn" aria-label="CodeAir GitHub"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg></a>
            </div>
            <p class="codeair-brand-text">Powered by CodeAir Software Solutions</p>
        </div>
    </div>
</div>

<script>
/* Header Dropdown: Click to toggle open/close. Click outside to close. */
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.header-dropdown-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var wrap = this.closest('.header-dropdown-wrap');
            var wasActive = wrap.classList.contains('active');
            document.querySelectorAll('.header-dropdown-wrap').forEach(function(w) { w.classList.remove('active'); });
            if (!wasActive) wrap.classList.add('active');
        });
    });
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.header-dropdown-wrap')) {
            document.querySelectorAll('.header-dropdown-wrap.active').forEach(function(el) { el.classList.remove('active'); });
        }
    });


    /* Desktop: Force all menu accordion items open */
    function openAllMenuDetailsOnDesktop() {
        if (window.innerWidth >= 768) {
            document.querySelectorAll('.menu-accordion-item').forEach(function(d) { d.open = true; });
        }
    }
    openAllMenuDetailsOnDesktop();
    window.addEventListener('resize', openAllMenuDetailsOnDesktop);

    /* Footer Accordion: Click .footer-nav-title to toggle .open on parent .footer-nav-col */
    document.querySelectorAll('.footer-nav-title').forEach(function(title) {
        title.addEventListener('click', function() {
            var col = this.closest('.footer-nav-col');
            if (col) col.classList.toggle('open');
        });
    });
});
</script>