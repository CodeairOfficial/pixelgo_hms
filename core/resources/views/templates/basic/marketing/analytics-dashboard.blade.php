@extends($activeTemplate . 'layouts.marketing')
@section('content')

<style>
/* Astryx Analytics Dashboard Showcase */
.analytics-hero-stage {
    max-width: 1280px;
    margin: 0 auto;
    padding: 72px 24px 48px;
    text-align: center;
}
.analytics-hero-text h1 {
    font-size: 3rem;
    line-height: 1.15;
    font-weight: 800;
    color: var(--steel-950);
    letter-spacing: -0.03em;
    max-width: 900px;
    margin: 16px auto 20px;
}
@media (max-width: 768px) {
    .analytics-hero-text h1 { font-size: 2.1rem; }
}
.analytics-hero-text .lede {
    font-size: 1.1rem;
    line-height: 1.6;
    color: var(--ink-2);
    margin: 0 auto 32px;
    max-width: 680px;
}

/* Interactive Analytics Showcase Frame */
.analytics-dashboard-frame {
    max-width: 1040px;
    margin: 36px auto 0;
    background: #ffffff;
    border: 1px solid var(--line-dark);
    border-radius: 14px;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.15), 0 0 0 1px rgba(15, 23, 42, 0.05);
    overflow: hidden;
    text-align: left;
}
.dash-chrome-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fafaf8;
    border-bottom: 1px solid var(--line);
    padding: 10px 18px;
    flex-wrap: wrap;
    gap: 12px;
}
.dash-title-group {
    display: flex;
    align-items: center;
    gap: 10px;
}
.dash-controls {
    display: flex;
    align-items: center;
    gap: 6px;
}
.dash-dot { width: 9px; height: 9px; border-radius: 50%; }
.dot-red { background: #ef4444; }
.dot-yellow { background: #f59e0b; }
.dot-green { background: #10b981; }

.dash-filter-group {
    display: flex;
    align-items: center;
    gap: 8px;
}
.dash-select {
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 6px;
    border: 1px solid var(--line);
    background: #fff;
    color: var(--ink);
    cursor: pointer;
    outline: none;
}
.dash-date-btn {
    padding: 4px 10px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 6px;
    border: 1px solid var(--line);
    background: #fff;
    color: var(--muted);
    cursor: pointer;
}
.dash-date-btn.active {
    background: #0f172a;
    color: #fff;
    border-color: #0f172a;
}

/* Canvas Body */
.dash-canvas-body {
    padding: 20px;
    background: #f8fafc;
}
.kpi-grid-4 {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}
@media (max-width: 900px) {
    .kpi-grid-4 { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 500px) {
    .kpi-grid-4 { grid-template-columns: 1fr; }
}
.kpi-stat-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 14px 16px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.03);
}
.kpi-caption {
    font-size: 11px;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    display: block;
    margin-bottom: 4px;
}
.kpi-val {
    font-family: var(--font-d);
    font-size: 1.55rem;
    font-weight: 800;
    color: var(--steel-950);
    line-height: 1.1;
    letter-spacing: -0.02em;
}
.kpi-badge {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 4px;
    margin-top: 6px;
}
.badge-up { background: #dcfce7; color: #166534; }
.badge-neutral { background: #eff6ff; color: #1d4ed8; }

/* Visual Charts Area */
.dash-chart-row {
    display: grid;
    grid-template-columns: 1.3fr 0.7fr;
    gap: 16px;
}
@media (max-width: 900px) {
    .dash-chart-row { grid-template-columns: 1fr; }
}
.chart-panel-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 16px 20px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.03);
}
.panel-head-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--steel-950);
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Revenue Channel Distribution */
.rev-channel-row {
    margin-bottom: 10px;
}
.rev-channel-meta {
    display: flex;
    justify-content: space-between;
    font-size: 11.5px;
    font-weight: 600;
    margin-bottom: 4px;
}
.rev-progress-bg {
    width: 100%;
    height: 7px;
    background: #f1f5f9;
    border-radius: 999px;
    overflow: hidden;
}
.rev-progress-bar {
    height: 100%;
    border-radius: 999px;
}
.bg-bar-rooms { width: 58%; background: #2563eb; }
.bg-bar-dining { width: 26%; background: #ea580c; }
.bg-bar-bar { width: 11%; background: #9333ea; }
.bg-bar-banquet { width: 5%; background: #059669; }

/* Operational Capability Cards */
.analytics-feat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 36px;
}
@media (max-width: 991px) {
    .analytics-feat-grid { grid-template-columns: 1fr; }
}
.analytics-feat-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    transition: all 0.2s ease;
}
.analytics-feat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 30px -8px rgba(15, 23, 42, 0.1);
    border-color: var(--line-dark);
}
.analytics-feat-card h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--steel-950);
    margin: 12px 0 8px;
}
.analytics-feat-card p {
    font-size: 13px;
    line-height: 1.55;
    color: var(--muted);
    margin: 0;
}
</style>

