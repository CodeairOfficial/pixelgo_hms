@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .support-hero {
        padding: 140px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(0, 212, 168, 0.12), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .support-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(0, 212, 168, 0.08);
        border: 1px solid rgba(0, 212, 168, 0.3);
        color: #00d4a8;
        font-family: var(--font-body);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 24px;
    }
    .support-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 950px;
        margin: 0 auto 24px;
    }
    .support-title span {
        background: linear-gradient(135deg, #00d4a8, var(--gold), #8a6d2b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .support-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        color: var(--text-secondary);
        max-width: 780px;
        margin: 0 auto 45px;
        line-height: 1.7;
    }
    .support-grid-3 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 28px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .support-grid-4 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 24px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .support-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: center;
    }
    .kb-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 36px 30px;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        display: block;
    }
    .kb-card:hover {
        transform: translateY(-6px);
        border-color: rgba(0, 212, 168, 0.4);
        box-shadow: 0 20px 40px rgba(24, 24, 27, 0.12), 0 0 25px rgba(0, 212, 168, 0.12);
    }
    .kb-card-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(0, 212, 168, 0.1);
        border: 1px solid rgba(0, 212, 168, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: #00d4a8;
        margin-bottom: 22px;
    }
    .kb-card-title {
        font-family: var(--font-display);
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }
    .kb-card-desc {
        font-family: var(--font-body);
        font-size: 0.92rem;
        color: var(--text-secondary);
        line-height: 1.65;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        background: rgba(0, 212, 168, 0.12);
        border: 1px solid rgba(0, 212, 168, 0.35);
        color: #00d4a8;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 50px;
        margin-bottom: 18px;
    }
    .status-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #00d4a8;
        box-shadow: 0 0 10px #00d4a8;
        animation: pulseDot 2s infinite;
    }
    @keyframes pulseDot {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.2); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.8; }
    }
    .section-header {
        text-align: center;
        max-width: 820px;
        margin: 0 auto 65px;
        padding: 0 20px;
    }
    .section-title {
        font-family: var(--font-display);
        font-size: clamp(2.2rem, 4vw, 3.2rem);
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 18px;
    }
    .section-sub {
        font-family: var(--font-body);
        font-size: 1.1rem;
        color: var(--text-secondary);
        line-height: 1.7;
    }
    .support-cta-box {
        background: linear-gradient(135deg, rgba(0, 212, 168, 0.12), rgba(245, 244, 239, 0.95));
        border: 1px solid rgba(0, 212, 168, 0.35);
        border-radius: 28px;
        padding: 70px 40px;
        text-align: center;
        max-width: 1100px;
        margin: 100px auto 120px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
    }
    @media (max-width: 1199px) {
        .support-grid-4, .support-grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 860px) {
        .support-grid-4, .support-grid-3, .support-grid-2 { grid-template-columns: 1fr !important; width: 100% !important; gap: 20px; }
        .support-hero { padding: 110px 20px 60px; }
        .support-cta-box { padding: 45px 24px; margin: 60px 20px 80px; }
    }
</style>

<!-- SECTION 1: SUPPORT HERO -->
<section class="support-hero gsap-reveal">
    <div class="status-badge"><span class="status-dot"></span> All Systems Operational (99.98% Uptime SLA)</div>
    <h1 class="support-title">24/7 Uncompromised <span>Hospitality Support Center</span></h1>
    <p class="support-sub">
        Our support architects and technical engineers are on standby 24 hours a day, 365 days a year. Whether you need immediate emergency terminal troubleshooting or custom API guidance, we resolve issues in minutes, not days.
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap">
        <a href="#submit-ticket" class="h-auth-btn primary" style="padding: 14px 34px; font-size: 0.92rem; background: linear-gradient(135deg, #00d4a8, #008f71); box-shadow: 0 4px 20px rgba(0,212,168,0.28); color: #fff">Open Support Ticket</a>
        <a href="#knowledge-base" class="h-auth-btn" style="padding: 14px 34px; font-size: 0.92rem">Browse Knowledge Base</a>
    </div>
</section>

