@extends($activeTemplate . 'layouts.marketing')

@section('content')

<style>
.support-hero-stage {
    padding: 72px 24px 48px;
    text-align: center;
    max-width: 1080px;
    margin: 0 auto;
}
.support-hero-stage h1 {
    font-size: 3rem;
    line-height: 1.15;
    font-weight: 800;
    color: var(--steel-950);
    letter-spacing: -0.03em;
    margin: 16px 0 20px;
}
@media (max-width: 768px) {
    .support-hero-stage h1 { font-size: 2.1rem; }
}
.support-hero-stage .lede {
    font-size: 1.1rem;
    line-height: 1.6;
    color: var(--ink-2);
    margin: 0 auto 32px;
    max-width: 680px;
}

/* Quick Support Channels */
.support-channels-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 36px;
}
@media (max-width: 900px) {
    .support-channels-grid { grid-template-columns: 1fr; }
}
.support-channel-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 28px 24px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.03);
    text-align: left;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.support-channel-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 30px -8px rgba(15, 23, 42, 0.1);
    border-color: var(--line-dark);
}
.support-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    font-size: 24px;
    margin-bottom: 18px;
}
.support-channel-card h3 {
    font-size: 17px;
    font-weight: 700;
    color: var(--steel-950);
    margin-bottom: 8px;
}
.support-channel-card p {
    font-size: 13px;
    line-height: 1.55;
    color: var(--muted);
    margin: 0 0 20px;
}
.sla-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
    margin-bottom: 12px;
}

/* Knowledge Base Topic Grid */
.kb-topic-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 32px;
}
@media (max-width: 900px) {
    .kb-topic-grid { grid-template-columns: 1fr; }
}
.kb-topic-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    transition: all 0.18s ease;
}
.kb-topic-card:hover {
    border-color: var(--steel-950);
    transform: translateY(-2px);
}
.kb-topic-card h4 {
    font-size: 15px;
    font-weight: 700;
    color: var(--steel-950);
    margin: 0 0 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.kb-topic-card p {
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--muted);
    margin: 0;
}
</style>

<!-- Hero Section -->
<section style="background:var(--bg-soft);border-bottom:1px solid var(--line);">
    <div class="support-hero-stage">
        <div class="astryx-pill" style="margin-bottom:14px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;display:inline-flex;align-items:center;gap:8px;">
            <span style="background:#0a6c3a;color:#fff;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">24/7 SUPPORT DESK</span>
            <span style="font-size:12px;font-weight:600;color:var(--ink-2);">&lt; 4 Min Average Response &bull; 99.98% SLA</span>
        </div>
        <h1>Hospitality Runs 24/7. <span class="accent">So Does PixelGo Support.</span></h1>
        <p class="lede">When a kitchen thermal printer jams during an 8:30 PM Saturday rush or a midnight guest check-in stalls, you don't need a robot chatbot. You need experienced Indian hospitality technicians reachable in under 4 minutes.</p>
        
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a class="btn" href="{{ route('support.dispatch', 'open') }}"><i class="las la-plus-circle"></i> Open Support Ticket</a>
            <a class="btn btn-ghost" href="{{ route('contact') }}">WhatsApp Tech Hotline &rarr;</a>
        </div>
    </div>
</section>

