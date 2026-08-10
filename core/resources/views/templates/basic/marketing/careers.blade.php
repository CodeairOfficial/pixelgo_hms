@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .careers-hero {
        padding: 140px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(76, 111, 255, 0.12), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .careers-eyebrow {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(76, 111, 255, 0.1);
        border: 1px solid rgba(76, 111, 255, 0.35);
        color: #6c8aff;
        font-family: var(--font-body);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 24px;
    }
    .careers-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 950px;
        margin: 0 auto 24px;
    }
    .careers-title span {
        background: linear-gradient(135deg, #6c8aff, var(--gold), #FFE599);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .careers-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        color: var(--text-secondary);
        max-width: 780px;
        margin: 0 auto 45px;
        line-height: 1.7;
    }
    .careers-grid-3 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 28px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .careers-grid-4 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 24px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .careers-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: center;
    }
    .careers-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 38px 30px;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .careers-card:hover {
        transform: translateY(-6px);
        border-color: rgba(76, 111, 255, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 25px rgba(76, 111, 255, 0.12);
    }
    .careers-card-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(76, 111, 255, 0.12);
        border: 1px solid rgba(76, 111, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: #6c8aff;
        margin-bottom: 22px;
    }
    .careers-card-title {
        font-family: var(--font-display);
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }
    .careers-card-desc {
        font-family: var(--font-body);
        font-size: 0.95rem;
        color: var(--text-secondary);
        line-height: 1.65;
    }
    .role-card {
        background: var(--bg-surface-solid);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        transition: border-color 0.3s, transform 0.3s;
    }
    .role-card:hover {
        border-color: var(--gold);
        transform: translateX(6px);
    }
    .role-title {
        font-family: var(--font-display);
        font-size: 1.35rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 6px;
    }
    .role-meta {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: flex;
        gap: 16px;
        align-items: center;
    }
    .role-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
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
    .careers-cta-box {
        background: linear-gradient(135deg, rgba(76, 111, 255, 0.15), rgba(15, 17, 24, 0.95));
        border: 1px solid rgba(76, 111, 255, 0.35);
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
        .careers-grid-4, .careers-grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 860px) {
        .careers-grid-4, .careers-grid-3, .careers-grid-2 { grid-template-columns: 1fr !important; width: 100% !important; gap: 20px; }
        .careers-hero { padding: 110px 20px 60px; }
        .careers-cta-box { padding: 45px 24px; margin: 60px 20px 80px; }
        .role-card { flex-direction: column; align-items: flex-start; }
    }
</style>

<!-- SECTION 1: CAREERS HERO -->
<section class="careers-hero gsap-reveal">
    <div class="careers-eyebrow">Join Our Engineering &amp; Product Team</div>
    <h1 class="careers-title">Build The Autonomous Operating System <span>For Global Hospitality</span></h1>
    <p class="careers-sub">
        We are a team of distributed builders, designers, and hospitality obsessives solving complex real-time distributed systems problems. If you thrive on autonomy, high engineering standards, and tangible industry impact, you belong here.
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="#open-roles" class="h-auth-btn primary" style="padding: 14px 32px; font-size: 0.9rem; background: linear-gradient(135deg, #6c8aff, #4c6fff); box-shadow: 0 4px 20px rgba(76,111,255,0.28); color: #fff;">Explore Open Roles</a>
        <a href="{{ route('contact') }}" class="h-auth-btn" style="padding: 14px 32px; font-size: 0.9rem;">Meet Our Founders</a>
    </div>
</section>

<!-- SECTION 2: WHY WORK AT PIXELGO -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="careers-eyebrow">Our Philosophy</div>
        <h2 class="section-title">Why Builders Choose PixelGo</h2>
        <p class="section-sub">We treat engineering as a craft and reward high-impact execution with true ownership and uninhibited growth.</p>
    </div>
    <div class="careers-grid-3">
        <div class="careers-card">
            <div class="careers-card-icon"><i class="las la-laptop-code"></i></div>
            <h3 class="careers-card-title">High-Agency Culture</h3>
            <p class="careers-card-desc">No bureaucracy, unnecessary meetings, or micro-management. You own your feature architecture from initial schema design right through to production deployment.</p>
        </div>
        <div class="careers-card">
            <div class="careers-card-icon"><i class="las la-globe"></i></div>
            <h3 class="careers-card-title">Remote-First Flexibility</h3>
            <p class="careers-card-desc">Work from anywhere in the world. We collaborate asynchronously across timezones, measured entirely on output, code clarity, and system stability.</p>
        </div>
        <div class="careers-card">
            <div class="careers-card-icon"><i class="las la-chart-pie"></i></div>
            <h3 class="careers-card-title">Direct Revenue Share &amp; Equity</h3>
            <p class="careers-card-desc">We believe core contributors should participate directly in the company's financial upside through competitive compensation and long-term equity upside.</p>
        </div>
    </div>
</section>

<!-- SECTION 3: ENGINEERING VALUES -->
<section style="padding: 100px 0; background: var(--bg-muted); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="careers-grid-2">
        <div>
            <div class="careers-eyebrow" style="margin-bottom: 16px;">What We Value</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">Substance Over Hype, Precision Over Hacks</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                Hospitality operating systems cannot afford downtime on a Friday night during peak dinner service. That means our engineering philosophy prioritizes rock-solid data integrity, zero-latency local caching, and clean, legible codebases over fleeting industry buzzwords.
            </p>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 14px;">
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: #6c8aff; font-size: 1.4rem;"></i> We write clean, self-documenting code with rigorous test coverage
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: #6c8aff; font-size: 1.4rem;"></i> We optimize queries and frontend payloads to load instantly on any hardware
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: #6c8aff; font-size: 1.4rem;"></i> We listen directly to restaurant managers and hotel clerks to guide UX decisions
                </li>
            </ul>
        </div>
        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-xl);">
            <h4 style="font-family: var(--font-display); font-size: 1.5rem; color: #fff; margin-bottom: 24px;">Our Tech Stack &amp; Tools</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px solid rgba(255,255,255,0.06);">
                    <div style="color: var(--gold); font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">Backend Core</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Laravel, PHP 8.3, MySQL, Redis, WebSockets, REST APIs</div>
                </div>
                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px solid rgba(255,255,255,0.06);">
                    <div style="color: var(--gold); font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">Frontend &amp; UI</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Vue/Blade, GSAP, Modern CSS Grid, Offline Service Workers</div>
                </div>
                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px solid rgba(255,255,255,0.06);">
                    <div style="color: var(--gold); font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">Mobile App</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">Flutter / Native Android &amp; iOS Pocket POS Terminals</div>
                </div>
                <div style="padding: 20px; background: rgba(255,255,255,0.03); border-radius: 14px; border: 1px solid rgba(255,255,255,0.06);">
                    <div style="color: var(--gold); font-weight: 700; font-size: 1.1rem; margin-bottom: 6px;">DevOps &amp; Cloud</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted);">AWS, Docker, CI/CD Pipelines, Automated Failover Clusters</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 4: HIRING WORKFLOW -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="careers-eyebrow">The Process</div>
        <h2 class="section-title">Transparent 4-Step Onboarding</h2>
        <p class="section-sub">We respect your time. Our interview process is fast, realistic, and focused entirely on practical technical capability.</p>
    </div>
    <div class="careers-grid-4">
        <div class="careers-card" style="text-align: center;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: #6c8aff; color: #fff; font-weight: 700; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">01</div>
            <h4 class="careers-card-title">Application &amp; Code Review</h4>
            <p class="careers-card-desc">Send us your GitHub, portfolio, or past projects. We evaluate real code and architecture decisions over formatted CVs.</p>
        </div>
        <div class="careers-card" style="text-align: center;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: #6c8aff; color: #fff; font-weight: 700; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">02</div>
            <h4 class="careers-card-title">Technical Deep-Dive</h4>
            <p class="careers-card-desc">A 45-minute conversation with our Lead Architect discussing system scaling, database locking, and real-time synchronization.</p>
        </div>
        <div class="careers-card" style="text-align: center;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: #6c8aff; color: #fff; font-weight: 700; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">03</div>
            <h4 class="careers-card-title">Practical Challenge</h4>
            <p class="careers-card-desc">A concise, paid take-home challenge or pair-programming exercise focused on a real hospitality POS concurrency problem.</p>
        </div>
        <div class="careers-card" style="text-align: center;">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: #6c8aff; color: #fff; font-weight: 700; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">04</div>
            <h4 class="careers-card-title">Offer &amp; Onboarding</h4>
            <p class="careers-card-desc">We make fast decisions within 48 hours of completing your challenge, aligning on compensation, equity, and immediate start dates.</p>
        </div>
    </div>
