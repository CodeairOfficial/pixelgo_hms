@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">ABOUT PIXELGO HMS</div>
    <h1 class="subpage-title">Engineering the <span>Future of Hospitality</span></h1>
    <p class="subpage-subtitle">We are building India's most advanced cloud property management system to eliminate revenue leakage and unify hotel operations under one high-speed platform.</p>
    
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2.5rem;">
        <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Join the PixelGo Network &rarr;</a>
        <a href="{{ route('contact') }}" class="subpage-btn-secondary">Talk to Leadership</a>
    </div>

    <div style="max-width: 1000px; margin: 0 auto; border-radius: 1.5rem; overflow: hidden; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
        <img src="{{ asset('assets/templates/basic/new_landing/images/natural_hotel_interior_1786213525240.png') }}" alt="PixelGo HMS Engineering Team & System Architecture" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) OUR STORY & VISION -->
<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">WHY WE BUILT PIXELGO</div>
            <h2 class="subpage-heading">Legacy Hospitality Software Was Broken. So We Rebuilt It.</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                For decades, Indian hotels operated on fragmented legacy tools built in the early 2000s. Front desk software didn't communicate with restaurant POS, kitchen KOT orders vanished off paper slips, and owners had zero real-time visibility into true profit margins.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                PixelGo was founded with a single mission: engineer a modern, cloud-native hospitality platform that guarantees zero revenue leakage across hotels, restaurants, bars, banquets, and resorts.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-microchip"></i></div>
                <h3 class="subpage-card-title">Cloud-Native Performance</h3>
                <p class="subpage-card-desc">Sub-millisecond data sync between mobile apps, front desk terminals, and cloud database nodes.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-lock"></i></div>
                <h3 class="subpage-card-title">100% Data Isolation</h3>
                <p class="subpage-card-desc">Enterprise multi-vendor SaaS architecture ensuring every hotel property operates in a secure, isolated workspace.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3) CORE ENGINEERING PILLARS (6 CARDS) -->
<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">6 Pillars Of The PixelGo Engineering Standard</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">The architectural principles that power 500+ hospitality properties across India.</p>
    
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-code"></i></div>
                <h3 class="subpage-card-title">Triple-Threat Core Calendar</h3>
                <p class="subpage-card-desc">Built from the ground up to support Daily, Hourly transit, and Monthly long-stay bookings in a single native calendar engine.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-mobile"></i></div>
                <h3 class="subpage-card-title">Flutter Native Mobile Apps</h3>
                <p class="subpage-card-desc">High-performance iOS &amp; Android staff applications for instant check-in, KOT Bluetooth printing, and housekeeping status updates.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-shield-cat"></i></div>
                <h3 class="subpage-card-title">Zero Revenue Leakage Engine</h3>
                <p class="subpage-card-desc">Automated inter-departmental charge posting between restaurant POS, bar tabs, and room departure folios.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-globe"></i></div>
                <h3 class="subpage-card-title">White-Label Branding</h3>
                <p class="subpage-card-desc">Every hotel vendor receives custom subdomain booking portals, branded guest invoices, and tailored WhatsApp notifications.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-server"></i></div>
                <h3 class="subpage-card-title">High Availability Cloud Infrastructure</h3>
                <p class="subpage-card-desc">Deployed across redundant cloud servers with automated daily backups, 99.99% uptime SLA, and instant failover.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-user-shield"></i></div>
                <h3 class="subpage-card-title">DPDP Act &amp; Privacy Compliance</h3>
                <p class="subpage-card-desc">Full compliance with India's Digital Personal Data Protection Act 2023 with guest consent logs and data export tools.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4) MILESTONES TIMELINE -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">OUR JOURNEY</div>
        <h2 class="subpage-heading" style="color: #ffffff;">PixelGo Innovation Timeline</h2>
    </div>

    <div class="subpage-grid">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">2022</div>
            <h3 class="subpage-card-title">Platform R&amp;D &amp; Engine Core</h3>
            <p class="subpage-card-desc">Developed the foundational triple-threat booking calendar and multi-vendor database architecture.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">2024</div>
            <h3 class="subpage-card-title">National Expansion &amp; POS Launch</h3>
            <p class="subpage-card-desc">Launched integrated Restaurant POS, Bar Liquor Engine, and Banquet BEO modules across 200+ properties.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">2026</div>
            <h3 class="subpage-card-title">Flutter Mobile &amp; 500+ Milestone</h3>
            <p class="subpage-card-desc">Crossed 500 active hotels, resorts, and restro-bars with native Flutter staff operations apps.</p>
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
    <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">JOIN THE REVOLUTION</div>
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Transform Your Property Management?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Experience the power of modern hospitality engineering today.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
