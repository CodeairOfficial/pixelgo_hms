@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Hotel and Room <span class="accent">Management System</span></h1>
    <p class="lede">Complete front-desk automation, OTA rate distribution, digital room folios, and mobile housekeeping operations engineered for modern Indian hotels.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Register Business (14-Day Free)</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to an Architect</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Eliminate Front-Desk Delays and Unbilled Guest Folios</h2>
        <p>Traditional hotel software keeps front-desk staff tethered to complex desktop terminals. Guests wait in long check-in queues, and room service food orders are routinely missed on guest departure folios. PixelGo HMS unifies front desk, housekeeping, and restaurant POS into one real-time cloud engine with instant mobile app sync.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Under 45 Second Check-in</h3>
                <p>Scan guest ID documents, auto-fill KYC details, allocate rooms, and issue digital invoices instantly.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Zero Unbilled Orders</h3>
                <p>Every meal ordered from room service or restaurant POS automatically posts to the guest folio in real-time.</p>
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
                <h3>Triple-Threat Booking Engine</h3>
                <p>Manage Daily, Hourly transit stays, and Monthly long-term bookings natively in the same calendar without code workarounds.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Digital KYC and Police Reporting</h3>
                <p>Instantly scan Passport, Aadhar, or Driving License via mobile camera and auto-generate C-Form compliant records.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>Folio and Split GST Billing</h3>
                <p>Handle corporate credit limits, split bills between roommates, and apply precise SAC code GST tax calculations.</p>
            </div>
            <div class="m-card">
                <div class="mk">4</div>
                <h3>Housekeeping Mobile App</h3>
                <p>Housekeepers update room cleaning status on their phones with photo uploads, notifying front desk when rooms are ready.</p>
            </div>
            <div class="m-card">
                <div class="mk">5</div>
                <h3>Dynamic Yield and RevPAR Control</h3>
                <p>Automate room pricing adjustments based on real-time occupancy thresholds, weekend demand, and seasonal surges.</p>
            </div>
            <div class="m-card">
                <div class="mk">6</div>
                <h3>Cashier Audit and Shift Balancing</h3>
                <p>Enforce shift handovers with cashier drawer balancing, supervisor PIN approvals for discounts, and zero audit leakage.</p>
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
<li><div><strong>Seamless Check-In</strong><p style="color:var(--muted);margin:4px 0 0">Front desk staff scan guest ID, assign clean room from live grid, and issue digital keycard access.</p></div></li>
<li><div><strong>Real-Time Service Auto-Posting</strong><p style="color:var(--muted);margin:4px 0 0">Restaurant food, bar beverages, and laundry charges automatically post directly to guest room folio.</p></div></li>
<li><div><strong>Express Checkout and Settlement</strong><p style="color:var(--muted);margin:4px 0 0">Guest reviews itemized single invoice, pays via UPI/Card, and receives instant WhatsApp invoice copy.</p></div></li>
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
            <h2>Ready to Scale Your Hotel Operations With PixelGo?</h2>
            <p>Setup your hotel workspace in under 10 minutes with automated data migration from legacy PMS servers.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
