@extends('templates.basic.layouts.frontend')
@section('content')

<style>
.mission-hero-section {
    padding: 72px 24px 48px;
    text-align: center;
    max-width: 1080px;
    margin: 0 auto;
}
.mission-hero-section h1 {
    font-size: 3rem;
    line-height: 1.15;
    font-weight: 800;
    color: var(--steel-950);
    letter-spacing: -0.03em;
    margin: 16px 0 20px;
}
@media (max-width: 768px) {
    .mission-hero-section h1 { font-size: 2.1rem; }
}
.mission-hero-section .lede {
    font-size: 1.1rem;
    line-height: 1.6;
    color: var(--ink-2);
    margin: 0 auto 32px;
    max-width: 680px;
}

/* Manifesto Cards */
.manifesto-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    margin-top: 36px;
}
@media (max-width: 800px) {
    .manifesto-grid { grid-template-columns: 1fr; }
}
.manifesto-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 30px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    position: relative;
    overflow: hidden;
    transition: all 0.2s ease;
}
.manifesto-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.1);
    border-color: var(--line-dark);
}
.manifesto-num {
    font-family: var(--font-m);
    font-size: 12px;
    font-weight: 800;
    color: var(--orange);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    display: block;
    margin-bottom: 8px;
}
.manifesto-card h3 {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--steel-950);
    margin-bottom: 12px;
    letter-spacing: -0.02em;
}
.manifesto-card p {
    font-size: 14px;
    line-height: 1.6;
    color: var(--muted);
    margin: 0;
}
</style>

<!-- Hero Section -->
<section style="background:var(--bg-soft);border-bottom:1px solid var(--line);">
    <div class="mission-hero-section">
        <div class="astryx-pill" style="margin-bottom:14px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;display:inline-flex;align-items:center;gap:8px;">
            <span style="background:#0a6c3a;color:#fff;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">OUR CORE MISSION</span>
            <span style="font-size:12px;font-weight:600;color:var(--ink-2);">Zero Revenue Leakage &bull; Zero Operational Chaos</span>
        </div>
        <h1>The Hospitality Operator's <span class="accent">Zero-Leakage Manifesto.</span></h1>
        <p class="lede">We believe no hotelier or restaurant owner in India should ever lose hard-earned profit to unbilled dining slips, delayed check-ins, or disconnected software tools. Here are the core commitments that guide our engineering every single day.</p>
        
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a class="btn" href="{{ route('vendor.request') }}">Experience the Platform</a>
            <a class="btn btn-ghost" href="/about">Read Our Story &rarr;</a>
        </div>
    </div>
</section>

<!-- The 4 Commitments -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-pill" style="margin-bottom:12px;background:#f0fdf4;color:#166534;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-block;">UNCOMPROMISING PRINCIPLES</span>
            <h2>Four Engineering Commitments To Every Hotel &amp; Restaurant Partner</h2>
            <p>Every line of code we ship is tested against these core operational standards.</p>
        </div>

        <div class="manifesto-grid">
            
            <div class="manifesto-card">
                <span class="manifesto-num">Commitment 01</span>
                <h3>1 Room, 1 Calendar, 1 Unbroken Folio</h3>
                <p>When a guest orders room service, has a cocktail at the lounge, or requests express laundry, the bill must land on the room folio automatically in under 1.2 seconds. No waiter should ever have to call the front desk to ask if a room bill was added.</p>
            </div>

            <div class="manifesto-card">
                <span class="manifesto-num">Commitment 02</span>
                <h3>45-Second Express Guest Check-In</h3>
                <p>Hotels should welcome guests, not interrogate them with ten-minute paperwork. With integrated optical identity scanning and instant digital key allocation, frontline staff complete check-ins in under 45 seconds.</p>
            </div>

            <div class="manifesto-card">
                <span class="manifesto-num">Commitment 03</span>
                <h3>Zero Paper KOT Chaos in the Kitchen</h3>
                <p>Paper slips get soaked in grease and misplaced during Saturday rushes. PixelGo routes orders directly to kitchen display screens and thermal station printers, ensuring chefs start cooking the moment the order is placed.</p>
            </div>

            <div class="manifesto-card">
                <span class="manifesto-num">Commitment 04</span>
                <h3>Offline-First Edge Resilience</h3>
                <p>Cloud systems must never freeze when local internet blinks. PixelGo operates continuously on local edge storage, buffering offline orders and check-ins, then reconciling seamlessly when connectivity returns.</p>
            </div>

        </div>

        <div style="margin-top:48px;text-align:center;">
            <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
