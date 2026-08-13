@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO HOTEL ENGINE</div>
    <h1 class="subpage-title">Hotel &amp; Room <span>Management System</span></h1>
    <p class="subpage-subtitle">Complete front-desk automation, OTA rate distribution, digital room folios, and mobile housekeeping operations engineered for modern Indian hotels.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2.5rem;">
        <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">
            <div class="subpage-btn-text-col">
                <span class="btn-main-title">Register Business</span>
                <span class="btn-subtext">(14-Day Free)</span>
            </div>
            <span class="btn-arrow">&rarr;</span>
        </a>
        <a href="{{ route('contact') }}" class="subpage-btn-secondary">Speak to an Architect</a>
    </div>

    <div style="max-width: 1000px; margin: 0 auto; border-radius: 1.5rem; overflow: hidden; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <img src="{{ asset('assets/templates/basic/new_landing/images/natural_hotel_exterior_1786213500976.png') }}" alt="PixelGo Hotel Management Engine" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) OVERVIEW & PROBLEM VS SOLUTION -->
<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">THE FRONTIER OF HOTEL PMS</div>
            <h2 class="subpage-heading">Eliminate Front-Desk Delays &amp; Unbilled Guest Folios</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                Traditional hotel software keeps front-desk staff tethered to complex desktop terminals. Guests wait in long check-in queues, and room service food orders are routinely missed on guest departure folios.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                PixelGo HMS unifies front desk, housekeeping, and restaurant POS into one real-time cloud engine with instant mobile app sync.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-bolt"></i></div>
                <h3 class="subpage-card-title">&lt; 45 Second Check-in</h3>
                <p class="subpage-card-desc">Scan guest ID documents, auto-fill KYC details, allocate rooms, and issue digital invoices instantly.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-receipt"></i></div>
                <h3 class="subpage-card-title">Zero Unbilled Orders</h3>
                <p class="subpage-card-desc">Every meal ordered from room service or restaurant POS automatically posts to the guest folio in real-time.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3) CORE CAPABILITIES GRID (6 DETAILED MODULE CARDS) -->
<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">6 Enterprise Capabilities Built For Hotels</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">Designed from scratch for independent boutique hotels, luxury resorts, and multi-property chains.</p>
    
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-bed"></i></div>
                <h3 class="subpage-card-title">Triple-Threat Booking Engine</h3>
                <p class="subpage-card-desc">Manage Daily, Hourly transit stays, and Monthly long-term bookings natively in the same calendar without code workarounds.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-id-card"></i></div>
                <h3 class="subpage-card-title">Digital KYC &amp; Police Reporting</h3>
                <p class="subpage-card-desc">Instantly scan Passport, Aadhar, or Driving License via mobile camera and auto-generate C-Form compliant records.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <h3 class="subpage-card-title">Folio &amp; Split GST Billing</h3>
                <p class="subpage-card-desc">Handle corporate credit limits, split bills between roommates, and apply precise SAC code GST tax calculations.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-mobile-screen-button"></i></div>
                <h3 class="subpage-card-title">Housekeeping Mobile App</h3>
                <p class="subpage-card-desc">Housekeepers update room cleaning status on their phones with photo uploads, notifying front desk when rooms are ready.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-chart-line"></i></div>
                <h3 class="subpage-card-title">Dynamic Yield &amp; RevPAR Control</h3>
                <p class="subpage-card-desc">Automate room pricing adjustments based on real-time occupancy thresholds, weekend demand, and seasonal surges.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-shield-halved"></i></div>
                <h3 class="subpage-card-title">Cashier Audit &amp; Shift Balancing</h3>
                <p class="subpage-card-desc">Enforce shift handovers with cashier drawer balancing, supervisor PIN approvals for discounts, and zero audit leakage.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4) OPERATIONAL WORKFLOW STEP-BY-STEP -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">HOW IT WORKS</div>
        <h2 class="subpage-heading" style="color: #ffffff;">Automated Hotel Workflow In 3 Steps</h2>
    </div>

    <div class="subpage-grid">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">01</div>
            <h3 class="subpage-card-title">Seamless Check-In</h3>
            <p class="subpage-card-desc">Front desk staff scan guest ID, assign clean room from live grid, and issue digital keycard access.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">02</div>
            <h3 class="subpage-card-title">Real-Time Service Auto-Posting</h3>
            <p class="subpage-card-desc">Restaurant food, bar beverages, and laundry charges automatically post directly to guest room folio.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">03</div>
            <h3 class="subpage-card-title">Express Checkout &amp; Settlement</h3>
            <p class="subpage-card-desc">Guest reviews itemized single invoice, pays via UPI/Card, and receives instant WhatsApp invoice copy.</p>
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
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">ZERO REVENUE LEAKAGE GUARANTEE</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Hotel Operations With PixelGo?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your hotel workspace in under 10 minutes with automated data migration from legacy PMS servers.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
