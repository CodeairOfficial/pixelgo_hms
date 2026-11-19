@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Hero Section -->
<section class="pg-hero">
    <div class="astryx-pill mb-3" style="margin-bottom: 18px;">
        <span class="pill-badge" style="background:#ff8204;color:#fff;font-size:11px;font-weight:700;padding:3px 8px;border-radius:999px;">FOOD &amp; BEVERAGE POS</span>
        <span class="pill-text" style="font-size:12.5px;font-weight:600;color:var(--ink-2);margin-left:6px;">High-Speed KOTs, Dynamic Table Maps &amp; Room Folio Sync</span>
    </div>
    <h1>Restaurant POS &amp; <span class="accent">KOT Management</span></h1>
    <p class="lede">Fire kitchen orders in under 3 seconds, route items automatically to multiple kitchen stations, and post dining bills straight to hotel guest folios without missing a single rupee.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Start 14-Day Free Trial</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to a Dining Architect &rarr;</a>
    </div>
</section>

<!-- Astryx Before/After Comparison Grid -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-chip chip-primary mb-2" style="background:#fff3e0;color:#c2410c;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;display:inline-block;">THE ARCHITECTURAL DIFFERENCE</span>
            <h2>Why Dining Outlets Are Ditching Paper KOTs &amp; Standalone POS</h2>
            <p>Handwritten tickets get lost, food charges fail to reach hotel folios, and inventory disappears. Here is the operational transformation with PixelGo.</p>
        </div>

        <div class="astryx-comparison-grid">
            <!-- Before Card -->
            <div class="comp-col comp-before">
                <div class="comp-header">
                    <span class="comp-tag tag-before"><i class="las la-times-circle"></i> BEFORE PIXELGO</span>
                    <h3 class="comp-title">The Paper KOT Nightmare</h3>
                    <p class="comp-desc">Lost kitchen tickets, cold food delays, and unbilled dining folios.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Lost &amp; Illegible Paper Tickets</strong>
                            <p>Handwritten carbon paper KOTs get soaked in gravy, lost in kitchen smoke, or misread by busy kitchen chefs.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Unbilled Hotel Guest Food Orders</strong>
                            <p>Room dining charges are delivered to reception 30 minutes after checkout; hotel absorbs the loss on unpaid food bills.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Kitchen Station Bottlenecks</strong>
                            <p>Tandoor, Main Curry, Chinese, and Bar items are all crammed on one paper slip, causing order delays and cold food complaints.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Raw Ingredient Shrinkage</strong>
                            <p>No recipe-level tracking. Expensive chicken, paneer, butter, and liquor quietly walk out the back door without audit trails.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Cash Register Discrepancies</strong>
                            <p>Manual discounts, deleted bills, and cash drawer mismatches at end-of-shift handover drain thousands in daily profits.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- After Card -->
            <div class="comp-col comp-after">
                <div class="comp-header">
                    <span class="comp-tag tag-after"><i class="las la-check-circle"></i> AFTER PIXELGO</span>
                    <h3 class="comp-title">Synchronized Dining Engine</h3>
                    <p class="comp-desc">Instant digital ordering, station printer routing, and unified hotel billing.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>3-Second Touchscreen KOT Punching</strong>
                            <p>Waiters punch orders on smartphones or POS terminals; KOTs print wirelessly at kitchen thermal printers in 3 seconds.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Instant Room Folio Auto-Posting</strong>
                            <p>In-house hotel guests charge dining to their room number with digital signature validation. 100% bill recovery guaranteed.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Multi-Station KOT Splitting</strong>
                            <p>Orders split automatically: Tandoor items print at Tandoor, Curries at Main Kitchen, and Cocktails at Bar printer.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Gram-Level Recipe Stock Control</strong>
                            <p>Raw ingredients (paneer, chicken, spices, oil) deduct automatically per dish billed, triggering automated reorder warnings.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Supervisor PIN Security &amp; Shift Balancing</strong>
                            <p>Discounts and bill item cancellations require manager PIN authorization; cash, UPI, and card drawers balance to the rupee.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Feature Mockups Section -->
