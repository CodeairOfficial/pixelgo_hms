<footer id="contact" style="background: #080c19; color: #ffffff !important;">
    <div class="footer-cta-band">
        <div>
            <div class="eyebrow tone-light" style="color: #4C6FFF !important;">Get started today</div>
            <p class="footer-cta-title" id="footerCtaTitle" style="color: #ffffff !important;">Ready to Unify Your Property?</p>
        </div>
        <button class="btn-pill variant-light js-book-visit-btn reveal-inview" style="transition-delay: 150ms;">
            <span>Register Business</span>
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
            <p class="footer-blurb" style="color: #ffffff !important; opacity: 0.9;">Turn your PMS into an intelligent growth engine. Designed from scratch for modern Indian hospitality properties.</p>
        </div>

        <!-- Links column 1: Products -->
        <div class="footer-nav-col">
            <details class="footer-accordion" open>
                <summary class="footer-accordion-header"><span class="footer-nav-title" style="color: #ffffff !important;">Products</span></summary>
                <ul class="footer-nav-list">
                    <li><a href="#modules" style="color: #ffffff !important;">Hotel Management System</a></li>
                    <li><a href="#modules" style="color: #ffffff !important;">Restaurant &amp; Café POS</a></li>
                    <li><a href="#modules" style="color: #ffffff !important;">Bar &amp; Liquor POS</a></li>
                    <li><a href="#modules" style="color: #ffffff !important;">Banquet &amp; Events BEO</a></li>
                    <li><a href="#modules" style="color: #ffffff !important;">Resort Management</a></li>
                    <li><a href="#mobile" style="color: #ffffff !important;">Flutter Mobile App</a></li>
                </ul>
            </details>
        </div>

        <!-- Links column 2: Company -->
        <div class="footer-nav-col">
            <details class="footer-accordion" open>
                <summary class="footer-accordion-header"><span class="footer-nav-title" style="color: #ffffff !important;">Company</span></summary>
                <ul class="footer-nav-list">
                    <li><a href="#about" style="color: #ffffff !important;">About PixelGo</a></li>
                    <li><a href="#features" style="color: #ffffff !important;">Why Switch</a></li>
                    <li><a href="#partner" style="color: #ffffff !important;">Partner Program</a></li>
                    <li><a href="#contact" style="color: #ffffff !important;">Contact Us</a></li>
                </ul>
            </details>
        </div>

        <!-- Links column 3: Get Started & Portals -->
        <div class="footer-nav-col">
            <details class="footer-accordion" open>
                <summary class="footer-accordion-header"><span class="footer-nav-title" style="color: #ffffff !important;">Get Started</span></summary>
                <ul class="footer-nav-list">
                    <li><a href="#register" class="js-book-visit-btn" style="color: #ffffff !important;">Register Business</a></li>
                    <li><a href="{{ route('owner.login') }}" style="color: #ffffff !important;">Vendor Login</a></li>
                    <li><a href="#partner" style="color: #ffffff !important;">Reseller Register</a></li>
                    <li><a href="{{ route('owner.login') }}" style="color: #ffffff !important;">Reseller Login</a></li>
                </ul>
            </details>
        </div>

        <!-- Links column 4: Legal & Compliance -->
        <div class="footer-nav-col">
            <details class="footer-accordion" open>
                <summary class="footer-accordion-header"><span class="footer-nav-title" style="color: #ffffff !important;">Legal &amp; Policies</span></summary>
                <ul class="footer-nav-list">
                    <li><a href="#privacy" style="color: #ffffff !important;">Privacy Policy</a></li>
                    <li><a href="#terms" style="color: #ffffff !important;">Terms of Service</a></li>
                    <li><a href="#refund" style="color: #ffffff !important;">Refund Policy</a></li>
                    <li><a href="#disclaimer" style="color: #ffffff !important;">Disclaimer</a></li>
                    <li><a href="#security" style="color: #ffffff !important;">DPDP Act Compliance</a></li>
                </ul>
            </details>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom" style="border-top: 1px solid rgba(255,255,255,0.12); padding-top: 1.5rem; margin-top: 2rem;">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap: 1rem; align-items:center;">
            <span style="color: #ffffff !important;">© {{ date('Y') }} PixelGo HMS. All Rights Reserved.</span>
            <div style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
                <a href="#privacy" style="color: #ffffff !important;">Privacy Policy</a>
                <a href="#terms" style="color: #ffffff !important;">Terms of Service</a>
                <a href="#refund" style="color: #ffffff !important;">Refund Policy</a>
                <a href="#disclaimer" style="color: #ffffff !important;">Disclaimer</a>
            </div>
        </div>
        <p style="color: rgba(255,255,255,0.85) !important; line-height: 1.4; margin-top: 1rem; font-size: 0.78rem;">
            PixelGo is an independent hospitality software developer. All trademarks contained herein belong to their respective owners.
        </p>
    </div>
</footer>