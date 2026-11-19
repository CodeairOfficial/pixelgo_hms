@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Hero Section -->
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge bg-teal">LUXURY RESORTS &amp; CLUBS</span>
            <span class="pill-text">Multi-Outlet Villa Folios &bull; Off-Season Pause Billing</span>
        </div>
        <h1 class="display-4 fw-bold mb-3">Resort, Villa &amp; Club <span class="accent">Management Engine</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 720px;">
            Unify sprawling villas, Ayurvedic spas, poolside bars, and adventure activities under a single central guest folio &mdash; with zero fees during off-season closures.
        </p>
        <div class="cta-row mt-4" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn-primary-astryx" href="{{ route('vendor.request') }}">Start 14-Day Free Trial &rarr;</a>
            <a class="btn-secondary-astryx" href="{{ route('contact') }}">Schedule Live Resort Demo</a>
        </div>
    </div>
</section>

<!-- Before vs After Comparison Grid -->
<section class="sec py-5">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-chip chip-primary mb-2">OPERATIONAL TRANSFORMATION</span>
            <h2>Stop Disconnected Outlets &amp; Off-Season Waste</h2>
            <p>Sprawling resort acreage creates communication gaps and revenue leaks. See how PixelGo unifies every corner of your property.</p>
        </div>

        <div class="astryx-comparison-grid">
            <!-- Before Card -->
            <div class="comp-col comp-before">
                <div class="comp-header">
                    <span class="comp-tag tag-before"><i class="las la-times-circle"></i> BEFORE PIXELGO</span>
                    <h3 class="comp-title">The Sprawling Acreage Chaos</h3>
                    <p class="comp-desc">Lost poolside slips, delayed spa billing, and paying full software fees while shut.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Delayed Villa Folio Posting</strong>
                            <p>Paper slips from remote poolside bars, wellness spas, and adventure desks take hours to reach reception, missing departing guests.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Network Blindspots at Outer Cottages</strong>
                            <p>Cloud systems crash or freeze when attendants take food and drink orders on beach cabanas or mountain garden lawns with weak Wi-Fi.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Paying Full Fees During Off-Season Closures</strong>
                            <p>Resorts in hill stations (monsoon/snow) or beach retreats are forced to pay hefty software charges during 3-4 months of shut operations.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Fragmented Guest Activity Schedules</strong>
                            <p>No central visibility into spa bookings, boat rides, or candlelit dinners, leading to double-booked masseuses and frustrated luxury guests.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Chaotic Family Checkout Invoicing</strong>
                            <p>Large family groups booking multiple villas struggle with separate dining, bar, and activity bills, causing 25-minute checkout queues.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- After Card -->
            <div class="comp-col comp-after">
                <div class="comp-header">
                    <span class="comp-tag tag-after"><i class="las la-check-circle"></i> AFTER PIXELGO</span>
                    <h3 class="comp-title">Unified Resort Harmony</h3>
                    <p class="comp-desc">Single master central folio with offline mobile sync and automatic off-season billing freeze.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Real-Time Central Villa Folio Sync</strong>
                            <p>Every cocktail, Ayurvedic massage, jet-ski rental, and in-room meal posts to the master villa folio in under 2 seconds with signature capture.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Offline-Resilient Mobile POS Tablets</strong>
                            <p>Beach attendants and pool captains punch orders on lightweight tablets even in Wi-Fi dead-zones; data auto-syncs the second connection restores.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>"Pause While Closed" Off-Season Policy</strong>
                            <p>Freeze recurring software fees with 1 click during off-season closures. Pay zero fees while shut and resume seamlessly on reopening.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Unified Activity &amp; Wellness Scheduler</strong>
                            <p>Manage spa therapy rooms, private yoga sessions, and adventure tours on a synchronized visual schedule linked to guest stays.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>1-Click Multi-Villa Consolidated Billing</strong>
                            <p>Consolidate multiple cottages, villas, and suites into a single clean GST tax invoice settled via UPI, card, or corporate credit in 45 seconds.</p>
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
            <h2>Purpose-Built for Luxury Resorts &amp; Sprawling Clubs</h2>
            <p>Experience how luxury retreat operators manage multi-outlet guest experiences effortlessly.</p>
        </div>

        <div class="astryx-mockup-grid">
            <!-- Mockup Card 1: Villa Folio Hub -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">VILLA FOLIO HUB &bull; CENTRAL MULTI-OUTLET SYNC</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="villa-folio-box">
                            <div class="villa-top-row">
                                <strong>Villa 104 &mdash; Sunset Private Pool Cottage</strong>
                                <span class="badge-teal">In-House</span>
                            </div>
                            <div class="outlet-charges-list">
                                <div class="charge-row">
                                    <span><i class="las la-spa text-teal"></i> Ayurvedic Abhyanga Massage (Ayur Spa)</span>
                                    <strong>₹ 3,800</strong>
                                </div>
                                <div class="charge-row">
                                    <span><i class="las la-cocktail text-purple"></i> 2x Sunset Mojitos (Poolside Bar)</span>
                                    <strong>₹ 950</strong>
                                </div>
                                <div class="charge-row">
                                    <span><i class="las la-utensils text-green"></i> Candlelit Beach Dinner (Dining)</span>
                                    <strong>₹ 4,200</strong>
                                </div>
                            </div>
                            <div class="villa-folio-total">
                                <span>Master Outstanding: <strong>₹ 26,450</strong></span>
                                <span class="badge-synced"><i class="las la-check-circle"></i> All Outlets Synced</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Central Villa Folio Integration</h3>
                    <p>Whether a guest orders a cocktail at the infinity pool, takes an Ayurvedic spa treatment, or rents quad bikes, charges post automatically to their central villa folio with verified digital signatures, preventing lost revenue.</p>
                </div>
            </div>

            <!-- Mockup Card 2: Offline Poolside POS -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">OFFLINE TABLET POS &bull; CABANA &amp; BEACH</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="offline-pos-box">
                            <div class="offline-banner">
                                <i class="las la-wifi-slash"></i>
                                <span>Offline Mode Active &bull; Local Cache Safeguard</span>
                            </div>
                            <div class="cabana-order-card">
                                <strong>Cabana #6 (Beach Lawn)</strong>
                                <p>1x Woodfired Pizza, 2x Fresh Tender Coconut</p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="badge-stored"><i class="las la-save"></i> KOT Stored Locally</span>
                                    <strong class="text-dark">₹ 1,150</strong>
                                </div>
                            </div>
                            <div class="sync-ping-row mt-2">
                                <span class="text-success small fw-bold"><i class="las la-sync"></i> Will auto-sync in 1.2s when near router</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Offline-Resilient Mobile Ordering</h3>
                    <p>Beach attendants and cabana stewards can take orders anywhere across large grounds without Wi-Fi dropouts. PixelGo stores orders in encrypted local cache, automatically routing kitchen tickets the instant connection is detected.</p>
                </div>
            </div>

            <!-- Mockup Card 3: Seasonal Pause Switch -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">OWNER HUB &bull; SEASONAL PAUSE CONTROLS</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="pause-control-box">
                            <div class="pause-toggle-row">
                                <div>
                                    <strong class="d-block text-dark">Monsoon Off-Season Pause</strong>
                                    <span class="text-muted small">Jul 01 &mdash; Sep 30 (3 Months Shut)</span>
                                </div>
                                <span class="badge-paused"><i class="las la-pause-circle"></i> PAUSED</span>
                            </div>
                            <div class="pause-savings-box mt-3">
                                <span class="save-tag">Subscription Fee During Closure</span>
                                <strong class="save-val">₹ 0.00 / month</strong>
                                <span class="text-muted small d-block mt-1">Prepaid balance safely credited for reopening</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>"Pause While Closed" Off-Season Policy</h3>
                    <p>Never pay for software while your resort is closed for monsoons, severe winter snow, or scheduled property renovations. Toggle the Pause switch in your Owner Hub to freeze recurring billing with zero penalties.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6 Core Capabilities Grid -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>6 Capabilities Built Specifically for Luxury Resorts &amp; Clubs</h2>
        </div>
        <div class="astryx-capabilities-grid">
            <div class="cap-card">
                <div class="cap-icon-box bg-teal"><i class="las la-umbrella-beach"></i></div>
                <h3>Multi-Outlet Central Villa Folio</h3>
                <p>Every beverage from the beach bar, wellness treatment at the spa, or adventure tour automatically rolls into the guest's central villa folio in real time.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-teal"><i class="las la-wifi"></i></div>
                <h3>Offline-Resilient Mobile Ordering</h3>
                <p>Equip poolside and lawn attendants with lightweight mobile tablet POS devices that work flawlessly even in property Wi-Fi dead-zones.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-teal"><i class="las la-pause"></i></div>
                <h3>Seasonal Off-Season Billing Pause</h3>
                <p>Automatically freeze your recurring software fees during off-season closures or property maintenance. Pay zero rupees while closed.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-teal"><i class="las la-spa"></i></div>
                <h3>Spa &amp; Wellness Resource Booking</h3>
                <p>Manage Ayurvedic therapy rooms, massage specialists, and private yoga sessions on a visual calendar linked directly to guest stay profiles.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-teal"><i class="las la-broom"></i></div>
                <h3>Cottage &amp; Villa Housekeeping Audits</h3>
                <p>Floor boys and supervisors complete digital cleaning checklists on mobile, uploading room photos before clearing villas for guest arrival.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-teal"><i class="las la-file-invoice-dollar"></i></div>
                <h3>Consolidated Family Group Checkout</h3>
                <p>Merge multiple villas and cottages into a single consolidated master GST invoice settled in under 45 seconds via UPI, card, or corporate ledger.</p>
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
                    <strong>1. 45-Second Villa Check-in &amp; Welcome</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Front desk staff scan guest ID via mobile camera OCR, allocate a verified clean villa, and initiate the central folio.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>2. Seamless Sprawling Outlet Auto-Posting</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Guests order cocktails by the pool, indulge in spa treatments, or rent boats; charges post instantly to the master villa folio.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>3. Consolidated WhatsApp Checkout &amp; Departure</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Review all stay incidentals on one clear itemized tax invoice, settle via UPI or card, and receive official tax bills on WhatsApp.</p>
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
                <span class="pill-badge bg-teal text-white">VERIFIED RESORT OPERATOR FEEDBACK</span>
                <span class="pill-text">Rated 4.9/5 Across 180+ Luxury Resorts &amp; Clubs</span>
            </div>
            <h2>Trusted by Luxury Resorts &amp; Heritage Retreats Across India</h2>
            <p class="text-muted">Real general managers and resort owners who unified sprawling property operations with PixelGo.</p>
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
                <span class="proof-value">100%</span>
                <span class="proof-caption">Central Outlet Folio Sync</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">₹0.00</span>
                <span class="proof-caption">Fees During Off-Season Pause</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">< 60s</span>
                <span class="proof-caption">Avg Multi-Villa Checkout</span>
            </div>
        </div>

        <!-- Interactive Category Filters -->
        <div class="feedback-filter-bar">
            <button type="button" class="feedback-filter-btn active" onclick="filterFeedback('all', this)">All Reviews (5.0)</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('spa', this)">Spa &amp; Villa Sync</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('pause', this)">Off-Season Pause</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('offline', this)">Offline Beach POS</button>
            
        </div>

        <!-- Feedback Cards Grid -->
        <div class="astryx-feedback-grid">
            
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="spa">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-success"><i class="las la-spa"></i> Zero Lost Spa Bills</span>
                </div>
                <blockquote class="feedback-quote">
                    "We operate a 28-villa eco-resort spread over 15 acres. In our past setup, paper chits from the Ayurvedic spa and poolside bar would take hours to reach reception, causing massive checkout delays and unbilled meals. With PixelGo, <strong>every massage and cocktail lands on the villa folio in real time</strong>. Our checkout time plummeted from 15 minutes to under 60 seconds."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-teal">AS</div>
                    <div class="author-info">
                        <strong>Ananya Sen</strong>
                        <span class="property-sub">Managing Director • Wildflower Hills Resort &amp; Spa, Coorg</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Resort Customer • 2 Years</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="pause">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-primary"><i class="las la-pause"></i> ₹54,000 Saved in Pause</span>
                </div>
                <blockquote class="feedback-quote">
                    "The 'Pause While Closed' policy is a true game-changer. We close our Manali resort for 3 months during severe winter snow. With our previous legacy PMS, we were forced to pay ₹18,000 every month even while empty. <strong>PixelGo freezes billing automatically with 1 click</strong>. That honesty alone won our loyalty."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-blue">RT</div>
                    <div class="author-info">
                        <strong>Rohit Thakur</strong>
                        <span class="property-sub">Owner • Snowline Luxury Retreat &amp; Spa, Manali</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Seasonal Resort Customer</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="offline">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-orange"><i class="las la-wifi-slash"></i> Offline Beach Sync</span>
                </div>
                <blockquote class="feedback-quote">
                    "Our beach club has weak Wi-Fi coverage on the outer sunbeds. PixelGo's <strong>offline-resilient tablet POS allows our beach attendants to take drink orders without any network lag</strong>, auto-routing kitchen tickets the moment they walk near the bar router. Zero order drops!"
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-orange">AF</div>
                    <div class="author-info">
                        <strong>Alistair Fernandez</strong>
                        <span class="property-sub">General Manager • Casa De Mar Beach Resort &amp; Club, North Goa</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Beach Club Customer</span>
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
            <h2 class="fw-bold mb-3">Ready to Unify Your Resort Operations With PixelGo?</h2>
            <p class="text-muted mb-4">Set up your villas, wellness spas, and multi-outlet dining in under 15 minutes with our dedicated onboarding team.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn-primary-astryx" href="{{ route('vendor.request') }}">Start 14-Day Free Trial &rarr;</a>
            <a class="btn-secondary-astryx" href="{{ route('public.pricing') }}">View Transparent Pricing</a>
        </div>
        <p class="text-muted small mt-3 mb-0">No credit card required &bull; Free onboarding setup &bull; Zero operational downtime</p>
    </div>