<!-- Hero Section with Interactive Analytics Screen -->
<section style="background:var(--bg-soft);border-bottom:1px solid var(--line);">
    <div class="analytics-hero-stage">
        
        <div class="analytics-hero-text">
            <div class="astryx-pill" style="margin-bottom:14px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;display:inline-flex;align-items:center;gap:8px;">
                <span style="background:#2563eb;color:#fff;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">FINANCIAL INTELLIGENCE ENGINE</span>
                <span style="font-size:12px;font-weight:600;color:var(--ink-2);">Real-Time P&amp;L &bull; Dynamic ADR &bull; Recipe Costing</span>
            </div>
            <h1>Turn Fragmented Property Data Into <span class="accent">Unfair Profit Leverage.</span></h1>
            <p class="lede">Stop managing your hotel or restaurant chain on stale end-of-month Excel sheets. PixelGo Analytics consolidates room bookings, kitchen KOTs, bar consumption, and vendor invoices into instant real-time financial clarity.</p>

            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <a class="btn" href="{{ route('vendor.request') }}">Schedule Live Analytics Walkthrough</a>
                <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to a Solutions Engineer &rarr;</a>
            </div>
        </div>

        <!-- Interactive Live Analytics Canvas -->
        <div class="analytics-dashboard-frame">
            
            <div class="dash-chrome-bar">
                <div class="dash-title-group">
                    <div class="dash-controls">
                        <span class="dash-dot dot-red"></span>
                        <span class="dash-dot dot-yellow"></span>
                        <span class="dash-dot dot-green"></span>
                    </div>
                    <span style="font-size:12px;font-weight:700;color:var(--steel-950);margin-left:6px;">PixelGo Executive Intelligence &bull; Group Overview</span>
                </div>

                <div class="dash-filter-group">
                    <select class="dash-select">
                        <option>All Properties (Mumbai, Raipur, Goa)</option>
                        <option>The Grand Palace &bull; Mumbai</option>
                        <option>Spice Kitchen &amp; Suites &bull; Raipur</option>
                    </select>
                    <button type="button" class="dash-date-btn">Today</button>
                    <button type="button" class="dash-date-btn active">Last 7 Days</button>
                    <button type="button" class="dash-date-btn">This Month</button>
                </div>
            </div>

            <div class="dash-canvas-body">
                
                <!-- 4 KPI Metrics -->
                <div class="kpi-grid-4">
                    <div class="kpi-stat-card">
                        <span class="kpi-caption">Net Realized Revenue</span>
                        <span class="kpi-val">₹ 4,82,650</span>
                        <div class="kpi-badge badge-up"><i class="las la-arrow-up"></i> +14.2% vs last week</div>
                    </div>

                    <div class="kpi-stat-card">
                        <span class="kpi-caption">Average Daily Rate (ADR)</span>
                        <span class="kpi-val">₹ 4,920</span>
                        <div class="kpi-badge badge-up"><i class="las la-arrow-up"></i> +₹450 dynamic surge</div>
                    </div>

                    <div class="kpi-stat-card">
                        <span class="kpi-caption">Occupancy Rate</span>
                        <span class="kpi-val">86.4%</span>
                        <div class="kpi-badge badge-neutral"><i class="las la-check"></i> 48 / 55 Rooms Sold</div>
                    </div>

                    <div class="kpi-stat-card">
                        <span class="kpi-caption">Food &amp; Beverage Cost</span>
                        <span class="kpi-val">26.3%</span>
                        <div class="kpi-badge badge-up" style="background:#f0fdf4;color:#15803d;"><i class="las la-arrow-down"></i> -2.4% shrinkage</div>
                    </div>
                </div>

                <!-- Two-Column Visual Analytics -->
                <div class="dash-chart-row">
                    
                    <div class="chart-panel-card">
                        <div class="panel-head-title">
                            <span>Revenue Composition by Department</span>
                            <span style="font-size:11px;color:var(--muted)">Weekly Aggregate</span>
                        </div>

                        <div class="rev-channel-row">
                            <div class="rev-channel-meta">
                                <span><i class="las la-bed text-primary"></i> Room Stays (Daily &amp; Hourly)</span>
                                <span>₹ 2,79,937 (58%)</span>
                            </div>
                            <div class="rev-progress-bg"><div class="rev-progress-bar bg-bar-rooms"></div></div>
                        </div>

                        <div class="rev-channel-row">
                            <div class="rev-channel-meta">
                                <span><i class="las la-utensils text-orange"></i> Restaurant POS &amp; In-Room Dining</span>
                                <span>₹ 1,25,489 (26%)</span>
                            </div>
                            <div class="rev-progress-bg"><div class="rev-progress-bar bg-bar-dining"></div></div>
                        </div>

                        <div class="rev-channel-row">
                            <div class="rev-channel-meta">
                                <span><i class="las la-cocktail text-purple"></i> Bar Lounge Sales</span>
                                <span>₹ 53,091 (11%)</span>
                            </div>
                            <div class="rev-progress-bg"><div class="rev-progress-bar bg-bar-bar"></div></div>
                        </div>

                        <div class="rev-channel-row">
                            <div class="rev-channel-meta">
                                <span><i class="las la-calendar-check text-success"></i> Banquet Hall &amp; Catering Advances</span>
                                <span>₹ 24,133 (5%)</span>
                            </div>
                            <div class="rev-progress-bg"><div class="rev-progress-bar bg-bar-banquet"></div></div>
                        </div>
                    </div>

                    <div class="chart-panel-card" style="display:flex;flex-direction:column;justify-content:space-between;">
                        <div>
                            <div class="panel-head-title">
                                <span>Leakage Audit Radar</span>
                                <span class="screen-live-badge" style="background:#dcfce7;color:#166534;font-size:9.5px;font-weight:700;padding:2px 6px;border-radius:999px;">&bull; 100% Protected</span>
                            </div>

                            <p style="font-size:12px;color:var(--muted);line-height:1.5;margin-bottom:12px;">
                                Auto-reconciliation cross-checks every printed kitchen KOT against front desk room checkout folios in real time.
                            </p>

                            <div style="background:#f8fafc;border:1px solid var(--line);border-radius:8px;padding:10px;font-size:11.5px;">
                                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                                    <span style="color:var(--muted)">Recovered Unbilled Food:</span>
                                    <strong style="color:#16a34a;">+ ₹ 38,400</strong>
                                </div>
                                <div style="display:flex;justify-content:space-between;">
                                    <span style="color:var(--muted)">Unauthorized Voids Flagged:</span>
                                    <strong style="color:var(--steel-950);">0 Unresolved</strong>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top:14px;border-top:1px dashed var(--line);padding-top:10px;font-size:11px;color:var(--muted);">
                            <i class="las la-file-invoice text-primary"></i> Statutory SAC 9963 GST Audit Ready
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

