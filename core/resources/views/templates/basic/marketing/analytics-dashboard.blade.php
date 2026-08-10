@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .analytics-hero {
        padding: 140px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(0, 212, 168, 0.12), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .analytics-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(0, 212, 168, 0.08);
        border: 1px solid rgba(0, 212, 168, 0.3);
        color: #00d4a8;
        font-family: var(--font-body);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 24px;
    }
    .analytics-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 950px;
        margin: 0 auto 24px;
    }
    .analytics-title span {
        background: linear-gradient(135deg, #00d4a8, var(--gold), #FFE599);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .analytics-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        color: var(--text-secondary);
        max-width: 780px;
        margin: 0 auto 45px;
        line-height: 1.7;
    }
    .analytics-grid-3 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 28px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .analytics-grid-4 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 24px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .analytics-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: center;
    }
    .metric-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 36px 30px;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .metric-card:hover {
        transform: translateY(-6px);
        border-color: rgba(0, 212, 168, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 25px rgba(0, 212, 168, 0.12);
    }
    .metric-val {
        font-family: var(--font-display);
        font-size: 2.8rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 8px;
        display: flex;
        align-items: baseline;
        gap: 8px;
    }
    .metric-trend {
        font-size: 0.85rem;
        font-family: var(--font-body);
        padding: 2px 8px;
        border-radius: 12px;
        background: rgba(0,212,168,0.15);
        color: #00d4a8;
        font-weight: 600;
    }
    .metric-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 10px;
    }
    .metric-desc {
        font-size: 0.92rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }
    .section-header {
        text-align: center;
        max-width: 820px;
        margin: 0 auto 65px;
        padding: 0 20px;
    }
    .section-title {
        font-family: var(--font-display);
        font-size: clamp(2.2rem, 4vw, 3.2rem);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 18px;
    }
    .section-sub {
        font-family: var(--font-body);
        font-size: 1.1rem;
        color: var(--text-secondary);
        line-height: 1.7;
    }
    .analytics-cta-box {
        background: linear-gradient(135deg, rgba(0, 212, 168, 0.12), rgba(15, 17, 24, 0.95));
        border: 1px solid rgba(0, 212, 168, 0.35);
        border-radius: 28px;
        padding: 70px 40px;
        text-align: center;
        max-width: 1100px;
        margin: 100px auto 120px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
    }
    @media (max-width: 1199px) {
        .analytics-grid-4, .analytics-grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 860px) {
        .analytics-grid-4, .analytics-grid-3, .analytics-grid-2 { grid-template-columns: 1fr !important; width: 100% !important; gap: 20px; }
        .analytics-hero { padding: 110px 20px 60px; }
        .analytics-cta-box { padding: 45px 24px; margin: 60px 20px 80px; }
    }
</style>

<!-- SECTION 1: ANALYTICS HERO -->
<section class="analytics-hero gsap-reveal">
    <div class="analytics-eyebrow">Enterprise Business Intelligence</div>
    <h1 class="analytics-title">Turn Raw Operational Data Into <span>Unfair Profit Leverage</span></h1>
    <p class="analytics-sub">
        Stop managing your hotel or restaurant chain on stale end-of-month Excel sheets. PixelGo Analytics aggregates every single room booking, food order, and supplier purchase order into real-time visual heatmaps, occupancy forecasts, and menu profitability matrices.
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="#request-demo" class="h-auth-btn primary" style="padding: 14px 34px; font-size: 0.92rem; background: linear-gradient(135deg, #00d4a8, #008f71); box-shadow: 0 4px 20px rgba(0,212,168,0.28); color: #fff;">Schedule Analytics Demo</a>
        <a href="{{ route('vendor.request') }}" class="h-auth-btn" style="padding: 14px 34px; font-size: 0.92rem;">Try Live Sandbox</a>
    </div>
</section>

