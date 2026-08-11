<!-- Footer (Restored Original Clean Layout) -->
<footer id="contact" style="background: #080c19; color: #ffffff !important; padding: 4rem 0 2rem 0; border-top: 1px solid rgba(255,255,255,0.1);">
    <div class="footer-cta-band" style="max-width: 1200px; margin: 0 auto 3rem auto; padding: 2.5rem; background: linear-gradient(135deg, rgba(76,111,255,0.15), rgba(255,255,255,0.03)); border: 1px solid rgba(255,255,255,0.15); border-radius: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
        <div>
            <div class="eyebrow tone-light" style="color: #4C6FFF !important; font-weight: 700;">Get started today</div>
            <p class="footer-cta-title" id="footerCtaTitle" style="color: #ffffff !important; font-size: clamp(1.6rem, 4vw, 2.5rem); font-weight: 700; margin: 6px 0 0 0; word-break: break-word;">Ready to Unify Your Property?</p>
        </div>
        <a href="{{ url('register-your-business') }}" class="btn-pill variant-light js-book-visit-btn" style="background: #4C6FFF !important; color: #ffffff !important; font-weight: 600 !important; padding: 12px 28px; border-radius: 99px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <span>Get Started Free</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </a>
    </div>

    <div class="footer-grid" style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; padding: 0 1.5rem;">
        <!-- Brand column -->
        <div class="footer-brand-col">
            <div class="footer-logo" style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                <img src="https://pixelgo.live/assets/images/logo_icon/logo.png" alt="PixelGo" class="logo-mark" style="height: 40px; width: auto;" />
            </div>
            <p class="footer-blurb" style="color: rgba(255,255,255,0.8) !important; font-size: 0.88rem; line-height: 1.6;">Turn your PMS into an intelligent growth engine. Designed from scratch for modern Indian hospitality properties.</p>
        </div>

        <!-- Links column 1 -->
        <div class="footer-nav-col">
            <span class="footer-nav-title" style="font-weight: 700; color: #ffffff !important; font-size: 1rem; display: block; margin-bottom: 1rem;">Product</span>
            <ul class="footer-nav-list" style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
                <li><a href="{{ route('solutions.hotels') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Hotel Management</a></li>
                <li><a href="{{ route('solutions.restaurant') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Restaurant POS</a></li>
                <li><a href="{{ route('solutions.bar') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Bar System</a></li>
                <li><a href="{{ route('solutions.banquet') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Banquet &amp; Events</a></li>
                <li><a href="{{ route('solutions.resort') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Resort Management</a></li>
                <li><a href="{{ route('home') }}#mobile" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Mobile App</a></li>
            </ul>
        </div>

        <!-- Links column 2 -->
        <div class="footer-nav-col">
            <span class="footer-nav-title" style="font-weight: 700; color: #ffffff !important; font-size: 1rem; display: block; margin-bottom: 1rem;">Company</span>
            <ul class="footer-nav-list" style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
                <li><a href="{{ url('/about') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">About PixelGo</a></li>
                <li><a href="{{ url('/mission') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Our Mission</a></li>
                <li><a href="{{ url('/careers') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Careers</a></li>
                <li><a href="{{ url('/partner-program') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Partner Program</a></li>
                <li><a href="{{ url('contact') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Contact</a></li>
            </ul>
        </div>

        <!-- Links column 3 -->
        <div class="footer-nav-col">
            <span class="footer-nav-title" style="font-weight: 700; color: #ffffff !important; font-size: 1rem; display: block; margin-bottom: 1rem;">Get Started</span>
            <ul class="footer-nav-list" style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
                <li><a href="{{ url('register-your-business') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Register Business</a></li>
                <li><a href="{{ route('owner.login') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Business Login</a></li>
                <li><a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Reseller Register</a></li>
                <li><a href="{{ route('contact') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.88rem;">Reseller Login</a></li>
            </ul>
        </div>

        <!-- Links column 4 -->
        <div class="footer-nav-col">
            <span class="footer-nav-title" style="font-weight: 700; color: #ffffff !important; font-size: 1rem; display: block; margin-bottom: 1rem;">Partner Integrations</span>
            <ul class="footer-nav-list" style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; color: rgba(255,255,255,0.6); font-size: 0.88rem;">
                <li>Platform Integrations</li>
                <li>Ambassador Program</li>
                <li>PixelGo Horizon</li>
            </ul>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="footer-bottom" style="max-width: 1200px; margin: 3rem auto 0 auto; padding: 1.5rem 1.5rem 0 1.5rem; border-top: 1px solid rgba(255,255,255,0.12);">
        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap: 1rem; align-items:center;">
            <span style="color: rgba(255,255,255,0.85) !important; font-size: 0.82rem;">© {{ date('Y') }} PixelGo HMS. All Rights Reserved.</span>
            <div style="display: flex; gap: 1.25rem; flex-wrap: wrap;">
                <a href="{{ route('policy.pages', 'terms-of-service') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.82rem;">Terms of Service</a>
                <a href="{{ route('policy.pages', 'privacy-policy') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.82rem;">Privacy Policy</a>
                <a href="{{ route('policy.pages', 'terms-of-service') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.82rem;">Data Security</a>
                <a href="{{ route('cookie.policy') }}" style="color: rgba(255,255,255,0.85) !important; text-decoration: none; font-size: 0.82rem;">Cookie Policy</a>
            </div>
        </div>
        <p style="color: rgba(255,255,255,0.4); line-height: 1.5; margin-top: 1rem; font-size: 0.78rem;">
            PixelGo is an independent hospitality software developer. PixelGo partners with many brands, but makes no claims upon their trademarks. All trademarks contained herein belong to their respective owners and registrations.
        </p>
    </div>
</footer>