</section>

<style>
/* Astryx Design Tokens for Resort */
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
.pill-badge.bg-teal { background: #0d9488; }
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

/* Resort Specific Mockup Elements */
.villa-folio-box {
    background: #f0fdfa;
    border: 1px solid #ccfbf1;
    border-radius: 8px;
    padding: 12px;
}
.villa-top-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.8rem;
    font-weight: 700;
    color: #115e59;
    margin-bottom: 10px;
}
.badge-teal { background: #0d9488; color: #ffffff; padding: 2px 8px; border-radius: 999px; font-size: 0.68rem; }
.outlet-charges-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 0.75rem;
}
.charge-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 6px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 4px;
}
.villa-folio-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    padding-top: 8px;
    border-top: 1px dashed #2dd4bf;
    font-size: 0.78rem;
}
.badge-synced { background: #dcfce7; color: #15803d; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: 700; }

.offline-pos-box {
    background: #fffbeb;
    border: 1px solid #fef3c7;
    border-radius: 8px;
    padding: 12px;
}
.offline-banner {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    font-weight: 700;
    color: #b45309;
    margin-bottom: 10px;
}
.cabana-order-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 10px;
}
.cabana-order-card strong { font-size: 0.8rem; display: block; color: #0f172a; }
.cabana-order-card p { font-size: 0.72rem; color: #64748b; margin: 2px 0 0; }
.badge-stored { font-size: 0.7rem; color: #0369a1; background: #e0f2fe; padding: 2px 6px; border-radius: 4px; font-weight: 700; }

.pause-control-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px;
}
.pause-toggle-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.badge-paused {
    background: #eff6ff;
    color: #2563eb;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 4px 8px;
    border-radius: 999px;
    border: 1px solid #bfdbfe;
}
.pause-savings-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 10px;
    text-align: center;
}
.save-tag { font-size: 0.72rem; color: #64748b; text-transform: uppercase; font-weight: 700; }
.save-val { font-size: 1.35rem; font-weight: 800; color: #16a34a; display: block; margin: 2px 0; }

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
.cap-icon-box.bg-teal { background: #0d9488; }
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
.bg-teal-soft { background: #f0fdfa; color: #0d9488; }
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