<!-- SECTION 2: REAL-TIME METRICS GRID -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="analytics-eyebrow">Key Performance Indicators</div>
        <h2 class="section-title">Critical Hospitality Metrics At A Glance</h2>
        <p class="section-sub">We calculate complex industry ratios automatically and present them in crystal-clear dashboards.</p>
    </div>
    <div class="analytics-grid-3">
        <div class="metric-card">
            <div class="metric-val">₹4,850 <span class="metric-trend">&uarr; 14.2%</span></div>
            <h3 class="metric-title">ADR (Average Daily Rate)</h3>
            <p class="metric-desc">Continuous real-time calculation of your average room tariff across direct bookings, OTAs, and corporate contracts with seasonal trend overlays.</p>
        </div>
        <div class="metric-card">
            <div class="metric-val">88.4% <span class="metric-trend">&uarr; 6.1%</span></div>
            <h3 class="metric-title">Occupancy Heatmaps</h3>
            <p class="metric-desc">Visual grid forecasts predicting room sell-outs up to 60 days in advance, allowing you to dynamically adjust weekday vs weekend pricing.</p>
        </div>
        <div class="metric-card">
            <div class="metric-val">26.3% <span class="metric-trend" style="background: rgba(201,168,76,0.15); color: var(--gold);">&darr; 2.4%</span></div>
            <h3 class="metric-title">Food Cost Variance (COGS)</h3>
            <p class="metric-desc">Real-time mapping of recipe ingredient deduction versus physical stock audit, flagging recipe over-portioning and kitchen waste immediately.</p>
        </div>
    </div>
</section>

<!-- SECTION 3: MULTI-PROPERTY CONSOLIDATION -->
<section style="padding: 100px 0; background: var(--bg-muted); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="analytics-grid-2">
        <div style="border-radius: 24px; overflow: hidden; border: 1px solid rgba(0, 212, 168, 0.25); box-shadow: 0 25px 50px rgba(0,0,0,0.6); background: linear-gradient(135deg, #161B24, #0A0D14); padding: 50px 40px;">
            <div style="font-family: var(--font-display); font-size: 1.5rem; color: #fff; margin-bottom: 24px;"><i class="las la-globe" style="color: #00d4a8;"></i> Multi-Property Group P&amp;L Ledger</div>
            <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; padding: 14px; background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
                    <div>
                        <div style="color: #fff; font-weight: 600;">The Obsidian Resort &amp; Spa (Goa)</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">142 Rooms • 4 F&amp;B Outlets</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="color: #00d4a8; font-weight: 700; font-size: 1.1rem;">₹18.4L</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Today's Revenue</div>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 14px; background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
                    <div>
                        <div style="color: #fff; font-weight: 600;">PixelGo Grand Boutique (Mumbai)</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">85 Rooms • 2 Rooftop Bars</div>
                    </div>
                    <div style="text-align: right;">
                        <div style="color: #00d4a8; font-weight: 700; font-size: 1.1rem;">₹14.2L</div>
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Today's Revenue</div>
                    </div>
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 18px;">
                <span style="color: var(--text-muted); font-weight: 500;">Consolidated Group Daily Run Rate:</span>
                <span style="font-family: var(--font-display); font-size: 1.6rem; color: #fff; font-weight: 700;">₹32.6L</span>
            </div>
        </div>
        <div>
            <div class="analytics-eyebrow" style="margin-bottom: 16px;">Chain Command Center</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">One Central Dashboard For All Your Locations</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                If you operate a portfolio of boutique hotels or a network of QSR outlets, logging into ten different software accounts is an administrative nightmare.
            </p>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 24px;">
                Our Enterprise Hierarchy mode allows leadership to switch seamlessly between single-unit granular views and group-wide financial consolidation with one click. Compare store-by-store labor costs and identify top-performing general managers instantly.
            </p>
            <a href="#request-demo" class="h-auth-btn primary" style="padding: 14px 32px; font-size: 0.9rem; display: inline-block; background: linear-gradient(135deg, #00d4a8, #008f71); color: #fff;">Explore Multi-Unit Enterprise Mode</a>
        </div>
    </div>
</section>

