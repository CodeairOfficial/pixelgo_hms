@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Bar and Nightclub <span class="accent">Liquor Engine</span></h1>
    <p class="lede">Precision liquor portion control, automated state excise register compliance, express tab billing, and spill prevention for high-volume bars.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Register Business (14-Day Free)</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to an Architect</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Stop Unrecorded Peg Pours and Stock Discrepancies</h2>
        <p>Liquor inventory is one of the highest margin and highest risk departments in hospitality. Unrecorded 30ml/60ml peg pours, unauthorized discounts, and excise audit mismatches drain thousands every week. PixelGo deconstructs every bottle into exact ml units, links sales directly to bottle batch codes, and auto-generates state excise daily registers.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Milliliter Peg Tracking</h3>
                <p>Automatic inventory deduction per 30ml, 60ml, or bottle sale with real-time stock balance alerts.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>State Excise Compliance</h3>
                <p>Auto-generate Brand Register, Daily Sales Summary, and Stock Movement logs meeting state excise guidelines.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>6 Capabilities Built For This Business</h2>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Peg and Bottle Portion Control</h3>
                <p>Track sales by Small (30ml), Large (60ml), Quarter (180ml), Half (375ml), and Full Bottle (750ml) configurations.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Cocktail Recipe Deconstruction</h3>
                <p>Automatically deduct base spirits, liqueurs, syrups, and mixers per signature cocktail ordered.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>Express Counter Tab Billing</h3>
                <p>Barcode scan bottled craft beers and spirits for sub-2 second billing at high-volume bar counters.</p>
            </div>
            <div class="m-card">
                <div class="mk">4</div>
                <h3>Happy Hour and Dynamic Pricing</h3>
                <p>Schedule 1+1 offers, ladies night drink discounts, and time-restricted happy hour rate switches automatically.</p>
            </div>
            <div class="m-card">
                <div class="mk">5</div>
                <h3>Bar Supervisor Security PIN</h3>
                <p>Require manager PIN code for bill voids, item cancellations, and complimentary drink approvals.</p>
            </div>
            <div class="m-card">
                <div class="mk">6</div>
                <h3>Hotel Room Tab Charging</h3>
                <p>Hotel guests can post lounge drink bills straight to their room folio with verified signature matching.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Automated Workflow In 3 Steps</h2>
        </div>
        <ol class="m-steps">
<li><div><strong>Bartender Tab Fire</strong><p style="color:var(--muted);margin:4px 0 0">Bartender inputs drink order on POS touch terminal or mobile KOT app; bottle batch is recorded.</p></div></li>
<li><div><strong>Real-Time Milliliter Deduction</strong><p style="color:var(--muted);margin:4px 0 0">Exact pour volume is deducted from active bottle inventory, recalculating remaining ml balance.</p></div></li>
<li><div><strong>Auto-Excise Register Update</strong><p style="color:var(--muted);margin:4px 0 0">Daily closing automatically compiles brand-wise opening, sales, and closing stock registers for compliance.</p></div></li>
        </ol>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Loved by Hospitality Leaders Across India</h2>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <h3>"We switched from eZee six months ago. The difference is night and day, our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone."</h3>
                <p>Hans Ojha, Owner, HRG Hospitality Group, Raipur</p>
            </div>
            <div class="m-card">
                <h3>"We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems. Now everything is one screen. Banquet invoices, food orders, room bills, all in one place."</h3>
                <p>Rajesh Sharma, GM, The Grand Residency, Nagpur</p>
            </div>
            <div class="m-card">
                <h3>"The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer is something no other HMS in India offers natively."</h3>
                <p>Pankaj Kumar, Owner, Shiv Palace Hotels, Indore</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Ready to Scale Your Bar and Lounge With PixelGo?</h2>
            <p>Setup your bar liquor inventory in under 10 minutes with preloaded Indian alcohol masters.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
