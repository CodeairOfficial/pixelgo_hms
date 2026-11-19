@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Hero Section -->
<section class="pg-hero">
    <div class="astryx-pill mb-3" style="margin-bottom: 18px;">
        <span class="pill-badge" style="background:#0284c7;color:#fff;font-size:11px;font-weight:700;padding:3px 8px;border-radius:999px;">HOSPITALITY CLOUD</span>
        <span class="pill-text" style="font-size:12.5px;font-weight:600;color:var(--ink-2);margin-left:6px;">Complete Front-Desk, Channel Manager &amp; Housekeeping</span>
    </div>
    <h1>Hotel &amp; Resort <span class="accent">Operating System</span></h1>
    <p class="lede">Replace clunky desktop software and paper registers with an all-in-one cloud PMS. Under 45-second check-ins, automatic restaurant POS folio posting, and 2-way OTA rate distribution.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Start 14-Day Free Trial</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to a Hospitality Architect &rarr;</a>
    </div>
</section>

<!-- Astryx Before/After Comparison Grid -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-chip chip-primary mb-2" style="background:#e0f2fe;color:#0369a1;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;display:inline-block;">THE ARCHITECTURAL DIFFERENCE</span>
            <h2>Why Independent Hotels Are Leaving Legacy PMS Behind</h2>
            <p>Traditional desktop software traps front-desk staff in complex menus while guests wait in long queues. Here is what happens when you switch to PixelGo.</p>
        </div>

        <div class="astryx-comparison-grid">
            <!-- Before Card -->
            <div class="comp-col comp-before">
                <div class="comp-header">
                    <span class="comp-tag tag-before"><i class="las la-times-circle"></i> BEFORE PIXELGO</span>
                    <h3 class="comp-title">The Legacy Hotel Chaos</h3>
                    <p class="comp-desc">Paper registers, disconnected POS systems, and constant profit leakage.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>25-Minute Front Desk Queues</strong>
                            <p>Staff manually transcribes Aadhaar and passport numbers into physical registers while tired guests wait in long lines.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Lost &amp; Unbilled Restaurant Meals</strong>
                            <p>Handwritten food slips get delayed or lost. Guests check out and leave the property before room dining charges are posted.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Costly OTA Double-Bookings</strong>
                            <p>Front-desk updates MakeMyTrip and Booking.com inventory manually. Overbooking during peak seasons ruins guest trust.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Intercom Housekeeping Delays</strong>
                            <p>Receptionists constantly call room boys on intercom: <em>"Room 204 saaf hua kya?"</em>, delaying check-ins for arriving guests.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Messy GST Invoicing &amp; Penalties</strong>
                            <p>Incorrect SAC 9963 tax slabs and mismatched B2B guest GSTINs result in tax notices and lost corporate accounts.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- After Card -->
            <div class="comp-col comp-after">
                <div class="comp-header">
                    <span class="comp-tag tag-after"><i class="las la-check-circle"></i> AFTER PIXELGO</span>
                    <h3 class="comp-title">Unified Precision Operations</h3>
                    <p class="comp-desc">Single master cloud engine with instant synchronization across every department.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Under 45-Second Express Check-in</strong>
                            <p>Scan guest ID documents via mobile camera; OCR auto-fills KYC, allocates clean rooms, and generates police C-Forms digitally.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Zero Unbilled Restaurant Orders</strong>
                            <p>Every food and bar charge punched on mobile or table POS automatically posts directly to the guest room folio in real time.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>2-Way Live Channel Manager Sync</strong>
                            <p>Instant API inventory and tariff sync across OTAs (MMT, Goibibo, Agoda, Booking.com) stops double-bookings automatically.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Mobile Housekeeping App with Photos</strong>
                            <p>Housekeepers update cleaning status with 1 tap on their phone, notifying the front desk immediately when rooms are ready.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Automated SAC 9963 Corporate GST</strong>
                            <p>Exact 12% and 18% GST calculation with split CGST/SGST invoicing, validated B2B GSTIN input credit, and WhatsApp invoice dispatch.</p>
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
            <span class="astryx-chip chip-primary mb-2" style="background:#e0f2fe;color:#0369a1;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;display:inline-block;">FEATURE MOCKUPS</span>
            <h2>Built Specifically for Indian Hospitality Realities</h2>
            <p>From transit micro-stays to wedding group room blocks, PixelGo provides native tooling without expensive plugins.</p>
        </div>

        <div class="astryx-mockup-grid">
            <!-- Mockup Card 1: Express Check-In -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">EXPRESS CHECK-IN &bull; OCR ID VERIFIER</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="id-scanner-box">
                            <div class="id-badge-row">
                                <span class="badge-kyc"><i class="las la-id-card"></i> Aadhaar OCR Verified</span>
                                <span class="badge-timer"><i class="las la-stopwatch"></i> 38s Check-in</span>
                            </div>
                            <div class="guest-details-mock">
                                <strong>Guest:</strong> Rajesh Sharma &bull; +91 98201 XXXXX<br>
                                <strong>Assigned Room:</strong> 101 (Deluxe King &bull; Clean)<br>
                                <strong>Plan:</strong> CP (Room + Breakfast) &bull; SAC 996311
                            </div>
                            <div class="progress-bar-wrap">
                                <div class="progress-bar-fill" style="width: 100%;"></div>
                            </div>
                            <span class="text-success small fw-bold"><i class="las la-check-circle"></i> Police C-Form Generated &bull; Digital Key Issued</span>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>45-Second Express Check-in &amp; KYC</h3>
                    <p>Eliminate reception bottlenecks during peak holiday arrivals. Scan identity documents directly via tablet or phone camera, auto-populate state police registration forms, and hand keys to guests in under a minute.</p>
                </div>
            </div>

            <!-- Mockup Card 2: Unified Folio & POS Sync -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">LIVE GUEST FOLIO &bull; REAL-TIME POS SYNC</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="folio-mock-box">
                            <div class="folio-mock-row header-row">
                                <span>ITEM</span>
                                <span>STATION</span>
                                <span style="text-align:right">AMOUNT</span>
                            </div>
                            <div class="folio-mock-row">
                                <span>Room Tariff (3 Nights)</span>
                                <span class="text-muted">Front Desk</span>
                                <span style="text-align:right">₹ 10,500</span>
                            </div>
                            <div class="folio-mock-row highlight-sync">
                                <span><i class="las la-utensils text-primary"></i> Butter Chicken &amp; Naan</span>
                                <span class="text-primary fw-bold">POS Table 4 (Synced)</span>
                                <span style="text-align:right">₹ 1,240</span>
                            </div>
                            <div class="folio-mock-row">
                                <span>GST (SAC 9963 @ 12%)</span>
                                <span class="text-muted">Auto Tax</span>
                                <span style="text-align:right">₹ 1,408</span>
                            </div>
                            <div class="folio-mock-total">
                                <strong>Total Balance Due:</strong>
                                <strong class="text-success" style="font-size: 16px;">₹ 13,148</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Zero Unbilled Food Orders</h3>
                    <p>Restaurant KOTs, in-room dining, bar cocktails, and laundry charges sync instantly onto the room folio. When a guest requests checkout, front desk generates one unified invoice with zero missing receipts.</p>
                </div>
            </div>

            <!-- Mockup Card 3: Mobile Housekeeping Matrix -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">HOUSEKEEPING &bull; LIVE ROOM READINESS</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="hk-grid-mock">
                            <div class="hk-room-tile tile-clean">
                                <span class="hk-rnum">101</span>
                                <span class="hk-status"><i class="las la-check"></i> Clean</span>
                            </div>
                            <div class="hk-room-tile tile-clean">
                                <span class="hk-rnum">102</span>
                                <span class="hk-status"><i class="las la-check"></i> Clean</span>
                            </div>
                            <div class="hk-room-tile tile-dirty">
                                <span class="hk-rnum">103</span>
                                <span class="hk-status"><i class="las la-broom"></i> Cleaning</span>
                            </div>
                            <div class="hk-room-tile tile-dnd">
                                <span class="hk-rnum">201</span>
                                <span class="hk-status"><i class="las la-ban"></i> DND</span>
                            </div>
                            <div class="hk-room-tile tile-clean">
                                <span class="hk-rnum">202</span>
                                <span class="hk-status"><i class="las la-check"></i> Clean</span>
                            </div>
                            <div class="hk-room-tile tile-inspect">
                                <span class="hk-rnum">203</span>
                                <span class="hk-status"><i class="las la-eye"></i> Inspect</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Mobile Housekeeping Operations</h3>
                    <p>Housekeeping staff update room statuses directly from their mobile phones. Floor supervisors inspect rooms with photo proof, and clean inventory immediately reflects on the front desk tape rack.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6 Capabilities Grid -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>6 Core Capabilities Engineered For High-Performing Properties</h2>
            <p>Every feature has been audited against the real operating requirements of hotels across India.</p>
        </div>
        <div class="astryx-capabilities-grid">
            <div class="cap-card">
                <div class="cap-icon-box"><i class="las la-calendar-check"></i></div>
                <h3>Triple-Threat Stay Engine</h3>
                <p>Natively support daily night bookings, hourly transit micro-stays (with configurable grace buffers), and monthly corporate rentals in the same calendar without plugin hacks.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box"><i class="las la-passport"></i></div>
                <h3>Digital KYC &amp; Police C-Form Export</h3>
                <p>Capture guest IDs with mobile camera OCR and automatically export compliant Form-C records for local police station verification in 1 click.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box"><i class="las la-file-invoice-dollar"></i></div>
                <h3>SAC 9963 Split GST &amp; Corporate Folios</h3>
                <p>Support company billing limits, split bills between roommates, and apply correct SAC 9963 GST tax rules (12% / 18%) with complete B2B GSTIN validation.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box"><i class="las la-mobile"></i></div>
                <h3>Dedicated Housekeeping Mobile App</h3>
                <p>Housekeepers receive automated cleaning queues on their phones with inspection checklists, room photo uploads, and lost-and-found logging.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box"><i class="las la-chart-line"></i></div>
                <h3>Dynamic Yield &amp; RevPAR Surge Pricing</h3>
                <p>Automatically adjust room rates as occupancy crosses 70%, 80%, or 90% thresholds. Capitalize on weekend surges and local event spikes.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box"><i class="las la-lock"></i></div>
                <h3>Cashier Drawer Shift Handover Audit</h3>
                <p>Enforce end-of-shift cashier drawer balancing with supervisor PIN verification for discounts and cancellations, preventing internal revenue leakage.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3-Step Workflow -->