<!-- 6 Deep-Dive Enterprise Intelligence Pillars -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-pill" style="margin-bottom:12px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-block;">EXECUTIVE ACTIONABILITY</span>
            <h2>Six Intelligence Pillars That Protect Your Profit Margins</h2>
            <p>From dynamic weekend rate algorithms to automated GSTR-1 split invoicing, PixelGo turns complex operational data into effortless profit decisions.</p>
        </div>

        <div class="analytics-feat-grid">
            
            <div class="analytics-feat-card">
                <div class="feat-icon-box ic-blue" style="width:40px;height:40px;border-radius:8px;display:grid;place-items:center;font-size:20px;background:#eff6ff;color:#2563eb;"><i class="las la-tachometer-alt"></i></div>
                <h3>Dynamic Demand Forecasting</h3>
                <p>Anticipate room sell-outs up to 45 days in advance. Receive automated algorithmic alerts suggesting rate hikes when local market demand spikes.</p>
            </div>

            <div class="analytics-feat-card">
                <div class="feat-icon-box ic-green" style="width:40px;height:40px;border-radius:8px;display:grid;place-items:center;font-size:20px;background:#f0fdf4;color:#16a34a;"><i class="las la-balance-scale"></i></div>
                <h3>Recipe-Level Food Costing (COGS)</h3>
                <p>Every ordered dish automatically decrements exact raw kitchen inventory. Identify ingredient shrinkage and chef portion variance instantly.</p>
            </div>

            <div class="analytics-feat-card">
                <div class="feat-icon-box ic-purple" style="width:40px;height:40px;border-radius:8px;display:grid;place-items:center;font-size:20px;background:#faf5ff;color:#9333ea;"><i class="las la-building"></i></div>
                <h3>Multi-Property Group Consolidation</h3>
                <p>Run 1 hotel or 20 outlets under one master owner login. Compare property ADR, occupancy, and manager performance in one side-by-side ledger.</p>
            </div>

            <div class="analytics-feat-card">
                <div class="feat-icon-box ic-orange" style="width:40px;height:40px;border-radius:8px;display:grid;place-items:center;font-size:20px;background:#fff7ed;color:#ea580c;"><i class="las la-file-invoice-dollar"></i></div>
                <h3>1-Click Statutory GST &amp; CA Export</h3>
                <p>Export itemized SAC 9963 GSTR-1, GSTR-3B B2B invoices with CGST/SGST breakdowns in standard Excel formats ready for your chartered accountant.</p>
            </div>

            <div class="analytics-feat-card">
                <div class="feat-icon-box ic-amber" style="width:40px;height:40px;border-radius:8px;display:grid;place-items:center;font-size:20px;background:#fffbeb;color:#d97706;"><i class="las la-user-clock"></i></div>
                <h3>Automated Daily Night Audit</h3>
                <p>One-click shift closures. Balance cash drawers, UPI payouts, and credit card slips at midnight with zero mathematical discrepancies.</p>
            </div>

            <div class="analytics-feat-card">
                <div class="feat-icon-box ic-teal" style="width:40px;height:40px;border-radius:8px;display:grid;place-items:center;font-size:20px;background:#f0fdfa;color:#0d9488;"><i class="las la-shield-alt"></i></div>
                <h3>Cashier Fraud &amp; Void Alerts</h3>
                <p>Audit every voided order, cancelled bill, and room complimentary rate override. Never lose money to after-hours front desk discrepancies.</p>
            </div>

        </div>

        <div style="margin-top:48px;text-align:center;">
            <a class="btn" href="{{ route('vendor.request') }}">Start Free 14-Day Analytics Trial</a>
        </div>
    </div>
</section>

@endsection
