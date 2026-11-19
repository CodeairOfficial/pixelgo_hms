@extends('templates.basic.layouts.frontend')
@section('content')

<!-- Hero Section -->
<section class="pg-hero text-center py-5">
    <div class="container">
        <div class="astryx-pill mb-3">
            <span class="pill-badge bg-purple">LIQUOR AUDIT &amp; EXCISE ENGINE</span>
            <span class="pill-text">Milliliter Portion Control &bull; State Excise FL-9 Registers</span>
        </div>
        <h1 class="display-4 fw-bold mb-3">Bar, Pub &amp; Nightclub <span class="accent">Liquor Engine</span></h1>
        <p class="lead text-muted mx-auto" style="max-width: 720px;">
            Eliminate unrecorded 30ml/60ml peg shrinkage, automate state excise compliance, accelerate peak-hour tab billing, and post drinks directly to guest hotel rooms.
        </p>
        <div class="cta-row mt-4" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn-primary-astryx" href="{{ route('vendor.request') }}">Start 14-Day Free Trial &rarr;</a>
            <a class="btn-secondary-astryx" href="{{ route('contact') }}">Schedule Live Bar Demo</a>
        </div>
    </div>
</section>

<!-- Before vs After Comparison Grid -->
<section class="sec py-5">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-chip chip-primary mb-2">OPERATIONAL TRANSFORMATION</span>
            <h2>Stop Unrecorded Peg Pours &amp; State Excise Fines</h2>
            <p>Liquor is your highest-margin yet highest-shrinkage department. See how PixelGo replaces manual bartender leaks with precision portion accountability.</p>
        </div>

        <div class="astryx-comparison-grid">
            <!-- Before Card -->
            <div class="comp-col comp-before">
                <div class="comp-header">
                    <span class="comp-tag tag-before"><i class="las la-times-circle"></i> BEFORE PIXELGO</span>
                    <h3 class="comp-title">The High-Leakage Bar Chaos</h3>
                    <p class="comp-desc">Unmeasured over-pours, freebie drinks for friends, and panic during excise audits.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Unaccounted Peg Shrinkage</strong>
                            <p>Bartenders free-pour drinks without measurement. A 750ml bottle yields only 18-20 pegs instead of 25, leaking thousands in alcohol nightly.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Unauthorized Complimentary Drinks</strong>
                            <p>Staff hand out free drinks to acquaintances or cancel punched KOTs after serving without manager authorization.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>2-Hour Daily Excise Bookkeeping</strong>
                            <p>Bar managers stay up till 2:00 AM manually tallying opening stock, receipts, and sales in physical FL-9 register ledgers.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Peak Hour Tab Billing Slowdowns</strong>
                            <p>Packed Friday night counters crawl as bartenders struggle with slow, clunky billing terminals while patrons wait for drinks.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-times text-danger"></i>
                        <div>
                            <strong>Lost In-House Hotel Room Charges</strong>
                            <p>Lounge patrons order cocktails to their hotel rooms, but paper slips fail to reach front desk before morning checkout.</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- After Card -->
            <div class="comp-col comp-after">
                <div class="comp-header">
                    <span class="comp-tag tag-after"><i class="las la-check-circle"></i> AFTER PIXELGO</span>
                    <h3 class="comp-title">Precision Milliliter Control</h3>
                    <p class="comp-desc">Real-time inventory deduction down to 30ml with automated statutory excise reporting.</p>
                </div>
                <ul class="comp-list">
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Exact 30ml / 60ml Peg Portion Tracking</strong>
                            <p>Every drink punched decrements exact volume (25 pegs per 750ml bottle). Shift-end scale weights instantly expose any discrepancy.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Manager PIN Required for Comps &amp; Spills</strong>
                            <p>No bartender can void a drink or issue a complimentary pour without supervisor PIN approval and recorded justification.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Automated State Excise Daily Registers (FL-9)</strong>
                            <p>One-click generation of statutory Brand-wise Opening, Receipts, Sales, and Closing Stock registers ready for excise inspection.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Sub-2-Second Barcode Tab Billing</strong>
                            <p>Scan bottle barcodes or tap speed-dial cocktail tiles on touchscreen terminals for lightning-fast rush hour counter billing.</p>
                        </div>
                    </li>
                    <li>
                        <i class="las la-check text-success"></i>
                        <div>
                            <strong>Real-Time Hotel Room Folio Posting</strong>
                            <p>Lounge drinks post instantly to the guest's hotel room folio with digital signature capture, eliminating checkout disputes.</p>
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
            <h2>Engineered for High-Velocity Bar Operations</h2>
            <p>Inspect the actual workflows bartenders and beverage managers use every night on PixelGo.</p>
        </div>

        <div class="astryx-mockup-grid">
            <!-- Mockup Card 1: Peg Level Tracker -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">BOTTLE DIPSTICK &bull; PEG LEVEL AUDIT</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="bar-bottle-meter">
                            <div class="bottle-info-row">
                                <span class="b-brand">Johnnie Walker Black Label (750ml)</span>
                                <span class="b-batch">Batch: #IND-9024</span>
                            </div>
                            <div class="meter-bar-track">
                                <div class="meter-bar-fill bg-purple" style="width: 68%;"></div>
                            </div>
                            <div class="meter-stat-row">
                                <span>Remaining: <strong>510 ml (17 / 25 Pegs)</strong></span>
                                <span class="text-success fw-bold"><i class="las la-check-circle"></i> 0.0ml Variance</span>
                            </div>
                        </div>
                        <div class="recent-pours-list">
                            <div class="pour-item">
                                <span>21:42 &bull; 60ml Large Peg &rarr; Table 7</span>
                                <strong class="text-dark">₹ 750</strong>
                            </div>
                            <div class="pour-item">
                                <span>21:38 &bull; 30ml Small Peg &rarr; Room 201 (Folio)</span>
                                <strong class="text-dark">₹ 420</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Real-Time Milliliter Volume Deduction</h3>
                    <p>Every small (30ml), large (60ml), or cocktail base spirit pour automatically decrements the open bottle volume. Supervisors weigh open bottles at shift close to detect unauthorized shrinkage down to the milliliter.</p>
                </div>
            </div>

            <!-- Mockup Card 2: State Excise Register -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">EXCISE COMPLIANCE &bull; FORM FL-9 AUTO-REGISTER</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="excise-tbl-mock">
                            <div class="excise-row excise-head">
                                <span>Brand</span>
                                <span>Opening</span>
                                <span>Receipts</span>
                                <span>Sales (BL)</span>
                                <span>Closing</span>
                            </div>
                            <div class="excise-row">
                                <span>Glenfiddich 12Y</span>
                                <span>6.75 BL</span>
                                <span>3.00 BL</span>
                                <span>2.25 BL</span>
                                <span class="fw-bold">7.50 BL</span>
                            </div>
                            <div class="excise-row">
                                <span>Absolut Vodka</span>
                                <span>12.00 BL</span>
                                <span>0.00 BL</span>
                                <span>4.50 BL</span>
                                <span class="fw-bold">7.50 BL</span>
                            </div>
                            <div class="excise-row">
                                <span>Kingfisher Ultra</span>
                                <span>48 Pts</span>
                                <span>24 Pts</span>
                                <span>32 Pts</span>
                                <span class="fw-bold">40 Pts</span>
                            </div>
                        </div>
                        <div class="excise-status-row">
                            <span class="badge-excise"><i class="las la-stamp"></i> Excise Format Compliant</span>
                            <span class="text-muted small">Auto-Compiled 23:59 IST</span>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>1-Click State Excise Daily Registers</h3>
                    <p>No more midnight ledger calculations. PixelGo automatically translates daily POS drink sales into official State Excise Brand Registers with opening balances, bonded warehouse receipts, bulk liters sold, and physical closing stock.</p>
                </div>
            </div>

            <!-- Mockup Card 3: Express Tab Billing -->
            <div class="mockup-card">
                <div class="mockup-visual">
                    <div class="mockup-ui-header">
                        <span class="dot-ui dot-red"></span>
                        <span class="dot-ui dot-yellow"></span>
                        <span class="dot-ui dot-green"></span>
                        <span class="mockup-title-bar">EXPRESS TOUCH TAB BILLING &bull; RUSH HOUR</span>
                    </div>
                    <div class="mockup-ui-body">
                        <div class="tab-cocktail-grid">
                            <div class="cocktail-tile active-tile">
                                <strong>Old Fashioned</strong>
                                <span>Bourbon 60ml + Bitters</span>
                            </div>
                            <div class="cocktail-tile">
                                <strong>LIIT (5-Spirits)</strong>
                                <span>Auto Deconstruct 15ml x 5</span>
                            </div>
                            <div class="cocktail-tile">
                                <strong>Draft Beer Mug</strong>
                                <span>500ml Tap &bull; Happy Hr 1+1</span>
                            </div>
                        </div>
                        <div class="tab-settle-box">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="tab-label">Bar Counter Tab #42</span>
                                    <span class="tab-sub">Happy Hour 1+1 Applied</span>
                                </div>
                                <span class="tab-amt">₹ 1,840</span>
                            </div>
                            <div class="tab-btn-row mt-2">
                                <span class="tab-action-btn bg-dark text-white"><i class="las la-qrcode"></i> Dynamic UPI</span>
                                <span class="tab-action-btn bg-purple text-white"><i class="las la-hotel"></i> Post to Room 301</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mockup-desc-wrap">
                    <h3>Speed-Dial Cocktails &amp; Happy Hour Rules</h3>
                    <p>Handle 150+ drink orders per hour during peak DJ and happy-hour rushes. Automatically deconstruct multi-spirit cocktails, toggle 1+1 discounts, and collect payment via customer-facing dynamic UPI QR codes in 3 seconds.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6 Core Capabilities Grid -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>6 Capabilities Built Specifically for Bars &amp; Lounges</h2>
        </div>
        <div class="astryx-capabilities-grid">
            <div class="cap-card">
                <div class="cap-icon-box bg-purple"><i class="las la-wine-glass-alt"></i></div>
                <h3>Peg &amp; Bottle Portion Control</h3>
                <p>Track sales by Small (30ml), Large (60ml), Quarter (180ml), Half (375ml), and Full Bottle (750ml) configurations with automated ml volume decrementing.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-purple"><i class="las la-mortar-pestle"></i></div>
                <h3>Cocktail Recipe Deconstruction</h3>
                <p>Automatically deduct base spirits, liqueurs, syrups, and mixers per signature cocktail ordered, ensuring comprehensive bar inventory accuracy.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-purple"><i class="las la-barcode"></i></div>
                <h3>Express Barcode Tab Billing</h3>
                <p>Barcode scan craft beers, canned seltzers, and spirit bottles for sub-2 second billing at high-velocity Friday night counters.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-purple"><i class="las la-percentage"></i></div>
                <h3>Happy Hour &amp; Dynamic Pricing</h3>
                <p>Schedule 1+1 offers, ladies night drink specials, and time-restricted happy hour rate switches that activate and deactivate automatically.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-purple"><i class="las la-user-shield"></i></div>
                <h3>Supervisor Security PIN Control</h3>
                <p>Require authorized manager PIN codes for bill voids, item cancellations, and complimentary drink approvals to prevent internal theft.</p>
            </div>
            <div class="cap-card">
                <div class="cap-icon-box bg-purple"><i class="las la-concierge-bell"></i></div>
                <h3>Hotel Room Folio Tab Charging</h3>
                <p>Hotel resident guests can post lounge drink tabs straight to their room folio with verified digital signature matching, settled at checkout.</p>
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
                    <strong>1. Bartender Speed-Dial Order</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Bartender taps the cocktail or peg on the POS terminal; bottle batch is recorded and drink ticket dispatches.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>2. Real-Time Milliliter Deduction</strong>
                    <p style="color:var(--muted);margin:4px 0 0">Exact pour volume (30ml/60ml) deducts from active bottle inventory, instantly recalculating remaining balance.</p>
                </div>
            </li>
            <li>
                <div>
                    <strong>3. 1-Click State Excise Reconciliation</strong>
                    <p style="color:var(--muted);margin:4px 0 0">At shift close, PixelGo compiles brand-wise opening, receipts, sales in bulk liters, and closing stock for excise audit.</p>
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
                <span class="pill-badge bg-purple text-white">VERIFIED BAR OPERATOR FEEDBACK</span>
                <span class="pill-text">Rated 4.9/5 Across 140+ Indian Bars &amp; Lounges</span>
            </div>
            <h2>Trusted by Top Bar Owners &amp; F&amp;B Directors Across India</h2>
            <p class="text-muted">Real hospitality leaders who eliminated bar shrinkage and automated excise compliance with PixelGo.</p>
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
                <span class="proof-value">₹42,000</span>
                <span class="proof-caption">Avg Monthly Peg Shrinkage Saved</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">100%</span>
                <span class="proof-caption">Excise Audit Compliance</span>
            </div>
            <div class="proof-sep"></div>
            <div class="proof-pillar">
                <span class="proof-value">1.8s</span>
                <span class="proof-caption">Rush Hour Tab Billing Speed</span>
            </div>
        </div>

        <!-- Interactive Category Filters -->
        <div class="feedback-filter-bar">
            <button type="button" class="feedback-filter-btn active" onclick="filterFeedback('all', this)">All Reviews (5.0)</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('shrinkage', this)">Peg Portion Control</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('excise', this)">State Excise FL-9</button>
            <button type="button" class="feedback-filter-btn " onclick="filterFeedback('folio', this)">Room Tab Billing</button>
            
        </div>

        <!-- Feedback Cards Grid -->
        <div class="astryx-feedback-grid">
            
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="shrinkage">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-success"><i class="las la-chart-line"></i> ₹42,000/mo Saved</span>
                </div>
                <blockquote class="feedback-quote">
                    "Before PixelGo, bartender free-pours were eating into our margins. A 750ml bottle was yielding barely 19 pegs instead of 25. With PixelGo's <strong>milliliter portion control and shift weigh-ins</strong>, our liquor yield jumped to 98%. We recovered ₹42,000 in unrecorded shrinkage in our first month alone."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-purple">VR</div>
                    <div class="author-info">
                        <strong>Vikram Rathore</strong>
                        <span class="property-sub">Beverage Director • The Flying Fox Lounge, Bengaluru</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Bar Customer • 18 Months</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="excise">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-primary"><i class="las la-stamp"></i> Zero Excise Fines</span>
                </div>
                <blockquote class="feedback-quote">
                    "State excise register inspections used to cause panic in our team. Maintaining manual FL-9 ledgers till 2 AM was exhausting. Now, <strong>PixelGo auto-generates brand-wise opening, receipts, and bulk liter sales with 1 click</strong>. The excise inspector was genuinely impressed by our compliance records."
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-blue">AS</div>
                    <div class="author-info">
                        <strong>Amandeep Singh</strong>
                        <span class="property-sub">General Manager • Gravity Brewpub &amp; Bar, Gurugram</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Restro-Bar Customer</span>
                            <span class="nps-badge">NPS 10/10</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feedback Card -->
            <div class="feedback-card" data-category="folio">
                <div class="feedback-card-top">
                    <div class="star-rating-row">
                        <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                        <span class="rating-val">5.0</span>
                    </div>
                    <span class="feedback-metric-pill pill-orange"><i class="las la-sync"></i> 100% Folio Sync</span>
                </div>
                <blockquote class="feedback-quote">
                    "We run a beach resort with a pool bar and sunset cocktail lounge. Guests constantly order drinks to their villas. Before PixelGo, paper chits would get misplaced. <strong>Now bartenders post tabs directly to the villa folio with digital signatures</strong>. Zero billing disputes at checkout!"
                </blockquote>
                <div class="feedback-author">
                    <div class="author-avatar bg-avatar-orange">PN</div>
                    <div class="author-info">
                        <strong>Priya Nair</strong>
                        <span class="property-sub">Operations Head • Bayview Resort &amp; Beach Club, Goa</span>
                        <div class="author-badges-row">
                            <span class="verified-badge"><i class="las la-check-circle"></i> Verified Resort &amp; Bar Customer</span>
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
            <h2 class="fw-bold mb-3">Ready to Eliminate Bar Shrinkage With PixelGo?</h2>
            <p class="text-muted mb-4">Set up your bar liquor inventory in under 10 minutes with preloaded Indian alcohol masters and ESC/POS thermal printing.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn-primary-astryx" href="{{ route('vendor.request') }}">Start 14-Day Free Trial &rarr;</a>
            <a class="btn-secondary-astryx" href="{{ route('public.pricing') }}">View Transparent Pricing</a>
        </div>
        <p class="text-muted small mt-3 mb-0">No credit card required &bull; Free data setup &bull; Zero operational downtime</p>
    </div>