<!-- SECTION 2: KNOWLEDGE BASE CATEGORIES -->
<section id="knowledge-base" style="padding: 100px 0; border-bottom: 1px solid var(--border-color)" class="gsap-reveal">
    <div class="section-header">
        <div class="support-eyebrow">Instant Help Topics</div>
        <h2 class="section-title">Knowledge Base &amp; Tutorials</h2>
        <p class="section-sub">Find clear, step-by-step guides, wiring diagrams, and software workflows right here.</p>
    </div>
    <div class="support-grid-3">
        <a href="{{ route('contact') }}" class="kb-card">
            <div class="kb-card-icon"><span class="mk"></span></div>
            <h3 class="kb-card-title">Front-Desk Check-In &amp; KYC</h3>
            <p class="kb-card-desc">Step-by-step walkthroughs for rapid guest check-in, ID scanning verification, room transfer, and group billing folios.</p>
        </a>
        <a href="{{ route('contact') }}" class="kb-card">
            <div class="kb-card-icon"><span class="mk"></span></div>
            <h3 class="kb-card-title">Restaurant POS &amp; KDS Setup</h3>
            <p class="kb-card-desc">How to configure kitchen display routing, manage recipe ingredients, set up dynamic QR codes, and handle split checks.</p>
        </a>
        <a href="{{ route('contact') }}" class="kb-card">
            <div class="kb-card-icon"><span class="mk"></span></div>
            <h3 class="kb-card-title">Hardware &amp; Printer Pairing</h3>
            <p class="kb-card-desc">Troubleshooting Ethernet/USB thermal KOT printers, cash drawer relays, biometric scanners, and RFID card encoders.</p>
        </a>
        <a href="{{ route('contact') }}" class="kb-card">
            <div class="kb-card-icon"><span class="mk"></span></div>
            <h3 class="kb-card-title">Inventory &amp; Store Management</h3>
            <p class="kb-card-desc">Best practices for daily stock counts, automated supplier purchase orders, low-stock alerts, and bar volume variance reports.</p>
        </a>
        <a href="{{ route('contact') }}" class="kb-card">
            <div class="kb-card-icon"><span class="mk"></span></div>
            <h3 class="kb-card-title">Accounting &amp; GST/VAT Tax Setup</h3>
            <p class="kb-card-desc">Configuring regional tax slabs, HSN/SAC codes, night audit balances, and direct export ledgers to Tally and QuickBooks.</p>
        </a>
        <a href="{{ route('contact') }}" class="kb-card">
            <div class="kb-card-icon"><span class="mk"></span></div>
            <h3 class="kb-card-title">API &amp; Channel Manager Integration</h3>
            <p class="kb-card-desc">Connecting external booking engines (Agoda, Booking.com, Airbnb), webhook endpoints, and third-party loyalty apps.</p>
        </a>
    </div>
</section>

<!-- SECTION 3: SYSTEM HEALTH & SLA GUARANTEES -->
<section style="padding: 100px 0; background: var(--bg-muted); border-bottom: 1px solid var(--border-color)" class="gsap-reveal">
    <div class="support-grid-2">
        <div>
            <div class="support-eyebrow" style="margin-bottom: 16px">SLA Guarantees</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px">Support When Every Second Counts</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px">
                We understand that in hospitality, a hardware glitch or network delay during peak checkout hour is an emergency. That's why our support SLAs are strictly measured in minutes with direct access to Level-2 engineers, bypassing robotic chatbots.
            </p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px">
                <div style="padding: 20px; background: var(--bg-surface); border-radius: 16px; border: 1px solid var(--border-color)">
                    <div style="font-family: var(--font-display); font-size: 1.8rem; color: #00d4a8; font-weight: 700">&lt; 5 mins</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px">Emergency Ticket Response</div>
                </div>
                <div style="padding: 20px; background: var(--bg-surface); border-radius: 16px; border: 1px solid var(--border-color)">
                    <div style="font-family: var(--font-display); font-size: 1.8rem; color: #00d4a8; font-weight: 700">24 / 7 / 365</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted)">Continuous Live Monitoring</div>
                </div>
            </div>
        </div>
        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-xl)">
            <h4 style="font-family: var(--font-display); font-size: 1.4rem; margin-bottom: 24px">Live Infrastructure Status</h4>
            <div style="display: flex; flex-direction: column; gap: 16px">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; background: rgba(24, 24, 27, 0.03); border-radius: 12px; border: 1px solid rgba(24, 24, 27, 0.06)">
                    <span style="color: var(--text-primary); font-weight: 500">Core Cloud Database &amp; API</span>
                    <span style="color: #00d4a8; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 6px"><span class="mk"></span> Operational</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; background: rgba(24, 24, 27, 0.03); border-radius: 12px; border: 1px solid rgba(24, 24, 27, 0.06)">
                    <span style="color: var(--text-primary); font-weight: 500">Kitchen Display System (KDS) Sync</span>
                    <span style="color: #00d4a8; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 6px"><span class="mk"></span> Operational</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; background: rgba(24, 24, 27, 0.03); border-radius: 12px; border: 1px solid rgba(24, 24, 27, 0.06)">
                    <span style="color: var(--text-primary); font-weight: 500">OTA Channel Manager Webhooks</span>
                    <span style="color: #00d4a8; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 6px"><span class="mk"></span> Operational</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; background: rgba(24, 24, 27, 0.03); border-radius: 12px; border: 1px solid rgba(24, 24, 27, 0.06)">
                    <span style="color: var(--text-primary); font-weight: 500">Payment Gateway &amp; Billing Engine</span>
                    <span style="color: #00d4a8; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 6px"><span class="mk"></span> Operational</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 4: DIRECT EMERGENCY HOTLINES -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color)" class="gsap-reveal">
    <div class="section-header">
        <div class="support-eyebrow">Immediate Contact</div>
        <h2 class="section-title">Support Channels By Tier</h2>
        <p class="section-sub">Reach our technical dispatch desk through any of the verified channels below.</p>
    </div>
    <div class="support-grid-3">
        <div class="kb-card" style="text-align: center">
            <span class="mk" style="background: #00d4a8"></span>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 10px">General Ticketing Desk</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 18px">For standard configuration questions, staff training requests, or billing inquiries.</p>
            <span style="color: var(--gold); font-weight: 600">support@pixelgo.live</span>
        </div>
        <div class="kb-card" style="text-align: center; border-color: #00d4a8; background: linear-gradient(180deg, rgba(0,212,168,0.06), var(--bg-surface))">
            <span class="mk" style="background: #00d4a8"></span>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 10px">Level-2 Technical Hotline</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 18px">Direct phone access for active restaurant, hotel, and bar enterprise license holders.</p>
            <span style="color: #00d4a8; font-weight: 600; font-size: 1.05rem">+91 (800) PIXELGO</span>
        </div>
        <div class="kb-card" style="text-align: center">
            <span class="mk" style="background: #00d4a8"></span>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; margin-bottom: 10px">WhatsApp Instant Dispatch</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 18px">Fast asynchronous chat support with image and log upload capabilities.</p>
            <span style="color: var(--gold); font-weight: 600">24/7 Priority Chat</span>
        </div>
    </div>
