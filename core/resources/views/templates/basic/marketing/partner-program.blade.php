@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .partner-hero {
        padding: 140px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(201, 168, 76, 0.15), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .partner-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(201, 168, 76, 0.1);
        border: 1px solid rgba(201, 168, 76, 0.35);
        color: var(--gold);
        font-family: var(--font-body);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 24px;
    }
    .partner-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 950px;
        margin: 0 auto 24px;
    }
    .partner-title span {
        background: linear-gradient(135deg, var(--gold), #FFE599, var(--gold-dim));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .partner-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        color: var(--text-secondary);
        max-width: 780px;
        margin: 0 auto 45px;
        line-height: 1.7;
    }
    .partner-grid-3 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 28px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .partner-grid-4 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 24px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .partner-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: center;
    }
    .tier-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 42px 32px;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .tier-card.featured {
        border-color: var(--gold);
        background: linear-gradient(180deg, rgba(201,168,76,0.08), var(--bg-surface));
        box-shadow: 0 20px 50px rgba(0,0,0,0.5), 0 0 30px rgba(201,168,76,0.15);
        transform: scale(1.03);
    }
    .tier-card:hover {
        transform: translateY(-6px);
        border-color: var(--gold);
    }
    .tier-card.featured:hover {
        transform: scale(1.03) translateY(-6px);
    }
    .tier-badge {
        display: inline-block;
        padding: 4px 12px;
        background: rgba(201,168,76,0.15);
        color: var(--gold);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        border-radius: 20px;
        margin-bottom: 16px;
        width: fit-content;
    }
    .tier-title {
        font-family: var(--font-display);
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }
    .tier-commission {
        font-family: var(--font-display);
        font-size: 2.6rem;
        font-weight: 700;
        color: var(--gold);
        line-height: 1;
        margin-bottom: 20px;
    }
    .tier-commission span {
        font-size: 0.95rem;
        font-family: var(--font-body);
        color: var(--text-muted);
        font-weight: 500;
    }
    .tier-list {
        list-style: none;
        padding: 0;
        margin: 0 0 32px 0;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .tier-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.95rem;
        color: var(--text-secondary);
    }
    .tier-list li i {
        color: var(--gold);
        font-size: 1.3rem;
        flex-shrink: 0;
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
    .partner-cta-box {
        background: linear-gradient(135deg, rgba(201, 168, 76, 0.18), rgba(15, 17, 24, 0.95));
        border: 1px solid rgba(201, 168, 76, 0.4);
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
        .partner-grid-4, .partner-grid-3 { grid-template-columns: repeat(2, 1fr); }
        .tier-card.featured { transform: none; }
    }
    @media (max-width: 860px) {
        .partner-grid-4, .partner-grid-3, .partner-grid-2 { grid-template-columns: 1fr !important; width: 100% !important; gap: 20px; }
        .partner-hero { padding: 110px 20px 60px; }
        .partner-cta-box { padding: 45px 24px; margin: 60px 20px 80px; }
    }
</style>

<!-- SECTION 1: PARTNER HERO -->
<section class="partner-hero gsap-reveal">
    <div class="partner-eyebrow">The PixelGo Partner Ecosystem</div>
    <h1 class="partner-title">Scale Your Revenue With <span>Up To 30% Recurring Commission</span></h1>
    <p class="partner-sub">
        Partner with the fastest-growing autonomous hospitality operating system. Whether you are an IT consultant, hardware integrator, agency, or regional distributor, build predictable long-term recurring SaaS wealth while offering your clients best-in-class software.
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="{{ route('reseller.register') }}" class="h-auth-btn primary" style="padding: 14px 34px; font-size: 0.92rem;">Become a Certified Partner</a>
        <a href="{{ route('reseller.login') }}" class="h-auth-btn" style="padding: 14px 34px; font-size: 0.92rem;">Partner Login</a>
    </div>

</section>

<!-- SECTION 2: REVENUE SHARING & COMMISSION TIERS -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="partner-eyebrow">Commission Matrix</div>
        <h2 class="section-title">Transparent, Predictable Revenue Share</h2>
        <p class="section-sub">We pay our partners recurring monthly or annual commissions for the entire lifetime of every client they onboard.</p>
    </div>
    <div class="partner-grid-3">
        <!-- Tier 1 -->
        <div class="tier-card">
            <div class="tier-badge">Referral Partner</div>
            <h3 class="tier-title">Silver Affiliate</h3>
            <div class="tier-commission">15% <span>/ lifetime ARR</span></div>
            <p style="color: var(--text-secondary); font-size: 0.92rem; margin-bottom: 24px;">Ideal for hospitality consultants, F&amp;B advisors, and influencers introducing qualified properties to PixelGo.</p>
            <ul class="tier-list">
                <li><i class="las la-check-circle"></i> 15% recurring revenue share</li>
                <li><i class="las la-check-circle"></i> Instant affiliate link tracking</li>
                <li><i class="las la-check-circle"></i> Dedicated partner dashboard</li>
                <li><i class="las la-check-circle"></i> Monthly automated payouts</li>
            </ul>
            <a href="{{ route('reseller.register') }}" class="h-auth-btn" style="text-align: center; margin-top: auto; padding: 12px;">Enroll as Silver Partner</a>
        </div>
        <!-- Tier 2 -->
        <div class="tier-card featured">
            <div class="tier-badge" style="background: var(--gold); color: #000;">Most Popular</div>
            <h3 class="tier-title">Gold Certified Partner</h3>
            <div class="tier-commission">25% <span>/ lifetime ARR</span></div>
            <p style="color: var(--text-secondary); font-size: 0.92rem; margin-bottom: 24px;">Designed for regional IT integrators and system setup specialists handling client onboarding and local support.</p>
            <ul class="tier-list">
                <li><i class="las la-check-circle"></i> 25% recurring lifetime share</li>
                <li><i class="las la-check-circle"></i> Priority 24/7 technical escalated support</li>
                <li><i class="las la-check-circle"></i> Co-branded marketing collateral &amp; pitch decks</li>
                <li><i class="las la-check-circle"></i> Access to reseller licensing portal</li>
                <li><i class="las la-check-circle"></i> Hardware terminal bundling margin</li>
            </ul>
            <a href="{{ route('reseller.register') }}" class="h-auth-btn primary" style="text-align: center; margin-top: auto; padding: 14px;">Apply for Gold Certification</a>
        </div>
        <!-- Tier 3 -->
        <div class="tier-card">
            <div class="tier-badge">Enterprise Master</div>
            <h3 class="tier-title">Platinum Distributor</h3>
            <div class="tier-commission">30% <span>/ lifetime ARR</span></div>
            <p style="color: var(--text-secondary); font-size: 0.92rem; margin-bottom: 24px;">For large-scale distribution networks, multi-brand restaurant associations, and national hardware distributors.</p>
            <ul class="tier-list">
                <li><i class="las la-check-circle"></i> Maximum 30% recurring share</li>
                <li><i class="las la-check-circle"></i> White-label domain &amp; custom branding</li>
                <li><i class="las la-check-circle"></i> Dedicated Account Success Manager</li>
                <li><i class="las la-check-circle"></i> Custom API integration support</li>
                <li><i class="las la-check-circle"></i> Exclusive territorial distribution rights</li>
            </ul>
            <a href="{{ route('contact') }}" class="h-auth-btn" style="text-align: center; margin-top: auto; padding: 12px;">Contact Enterprise Team</a>
        </div>
    </div>
</section>

<!-- SECTION 3: WHITE-LABEL & API CAPABILITIES -->
<section style="padding: 100px 0; background: var(--bg-muted); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="partner-grid-2">
        <div>
            <div class="partner-eyebrow" style="margin-bottom: 16px;">Technology Advantage</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">White-Label Ready &amp; Open Hardware Ecosystem</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                As a certified PixelGo partner, you aren't just selling software—you are offering a turn-key enterprise operating system. Our architecture allows seamless co-branding, custom domain mapping, and instant integration with POS printers, cash drawers, and payment gateways.
            </p>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 14px;">
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Custom client billing &amp; automated subscription renewals
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Zero maintenance headaches—we manage all cloud infrastructure
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Partner enablement portal with live training videos
                </li>
            </ul>
        </div>
        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-xl);">
            <h4 style="font-family: var(--font-display); font-size: 1.5rem; color: #fff; margin-bottom: 20px;">What We Provide You</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px solid rgba(255,255,255,0.06);">
                    <i class="las la-file-contract" style="font-size: 2rem; color: var(--gold); margin-bottom: 10px;"></i>
                    <div style="color: #fff; font-weight: 700; margin-bottom: 4px;">Sales Collateral</div>
                    <div style="font-size: 0.82rem; color: var(--text-muted);">Proposals, ROI calculators &amp; case studies</div>
                </div>
                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px solid rgba(255,255,255,0.06);">
                    <i class="las la-headset" style="font-size: 2rem; color: var(--gold); margin-bottom: 10px;"></i>
                    <div style="color: #fff; font-weight: 700; margin-bottom: 4px;">Tier-2 Engineering</div>
                    <div style="font-size: 0.82rem; color: var(--text-muted);">Direct escalation to our core architects</div>
                </div>
                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px solid rgba(255,255,255,0.06); grid-column: span 2;">
                    <i class="las la-chart-line" style="font-size: 2rem; color: var(--gold); margin-bottom: 10px;"></i>
                    <div style="color: #fff; font-weight: 700; margin-bottom: 4px;">Automated Ledger &amp; Wallet</div>
                    <div style="font-size: 0.82rem; color: var(--text-muted);">Live real-time visibility into every client payment, renewal, and commission credit</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 4: ONBOARDING ROADMAP -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="partner-eyebrow">Onboarding Journey</div>
        <h2 class="section-title">Get Started In 3 Simple Steps</h2>
        <p class="section-sub">We have streamlined our partner registration process so you can start pitching and closing within 24 hours.</p>
    </div>
    <div class="partner-grid-3">
        <div class="tier-card" style="padding: 36px 28px;">
            <div style="width: 48px; height: 48px; border-radius: 14px; background: rgba(201,168,76,0.15); color: var(--gold); font-family: var(--font-display); font-size: 1.4rem; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">01</div>
            <h4 style="font-family: var(--font-display); font-size: 1.35rem; color: #fff; margin-bottom: 12px;">Submit Partner Application</h4>
            <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6;">Fill out our short online application outlining your target hospitality markets, existing client network, and business focus.</p>
        </div>
        <div class="tier-card" style="padding: 36px 28px;">
            <div style="width: 48px; height: 48px; border-radius: 14px; background: rgba(201,168,76,0.15); color: var(--gold); font-family: var(--font-display); font-size: 1.4rem; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">02</div>
            <h4 style="font-family: var(--font-display); font-size: 1.35rem; color: #fff; margin-bottom: 12px;">Portal Access &amp; Training</h4>
            <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6;">Once approved, gain immediate access to your dedicated Reseller Portal (`/reseller`), demo sandbox accounts, and sales pitch decks.</p>
        </div>
        <div class="tier-card" style="padding: 36px 28px;">
            <div style="width: 48px; height: 48px; border-radius: 14px; background: rgba(201,168,76,0.15); color: var(--gold); font-family: var(--font-display); font-size: 1.4rem; font-weight: 700; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">03</div>
            <h4 style="font-family: var(--font-display); font-size: 1.35rem; color: #fff; margin-bottom: 12px;">Onboard Clients &amp; Earn</h4>
            <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6;">Register your client leads directly inside your portal, activate their licenses, and watch recurring monthly commissions accumulate automatically.</p>
        </div>
    </div>
