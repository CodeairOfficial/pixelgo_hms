@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">OUR MISSION</div>
    <h1 class="subpage-title">Eliminating <span>Revenue Leakage</span> Across India</h1>
    <p class="subpage-subtitle">We empower hotel owners, restaurant managers, and event venue directors with software that protects every rupee, automates daily workflows, and delivers world-class guest experiences.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2.5rem;">
        <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Partner With PixelGo &rarr;</a>
        <a href="{{ route('contact') }}" class="subpage-btn-secondary">Speak to an Architect</a>
    </div>

    <div style="max-width: 1000px; margin: 0 auto; border-radius: 1.5rem; overflow: hidden; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <img src="{{ asset('assets/templates/basic/new_landing/images/modern_interior.png') }}" alt="PixelGo HMS Mission & Core Vision" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) OUR MANIFESTO -->
<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">THE ZERO LEAKAGE MANIFESTO</div>
            <h2 class="subpage-heading">Protecting Every Rupee Earned By Hospitality Businesses</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                In traditional hotel operations, up to 25% of net profit quietly disappears due to unbilled room service orders, unrecorded bar peg pours, double-booked banquet halls, and manual accounting mistakes.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                Our mission is to replace chaotic paper tickets and clunky legacy software with a single real-time cloud engine that enforces accountability at every touchpoint.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-shield-virus"></i></div>
                <h3 class="subpage-card-title">Zero Unbilled Folios</h3>
                <p class="subpage-card-desc">Every order placed anywhere on property is automatically synced to the guest room folio instantly.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-gauge-high"></i></div>
                <h3 class="subpage-card-title">Real-Time Operational P&amp;L</h3>
                <p class="subpage-card-desc">Give business owners live financial visibility on their smartphones 24/7 without waiting for end-of-month audits.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3) 6 CORE MISSION VALUES -->
<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">6 Core Commitments Driving Our Mission</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">How we measure our product engineering standard every day.</p>
    
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                <h3 class="subpage-card-title">Built For Indian Hospitality</h3>
                <p class="subpage-card-desc">Tailored to Indian GST tax brackets, SAC billing codes, state excise liquor laws, and C-Form police requirements.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-bolt"></i></div>
                <h3 class="subpage-card-title">Sub-Second Execution</h3>
                <p class="subpage-card-desc">Front desk check-ins, KOT kitchen printing, and room charge syncs execute in less than 1 second.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-mobile-retro"></i></div>
                <h3 class="subpage-card-title">Mobile Staff Empowerment</h3>
                <p class="subpage-card-desc">Eliminate desk lock-in by providing waiters, housekeepers, and receptionists with native Flutter mobile apps.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-vault"></i></div>
                <h3 class="subpage-card-title">Data Sovereignty &amp; Privacy</h3>
                <p class="subpage-card-desc">Full compliance with India's DPDP Act 2023 ensuring guest data privacy and encrypted storage.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-headset"></i></div>
                <h3 class="subpage-card-title">24/7 Dedicated Support</h3>
                <p class="subpage-card-desc">Direct 14-minute response guarantee for operational queries via WhatsApp, phone, and ticketing.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                <h3 class="subpage-card-title">Continuous Cloud Updates</h3>
                <p class="subpage-card-desc">Weekly feature enhancements rolled out automatically to all vendor accounts with zero downtime.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4) MISSION IMPACT METRICS -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">OPERATIONAL IMPACT</div>
        <h2 class="subpage-heading" style="color: #ffffff;">Target Metrics We Deliver To Clients</h2>
    </div>

    <div class="subpage-grid">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">25%</div>
            <h3 class="subpage-card-title">Average Profit Recovery</h3>
            <p class="subpage-card-desc">Captured by eliminating unbilled restaurant meals, unrecorded bar pours, and manual booking errors.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">&lt;45s</div>
            <h3 class="subpage-card-title">Express Check-In Speed</h3>
            <p class="subpage-card-desc">Instant document scanning and auto-filled KYC paperwork reduces guest lobby wait times dramatically.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">100%</div>
            <h3 class="subpage-card-title">Real-Time Data Sync</h3>
            <p class="subpage-card-desc">Zero delay between POS order entry, kitchen KOT execution, and final room departure invoice settlement.</p>
        </div>
    </div>
</section>

<!-- 5) UNIVERSAL TESTIMONIALS SECTION -->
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

<!-- 6) FINAL CTA BANNER -->
<section class="subpage-card-section dark-mode" style="text-align: center;">
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">JOIN OUR MISSION</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Eliminate Revenue Leakage At Your Property?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your PixelGo HMS workspace today with zero upfront hardware costs.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