<section class="sec" style="background:#fafaf8;">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-chip chip-primary mb-2" style="background:#fff3e0;color:#c2410c;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;display:inline-block;">FEATURE MOCKUPS</span>
            <h2>Engineered For Peak Indian Rush Hours</h2>
            <p>From weekend dining rushes to 24/7 room service, PixelGo ensures every plate is tracked and every bill is settled.</p>
        </div>

        <div class="astryx-mockup-grid">
            <!-- Mockup Card 1: KOT Routing -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">MULTI-STATION KOT ROUTING</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="kot-routing-mock">
                            <div class="kot-order-head">
                                <span>Table 4 &bull; Waiter: Rahul</span>
                                <span class="badge-timer"><i class="las la-print"></i> Auto-Routed</span>
                            </div>
                            <div class="kot-split-box split-tandoor">
                                <strong>Station 1: Tandoor (Printer #1)</strong>
                                <span>&bull; 2x Butter Roti &bull; 1x Paneer Tikka</span>
                            </div>
                            <div class="kot-split-box split-curry">
                                <strong>Station 2: Main Curry (Printer #2)</strong>
                                <span>&bull; 1x Dal Makhani &bull; 1x Kadhai Paneer</span>
                            </div>
                            <div class="kot-split-box split-bar">
                                <strong>Station 3: Bar (Printer #3)</strong>
                                <span>&bull; 2x Fresh Lime Soda</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Multi-Station Kitchen Routing</h3>
                    <p>Stop kitchen bottlenecks. When a waiter punches an order, PixelGo instantly splits items to the correct thermal printer station: Tandoor, Main Kitchen, Chinese Wok, or Bar.</p>
                </div>
            </div>

            <!-- Mockup Card 2: Visual Table Map -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">LIVE TABLE FLOOR MAP &amp; BILL TIMERS</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="table-map-mock">
                            <div class="tbl-cell tbl-occupied">
                                <span class="t-name">T-1</span>
                                <span class="t-time">32m</span>
                                <span class="t-amt">₹ 1,840</span>
                            </div>
                            <div class="tbl-cell tbl-occupied">
                                <span class="t-name">T-2</span>
                                <span class="t-time">14m</span>
                                <span class="t-amt">₹ 980</span>
                            </div>
                            <div class="tbl-cell tbl-vacant">
                                <span class="t-name">T-3</span>
                                <span class="t-time">Vacant</span>
                                <span class="t-amt">Ready</span>
                            </div>
                            <div class="tbl-cell tbl-billed">
                                <span class="t-name">T-4</span>
                                <span class="t-time">Billed</span>
                                <span class="t-amt">₹ 2,450</span>
                            </div>
                            <div class="tbl-cell tbl-vacant">
                                <span class="t-name">T-5</span>
                                <span class="t-time">Vacant</span>
                                <span class="t-amt">Ready</span>
                            </div>
                            <div class="tbl-cell tbl-occupied">
                                <span class="t-name">T-6</span>
                                <span class="t-time">48m</span>
                                <span class="t-amt">₹ 3,210</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Visual Floor Map &amp; Billing Timers</h3>
                    <p>Color-coded floor layout displays table statuses in real-time (Occupied, Billed, Vacant, Reserved) with live dining timers to maximize table turnover during peak rush hours.</p>
                </div>
            </div>

            <!-- Mockup Card 3: Dynamic UPI QR & Room Charge -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">EXPRESS SETTLEMENT &bull; UPI &amp; ROOM SYNC</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="settle-mock-box">
                            <div class="settle-bill-summary">
                                <span>Bill #POS-4891 &bull; Table 4</span>
                                <strong>Total: ₹ 2,450 (incl. 5% GST)</strong>
                            </div>
                            <div class="settle-action-row">
                                <div class="settle-pill-qr">
                                    <i class="las la-qrcode"></i> Dynamic UPI QR
                                </div>
                                <div class="settle-pill-room">
                                    <i class="las la-hotel"></i> Post to Room 101
                                </div>
                            </div>
                            <span class="small text-success fw-bold text-center d-block mt-2">
                                <i class="las la-check-circle"></i> Digital Signature &amp; WhatsApp Receipt Sent
                            </span>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Dynamic UPI QR &amp; Room Charge Sync</h3>
                    <p>Print dynamic UPI QR codes directly on thermal guest receipts for zero-contact settlement, or post the entire bill to an in-house hotel room folio with 1 click.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6 Capabilities Grid -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>6 Core Capabilities Built For Restaurant &amp; Bar Outlets</h2>
            <p>Purpose-built for standalone restaurants, multi-cuisine dining, hotel banquet bars, and cloud kitchens.</p>
        </div>
        <div class="astryx-capabilities-grid">
            <div class="cap-card">
                <div class="cap-icon-box" style="background:#ff8204;"><i class="las la-utensils"></i></div>
                <h3>Visual Interactive Table Map</h3>
                <p>Customize your floor plans across AC dining hall, rooftop bar, lawn, and private party cabins. Track table occupancy and dining times at a glance.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box" style="background:#ff8204;"><i class="las la-cubes"></i></div>
                <h3>Raw Ingredient Recipe Inventory</h3>
                <p>Automatically deduct raw paneer, chicken, vegetables, butter, and spices per billed recipe. Receive low-stock alerts before items run out.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box" style="background:#ff8204;"><i class="las la-exchange-alt"></i></div>
                <h3>Direct Hotel Room Folio Posting</h3>
                <p>Hotel guests charge food and bar orders directly to their room folio with guest name and signature validation, preventing checkout bill leakage.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box" style="background:#ff8204;"><i class="las la-cocktail"></i></div>
                <h3>Custom Modifiers, Combos &amp; Bar Drinks</h3>
                <p>Configure kitchen modifiers (Less Spicy, Extra Garlic, Jain Preparation), thali combos, and state-compliant peg-level liquor excise tracking.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box" style="background:#ff8204;"><i class="las la-motorcycle"></i></div>
                <h3>Swiggy &amp; Zomato Order Aggregation</h3>
                <p>Consolidate third-party online delivery orders directly into your central KOT queue without juggling multiple tablet screens and printers.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box" style="background:#ff8204;"><i class="las la-cash-register"></i></div>
                <h3>Cashier Drawer Shift Balancing</h3>
                <p>Enforce end-of-shift cash drawer reconciliations. Require manager PIN permission for cancellations or manual discounts to prevent cashier theft.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3-Step Workflow -->
<section class="sec" style="background:#fafaf8;">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Automated Dining Workflow in 3 Simple Steps</h2>
        </div>
        <ol class="m-steps">
            <li>
                <div>
                    <strong>1. Waiter Punch &amp; Instant KOT Fire</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Waiter punches the table order on a smartphone or POS terminal; orders immediately split and print at the relevant kitchen stations.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>2. Automated Ingredient Stock Deduction</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Raw materials are deducted from central storage inventory in real time based on standardized recipe bills of materials.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>3. 1-Click Settlement (UPI, Cash, or Room Folio)</strong>
                    <p style="color:var(--muted);margin:4px 0 0">The invoice prints with statutory 5% restaurant GST and dynamic UPI QR code, or automatically transfers to the hotel guest room folio.</p>
                </div>
            </li>
        </ol>
    </div>
</section>

<!-- Astryx Interactive Testimonial & Feedback Widget -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <div class="astryx-pill mb-2">
                <span class="pill-badge bg-green text-white">VERIFIED RESTAURATEUR FEEDBACK</span>
                <span class="pill-text">Rated 4.9/5 Across 240+ Indian Restaurants</span>
            </div>
            <h2>Loved by Restaurateurs &amp; Executive Chefs Across India</h2>
            <p class="text-muted">Real operational results from independent restaurants, bars, and hotel dining rooms operating on PixelGo.</p>
        </div>

        <!-- Astryx Proof Ribbon -->
        <div class="astryx-proof-ribbon">
            
            <div class="proof-pillar">
                <div class="proof-pillar-top">
                    <span class="proof-value">4.9</span>
                    <span class="proof-stars"><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i></span>
                </div>
                <span class="proof-caption">Average User Rating</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">1.2s</span>
                <span class="proof-caption">Multi-Station KOT Dispatch</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">₹35,000</span>
                <span class="proof-caption">Avg Monthly Lost Food Saved</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">+22%</span>
                <span class="proof-caption">Faster Table Turnaround</span>
            </div>
        </div>

        <!-- Interactive Category Filters -->
        <div class="feedback-filter-bar">
            <button type="button" class="feedback-filter-btn active" onclick="filterFeedback('all', this)">All Reviews (5.0)</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('folio', this)">Room Folio Auto-Posting</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('kot', this)">Kitchen KOT Routing</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('costing', this)">Recipe Food Costing</button>
            
        </div>

        <!-- Feedback Cards Grid -->
        <div class="astryx-feedback-grid">
            
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="folio">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-success"><i class="las la-receipt"></i> ₹35,000/mo Saved</span>
                </div>
                <blockquote class="feedback-quote">
                    "We switched from Petpooja six months ago. PixelGo’s ability to <strong>post restaurant bills directly into hotel room folios</strong> has saved us over ₹35,000 every single month in unbilled food. Front desk can never checkout a room without our kitchen bill being settled."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-green">HO</div>
                    <div class="author-info">
                        <strong>Hans Ojha</strong>
                        <span class="property-sub">Owner • HRG Hospitality Group &amp; Spice Kitchen, Raipur</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Resto-Hotelier • 14 Mos</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="kot">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-primary"><i class="las la-print"></i> 1.2s KOT Routing</span>
                </div>
                <blockquote class="feedback-quote">
                    "The multi-station KOT routing is phenomenal. Our tandoor chef only gets bread and kebab tickets, the main kitchen gets curry dockets, and the service bar gets drink slips. <strong>Zero confusion during peak 9:00 PM Saturday rushes</strong> with 120 covers."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-blue">VJ</div>
                    <div class="author-info">
                        <strong>Chef Vikram Joshi</strong>
                        <span class="property-sub">Executive Chef • Royal Heritage Fine Dine, Jaipur</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Executive Chef • 120 Covers</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="costing">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-orange"><i class="las la-chart-pie"></i> -18% Food Shrinkage</span>
                </div>
                <blockquote class="feedback-quote">
                    "Recipe-level ingredient decrementing was a massive upgrade for our kitchen. When a portion of Butter Chicken is ordered, <strong>250g of chicken and 40g of butter deduct from raw inventory</strong>. We cut raw material shrinkage by 18% in our first 60 days."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-orange">RS</div>
                    <div class="author-info">
                        <strong>Rajesh Sharma</strong>
                        <span class="property-sub">General Manager • The Grand Residency &amp; Pavilion Restaurant, Nagpur</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified F&amp;B Director</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="sec" style="background:#fafaf8;">
    <div class="wrap" style="text-align:center">
        <div class="sec-head center">
            <h2>Ready to Streamline Your Restaurant &amp; Bar Operations?</h2>
            <p>Setup your restaurant POS workspace in under 10 minutes with preloaded Indian menu master items.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
            <a class="btn btn-ghost" href="{{ route('public.pricing') }}">View Transparent Pricing &rarr;</a>
        </div>
    </div>
</section>

<style>
/* Astryx Solutions Specific Styles */
.astryx-comparison-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    margin-top: 36px;
}
@media (min-width: 900px) {
    .astryx-comparison-grid {
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }
}
.comp-col {
    background: #ffffff;
    border-radius: 14px;
    padding: 32px 24px;
    border: 1px solid var(--line);
}
.comp-before {
    border-top: 4px solid var(--red);
    background: #fffcfc;
}
.comp-after {
    border-top: 4px solid var(--orange);
    background: #fffdfb;
    box-shadow: 0 10px 25px -5px rgba(255, 130, 4, 0.08);
}
.comp-tag {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.06em;
    padding: 3px 8px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 10px;
}
.tag-before { background: #fee2e2; color: #b91c1c; }
.tag-after { background: #ffedd5; color: #c2410c; }
.comp-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--ink);
    margin: 0 0 6px;
}
.comp-desc {
    font-size: 0.9rem;
    color: var(--muted);
    margin: 0 0 24px;
}
.comp-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.comp-list li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}
.comp-list li i {
    font-size: 1.25rem;
    flex-shrink: 0;
    margin-top: 2px;
}
.comp-list li strong {
    font-size: 0.95rem;
    color: var(--ink);
    display: block;
    margin-bottom: 3px;
}
.comp-list li p {
    font-size: 0.88rem;
    color: var(--ink-2);
    margin: 0;
    line-height: 1.5;
}
.text-danger { color: #dc2626; }
.text-success { color: #16a34a; }

/* Mockup Grid */
.astryx-mockup-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 28px;
    margin-top: 40px;
}
@media (min-width: 992px) {
    .astryx-mockup-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
.mockup-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    display: flex;
    flex-direction: column;
}
.mockup-visual {
    background: #f1f5f9;
    border-bottom: 1px solid var(--line);
    padding: 16px;
}
.mockup-ui-header {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #e2e8f0;
    padding: 6px 12px;
    border-radius: 6px 6px 0 0;
}
.dot-ui { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.dot-red { background: #ef4444; }
.dot-yellow { background: #f59e0b; }
.dot-green { background: #10b981; }
.mockup-title-bar {
    font-family: var(--font-m);
    font-size: 9.5px;
    font-weight: 700;
    color: #475569;
    margin-left: 8px;
    letter-spacing: 0.04em;
}
.mockup-ui-body {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-top: none;
    border-radius: 0 0 6px 6px;
    padding: 14px;
}
.kot-routing-mock {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.kot-order-head {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 700;
    color: var(--ink);
}
.badge-timer { background: #ffedd5; color: #c2410c; padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 10px; }
.kot-split-box {
    padding: 6px 8px;
    border-radius: 6px;
    font-size: 11px;
    line-height: 1.4;
    border: 1px solid #e2e8f0;
}
.kot-split-box strong { display: block; font-size: 10.5px; }
.split-tandoor { background: #fff7ed; border-color: #fed7aa; color: #9a3412; }
.split-curry { background: #fefce8; border-color: #fef08a; color: #854d0e; }
.split-bar { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }

.table-map-mock {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}
.tbl-cell {
    border-radius: 6px;
    padding: 8px 4px;
    text-align: center;
    border: 1px solid #e2e8f0;
}
.t-name { font-weight: 800; font-size: 12px; display: block; }
.t-time { font-size: 10px; opacity: 0.8; display: block; }
.t-amt { font-size: 10.5px; font-weight: 700; display: block; margin-top: 2px; }
.tbl-occupied { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }
.tbl-vacant { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
.tbl-billed { background: #fef3c7; border-color: #fde68a; color: #92400e; }

.settle-mock-box {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.settle-bill-summary {
    display: flex;
    flex-direction: column;
    background: #f8fafc;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    font-size: 11.5px;
}
.settle-action-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}
.settle-pill-qr {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #1e40af;
    padding: 8px 6px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    text-align: center;
}
.settle-pill-room {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
    padding: 8px 6px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    text-align: center;
}

.mockup-desc-wrap {
    padding: 24px;
    flex: 1;
}
.mockup-desc-wrap h3 {
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 8px;
}
.mockup-desc-wrap p {
    font-size: 0.88rem;
    color: var(--muted);
    line-height: 1.6;
    margin: 0;
}

/* Capabilities Grid */
.astryx-capabilities-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 32px;
}
@media (max-width: 900px) {
    .astryx-capabilities-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 560px) {
    .astryx-capabilities-grid { grid-template-columns: 1fr; }
}
.cap-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 24px;
}
.cap-icon-box {
    width: 44px;
    height: 44px;
    background: var(--steel-950);
    color: #ffffff;
    display: grid;
    place-items: center;
    border-radius: 8px;
    font-size: 22px;
    margin-bottom: 16px;
}
.cap-card h3 {
    font-size: 1.15rem;
    font-weight: 700;
    margin: 0 0 8px;
}
.cap-card p {
    font-size: 0.88rem;
    color: var(--muted);
    line-height: 1.6;
    margin: 0;
}

/* ================= ASTRYX ENTERPRISE FEEDBACK & SOCIAL PROOF WIDGET ================= */
.astryx-proof-ribbon {
    display: flex;
    justify-content: space-around;
    align-items: center;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px 24px;
    margin: 28px auto 24px;
    max-width: 980px;
    box-shadow: 0 4px 12px -2px rgba(0,0,0,0.04);
}
@media (max-width: 768px) {
    .astryx-proof-ribbon {
        flex-direction: column;
        gap: 16px;
        padding: 16px;
    }
    .proof-sep { display: none; }
}
.proof-pillar {
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}
.proof-pillar-top {
    display: flex;
    align-items: center;
    gap: 8px;
}
.proof-value {
    font-size: 1.75rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1;
    font-variant-numeric: tabular-nums;
}
.proof-stars {
    color: #f59e0b;
    font-size: 0.95rem;
    display: inline-flex;
    gap: 1px;
}
.proof-caption {
    font-size: 0.78rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.proof-sep {
    width: 1px;
    height: 38px;
    background: #e2e8f0;
}

/* Interactive Filter Bar */
.feedback-filter-bar {
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 28px;
}
.feedback-filter-btn {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #475569;
    font-size: 0.82rem;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.feedback-filter-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
}
.feedback-filter-btn.active {
    background: #0f172a;
    border-color: #0f172a;
    color: #ffffff;
}

/* Feedback Cards Grid */
.astryx-feedback-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    width: 100%;
}
@media (max-width: 991px) {
    .astryx-feedback-grid {
        grid-template-columns: 1fr;
    }
}
.feedback-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 28px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03), 0 2px 4px -2px rgba(0,0,0,0.02);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    position: relative;
    box-sizing: border-box;
}
.feedback-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 30px -8px rgba(0,0,0,0.08);
    border-color: #cbd5e1;
}
.feedback-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    flex-wrap: wrap;
    gap: 8px;
}
.star-rating-row {
    color: #f59e0b;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    gap: 2px;
}
.rating-val {
    font-size: 0.85rem;
    font-weight: 800;
    color: #0f172a;
    margin-left: 6px;
}
.feedback-metric-pill {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    letter-spacing: 0.02em;
}
.pill-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
.pill-primary { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
.pill-purple { background: #faf5ff; color: #9333ea; border: 1px solid #f3e8ff; }
.pill-orange { background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa; }

.feedback-quote {
    font-size: 0.94rem;
    color: #1e293b;
    line-height: 1.65;
    margin: 0 0 24px;
    font-style: normal;
    position: relative;
}
.feedback-quote strong {
    color: #0f172a;
}
.feedback-author {
    display: flex;
    align-items: center;
    gap: 14px;
    border-top: 1px solid #f1f5f9;
    padding-top: 18px;
}
.author-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 0.92rem;
    flex-shrink: 0;
}
.bg-avatar-orange { background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; }
.bg-avatar-blue { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
.bg-avatar-purple { background: #faf5ff; color: #9333ea; border: 1px solid #f3e8ff; }
.bg-avatar-green { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
.bg-avatar-teal { background: #f0fdfa; color: #0d9488; border: 1px solid #ccfbf1; }
.bg-avatar-pink { background: #fdf2f8; color: #db2777; border: 1px solid #fbcfe8; }

.author-info {
    flex: 1;
    min-width: 0;
}
.author-info strong {
    display: block;
    font-size: 0.92rem;
    color: #0f172a;
    font-weight: 700;
}
.author-info .property-sub {
    display: block;
    font-size: 0.78rem;
    color: #64748b;
    line-height: 1.35;
    margin-top: 1px;
}
.author-badges-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 4px;
}
.verified-badge {
    font-size: 0.72rem;
    color: #16a34a;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 3px;
}
.nps-badge {
    font-size: 0.68rem;
    font-weight: 700;
    background: #f1f5f9;
    color: #475569;
    padding: 1px 6px;
    border-radius: 4px;
}

</style>

<script>
function filterFeedback(cat, btn) {
    document.querySelectorAll('.feedback-filter-btn').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');
    
    document.querySelectorAll('.feedback-card').forEach(function(card) {
        var cardCat = card.getAttribute('data-category') || 'all';
        if (cat === 'all' || cardCat.includes(cat)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection
