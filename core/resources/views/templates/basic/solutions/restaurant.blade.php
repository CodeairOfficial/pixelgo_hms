@extends('templates.basic.layouts.frontend')
@section('content')

<!-- 1) HERO SECTION WITH HERO IMAGE -->
<section class="subpage-hero">
    <div class="subpage-eyebrow">PIXELGO DINING ENGINE</div>
    <h1 class="subpage-title">Restaurant POS &amp; <span>KOT Management</span></h1>
    <p class="subpage-subtitle">High-speed touchscreen POS, multi-station KOT kitchen routing, QR digital menus, and ingredient-level inventory control built for dining outlets.</p>
    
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
        <img src="{{ asset('assets/templates/basic/new_landing/images/hotel_gallery_4_1786214607462.png') }}" alt="PixelGo Restaurant POS Engine" style="width: 100%; height: auto; display: block; object-fit: cover;">
    </div>
</section>

<!-- 2) OVERVIEW & PROBLEM VS SOLUTION -->
<section class="subpage-card-section">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 3rem; align-items: center;">
        <div>
            <div class="subpage-eyebrow">HIGH-VELOCITY DINING</div>
            <h2 class="subpage-heading">Fire KOTs In &lt; 3 Seconds &amp; Stop Kitchen Chaos</h2>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.25rem; font-size: 1.05rem;">
                Handwritten paper tickets get lost, orders are delayed, and room service meals fail to post to hotel guest folios. PixelGo POS connects table waiters directly to kitchen display screens and bluetooth thermal printers.
            </p>
            <p style="color: #475569; line-height: 1.8; margin-bottom: 1.5rem; font-size: 1.05rem;">
                Track every ingredient gram, monitor table prep times, and eliminate cash register discrepancies with supervisor audit rules.
            </p>
        </div>
        <div class="subpage-grid" style="grid-template-columns: 1fr;">
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-print"></i></div>
                <h3 class="subpage-card-title">Multi-Station KOT Routing</h3>
                <p class="subpage-card-desc">Orders automatically split and route to specific kitchen stations (Tandoor, Chinese, Pantry, Bar) simultaneously.</p>
            </div>
            <div class="subpage-feature-card">
                <div class="subpage-icon-box"><i class="fa-solid fa-qrcode"></i></div>
                <h3 class="subpage-card-title">QR Contactless Table Order</h3>
                <p class="subpage-card-desc">Guests scan table QR codes to view photo menus, customize dishes, and pay via UPI directly from their phone.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3) CORE CAPABILITIES GRID (6 DETAILED MODULE CARDS) -->
<section class="subpage-card-section">
    <h2 class="subpage-heading" style="text-align: center; margin-bottom: 0.5rem;">6 POS Capabilities Built For Restaurants</h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 2.5rem;">Engineered for quick-service restaurants, fine dining, cafes, and hotel F&amp;B outlets.</p>
    
    <div class="subpage-grid">
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-utensils"></i></div>
                <h3 class="subpage-card-title">Visual Floor &amp; Table Layout</h3>
                <p class="subpage-card-desc">Custom interactive floor map showing live table status (Occupied, Reserved, Billed, Vacant) with billing timer indicators.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-boxes-stacked"></i></div>
                <h3 class="subpage-card-title">Raw Ingredient Recipe Inventory</h3>
                <p class="subpage-card-desc">Deduct paneer, chicken, spices, and oil in real-time as dishes are billed, triggering low-stock reorder warnings.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-hotel"></i></div>
                <h3 class="subpage-card-title">Direct Room Charge Sync</h3>
                <p class="subpage-card-desc">Hotel room guests can charge dining bills directly to their room folio with guest signature validation.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-percent"></i></div>
                <h3 class="subpage-card-title">Combos, Modifiers &amp; Discounts</h3>
                <p class="subpage-card-desc">Configure item modifiers (Less Spicy, Extra Cheese), meal combos, and manager-permission discount approvals.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-store"></i></div>
                <h3 class="subpage-card-title">Zomato &amp; Swiggy Integration</h3>
                <p class="subpage-card-desc">Consolidate third-party online delivery channels into your central KOT queue without extra tablet screens.</p>
            </div>
        </div>
        <div class="subpage-feature-card">
            <div>
                <div class="subpage-icon-box"><i class="fa-solid fa-vault"></i></div>
                <h3 class="subpage-card-title">Cashier Drawer Shift Audit</h3>
                <p class="subpage-card-desc">Reconcile cash, UPI, card, and room-charge sales at shift handover with zero audit blind spots.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4) OPERATIONAL WORKFLOW STEP-BY-STEP -->
<section class="subpage-card-section dark-mode">
    <div style="text-align: center; margin-bottom: 3rem;">
        <div class="subpage-eyebrow" style="background: rgba(76,111,255,0.2); border-color: rgba(76,111,255,0.4);">KITCHEN TO CASHIER WORKFLOW</div>
        <h2 class="subpage-heading" style="color: #ffffff;">Automated Dining Workflow In 3 Steps</h2>
    </div>

    <div class="subpage-grid">
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">01</div>
            <h3 class="subpage-card-title">Waiter Punch &amp; KOT Fire</h3>
            <p class="subpage-card-desc">Waiter punches table order on smartphone or POS terminal; KOT instantly prints at kitchen station.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">02</div>
            <h3 class="subpage-card-title">Stock Auto-Deduction</h3>
            <p class="subpage-card-desc">Ingredients are deducted from central inventory stock based on dish master recipe standards.</p>
        </div>
        <div class="subpage-feature-card dark-card">
            <div class="subpage-icon-box">03</div>
            <h3 class="subpage-card-title">1-Click Settlement</h3>
            <p class="subpage-card-desc">Bill is generated with GST tax breakdown and settled via UPI QR code, cash, or posted to room folio.</p>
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
    <h2 class="subpage-heading" style="color: #ffffff; max-width: 720px; margin: 0 auto 1.25rem auto;">Ready to Scale Your Restaurant Operations With PixelGo?</h2>
    <p class="subpage-subtitle" style="margin-bottom: 2rem;">Setup your restaurant POS workspace in under 10 minutes with preloaded Indian menu master items.</p>
    <a href="{{ route('vendor.request') }}" class="subpage-btn-primary">Start Your 14-Day Free Trial &rarr;</a>
</section>
@endsection
