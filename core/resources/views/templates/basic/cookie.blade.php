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

<!-- 2) MAIN COOKIE DOCUMENT CARD -->
<section class="subpage-card-section">
    <div style="background: #ffffff; padding: 3rem; border-radius: 2rem; border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 20px 50px rgba(0,0,0,0.04); color: #334155; line-height: 1.8;">
        <h2 style="font-size: 1.75rem; font-weight: 800; color: #080c19; margin-bottom: 1rem;">1. What Are Cookies?</h2>
        <p style="margin-bottom: 1.5rem;">Cookies are small text files placed on your browser or device when accessing web applications. PixelGo HMS uses cookies strictly to maintain secure staff authentication sessions, save language choices, and prevent cross-site request forgery (CSRF) security vulnerabilities.</p>

        <h2 style="font-size: 1.75rem; font-weight: 800; color: #080c19; margin-bottom: 1rem; margin-top: 2rem;">2. Strictly Necessary Operational Cookies</h2>
        <p style="margin-bottom: 1.5rem;">Essential cookies are mandatory for the operation of the PixelGo POS and front-desk portal. These cookies enable staff login sessions, cashier shift balancing state, and POS shopping cart persistence.</p>

        <h2 style="font-size: 1.75rem; font-weight: 800; color: #080c19; margin-bottom: 1rem; margin-top: 2rem;">3. Performance &amp; Analytics Cookies</h2>
        <p style="margin-bottom: 1.5rem;">Performance cookies help us measure server response times, load balancing efficiency, and UI interaction performance across viewports. All analytics data is anonymized and processed without storing personally identifiable information (PII).</p>

        <h2 style="font-size: 1.75rem; font-weight: 800; color: #080c19; margin-bottom: 1rem; margin-top: 2rem;">4. Managing Consent &amp; Browser Settings</h2>
        <p style="margin-bottom: 1.5rem;">Users can modify cookie preferences at any time through our DPDP Consent Banner or by adjusting browser settings. Please note that disabling essential cookies will restrict access to staff POS and owner dashboard functions.</p>

        <h2 style="font-size: 1.75rem; font-weight: 800; color: #080c19; margin-bottom: 1rem; margin-top: 2rem;">5. Third-Party Integration Cookies</h2>
        <p style="margin-bottom: 1.5rem;">PixelGo HMS integrates secure third-party payment gateways (Razorpay, Stripe) and Google Maps API for property location verification. These services issue encrypted tokens necessary to process financial settlements safely.</p>

        <h2 style="font-size: 1.75rem; font-weight: 800; color: #080c19; margin-bottom: 1rem; margin-top: 2rem;">6. Contact Privacy Team</h2>
        <p style="margin-bottom: 1.5rem;">If you have any questions regarding our cookie practices, please email <a href="mailto:privacy@pixelgo.live" style="color:#4C6FFF; font-weight:700;">privacy@pixelgo.live</a>.</p>
    </div>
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
