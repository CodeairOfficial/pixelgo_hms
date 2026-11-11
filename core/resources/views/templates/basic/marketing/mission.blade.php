@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Eliminating <span class="accent">Revenue Leakage</span> Across India</h1>
    <p class="lede">We empower hotel owners, restaurant managers, and event venue directors with software that protects every rupee, automates daily workflows, and delivers world-class guest experiences.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Partner With PixelGo</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to an Architect</a>
    </div>
        <div class="hero-media">
            <img src="{{ $heroImage ?? '' }}" alt="" width="640" height="640">
        </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Protecting Every Rupee Earned By Hospitality Businesses</h2>
        <p>In traditional hotel operations, up to 25% of net profit quietly disappears due to unbilled room service orders, unrecorded bar peg pours, double-booked banquet halls, and manual accounting mistakes. Our mission is to replace chaotic paper tickets and clunky legacy software with a single real-time cloud engine that enforces accountability at every touchpoint.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">Z</div>
                <h3>Zero Unbilled Folios</h3>
                <p>Every order placed anywhere on property is automatically synced to the guest room folio instantly.</p>
            </div>
            <div class="m-card">
                <div class="mk">P</div>
                <h3>Real-Time Operational P and L</h3>
                <p>Give business owners live financial visibility on their smartphones 24/7 without waiting for end-of-month audits.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>6 Core Commitments Driving Our Mission</h2>
        <p>How we measure our product engineering standard every day.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Built For Indian Hospitality</h3>
                <p>Tailored to Indian GST tax brackets, SAC billing codes, state excise liquor laws, and C-Form police requirements.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Sub-Second Execution</h3>
                <p>Front desk check-ins, KOT kitchen printing, and room charge syncs execute in less than 1 second.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>Mobile Staff Empowerment</h3>
                <p>Eliminate desk lock-in by providing waiters, housekeepers, and receptionists with native Flutter mobile apps.</p>
            </div>
            <div class="m-card">
                <div class="mk">4</div>
                <h3>Data Sovereignty and Privacy</h3>
                <p>Full compliance with India's DPDP Act 2023 ensuring guest data privacy and encrypted storage.</p>
            </div>
            <div class="m-card">
                <div class="mk">5</div>
                <h3>24/7 Dedicated Support</h3>
                <p>Direct 14-minute response guarantee for operational queries via WhatsApp, phone, and ticketing.</p>
            </div>
            <div class="m-card">
                <div class="mk">6</div>
                <h3>Continuous Cloud Updates</h3>
                <p>Weekly feature enhancements rolled out automatically to all vendor accounts with zero downtime.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Target Metrics We Deliver To Clients</h2>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">25%</div>
                <h3>Average Profit Recovery</h3>
                <p>Captured by eliminating unbilled restaurant meals, unrecorded bar pours, and manual booking errors.</p>
            </div>
            <div class="m-card">
                <div class="mk">45s</div>
                <h3>Express Check-In Speed</h3>
                <p>Instant document scanning and auto-filled KYC paperwork reduces guest lobby wait times dramatically.</p>
            </div>
            <div class="m-card">
                <div class="mk">100%</div>
                <h3>Real-Time Data Sync</h3>
                <p>Zero delay between POS order entry, kitchen KOT execution, and final room departure invoice settlement.</p>
            </div>
        </div>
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
            <h2>Ready to Eliminate Revenue Leakage At Your Property?</h2>
            <p>Setup your PixelGo HMS workspace today with zero upfront hardware costs.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
