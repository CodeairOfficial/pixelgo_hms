{{-- 
  ==========================================================================
  PRESERVED EXISTING FOOTER (SAFE FOR FUTURE USE AS REQUESTED BY USER)
  Old Footer View File: resources/views/templates/basic/cb_footer.blade.php
  ==========================================================================
--}}

<!-- 12) Footer matching 100% of new-design/index.html -->
<footer id="contact">
    <div class="footer-cta-band">
        <div>
            <div class="eyebrow tone-light">Get started today</div>
            <p class="footer-cta-title" id="footerCtaTitle">Ready to Unify</p>
        </div>
        <button class="btn-pill variant-light js-book-visit-btn">
            <span><span style="color: #080c19 !important; font-weight: 700 !important;">Register Business</span></span>
            <svg class="js-hover-svg-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
        </button>
    </div>

    <div class="footer-grid">
        <!-- Brand column -->
        <div class="footer-brand-col">
            <div class="footer-logo" style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo" class="logo-mark" style="height: 40px; width: auto;" />
            </div>
            <p class="footer-blurb">Turn your PMS into an intelligent growth engine. Designed from scratch for modern Indian hospitality properties.</p>
        </div>

        <!-- Links column 1: Product Solutions -->
        <div class="footer-nav-col">
            <span class="footer-nav-title">Product Solutions</span>
            <ul class="footer-nav-list">
                <li><a href="{{ route('solutions.hotels') }}">Hotel &amp; Room Bookings</a></li>
                <li><a href="{{ route('solutions.restaurant') }}">Restaurant POS &amp; KOT</a></li>
                <li><a href="{{ route('solutions.bar') }}">Bar &amp; Liquor System</a></li>
                <li><a href="{{ route('solutions.banquet') }}">Banquet &amp; Event BEO</a></li>
                <li><a href="{{ route('solutions.resort') }}">Resort Management</a></li>
                <li><a href="{{ route('marketing.show', 'mobile-app') }}">Flutter Mobile Staff App</a></li>
                <li><a href="{{ route('marketing.show', 'analytics-dashboard') }}">Live Revenue Analytics</a></li>
            </ul>
        </div>

        <!-- Links column 2: Company -->
        <div class="footer-nav-col">
            <span class="footer-nav-title">Company</span>
            <ul class="footer-nav-list">
                <li><a href="{{ route('marketing.show', 'about') }}">About PixelGo</a></li>
                <li><a href="{{ route('marketing.show', 'mission') }}">Our Mission</a></li>
                <li><a href="{{ route('marketing.show', 'careers') }}">Careers</a></li>
                <li><a href="{{ route('marketing.show', 'partner-program') }}">Partner Program</a></li>
                <li><a href="{{ route('marketing.show', 'support-center') }}">Support Center</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </div>

        <!-- Links column 3: Get Started & Access -->
        <div class="footer-nav-col">
            <span class="footer-nav-title">Get Started &amp; Access</span>
            <ul class="footer-nav-list">
                <li><a href="{{ route('vendor.request') }}"><span style="color: #080c19 !important; font-weight: 700 !important;">Register Business (14-Day Free)</span></a></li>
                <li><a href="{{ route('owner.login') }}">Vendor / Owner Login</a></li>
                <li><a href="{{ route('marketing.show', 'partner-program') }}">Reseller Partner Register</a></li>
                <li><a href="{{ route('owner.login') }}">Reseller Partner Login</a></li>
            </ul>
        </div>

        <!-- Links column 4: Legal & Compliance -->
        <div class="footer-nav-col">
            <span class="footer-nav-title">Legal &amp; Compliance</span>
            <ul class="footer-nav-list">
                <li><a href="{{ url('policy/privacy-policy') }}">Privacy Policy</a></li>
                <li><a href="{{ url('policy/terms-and-conditions') }}">Terms &amp; Conditions</a></li>
                <li><a href="{{ url('policy/refund-policy') }}">Refund &amp; Cancellation</a></li>
                <li><a href="{{ route('cookie.policy') }}">Cookie Policy</a></li>
                <li><a href="{{ route('dpdp.mydata') }}">DPDP Act &amp; Data Security</a></li>
            </ul>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
        <div class="footer-bottom-main-row">
            <span class="footer-copyright-text">© {{ date('Y') }} PixelGo HMS. All Rights Reserved.</span>
            <div class="footer-legal-inline-links">
                <span class="legal-label">Policies —</span>
                <a href="{{ url('policy/terms-and-conditions') }}">Terms</a>
                <span class="legal-dot">·</span>
                <a href="{{ url('policy/privacy-policy') }}">Privacy</a>
                <span class="legal-dot">·</span>
                <a href="{{ route('dpdp.mydata') }}">DPDP</a>
                <span class="legal-dot">·</span>
                <a href="{{ route('cookie.policy') }}">Cookie</a>
            </div>
        </div>

        <div class="footer-badges-single-row">
            <img src="{{ asset('assets/templates/basic/new_landing/pci-logo.png') }}" alt="PCI DSS Compliant" class="footer-badge-left">
            <img src="{{ asset('assets/templates/basic/new_landing/ssl-logo.png') }}" alt="SSL Secure" class="footer-badge-right">
        </div>

        <div class="footer-disclaimer-card">
            <p class="footer-disclaimer-text">PixelGo is an independent hospitality software developer. PixelGo partners with many brands, but makes no claims upon their trademarks. All trademarks contained herein belong to their respective owners and registrations.</p>
        </div>
    </div>
</footer>