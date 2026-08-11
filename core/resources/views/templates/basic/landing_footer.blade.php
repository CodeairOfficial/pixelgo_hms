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
        <button class="btn-pill variant-light js-book-visit-btn reveal-inview" style="transition-delay: 150ms;">
            <span style="color: #080c19 !important; font-weight: 700 !important;">Register Business</span>
            <svg class="js-hover-svg-arrow" viewBox="0 0 24 24" fill="none" stroke="#080c19" stroke-width="2" stroke-linecap="round">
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

        <!-- Links column 1 -->
        <div class="footer-nav-col">
            <details class="footer-acc-box" open>
                <summary class="footer-acc-header"><span class="footer-nav-title">Product</span><span class="f-acc-icon"></span></summary>
                <ul class="footer-nav-list">
                    <li><a href="#modules">Hotel Management</a></li>
                    <li><a href="#modules">Restaurant POS</a></li>
                    <li><a href="#modules">Bar System</a></li>
                    <li><a href="#modules">Banquet &amp; Events</a></li>
                    <li><a href="#modules">Resort Management</a></li>
                    <li><a href="#mobile">Mobile App</a></li>
                </ul>
            </details>
        </div>

        <!-- Links column 2 -->
        <div class="footer-nav-col">
            <details class="footer-acc-box" open>
                <summary class="footer-acc-header"><span class="footer-nav-title">Company</span><span class="f-acc-icon"></span></summary>
                <ul class="footer-nav-list">
                    <li><a href="#about">About PixelGo</a></li>
                    <li><a href="#mission">Our Mission</a></li>
                    <li><a href="#careers">Careers</a></li>
                    <li><a href="#partner">Partner Program</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </details>
        </div>

        <!-- Links column 3 -->
        <div class="footer-nav-col">
            <details class="footer-acc-box" open>
                <summary class="footer-acc-header"><span class="footer-nav-title">Get Started</span><span class="f-acc-icon"></span></summary>
                <ul class="footer-nav-list">
                    <li><a href="#register" class="js-book-visit-btn">Register Business</a></li>
                    <li><a href="{{ route('owner.login') }}">Business Login</a></li>
                    <li><a href="#partner">Reseller Register</a></li>
                    <li><a href="#partner">Reseller Login</a></li>
                </ul>
            </details>
        </div>

        <!-- Links column 4 -->
        <div class="footer-nav-col">
            <details class="footer-acc-box" open>
                <summary class="footer-acc-header"><span class="footer-nav-title">Partner Integrations</span><span class="f-acc-icon"></span></summary>
                <ul class="footer-nav-list font-light" style="color: rgba(255,255,255,0.4)">
                    <li>Platform Integrations</li>
                    <li>Ambassador Program</li>
                    <li>PixelGo Horizon</li>
                </ul>
            </details>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap: 1rem; align-items:center;">
            <span>© {{ date('Y') }} PixelGo HMS. All Rights Reserved.</span>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="#terms">Terms of Service</a>
                <a href="#privacy">Privacy Policy</a>
                <a href="#security">Data Security</a>
                <a href="#cookie">Cookie Policy</a>
            </div>
        </div>
        <p style="color: rgba(255,255,255,0.3); line-height: 1.4; margin-top: 1rem;">
            PixelGo is an independent hospitality software developer. PixelGo partners with many brands, but makes no claims upon their trademarks. All trademarks contained herein belong to their respective owners and registrations.
        </p>

        <div class="footer-badges" style="display:flex; gap: 1rem; align-items:center;">
            <img src="{{ asset('assets/templates/basic/new_landing/pci-logo.png') }}" alt="PCI DSS Compliant" style="height: 40px; object-fit: contain;">
            <img src="{{ asset('assets/templates/basic/new_landing/ssl-logo.png') }}" alt="SSL Secure" style="height: 40px; object-fit: contain;">
        </div>
    </div>
</footer>