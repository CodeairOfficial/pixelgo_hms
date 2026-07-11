@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .mission-hero {
        padding: 140px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(0, 212, 168, 0.08), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .mission-eyebrow {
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
    .mission-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 950px;
        margin: 0 auto 24px;
    }
    .mission-title span {
        background: linear-gradient(135deg, #00d4a8, var(--gold), #FFE599);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .mission-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        color: var(--text-secondary);
        max-width: 780px;
        margin: 0 auto 45px;
        line-height: 1.7;
    }
    .mission-grid-3 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 28px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .mission-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: center;
    }
    .mission-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 38px 30px;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .mission-card:hover {
        transform: translateY(-6px);
        border-color: rgba(0, 212, 168, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 25px rgba(0, 212, 168, 0.1);
    }
    .mission-card-icon {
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
    .mission-card-title {
        font-family: var(--font-display);
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }
    .mission-card-desc {
        font-family: var(--font-body);
        font-size: 0.95rem;
        color: var(--text-secondary);
        line-height: 1.65;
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
    .mission-cta-box {
        background: linear-gradient(135deg, rgba(0, 212, 168, 0.12), rgba(15, 17, 24, 0.95));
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
        .mission-grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 860px) {
        .mission-grid-3, .mission-grid-2 { grid-template-columns: 1fr !important; width: 100% !important; gap: 20px; }
        .mission-hero { padding: 110px 20px 60px; }
        .mission-cta-box { padding: 45px 24px; margin: 60px 20px 80px; }
    }
</style>

<!-- SECTION 1: MISSION HERO -->
<section class="mission-hero gsap-reveal">
    <div class="mission-eyebrow">Our Core Mandate</div>
    <h1 class="mission-title">Empowering Hospitality With <span>Complete Digital Sovereignty</span></h1>
    <p class="mission-sub">
        We exist to democratize high-end enterprise automation. Our goal is to ensure every hotelier, restaurateur, and resort operator has the absolute technological leverage needed to maximize revenue, eliminate waste, and elevate guest delight.
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="{{ route('vendor.request') }}" class="h-auth-btn primary" style="padding: 14px 32px; font-size: 0.9rem; background: linear-gradient(135deg, #00d4a8, #008f71); box-shadow: 0 4px 20px rgba(0,212,168,0.28); color: #fff;">Join The Mission</a>
        <a href="{{ route('contact') }}" class="h-auth-btn" style="padding: 14px 32px; font-size: 0.9rem;">Partner With Us</a>
    </div>
</section>

<!-- SECTION 2: THE PROBLEM WITH LEGACY SYSTEMS -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="mission-grid-2">
        <div style="border-radius: 24px; overflow: hidden; border: 1px solid rgba(255, 100, 100, 0.25); box-shadow: 0 25px 50px rgba(0,0,0,0.6); background: linear-gradient(135deg, #1A1316, #0E0A0C); padding: 50px 40px;">
            <div style="display: inline-block; padding: 4px 12px; background: rgba(255,100,100,0.1); border: 1px solid rgba(255,100,100,0.3); color: #ff6464; font-size: 0.75rem; font-weight: 600; border-radius: 20px; margin-bottom: 18px; text-transform: uppercase;">The Status Quo</div>
            <h3 style="font-family: var(--font-display); font-size: 1.8rem; color: #fff; margin-bottom: 20px;">Why Legacy Software Fails Operators</h3>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 16px;">
                <li style="display: flex; align-items: flex-start; gap: 12px; color: var(--text-secondary);">
                    <i class="las la-times-circle" style="color: #ff6464; font-size: 1.4rem; flex-shrink: 0; margin-top: 2px;"></i>
                    <span><strong>Fragmented Silos:</strong> Separate vendors for front-desk, KOT, bar inventory, and accounting create constant reconciliation headaches.</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: var(--text-secondary);">
                    <i class="las la-times-circle" style="color: #ff6464; font-size: 1.4rem; flex-shrink: 0; margin-top: 2px;"></i>
                    <span><strong>Predatory Commissions:</strong> Third-party booking aggregators and outdated POS providers tax your growth with heavy transaction fees.</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: var(--text-secondary);">
                    <i class="las la-times-circle" style="color: #ff6464; font-size: 1.4rem; flex-shrink: 0; margin-top: 2px;"></i>
                    <span><strong>Zero Leakage Controls:</strong> Unrecorded cash orders, unauthorized complimentary voids, and stock pilferage drain profitability daily.</span>
                </li>
            </ul>
        </div>
        <div>
            <div class="mission-eyebrow" style="margin-bottom: 16px;">The PixelGo Answer</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">Complete Unified Command Over Every Single Touchpoint</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                We don't believe in modular patchwork. When you deploy PixelGo HMS, you gain an integrated nervous system where an order punched on a waiter's smartphone instantly updates bar stock, prints at the kitchen terminal, posts to the guest's room folio, and reflects on the owner's live revenue dashboard.
            </p>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8;">
                Our mission is simple: return 100% operational velocity and financial control back to where it belongs—in the hands of the business owner.
            </p>
        </div>
    </div>
</section>

<!-- SECTION 3: THE 3 PILLARS OF OUR MISSION -->
<section style="padding: 100px 0; background: var(--bg-muted); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="mission-eyebrow">Strategic Focus</div>
        <h2 class="section-title">How We Fulfill Our Promise</h2>
        <p class="section-sub">We align our engineering priorities around three uncompromising objectives.</p>
    </div>
    <div class="mission-grid-3">
        <div class="mission-card">
            <div class="mission-card-icon"><i class="las la-coins"></i></div>
            <h3 class="mission-card-title">Maximized RevPAR &amp; Margin Protection</h3>
            <p class="mission-card-desc">By combining dynamic AI pricing recommendations with real-time inventory deduction, we help hospitality brands protect gross margins against food inflation and seasonal demand dips.</p>
        </div>
        <div class="mission-card">
            <div class="mission-card-icon"><i class="las la-concierge-bell"></i></div>
            <h3 class="mission-card-title">Frictionless Guest Experiences</h3>
            <p class="mission-card-desc">From instant QR table ordering and digital check-ins to paperless WhatsApp invoicing, our software ensures your staff spends less time staring at screens and more time delighting guests.</p>
        </div>
        <div class="mission-card">
            <div class="mission-card-icon"><i class="las la-shield-virus"></i></div>
            <h3 class="mission-card-title">Ironclad Audit &amp; Trust</h3>
            <p class="mission-card-desc">We build software that eliminates operational doubt. Cryptographically signed transaction logs ensure no bill, discount, or check-out can be altered without an immutable audit trail.</p>
        </div>
    </div>
</section>

<!-- SECTION 4: ENVIRONMENTAL & PAPERLESS SUSTAINABILITY -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="mission-grid-2">
        <div>
            <div class="mission-eyebrow" style="color: #00d4a8; border-color: rgba(0,212,168,0.3); background: rgba(0,212,168,0.08);">Eco-Hospitality</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">Driving the 100% Paperless Kitchen &amp; Front-Desk</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                Thermal paper receipts and paper KOT slips are a toxic, wasteful legacy of 1990s hospitality. A busy 100-seat restaurant consumes over 40,000 thermal paper receipts annually, generating unrecyclable waste containing BPA chemicals.
            </p>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 24px;">
                PixelGo HMS replaces paper completely with high-speed digital Kitchen Display Systems (KDS), guest smartphone folios, and automated email/WhatsApp receipt delivery—saving money while safeguarding our planet.
            </p>
            <div style="display: flex; gap: 24px;">
                <div>
                    <div style="font-family: var(--font-display); font-size: 2.2rem; color: #00d4a8; font-weight: 700;">2.4M+</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Paper Slips Saved Monthly</div>
                </div>
                <div>
                    <div style="font-family: var(--font-display); font-size: 2.2rem; color: #00d4a8; font-weight: 700;">100%</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Digital KOT Routing</div>
                </div>
            </div>
        </div>
        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-xl);">
            <h4 style="font-family: var(--font-display); font-size: 1.4rem; color: #fff; margin-bottom: 20px;">The Digital Green Workflow</h4>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div style="display: flex; gap: 16px; align-items: center;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(0,212,168,0.15); color: #00d4a8; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">01</div>
                    <div style="color: var(--text-secondary); font-size: 0.95rem;">Guest scans QR code or waiter punches order via pocket mobile device.</div>
                </div>
                <div style="display: flex; gap: 16px; align-items: center;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(0,212,168,0.15); color: #00d4a8; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">02</div>
                    <div style="color: var(--text-secondary); font-size: 0.95rem;">KOT routes silently to specific kitchen section display screens with prep timers.</div>
                </div>
                <div style="display: flex; gap: 16px; align-items: center;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(0,212,168,0.15); color: #00d4a8; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">03</div>
                    <div style="color: var(--text-secondary); font-size: 0.95rem;">Invoice automatically sends directly to guest's WhatsApp or email upon checkout.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: SECURITY & SOVEREIGNTY -->
<section style="padding: 100px 0; background: var(--bg-surface); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="mission-eyebrow">Data Sovereignty</div>
        <h2 class="section-title">Your Guest Data Belongs To You</h2>
        <p class="section-sub">We never monetize, share, or compromise your customer database. Absolute privacy is written into our core charter.</p>
    </div>
    <div class="mission-grid-3">
        <div class="mission-card" style="text-align: center;">
            <i class="las la-user-shield" style="font-size: 2.8rem; color: #00d4a8; margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">Zero Third-Party Sharing</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">Your guest preferences, contact lists, and order histories are strictly isolated in your dedicated cloud tenant.</p>
        </div>
        <div class="mission-card" style="text-align: center;">
            <i class="las la-cloud-download-alt" style="font-size: 2.8rem; color: #00d4a8; margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">100% Data Portability</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">Export your complete financial logs, guest folios, and inventory ledgers at any time in raw CSV/JSON format with one click.</p>
        </div>
        <div class="mission-card" style="text-align: center;">
            <i class="las la-server" style="font-size: 2.8rem; color: #00d4a8; margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">Automated Redundancy</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">Continuous geo-replicated backups ensure that even during catastrophic hardware failures, your operational continuity remains undisturbed.</p>
        </div>
    </div>
</section>

<!-- SECTION 6: MISSION CTA -->
<section class="gsap-reveal" style="padding: 0 20px;">
    <div class="mission-cta-box">
        <div class="mission-eyebrow" style="background: rgba(0,0,0,0.5);">Join The Revolution</div>
        <h2 class="section-title" style="margin-bottom: 20px;">Be Part of the Future of Hospitality</h2>
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 680px; margin: 0 auto 36px;">
            Whether you run a standalone fine-dining establishment or an international hotel network, our mission is dedicated to your absolute success.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('vendor.request') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem; background: linear-gradient(135deg, #00d4a8, #008f71); box-shadow: 0 4px 20px rgba(0,212,168,0.28); color: #fff;">Register Your Business Now</a>
            <a href="{{ route('contact') }}" class="h-auth-btn" style="padding: 16px 36px; font-size: 0.95rem;">Connect With Our Leadership</a>
        </div>
    </div>
</section>
@endsection
