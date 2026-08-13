@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO BANQUET SUITE</div>
    <h1 class="subpage-title">Banquet &amp; Event <span>BEO Management</span></h1>
    <p class="subpage-subtitle">Seamless event booking, BEO creation, venue calendar management, advance deposit tracking, and catering cost analysis for halls and lawns.</p>
    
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
        <img src="{{ asset('assets/templates/basic/new_landing/images/society_exterior.png') }}" alt="PixelGo Banquet & Event BEO Suite" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) OVERVIEW & PROBLEM VS SOLUTION -->
<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">EVENT OPERATIONAL CLARITY</div>
            <h2 class="subpage-heading">Eliminate Double-Bookings &amp; BEO Communication Gaps</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                Managing weddings, corporate galas, and lawn receptions requires pin-point coordination between event managers, kitchen chefs, decorators, and billing teams. Miscommunicated guest counts or menu revisions ruin event experiences.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                PixelGo Banquet Suite generates standardized digital BEO sheets, locks venue dates in a real-time availability matrix, and tracks milestone advance payments.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-calendar-circle-check"></i></div>
                <h3 class="subpage-card-title">Conflict-Free Venue Grid</h3>
                <p class="subpage-card-desc">Visual calendar matrix for multi-hall and open lawn availability with tentative hold rules and booking locks.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-file-contract"></i></div>
                <h3 class="subpage-card-title">Instant Digital BEO Sheets</h3>
                <p class="subpage-card-desc">Auto-generate professional Banquet Event Orders detailing food menu, seating layout, AV equipment, and staff schedule.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3) CORE CAPABILITIES GRID (6 DETAILED MODULE CARDS) -->
<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">6 Banquet Capabilities Built For Event Venues</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">Designed for hotel banquets, standalone convention halls, party lawns, and wedding venues.</p>
    
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                <h3 class="subpage-card-title">Advance Deposit &amp; Milestone Billing</h3>
                <p class="subpage-card-desc">Track booking advances, security deposits, interim payments, and final GST invoice generation upon event completion.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-utensils"></i></div>
                <h3 class="subpage-card-title">Catering Headcount &amp; Plate Pricing</h3>
                <p class="subpage-card-desc">Configure per-plate pricing models, minimum guaranteed pax limits, extra guest billing rates, and customized food menus.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-truck-ramp-box"></i></div>
                <h3 class="subpage-card-title">External Vendor Coordination</h3>
                <p class="subpage-card-desc">Share event setup guidelines and timing schedules directly with decorators, sound engineers, and flower vendors.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-clipboard-check"></i></div>
                <h3 class="subpage-card-title">Event Day Checklist Alerts</h3>
                <p class="subpage-card-desc">Mobile alerts sent to banquet manager and executive chef for prep milestones 2 hours before guest arrival.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-chart-pie"></i></div>
                <h3 class="subpage-card-title">Event Costing &amp; Margin Analysis</h3>
                <p class="subpage-card-desc">Calculate net profit margins per event based on raw food cost, hall rental, staff overtime, and venue electricity usage.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-hotel"></i></div>
                <h3 class="subpage-card-title">Guest Room Block Integration</h3>
                <p class="subpage-card-desc">Link wedding banquet bookings with hotel room block allocations for seamless guest group check-in and master billing.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4) OPERATIONAL WORKFLOW STEP-BY-STEP -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">BANQUET WORKFLOW</div>
        <h2 class="subpage-heading" style="color: #ffffff;">Event Operations Workflow In 3 Steps</h2>
    </div>

    <div class="subpage-grid">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">01</div>
            <h3 class="subpage-card-title">Inquiry &amp; Date Hold</h3>
            <p class="subpage-card-desc">Event manager logs client inquiry, checks hall matrix, issues quotation, and secures advance deposit.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">02</div>
            <h3 class="subpage-card-title">BEO Generation &amp; Department Sync</h3>
            <p class="subpage-card-desc">Final menu and setup details are published in a digital BEO shared with kitchen, service, and decorator teams.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">03</div>
            <h3 class="subpage-card-title">Event Execution &amp; Final Settlement</h3>
            <p class="subpage-card-desc">Pax headcount is verified, extra plates are added, and final GST tax invoice is settled with advance deduction.</p>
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
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Banquet &amp; Event Business With PixelGo?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your venue calendar and BEO templates in under 10 minutes.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