</section>

<style>
/* Astryx Design Tokens for Solution Pages */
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
.pill-badge.bg-purple { background: #9333ea; }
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

/* Bar Specific Mockup Elements */
.bar-bottle-meter {
    background: #faf5ff;
    border: 1px solid #f3e8ff;
    border-radius: 8px;
    padding: 12px;
}
.bottle-info-row {
    display: flex;
    justify-content: space-between;
    font-size: 0.78rem;
    font-weight: 700;
    color: #581c87;
    margin-bottom: 8px;
}
.meter-bar-track {
    background: #e9d5ff;
    height: 8px;
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 8px;
}
.meter-bar-fill { height: 100%; border-radius: 999px; }
.meter-stat-row {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: #3b0764;
}
.recent-pours-list {
    margin-top: 10px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.pour-item {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: #64748b;
    padding: 4px 6px;
    background: #f8fafc;
    border-radius: 4px;
}
.excise-tbl-mock {
    font-size: 0.75rem;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.excise-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
    padding: 4px 6px;
    border-bottom: 1px solid #f1f5f9;
}
.excise-head {
    font-weight: 700;
    color: #64748b;
    background: #f8fafc;
}
.excise-status-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
}
.badge-excise {
    background: #eef2ff;
    color: #4338ca;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 999px;
}
.tab-cocktail-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 6px;
    margin-bottom: 10px;
}
.cocktail-tile {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    padding: 8px 10px;
    font-size: 0.78rem;
}
.cocktail-tile.active-tile {
    border-color: #9333ea;
    background: #faf5ff;
}
.cocktail-tile strong { display: block; color: #0f172a; }
.cocktail-tile span { font-size: 0.7rem; color: #64748b; }
.tab-settle-box {
    background: #f1f5f9;
    border-radius: 6px;
    padding: 10px;
}
.tab-label { font-size: 0.8rem; font-weight: 700; display: block; color: #0f172a; }
.tab-sub { font-size: 0.7rem; color: #16a34a; font-weight: 600; }
.tab-amt { font-size: 1.15rem; font-weight: 800; color: #0f172a; }
.tab-btn-row { display: flex; gap: 6px; }
.tab-action-btn {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 5px 8px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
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
    color: #ffffff;
    display: grid;
    place-items: center;
    border-radius: 8px;
    font-size: 22px;
    margin-bottom: 16px;
}
.cap-icon-box.bg-purple { background: #9333ea; }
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
.bg-purple-soft { background: #faf5ff; color: #9333ea; }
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
