@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Hero Section -->
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge bg-pink">EVENT SCHEDULE &amp; BEO ENGINE</span>
            <span class="pill-text">Banquet Event Orders &bull; Multi-Hall Slot Locking</span>
        </div>
        <h1 class="display-4 fw-bold mb-3">Banquet Hall, Lawns &amp; <span class="accent">BEO Management</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 720px;">
            Eliminate wedding date double-booking, auto-generate official multi-department BEOs, automate milestone advance token reminders, and unify catering with room blocks.
        </p>
        <div class="cta-row mt-4" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn-primary-astryx" href="{{ route('vendor.request') }}">Start 14-Day Free Trial &rarr;</a>
            <a class="btn-secondary-astryx" href="{{ route('contact') }}">Schedule Live Venue Demo</a>
        </div>
    </div>
</section>

<!-- Before vs After Comparison Grid -->
<section class="sec py-5">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-chip chip-primary mb-2">OPERATIONAL TRANSFORMATION</span>
            <h2>Stop Overlapping Hall Clashes &amp; Lost Advance Tokens</h2>
            <p>Weddings and corporate galas carry zero tolerance for error. See how PixelGo replaces paper diary confusion with precision event coordination.</p>
        </div>

        <div class="astryx-comparison-grid">
            <!-- Before Card -->
            <div class="comp-col comp-before">
                <div class="comp-header">
                    <span class="comp-tag tag-before"><i class="las la-times-circle"></i> BEFORE PIXELGO</span>
                    <h3 class="comp-title">The Paper Diary Event Chaos</h3>
                    <p class="comp-desc">Manual diary notes, overlapping wedding slots, and delayed catering checklists.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Catastrophic Hall Double-Bookings</strong>
                            <p>Staff take wedding inquiry tokens on physical desk diaries without real-time cross-checks, resulting in overlapping morning/evening slot disputes.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Lost Paper Menu &amp; Decor Slips</strong>
                            <p>Handwritten client food preferences and stage requirements get misplaced, causing kitchen panic and wrong dishes on event day.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Delayed Advance Payment Recoveries</strong>
                            <p>Event managers forget to chase the second 50% advance milestone, leaving substantial unpaid catering dues on wedding night.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Disconnected Hotel Room Blocks</strong>
                            <p>Wedding party guest rooms operate on a separate system from the banquet hall, causing double billing and checkout confusion.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Tax Notice Vulnerabilities</strong>
                            <p>Mismatched hall rental (SAC 9972) and outdoor catering (SAC 996331) GST tax slabs trigger audit queries from tax authorities.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- After Card -->
            <div class="comp-col comp-after">
                <div class="comp-header">
                    <span class="comp-tag tag-after"><i class="las la-check-circle"></i> AFTER PIXELGO</span>
                    <h3 class="comp-title">Flawless Banquet Precision</h3>
                    <p class="comp-desc">Single master visual event calendar with multi-department BEO distribution.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Conflict-Free Visual Venue Matrix</strong>
                            <p>Lock Morning (8AM-3PM), Evening (6PM-12AM), or Full-Day blocks with mandatory 2-hour turnaround buffers for teardown and cleaning.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>1-Click Multi-Page Branded BEO PDF</strong>
                            <p>Instantly generate official Banquet Event Orders with per-plate catering specs, stage setups, and digital client approval signatures.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Automated WhatsApp Installment Reminders</strong>
                            <p>PixelGo automatically pings the host with UPI payment links before each milestone: 25% token, 50% tasting, and final settlement.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Unified Wedding Group Room Blocks</strong>
                            <p>Link 20 to 50 guest rooms directly to the master Banquet Event folio, allowing the host to settle all charges under one tax invoice.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Statutory Composite GST Split Invoicing</strong>
                            <p>Clean statutory breakdown of venue rental and food catering GST with validated B2B GSTIN input tax credit formatting.</p>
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
            <span class="astryx-chip chip-primary mb-2">LIVE SYSTEM MOCKUPS</span>
            <h2>Architected for Indian Weddings &amp; Corporate Galas</h2>
            <p>See how event coordinators and banquet managers manage multi-hall schedules on PixelGo.</p>
        </div>

        <div class="astryx-mockup-grid">
            <!-- Mockup Card 1: Venue Slot Matrix -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">VENUE SCHEDULER &bull; MULTI-HALL MATRIX</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="hall-slot-matrix">
                            <div class="slot-row">
                                <span class="hall-name">Grand Ballroom</span>
                                <span class="slot-badge badge-booked">Evening &bull; Verma Wedding (800 Pax)</span>
                            </div>
                            <div class="slot-row">
                                <span class="hall-name">Royal Crystal Lawn</span>
                                <span class="slot-badge badge-booked">Full Day &bull; Sangeet &amp; Gala (1,200 Pax)</span>
                            </div>
                            <div class="slot-row">
                                <span class="hall-name">Summit Hall A</span>
                                <span class="slot-badge badge-vacant"><i class="las la-check"></i> Morning Available (8AM-3PM)</span>
                            </div>
                        </div>
                        <div class="turnaround-alert mt-2">
                            <i class="las la-shield-alt text-success"></i>
                            <span>2-Hour Auto-Turnaround Buffer Enforced (No Slot Overlap)</span>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Visual Multi-Hall Availability Matrix</h3>
                    <p>Prevent scheduling conflicts across multiple ballrooms, open-air lawns, and conference halls. Color-coded morning, evening, and full-day slots automatically block out dates and lock in turn-around buffers for setup.</p>
                </div>
            </div>

            <!-- Mockup Card 2: BEO Builder -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">BEO BUILDER &bull; CATERING &amp; DECOR SPECS</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="beo-summary-box">
                            <div class="beo-top-meta">
                                <strong>BEO #2024-89 &bull; Verma Sangeet</strong>
                                <span class="badge-pink">Confirmed</span>
                            </div>
                            <div class="beo-menu-lines">
                                <div><i class="las la-check-circle text-success"></i> <strong>Live Counters:</strong> Amritsari Kulcha, Dim Sum, Chaat</div>
                                <div><i class="las la-check-circle text-success"></i> <strong>Main Course:</strong> Dal Makhani, Paneer Lababdar, Dum Biryani</div>
                                <div><i class="las la-check-circle text-success"></i> <strong>Dessert:</strong> Kesar Jalebi with Rabri &bull; 800 Pax @ ₹1,450</div>
                            </div>
                            <div class="beo-footer-line">
                                <span>Catering Total: <strong>₹ 11,60,000</strong></span>
                                <span class="badge-pdf"><i class="las la-file-pdf"></i> PDF Dispatched</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Banquet Event Order (BEO) PDF Generator</h3>
                    <p>Build per-plate catering menus, seating arrangements, stage decor, and AV setups with a few clicks. PixelGo compiles an official multi-department BEO PDF distributed instantly to the kitchen head chef and decor teams.</p>
                </div>
            </div>

            <!-- Mockup Card 3: Milestone Advance Ledger -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">ADVANCE LEDGER &bull; MILESTONE REMINDERS</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="milestone-track">
                            <div class="m-step done">
                                <span class="step-num"><i class="las la-check"></i></span>
                                <div class="step-info">
                                    <strong>25% Booking Token (₹ 3,50,000)</strong>
                                    <span>Settled via NEFT &bull; Receipt #1041</span>
                                </div>
                            </div>
                            <div class="m-step active">
                                <span class="step-num">2</span>
                                <div class="step-info">
                                    <strong>50% Tasting Milestone (₹ 7,00,000)</strong>
                                    <span class="text-warning">Due in 3 Days &bull; WhatsApp Ping Sent</span>
                                </div>
                            </div>
                            <div class="m-step">
                                <span class="step-num">3</span>
                                <div class="step-info">
                                    <strong>25% Event Day Final Balance</strong>
                                    <span>Due on Event Date</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Automated Advance Payment Chasing</h3>
                    <p>Track token advances, food-tasting milestones, and final caution money deposits. PixelGo triggers automated WhatsApp payment reminders with UPI QR codes, ensuring 100% of event funds are secured on schedule.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6 Core Capabilities Grid -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>6 Capabilities Built for High-Stakes Banquets</h2>
        </div>
        <div class="astryx-capabilities-grid">
            <div class="cap-card">
                <div class="cap-icon-box bg-pink"><i class="las la-calendar-check"></i></div>
                <h3>Multi-Hall Slot Conflict Locking</h3>
                <p>Prevent disastrous double-bookings. Manage ballrooms, lawns, and poolside decks across morning and evening slots with automated turnaround cleaning buffers.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-pink"><i class="las la-file-contract"></i></div>
                <h3>1-Click Official BEO Generation</h3>
                <p>Compile comprehensive Banquet Event Orders including per-plate food menus, bar setups, audio/visual specs, and digital client signatures in minutes.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-pink"><i class="las la-utensils"></i></div>
                <h3>Per-Plate Catering Costing</h3>
                <p>Configure customizable per-plate menus across Gold, Platinum, and Royal tiers with instant food margin calculations and live kitchen ingredient forecasting.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-pink"><i class="las la-comments-dollar"></i></div>
                <h3>Milestone WhatsApp Reminders</h3>
                <p>Automate payment reminders for 25% token advances and 50% catering tasting milestones with embedded UPI payment links sent to the event host.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-pink"><i class="las la-hotel"></i></div>
                <h3>Wedding Room Block Integration</h3>
                <p>Link group hotel room blocks directly to the master banquet folio, letting families settle room charges and hall catering in a unified tax invoice.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-pink"><i class="las la-file-invoice"></i></div>
                <h3>Statutory Composite GST Billing</h3>
                <p>Clean statutory breakdown of venue rental (SAC 9972) and food catering (SAC 996331) with validated B2B corporate GSTIN input tax credit formatting.</p>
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
                    <strong>1. Visual Date &amp; Hall Lock</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Banquet manager selects the venue on the visual scheduler, picks morning or evening slot, and records the booking token.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>2. Collaborative BEO Customization</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Build per-plate menus and decor requirements with the client; PixelGo dispatches tailored BEO PDFs to head chef and floor teams.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>3. Final Settlement &amp; Tax Invoicing</strong>
                    <p style="color:var(--muted);margin:4px 0 0">On event night, incidentals and extra plates reconcile automatically; client receives an official GST split invoice via WhatsApp.</p>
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
                <span class="pill-badge bg-pink text-white">VERIFIED VENUE OPERATOR FEEDBACK</span>
                <span class="pill-text">Rated 4.9/5 Across 220+ Banquet Halls &amp; Lawns</span>
            </div>
            <h2>Trusted by India's Top Banquet &amp; Convention Lawns</h2>
            <p class="text-muted">Real convention center owners and wedding hall directors who eliminated double-bookings with PixelGo.</p>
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
                <span class="proof-value">0</span>
                <span class="proof-caption">Scheduling Conflicts (100% Lock)</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">₹14L+</span>
                <span class="proof-caption">Avg Single Event Folio Handled</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">100%</span>
                <span class="proof-caption">On-Time Advance Collection</span>
            </div>
        </div>

        <!-- Interactive Category Filters -->
        <div class="feedback-filter-bar">
            <button type="button" class="feedback-filter-btn active" onclick="filterFeedback('all', this)">All Reviews (5.0)</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('slots', this)">Hall Slot Locking</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('beo', this)">1-Click BEO PDFs</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('rooms', this)">Room Blocks Linked</button>
            
        </div>

        <!-- Feedback Cards Grid -->
        <div class="astryx-feedback-grid">
            
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="slots">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-success"><i class="las la-shield-alt"></i> Zero Slot Clashes</span>
                </div>
                <blockquote class="feedback-quote">
                    "Double-booking a wedding hall is every venue owner's worst nightmare. In our paper diary days, two managers once booked the same evening slot. With PixelGo's <strong>automated slot conflict locking and turnaround buffers</strong>, we hosted 142 wedding functions this past season with zero friction."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-pink">MD</div>
                    <div class="author-info">
                        <strong>Mahendra Deshmukh</strong>
                        <span class="property-sub">Managing Director • Royal Palm Palace &amp; Lawns, Pune</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Banquet Customer • 2 Years</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="beo">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-primary"><i class="las la-file-pdf"></i> 1-Click BEOs</span>
                </div>
                <blockquote class="feedback-quote">
                    "Our corporate clients from TCS and Infosys demand detailed BEOs with stage specs, AV setup, and exact per-plate catering menus. <strong>We generate professional branded BEO PDFs directly in PixelGo in front of the client in 5 minutes</strong>. The speed and professionalism instantly close deals."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-blue">SS</div>
                    <div class="author-info">
                        <strong>Sanjay Singhania</strong>
                        <span class="property-sub">Director • Grand Heritage Banquets &amp; Convention, Lucknow</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Event Venue Customer</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="rooms">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-orange"><i class="las la-hotel"></i> Room Blocks Linked</span>
                </div>
                <blockquote class="feedback-quote">
                    "We run a 35-room boutique hotel with an attached 1,000-capacity wedding lawn. <strong>Linking the 35 room blocks to the master banquet folio transformed our billing</strong>. The bride's family settled rooms, catering, and decor under a single consolidated GST tax invoice with zero confusion."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-orange">HK</div>
                    <div class="author-info">
                        <strong>Harpreet Kaur</strong>
                        <span class="property-sub">General Manager • The Golden Leaf Convention &amp; Suites, Chandigarh</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Hotel &amp; Banquet Customer</span>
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
    <div class="wrap text-center">
        <div class="sec-head center mx-auto" style="max-width:680px;">
            <span class="astryx-chip chip-primary mb-2">14-DAY RISK-FREE ONBOARDING</span>
            <h2 class="fw-bold mb-3">Ready to Elevate Your Banquet Venue With PixelGo?</h2>
            <p class="text-muted mb-4">Set up your hall availability calendar and custom BEO catering templates in under 10 minutes with full onboarding support.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn-primary-astryx" href="{{ route('vendor.request') }}">Start 14-Day Free Trial &rarr;</a>
            <a class="btn-secondary-astryx" href="{{ route('public.pricing') }}">View Transparent Pricing</a>
        </div>
        <p class="text-muted small mt-3 mb-0">No credit card required &bull; Free onboarding setup &bull; Zero operational downtime</p>
    </div>
