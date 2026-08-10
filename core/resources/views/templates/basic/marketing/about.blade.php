@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .about-hero {
        padding: 140px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(201, 168, 76, 0.12), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .about-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(201, 168, 76, 0.08);
        border: 1px solid rgba(201, 168, 76, 0.3);
        color: var(--gold);
        font-family: var(--font-body);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 24px;
    }
    .about-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 950px;
        margin: 0 auto 24px;
    }
    .about-title span {
        background: linear-gradient(135deg, var(--gold), #FFE599, var(--gold-dim));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .about-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        color: var(--text-secondary);
        max-width: 780px;
        margin: 0 auto 45px;
        line-height: 1.7;
    }
    .about-grid-3 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 28px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .about-grid-4 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 24px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .about-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: center;
    }
    .lux-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 36px 30px;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .lux-card:hover {
        transform: translateY(-6px);
        border-color: rgba(201, 168, 76, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 25px rgba(201, 168, 76, 0.12);
    }
    .lux-card-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(201, 168, 76, 0.1);
        border: 1px solid rgba(201, 168, 76, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: var(--gold);
        margin-bottom: 22px;
    }
    .lux-card-title {
        font-family: var(--font-display);
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }
    .lux-card-desc {
        font-family: var(--font-body);
        font-size: 0.95rem;
        color: var(--text-secondary);
        line-height: 1.65;
    }
    .stat-card {
        background: var(--bg-surface-solid);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 40px 24px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .stat-number {
        font-family: var(--font-display);
        font-size: clamp(2.8rem, 4.5vw, 3.8rem);
        font-weight: 700;
        color: var(--gold);
        line-height: 1;
        margin-bottom: 12px;
    }
    .stat-label {
        font-family: var(--font-body);
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--text-primary);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        margin-bottom: 8px;
    }
    .stat-subtext {
        font-size: 0.82rem;
        color: var(--text-muted);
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
    .about-cta-box {
        background: linear-gradient(135deg, rgba(201, 168, 76, 0.15), rgba(15, 17, 24, 0.95));
        border: 1px solid rgba(201, 168, 76, 0.35);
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
        .about-grid-4, .about-grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 860px) {
        .about-grid-4, .about-grid-3, .about-grid-2 { grid-template-columns: 1fr !important; width: 100% !important; gap: 20px; }
        .about-hero { padding: 110px 20px 60px; }
        .about-cta-box { padding: 45px 24px; margin: 60px 20px 80px; }
    }
</style>

<!-- SECTION 1: LUXURY HERO -->
<section class="about-hero gsap-reveal">
    <div class="about-eyebrow">The PixelGo Engineering Standard</div>
    <h1 class="about-title">Re-Engineering Hospitality <span>For Zero Revenue Leakage</span></h1>
    <p class="about-sub">
        We built PixelGo HMS because traditional hotel and restaurant systems were fragmented, slow, and full of blind spots. Our mission is complete operational transparency and military-grade financial integrity for hospitality enterprises.
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="{{ route('vendor.request') }}" class="h-auth-btn primary" style="padding: 14px 32px; font-size: 0.9rem;">Register Your Business</a>
        <a href="{{ route('contact') }}" class="h-auth-btn" style="padding: 14px 32px; font-size: 0.9rem;">Speak to Our Architects</a>
    </div>
</section>

<!-- SECTION 2: OUR ORIGIN & VISION -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="about-grid-2">
        <div>
            <div class="about-eyebrow" style="margin-bottom: 16px;">Our Story</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">From Frustrating Legacy POS to Autonomous Operations</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                In 2021, our founders observed a critical flaw across luxury resorts, high-volume bars, and fine-dining banquets: operators were losing 6% to 12% of their gross revenue to unrecorded orders, billing discrepancies, inventory wastage, and disconnected front-desk systems.
            </p>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8;">
                Rather than patching legacy desktop software, we engineered a cloud-native, real-time operating OS. PixelGo HMS unifies every touchpoint—from mobile housekeeping checks and kitchen display terminals to automated KYC compliance and multi-outlet accounting—into one uncompromising truth engine.
            </p>
        </div>
        <div style="border-radius: 24px; overflow: hidden; border: 1px solid rgba(201, 168, 76, 0.25); box-shadow: 0 25px 50px rgba(0,0,0,0.6); position: relative;">
            <div style="background: linear-gradient(135deg, #161B24, #0A0D14); padding: 50px 40px; height: 100%; display: flex; flex-direction: column; justify-content: center;">
                <div style="font-family: var(--font-display); font-size: 1.8rem; color: var(--gold); margin-bottom: 16px;">"Hospitality deserves software that operates with the precision of a Swiss timepiece."</div>
                <div style="color: var(--text-secondary); font-size: 0.95rem;">— Architecture Charter, PixelGo Engineering Team</div>
                <div style="margin-top: 30px; display: flex; gap: 20px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 24px;">
                    <div>
                        <div style="font-family: var(--font-display); font-size: 1.6rem; color: #fff;">100%</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">Cloud Native OS</div>
                    </div>
                    <div>
                        <div style="font-family: var(--font-display); font-size: 1.6rem; color: #fff;">&lt; 50ms</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">KOT Sync Latency</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: CORE ARCHITECTURAL PRINCIPLES -->
<section style="padding: 100px 0; background: var(--bg-muted); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="about-eyebrow">Guiding Pillars</div>
        <h2 class="section-title">Built on Unshakeable Foundations</h2>
        <p class="section-sub">Every module within PixelGo HMS must pass four strict engineering hurdles before deployment.</p>
    </div>
    <div class="about-grid-4">
        <div class="lux-card">
            <div class="lux-card-icon"><i class="las la-shield-alt"></i></div>
            <h3 class="lux-card-title">Zero Revenue Leakage</h3>
            <p class="lux-card-desc">Every order, room charge, and bar pour is cryptographically logged and reconciled against inventory in real-time, eliminating unrecorded cash transactions.</p>
        </div>
        <div class="lux-card">
            <div class="lux-card-icon"><i class="las la-bolt"></i></div>
            <h3 class="lux-card-title">Real-Time Sync</h3>
            <p class="lux-card-desc">Front-desk check-ins instantaneously update housekeeping tablets, kitchen displays, and guest billing folios without refresh delays or database collisions.</p>
        </div>
        <div class="lux-card">
            <div class="lux-card-icon"><i class="las la-network-wired"></i></div>
            <h3 class="lux-card-title">Offline Resilience</h3>
            <p class="lux-card-desc">Even during severe internet outages, local terminal buffers continue processing KOTs and guest check-outs autonomously, syncing instantly once restored.</p>
        </div>
        <div class="lux-card">
            <div class="lux-card-icon"><i class="las la-fingerprint"></i></div>
            <h3 class="lux-card-title">Role-Based Security</h3>
            <p class="lux-card-desc">Strict permission matrices separate cashiers, captains, store managers, and executive auditors with two-factor approval for voids and complimentary discounts.</p>
        </div>
    </div>
</section>

<!-- SECTION 4: HOSPITALITY IMPACT METRICS -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="about-eyebrow">Proven Results</div>
        <h2 class="section-title">Measurable Operational Superiority</h2>
        <p class="section-sub">Across our deployed properties, PixelGo HMS delivers immediate bottom-line expansion.</p>
    </div>
    <div class="about-grid-4">
        <div class="stat-card">
            <div class="stat-number">+14%</div>
            <div class="stat-label">Net RevPAR Increase</div>
            <div class="stat-subtext">Achieved through dynamic room pricing and zero leakage</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">99.98%</div>
            <div class="stat-label">System Uptime SLA</div>
            <div class="stat-subtext">Redundant multi-region cloud infrastructure</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">-38%</div>
            <div class="stat-label">F&amp;B Shrinkage Reduction</div>
            <div class="stat-subtext">Real-time recipe costing and automated stock deduction</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">3.2x</div>
            <div class="stat-label">Faster Table Turnover</div>
            <div class="stat-subtext">Instant digital KOT routing and QR table settlements</div>
        </div>
    </div>
</section>

<!-- SECTION 5: GLOBAL FOOTPRINT & COMPLIANCE -->
<section style="padding: 100px 0; background: var(--bg-surface); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="about-grid-2">
        <div style="order: 2;">
            <div class="about-eyebrow">Enterprise Standards</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">Engineered for Global Compliance &amp; Multi-Outlet Scale</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                Whether operating a boutique 20-room heritage hotel or a multi-city chain with 50+ restaurants and banquet lawns, PixelGo adapts to regional tax structures, GST/VAT invoicing, and digital guest registration protocols without friction.
            </p>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 14px;">
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Fully compliant with regional digital guest KYC mandates
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Automated nightly balance audit reports emailed to owners
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Direct integration with OTA channels (Booking.com, Agoda, MakeMyTrip)
                </li>
            </ul>
        </div>
        <div style="order: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
            <div class="lux-card" style="text-align: center; padding: 30px;">
                <i class="las la-globe-asia" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 12px;"></i>
                <div style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem; color: #fff;">Multi-Currency</div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 6px;">Real-time exchange conversion &amp; billing</div>
            </div>
            <div class="lux-card" style="text-align: center; padding: 30px;">
                <i class="las la-lock" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 12px;"></i>
                <div style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem; color: #fff;">Bank-Grade SSL</div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 6px;">256-bit encrypted data transmission</div>
            </div>
            <div class="lux-card" style="text-align: center; padding: 30px; grid-column: span 2;">
                <i class="las la-layer-group" style="font-size: 2.5rem; color: var(--gold); margin-bottom: 12px;"></i>
                <div style="font-family: var(--font-display); font-weight: 700; font-size: 1.2rem; color: #fff;">Open API Architecture</div>
                <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 6px;">Connect hardware locks, biometric scanners, and accounting ERPs seamlessly</div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 6: HIGH-IMPACT CTA -->
<section class="gsap-reveal" style="padding: 0 20px;">
    <div class="about-cta-box">
        <div class="about-eyebrow" style="background: rgba(0,0,0,0.5);">Experience The Difference</div>
        <h2 class="section-title" style="margin-bottom: 20px;">Ready to Eliminate Operational Leakage?</h2>
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 680px; margin: 0 auto 36px;">
            Join progressive hospitality owners who have transitioned to PixelGo's unified operating system. Get up and running in less than 48 hours with full data migration support.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('vendor.request') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem;">Register Your Business Now</a>
            <a href="{{ route('contact') }}" class="h-auth-btn" style="padding: 16px 36px; font-size: 0.95rem;">Schedule Private Demonstration</a>
        </div>
    </div>
</section>
@endsection