<section class="sec" style="background:#fafaf8;">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Automated Workflow in 3 Simple Steps</h2>
        </div>
        <ol class="m-steps">
            <li>
                <div>
                    <strong>1. 45-Second Express Check-in</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Front desk staff scan guest ID, assign a verified clean room from the live tape rack, and mint digital access.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>2. Real-Time Service Auto-Posting</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Restaurant food, bar drinks, room amenities, and laundry charges automatically post directly to the guest room folio.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>3. Express WhatsApp Checkout &amp; Settlement</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Guest reviews an itemized single invoice, pays via UPI AutoPay or card, and receives an instant tax invoice on WhatsApp.</p>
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
                <span class="pill-badge bg-primary text-white">VERIFIED HOTELIER FEEDBACK</span>
                <span class="pill-text">Rated 4.9/5 Across 380+ Independent Hotels</span>
            </div>
            <h2>Trusted by Hoteliers &amp; Property Owners Across India</h2>
            <p class="text-muted">Real operational results from independent hotels and resorts operating on PixelGo.</p>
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
                <span class="proof-value">< 45s</span>
                <span class="proof-caption">Aadhaar OCR Check-In</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">100%</span>
                <span class="proof-caption">Room Dining Folio Sync</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">0</span>
                <span class="proof-caption">OTA Overbooking Errors</span>
            </div>
        </div>

        <!-- Interactive Category Filters -->
        <div class="feedback-filter-bar">
            <button type="button" class="feedback-filter-btn active" onclick="filterFeedback('all', this)">All Reviews (5.0)</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('checkin', this)">Front Desk &amp; Check-In</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('revenue', this)">Revenue Recovery</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('hourly', this)">Hourly Transit Stays</button>
            
        </div>

        <!-- Feedback Cards Grid -->
        <div class="astryx-feedback-grid">
            
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="revenue">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-success"><i class="las la-chart-line"></i> ₹40,000/mo Saved</span>
                </div>
                <blockquote class="feedback-quote">
                    "We switched from eZee six months ago. The difference is night and day; <strong>our restaurant revenue is now fully captured on every room bill</strong>. We recovered ₹40,000 in unbilled food in the first month alone. PixelGo paid for itself in the first 4 days."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-orange">HO</div>
                    <div class="author-info">
                        <strong>Hans Ojha</strong>
                        <span class="property-sub">Owner • HRG Hospitality Group (52 Rooms), Raipur</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Hotelier • 14 Mos</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="checkin">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-primary"><i class="las la-stopwatch"></i> 38s Check-in Speed</span>
                </div>
                <blockquote class="feedback-quote">
                    "We run a 45-room hotel, a multi-cuisine restaurant, and a banquet hall. Before PixelGo we had three disconnected systems. <strong>Now everything is on one unified screen</strong>. Aadhaar scanning cut check-in lines by 70%, and C-Forms compile automatically."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-blue">RS</div>
                    <div class="author-info">
                        <strong>Rajesh Sharma</strong>
                        <span class="property-sub">General Manager • The Grand Residency, Nagpur</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Hotel GM • 45 Rooms</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="hourly">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-purple"><i class="las la-bolt"></i> +35% Transit Rev</span>
                </div>
                <blockquote class="feedback-quote">
                    "The hourly transit booking feature alone pays for our subscription. We get airport transit travelers that we were turning away before. <strong>Selling a room for a 6-hour block during the day and selling it again overnight</strong> doubled our room yield."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-purple">PK</div>
                    <div class="author-info">
                        <strong>Pankaj Kumar</strong>
                        <span class="property-sub">Owner • Shiv Palace Hotels, Indore</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Hotelier • 28 Rooms</span>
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
            <h2>Ready to Elevate Your Hotel Operations?</h2>
            <p>Setup your PixelGo hotel management workspace in under 10 minutes with zero upfront hardware costs.</p>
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
    border-top: 4px solid var(--green);
    background: #fcfdfc;
    box-shadow: 0 10px 25px -5px rgba(10, 108, 58, 0.08);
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
.tag-after { background: #dcfce7; color: #15803d; }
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
.id-scanner-box, .folio-mock-box {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.id-badge-row {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
}
.badge-kyc { background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-weight: 600; }
.badge-timer { background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; font-weight: 600; }
.guest-details-mock {
    font-size: 11.5px;
    line-height: 1.5;
    color: var(--ink-2);
    background: #f8fafc;
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
}
.progress-bar-wrap {
    height: 4px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
}
.progress-bar-fill {
    height: 100%;
    background: #16a34a;
}
.folio-mock-row {
    display: grid;
    grid-template-columns: 1.4fr 1fr 0.8fr;
    font-size: 11px;
    padding: 4px 0;
    border-bottom: 1px solid #f1f5f9;
}
.folio-mock-row.header-row {
    font-weight: 700;
    color: var(--muted);
    border-bottom: 1px solid #e2e8f0;
}
.folio-mock-row.highlight-sync {
    background: #f0fdf4;
    padding: 4px 6px;
    border-radius: 4px;
}
.folio-mock-total {
    display: flex;
    justify-content: space-between;
    padding-top: 8px;
    font-size: 12px;
}
.hk-grid-mock {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}
.hk-room-tile {
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 8px;
    text-align: center;
}
.hk-rnum { font-weight: 800; font-size: 13px; display: block; color: var(--ink); }
.hk-status { font-size: 10px; font-weight: 600; display: block; margin-top: 2px; }
.tile-clean { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
.tile-dirty { background: #fefce8; border-color: #fef08a; color: #854d0e; }
.tile-dnd { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
.tile-inspect { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }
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
