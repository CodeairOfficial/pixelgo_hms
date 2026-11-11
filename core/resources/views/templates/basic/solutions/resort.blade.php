@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Resort and Villa <span class="accent">Hospitality Platform</span></h1>
    <p class="lede">Unified multi-outlet resort management, activity scheduling, spa POS, villa maintenance, and all-inclusive package tracking for luxury properties.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Register Business (14-Day Free)</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to an Architect</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Sync Multi-Outlet Resort Revenue Across Sprawling Acreage</h2>
        <p>Resorts span multiple acres with cottages, pool bars, wellness spas, adventure activity desks, and multiple dining venues. Keeping guest folios updated across isolated outlets leads to unbilled guest departures and revenue loss. PixelGo connects every resort point-of-sale directly to the guest room folio over cloud mobile apps with instant digital verification.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Activity and Spa Scheduler</h3>
                <p>Schedule spa therapists, pool cabana rentals, water sports, and guided excursions on a visual grid.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>All-Inclusive Package Engine</h3>
                <p>Track meal plan inclusions (CP, MAP, AP), complimentary drink tokens, and extra activity add-ons automatically.</p>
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
                <h3>Villa and Cottage Grid Management</h3>
                <p>Manage geographically spread-out accommodations with buggy dispatch requests and maintenance logs.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Wellness Spa and Salon POS</h3>
                <p>Therapist commission tracking, treatment room availability, and instant package room folio posting.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>Poolside and Cabana Wireless POS</h3>
                <p>Staff punch poolside drink and snack orders on rugged mobile handhelds straight to the bar KOT printer.</p>
            </div>
            <div class="m-card">
                <div class="mk">4</div>
                <h3>Golf Cart and Buggy Dispatch</h3>
                <p>Guest shuttle requests logged via mobile app, notifying buggy drivers with real-time villa pickup coordinates.</p>
            </div>
            <div class="m-card">
                <div class="mk">5</div>
                <h3>Guest Preference Profile CRM</h3>
                <p>Record dietary preferences, anniversary dates, pillow choices, and allergic sensitivities for personalized luxury service.</p>
            </div>
            <div class="m-card">
                <div class="mk">6</div>
                <h3>Adventure and Excursion Tickets</h3>
                <p>Issue digital QR tickets for ATV rides, zipline, boat cruises, and nature walks linked to master billing.</p>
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
<li><div><strong>VIP Arrival and Cottage Check-In</strong><p style="color:var(--muted);margin:4px 0 0">Guest arrives, welcome drink token is registered, and digital KYC is completed on mobile tablet in-villa.</p></div></li>
<li><div><strong>Multi-Outlet Activity and Spa Enjoyment</strong><p style="color:var(--muted);margin:4px 0 0">Guest enjoys spa, poolside bar, and excursions; all charges automatically sync to master room folio.</p></div></li>
<li><div><strong>Express Departure and Folio Email</strong><p style="color:var(--muted);margin:4px 0 0">Single itemized statement is settled, and detailed GST tax invoice is emailed automatically.</p></div></li>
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
            <h2>Ready to Scale Your Resort and Villa Property With PixelGo?</h2>
            <p>Setup your resort outlets and villa accommodations in under 10 minutes.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
