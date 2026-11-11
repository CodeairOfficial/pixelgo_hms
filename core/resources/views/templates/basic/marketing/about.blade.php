@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Engineering the <span class="accent">Future of Hospitality</span></h1>
    <p class="lede">We are building India's most advanced cloud property management system to eliminate revenue leakage and unify hotel operations under one high-speed platform.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Join the PixelGo Network</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Talk to Leadership</a>
    </div>
        <div class="hero-media">
            <img src="{{ $heroImage ?? '' }}" alt="" width="640" height="640">
        </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Legacy Hospitality Software Was Broken. So We Rebuilt It.</h2>
        <p>For decades, Indian hotels operated on fragmented legacy tools built in the early 2000s. Front desk software did not communicate with restaurant POS, kitchen KOT orders vanished off paper slips, and owners had zero real-time visibility into true profit margins. PixelGo was founded with a single mission: engineer a modern, cloud-native hospitality platform that guarantees zero revenue leakage across hotels, restaurants, bars, banquets, and resorts.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">C</div>
                <h3>Cloud-Native Performance</h3>
                <p>Sub-millisecond data sync between mobile apps, front desk terminals, and cloud database nodes.</p>
            </div>
            <div class="m-card">
                <div class="mk">D</div>
                <h3>100% Data Isolation</h3>
                <p>Enterprise multi-vendor SaaS architecture ensuring every hotel property operates in a secure, isolated workspace.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>6 Pillars Of The PixelGo Engineering Standard</h2>
        <p>The architectural principles that power 500+ hospitality properties across India.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Triple-Threat Core Calendar</h3>
                <p>Built from the ground up to support Daily, Hourly transit, and Monthly long-stay bookings in a single native calendar engine.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Flutter Native Mobile Apps</h3>
                <p>High-performance iOS and Android staff applications for instant check-in, KOT Bluetooth printing, and housekeeping status updates.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>Zero Revenue Leakage Engine</h3>
                <p>Automated inter-departmental charge posting between restaurant POS, bar tabs, and room departure folios.</p>
            </div>
            <div class="m-card">
                <div class="mk">4</div>
                <h3>White-Label Branding</h3>
                <p>Every hotel vendor receives custom subdomain booking portals, branded guest invoices, and tailored WhatsApp notifications.</p>
            </div>
            <div class="m-card">
                <div class="mk">5</div>
                <h3>High Availability Cloud Infrastructure</h3>
                <p>Deployed across redundant cloud servers with automated daily backups, 99.99% uptime SLA, and instant failover.</p>
            </div>
            <div class="m-card">
                <div class="mk">6</div>
                <h3>DPDP Act and Privacy Compliance</h3>
                <p>Full compliance with India's Digital Personal Data Protection Act 2023 with guest consent logs and data export tools.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>PixelGo Innovation Timeline</h2>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <h3>Platform R and D and Engine Core</h3>
                <p>Developed the foundational triple-threat booking calendar and multi-vendor database architecture.</p>
                <p style="margin-top:12px"><span class="m-tag">2022</span></p>
            </div>
            <div class="m-card">
                <h3>National Expansion and POS Launch</h3>
                <p>Launched integrated Restaurant POS, Bar Liquor Engine, and Banquet BEO modules across 200+ properties.</p>
                <p style="margin-top:12px"><span class="m-tag">2024</span></p>
            </div>
            <div class="m-card">
                <h3>Flutter Mobile and 500+ Milestone</h3>
                <p>Crossed 500 active hotels, resorts, and restro-bars with native Flutter staff operations apps.</p>
                <p style="margin-top:12px"><span class="m-tag">2026</span></p>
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
            <h2>Ready to Transform Your Property Management?</h2>
            <p>Experience the power of modern hospitality engineering today.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
