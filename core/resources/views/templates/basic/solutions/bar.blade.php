@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO BAR &amp; LOUNGE ENGINE</div>
    <h1 class="subpage-title">Bar &amp; Nightclub <span>Liquor Engine</span></h1>
    <p class="subpage-subtitle">Precision liquor portion control, automated state excise register compliance, express tab billing, and spill prevention for high-volume bars.</p>
    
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
        <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_2_1786214573800.png') }}" alt="PixelGo Bar & Lounge Liquor Engine" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) OVERVIEW & PROBLEM VS SOLUTION -->
<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">LIQUOR AUDIT CONTROL</div>
            <h2 class="subpage-heading">Stop Unrecorded Peg Pours &amp; Stock Discrepancies</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                Liquor inventory is one of the highest margin and highest risk departments in hospitality. Unrecorded 30ml/60ml peg pours, unauthorized discounts, and excise audit mismatches drain thousands every week.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                PixelGo deconstructs every bottle into exact ml units, links sales directly to bottle batch codes, and auto-generates state excise daily registers.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-wine-glass-side"></i></div>
                <h3 class="subpage-card-title">Milliliter Peg Tracking</h3>
                <p class="subpage-card-desc">Automatic inventory deduction per 30ml, 60ml, or bottle sale with real-time stock balance alerts.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-file-invoice"></i></div>
                <h3 class="subpage-card-title">State Excise Compliance</h3>
                <p class="subpage-card-desc">Auto-generate Brand Register, Daily Sales Summary, and Stock Movement logs meeting state excise guidelines.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3) CORE CAPABILITIES GRID (6 DETAILED MODULE CARDS) -->
<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">6 Bar Control Capabilities Built For Nightlife</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">Designed specifically for restro-bars, lounges, pub chains, and hotel cocktail bars.</p>
    
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-bottle-droplet"></i></div>
                <h3 class="subpage-card-title">Peg &amp; Bottle Portion Control</h3>
                <p class="subpage-card-desc">Track sales by Small (30ml), Large (60ml), Quarter (180ml), Half (375ml), and Full Bottle (750ml) configurations.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-cocktail"></i></div>
                <h3 class="subpage-card-title">Cocktail Recipe Deconstruction</h3>
                <p class="subpage-card-desc">Automatically deduct base spirits, liqueurs, syrups, and mixers per signature cocktail ordered.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-bolt-lightning"></i></div>
                <h3 class="subpage-card-title">Express Counter Tab Billing</h3>
                <p class="subpage-card-desc">Barcode scan bottled craft beers and spirits for sub-2 second billing at high-volume bar counters.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <h3 class="subpage-card-title">Happy Hour &amp; Dynamic Pricing</h3>
                <p class="subpage-card-desc">Schedule 1+1 offers, ladies night drink discounts, and time-restricted happy hour rate switches automatically.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-user-lock"></i></div>
                <h3 class="subpage-card-title">Bar Supervisor Security PIN</h3>
                <p class="subpage-card-desc">Require manager PIN code for bill voids, item cancellations, and complimentary drink approvals.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-hotel"></i></div>
                <h3 class="subpage-card-title">Hotel Room Tab Charging</h3>
                <p class="subpage-card-desc">Hotel guests can post lounge drink bills straight to their room folio with verified signature matching.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4) OPERATIONAL WORKFLOW STEP-BY-STEP -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">BAR CONTROL WORKFLOW</div>
        <h2 class="subpage-heading" style="color: #ffffff;">Precision Bar Workflow In 3 Steps</h2>
    </div>

    <div class="subpage-grid">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">01</div>
            <h3 class="subpage-card-title">Bartender Tab Fire</h3>
            <p class="subpage-card-desc">Bartender inputs drink order on POS touch terminal or mobile KOT app; bottle batch is recorded.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">02</div>
            <h3 class="subpage-card-title">Real-Time Milliliter Deduction</h3>
            <p class="subpage-card-desc">Exact pour volume is deducted from active bottle inventory, recalculating remaining ml balance.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">03</div>
            <h3 class="subpage-card-title">Auto-Excise Register Update</h3>
            <p class="subpage-card-desc">Daily closing automatically compiles brand-wise opening, sales, and closing stock registers for compliance.</p>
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
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Bar &amp; Lounge With PixelGo?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your bar liquor inventory in under 10 minutes with preloaded Indian alcohol masters.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