<!-- 3 Fast Help Channels -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-pill" style="margin-bottom:12px;background:#f0fdf4;color:#166534;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-block;">DIRECT TECHNICIAN ACCESS</span>
            <h2>Choose The Support Channel That Fits Your Urgency</h2>
            <p>Direct lines to our Tier-2 engineering staff in Mumbai and Bangalore.</p>
        </div>

        <div class="support-channels-grid">
            
            <div class="support-channel-card">
                <div>
                    <div class="support-icon-box" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;">
                        <i class="lab la-whatsapp"></i>
                    </div>
                    <span class="sla-tag" style="background:#dcfce7;color:#166534;">&bull; Instant 4-Min Response</span>
                    <h3>Emergency WhatsApp Hotline</h3>
                    <p>Direct 1-on-1 WhatsApp connection to our live on-duty shift supervisor. Send video clips of printer errors or POS issues for instant troubleshooting.</p>
                </div>
                <a class="btn" style="background:#0a6c3a;border-color:#0a6c3a;justify-content:center;" href="{{ route('contact') }}">Chat on WhatsApp</a>
            </div>

            <div class="support-channel-card">
                <div>
                    <div class="support-icon-box" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;">
                        <i class="las la-desktop"></i>
                    </div>
                    <span class="sla-tag" style="background:#dbeafe;color:#1d4ed8;">&bull; Hands-On Remote Screen</span>
                    <h3>Remote Screen Assistance</h3>
                    <p>Need help setting up a new thermal kitchen printer, OTA channel manager mapping, or GST SAC tax rule? We screen-share via AnyDesk in 5 minutes.</p>
                </div>
                <a class="btn btn-ghost" style="justify-content:center;" href="{{ route('contact') }}">Request Remote Session</a>
            </div>

            <div class="support-channel-card">
                <div>
                    <div class="support-icon-box" style="background:#faf5ff;color:#9333ea;border:1px solid #e9d5ff;">
                        <i class="las la-ticket-alt"></i>
                    </div>
                    <span class="sla-tag" style="background:#f3e8ff;color:#7e22ce;">&bull; Audit-Tracked SLA</span>
                    <h3>Official In-App Ticket Dispatch</h3>
                    <p>File tracked feature requests, billing inquiries, or multi-outlet permission audits with guaranteed resolution timelines under SLA.</p>
                </div>
                <a class="btn btn-ghost" style="justify-content:center;" href="{{ route('support.dispatch', 'open') }}">File Official Ticket</a>
            </div>

        </div>
    </div>
</section>

<!-- Knowledge Base Topics -->
<section class="sec" style="background:#fafaf8;">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Self-Service Hospitality Setup Guides</h2>
            <p>Step-by-step documentation for every operational station in your hotel or dining venue.</p>
        </div>

        <div class="kb-topic-grid">
            <div class="kb-topic-card">
                <h4><i class="las la-calendar-alt text-primary"></i> Front Desk &amp; Tape Rack</h4>
                <p>Learn 45-second express walk-in check-in, room keycard encoding, daily night audit, and hourly stay billing.</p>
            </div>
            <div class="kb-topic-card">
                <h4><i class="las la-utensils text-warning"></i> Restaurant &amp; Multi-KOT</h4>
                <p>Configuring multi-kitchen thermal printers, dynamic table layout maps, and room folio auto-posting.</p>
            </div>
            <div class="kb-topic-card">
                <h4><i class="las la-cocktail text-purple"></i> Bar Lounge &amp; Excise</h4>
                <p>Tracking bottle Peg-level inventory decrementing, complimentary drink audits, and daily state excise logs.</p>
            </div>
            <div class="kb-topic-card">
                <h4><i class="las la-globe text-success"></i> Channel Manager Sync</h4>
                <p>Two-way real-time rate and inventory synchronization across MakeMyTrip, Agoda, Booking.com, and Goibibo.</p>
            </div>
            <div class="kb-topic-card">
                <h4><i class="las la-file-invoice text-info"></i> SAC 9963 GST &amp; Invoicing</h4>
                <p>Generating GSTR-1 split tax invoices, corporate B2B GSTIN compliance, and credit note adjustments.</p>
            </div>
            <div class="kb-topic-card">
                <h4><i class="las la-print text-danger"></i> Hardware &amp; ESC/POS</h4>
                <p>Pairing 58mm/80mm Bluetooth thermal printers, Sunmi POS handhelds, and barcode Aadhaar scanners.</p>
            </div>
        </div>
    </div>
</section>

@endsection
