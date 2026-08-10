@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    .mobile-hero {
        padding: 140px 20px 90px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(201, 168, 76, 0.15), transparent 70%);
        border-bottom: 1px solid var(--border-color);
        text-align: center;
    }
    .mobile-eyebrow {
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
    .mobile-title {
        font-family: var(--font-display);
        font-size: clamp(2.5rem, 5.5vw, 4.2rem);
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1.15;
        max-width: 950px;
        margin: 0 auto 24px;
    }
    .mobile-title span {
        background: linear-gradient(135deg, var(--gold), #FFE599, var(--gold-dim));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .mobile-sub {
        font-family: var(--font-body);
        font-size: clamp(1.05rem, 2vw, 1.3rem);
        color: var(--text-secondary);
        max-width: 780px;
        margin: 0 auto 45px;
        line-height: 1.7;
    }
    .mobile-grid-3 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 28px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .mobile-grid-4 {
        display: grid;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 24px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .mobile-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        align-items: center;
    }
    .mobile-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 38px 30px;
        transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        position: relative;
        overflow: hidden;
    }
    .mobile-card:hover {
        transform: translateY(-6px);
        border-color: rgba(201, 168, 76, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 25px rgba(201, 168, 76, 0.12);
    }
    .mobile-card-icon {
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
    .mobile-card-title {
        font-family: var(--font-display);
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 12px;
    }
    .mobile-card-desc {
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
    .mobile-cta-box {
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
        .mobile-grid-4, .mobile-grid-3 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 860px) {
        .mobile-grid-4, .mobile-grid-3, .mobile-grid-2 { grid-template-columns: 1fr !important; width: 100% !important; gap: 20px; }
        .mobile-hero { padding: 110px 20px 60px; }
        .mobile-cta-box { padding: 45px 24px; margin: 60px 20px 80px; }
    }
</style>

<!-- SECTION 1: MOBILE HERO -->
<section class="mobile-hero gsap-reveal">
    <div class="mobile-eyebrow">Pocket Command &amp; Control</div>
    <h1 class="mobile-title">Your Entire Hospitality Business <span>Right In Your Pocket</span></h1>
    <p class="mobile-sub">
        Untether your staff from cumbersome desktop counter terminals. The native PixelGo Mobile App gives owners instant live revenue alerts, empowers captains with pocket order-taking, and guides housekeeping teams with digital checklist workflows.
    </p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
        <a href="#download" class="h-auth-btn primary" style="padding: 14px 34px; font-size: 0.92rem;"><i class="lab la-apple"></i> iOS App Store</a>
        <a href="#download" class="h-auth-btn primary" style="padding: 14px 34px; font-size: 0.92rem;"><i class="lab la-android"></i> Google Play Store</a>
    </div>
</section>

<!-- SECTION 2: POCKET POS & KOT ROUTING -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="mobile-grid-2">
        <div>
            <div class="mobile-eyebrow" style="margin-bottom: 16px;">Waiter &amp; Captain Pocket Terminal</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">3x Table Turnover With Instant Wireless KOT</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                Instead of scribbling orders on paper pads and walking to a shared POS counter to punch them in, waiters take orders right at the guest table using Android or iOS handheld devices.
            </p>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 24px;">
                The moment 'Send KOT' is tapped, beverages print directly at the bar while food items route simultaneously to the kitchen KDS screens—shaving 8 to 12 minutes off every table turn during rush hours.
            </p>
            <div style="display: flex; gap: 20px;">
                <div style="padding: 16px 22px; background: var(--bg-surface); border-radius: 14px; border: 1px solid var(--border-color);">
                    <div style="font-family: var(--font-display); font-size: 1.5rem; color: var(--gold); font-weight: 700;">Zero Errors</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Eliminates handwriting miscommunication</div>
                </div>
                <div style="padding: 16px 22px; background: var(--bg-surface); border-radius: 14px; border: 1px solid var(--border-color);">
                    <div style="font-family: var(--font-display); font-size: 1.5rem; color: var(--gold); font-weight: 700;">Live Specials</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">Sold-out items vanish automatically</div>
                </div>
            </div>
        </div>
        <div style="border-radius: 24px; overflow: hidden; border: 1px solid rgba(201, 168, 76, 0.25); box-shadow: 0 25px 50px rgba(0,0,0,0.6); background: linear-gradient(135deg, #161B24, #0A0D14); padding: 50px 40px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                <span style="font-weight: 700; color: #fff;">Table 14 — Dining Room</span>
                <span style="padding: 4px 10px; background: rgba(0,212,168,0.15); color: #00d4a8; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">Live KOT #489</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; padding: 12px; background: rgba(255,255,255,0.03); border-radius: 10px;">
                    <span style="color: var(--text-primary);">2x Truffle Risotto (Medium Spice)</span>
                    <span style="color: var(--gold); font-weight: 600;">₹1,400</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px; background: rgba(255,255,255,0.03); border-radius: 10px;">
                    <span style="color: var(--text-primary);">1x Pan-Seared Salmon</span>
                    <span style="color: var(--gold); font-weight: 600;">₹950</span>
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(255,255,255,0.08); padding-top: 16px;">
                <span style="color: var(--text-muted);">Total Order Value:</span>
                <span style="font-family: var(--font-display); font-size: 1.5rem; color: #fff; font-weight: 700;">₹2,350</span>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: OWNER REVENUE PULSE & AUDIT -->
<section style="padding: 100px 0; background: var(--bg-muted); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="mobile-eyebrow">Executive Intelligence</div>
        <h2 class="section-title">Keep Your Finger On The Pulse Anywhere</h2>
        <p class="section-sub">Whether you are traveling overseas or managing five separate properties, our Owner Pulse mobile view delivers live real-time financial clarity.</p>
    </div>
    <div class="mobile-grid-3">
        <div class="mobile-card">
            <div class="mobile-card-icon"><i class="las la-chart-bar"></i></div>
            <h3 class="mobile-card-title">Live Hourly Revenue Ticker</h3>
            <p class="mobile-card-desc">Watch room revenue, F&amp;B sales, and banquet collections tick up in real time with instant comparison to last week's exact hour.</p>
        </div>
        <div class="mobile-card">
            <div class="mobile-card-icon"><i class="las la-exclamation-triangle"></i></div>
            <h3 class="mobile-card-title">Instant Security Alerts</h3>
            <p class="mobile-card-desc">Get push notifications instantly if a cashier attempts a complimentary void over ₹1,000 or performs an unusual after-hours cash drawer opening.</p>
        </div>
        <div class="mobile-card">
            <div class="mobile-card-icon"><i class="las la-bed"></i></div>
            <h3 class="mobile-card-title">Live Occupancy &amp; Housekeeping</h3>
            <p class="mobile-card-desc">See exactly how many hotel rooms are occupied, clean, or undergoing maintenance, and trigger priority cleaning requests directly from your phone.</p>
        </div>
    </div>
</section>

<!-- SECTION 4: HOUSEKEEPING & STAFF WORKFLOWS -->
<section style="padding: 100px 0; border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="mobile-grid-2">
        <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: 24px; padding: 40px; box-shadow: var(--shadow-xl);">
            <h4 style="font-family: var(--font-display); font-size: 1.4rem; color: #fff; margin-bottom: 20px;"><i class="las la-broom" style="color: var(--gold);"></i> Housekeeping Checklist Terminal</h4>
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px; background: rgba(255,255,255,0.03); border-radius: 10px;">
                    <span style="color: var(--text-primary); font-weight: 500;">Room 402 (Deluxe Sea View)</span>
                    <span style="padding: 4px 10px; background: rgba(0,212,168,0.15); color: #00d4a8; border-radius: 8px; font-size: 0.75rem; font-weight: 600;">Ready for Inspection</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px; background: rgba(255,255,255,0.03); border-radius: 10px;">
                    <span style="color: var(--text-primary); font-weight: 500;">Room 508 (Presidential Suite)</span>
                    <span style="padding: 4px 10px; background: rgba(201,168,76,0.15); color: var(--gold); border-radius: 8px; font-size: 0.75rem; font-weight: 600;">Cleaning In Progress</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px; background: rgba(255,255,255,0.03); border-radius: 10px;">
                    <span style="color: var(--text-primary); font-weight: 500;">Room 312 (Executive Twin)</span>
                    <span style="padding: 4px 10px; background: rgba(255,100,100,0.15); color: #ff6464; border-radius: 8px; font-size: 0.75rem; font-weight: 600;">Maintenance Logged</span>
                </div>
            </div>
        </div>
        <div>
            <div class="mobile-eyebrow">Housekeeping &amp; Operations</div>
            <h2 class="section-title" style="text-align: left; margin-bottom: 24px;">Empowering Room Attendants &amp; Maintenance Teams</h2>
            <p style="color: var(--text-secondary); font-size: 1.05rem; line-height: 1.8; margin-bottom: 20px;">
                Housekeepers no longer wait for printed room lists each morning. The app assigns dynamic cleaning queues based on early guest arrivals and VIP priority.
            </p>
            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 14px;">
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> One-tap room status update ('Dirty' &rarr; 'Clean' &rarr; 'Inspected')
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Instant photo upload for broken bathroom fixtures or AC leaks
                </li>
                <li style="display: flex; align-items: center; gap: 12px; color: var(--text-primary); font-weight: 500;">
                    <i class="las la-check-circle" style="color: var(--gold); font-size: 1.4rem;"></i> Automated minibar restock tracking linked directly to front-desk folio
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- SECTION 5: OFFLINE & HARDWARE RELIABILITY -->
<section style="padding: 100px 0; background: var(--bg-surface); border-bottom: 1px solid var(--border-color);" class="gsap-reveal">
    <div class="section-header">
        <div class="mobile-eyebrow">Offline-First Engine</div>
        <h2 class="section-title">Built To Survive Poor WiFi &amp; Dead Zones</h2>
        <p class="section-sub">Whether deep in a basement banquet hall or on a remote beach cabana, our app never stops working.</p>
    </div>
    <div class="mobile-grid-3">
        <div class="mobile-card" style="text-align: center;">
            <i class="las la-wifi" style="font-size: 2.8rem; color: var(--gold); margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">Local SQLite Buffer</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">If WiFi drops, the mobile app continues taking orders and saving check-ins locally without screen freezing.</p>
        </div>
        <div class="mobile-card" style="text-align: center;">
            <i class="las la-sync" style="font-size: 2.8rem; color: var(--gold); margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">Instant Auto-Reconciliation</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">The millisecond connectivity is restored, all offline transactions merge back to the cloud server with zero data loss.</p>
        </div>
        <div class="mobile-card" style="text-align: center;">
            <i class="las la-battery-full" style="font-size: 2.8rem; color: var(--gold); margin-bottom: 16px;"></i>
            <h4 style="font-family: var(--font-display); font-size: 1.3rem; color: #fff; margin-bottom: 10px;">All-Day Battery Optimization</h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;">Engineered with lightweight native libraries to ensure staff terminals run for 14+ hours on a single charge.</p>
        </div>
    </div>
</section>

<!-- SECTION 6: DOWNLOAD CTA -->
<section id="download" class="gsap-reveal" style="padding: 0 20px;">
    <div class="mobile-cta-box">
        <div class="mobile-eyebrow" style="background: rgba(0,0,0,0.5);">Available Now</div>
        <h2 class="section-title" style="margin-bottom: 20px;">Equip Your Team With PixelGo Mobile Today</h2>
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 680px; margin: 0 auto 36px;">
            Download the app on your Android or Apple terminals right now and log in with your verified property credentials.
        </p>
        <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem;"><i class="lab la-apple"></i> Download for iOS</a>
            <a href="{{ route('contact') }}" class="h-auth-btn primary" style="padding: 16px 36px; font-size: 0.95rem;"><i class="lab la-android"></i> Download for Android APK</a>
            <a href="{{ route('vendor.request') }}" class="h-auth-btn" style="padding: 16px 36px; font-size: 0.95rem;">Register Your Property</a>
        </div>
    </div>
</section>
@endsection
