@extends('templates.basic.layouts.frontend')
@section('content')

<style>
.about-hero-section {
    padding: 72px 24px 48px;
    text-align: center;
    max-width: 1100px;
    margin: 0 auto;
}
.about-hero-section h1 {
    font-size: 3rem;
    line-height: 1.15;
    font-weight: 800;
    color: var(--steel-950);
    letter-spacing: -0.03em;
    margin: 16px 0 20px;
}
@media (max-width: 768px) {
    .about-hero-section h1 { font-size: 2.1rem; }
}
.about-hero-section .lede {
    font-size: 1.1rem;
    line-height: 1.6;
    color: var(--ink-2);
    margin: 0 auto 32px;
    max-width: 720px;
}

/* Metric Scale Ribbon */
.scale-ribbon-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    max-width: 1100px;
    margin: 0 auto 60px;
    padding: 0 16px;
}
@media (max-width: 900px) {
    .scale-ribbon-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 500px) {
    .scale-ribbon-grid { grid-template-columns: 1fr; }
}
.scale-metric-box {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 20px;
    text-align: left;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
.scale-val {
    font-family: var(--font-d);
    font-size: 2rem;
    font-weight: 800;
    color: var(--steel-950);
    line-height: 1.1;
    letter-spacing: -0.02em;
    display: block;
}
.scale-lbl {
    font-size: 12.5px;
    color: var(--muted);
    font-weight: 600;
    margin-top: 4px;
    display: block;
}

/* Story Split Grid */
.story-split-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
    margin-top: 32px;
}
@media (max-width: 900px) {
    .story-split-grid { grid-template-columns: 1fr; }
}
.story-lead-card {
    background: #0f172a;
    color: #ffffff;
    border-radius: 14px;
    padding: 36px 32px;
    box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.25);
}
.story-lead-card h3 {
    font-size: 1.5rem;
    color: #ffffff;
    margin-bottom: 14px;
}
.story-lead-card p {
    font-size: 14px;
    line-height: 1.65;
    color: #94a3b8;
    margin-bottom: 16px;
}

/* Architecture Pillars */
.arch-card-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 36px;
}
@media (max-width: 900px) {
    .arch-card-grid { grid-template-columns: 1fr; }
}
.arch-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    transition: all 0.2s ease;
}
.arch-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 30px -8px rgba(15, 23, 42, 0.1);
    border-color: var(--line-dark);
}
.arch-card-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 20px;
    margin-bottom: 16px;
}
.arch-card h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--steel-950);
    margin-bottom: 8px;
}
.arch-card p {
    font-size: 13px;
    line-height: 1.55;
    color: var(--muted);
    margin: 0;
}
</style>

<!-- Hero Section -->
<section style="background:var(--bg-soft);border-bottom:1px solid var(--line);">
    <div class="about-hero-section">
        <div class="astryx-pill" style="margin-bottom:14px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;display:inline-flex;align-items:center;gap:8px;">
            <span style="background:#ff8204;color:#fff;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">ABOUT PIXELGO</span>
            <span style="font-size:12px;font-weight:600;color:var(--ink-2);">Indian Hospitality Operating System</span>
        </div>
        <h1>Engineering Modern Infrastructure For <span class="accent">Indian Hoteliers &amp; Restaurateurs.</span></h1>
        <p class="lede">For decades, independent hotels and restaurant operators across India were trapped between cumbersome 2000s legacy software and manual paper chaos. We engineered PixelGo to eliminate revenue leakage, unify disconnected outlets, and bring speed to hospitality operations.</p>
        
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a class="btn" href="{{ route('vendor.request') }}">Join 500+ Verified Properties</a>
            <a class="btn btn-ghost" href="{{ route('contact') }}">Talk to Our Leadership Team &rarr;</a>
        </div>
    </div>

    <!-- Verified Scale Ribbon -->
    <div class="scale-ribbon-grid">
        <div class="scale-metric-box">
            <span class="scale-val">500+</span>
            <span class="scale-lbl">Hotels &amp; Resorts Onboarded</span>
        </div>
        <div class="scale-metric-box">
            <span class="scale-val">24+</span>
            <span class="scale-lbl">Indian States &amp; Union Territories</span>
        </div>
        <div class="scale-metric-box">
            <span class="scale-val">₹ 120Cr+</span>
            <span class="scale-lbl">Annual Hospitality GMV Processed</span>
        </div>
        <div class="scale-metric-box">
            <span class="scale-val">99.98%</span>
            <span class="scale-lbl">Guaranteed Cloud SLA Uptime</span>
        </div>
    </div>
</section>