<!-- SECTION 4: MENU ENGINEERING & WASTE ANALYSIS -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="analytics-grid-2">
        <div>
            <div class="analytics-eyebrow" style="color: var(--gold); border-color: rgba(201,168,76,0.3); background: rgba(201,168,76,0.08);">AI Menu Engineering</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">Optimize Your Menu For Maximum Profit Margin</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                Our algorithm plots every item on your restaurant menu into four classic engineering quadrants based on sales popularity and gross contribution margin:
            </p>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 14px;">
                <li style="display: flex; align-items: flex-start; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-star" style="color: var(--gold); font-size: 1.4rem; flex-shrink: 0;"></i>
                    <span><strong>Stars (High Profit, High Popularity):</strong> Items to feature prominently on QR digital menus and waiter recommendations.</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-puzzle-piece" style="color: #6c8aff; font-size: 1.4rem; flex-shrink: 0;"></i>
                    <span><strong>Puzzles (High Profit, Low Popularity):</strong> High margin items requiring better placement, appetizing photography, or combo bundling.</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-trash-alt" style="color: #ff6464; font-size: 1.4rem; flex-shrink: 0;"></i>
                    <span><strong>Dogs (Low Profit, Low Popularity):</strong> Underperforming items that consume kitchen prep time and should be pruned immediately.</span>
                </li>
            </ul>
        </div>
        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-xl);">
            <h4 style="font-family: var(--font-display); font-size: 1.4rem; color: #fff; margin-bottom: 20px;">Live Menu Engineering Matrix</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div style="padding: 20px; background: rgba(0,212,168,0.08); border-radius: 14px; border: 1px solid rgba(0,212,168,0.25);">
                    <div style="color: #00d4a8; font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">&starf; Stars</div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary);">Pan-Seared Salmon<br>Truffle Risotto<br>Craft Butter Chicken</div>
                </div>
                <div style="padding: 20px; background: rgba(76,111,255,0.08); border-radius: 14px; border: 1px solid rgba(76,111,255,0.25);">
                    <div style="color: #6c8aff; font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">&quest; Puzzles</div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary);">Lobster Thermidor<br>Aged Single Malt Shot<br>Artisanal Burrata</div>
                </div>
                <div style="padding: 20px; background: rgba(201,168,76,0.08); border-radius: 14px; border: 1px solid rgba(201,168,76,0.25);">
                    <div style="color: var(--gold); font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">&bull; Plowhorses</div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary);">Classic French Fries<br>Margherita Pizza<br>Draft Lager Pitcher</div>
                </div>
                <div style="padding: 20px; background: rgba(255,100,100,0.08); border-radius: 14px; border: 1px solid rgba(255,100,100,0.25);">
                    <div style="color: #ff6464; font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">&times; Dogs (Prune)</div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary);">Exotic Fruit Salad<br>Vegan Kale Smoothie<br>Complex Fondue Platter</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: AUTOMATED TAX & NIGHT AUDIT EXPORTING -->
<section style="padding: 100px 0; background: var(--bg-surface); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="analytics-eyebrow">Accounting Automation</div>
        <h2 class="section-title">Zero-Stress Night Audits &amp; Tax Compliance</h2>
        <p class="section-sub">Eliminate human errors during shift handovers and tax return filing with automated scheduled reporting.</p>
    </div>
    <div class="analytics-grid-3">
        <div class="metric-card">
            <i class="las la-clock" style="font-size: 2.6rem; color: #00d4a8; margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">One-Click Night Audit</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">At 3:00 AM daily, our engine balances room postings, reconciles cashier drops, rolls over dates, and emails the exact summary to leadership.</p>
        </div>
        <div class="metric-card">
            <i class="las la-file-invoice-dollar" style="font-size: 2.6rem; color: #00d4a8; margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">GST &amp; VAT Tax Readiness</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">Generate exact HSN/SAC categorized tax breakdowns ready for direct upload into government portals with zero spreadsheet manual data entry.</p>
        </div>
        <div class="metric-card">
            <i class="las la-sync-alt" style="font-size: 2.6rem; color: #00d4a8; margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">Tally &amp; QuickBooks API</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">Connect your corporate accounting software via our bidirectional API to sync journal vouchers, vendor payments, and bank settlements automatically.</p>
        </div>
    </div>
</section>

<!-- SECTION 6: REQUEST DEMO CTA -->
<section id="request-demo" class="gsap-reveal" style="padding: 0 20px;">
    <div class="analytics-cta-box">
        <div class="analytics-eyebrow" style="background: rgba(0,0,0,0.5);">Take Data Control</div>
        <h2 class="section-title" style="margin-bottom: 20px;">Experience Enterprise Analytics With Your Own Data</h2>
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 680px; margin: 0 auto 36px;">
            Our data scientists and solution specialists will load sample data reflecting your exact property layout and run a personalized walkthrough of how PixelGo increases revenue margins.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem; background: linear-gradient(135deg, #00d4a8, #008f71); box-shadow: 0 4px 20px rgba(0,212,168,0.28); color: #fff;">Request Custom Analytics Demo</a>
            <a href="{{ route('vendor.request') }}" class="h-auth-btn" style="padding: 16px 36px; font-size: 0.95rem;">Register Your Business Now</a>
        </div>
    </div>
</section>
@endsection