</section>

<!-- SECTION 5: OPEN ROLES -->
<section id="open-roles" style="padding: 100px 0; background: var(--bg-surface); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="careers-eyebrow">Current Opportunities</div>
        <h2 class="section-title">Open Positions at PixelGo</h2>
        <p class="section-sub">Help us engineer the next generation of hospitality enterprise infrastructure.</p>
    </div>
    <div style="max-width: 1000px; margin: 0 auto; padding: 0 20px; display: flex; flex-direction: column; gap: 16px;">
        <div class="role-card">
            <div>
                <h3 class="role-title">Senior Backend Engineer (Laravel / Real-Time Systems)</h3>
                <div class="role-meta">
                    <span><i class="las la-map-marker"></i> Remote / Global</span>
                    <span><i class="las la-clock"></i> Full-Time</span>
                    <span><i class="las la-coins"></i> High Equity &amp; Competitive Salary</span>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 10px 24px; font-size: 0.82rem; flex-shrink: 0;">Apply Now &rarr;</a>
        </div>
        <div class="role-card">
            <div>
                <h3 class="role-title">Frontend &amp; UI/UX Systems Engineer (Modern CSS / GSAP)</h3>
                <div class="role-meta">
                    <span><i class="las la-map-marker"></i> Remote / Global</span>
                    <span><i class="las la-clock"></i> Full-Time</span>
                    <span><i class="las la-coins"></i> High Equity &amp; Competitive Salary</span>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 10px 24px; font-size: 0.82rem; flex-shrink: 0;">Apply Now &rarr;</a>
        </div>
        <div class="role-card">
            <div>
                <h3 class="role-title">Mobile Architect (Flutter / Android POS Terminal Hardware)</h3>
                <div class="role-meta">
                    <span><i class="las la-map-marker"></i> Remote / Global</span>
                    <span><i class="las la-clock"></i> Full-Time</span>
                    <span><i class="las la-coins"></i> High Equity &amp; Competitive Salary</span>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 10px 24px; font-size: 0.82rem; flex-shrink: 0;">Apply Now &rarr;</a>
        </div>
        <div class="role-card">
            <div>
                <h3 class="role-title">Enterprise Hospitality Solution Architect &amp; Onboarding Lead</h3>
                <div class="role-meta">
                    <span><i class="las la-map-marker"></i> APAC / MENA / Hybrid</span>
                    <span><i class="las la-clock"></i> Full-Time</span>
                    <span><i class="las la-coins"></i> Revenue Share &amp; Commission</span>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 10px 24px; font-size: 0.82rem; flex-shrink: 0;">Apply Now &rarr;</a>
        </div>
    </div>
</section>

<!-- SECTION 6: GENERAL APPLICATION CTA -->
<section class="gsap-reveal" style="padding: 0 20px;">
    <div class="careers-cta-box">
        <div class="careers-eyebrow" style="background: rgba(0,0,0,0.5);">Don't See Your Specific Role?</div>
        <h2 class="section-title" style="margin-bottom: 20px;">We Always Make Room For Exceptional Talent</h2>
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 680px; margin: 0 auto 36px;">
            If you are a prolific builder or hospitality innovator who feels strongly aligned with our engineering standards, send us a direct message outlining what you can build.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem; background: linear-gradient(135deg, #6c8aff, #4c6fff); box-shadow: 0 4px 20px rgba(76,111,255,0.28); color: #fff;">Submit General Application</a>
        </div>
    </div>
</section>
@endsection