</section>

<style>
/* Astryx Design Tokens for Banquet */
.astryx-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 999px;
    padding: 4px 14px;
    font-size: 0.8rem;
    font-weight: 600;
}
.pill-badge {
    color: #ffffff;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
    letter-spacing: 0.04em;
}
.pill-badge.bg-pink { background: #db2777; }
.pill-text { color: #334155; }

.btn-primary-astryx {
    background: #0f172a;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.15s ease;
    display: inline-flex;
    align-items: center;
}
.btn-primary-astryx:hover { background: #334155; }
.btn-secondary-astryx {
    background: #ffffff;
    border: 1px solid #cbd5e1;
    color: #0f172a !important;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 12px 22px;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.15s ease;
    display: inline-flex;
    align-items: center;
}
.btn-secondary-astryx:hover { background: #f8fafc; }

/* Comparison Grid */
.astryx-comparison-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-top: 32px;
}
@media (max-width: 900px) {
    .astryx-comparison-grid { grid-template-columns: 1fr; }
}
.comp-col {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 28px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
}
.comp-before { border-top: 4px solid #ef4444; }
.comp-after { border-top: 4px solid #22c55e; }
.comp-header { margin-bottom: 24px; }
.comp-tag {
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.05em;
    padding: 4px 10px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
}
.tag-before { background: #fef2f2; color: #dc2626; }
.tag-after { background: #f0fdf4; color: #16a34a; }
.comp-title { font-size: 1.35rem; font-weight: 800; color: #0f172a; margin-bottom: 6px; }
.comp-desc { font-size: 0.88rem; color: #64748b; margin: 0; }
.comp-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 16px; }
.comp-list li { display: flex; align-items: flex-start; gap: 12px; }
.comp-list li i { font-size: 1.25rem; margin-top: 2px; flex-shrink: 0; }
.comp-list li strong { display: block; font-size: 0.92rem; color: #0f172a; margin-bottom: 3px; }
.comp-list li p { font-size: 0.85rem; color: #64748b; line-height: 1.5; margin: 0; }

/* Mockup Grid */
.astryx-mockup-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 32px;
}
@media (max-width: 991px) {
    .astryx-mockup-grid { grid-template-columns: 1fr; }
}
.mockup-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04);
    display: flex;
    flex-direction: column;
}
.mockup-visual {
    background: #f8fafc;
    border-bottom: 1px solid var(--line);
    padding: 16px;
}
.mockup-ui-header {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
}
.dot-ui { width: 8px; height: 8px; border-radius: 50%; }
.dot-red { background: #ef4444; }
.dot-yellow { background: #f59e0b; }
.dot-green { background: #10b981; }
.mockup-title-bar {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    color: #64748b;
    margin-left: 6px;
}
.mockup-ui-body {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 14px;
}
.mockup-desc-wrap {
    padding: 20px;
    flex: 1;
}
.mockup-desc-wrap h3 {
    font-size: 1.15rem;
    font-weight: 700;
    margin-bottom: 8px;
    color: #0f172a;
}
.mockup-desc-wrap p {
    font-size: 0.88rem;
    color: #64748b;
    line-height: 1.6;
    margin: 0;
}

/* Banquet Specific Mockup Elements */
.hall-slot-matrix {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.slot-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
}
.hall-name { font-weight: 700; font-size: 0.82rem; color: #0f172a; }
.slot-badge { font-size: 0.72rem; font-weight: 700; padding: 3px 8px; border-radius: 999px; }
.badge-booked { background: #fce7f3; color: #be185d; }
.badge-vacant { background: #dcfce7; color: #15803d; }
.turnaround-alert {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.72rem;
    color: #166534;
    background: #f0fdf4;
    padding: 6px 10px;
    border-radius: 4px;
}

.beo-summary-box {
    background: #fdf2f8;
    border: 1px solid #fbcfe8;
    border-radius: 8px;
    padding: 12px;
}
.beo-top-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.8rem;
    font-weight: 700;
    color: #9d174d;
    margin-bottom: 8px;
}
.badge-pink { background: #db2777; color: #ffffff; padding: 2px 7px; border-radius: 999px; font-size: 0.68rem; }
.beo-menu-lines {
    display: flex;
    flex-direction: column;
    gap: 5px;
    font-size: 0.75rem;
    color: #374151;
}
.beo-footer-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    padding-top: 8px;
    border-top: 1px dashed #f472b6;
    font-size: 0.78rem;
}
.badge-pdf { background: #0f172a; color: #ffffff; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; }

.milestone-track {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.m-step {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    background: #f8fafc;
}
.m-step.done { background: #f0fdf4; border-color: #bbf7d0; }
.m-step.active { background: #fffbeb; border-color: #fde68a; }
.step-num {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #cbd5e1;
    color: #ffffff;
    display: grid;
    place-items: center;
    font-size: 0.72rem;
    font-weight: 800;
    flex-shrink: 0;
}
.m-step.done .step-num { background: #16a34a; }
.m-step.active .step-num { background: #f59e0b; }
.step-info strong { display: block; font-size: 0.78rem; color: #0f172a; }
.step-info span { display: block; font-size: 0.7rem; color: #64748b; }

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
    color: #ffffff;
    display: grid;
    place-items: center;
    border-radius: 8px;
    font-size: 22px;
    margin-bottom: 16px;
}
.cap-icon-box.bg-pink { background: #db2777; }
.cap-card h3 { font-size: 1.15rem; font-weight: 700; margin: 0 0 8px; color: #0f172a; }
.cap-card p { font-size: 0.88rem; color: #64748b; line-height: 1.6; margin: 0; }

/* Social Proof & Feedback Widgets */
.social-proof-banner {
    display: flex;
    justify-content: center;
    align-items: center;
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 18px 24px;
    margin: 24px auto 0;
    max-width: 920px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
@media (max-width: 768px) {
    .social-proof-banner { flex-direction: column; gap: 16px; }
    .proof-divider { display: none; }
}
.proof-stat-item { text-align: center; padding: 0 20px; }
.proof-num { font-size: 1.6rem; font-weight: 800; color: #0f172a; display: block; }
.proof-label { font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; }
.proof-divider { width: 1px; height: 36px; background: var(--line); }

.astryx-feedback-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
@media (max-width: 991px) {
    .astryx-feedback-grid { grid-template-columns: 1fr; }
}
.feedback-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.feedback-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 20px -4px rgba(0,0,0,0.08);
}
.feedback-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}
.star-rating-row {
    color: #f59e0b;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 2px;
}
.rating-val { font-size: 0.85rem; font-weight: 700; color: #0f172a; margin-left: 6px; }
.metric-badge {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.badge-green { background: #f0fdf4; color: #16a34a; }
.badge-blue { background: #eff6ff; color: #2563eb; }
.badge-orange { background: #fff7ed; color: #ea580c; }

.feedback-quote {
    font-size: 0.92rem;
    color: #334155;
    line-height: 1.6;
    margin: 0 0 20px;
    font-style: normal;
}
.feedback-author {
    display: flex;
    align-items: center;
    gap: 12px;
    border-top: 1px solid #f1f5f9;
    padding-top: 16px;
}
.author-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 0.9rem;
    flex-shrink: 0;
}
.bg-pink-soft { background: #fdf2f8; color: #db2777; }
.bg-blue-soft { background: #eff6ff; color: #2563eb; }
.bg-orange-soft { background: #fff7ed; color: #ea580c; }
.author-info strong { display: block; font-size: 0.92rem; color: #0f172a; }
.author-info span { display: block; font-size: 0.78rem; color: #64748b; line-height: 1.4; }
.verified-tag { color: #16a34a !important; font-weight: 600; margin-top: 2px; }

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
