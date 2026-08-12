<header class="header" id="header">
    <div class="header-container">
        <!-- Brand Logo -->
        <a href="{{ route('home') }}" class="brand-logo" aria-label="PixelGo HMS Home">
            <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo HMS" class="logo-mark" style="height: 38px; width: auto;" />
        </a>

        <!-- Header Actions: Reseller, Vendor Dropdowns & Burger Menu -->
        <div class="header-actions-wrap">
            <!-- Reseller Dropdown -->
            <div class="header-dropdown-wrap">
                <button class="header-dropdown-btn" type="button" aria-haspopup="true" aria-expanded="false">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Reseller</span>
                    <svg class="chevron-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="header-dropdown-menu">
                    <a href="{{ route('marketing.show', 'partner-program') }}" class="header-dropdown-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        <div>
                            <span class="item-title">Reseller Partner Program</span>
                            <span class="item-sub">Join as an official regional partner</span>
                        </div>
                    </a>
                    <a href="{{ route('owner.login') }}" class="header-dropdown-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <div>
                            <span class="item-title">Reseller Partner Login</span>
                            <span class="item-sub">Access multi-tenant reseller dashboard</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Vendor Dropdown -->
            <div class="header-dropdown-wrap">
                <button class="header-dropdown-btn" type="button" aria-haspopup="true" aria-expanded="false">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    <span>Vendor</span>
                    <svg class="chevron-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="header-dropdown-menu">
                    <a href="{{ route('owner.login') }}" class="header-dropdown-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4C6FFF" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <div>
                            <span class="item-title">Business / Owner Login</span>
                            <span class="item-sub">Sign in to your property master PMS</span>
                        </div>
                    </a>
                    <a href="{{ route('vendor.request') }}" class="header-dropdown-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="16" y1="11" x2="22" y2="11"/></svg>
                        <div>
                            <span class="item-title">Register Business (14-Day Free)</span>
                            <span class="item-sub">Create your multi-tenant workspace</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Mobile / Full Overlay Trigger Button -->
            <button class="burger-btn" id="burgerBtn" onclick="document.getElementById('menuOverlay').classList.add('active');" aria-label="Open menu">
                <span class="burger-line"></span>
                <span class="burger-line"></span>
            </button>
        </div>
    </div>
</header>

<!-- Full-Screen Glassmorphism Menu Overlay -->
<div class="menu-overlay" id="menuOverlay">
    <div class="menu-backdrop" onclick="document.getElementById('menuOverlay').classList.remove('active');"></div>
    <div class="menu-panel">
        <div class="menu-header">
            <a href="{{ route('home') }}" class="menu-logo">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo HMS" class="logo-mark" style="height: 32px; width: auto;" />
            </a>
            <button class="menu-close-btn" onclick="document.getElementById('menuOverlay').classList.remove('active');" aria-label="Close menu">✕</button>
        </div>

        <div class="menu-columns-grid">
            <!-- Col 1: Ecosystem & Solutions -->
            <details class="menu-accordion-item" open>
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Operating Ecosystem</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ route('solutions.hotels') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Hotel &amp; Room Bookings</span></a>
                    <a href="{{ route('solutions.restaurant') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Restaurant &amp; Bar POS</span></a>
                    <a href="{{ route('solutions.bar') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Bar &amp; Liquor System</span></a>
                    <a href="{{ route('solutions.banquet') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Banquet &amp; Event BEO</span></a>
                    <a href="{{ route('solutions.resort') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Resort Management</span></a>
                    <a href="{{ route('marketing.show', 'analytics-dashboard') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Live Revenue Analytics</span></a>
                </div>
            </details>

            <!-- Col 2: Company & Apps -->
            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Company &amp; Apps</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ route('marketing.show', 'about') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">About PixelGo</span></a>
                    <a href="{{ route('marketing.show', 'mission') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Our Mission</span></a>
                    <a href="{{ route('marketing.show', 'careers') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Careers</span></a>
                    <a href="{{ route('marketing.show', 'mobile-app') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Flutter Mobile Staff App</span></a>
                    <a href="{{ route('marketing.show', 'support-center') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Help &amp; Support Center</span></a>
                    <a href="{{ route('contact') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Contact Us</span></a>
                </div>
            </details>

            <!-- Col 3: Portals & Access -->
            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Portals &amp; Access</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ route('owner.login') }}" class="menu-link-item highlight-brand"><span class="link-bullet">&rarr;</span><span class="link-title">Vendor / Owner Login</span></a>
                    <a href="{{ route('vendor.request') }}" class="menu-link-item"><span class="link-bullet">&rarr;</span><span class="link-title">Register Business (14-Day Free)</span></a>
                    <a href="{{ route('marketing.show', 'partner-program') }}" class="menu-link-item"><span class="link-bullet">&rarr;</span><span class="link-title">Reseller Partner Program</span></a>
                    <a href="{{ route('owner.login') }}" class="menu-link-item"><span class="link-bullet">&rarr;</span><span class="link-title">Reseller Partner Login</span></a>
                </div>
            </details>

            <!-- Col 4: Legal & Compliance -->
            <details class="menu-accordion-item">
                <summary class="menu-accordion-summary">
                    <span class="menu-col-title">Legal &amp; Compliance</span>
                    <span class="acc-toggle-icon"></span>
                </summary>
                <div class="menu-links-list">
                    <a href="{{ url('policy/privacy-policy') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Privacy Policy</span></a>
                    <a href="{{ url('policy/terms-and-conditions') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Terms &amp; Conditions</span></a>
                    <a href="{{ url('policy/refund-policy') }}" class="menu-link-item js-menu-link" onclick="document.getElementById('menuOverlay').classList.remove('active');"><span class="link-bullet">&rarr;</span><span class="link-title">Refund &amp; Cancellation Policy</span></a>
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
            if (!wasActive) { wrap.classList.add('active'); }
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.header-dropdown-wrap')) {
            document.querySelectorAll('.header-dropdown-wrap').forEach(function(w) { w.classList.remove('active'); });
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

    /* Footer Accordion: Only ONE item open at a time on mobile screens (< 768px) */
    if (window.innerWidth < 768) {
        document.querySelectorAll('.menu-accordion-item').forEach(function(item, idx) {
            if (idx === 0) {
                item.open = true;
            } else {
                item.open = false;
            }
            item.addEventListener('toggle', function() {
                if (this.open) {
                    document.querySelectorAll('.menu-accordion-item').forEach(function(other) {
                        if (other !== item) {
                            other.open = false;
                        }
                    });
                }
            });
        });
    }
});
</script>