</section>

<!-- SECTION 5: VIDEO TUTORIALS & ACADEMY -->
<section style="padding: 100px 0; background: var(--bg-surface); border-bottom: 1px solid var(--border-color)" class="gsap-reveal">
    <div class="support-grid-2">
        <div style="border-radius: 24px; overflow: hidden; border: 1px solid rgba(0, 212, 168, 0.25); box-shadow: 0 25px 50px rgba(0,0,0,0.6); background: linear-gradient(135deg, #161B24, #0A0D14); padding: 50px 40px;">
            <div style="font-family: var(--font-display); font-size: 1.6rem; color: #fff; margin-bottom: 20px;"><i class="las la-play-circle" style="color: #00d4a8;"></i> PixelGo Academy Video Library</div>
            <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
                Train your newly hired cashiers, chefs, and front-desk agents in less than 15 minutes. Our video library demonstrates real-life scenarios like handling partial cash/card payments, splitting tables during happy hours, and generating shift closeout audit reports.
            </p>
            <a href="{{ route('contact') }}" class="h-auth-btn" style="padding: 12px 28px; font-size: 0.85rem; display: inline-block;">Access Video Training Portal &rarr;</a>
        </div>
        <div>
            <div class="support-eyebrow" style="margin-bottom: 16px">Self-Service Power</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px">Empowering Your Staff With Instant Answers</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px">
                Every PixelGo terminal has an embedded 'Quick Help' shortcut right inside the top navigation bar. If a cashier gets stuck on how to apply an approved corporate discount, one tap displays the exact visual tooltip without interrupting service.
            </p>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 14px 32px; font-size: 0.9rem; display: inline-block; background: linear-gradient(135deg, #00d4a8, #008f71); box-shadow: 0 4px 20px rgba(0,212,168,0.28); color: #fff">Request Live Staff Training</a>
        </div>
    </div>
</section>

<!-- SECTION 6: SUBMIT A TICKET CTA -->
<section id="submit-ticket" class="gsap-reveal" style="padding: 0 20px">
    <div class="support-cta-box">
        <div class="support-eyebrow" style="background: rgba(0,0,0,0.5)">We Are Here For You</div>
        <h2 class="section-title" style="margin-bottom: 20px">Need Direct Technical Intervention?</h2>
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 680px; margin: 0 auto 36px">
            Open a high-priority support ticket right now. Our technical engineers will review your system diagnostics and respond immediately.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap">
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem; background: linear-gradient(135deg, #00d4a8, #008f71); box-shadow: 0 4px 20px rgba(0,212,168,0.28); color: #fff">Submit Support Ticket Now</a>
            <a href="{{ route('vendor.request') }}" class="h-auth-btn" style="padding: 16px 36px; font-size: 0.95rem">Register New Property</a>
        </div>
    </div>
</section>
@endsection
