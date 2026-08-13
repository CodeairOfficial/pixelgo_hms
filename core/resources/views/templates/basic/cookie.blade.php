@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">COOKIE &amp; TRACKING POLICY</div>
    <h1 class="subpage-title">Cookie Policy &amp; <span>Tracking Preferences</span></h1>
    <p class="subpage-subtitle">Official policy guidelines governing web session cookies, security tokens, analytics preferences, and consent controls on PixelGo HMS.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 1.5rem;">
        <span style="background: rgba(255,255,255,0.1); padding: 0.5rem 1.25rem; border-radius: 50px; color: #cbd5e1; font-size: 0.85rem; font-weight: 600;">Effective Date: January 1, 2026</span>
        <span style="background: rgba(76,111,255,0.2); padding: 0.5rem 1.25rem; border-radius: 50px; color: #4C6FFF; font-size: 0.85rem; font-weight: 700;">DPDP Cookie Standards</span>
    </div>
</section>

<!-- 2) SINGLE UN-NESTED DOCUMENT READER CARD -->
<section class="subpage-doc-card">
    <h2>1. Definition &amp; Purpose of Web Cookies</h2>
    <p>Cookies are small encrypted text files stored on your browser or hardware device when accessing PixelGo HMS. PixelGo HMS uses cookies strictly to maintain authenticated staff sessions, store local interface preferences, preserve active cashier shift state, and prevent Cross-Site Request Forgery (CSRF) vulnerabilities.</p>

    <h2>2. Category 1: Strictly Necessary Operational Cookies</h2>
    <p>Essential cookies are mandatory for core system functionality. These cookies enable staff login sessions, active POS shopping cart persistence, thermal printer connection states, and multi-tenant database routing. Disabling these cookies will prevent access to vendor dashboard functions.</p>

    <h2>3. Category 2: Performance &amp; Analytics Cookies</h2>
    <p>Performance cookies allow PixelGo engineering teams to measure server response times, load balancing efficiency, and UI interaction latency across devices. All analytics data is anonymized and processed without recording personally identifiable information (PII).</p>

    <h2>4. Category 3: Security &amp; Fraud Prevention Tokens</h2>
    <p>Security tokens are generated to validate active sessions and audit cashier drawer actions. These tokens expire automatically upon logout or after periods of inactivity to protect property financial ledgers.</p>

    <h2>5. Third-Party Integration Cookies &amp; Tokens</h2>
    <p>PixelGo HMS integrates third-party services including payment aggregators (Razorpay, Stripe) for subscription settlements and Google Maps API for property location verification. These third-party providers issue secure, encrypted session tokens required to complete payment flows.</p>

    <h2>6. User Consent Controls &amp; Browser Management</h2>
    <p>Users can modify cookie preferences at any time through our DPDP Consent Banner or by adjusting browser settings. Please note that restricting strictly necessary cookies will render POS billing and front desk reservation features unavailable.</p>

    <h2>7. Privacy Team Contact Details</h2>
    <p>If you have any questions regarding our cookie implementation or tracking preferences, please email <a href="mailto:privacy@pixelgo.live" style="color:#4C6FFF; font-weight:700;">privacy@pixelgo.live</a>.</p>
</section>

<!-- 3) UNIVERSAL TESTIMONIALS SECTION -->
<section class="testimonials-section" id="testimonials">
    <div>
        <div class="eyebrow tone-dark">What players say</div>
        <h2 class="testimonials-title" id="testimonialsTitle">Loved by Hospitality<br>Leaders Across India</h2>
    </div>

    <ul class="testimonials-grid">
        <li class="reveal-inview">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">We switched from eZee six months ago. The difference is night and day, our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Hans Ojha</div>
                    <div class="author-role">Owner, HRG Hospitality Group, Raipur</div>
                </figcaption>
            </figure>
        </li>
        <li class="reveal-inview" style="transition-delay: 120ms;">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems. Now everything is one screen. Banquet invoices, food orders, room bills, all in one place.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Rajesh Sharma</div>
                    <div class="author-role">GM, The Grand Residency, Nagpur</div>
                </figcaption>
            </figure>
        </li>
        <li class="reveal-inview" style="transition-delay: 240ms;">
            <figure class="testimonial-card js-hover-lift">
                <span class="testimonial-quote-icon">"</span>
                <blockquote class="testimonial-text">The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer is something no other HMS in India offers natively.</blockquote>
                <figcaption class="testimonial-author">
                    <div class="author-name">Pankaj Kumar</div>
                    <div class="author-role">Owner, Shiv Palace Hotels, Indore</div>
                </figcaption>
            </figure>
        </li>
    </ul>
</section>

<!-- 4) FINAL CTA BANNER -->
<section class="subpage-card-section dark-mode" style="text-align: center;">
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">DATA TRANSPARENCY</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Manage Your DPDP Data Rights</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Access your stored data logs or request data erasure via our transparency dashboard.</p>
    <a href="{{ route('dpdp.mydata') }}" class="subpage-btn-primary">Open DPDP My Data Portal &rarr;</a>
</section>
@endsection
