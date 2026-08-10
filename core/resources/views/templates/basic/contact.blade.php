@php
    $contactUs = getContent('contact_us.content', true);
@endphp

@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    /* LOCAL CONTACT PAGE STYLES */
    .contact-hero {
        padding: 150px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(201, 168, 76, 0.15), transparent 65%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .contact-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
        background-size: 50px 50px;
        mask-image: radial-gradient(circle at center, black 40%, transparent 80%);
        pointer-events: none;
    }
    .c-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 18px;
        background: rgba(201, 168, 76, 0.1);
        border: 1px solid rgba(201, 168, 76, 0.35);
        color: var(--gold);
        font-family: var(--font-body);
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        border-radius: 50px;
        margin-bottom: 24px;
        box-shadow: 0 0 25px rgba(201, 168, 76, 0.15);
    }
    .c-hero-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: #fff;
        line-height: 1.12;
        max-width: 960px;
        margin: 0 auto 24px;
    }
    .c-hero-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 1.8vw, 1.25rem);
        color: var(--text-secondary);
        max-width: 720px;
        margin: 0 auto 40px;
        line-height: 1.7;
    }

    /* CHANNELS GRID */
    .c-grid-3 {
        max-width: 1320px;
        margin: -40px auto 80px;
        padding: 0 20px;
        position: relative;
        z-index: 5;
    }
    .c-channel-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 36px 30px;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        display: flex;
        flex-direction: column;
        height: 100%;
        box-shadow: var(--shadow-xl);
    }
    .c-channel-card:hover {
        transform: translateY(-6px);
        border-color: var(--gold);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5), 0 0 30px rgba(201, 168, 76, 0.12);
    }
    .c-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: rgba(201, 168, 76, 0.1);
        border: 1px solid rgba(201, 168, 76, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: var(--gold);
        margin-bottom: 24px;
    }

    /* MAIN FORM & INFO SECTION */
    .c-main-section {
        max-width: 1320px;
        margin: 0 auto 100px;
        padding: 0 20px;
    }
    .c-main-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 40px;
        align-items: start;
    }
    .c-info-box {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 28px;
        padding: 44px 40px;
        box-shadow: var(--shadow-xl);
    }
    .c-form-box {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 28px;
        padding: 48px;
        box-shadow: var(--shadow-xl);
        position: relative;
    }
    .c-input-group {
        margin-bottom: 20px;
    }
    .c-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 8px;
    }
    .c-input, .c-textarea {
        width: 100%;
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        color: #fff;
        font-family: var(--font-body);
        font-size: 0.98rem;
        transition: all 0.3s ease;
        outline: none;
    }
    .c-input:focus, .c-textarea:focus {
        border-color: var(--gold);
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.12);
    }

    /* DEPARTMENTS DIRECTORY */
    .c-dept-grid {
        gap: 20px;
        max-width: 1320px;
        margin: 0 auto 100px;
        padding: 0 20px;
    }
    .c-dept-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 26px 22px;
        transition: all 0.3s ease;
    }
    .c-dept-card:hover {
        background: rgba(201, 168, 76, 0.05);
        border-color: rgba(201, 168, 76, 0.3);
    }

    /* SLA & STATUS BAR */
    .c-sla-banner {
        max-width: 1320px;
        margin: 0 auto 100px;
        padding: 0 20px;
    }
    .c-sla-card {
        background: linear-gradient(135deg, rgba(201, 168, 76, 0.1), rgba(0, 212, 168, 0.05));
        border: 1px solid rgba(201, 168, 76, 0.3);
        border-radius: 26px;
        padding: 40px 48px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 30px;
    }

    /* FAQ ACCORDION */
    .c-faq-section {
        max-width: 960px;
        margin: 0 auto 110px;
        padding: 0 20px;
    }
    .c-faq-item {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 18px;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .c-faq-item.active { border-color: rgba(201, 168, 76, 0.45); box-shadow: 0 6px 20px rgba(201,168,76,0.08); }
    .c-faq-item:hover { border-color: rgba(201, 168, 76, 0.35); }
    .c-faq-header {
        padding: 22px 26px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-family: var(--font-display);
        font-size: 1.15rem;
        font-weight: 600;
        color: #fff;
        user-select: none;
        -webkit-user-select: none;
    }
    .c-faq-header .faq-icon {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: rgba(201,168,76,0.1);
        border: 1px solid rgba(201,168,76,0.25);
        display: flex; align-items: center; justify-content: center;
        color: var(--gold); font-size: 1rem;
        flex-shrink: 0;
        transition: transform 0.35s cubic-bezier(0.4,0,0.2,1), background 0.3s;
    }
    .c-faq-item.active .c-faq-header .faq-icon {
        transform: rotate(45deg);
        background: rgba(201,168,76,0.2);
    }
    .c-faq-body {
        max-height: 0;
        overflow: hidden;
        padding: 0 26px;
        color: var(--text-secondary);
        line-height: 1.7;
        font-size: 0.98rem;
        transition: max-height 0.4s cubic-bezier(0.4,0,0.2,1), padding 0.35s ease;
    }
    .c-faq-item.active .c-faq-body {
        max-height: 400px;
        padding: 0 26px 24px;
    }

    /* RESPONSIVE BREAKPOINTS */
    @media (max-width: 991px) {
        .c-main-grid { grid-template-columns: 1fr; }
        .c-form-box { padding: 34px 24px; }
        .c-info-box { padding: 34px 24px; }
    }
    @media (max-width: 767px) {
        .c-sla-card { padding: 30px 22px; }
    }
</style>

<!-- 1. HERO SECTION -->
<section class="contact-hero gsap-reveal">
    <div class="c-badge"><i class="las la-headset"></i> Global Command Center &amp; Support</div>
    <h1 class="c-hero-title">Architecting Your <span class="gradient-text">Hospitality Infrastructure</span></h1>
    <p class="c-hero-sub">
        Whether deploying a 300-key luxury resort, a high-velocity 50-table restaurant POS, or migrating legacy PMS server data, our enterprise architects are ready.
    </p>
</section>

<!-- 2. DIRECT INQUIRY CHANNELS GRID -->
<section class="c-grid-3 gsap-reveal">
    <!-- Channel 1 -->
    <div class="c-channel-card">
        <div class="c-icon-box"><i class="las la-briefcase"></i></div>
        <h3 style="font-family: var(--font-display); font-size: 1.4rem; color: #fff; margin-bottom: 10px;">Enterprise &amp; Multi-Outlet Sales</h3>
        <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; margin-bottom: 24px; flex-grow: 1;">
            Request a bespoke hardware quote, custom KDS kitchen display integration, or multi-property volume pricing structure tailored to your hotel chain.
        </p>
        <a href="#contact-form" class="h-auth-btn primary" style="text-align: center; justify-content: center; width: 100%;">Connect With Sales &rarr;</a>
    </div>

    <!-- Channel 2 -->
    <div class="c-channel-card">
        <div class="c-icon-box" style="background: rgba(0, 212, 168, 0.1); border-color: rgba(0, 212, 168, 0.25); color: #00d4a8;"><i class="las la-tools"></i></div>
        <h3 style="font-family: var(--font-display); font-size: 1.4rem; color: #fff; margin-bottom: 10px;">24/7 Technical Operations Hub</h3>
        <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; margin-bottom: 24px; flex-grow: 1;">
            Experiencing printer routing issues, OTA channel sync lags, or require urgent overnight system configuration assistance? Our engineers monitor ticket queues around the clock.
        </p>
        <a href="{{ route('ticket.open') }}" class="h-auth-btn" style="text-align: center; justify-content: center; width: 100%; border-color: rgba(0, 212, 168, 0.4); color: #00d4a8;">Open Priority Ticket</a>
    </div>

    <!-- Channel 3 -->
    <div class="c-channel-card">
        <div class="c-icon-box" style="background: rgba(108, 138, 255, 0.1); border-color: rgba(108, 138, 255, 0.25); color: #6c8aff;"><i class="las la-handshake"></i></div>
        <h3 style="font-family: var(--font-display); font-size: 1.4rem; color: #fff; margin-bottom: 10px;">Partner &amp; Reseller Network</h3>
        <p style="color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; margin-bottom: 24px; flex-grow: 1;">
            Join our global reseller ecosystem or integrate your third-party payment gateway, door lock hardware, or accounting platform directly into the PixelGo API.
        </p>
        <a href="{{ route('policy.pages', 'partner-program') }}" class="h-auth-btn" style="text-align: center; justify-content: center; width: 100%; border-color: rgba(108, 138, 255, 0.4); color: #6c8aff;">Explore Partner Charter</a>
    </div>
</section>

<!-- 3. MAIN FORM & REGIONAL HQ SECTION -->
<section class="c-main-section gsap-reveal" id="contact-form">
    <div class="c-main-grid">
        <!-- Contact Information & Regional HQ -->
        <div class="c-info-box">
            <h3 style="font-family: var(--font-display); font-size: 1.8rem; color: #fff; margin-bottom: 14px;">Global Headquarters</h3>
            <p style="color: var(--text-secondary); line-height: 1.7; font-size: 0.98rem; margin-bottom: 32px;">
                Our core engineering, customer success, and product design architectures operate out of secure regional facilities designed for 99.99% infrastructure availability.
            </p>

            <div style="display: flex; flex-direction: column; gap: 24px;">
                <!-- Location -->
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(201,168,76,0.1); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:1.4rem; flex-shrink: 0;"><i class="las la-map-marker-alt"></i></div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.12em; font-weight: 600;">Corporate Office</div>
                        <div style="font-size: 1.05rem; color: #fff; font-weight: 600; margin-top: 4px;">{{ __(@$contactUs->data_values->address) ?: 'Suite 402, Technology Tower, Dubai Silicon Oasis, UAE' }}</div>
                    </div>
                </div>

                <!-- Phone -->
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(201,168,76,0.1); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:1.4rem; flex-shrink: 0;"><i class="las la-phone-volume"></i></div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.12em; font-weight: 600;">Direct Hotline</div>
                        <div style="font-size: 1.05rem; color: #fff; font-weight: 600; margin-top: 4px;">
                            <a href="tel:{{ @$contactUs->data_values->phone }}" style="color: var(--gold); text-decoration: none;">{{ @$contactUs->data_values->phone ?: '+971 (4) 892-4400' }}</a>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div style="display: flex; gap: 16px; align-items: flex-start;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(201,168,76,0.1); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:1.4rem; flex-shrink: 0;"><i class="las la-envelope"></i></div>
                    <div>
                        <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.12em; font-weight: 600;">Electronic Dispatch</div>
                        <div style="font-size: 1.05rem; color: #fff; font-weight: 600; margin-top: 4px;">
                            <a href="mailto:hello@pixelgo.live" style="color: var(--gold); text-decoration: none;">hello@pixelgo.live</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Operating Hours Box -->
            <div style="margin-top: 36px; padding: 22px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 0.9rem; color: #fff; font-weight: 600;">System Support Desk</span>
                    <span style="font-size: 0.78rem; padding: 3px 10px; background: rgba(0,212,168,0.15); color: #00d4a8; border-radius: 20px; font-weight: 600;">24/7/365 ONLINE</span>
                </div>
                <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0; line-height: 1.5;">
                    Critical Severity 1 outages and live front-desk POS operational emergencies receive immediate escalation within &lt; 15 minutes globally.
                </p>
            </div>
        </div>

        <!-- Interactive Inquiry Form -->
        <div class="c-form-box">
            <h2 style="font-family: var(--font-display); font-size: 1.9rem; color: #fff; margin-bottom: 8px;">{{ __(@$contactUs->data_values->form_title) ?: 'Initiate Architectural Inquiry' }}</h2>
            <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 30px;">
                {{ __(@$contactUs->data_values->form_subtitle) ?: 'Tell us about your property scale, module requirements, and target deployment date.' }}
            </p>

            <form method="post" action="{{ route('contact') }}" class="verify-gcaptcha disableSubmission">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="c-input-group">
                        <label class="c-label">Your Full Name</label>
                        <input type="text" name="name" class="c-input" required placeholder="e.g. Jonathan Sterling" value="{{ old('name', @$user->fullname) }}">
                    </div>
                    <div class="c-input-group">
                        <label class="c-label">Business / Work Email</label>
                        <input type="email" name="email" class="c-input" required placeholder="name@luxuryresort.com" value="{{ old('email', @$user->email) }}">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="c-input-group">
                        <label class="c-label">Property Type</label>
                        <select name="subject" class="c-input" required style="cursor: pointer;">
                            <option value="Hotel PMS Deployment" style="background: var(--bg-surface);">Hotel / Resort Management System</option>
                            <option value="Restaurant POS & KDS" style="background: var(--bg-surface);">Restaurant POS &amp; Kitchen KDS</option>
                            <option value="Bar & Brewery System" style="background: var(--bg-surface);">Bar &amp; Lounge Liquor Management</option>
                            <option value="Banquet & Event Booking" style="background: var(--bg-surface);">Banquet &amp; Event Hall Booking</option>
                            <option value="Multi-Outlet Chain Rollout" style="background: var(--bg-surface);">Multi-Outlet Enterprise Rollout</option>
                        </select>
                    </div>
                    <div class="c-input-group">
                        <label class="c-label">Estimated Outlets / Rooms</label>
                        <input type="text" name="outlets" class="c-input" placeholder="e.g. 120 Rooms / 3 Kitchens">
                    </div>
                </div>

                <div class="c-input-group">
                    <label class="c-label">Detailed Requirements &amp; Current Setup</label>
                    <textarea name="message" rows="5" class="c-textarea" required placeholder="Please outline any existing legacy systems (e.g. Oracle, IDS, POS) you wish to migrate from...">{{ old('message') }}</textarea>
                </div>

                <div class="c-input-group">
                    <x-captcha />
                </div>

                <div style="margin-top: 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                    <button type="submit" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 1rem;">
                        <i class="las la-paper-plane"></i> Transmit Inquiry to Architects
                    </button>
                    <a href="{{ route('vendor.request') }}" style="color: var(--gold); font-size: 0.9rem; font-weight: 600; text-decoration: none;">
                        Direct Vendor Onboarding &rarr;
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- 4. DEPARTMENT DIRECTORY -->
<section class="gsap-reveal" style="max-width: 1320px; margin: 0 auto 90px; padding: 0 20px;">
    <div style="text-align: center; margin-bottom: 40px;">
        <h3 style="font-family: var(--font-display); font-size: 1.8rem; color: #fff;">Dedicated Specialized Hubs</h3>
        <p style="color: var(--text-secondary); font-size: 0.98rem; margin-top: 6px;">Direct channels to specific operational units within the PixelGo ecosystem.</p>
    </div>

    <div class="c-dept-grid">
        <div class="c-dept-card">
            <div style="color: var(--gold); font-size: 1.5rem; margin-bottom: 12px;"><i class="las la-file-invoice-dollar"></i></div>
            <h4 style="font-family: var(--font-display); font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Billing &amp; Subscriptions</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">For invoice inquiries, GST/VAT receipts, and recurring payment method updates.</p>
            <a href="mailto:billing@pixelgo.live" style="color: var(--gold); font-size: 0.85rem; font-weight: 600; text-decoration: none;">billing@pixelgo.live &rarr;</a>
        </div>

        <div class="c-dept-card">
            <div style="color: #00d4a8; font-size: 1.5rem; margin-bottom: 12px;"><i class="las la-code"></i></div>
            <h4 style="font-family: var(--font-display); font-size: 1.15rem; color: #fff; margin-bottom: 6px;">API &amp; Channel Sync</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">For webhook documentation, OTA channel manager mapping, and custom webhook feeds.</p>
            <a href="mailto:api-dev@pixelgo.live" style="color: #00d4a8; font-size: 0.85rem; font-weight: 600; text-decoration: none;">api-dev@pixelgo.live &rarr;</a>
        </div>

        <div class="c-dept-card">
            <div style="color: #6c8aff; font-size: 1.5rem; margin-bottom: 12px;"><i class="las la-microchip"></i></div>
            <h4 style="font-family: var(--font-display); font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Hardware &amp; POS Printers</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">For thermal printer IP configurations, cash drawer RJ11 drivers, and QR stand dispatch.</p>
            <a href="mailto:hardware@pixelgo.live" style="color: #6c8aff; font-size: 0.85rem; font-weight: 600; text-decoration: none;">hardware@pixelgo.live &rarr;</a>
        </div>

        <div class="c-dept-card">
            <div style="color: #ff9f43; font-size: 1.5rem; margin-bottom: 12px;"><i class="las la-shield-alt"></i></div>
            <h4 style="font-family: var(--font-display); font-size: 1.15rem; color: #fff; margin-bottom: 6px;">Security &amp; Data Governance</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">For DPAs, ISO penetration testing summaries, and vendor data purge requests.</p>
            <a href="mailto:compliance@pixelgo.live" style="color: #ff9f43; font-size: 0.85rem; font-weight: 600; text-decoration: none;">compliance@pixelgo.live &rarr;</a>
        </div>
    </div>
</section>

<!-- 5. SLA ASSURANCE BANNER -->
<section class="c-sla-banner gsap-reveal">
    <div class="c-sla-card">
        <div style="max-width: 620px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; padding: 4px 14px; background: rgba(0, 212, 168, 0.15); color: #00d4a8; border-radius: 20px; font-size: 0.78rem; font-weight: 700; margin-bottom: 14px;">
                <i class="las la-check-double"></i> ENTERPRISE SLA ASSURANCE
            </div>
            <h3 style="font-family: var(--font-display); font-size: 1.9rem; color: #fff; margin-bottom: 12px;">Guaranteed &lt; 14 Minute Initial Response Time</h3>
            <p style="color: var(--text-secondary); font-size: 0.98rem; line-height: 1.6; margin: 0;">
                All vendor subscriptions include continuous uptime monitoring and guaranteed response windows. If your property experiences any critical POS check-in disruption, our engineers intervene immediately.
            </p>
        </div>

        <div style="display: flex; gap: 24px; flex-wrap: wrap;">
            <div style="background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.08); padding: 20px 24px; border-radius: 18px; text-align: center; min-width: 140px;">
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--gold);">99.98%</div>
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; margin-top: 4px;">Uptime SLA</div>
            </div>
            <div style="background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.08); padding: 20px 24px; border-radius: 18px; text-align: center; min-width: 140px;">
                <div style="font-size: 1.8rem; font-weight: 800; color: #00d4a8;">&lt; 14m</div>
                <div style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; margin-top: 4px;">Avg Response</div>
            </div>
        </div>
    </div>