<!-- The Narrative / Why We Built PixelGo -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-pill" style="margin-bottom:12px;background:#fff3e0;color:#c2410c;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-block;">THE ARCHITECTURAL MISSION</span>
            <h2>Why Legacy Hospitality Software Failed Modern Indian Operators</h2>
            <p>Hotels are not single businesses—they are complex ecosystems of room accommodations, fast-paced dining rooms, cocktail lounges, and large-scale wedding banquets.</p>
        </div>

        <div class="story-split-grid">
            <div class="story-lead-card">
                <h3>The 4-System Fragmentation Nightmare</h3>
                <p>Before PixelGo, an average 40-room hotel with a restaurant ran four separate, disconnected software systems: one desktop application for the front desk, a standalone POS for the restaurant, a physical diary for banquet bookings, and Excel or Tally for accounting.</p>
                <p>Because these systems never communicated in real time, guests regularly checked out while restaurant bills were still sitting unposted in the kitchen. Over ₹35,000 to ₹50,000 in dining revenue vanished every month.</p>
                <div style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.12);border-radius:8px;padding:12px;font-size:12px;color:#cbd5e1;">
                    <i class="las la-quote-left text-warning"></i> "PixelGo was born from one obsession: 1 Room, 1 Calendar, 1 Bill. Every charge lands automatically on the guest folio before checkout."
                </div>
            </div>

            <div>
                <h3 style="font-size:1.4rem;font-weight:700;margin-bottom:16px;">The Modern Cloud Solution</h3>
                <p style="color:var(--ink-2);line-height:1.65;font-size:14px;margin-bottom:14px;">
                    We built PixelGo from the ground up on high-speed cloud infrastructure. When a table captain fires a food order in the dining room, it doesn't just print in the kitchen—it simultaneously updates the room folio at reception in under 1.2 seconds.
                </p>
                <p style="color:var(--ink-2);line-height:1.65;font-size:14px;margin-bottom:14px;">
                    Front desk managers can never mistakenly checkout a departing guest with an unbilled meal ticket. Real-time audit trails track every cash drawer opening, and automatic GST SAC-9963 tax invoicing keeps owners audit-ready every single day.
                </p>
                <div style="margin-top:20px;">
                    <a class="btn btn-ghost" href="/solutions/hotels">Explore Hotel Operations &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Engineering & Data Isolation Pillars -->
<section class="sec" style="background:#fafaf8;">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-pill" style="margin-bottom:12px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-block;">ENTERPRISE TRUST</span>
            <h2>Engineered For Indian Regulatory &amp; Data Security Standards</h2>
            <p>Your property's guest records, financial folios, and pricing secrets are protected by bank-grade security protocols.</p>
        </div>

        <div class="arch-card-grid">
            <div class="arch-card">
                <div class="arch-card-icon" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;"><i class="las la-database"></i></div>
                <h3>100% Data Isolation</h3>
                <p>Multi-tenant architecture ensures strict tenant segregation. Your guest records and occupancy financials are completely walled off and accessible only to your authorized users.</p>
            </div>

            <div class="arch-card">
                <div class="arch-card-icon" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;"><i class="las la-shield-alt"></i></div>
                <h3>DPDP Act 2023 Compliant</h3>
                <p>Full statutory adherence to India's Digital Personal Data Protection Act. Features automated Aadhaar masking, guest consent logs, and secure photo-ID destruction upon retention expiry.</p>
            </div>

            <div class="arch-card">
                <div class="arch-card-icon" style="background:#faf5ff;color:#9333ea;border:1px solid #e9d5ff;"><i class="las la-server"></i></div>
                <h3>Indian Sovereign Cloud Hosting</h3>
                <p>Primary data nodes are hosted on high-availability Indian cloud clusters (Mumbai and Hyderabad), guaranteeing low latency and domestic statutory compliance.</p>
            </div>

            <div class="arch-card">
                <div class="arch-card-icon" style="background:#fff7ed;color:#ea580c;border:1px solid #fed7aa;"><i class="las la-file-invoice"></i></div>
                <h3>Statutory SAC 9963 Tax Rules</h3>
                <p>Built-in Indian Goods &amp; Services Tax logic. Handles differential rates (12% vs 18% based on room tariff), restaurant 5% non-ITC GST, and state excise compliance natively.</p>
            </div>

            <div class="arch-card">
                <div class="arch-card-icon" style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;"><i class="las la-passport"></i></div>
                <h3>Automated Bureau Form-C</h3>
                <p>Instant optical character recognition for foreign guest passports and visas. Generates formatted Bureau of Immigration Form-C reports with 1 click.</p>
            </div>

            <div class="arch-card">
                <div class="arch-card-icon" style="background:#f0fdfa;color:#0d9488;border:1px solid #99f6e4;"><i class="las la-headset"></i></div>
                <h3>24/7 Dedicated Indian Support</h3>
                <p>Real hospitality technicians reachable by direct WhatsApp and phone hotline in under 4 minutes. No robotic deflection or offshore ticket queues.</p>
            </div>
        </div>

        <div style="margin-top:48px;text-align:center;">
            <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
