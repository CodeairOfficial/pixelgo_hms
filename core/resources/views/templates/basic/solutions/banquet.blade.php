@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Banquet and Event <span class="accent">BEO Management</span></h1>
    <p class="lede">Seamless event booking, BEO creation, venue calendar management, advance deposit tracking, and catering cost analysis for halls and lawns.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Register Business (14-Day Free)</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to an Architect</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Eliminate Double-Bookings and BEO Communication Gaps</h2>
        <p>Managing weddings, corporate galas, and lawn receptions requires pin-point coordination between event managers, kitchen chefs, decorators, and billing teams. Miscommunicated guest counts or menu revisions ruin event experiences. PixelGo Banquet Suite generates standardized digital BEO sheets, locks venue dates in a real-time availability matrix, and tracks milestone advance payments.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Conflict-Free Venue Grid</h3>
                <p>Visual calendar matrix for multi-hall and open lawn availability with tentative hold rules and booking locks.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Instant Digital BEO Sheets</h3>
                <p>Auto-generate professional Banquet Event Orders detailing food menu, seating layout, AV equipment, and staff schedule.</p>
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
                <h3>Advance Deposit and Milestone Billing</h3>
                <p>Track booking advances, security deposits, interim payments, and final GST invoice generation upon event completion.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Catering Headcount and Plate Pricing</h3>
                <p>Configure per-plate pricing models, minimum guaranteed pax limits, extra guest billing rates, and customized food menus.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>External Vendor Coordination</h3>
                <p>Share event setup guidelines and timing schedules directly with decorators, sound engineers, and flower vendors.</p>
            </div>
            <div class="m-card">
                <div class="mk">4</div>
                <h3>Event Day Checklist Alerts</h3>
                <p>Mobile alerts sent to banquet manager and executive chef for prep milestones 2 hours before guest arrival.</p>
            </div>
            <div class="m-card">
                <div class="mk">5</div>
                <h3>Event Costing and Margin Analysis</h3>
                <p>Calculate net profit margins per event based on raw food cost, hall rental, staff overtime, and venue electricity usage.</p>
            </div>
            <div class="m-card">
                <div class="mk">6</div>
                <h3>Guest Room Block Integration</h3>
                <p>Link wedding banquet bookings with hotel room block allocations for seamless guest group check-in and master billing.</p>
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
<li><div><strong>Inquiry and Date Hold</strong><p style="color:var(--muted);margin:4px 0 0">Event manager logs client inquiry, checks hall matrix, issues quotation, and secures advance deposit.</p></div></li>
<li><div><strong>BEO Generation and Department Sync</strong><p style="color:var(--muted);margin:4px 0 0">Final menu and setup details are published in a digital BEO shared with kitchen, service, and decorator teams.</p></div></li>
<li><div><strong>Event Execution and Final Settlement</strong><p style="color:var(--muted);margin:4px 0 0">Pax headcount is verified, extra plates are added, and final GST tax invoice is settled with advance deduction.</p></div></li>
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
            <h2>Ready to Scale Your Banquet and Event Business With PixelGo?</h2>
            <p>Setup your venue calendar and BEO templates in under 10 minutes.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
