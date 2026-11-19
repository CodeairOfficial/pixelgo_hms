@extends($activeTemplate . 'layouts.marketing')
@section('content')

<style>
/* Astryx Mobile App Showcase Styling */
.mobile-hero-stage {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 40px;
    align-items: center;
    max-width: 1280px;
    margin: 0 auto;
    padding: 72px 24px 60px;
}
@media (max-width: 991px) {
    .mobile-hero-stage {
        grid-template-columns: 1fr;
        padding: 56px 16px 40px;
        text-align: center;
    }
}
.mobile-hero-text h1 {
    font-size: 2.75rem;
    line-height: 1.2;
    font-weight: 800;
    color: var(--steel-950);
    letter-spacing: -0.03em;
    margin: 16px 0;
}
@media (max-width: 768px) {
    .mobile-hero-text h1 { font-size: 2rem; }
}
.mobile-hero-text .lede {
    font-size: 1.1rem;
    line-height: 1.6;
    color: var(--ink-2);
    margin-bottom: 28px;
    max-width: 580px;
}
@media (max-width: 991px) {
    .mobile-hero-text .lede { margin-left: auto; margin-right: auto; }
}
.mobile-cta-group {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    align-items: center;
    margin-bottom: 28px;
}
@media (max-width: 991px) {
    .mobile-cta-group { justify-content: center; }
}
.btn-store {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #0f172a;
    color: #ffffff;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 1px solid #1e293b;
}
.btn-store:hover {
    background: #1e293b;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.18);
    color: #fff;
}
.btn-store i { font-size: 20px; }
.btn-store-sub { font-size: 10px; opacity: 0.75; display: block; font-weight: 400; line-height: 1; }
.btn-store-name { font-size: 13px; font-weight: 700; line-height: 1.2; }

