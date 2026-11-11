@extends($activeTemplate . 'layouts.marketing')
@section('content')

<section class="pg-hero">
    <h1>Turn Raw Operational Data Into <span class="accent">Unfair Profit Leverage</span></h1>
    <p class="lede">Stop managing your hotel or restaurant chain on stale end-of-month Excel sheets. PixelGo Analytics aggregates every single room booking, food order, and supplier purchase order into real-time visual heatmaps, occupancy forecasts, and menu profitability matrices.</p>
    <div class="cta-row">
        <a class="btn" href="#request-demo">Schedule Analytics Demo</a>
        <a class="btn btn-ghost" href="{{ route('vendor.request') }}">Try Live Sandbox</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Critical Hospitality Metrics At A Glance</h2>
        <p>We calculate complex industry ratios automatically and present them in crystal-clear dashboards.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">A</div>
                <h3>₹4,850</h3>
                <p>ADR (Average Daily Rate). Continuous real-time calculation of your average room tariff across direct bookings, OTAs, and corporate contracts with seasonal trend overlays.</p>
            </div>
            <div class="m-card">
                <div class="mk">O</div>
                <h3>88.4%</h3>
                <p>Occupancy Heatmaps. Visual grid forecasts predicting room sell-outs up to 60 days in advance, allowing you to dynamically adjust weekday vs weekend pricing.</p>
            </div>
            <div class="m-card">
                <div class="mk">F</div>
                <h3>26.3%</h3>
                <p>Food Cost Variance (COGS). Real-time mapping of recipe ingredient deduction versus physical stock audit, flagging recipe over-portioning and kitchen waste immediately.</p>
            </div>
        </div>
        <p style="margin-top:16px;color:var(--muted)">ADR up 14.2%. Occupancy up 6.1%. Food cost variance down 2.4%.</p>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Multi-Property Group P and L Ledger</h2>
        <p>One central dashboard for all your locations, with group-wide financial consolidation in one click.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">G</div>
                <h3>The Obsidian Resort and Spa (Goa)</h3>
                <p>142 Rooms, 4 F and B Outlets. Today's Revenue: ₹18.4L.</p>
            </div>
            <div class="m-card">
                <div class="mk">M</div>
                <h3>PixelGo Grand Boutique (Mumbai)</h3>
                <p>85 Rooms, 2 Rooftop Bars. Today's Revenue: ₹14.2L.</p>
            </div>
            <div class="m-card">
                <div class="mk">C</div>
                <h3>Consolidated Group Daily Run Rate</h3>
                <p>₹32.6L. Compare store-by-store labor costs and identify top-performing general managers instantly.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>One Central Dashboard For All Your Locations</h2>
        <p>If you operate a portfolio of boutique hotels or a network of QSR outlets, logging into ten different software accounts is an administrative nightmare. Our Enterprise Hierarchy mode allows leadership to switch seamlessly between single-unit granular views and group-wide financial consolidation with one click.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">E</div>
                <h3>Enterprise Hierarchy</h3>
                <p>Switch between single-unit granular views and group-wide financial consolidation with one click.</p>
            </div>
        </div>
        <p style="margin-top:24px"><a class="btn" href="#request-demo">Explore Multi-Unit Enterprise Mode</a></p>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Optimize Your Menu For Maximum Profit Margin</h2>
        <p>Our algorithm plots every item on your restaurant menu into four classic engineering quadrants based on sales popularity and gross contribution margin.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">S</div>
                <h3>Stars (High Profit, High Popularity)</h3>
                <p>Items to feature prominently on QR digital menus and waiter recommendations. Pan-Seared Salmon, Truffle Risotto, Craft Butter Chicken.</p>
            </div>
            <div class="m-card">
                <div class="mk">P</div>
                <h3>Puzzles (High Profit, Low Popularity)</h3>
                <p>High margin items requiring better placement, appetizing photography, or combo bundling. Lobster Thermidor, Aged Single Malt Shot, Artisanal Burrata.</p>
            </div>
            <div class="m-card">
                <div class="mk">H</div>
                <h3>Plowhorses (Low Profit, High Popularity)</h3>
                <p>Classic French Fries, Margherita Pizza, Draft Lager Pitcher.</p>
            </div>
            <div class="m-card">
                <div class="mk">D</div>
                <h3>Dogs, Prune (Low Profit, Low Popularity)</h3>
                <p>Underperforming items that consume kitchen prep time and should be pruned immediately. Exotic Fruit Salad, Vegan Kale Smoothie, Complex Fondue Platter.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Zero-Stress Night Audits and Tax Compliance</h2>
        <p>Eliminate human errors during shift handovers and tax return filing with automated scheduled reporting.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">N</div>
                <h3>One-Click Night Audit</h3>
                <p>At 3:00 AM daily, our engine balances room postings, reconciles cashier drops, rolls over dates, and emails the exact summary to leadership.</p>
            </div>
            <div class="m-card">
                <div class="mk">G</div>
                <h3>GST and VAT Tax Readiness</h3>
                <p>Generate exact HSN/SAC categorized tax breakdowns ready for direct upload into government portals with zero spreadsheet manual data entry.</p>
            </div>
            <div class="m-card">
                <div class="mk">T</div>
                <h3>Tally and QuickBooks API</h3>
                <p>Connect your corporate accounting software via our bidirectional API to sync journal vouchers, vendor payments, and bank settlements automatically.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec" id="request-demo">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Experience Enterprise Analytics With Your Own Data</h2>
            <p>Our data scientists and solution specialists will load sample data reflecting your exact property layout and run a personalized walkthrough of how PixelGo increases revenue margins.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn" href="{{ route('contact') }}">Request Custom Analytics Demo</a>
            <a class="btn-ghost" href="{{ route('vendor.request') }}">Register Your Business Now</a>
        </div>
    </div>
</section>

@endsection
