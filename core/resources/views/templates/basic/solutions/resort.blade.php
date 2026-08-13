@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO RESORT ENGINE</div>
    <h1 class="subpage-title">Resort &amp; Villa <span>Hospitality Platform</span></h1>
    <p class="subpage-subtitle">Unified multi-outlet resort management, activity scheduling, spa POS, villa maintenance, and all-inclusive package tracking for luxury properties.</p>
    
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
        <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_3_1786214590813.png') }}" alt="PixelGo Resort & Villa Hospitality Engine" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) OVERVIEW & PROBLEM VS SOLUTION -->
<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">EXPANSIVE LUXURY OPERATIONS</div>
            <h2 class="subpage-heading">Sync Multi-Outlet Resort Revenue Across Sprawling Acreage</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                Resorts span multiple acres with cottages, pool bars, wellness spas, adventure activity desks, and multiple dining venues. Keeping guest folios updated across isolated outlets leads to unbilled guest departures and revenue loss.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                PixelGo connects every resort point-of-sale directly to the guest room folio over cloud mobile apps with instant digital verification.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-umbrella-beach"></i></div>
                <h3 class="subpage-card-title">Activity &amp; Spa Scheduler</h3>
                <p class="subpage-card-desc">Schedule spa therapists, pool cabana rentals, water sports, and guided excursions on a visual grid.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-gift"></i></div>
                <h3 class="subpage-card-title">All-Inclusive Package Engine</h3>
                <p class="subpage-card-desc">Track meal plan inclusions (CP, MAP, AP), complimentary drink tokens, and extra activity add-ons automatically.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3) CORE CAPABILITIES GRID (6 DETAILED MODULE CARDS) -->
<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">6 Resort Capabilities Built For Experiential Stays</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">Engineered for beach resorts, mountain retreats, heritage palaces, and luxury villa estates.</p>
    
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-house-chimney-window"></i></div>
                <h3 class="subpage-card-title">Villa &amp; Cottage Grid Management</h3>
                <p class="subpage-card-desc">Manage geographically spread-out accommodations with buggy dispatch requests and maintenance logs.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-spa"></i></div>
                <h3 class="subpage-card-title">Wellness Spa &amp; Salon POS</h3>
                <p class="subpage-card-desc">Therapist commission tracking, treatment room availability, and instant package room folio posting.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-person-swimming"></i></div>
                <h3 class="subpage-card-title">Poolside &amp; Cabana Wireless POS</h3>
                <p class="subpage-card-desc">Staff punch poolside drink and snack orders on rugged mobile handhelds straight to the bar KOT printer.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-car-side"></i></div>
                <h3 class="subpage-card-title">Golf Cart &amp; Buggy Dispatch</h3>
                <p class="subpage-card-desc">Guest shuttle requests logged via mobile app, notifying buggy drivers with real-time villa pickup coordinates.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-heart-pulse"></i></div>
                <h3 class="subpage-card-title">Guest Preference Profile CRM</h3>
                <p class="subpage-card-desc">Record dietary preferences, anniversary dates, pillow choices, and allergic sensitivities for personalized luxury service.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-tree"></i></div>
                <h3 class="subpage-card-title">Adventure &amp; Excursion Tickets</h3>
                <p class="subpage-card-desc">Issue digital QR tickets for ATV rides, zipline, boat cruises, and nature walks linked to master billing.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4) OPERATIONAL WORKFLOW STEP-BY-STEP -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">RESORT WORKFLOW</div>
        <h2 class="subpage-heading" style="color: #ffffff;">Luxury Resort Guest Journey In 3 Steps</h2>
    </div>

    <div class="subpage-grid">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">01</div>
            <h3 class="subpage-card-title">VIP Arrival &amp; Cottage Check-In</h3>
            <p class="subpage-card-desc">Guest arrives, welcome drink token is registered, and digital KYC is completed on mobile tablet in-villa.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">02</div>
            <h3 class="subpage-card-title">Multi-Outlet Activity &amp; Spa Enjoyment</h3>
            <p class="subpage-card-desc">Guest enjoys spa, poolside bar, and excursions; all charges automatically sync to master room folio.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">03</div>
            <h3 class="subpage-card-title">Express Departure &amp; Folio Email</h3>
            <p class="subpage-card-desc">Single itemized statement is settled, and detailed GST tax invoice is emailed automatically.</p>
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
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Resort &amp; Villa Property With PixelGo?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your resort outlets and villa accommodations in under 10 minutes.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