.app-proof-row {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 12px;
    color: var(--muted);
    font-weight: 500;
}
@media (max-width: 991px) {
    .app-proof-row { justify-content: center; }
}
.app-proof-stars { color: #f59e0b; font-size: 14px; }

/* Interactive Smartphone Frame */
.phone-mockup-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
}
.phone-role-tabs {
    display: flex;
    gap: 6px;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 999px;
    border: 1px solid var(--line);
    margin-bottom: 16px;
    flex-wrap: wrap;
    justify-content: center;
}
.phone-tab-btn {
    background: none;
    border: none;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    color: var(--muted);
    cursor: pointer;
    transition: all 0.18s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.phone-tab-btn.active {
    background: #0f172a;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.15);
}

.smartphone-frame {
    width: 310px;
    height: 580px;
    background: #0f172a;
    border-radius: 40px;
    border: 9px solid #1e293b;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(255,255,255,0.1) inset;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.phone-notch {
    position: absolute;
    top: 8px;
    left: 50%;
    transform: translateX(-50%);
    width: 90px;
    height: 18px;
    background: #000;
    border-radius: 12px;
    z-index: 10;
}
.phone-screen {
    flex: 1;
    background: #f8fafc;
    overflow-y: auto;
    padding: 34px 14px 14px;
    display: flex;
    flex-direction: column;
    font-family: var(--font-b);
}
.phone-screen-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    border-bottom: 1px solid var(--line);
    padding-bottom: 8px;
}
.screen-title { font-size: 13px; font-weight: 800; color: var(--steel-950); }
.screen-live-badge { font-size: 9px; font-weight: 700; background: #dcfce7; color: #166534; padding: 2px 6px; border-radius: 999px; }

/* Phone Screen Panes */
.screen-pane { display: none; animation: paneSlideIn 0.2s ease; }
.screen-pane.active { display: block; }
@keyframes paneSlideIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

/* Modern Feature Grid */
.mobile-feat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 36px;
}
@media (max-width: 991px) {
    .mobile-feat-grid { grid-template-columns: 1fr; }
}
.mobile-feat-card {
    background: #ffffff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    transition: all 0.2s ease;
}
.mobile-feat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 30px -8px rgba(15, 23, 42, 0.1);
    border-color: var(--line-dark);
}
.feat-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 20px;
    margin-bottom: 16px;
}
.ic-orange { background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa; }
.ic-green { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
.ic-blue { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
.ic-purple { background: #faf5ff; color: #9333ea; border: 1px solid #e9d5ff; }
.ic-amber { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
.ic-teal { background: #f0fdfa; color: #0d9488; border: 1px solid #99f6e4; }

.mobile-feat-card h3 {
    font-size: 16px;
    font-weight: 700;
    color: var(--steel-950);
    margin-bottom: 8px;
}
.mobile-feat-card p {
    font-size: 13px;
    line-height: 1.55;
    color: var(--muted);
    margin: 0;
}
</style>

<!-- Hero Section with Live Smartphone Mockup -->
<section style="background:var(--bg-soft);border-bottom:1px solid var(--line);">
    <div class="mobile-hero-stage">
        
        <!-- Left Column: Copy & Actions -->
        <div class="mobile-hero-text">
            <div class="astryx-pill" style="margin-bottom:14px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;display:inline-flex;align-items:center;gap:8px;">
                <span style="background:#ff8204;color:#fff;font-size:10px;font-weight:800;padding:2px 7px;border-radius:999px;">NATIVE MOBILE ENGINE</span>
                <span style="font-size:12px;font-weight:600;color:var(--ink-2);">Android POS &bull; iOS &bull; 1.2s Cloud Edge Sync</span>
            </div>
            <h1>Your Entire Property <span class="accent">In The Palm Of Your Hand.</span></h1>
            <p class="lede">Untether your staff from counter terminals. Take food orders at table-side, flip room cleaning statuses in 1 tap, and receive live financial alerts wherever you are.</p>
            
            <div class="mobile-cta-group">
                <a class="btn-store" href="{{ route('contact') }}">
                    <i class="lab la-android"></i>
                    <div>
                        <span class="btn-store-sub">Direct Download</span>
                        <span class="btn-store-name">Android APK (v3.4)</span>
                    </div>
                </a>
                <a class="btn-store" href="{{ route('contact') }}">
                    <i class="lab la-apple"></i>
                    <div>
                        <span class="btn-store-sub">Download on</span>
                        <span class="btn-store-name">Apple App Store</span>
                    </div>
                </a>
                <a class="btn btn-ghost" href="{{ route('vendor.request') }}">Schedule Live Staff Demo</a>
            </div>

            <div class="app-proof-row">
                <div class="app-proof-stars">
                    <i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i><i class="las la-star"></i>
                </div>
                <span><strong>4.9 / 5</strong> User Rating &bull; Trusted by 2,400+ Crew Across India</span>
            </div>
        </div>

        <!-- Right Column: Interactive Smartphone Mockup -->
        <div class="phone-mockup-wrapper">
            <div class="phone-role-tabs">
                <button type="button" class="phone-tab-btn active" onclick="switchPhoneScreen('captain', this)"><i class="las la-utensils"></i> Captain POS</button>
                <button type="button" class="phone-tab-btn" onclick="switchPhoneScreen('hk', this)"><i class="las la-broom"></i> Housekeeping</button>
                <button type="button" class="phone-tab-btn" onclick="switchPhoneScreen('owner', this)"><i class="las la-chart-line"></i> Owner Pulse</button>
            </div>

            <div class="smartphone-frame">
                <div class="phone-notch"></div>
                <div class="phone-screen">
                    
                    <!-- PANE 1: CAPTAIN TABLE KOT -->
                    <div class="screen-pane active" id="paneCaptain">
                        <div class="phone-screen-header">
                            <div>
                                <div class="screen-title">Table #14 &bull; Fine Dine</div>
                                <small style="font-size:10px;color:var(--muted)">Captain: Ramesh S.</small>
                            </div>
                            <span class="screen-live-badge">&bull; Live POS</span>
                        </div>

                        <div style="background:#fff;border:1px solid var(--line);border-radius:8px;padding:10px;margin-bottom:8px;font-size:11px;">
                            <div style="display:flex;justify-content:space-between;font-weight:700;margin-bottom:4px;">
                                <span>2x Paneer Tikka (Med Spice)</span>
                                <span>₹640</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-weight:700;margin-bottom:4px;">
                                <span>4x Butter Garlic Naan</span>
                                <span>₹280</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-weight:700;margin-bottom:4px;">
                                <span>1x Handi Dal Makhani</span>
                                <span>₹320</span>
                            </div>
                            <div style="border-top:1px dashed var(--line);margin:6px 0;padding-top:4px;display:flex;justify-content:space-between;font-weight:800;color:var(--steel-950);">
                                <span>Total (Incl 5% GST)</span>
                                <span>₹ 1,240</span>
                            </div>
                        </div>

                        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:6px;padding:6px 8px;font-size:10px;color:#166534;margin-bottom:10px;">
                            <i class="las la-check-circle"></i> Auto-Posting to Room 101 Folio
                        </div>

                        <button type="button" style="width:100%;background:#ff8204;color:#fff;border:none;border-radius:6px;padding:9px;font-size:12px;font-weight:700;cursor:pointer;">
                            <i class="las la-paper-plane"></i> Dispatch KOT (1.2s Sync)
                        </button>
                    </div>

                    <!-- PANE 2: HOUSEKEEPING CHECKLIST -->
                    <div class="screen-pane" id="paneHk">
                        <div class="phone-screen-header">
                            <div>
                                <div class="screen-title">Housekeeping Queue</div>
                                <small style="font-size:10px;color:var(--muted)">Floor Boy: Suresh (2nd Floor)</small>
                            </div>
                            <span class="screen-live-badge" style="background:#fef3c7;color:#92400e;">4 Tasks Pending</span>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:6px;font-size:11px;">
                            <div style="background:#fff;border:1px solid var(--line);border-radius:6px;padding:8px;display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <strong>Room 201 (VIP Suite)</strong>
                                    <div style="font-size:9.5px;color:var(--muted)">Arrival 2 PM &bull; Priority Clean</div>
                                </div>
                                <span style="background:#fee2e2;color:#991b1b;font-size:9px;font-weight:700;padding:2px 6px;border-radius:4px;">Dirty</span>
                            </div>
                            <div style="background:#fff;border:1px solid var(--line);border-radius:6px;padding:8px;display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <strong>Room 202 (Deluxe)</strong>
                                    <div style="font-size:9.5px;color:var(--muted)">Cleaning in Progress (14m)</div>
                                </div>
                                <span style="background:#fef3c7;color:#92400e;font-size:9px;font-weight:700;padding:2px 6px;border-radius:4px;">Cleaning</span>
                            </div>
                            <div style="background:#fff;border:1px solid var(--line);border-radius:6px;padding:8px;display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <strong>Room 203 (Queen Bed)</strong>
                                    <div style="font-size:9.5px;color:var(--muted)">Linens Changed &bull; Ready</div>
                                </div>
                                <span style="background:#dcfce7;color:#166534;font-size:9px;font-weight:700;padding:2px 6px;border-radius:4px;">Clean</span>
                            </div>
                        </div>

                        <button type="button" style="width:100%;margin-top:12px;background:#0f172a;color:#fff;border:none;border-radius:6px;padding:8px;font-size:11px;font-weight:700;cursor:pointer;">
                            <i class="las la-check"></i> Mark Room 202 Clean &amp; Ready
                        </button>
                    </div>

                    <!-- PANE 3: OWNER PULSE -->
                    <div class="screen-pane" id="paneOwner">
                        <div class="phone-screen-header">
                            <div>
                                <div class="screen-title">Owner Pulse &bull; Today</div>
                                <small style="font-size:10px;color:var(--muted)">Grand Palace Mumbai</small>
                            </div>
                            <span class="screen-live-badge">&bull; Live 12:15 PM</span>
                        </div>

                        <div style="background:#0f172a;color:#fff;border-radius:8px;padding:10px;margin-bottom:8px;">
                            <small style="font-size:9.5px;opacity:0.75;text-transform:uppercase;">Realized Revenue Today</small>
                            <div style="font-size:18px;font-weight:800;color:#38bdf8;margin:2px 0;">₹ 1,84,520</div>
                            <div style="font-size:9.5px;color:#4ade80;">▲ +18.4% vs last Thursday</div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:8px;">
                            <div style="background:#fff;border:1px solid var(--line);border-radius:6px;padding:6px;font-size:10.5px;">
                                <div style="color:var(--muted);font-size:9px;">Occupancy</div>
                                <strong>86.4% (48/55)</strong>
                            </div>
                            <div style="background:#fff;border:1px solid var(--line);border-radius:6px;padding:6px;font-size:10.5px;">
                                <div style="color:var(--muted);font-size:9px;">ADR (Avg Tariff)</div>
                                <strong>₹ 4,920</strong>
                            </div>
                        </div>

                        <div style="background:#fff;border:1px solid var(--line);border-radius:6px;padding:8px;font-size:10px;">
                            <div style="font-weight:700;color:var(--steel-950);margin-bottom:2px;"><i class="las la-shield-alt text-success"></i> Zero Leakage Engine</div>
                            <span style="color:var(--muted)">All 18 kitchen KOTs successfully billed to room folios today.</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- Core Mobile Capabilities (High-UX Architecture Cards) -->
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <span class="astryx-pill" style="margin-bottom:12px;background:#fff3e0;color:#c2410c;font-size:11px;font-weight:700;padding:3px 10px;border-radius:999px;display:inline-block;">BUILT FOR INDIAN GROUND CREWS</span>
            <h2>Six Native Mobile Capabilities That Accelerate Daily Shifts</h2>
            <p>From table-side dining rushes to 45-second midnight walk-in check-ins, PixelGo Mobile is engineered for rugged frontline execution.</p>
        </div>

        <div class="mobile-feat-grid">
            
            <div class="mobile-feat-card">
                <div class="feat-icon-box ic-orange"><i class="las la-utensils"></i></div>
                <h3>Table-Side Wireless KOTs</h3>
                <p>Waiters punch orders right at the guest table. The moment 'Fire' is tapped, tickets route simultaneously to tandoor, curry, and bar printers in 1.2 seconds.</p>
            </div>

            <div class="mobile-feat-card">
                <div class="feat-icon-box ic-green"><i class="las la-bolt"></i></div>
                <h3>45-Second Mobile Walk-In Check-In</h3>
                <p>Scan guest Aadhaar or Passport with phone camera, capture digital signature, and allocate room keys instantly without making guests stand at reception.</p>
            </div>

            <div class="mobile-feat-card">
                <div class="feat-icon-box ic-blue"><i class="las la-broom"></i></div>
                <h3>Live Housekeeping Status Flip</h3>
                <p>Floor staff receive dynamic cleaning queues on their devices. One tap updates room status from Dirty to Clean on the front desk tape rack in real time.</p>
            </div>

            <div class="mobile-feat-card">
                <div class="feat-icon-box ic-purple"><i class="las la-bell"></i></div>
                <h3>Anti-Theft Cashier Alerts</h3>
                <p>Receive instant push alerts on your phone if staff attempt complimentary bill voids over ₹500, unusual drawer kicks, or unauthorized rate discounts.</p>
            </div>

            <div class="mobile-feat-card">
                <div class="feat-icon-box ic-amber"><i class="las la-wifi"></i></div>
                <h3>Offline-First Edge Resilience</h3>
                <p>Works continuously even inside concrete kitchens, basements, or rural resort dead zones. Orders buffer in local SQLite and auto-sync when Wi-Fi recovers.</p>
            </div>

            <div class="mobile-feat-card">
                <div class="feat-icon-box ic-teal"><i class="las la-print"></i></div>
                <h3>Bluetooth ESC/POS Thermal Printing</h3>
                <p>Pair instantly with portable Bluetooth 58mm/80mm belt printers, Sunmi handheld POS terminals, and thermal kitchen receipt printers with zero drivers.</p>
            </div>

        </div>
    </div>
</section>

<!-- Device Compatibility & Download Action Section -->
<section class="sec" style="background:#fafaf8;" id="download">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Supported On Every Device Your Team Uses</h2>
            <p>Compatible with any modern smartphone or specialized handheld hospitality POS terminal.</p>
        </div>

        <div style="display:flex;gap:18px;justify-content:center;flex-wrap:wrap;margin-top:24px;">
            <div style="background:#fff;border:1px solid var(--line);border-radius:10px;padding:16px 22px;display:flex;align-items:center;gap:12px;font-size:13px;font-weight:700;">
                <i class="lab la-android text-success" style="font-size:24px;"></i> Android 8.0+ Smartphones
            </div>
            <div style="background:#fff;border:1px solid var(--line);border-radius:10px;padding:16px 22px;display:flex;align-items:center;gap:12px;font-size:13px;font-weight:700;">
                <i class="lab la-apple text-dark" style="font-size:24px;"></i> iOS 14+ iPhones &amp; iPads
            </div>
            <div style="background:#fff;border:1px solid var(--line);border-radius:10px;padding:16px 22px;display:flex;align-items:center;gap:12px;font-size:13px;font-weight:700;">
                <i class="las la-calculator text-primary" style="font-size:24px;"></i> Sunmi V2 / V2 Pro Handheld POS
            </div>
            <div style="background:#fff;border:1px solid var(--line);border-radius:10px;padding:16px 22px;display:flex;align-items:center;gap:12px;font-size:13px;font-weight:700;">
                <i class="las la-print text-warning" style="font-size:24px;"></i> 58mm &amp; 80mm Bluetooth Printers
            </div>
        </div>

        <div class="cta-row center" style="margin-top:36px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Pilot</a>
            <a class="btn btn-ghost" href="{{ route('contact') }}">Request Field Technician Setup &rarr;</a>
        </div>
    </div>
</section>

<script>
function switchPhoneScreen(paneId, btn) {
    document.querySelectorAll('.phone-tab-btn').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    
    document.getElementById('paneCaptain').classList.remove('active');
    document.getElementById('paneHk').classList.remove('active');
    document.getElementById('paneOwner').classList.remove('active');
    
    if (paneId === 'captain') document.getElementById('paneCaptain').classList.add('active');
    if (paneId === 'hk') document.getElementById('paneHk').classList.add('active');
    if (paneId === 'owner') document.getElementById('paneOwner').classList.add('active');
}
</script>

@endsection