</section>

<!-- SECTION 5: RESELLER PORTAL PREVIEW -->
<section style="padding: 100px 0; background: var(--bg-surface); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="partner-grid-2">
        <div style="border-radius: 24px; overflow: hidden; border: 1px solid rgba(201, 168, 76, 0.25); box-shadow: 0 25px 50px rgba(0,0,0,0.6); background: linear-gradient(135deg, #161B24, #0A0D14); padding: 50px 40px;">
            <div style="font-family: var(--font-display); font-size: 1.6rem; color: #fff; margin-bottom: 24px;"><i class="las la-tachometer-alt" style="color: var(--gold);"></i> Dedicated Reseller Command Center</div>
            <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.7; margin-bottom: 24px;">
                Never guess where your commissions stand. Our real-time partner portal provides crystal-clear analytics into every lead status, trial conversion, client subscription renewal, and monthly payout ledger.
            </p>
            <div style="display: flex; gap: 20px; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 24px;">
                <div>
                    <div style="font-family: var(--font-display); font-size: 1.6rem; color: var(--gold);">Instant</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Lead Registration Protection</div>
                </div>
                <div>
                    <div style="font-family: var(--font-display); font-size: 1.6rem; color: var(--gold);">100%</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Automated Payout Tracking</div>
                </div>
            </div>
        </div>
        <div>
            <div class="partner-eyebrow" style="margin-bottom: 16px;">Unrivaled Support</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">We Help You Close Complex Enterprise Deals</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                When you pitch a 200-room resort or a 15-outlet restaurant chain, our senior solution architects will join your discovery calls, build custom demo environments, and assist with technical migration planning—ensuring you win the deal every time.
            </p>
            <a href="{{ route('reseller.register') }}" class="h-auth-btn primary" style="padding: 14px 32px; font-size: 0.9rem; display: inline-block; margin-top: 10px;">Apply To Become a Reseller</a>
        </div>
    </div>
</section>

<!-- SECTION 6: HIGH-IMPACT PARTNER CTA -->
<section class="gsap-reveal" style="padding: 0 20px;">
    <div class="partner-cta-box">
        <div class="partner-eyebrow" style="background: rgba(0,0,0,0.5);">Start Your Partnership</div>
        <h2 class="section-title" style="margin-bottom: 20px;">Join The PixelGo Global Partner Network Today</h2>
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 680px; margin: 0 auto 36px;">
            Take advantage of high-growth recurring revenue in the hospitality tech sector. Application takes less than 3 minutes with no setup fees or obligations.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('reseller.register') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem;">Register As Certified Reseller</a>
            <a href="{{ route('contact') }}" class="h-auth-btn" style="padding: 16px 36px; font-size: 0.95rem;">Schedule Partner Discovery Call</a>
        </div>
    </div>
</section>
@endsection