</section>

<!-- 6. FREQUENTLY ASKED INQUIRY QUESTIONS -->
<section class="c-faq-section gsap-reveal">
    <div style="text-align: center; margin-bottom: 40px;">
        <h3 style="font-family: var(--font-display); font-size: 2rem; color: #fff;">Inquiry &amp; Onboarding FAQ</h3>
        <p style="color: var(--text-secondary); font-size: 1rem; margin-top: 6px;">Everything you need to know before connecting with our deployment architects.</p>
    </div>

    <div class="c-faq-item">
        <div class="c-faq-header" onclick="toggleFaq(this)">
            <span>How quickly can we transition from our existing legacy hotel PMS or POS?</span>
            <span class="faq-icon"><i class="las la-plus"></i></span>
        </div>
        <div class="c-faq-body">
            Our data engineering team provides automated migration scripts for most standard hospitality systems (including Oracle Hospitality, IDS Next, and ShawMan). Room inventories, active guest ledgers, and table floor layouts are typically migrated and verified within 48 to 72 hours without any operational downtime.
        </div>
    </div>

    <div class="c-faq-item">
        <div class="c-faq-header" onclick="toggleFaq(this)">
            <span>Does PixelGo provide physical POS touch terminals and kitchen thermal printers?</span>
            <span class="faq-icon"><i class="las la-plus"></i></span>
        </div>
        <div class="c-faq-body">
            While PixelGo is primarily cloud software that operates on any commercial iPad, Android tablet, or Windows touch screen, our hardware dispatch team can supply pre-configured industrial touch POS units, IP kitchen thermal printers, and QR table acrylic stands across major metropolitan zones.
        </div>
    </div>

    <div class="c-faq-item">
        <div class="c-faq-header" onclick="toggleFaq(this)">
            <span>Can we request on-site staff training during our opening week?</span>
            <span class="faq-icon"><i class="las la-plus"></i></span>
        </div>
        <div class="c-faq-body">
            Yes. For multi-outlet enterprise deployments (50+ rooms or 3+ restaurant branches), we assign a dedicated Customer Success Specialist to conduct on-site staff workshops for front-desk receptionists, service captains, and executive chefs during your initial go-live window.
        </div>
    </div>

    <div class="c-faq-item">
        <div class="c-faq-header" onclick="toggleFaq(this)">
            <span>What happens if our internet connection drops during peak dinner rush?</span>
            <span class="faq-icon"><i class="las la-plus"></i></span>
        </div>
        <div class="c-faq-body">
            Our Android and iOS Pocket POS apps feature offline SQLite database caching. Service staff can continue punching table orders and printing kitchen tickets locally over your internal WiFi router. Once internet connectivity is restored, all transactions synchronize automatically with our cloud servers.
        </div>
    </div>
</section>

<script>
function toggleFaq(header) {
    var item = header.closest('.c-faq-item');
    var isOpen = item.classList.contains('active');
    // Close all
    document.querySelectorAll('.c-faq-item').forEach(function(el) {
        el.classList.remove('active');
    });
    // Open this one if it was closed
    if (!isOpen) item.classList.add('active');
}
// Open first FAQ by default
document.addEventListener('DOMContentLoaded', function() {
    var first = document.querySelector('.c-faq-item');
    if (first) first.classList.add('active');
});
</script>
@endsection
