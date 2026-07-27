@extends('templates.basic.layouts.landing_master')
@section('content')
<style>
/* Laser Beam Progress Bar Animation */
@keyframes gradientShift { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }

/* Widget Laser Outline Animation */
@property --laser-angle {
  syntax: '<angle>';
  initial-value: 0deg;
  inherits: false;
}
@keyframes laser-spin-angle {
  100% { --laser-angle: 360deg; }
}
.laser-widget {
  position: relative;
}
.laser-widget::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: inherit;
  padding: 1px; /* border width */
  background: conic-gradient(from var(--laser-angle, 0deg), transparent 75%, var(--gold-bright) 100%);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  animation: laser-spin-angle 3s linear infinite;
  pointer-events: none;
}
/* Brand Logo Marquee Carousel */
@keyframes scrollLogosRightToLeft {
  0% { transform: translate3d(0, 0, 0); }
  100% { transform: translate3d(-50%, 0, 0); }
}
.logo-carousel-track {
  display: flex !important;
  gap: 3rem !important;
  align-items: center !important;
  width: max-content !important;
  animation: scrollLogosRightToLeft 60s linear infinite !important;
  will-change: transform !important;
}
.logo-carousel-track:hover {
  animation-play-state: paused !important;
}
.brand-logo-card {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 24px;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  color: #fff;
  font-weight: 600;
  font-size: 1rem;
  transition: all 0.3s ease;
  white-space: nowrap;
}
.brand-logo-card:hover {
  background: rgba(201,168,76,0.12);
  border-color: rgba(201,168,76,0.4);
  transform: translateY(-3px) scale(1.03);
  box-shadow: 0 8px 24px rgba(201,168,76,0.15);
}
.brand-logo-card .bl-icon {
  font-size: 1.3rem;
}
.brand-logo-card img {
  filter: brightness(0) invert(1);
  opacity: 0.75;
  transition: opacity 0.3s ease, filter 0.3s ease;
}
.brand-logo-card:hover img {
  opacity: 1;
  filter: brightness(0) invert(1) sepia(1) saturate(3) hue-rotate(5deg);
}
@media (max-width: 767px) {
  .logo-carousel-track {
    gap: 1.5rem !important;
    animation-duration: 55s !important;
  }
  .brand-logo-card {
    padding: 10px 18px;
    font-size: 0.9rem;
  }
  .logo-carousel-track-wrapper {
    padding: 0 10px;
  }
}
/* Home Blog Cards Hover */
.home-blog-card:hover {
  background: rgba(255,255,255,0.045) !important;
  border-color: rgba(201,168,76,0.35) !important;
  transform: translateY(-5px);
  box-shadow: 0 14px 35px rgba(0,0,0,0.4);
}
/* Ensure left column feat-points and right column widget containers have NO black/white box background */
.feature-box-card .feat-point {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  padding: 8px 0 !important;
}
.feature-box-card .booking-engine-vis,
.feature-box-card .pos-sync-vis,
.feature-box-card .vendor-vis {
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
  padding: 0 !important;
}
/* Restore morning widget outline & translucent backgrounds */
.feature-box-card .calendar-strip {
  background: rgba(255, 255, 255, 0.04) !important;
  border: 1px solid rgba(255, 255, 255, 0.12) !important;
  border-radius: 12px !important;
  padding: 14px !important;
  box-shadow: 0 10px 30px rgba(0,0,0,0.25) !important;
}
.feature-box-card .sync-nodes,
.feature-box-card .sync-receipt {
  background: rgba(255, 255, 255, 0.035) !important;
  border: 1px solid rgba(255, 255, 255, 0.12) !important;
  border-radius: 14px !important;
  padding: 18px !important;
  box-shadow: 0 10px 30px rgba(0,0,0,0.25) !important;
}
.feature-box-card .vendor-layers .v-layer {
  background: rgba(255, 255, 255, 0.035) !important;
  border: 1px solid rgba(255, 255, 255, 0.12) !important;
  border-radius: 12px !important;
  padding: 14px 18px !important;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2) !important;
}
/* Comparison Section Get Started Button Responsive Placement */
@media (min-width: 768px) {
  .comp-btn-mobile { display: none !important; }
  .comp-btn-row-desktop { display: table-row !important; }
  .comp-table tbody tr:last-child td.comp-pg {
    border-bottom: none !important;
    border-radius: 0 !important;
  }
  .comp-table tfoot tr.comp-btn-row-desktop td.comp-pg {
    text-align: center;
    background: linear-gradient(180deg, rgba(76, 111, 255, 0.04), rgba(76, 111, 255, 0.12));
    border-left: 1px solid rgba(76, 111, 255, 0.2);
    border-right: 1px solid rgba(76, 111, 255, 0.2);
    border-bottom: 2px solid var(--electric);
    border-radius: 0 0 12px 12px;
    padding: 24px 12px;
  }
}
@media (max-width: 767px) {
  .comp-btn-mobile { display: block !important; }
  .comp-btn-row-desktop { display: none !important; }
}
</style>
@include($activeTemplate . 'partials.header')

<!-- ══ HERO ══ -->
<section class="hero"> 
  <div class="hero-bg"> <div class="orb orb-1"></div> <div class="orb orb-2"></div> <div class="orb orb-3"></div> </div> 
  <div class="hero-left"> 
    <div class="hero-badge"> <span class="hero-badge-dot"></span> <span>India's First Unified Hospitality SaaS — Now in V3</span> </div> 
    <h1 class="display display-xl hero-heading"> The Hotel<br> <em>Operating</em><br> System. </h1> 
    <p class="hero-sub"> One platform managing Hotels, Restaurants, Bars, Resorts, and Banquets — with real-time sync, Flutter mobile control, and zero revenue leakage. </p> 
    <div class="hero-actions"> <a href="#" class="btn-primary btn-lg">Start Free Trial</a> <a href="#" class="btn-ghost btn-lg">Watch Demo →</a> </div> 
  </div> 
  <div class="hero-right"> 
    <div class="dashboard-mock"> 
      <div class="mock-topbar"> 
        <div class="mock-tabs"> <div class="mock-tab active" style="cursor:pointer" onclick="switchHeroTab('hotel', this)">Hotel<span class="desktop-only"> Operations</span></div> <div class="mock-tab" style="cursor:pointer" onclick="switchHeroTab('restaurant', this)">Restaurant<span class="desktop-only"> POS</span></div> <div class="mock-tab" style="cursor:pointer" onclick="switchHeroTab('bar', this)">Bar</div> </div> 
        <div class="mock-switcher" onclick="toggleHotelDropdown(event)">
          <span id="currentHotel">All Hotels</span> ▾
          <div class="switcher-dropdown" id="hotelDropdown">
            <div class="switcher-item active" onclick="selectHotel('all', 'All Hotels', event)">All Hotels</div>
            <div class="switcher-item" onclick="selectHotel('regency', 'Grand Regency', event)">Grand Regency</div>
            <div class="switcher-item" onclick="selectHotel('palace', 'Shiv Palace', event)">Shiv Palace</div>
            <div class="switcher-item" onclick="selectHotel('raipur', 'HRG Raipur', event)">HRG Raipur</div>
          </div>
        </div> 
      </div> 
      <div class="mock-metrics" id="heroMetrics"> 
        <div class="mock-metric laser-widget"> <div class="mock-metric-num m-blue">34</div> <div class="mock-metric-lbl">Delayed<br>Checkout</div> </div> 
        <div class="mock-metric laser-widget"> <div class="mock-metric-num m-gold">30</div> <div class="mock-metric-lbl">Pending<br>Check-In</div> </div> 
        <div class="mock-metric laser-widget"> <div class="mock-metric-num m-green">47</div> <div class="mock-metric-lbl">Active<br>Bookings</div> </div> 
        <div class="mock-metric laser-widget"> <div class="mock-metric-num m-red">20</div> <div class="mock-metric-lbl">Available<br>Rooms</div> </div> 
      </div> 
      <div class="mock-grid" id="heroGrid"> 
        <div class="mock-bookings laser-widget"> 
          <div class="mock-section-title">Active Bookings</div> 
          <div class="mock-row"> <div><div class="mock-row-name">Nitesh Sharma</div><div class="mock-row-sub">Room 201 · Jan 18</div></div> <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,121</div></div> </div> 
          <div class="mock-row"> <div><div class="mock-row-name">Ankit Verma</div><div class="mock-row-sub">Suite A · Jan 20</div></div> <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹19,057</div></div> </div> 
          <div class="mock-row"> <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 105 · 14:00</div></div> <div style="text-align:right"><div class="mock-tag tag-hourly">2h Hourly</div><div class="mock-amount" style="margin-top:3px">₹446</div></div> </div> 
        </div> 
        <div class="mock-chart-box laser-widget"> 
          <div class="mock-section-title">Revenue (INR)</div> 
          <div class="mock-bars"> <div class="mock-bar bar-1"></div> <div class="mock-bar bar-2"></div> <div class="mock-bar bar-3"></div> <div class="mock-bar bar-4"></div> <div class="mock-bar bar-5"></div> <div class="mock-bar bar-6"></div> </div> 
          <div class="mock-chart-labels"> <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span> </div> 
        </div> 
      </div> 
      <div class="mock-status-row" id="heroStatus"> 
        <div class="mock-status laser-widget"> <div class="status-dot dot-green"></div> <div class="mock-status-text"><strong>Restaurant POS</strong>3 live orders</div> </div> 
        <div class="mock-status laser-widget"> <div class="status-dot dot-blue"></div> <div class="mock-status-text"><strong>Bar Operations</strong>Table 9 pending</div> </div> 
        <div class="mock-status laser-widget"> <div class="status-dot dot-gold"></div> <div class="mock-status-text"><strong>Event BEO</strong>Hans Wedding</div> </div> 
      </div> 
    </div> 
  </div>
</section> <!-- ══ MARQUEE ══ -->
<div class="marquee-wrap"> <div class="marquee-track"> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Daily / Hourly / Monthly Bookings</strong> — One Engine, Three Business Models</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Real-Time POS Sync</strong> — Restaurant bills auto-charge to room invoices</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Multi-Vendor SaaS</strong> — Each hotel is an independent vendor with isolated data</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Flutter Mobile App</strong> — Full hotel control from your smartphone</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Banquet BEO</strong> — Create event booking orders in seconds</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Bar Inventory</strong> — Preloaded Indian liquor catalogue with stock tracking</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>White-Label Websites</strong> — Every outlet gets its own branded booking portal</span></div> <!-- duplicate for seamless loop --> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Daily / Hourly / Monthly Bookings</strong> — One Engine, Three Business Models</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Real-Time POS Sync</strong> — Restaurant bills auto-charge to room invoices</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Multi-Vendor SaaS</strong> — Each hotel is an independent vendor with isolated data</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Flutter Mobile App</strong> — Full hotel control from your smartphone</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Banquet BEO</strong> — Create event booking orders in seconds</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>Bar Inventory</strong> — Preloaded Indian liquor catalogue with stock tracking</span></div> <div class="marquee-item"><span class="marq-dot"></span><span><strong>White-Label Websites</strong> — Every outlet gets its own branded booking portal</span></div> </div>
</div> <!-- ══ STATS ══ -->
<section class="stats"> <div class="stats-inner"> <div class="section-header" style="margin-bottom:3.5rem; align-items:flex-start !important;"> <div class="section-header-text"> <span class="label" style="color:#4C6FFF; display:inline-block; margin-bottom:10px;">Platform Performance</span> <h2 class="display display-lg" style="color:#080B18 !important; margin-top:0;">Proven Metrics.<br><em class="gold" style="color:#C9A84C;">Real Impact.</em></h2> </div> <p class="section-desc" style="color:#475569 !important; font-size:1.05rem; line-height:1.6; margin-top:2.1rem !important;">Engineered to eliminate revenue leakage and sync operations across all hospitality business models — backed by verifiable data from 500+ Indian properties.</p> </div> <div class="stats-grid"> <div class="stat-card laser-widget"> <span class="stat-number" data-count="5" data-suffix=" Modules"><span class="counter">5</span></span> <div class="stat-label">Business Models Supported</div> <div class="stat-sub">Hotel · Restaurant · Bar · Resort · Banquet</div> </div> <div class="stat-card laser-widget"> <span class="stat-number" data-count="25" data-suffix="%" style="color:#C9A84C"><span class="counter">25</span><sup>%</sup></span> <div class="stat-label">Revenue Leakage Eliminated</div> <div class="stat-sub">Average across hotel clients on legacy tools</div> </div> <div class="stat-card laser-widget"> <span class="stat-number" style="color:#00D4A8"><span class="counter">100</span><sup>%</sup></span> <div class="stat-label">Real-Time Data Sync</div> <div class="stat-sub">POS ↔ Room Invoice ↔ Analytics</div> </div> <div class="stat-card laser-widget"> <span class="stat-number" style="color:#4C6FFF"><span class="counter">3</span><sub>x</sub></span> <div class="stat-label">Booking Type Support</div> <div class="stat-sub">Daily · Hourly · Monthly in one engine</div> </div> </div> </div>
</section> <!-- ══ LOGO CAROUSEL ══ -->
<section class="brand-logo-carousel" id="logo-carousel" style="padding: 3rem 0; background: #080b18; overflow: hidden; position: relative; border-bottom: 1px solid rgba(255,255,255,0.05);">
  <div style="text-align:center; font-size:0.75rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; color:var(--muted, #8b92b0); margin-bottom:1.75rem;">
    Trusted by <span style="color:var(--gold-bright, #ffd700);">500+ Indian Hotels, Resorts &amp; Restaurants</span> Across 40+ Cities
  </div>
  <div class="logo-carousel-track-wrapper" style="width: 100%; overflow: hidden; position: relative;">
    <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 80px; background: linear-gradient(90deg, #080b18, transparent); z-index: 2; pointer-events: none;"></div>
    <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 80px; background: linear-gradient(-90deg, #080b18, transparent); z-index: 2; pointer-events: none;"></div>
    
    @php
      $brandElements = getContent('brand.element', orderById: true);
    @endphp
    <div class="logo-carousel-track" style="display: flex; gap: 3rem; align-items: center; width: max-content; animation: scrollLogosRightToLeft 60s linear infinite;">
      @if($brandElements && $brandElements->count() > 0)
        @for($i = 0; $i < 4; $i++)
          @foreach($brandElements as $brandElement)
            <div class="brand-logo-card" style="display:flex; align-items:center; justify-content:center; height: 58px; padding: 6px 16px; border-radius: 12px; background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); transition: all 0.3s ease;">
              <img src="{{ getImage('assets/images/frontend/brand/' . @$brandElement->data_values->image, '150x40') }}" alt="brand logo" style="max-height: 44px; width: auto; object-fit: contain; transition: transform 0.3s ease; filter: brightness(0) invert(1); opacity: 0.75;">
            </div>
          @endforeach
        @endfor
      @endif
    </div>
  </div>
</section> <!-- ══ MODULES ══ -->
<section class="modules" id="modules"> <div class="modules-bg"></div> <div class="section-header"> <div class="section-header-text"> <span class="label ">Business Modules</span> <h2 class="display display-lg ">One Platform.<br><em class="gold">Five Worlds.</em></h2> </div> <p class="section-desc ">Each business model comes with its own dedicated operations module, POS system, inventory tracking, and analytics — all sharing one unified dashboard and guest database.</p> </div> <div class="module-cards"> <div class="module-card mod-hotel laser-widget"> <div class="module-icon icon-hotel">🏨</div> <div class="mod-name">Hotel &amp; Rooms</div> <div class="mod-desc">Full property management with triple booking engine, KYC, housekeeping, and car parking.</div> <div class="mod-features"> <div class="mod-feat mod-feat-hotel">Daily / Hourly / Monthly bookings native</div> <div class="mod-feat mod-feat-hotel">Guest self-service portal with QR check-in</div> <div class="mod-feat mod-feat-hotel">Delayed checkout tracking and management</div> <div class="mod-feat mod-feat-hotel">Multi-property command centre dashboard</div> </div> <div class="mod-badge">✦ Core Module</div> </div> <div class="module-card mod-restaurant laser-widget"> <div class="module-icon icon-restaurant">🍽️</div> <div class="mod-name">Restaurant &amp; Café</div> <div class="mod-desc">Full POS with KOT, live kitchen orders, and room-charge sync — eliminating manual billing entirely.</div> <div class="mod-features"> <div class="mod-feat mod-feat-restaurant">KOT auto-print to kitchen on order</div> <div class="mod-feat mod-feat-restaurant">Dine-In / Takeaway / Room Delivery modes</div> <div class="mod-feat mod-feat-restaurant">Auto room-charge sync on guest order</div> <div class="mod-feat mod-feat-restaurant">Ingredient inventory with waste tracking</div> </div> </div> <div class="module-card mod-bar laser-widget"> <div class="module-icon icon-bar">🍺</div> <div class="mod-name">Bar &amp; Lounge</div> <div class="mod-desc">Liquor POS with alcohol category separation, variant sizes, and preloaded Indian bar catalogue.</div> <div class="mod-features"> <div class="mod-feat mod-feat-bar">Alcohol / Non-Alcohol category separation</div> <div class="mod-feat mod-feat-bar">Pint / Large / Nip / Bottle size variants</div> <div class="mod-feat mod-feat-bar">Preloaded Indian liquor catalogue (Seed Data)</div> <div class="mod-feat mod-feat-bar">Table-wise order and billing management</div> </div> </div> <div class="module-card mod-banquet laser-widget"> <div class="module-icon icon-banquet">🎪</div> <div class="mod-name">Banquet &amp; Events</div> <div class="mod-desc">Full BEO creation with venue management, package selection, and auto-generated event invoices.</div> <div class="mod-features"> <div class="mod-feat mod-feat-banquet">BEO (Banquet Event Order) creation</div> <div class="mod-feat mod-feat-banquet">Venue, package, and decoration pricing</div> <div class="mod-feat mod-feat-banquet">Silver / Gold / Platinum preset packages</div> <div class="mod-feat mod-feat-banquet">Date blocking to prevent double-booking</div> </div> </div> <div class="module-card mod-resort laser-widget"> <div class="module-icon icon-resort">🌴</div> <div class="mod-name">Resort Operations</div> <div class="mod-desc">Extended property management for resorts with activity booking, day-use passes, and zone-wise POS.</div> <div class="mod-features"> <div class="mod-feat mod-feat-resort">Activity &amp; amenity package bundling</div> <div class="mod-feat mod-feat-resort">Multi-zone POS (pool, spa, restaurant)</div> <div class="mod-feat mod-feat-resort">Day-entry / visitor pass billing</div> <div class="mod-feat mod-feat-resort">Revenue breakdown per resort zone</div> </div> </div> <div class="module-card mod-unified laser-widget"> <div class="module-icon icon-unified">⚡</div> <div class="mod-name">Multi-Vendor Platform</div> <div class="mod-desc">Each vendor gets an isolated workspace. Run 1 or all 5 modules. Multiple outlets per module. One login.</div> <div class="mod-features"> <div class="mod-feat" style="color:var(--gold-bright)">100% data isolation per vendor</div> <div class="mod-feat" style="color:var(--gold-bright)">Unlimited outlets per business module</div> <div class="mod-feat" style="color:var(--gold-bright)">White-label website per outlet or vendor</div> <div class="mod-feat" style="color:var(--gold-bright)">Super-admin aggregate analytics</div> </div> <div class="mod-badge">✦ Platform Core</div> </div> </div>
</section> <!-- ══ PROBLEM ══ -->
<section class="problem"> <div class="problem-inner"> <div > <span class="label" style="color:var(--electric)">The Problem We Solve</span> </div> <div class="problem-grid"> <div class="problem-left"> <h2 class="display display-md " style="color:var(--ink)">The Fragmentation<br><em style="color:var(--electric);font-style:italic">Trap.</em></h2> <p >Indian hospitality businesses manage 4–5 separate tools — Excel for bookings, WhatsApp for orders, a standalone POS, a separate accounting system. The result is 25% of profit quietly disappearing between the cracks.</p> <div class="problem-stat "> <div class="problem-stat-num">₹</div> <div class="problem-stat-text"> <strong>Real money is disappearing every month.</strong> Restaurant orders not charged to rooms. Bar bills forgotten at checkout. Inventory untracked. Staff dependency creating operational fragility. PixelGo closes every one of these gaps. </div> </div> </div> <div class="problem-right"> <div class="pain-card laser-widget"> <div class="pain-icon pi-1">💸</div> <div class="pain-body"> <h4>Revenue Leakage Between Departments</h4> <p>Money disappears between restaurant POS and front desk. A guest orders food, it never gets added to their room bill. Multiplied across 30 guests — it's significant daily loss.</p> </div> </div> <div class="pain-card laser-widget"> <div class="pain-icon pi-2">🕳️</div> <div class="pain-body"> <h4>Zero Real-Time Visibility</h4> <p>Owners ask "where am I losing money?" and get no answer. Legacy tools show total sales — not real profit, not waste, not pilferage. Every decision is a guess.</p> </div> </div> <div class="pain-card laser-widget"> <div class="pain-icon pi-3">👤</div> <div class="pain-body"> <h4>Dangerous Staff Dependency</h4> <p>Operations collapse when a key staff member leaves. The process lives in people's heads — not in systems. PixelGo embeds the process in software, not in individuals.</p> </div> </div> </div> </div> </div>
</section> <!-- ══ FEATURES ══ -->
<section class="features-redesign-section" id="features">
  <div class="features-redesign-inner">
    <div class="features-redesign-header" style="text-align: center; max-width: 820px; margin: 0 auto 3.5rem auto;">
      <span class="label" style="color:var(--electric); display:inline-block; margin-bottom:10px;">Platform Capabilities</span>
      <h2 class="display display-lg" style="color:#FFF; text-align: center; margin-left: auto; margin-right: auto;">Everything Your Hotel Needs.<br><em style="color:var(--gold)">Built From Scratch.</em></h2>
      <p style="color:var(--muted); max-width:680px; margin: 1rem auto 0; line-height: 1.7; font-size: 1.1rem; text-align: center;">Unlike generic tools patched over decades, PixelGo is engineered specifically for Indian hospitality with real-time sync, multi-vendor isolation, and triple-threat booking native to the core engine.</p>
    </div>

    <div class="feature-cards-track" id="featureCardsTrack">
      <!-- Card 1: Booking Engine -->
      <div class="feature-box-card gsap-feature-card">
        <div class="feature-box-grid">
          <div class="feature-box-content">
            <span class="label" style="color:var(--electric)">Core Differentiator</span>
            <h3 class="feature-box-title"><em>Triple-Threat</em><br>Booking Engine</h3>
            <p class="feature-box-desc">Unlike competitors that patch hourly logic on top of daily-only code, PixelGo was built from day one to handle all three booking modes natively in the same calendar — zero workarounds, zero edge cases.</p>
            <div class="feat-points">
              <div class="feat-point">
                <div class="feat-point-icon">🗓️</div>
                <div class="feat-point-text"><h4>Daily Booking</h4><p>Standard check-in / checkout with auto-GST, full invoice, and guest portal access.</p></div>
              </div>
              <div class="feat-point">
                <div class="feat-point-icon">⏱️</div>
                <div class="feat-point-text"><h4>Hourly Booking</h4><p>Grace buffers, auto-pricing, room readiness tracking. Captures transit guests and day-use — pure new revenue.</p></div>
              </div>
              <div class="feat-point">
                <div class="feat-point-icon">📅</div>
                <div class="feat-point-text"><h4>Monthly Booking</h4><p>Long-stay logic for service apartments. Auto-rent cycles and monthly invoice generation built in.</p></div>
              </div>
            </div>
          </div>
          <div class="feature-box-visual">
            <div class="booking-engine-vis">
              <div class="booking-types">
                <div class="booking-type bt-daily active" style="cursor:pointer" onclick="switchBookingType('daily', this)">
                  <span class="bt-icon">🗓️</span>
                  <span class="bt-name">Daily</span>
                  <span class="bt-desc">Standard stays</span>
                </div>
                <div class="booking-type bt-hourly" style="cursor:pointer" onclick="switchBookingType('hourly', this)">
                  <span class="bt-icon">⏱️</span>
                  <span class="bt-name">Hourly</span>
                  <span class="bt-desc">Grace buffers</span>
                </div>
                <div class="booking-type bt-monthly" style="cursor:pointer" onclick="switchBookingType('monthly', this)">
                  <span class="bt-icon">📅</span>
                  <span class="bt-name">Monthly</span>
                  <span class="bt-desc">Long-stay lease</span>
                </div>
              </div> 
              <div style="font-size:0.65rem;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.1em;font-weight:500">Smart Calendar — Week View</div> 
              <div class="calendar-strip" id="calendarStrip">
                <div class="cal-day booked">
                  <div class="cal-d">Mon</div>
                  <div class="cal-n">14</div>
                  <div class="cal-label">Daily</div>
                </div>
                <div class="cal-day booked booked-gold">
                  <div class="cal-d">Tue</div>
                  <div class="cal-n">15</div>
                  <div class="cal-label">2h Hourly</div>
                </div>
                <div class="cal-day">
                  <div class="cal-d" style="color:var(--muted)">Wed</div>
                  <div class="cal-n">16</div>
                </div>
                <div class="cal-day booked">
                  <div class="cal-d">Thu</div>
                  <div class="cal-n">17</div>
                  <div class="cal-label">Daily</div>
                </div>
                <div class="cal-day booked" style="background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))">
                  <div class="cal-d">Fri</div>
                  <div class="cal-n">18</div>
                  <div class="cal-label">Monthly</div>
                </div>
              </div>
              <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap">
                <div style="background:rgba(76,111,255,0.15);border:1px solid rgba(76,111,255,0.3);border-radius:6px;padding:5px 10px;font-size:0.65rem;color:var(--electric)">Competitor: Daily Only ✗</div>
                <div style="background:rgba(0,212,168,0.12);border:1px solid rgba(0,212,168,0.25);border-radius:6px;padding:5px 10px;font-size:0.65rem;color:var(--mint)">PixelGo: All 3 Native ✓</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2: POS Sync -->
      <div class="feature-box-card gsap-feature-card">
        <div class="feature-box-grid">
          <div class="feature-box-content">
            <span class="label" style="color:var(--mint)">Zero Revenue Leakage</span>
            <h3 class="feature-box-title">POS ↔ Room<br><em>Perfect Sync</em></h3>
            <p class="feature-box-desc">The moment a guest orders food at the restaurant, the charge automatically appears on their room invoice. Bar bills, room delivery, minibar — all flow to one final checkout bill. No manual entry. No forgotten charges.</p>
            <div class="feat-points">
              <div class="feat-point">
                <div class="feat-point-icon">🔗</div>
                <div class="feat-point-text"><h4>Real-Time Charge Push</h4><p>Restaurant order → POS bill → Room invoice. Happens in milliseconds, not at checkout.</p></div>
              </div>
              <div class="feat-point">
                <div class="feat-point-icon">🧾</div>
                <div class="feat-point-text"><h4>Single Final Invoice</h4><p>Guests see one clean bill: Room + Restaurant + Bar + Room Service. No reconciliation needed.</p></div>
              </div>
              <div class="feat-point">
                <div class="feat-point-icon">💰</div>
                <div class="feat-point-text"><h4>Split Payment Option</h4><p>Guests can pay room bill separately or split across F&B items. Full flexibility, zero complexity for staff.</p></div>
              </div>
            </div>
          </div>
          <div class="feature-box-visual">
            <div class="pos-sync-vis">
              <div style="font-size:0.65rem;color:var(--muted);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.1em;font-weight:500">Live Sync Flow</div>
              <div class="sync-nodes">
                <div class="sync-node" id="nodeRestaurant">
                  <span class="sync-node-name">🍽️ Restaurant</span>
                  <span class="sync-node-sub">Order placed</span>
                </div>
                <div class="sync-connector" id="connector1"></div>
                <div class="sync-node" id="nodePOS">
                  <span class="sync-node-name">⚡ POS</span>
                  <span class="sync-node-sub">Bill created</span>
                </div>
                <div class="sync-connector" id="connector2"></div>
                <div class="sync-node" id="nodeRoom">
                  <span class="sync-node-name">🏨 Room</span>
                  <span class="sync-node-sub">Auto-charged</span>
                </div>
              </div>
              <div class="sync-receipt" style="margin-top:14px">
                <div style="font-size:0.65rem;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.08em;font-weight:500">Room Invoice — Hans Ojha · Room 201</div>
                <div class="receipt-row"><span>Room charges (2 nights)</span><span>₹2,242</span></div>
                <div class="receipt-row sync-item" id="receiptFood" style="display:none"><span>Restaurant — Butter Chicken, Naan</span><span>₹425</span></div>
                <div class="receipt-row sync-item" id="receiptDrink" style="display:none"><span>Bar — Kingfisher Premium ×2</span><span>₹400</span></div>
                <div class="receipt-row"><span>Room Service — Breakfast</span><span>₹180</span></div>
                <div class="receipt-row"><span>GST (12%)</span><span>₹393</span></div>
                <div class="receipt-row total"><span>Total Due</span><span id="receiptTotal">₹2,815</span></div>
              </div>
              <div class="sync-badge">
                <span class="sync-dot-live"></span> Syncing in real-time
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3: Multi-Vendor Architecture -->
      <div class="feature-box-card gsap-feature-card">
        <div class="feature-box-grid">
          <div class="feature-box-content">
            <span class="label" style="color:var(--gold)">Platform Architecture</span>
            <h3 class="feature-box-title">Multi-Vendor.<br><em>Infinitely</em> Scalable.</h3>
            <p class="feature-box-desc">PixelGo is a true multi-tenant SaaS. Each vendor gets a completely isolated workspace — their own data, staff, inventory, websites, and analytics. No cross-contamination. No shared credentials.</p>
            <div class="feat-points">
              <div class="feat-point">
                <div class="feat-point-icon">🏢</div>
                <div class="feat-point-text"><h4>Isolated Vendor Workspaces</h4><p>Hotel A staff can never see Hotel B data. 100% data isolation enforced at the database level.</p></div>
              </div>
              <div class="feat-point">
                <div class="feat-point-icon">🌐</div>
                <div class="feat-point-text"><h4>White-Label Guest Portals</h4><p>Each vendor gets booking.theirhotelname.com — their logo, their brand, their guest relationship.</p></div>
              </div>
              <div class="feat-point">
                <div class="feat-point-icon">📊</div>
                <div class="feat-point-text"><h4>Super-Admin Overview</h4><p>Platform owner sees aggregate analytics across all vendors. Revenue, occupancy, and growth — all in one view.</p></div>
              </div>
            </div>
          </div>
          <div class="feature-box-visual">
            <div class="vendor-vis">
              <div style="font-size:0.65rem;color:var(--muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.1em;font-weight:500">Platform Architecture Layers</div>
              <div class="vendor-layers">
                <div class="v-layer vl-1" id="layerSuper">
                  <div class="vl-dot"></div>
                  <div><div class="vl-name">Super Admin</div><div class="vl-desc">Platform owner — all vendors, aggregate analytics</div></div>
                  <div class="vl-tag">L1</div>
                </div>
                <div class="v-layer vl-2" id="layerVendor">
                  <div class="vl-dot"></div>
                  <div><div class="vl-name">Vendor Admin</div><div class="vl-desc">Hotel owner — isolated workspace, all their modules</div></div>
                  <div class="vl-tag">L2</div>
                </div>
                <div class="v-layer vl-3" id="layerModule">
                  <div class="vl-dot"></div>
                  <div><div class="vl-name">Business Modules</div><div class="vl-desc">Hotel / Restaurant / Bar / Resort / Banquet</div></div>
                  <div class="vl-tag">L3</div>
                </div>
                <div class="v-layer vl-4" id="layerStaff">
                  <div class="vl-dot"></div>
                  <div><div class="vl-name">Role-Based Staff</div><div class="vl-desc">Reception / Kitchen / Housekeeping / Manager</div></div>
                  <div class="vl-tag">L4</div>
                </div>
              </div>
              <div class="vendor-biz-row">
                <span class="biz-pill bp-hotel">🏨 Hotel</span>
                <span class="biz-pill bp-rest">🍽️ Restaurant</span>
                <span class="biz-pill bp-bar">🍺 Bar</span>
                <span class="biz-pill bp-banquet">🎪 Banquet</span>
                <span class="biz-pill bp-resort">🌴 Resort</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="feature-mobile-controls">
      <span class="feat-dot active" onclick="goToFeatureCard(0)"></span>
      <span class="feat-dot" onclick="goToFeatureCard(1)"></span>
      <span class="feat-dot" onclick="goToFeatureCard(2)"></span>
    </div>
  </div>
</section>
<!-- ══ COMPARISON ══ -->
<section class="comparison" id="comparison"> <div class="comparison-bg"></div> <div class="comparison-inner"> <div class="comparison-header"> <span class="label ">Why Operators Switch</span> <h2 class="display display-md ">Legacy tools vs.<br><em class="gold">PixelGo HMS</em></h2> <p class="muted " style="margin-top:1rem">eZee and Hotelogix were built 15 years ago for daily bookings only. They patch new features on old foundations. PixelGo was designed from scratch for how Indian hospitality actually works.</p> </div> <div style="overflow-x:auto"> <table class="comp-table"> <thead> <tr> <th class="th-feature">Feature</th> <th class="th-legacy">eZee / Hotelogix</th> <th class="th-legacy">Little Hotelier</th> <th class="th-pixelgo"> <div style="font-size:0.9rem;font-weight:700">PixelGo HMS</div> <div class="th-pixelgo-badge"><span class="pixelgo-star">★</span><span style="font-size:0.7rem;color:var(--gold)">India's #1</span></div> </th> </tr> </thead> <tbody> <tr> <td><div class="comp-feature">Daily / Hourly / Monthly Booking</div><div class="comp-sub">Native in one engine</div></td> <td class="comp-legacy"><span class="check-partial">~</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">Native Restaurant POS</div><div class="comp-sub">KOT + room sync</div></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">Bar / Liquor Operations</div><div class="comp-sub">Alcohol inventory + POS</div></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">Banquet / Events BEO</div><div class="comp-sub">Venue, packages, catering</div></td> <td class="comp-legacy"><span class="check-partial">~</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">Resort Module</div><div class="comp-sub">Activities, day-use, zone POS</div></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">Multi-Vendor SaaS</div><div class="comp-sub">Isolated vendor workspaces</div></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">POS ↔ Room Invoice Sync</div><div class="comp-sub">Real-time, automatic</div></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">Flutter Mobile App</div><div class="comp-sub">Full operations on phone</div></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-legacy"><span class="check-partial">~</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">White-Label Guest Website</div><div class="comp-sub">Custom domain + branding</div></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> <tr> <td><div class="comp-feature">India-Specific</div><div class="comp-sub">GST, UPI, Aadhaar KYC, INR</div></td> <td class="comp-legacy"><span class="check-partial">~</span></td> <td class="comp-legacy"><span class="check-no">✗</span></td> <td class="comp-pg"><span class="check-yes">✓</span></td> </tr> </tbody> <tfoot> <tr class="comp-btn-row-desktop"> <td style="border:none; background:transparent;"></td> <td style="border:none; background:transparent;"></td> <td style="border:none; background:transparent;"></td> <td class="comp-pg" style="text-align:center;"> <a href="{{ route('vendor.request') }}" style="display:inline-block;background:#4C6FFF;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.95rem;box-shadow:0 6px 20px rgba(76,111,255,0.4);white-space:nowrap;transition:all 0.3s ease;">Get Started Free</a> </td> </tr> </tfoot> </table> </div> <div style="margin-top:1rem;font-size:0.74rem;color:var(--muted);text-align:center">✓ Fully supported · ~ Partial / requires add-on · ✗ Not supported</div> </div>
<div class="comp-btn-mobile" style="text-align:center;margin-top:1.5rem"><a href="{{ route('vendor.request') }}" style="display:inline-block;background:#4C6FFF;color:#fff;padding:12px 32px;border-radius:8px;text-decoration:none;font-weight:600;font-size:1rem">Get Started Free</a></div></section> <!-- ══ MOBILE APP ══ -->
<section class="mobile" id="mobile"> <div class="mobile-inner"> <div class="mobile-content"> <span class="label mobile-label ">Flutter Mobile App</span> <h2 class="display display-lg ">Your Hotel in<br><em class="gold">Your Pocket</em></h2> <p >The PixelGo Flutter app brings full hotel operations to your smartphone. Not just a dashboard — real actions: take bookings, manage POS, check staff attendance, and track live analytics from anywhere.</p> <div class="mobile-feats"> <div class="mob-feat "> <span class="mob-feat-icon">📊</span> <div class="mob-feat-name">Live Dashboard</div> <div class="mob-feat-desc">Real-time occupancy, revenue, and booking counts at a glance</div> </div> <div class="mob-feat "> <span class="mob-feat-icon">🛎️</span> <div class="mob-feat-name">Booking Management</div> <div class="mob-feat-desc">Create, edit, and check-in guests directly from the app</div> </div> <div class="mob-feat "> <span class="mob-feat-icon">🍽️</span> <div class="mob-feat-name">POS Operations</div> <div class="mob-feat-desc">Place orders, print KOT via Bluetooth, and manage payments</div> </div> <div class="mob-feat "> <span class="mob-feat-icon">📈</span> <div class="mob-feat-name">Analytics &amp; Reports</div> <div class="mob-feat-desc">Revenue trends, occupancy rates, and staff performance metrics</div> </div> <div class="mob-feat "> <span class="mob-feat-icon">👥</span> <div class="mob-feat-name">Staff &amp; HRM</div> <div class="mob-feat-desc">Attendance tracking, role management, and performance data</div> </div> <div class="mob-feat "> <span class="mob-feat-icon">⚡</span> <div class="mob-feat-name">Quick Actions</div> <div class="mob-feat-desc">Banquet booking, parking, housekeeping status in one tap</div> </div> </div> </div> <div class="mobile-phone-wrap"> <div class="phone-glow"></div> <div class="phone-frame"> <div class="phone-notch"></div>          <div class="phone-screen" id="phoneAppScreen">
            <div class="phone-screen-content" id="phoneAppContent">
              <div class="phone-header">
                <div class="phone-logo">PixelGo</div>
                <div class="phone-notif">🔔</div>
              </div>
              <div class="phone-metrics">
                <div class="ph-metric"><div class="ph-num" style="color:var(--electric)">47</div><div class="ph-lbl">Active Bookings</div></div>
                <div class="ph-metric"><div class="ph-num" style="color:var(--mint)">20</div><div class="ph-lbl">Rooms Available</div></div>
                <div class="ph-metric"><div class="ph-num" style="color:var(--gold-bright)">₹3.2L</div><div class="ph-lbl">Month Revenue</div></div>
                <div class="ph-metric"><div class="ph-num" style="color:#FF6B8A">34</div><div class="ph-lbl">Delayed CO</div></div>
              </div>
              <div class="phone-actions">
                <div class="ph-action" style="border:1px solid rgba(76,111,255,0.3);background:rgba(76,111,255,0.1)"><span class="ph-action-icon">📋</span>Book Room</div>
                <div class="ph-action"><span class="ph-action-icon">🍽️</span>POS</div>
                <div class="ph-action"><span class="ph-action-icon">📊</span>Reports</div>
                <div class="ph-action"><span class="ph-action-icon">👤</span>Staff</div>
              </div>
              <div style="font-size:0.55rem;color:var(--muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.08em">Recent Bookings</div>
              <div class="phone-bookings">
                <div class="ph-book-row">
                  <div><div class="ph-book-name">Nitesh S.</div><div class="ph-book-sub">Room 201 · Daily</div></div>
                  <span class="ph-book-status status-in">Checked In</span>
                </div>
                <div class="ph-book-row">
                  <div><div class="ph-book-name">Ankit V.</div><div class="ph-book-sub">Suite A · Monthly</div></div>
                  <span class="ph-book-status status-pending">Pending CI</span>
                </div>
                <div class="ph-book-row">
                  <div><div class="ph-book-name">Priya M.</div><div class="ph-book-sub">Room 105 · 2h</div></div>
                  <span class="ph-book-status status-delayed">Late CO</span>
                </div>
              </div>
            </div>
          </div> </div> </div> </div>
</section> <!-- ══ BLOG ══ -->
<section class="home-blog-section" id="home-blog" style="padding: 6rem 0; background: #0b0f20; position: relative; border-top: 1px solid rgba(255,255,255,0.06); border-bottom: 1px solid rgba(255,255,255,0.06);">
  <div class="home-blog-inner" style="max-width: 1200px; margin: 0 auto; padding: 0 24px;">
    <div class="home-blog-header" style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem; flex-wrap: wrap; gap: 1.5rem;">
      <div>
        <span class="label" style="color:var(--gold-bright, #ffd700); font-size:0.75rem; text-transform:uppercase; letter-spacing:0.12em; font-weight:700;">Insights &amp; Engineering</span>
        <h2 class="display display-md" style="color:#FFF; font-size:2.4rem; font-weight:700; margin-top:0.5rem;">Hospitality <em style="color:var(--gold, #c9a84c); font-style:italic;">Playbooks</em> &amp; Tech Notes</h2>
        <p style="color:var(--muted, #8b92b0); font-size:1.05rem; max-width:600px; margin-top:0.5rem; line-height:1.6;">Deep-dive guides on revenue optimization, hotel automation, multi-vendor SaaS scaling, and GST billing mastery.</p>
      </div>
      <div>
        <a href="{{ route('blog.index') }}" class="btn-primary" style="display:inline-flex; align-items:center; gap:8px; padding:12px 28px; background:linear-gradient(135deg, #4C6FFF, #3b5bdb); color:#FFF !important; border-radius:10px; font-weight:600; text-decoration:none; box-shadow:0 6px 20px rgba(76,111,255,0.3); transition:all 0.3s ease;">Explore All →</a>
      </div>
    </div>

    <div class="home-blog-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
      <!-- Blog Card 1 -->
      <a href="{{ route('blog.index') }}" class="home-blog-card" style="background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 1.75rem; text-decoration: none; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.3s ease; position: relative; overflow: hidden;">
        <div>
          <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="background: rgba(76,111,255,0.15); color: #6EA0FF; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.08em;">Operations</span>
            <span style="color: var(--muted, #8b92b0); font-size: 0.8rem;">5 min read</span>
          </div>
          <h3 style="color: #FFF; font-size: 1.3rem; font-weight: 700; line-height: 1.4; margin-bottom: 0.75rem;">Why Hourly Bookings Are the Hidden Profit Center of Indian Hotels</h3>
          <p style="color: var(--muted, #8b92b0); font-size: 0.95rem; line-height: 1.6;">How smart grace buffers, automated cleaning readiness alerts, and dynamic hourly pricing increase room revenue by 35% without adding overhead.</p>
        </div>
        <div style="margin-top: 1.5rem; display: flex; align-items: center; gap: 6px; color: var(--gold-bright, #ffd700); font-weight: 600; font-size: 0.9rem;">
          Read Playbook <span>→</span>
        </div>
      </a>

      <!-- Blog Card 2 -->
      <a href="{{ route('blog.index') }}" class="home-blog-card" style="background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 1.75rem; text-decoration: none; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.3s ease; position: relative; overflow: hidden;">
        <div>
          <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="background: rgba(0,212,168,0.15); color: #00D4A8; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.08em;">Tech Architecture</span>
            <span style="color: var(--muted, #8b92b0); font-size: 0.8rem;">7 min read</span>
          </div>
          <h3 style="color: #FFF; font-size: 1.3rem; font-weight: 700; line-height: 1.4; margin-bottom: 0.75rem;">Eliminating Revenue Leakage: POS to Room Charge Real-Time Sync</h3>
          <p style="color: var(--muted, #8b92b0); font-size: 0.95rem; line-height: 1.6;">A technical breakdown of how our event-driven architecture pushes restaurant KOT and bar charges directly to master room invoices in milliseconds.</p>
        </div>
        <div style="margin-top: 1.5rem; display: flex; align-items: center; gap: 6px; color: var(--gold-bright, #ffd700); font-weight: 600; font-size: 0.9rem;">
          Read Tech Note <span>→</span>
        </div>
      </a>

      <!-- Blog Card 3 -->
      <a href="{{ route('blog.index') }}" class="home-blog-card" style="background: rgba(255,255,255,0.025); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 1.75rem; text-decoration: none; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.3s ease; position: relative; overflow: hidden;">
        <div>
          <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="background: rgba(201,168,76,0.15); color: #C9A84C; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.08em;">Case Study</span>
            <span style="color: var(--muted, #8b92b0); font-size: 0.8rem;">4 min read</span>
          </div>
          <h3 style="color: #FFF; font-size: 1.3rem; font-weight: 700; line-height: 1.4; margin-bottom: 0.75rem;">From 3 Fragmented Systems to 1 Unified Dashboard: A GM's Journey</h3>
          <p style="color: var(--muted, #8b92b0); font-size: 0.95rem; line-height: 1.6;">Discover how a 45-room multi-outlet hotel in Raipur saved 20+ staff hours weekly and recovered ₹40,000 in unbilled restaurant orders during their first 30 days.</p>
        </div>
        <div style="margin-top: 1.5rem; display: flex; align-items: center; gap: 6px; color: var(--gold-bright, #ffd700); font-weight: 600; font-size: 0.9rem;">
          Read Case Study <span>→</span>
        </div>
      </a>
    </div>
  </div>
</section> <!-- ══ TESTIMONIALS ══ -->
<section class="testimonials"> <div class="testimonials-bg"></div> <div class="testi-inner"> <div class="testi-header"> <span class="label ">What Hoteliers Say</span> <h2 class="display display-md " style="color:var(--white)">Trusted by<br><em class="gold">Modern Operators</em></h2> </div> <div class="testi-grid"> <div class="testi-card laser-widget"> <div class="testi-quote">"</div> <p class="testi-text">We switched from eZee six months ago. The difference is night and day — our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone that was previously being missed.</p> <div class="testi-author"> <div class="testi-avatar">HO</div> <div> <div class="testi-name">Hans Ojha</div> <div class="testi-role">Owner, HRG Hospitality Group, Raipur</div> <div class="testi-stars">★★★★★</div> </div> </div> </div> <div class="testi-card laser-widget"> <div class="testi-quote">"</div> <p class="testi-text">We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems and one very stressed manager. Now everything is one screen. Banquet invoices, food orders, room bills — all in one place.</p> <div class="testi-author"> <div class="testi-avatar" style="background:linear-gradient(135deg,var(--gold),var(--gold-bright));color:var(--ink)">RS</div> <div> <div class="testi-name">Rajesh Sharma</div> <div class="testi-role">GM, The Grand Residency, Nagpur</div> <div class="testi-stars">★★★★★</div> </div> </div> </div> <div class="testi-card laser-widget"> <div class="testi-quote">"</div> <p class="testi-text">The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer and auto-pricing logic is something no other HMS in India offers natively.</p> <div class="testi-author"> <div class="testi-avatar" style="background:linear-gradient(135deg,var(--mint),var(--cyan));color:var(--ink)">PK</div> <div> <div class="testi-name">Pankaj Kumar</div> <div class="testi-role">Owner, Shiv Palace Hotels, Indore</div> <div class="testi-stars">★★★★★</div> </div> </div> </div> </div> </div>
</section> <!-- ══ CTA ══ -->
<section class="cta"> <div class="cta-bg-orb"></div> <div class="cta-gold-line"></div> <div class="cta-inner"> <div class="cta-eyebrow"><span class="label ">Get Started Today</span></div> <h2 > Stop Losing Money<br> to <em>Fragmented</em> Systems. </h2> <p class="cta-sub ">PixelGo HMS replaces 5 disconnected tools with one intelligent platform. Setup takes under 30 minutes. Your first booking can be live today.</p> <div class="cta-actions "> <a href="#" class="btn-cta btn-cta-primary">Start Free Trial →</a> <a href="#" class="btn-cta btn-cta-gold">Book a Demo</a> </div> <div class="cta-note ">No credit card required · 14-day free trial · Full access to all 5 modules</div> </div>
</section>
    @include($activeTemplate . 'partials.footer')<script>
window.addEventListener('scroll',function(){
    var n=document.querySelector('nav');
    if(n&&window.scrollY>10){
        n.style.background='rgba(8,11,24,0.88)';
        n.style.backdropFilter='blur(16px)';
        n.style.borderColor='rgba(255,255,255,0.07)';
    }else if(n){
        n.style.background='';
        n.style.backdropFilter='';
        n.style.borderColor='transparent';
    }
    const progressBar = document.getElementById('progress-bar');
    const scrolled = window.scrollY || 0;
    const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
    if (progressBar) {
        progressBar.style.width = maxScroll > 0 ? ((scrolled / maxScroll) * 100) + '%' : '0%';
    }
});

// ── HERO WIDGET INTERACTIVE TAB SWITCHER ──
const heroTabData = {
  hotel: {
    metrics: `
      <div class="mock-metric"><div class="mock-metric-num m-blue">34</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-gold">30</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-green">47</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-red">20</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
    `,
    grid: `
      <div class="mock-bookings">
        <div class="mock-section-title">Active Bookings</div>
        <div class="mock-row">
          <div><div class="mock-row-name">Nitesh Sharma</div><div class="mock-row-sub">Room 201 · Jan 18</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,121</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Ankit Verma</div><div class="mock-row-sub">Suite A · Jan 20</div></div>
          <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹19,057</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 105 · 14:00</div></div>
          <div style="text-align:right"><div class="mock-tag tag-hourly">2h Hourly</div><div class="mock-amount" style="margin-top:3px">₹446</div></div>
        </div>
      </div>
      <div class="mock-chart-box">
        <div class="mock-section-title">Revenue (INR)</div>
        <div class="mock-bars">
          <div class="mock-bar bar-1"></div>
          <div class="mock-bar bar-2"></div>
          <div class="mock-bar bar-3"></div>
          <div class="mock-bar bar-4"></div>
          <div class="mock-bar bar-5"></div>
          <div class="mock-bar bar-6"></div>
        </div>
        <div class="mock-chart-labels">
          <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
        </div>
      </div>
    `,
    status: `
      <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Restaurant POS</strong>3 live orders</div></div>
      <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Bar Operations</strong>Table 9 pending</div></div>
      <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Event BEO</strong>Hans Wedding</div></div>
    `
  },
  restaurant: {
    metrics: `
      <div class="mock-metric"><div class="mock-metric-num m-blue">12</div><div class="mock-metric-lbl">Live<br>Orders</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-gold">8</div><div class="mock-metric-lbl">KOT<br>Pending</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-green">14</div><div class="mock-metric-lbl">Tables<br>Occupied</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-red">95%</div><div class="mock-metric-lbl">Kitchen<br>Efficiency</div></div>
    `,
    grid: `
      <div class="mock-bookings">
        <div class="mock-section-title">Live Kitchen Orders</div>
        <div class="mock-row">
          <div><div class="mock-row-name">Table 3 · KOT 244</div><div class="mock-row-sub">Butter Chicken, Naan</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily" style="background:rgba(0,212,168,0.2);color:var(--mint)">KOT Live</div><div class="mock-amount" style="margin-top:3px">₹425</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Room 204 · Service</div><div class="mock-row-sub">Club Sandwich, Coffee</div></div>
          <div style="text-align:right"><div class="mock-tag tag-hourly" style="background:rgba(76,111,255,0.2);color:var(--electric)">Room Push</div><div class="mock-amount" style="margin-top:3px">₹280</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Table 5 · KOT 245</div><div class="mock-row-sub">Dal Makhani, Roti x4</div></div>
          <div style="text-align:right"><div class="mock-tag tag-monthly" style="background:rgba(201,168,76,0.2);color:var(--gold-bright)">KOT Prep</div><div class="mock-amount" style="margin-top:3px">₹310</div></div>
        </div>
      </div>
      <div class="mock-chart-box">
        <div class="mock-section-title">Orders by Hour</div>
        <div class="mock-bars">
          <div class="mock-bar bar-1" style="height:30%;background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))"></div>
          <div class="mock-bar bar-2" style="height:55%;background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))"></div>
          <div class="mock-bar bar-3" style="height:90%;background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))"></div>
          <div class="mock-bar bar-4" style="height:80%;background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))"></div>
          <div class="mock-bar bar-5" style="height:45%;background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))"></div>
          <div class="mock-bar bar-6" style="height:25%;background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))"></div>
        </div>
        <div class="mock-chart-labels">
          <span>12p</span><span>2p</span><span>4p</span><span>6p</span><span>8p</span><span>10p</span>
        </div>
      </div>
    `,
    status: `
      <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Kitchen Status</strong>Online · Active</div></div>
      <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Auto Room Sync</strong>Connected</div></div>
      <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Thermal Printer</strong>Ready (Mum Kitchen)</div></div>
    `
  },
  bar: {
    metrics: `
      <div class="mock-metric"><div class="mock-metric-num m-blue">18</div><div class="mock-metric-lbl">Liquors<br>On Tap</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-gold">5</div><div class="mock-metric-lbl">Tables<br>Active</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-green">₹14,200</div><div class="mock-metric-lbl">Bar Sales<br>Today</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-red">3</div><div class="mock-metric-lbl">Bartenders<br>Active</div></div>
    `,
    grid: `
      <div class="mock-bookings">
        <div class="mock-section-title">Active Table Bills</div>
        <div class="mock-row">
          <div><div class="mock-row-name">Table 12 · Bill 102</div><div class="mock-row-sub">Kingfisher Pint x4</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily" style="background:rgba(255,139,0,0.2);color:var(--gold-bright)">Drinks Served</div><div class="mock-amount" style="margin-top:3px">₹640</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Table 9 · Bill 103</div><div class="mock-row-sub">Old Monk Large x2</div></div>
          <div style="text-align:right"><div class="mock-tag tag-hourly" style="background:rgba(255,139,0,0.2);color:var(--gold-bright)">New Order</div><div class="mock-amount" style="margin-top:3px">₹360</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Table 2 · Bill 104</div><div class="mock-row-sub">Sula Shiraz Bottle</div></div>
          <div style="text-align:right"><div class="mock-tag tag-monthly" style="background:rgba(255,139,0,0.2);color:var(--gold-bright)">Billed</div><div class="mock-amount" style="margin-top:3px">₹1,800</div></div>
        </div>
      </div>
      <div class="mock-chart-box">
        <div class="mock-section-title">Bar Hourly Sales</div>
        <div class="mock-bars">
          <div class="mock-bar bar-1" style="height:15%;background:linear-gradient(180deg,var(--gold-bright),rgba(201,168,76,0.3))"></div>
          <div class="mock-bar bar-2" style="height:35%;background:linear-gradient(180deg,var(--gold-bright),rgba(201,168,76,0.3))"></div>
          <div class="mock-bar bar-3" style="height:60%;background:linear-gradient(180deg,var(--gold-bright),rgba(201,168,76,0.3))"></div>
          <div class="mock-bar bar-4" style="height:90%;background:linear-gradient(180deg,var(--gold-bright),rgba(201,168,76,0.3))"></div>
          <div class="mock-bar bar-5" style="height:95%;background:linear-gradient(180deg,var(--gold-bright),rgba(201,168,76,0.3))"></div>
          <div class="mock-bar bar-6" style="height:70%;background:linear-gradient(180deg,var(--gold-bright),rgba(201,168,76,0.3))"></div>
        </div>
        <div class="mock-chart-labels">
          <span>6p</span><span>7p</span><span>8p</span><span>9p</span><span>10p</span><span>11p</span>
        </div>
      </div>
    `,
    status: `
      <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Inventory Status</strong>Excise Synced</div></div>
      <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Liquor Catalogue</strong>Indian Preset (Active)</div></div>
      <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Printer Status</strong>Connected (Bar counter)</div></div>
    `
  }
};

function switchHeroTab(tab, tabEl) {
  const tabs = tabEl.parentElement.querySelectorAll('.mock-tab');
  tabs.forEach(t => t.classList.remove('active'));
  tabEl.classList.add('active');

  const metrics = document.getElementById('heroMetrics');
  const grid = document.getElementById('heroGrid');
  const status = document.getElementById('heroStatus');

  [metrics, grid, status].forEach(el => {
    el.style.opacity = 0;
    el.style.transform = 'translateY(8px)';
    el.style.transition = 'opacity 0.2s, transform 0.2s';
  });

  setTimeout(() => {
    metrics.innerHTML = heroTabData[tab].metrics;
    grid.innerHTML = heroTabData[tab].grid;
    status.innerHTML = heroTabData[tab].status;

    [metrics, grid, status].forEach(el => {
      el.style.opacity = 1;
      el.style.transform = 'translateY(0)';
    });
  }, 200);
}

// ── BOOKING ENGINE CALENDAR SWITCHER ──
const bookingCalData = {
  daily: `
    <div class="cal-day booked">
      <div class="cal-d">Mon</div>
      <div class="cal-n">14</div>
      <div class="cal-label">Daily</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Tue</div>
      <div class="cal-n">15</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Wed</div>
      <div class="cal-n">16</div>
    </div>
    <div class="cal-day booked">
      <div class="cal-d">Thu</div>
      <div class="cal-n">17</div>
      <div class="cal-label">Daily</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Fri</div>
      <div class="cal-n">18</div>
    </div>
  `,
  hourly: `
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Mon</div>
      <div class="cal-n">14</div>
    </div>
    <div class="cal-day booked booked-gold">
      <div class="cal-d">Tue</div>
      <div class="cal-n">15</div>
      <div class="cal-label">2h Hourly</div>
    </div>
    <div class="cal-day booked booked-gold" style="background:rgba(201,168,76,0.15)">
      <div class="cal-d">Wed</div>
      <div class="cal-n">16</div>
      <div class="cal-label">3h Transit</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Thu</div>
      <div class="cal-n">17</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Fri</div>
      <div class="cal-n">18</div>
    </div>
  `,
  monthly: `
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Mon</div>
      <div class="cal-n">14</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Tue</div>
      <div class="cal-n">15</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Wed</div>
      <div class="cal-n">16</div>
    </div>
    <div class="cal-day">
      <div class="cal-d" style="color:var(--muted)">Thu</div>
      <div class="cal-n">17</div>
    </div>
    <div class="cal-day booked" style="background:linear-gradient(180deg,var(--mint),rgba(0,212,168,0.3))">
      <div class="cal-d">Fri</div>
      <div class="cal-n">18</div>
      <div class="cal-label">Monthly</div>
    </div>
  `
};

function switchBookingType(type, typeEl) {
  const types = typeEl.parentElement.querySelectorAll('.booking-type');
  types.forEach(t => t.classList.remove('active'));
  typeEl.classList.add('active');

  const strip = document.getElementById('calendarStrip');
  strip.style.opacity = 0;
  strip.style.transition = 'opacity 0.2s';

  setTimeout(() => {
    strip.innerHTML = bookingCalData[type];
    strip.style.opacity = 1;
  }, 200);
}

// ── POS SYNC LOOPING FLOW ANIMATION ──
let syncStep = 0;
const totalEl = document.getElementById('receiptTotal');
const foodEl = document.getElementById('receiptFood');
const drinkEl = document.getElementById('receiptDrink');

const nodeRest = document.getElementById('nodeRestaurant');
const nodePos = document.getElementById('nodePOS');
const nodeRoom = document.getElementById('nodeRoom');

const conn1 = document.getElementById('connector1');
const conn2 = document.getElementById('connector2');

function runSyncAnimation() {
  if (syncStep === 0) {
    foodEl.style.display = 'none';
    drinkEl.style.display = 'none';
    totalEl.textContent = '₹2,815';

    nodeRest.classList.remove('active-glow');
    nodePos.classList.remove('active-glow');
    nodeRoom.classList.remove('active-glow');
    conn1.classList.remove('pulsing');
    conn2.classList.remove('pulsing');

    setTimeout(() => nodeRest.classList.add('active-glow'), 100);
    syncStep = 1;
  } else if (syncStep === 1) {
    conn1.classList.add('pulsing');
    setTimeout(() => {
      nodePos.classList.add('active-glow');
    }, 800);
    syncStep = 2;
  } else if (syncStep === 2) {
    conn2.classList.add('pulsing');
    setTimeout(() => {
      nodeRoom.classList.add('active-glow');
      foodEl.style.display = 'flex';
      drinkEl.style.display = 'flex';
      animatePrice(2815, 3640, 1000);
    }, 800);
    syncStep = 3;
  } else {
    syncStep = 0;
  }
}

function animatePrice(start, end, duration) {
  let startTime = null;
  function step(timestamp) {
    if (!startTime) startTime = timestamp;
    const progress = Math.min((timestamp - startTime) / duration, 1);
    const value = Math.floor(progress * (end - start) + start);
    totalEl.textContent = '₹' + value.toLocaleString();
    if (progress < 1) {
      window.requestAnimationFrame(step);
    }
  }
  window.requestAnimationFrame(step);
}

setInterval(runSyncAnimation, 3000);
setTimeout(runSyncAnimation, 500);

// ── MULTI-VENDOR ARCHITECTURE HIGHLIGHTER ──
let activeLayerIdx = 0;
const layers = ['layerSuper', 'layerVendor', 'layerModule', 'layerStaff'];

function rotateLayerHighlight() {
  layers.forEach(id => {
    const el = document.getElementById(id);
    if (el) el.classList.remove('layer-active');
  });

  const activeEl = document.getElementById(layers[activeLayerIdx]);
  if (activeEl) activeEl.classList.add('layer-active');

  activeLayerIdx = (activeLayerIdx + 1) % layers.length;
}

setInterval(rotateLayerHighlight, 3000);
rotateLayerHighlight();

// ── HERO WIDGET HOTELS DATA & SWITCHER ──
const hotelData = {
  all: {
    metrics: `
      <div class="mock-metric"><div class="mock-metric-num m-blue">34</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-gold">30</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-green">47</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-red">20</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
    `,
    grid: `
      <div class="mock-bookings">
        <div class="mock-section-title">Active Bookings (All Hotels)</div>
        <div class="mock-row">
          <div><div class="mock-row-name">Nitesh Sharma</div><div class="mock-row-sub">Room 201 · Jan 18</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,121</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Ankit Verma</div><div class="mock-row-sub">Suite A · Jan 20</div></div>
          <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹19,057</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 105 · 14:00</div></div>
          <div style="text-align:right"><div class="mock-tag tag-hourly">2h Hourly</div><div class="mock-amount" style="margin-top:3px">₹446</div></div>
        </div>
      </div>
      <div class="mock-chart-box">
        <div class="mock-section-title">Revenue (INR)</div>
        <div class="mock-bars">
          <div class="mock-bar bar-1"></div>
          <div class="mock-bar bar-2"></div>
          <div class="mock-bar bar-3"></div>
          <div class="mock-bar bar-4"></div>
          <div class="mock-bar bar-5"></div>
          <div class="mock-bar bar-6"></div>
        </div>
        <div class="mock-chart-labels">
          <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
        </div>
      </div>
    `,
    status: `
      <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Restaurant POS</strong>3 live orders</div></div>
      <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Bar Operations</strong>Table 9 pending</div></div>
      <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Event BEO</strong>Hans Wedding</div></div>
    `
  },
  regency: {
    metrics: `
      <div class="mock-metric"><div class="mock-metric-num m-blue">12</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-gold">8</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-green">22</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-red">10</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
    `,
    grid: `
      <div class="mock-bookings">
        <div class="mock-section-title">Active Bookings (Grand Regency)</div>
        <div class="mock-row">
          <div><div class="mock-row-name">Rajesh Sharma</div><div class="mock-row-sub">Suite A · Jan 18</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily" style="background:rgba(76,111,255,0.2);color:var(--electric)">Daily</div><div class="mock-amount" style="margin-top:3px">₹2,500</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Hans Ojha</div><div class="mock-row-sub">Room 102 · Jan 19</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily" style="background:rgba(0,212,168,0.2);color:var(--mint)">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,800</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Vikram Aditya</div><div class="mock-row-sub">Room 203 · Jan 20</div></div>
          <div style="text-align:right"><div class="mock-tag tag-monthly">Monthly</div><div class="mock-amount" style="margin-top:3px">₹22,000</div></div>
        </div>
      </div>
      <div class="mock-chart-box">
        <div class="mock-section-title">Revenue (INR)</div>
        <div class="mock-bars">
          <div class="mock-bar bar-1" style="height:40%"></div>
          <div class="mock-bar bar-2" style="height:60%"></div>
          <div class="mock-bar bar-3" style="height:80%"></div>
          <div class="mock-bar bar-4" style="height:50%"></div>
          <div class="mock-bar bar-5" style="height:70%"></div>
          <div class="mock-bar bar-6" style="height:90%"></div>
        </div>
        <div class="mock-chart-labels">
          <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
        </div>
      </div>
    `,
    status: `
      <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Laundry</strong>2 baskets pending</div></div>
      <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Room Service</strong>Room 102 KOT</div></div>
      <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Banquets</strong>Ready for Evening</div></div>
    `
  },
  palace: {
    metrics: `
      <div class="mock-metric"><div class="mock-metric-num m-blue">15</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-gold">14</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-green">16</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-red">6</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
    `,
    grid: `
      <div class="mock-bookings">
        <div class="mock-section-title">Active Bookings (Shiv Palace)</div>
        <div class="mock-row">
          <div><div class="mock-row-name">Pankaj Kumar</div><div class="mock-row-sub">Room 205 · Jan 18</div></div>
          <div style="text-align:right"><div class="mock-tag tag-monthly" style="background:rgba(201,168,76,0.2);color:var(--gold-bright)">Monthly</div><div class="mock-amount" style="margin-top:3px">₹15,000</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Priya Mehta</div><div class="mock-row-sub">Room 101 · 15:00</div></div>
          <div style="text-align:right"><div class="mock-tag tag-hourly">3h Hourly</div><div class="mock-amount" style="margin-top:3px">₹500</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Neeraj Soni</div><div class="mock-row-sub">Room 103 · Jan 19</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,200</div></div>
        </div>
      </div>
      <div class="mock-chart-box">
        <div class="mock-section-title">Revenue (INR)</div>
        <div class="mock-bars">
          <div class="mock-bar bar-1" style="height:30%"></div>
          <div class="mock-bar bar-2" style="height:45%"></div>
          <div class="mock-bar bar-3" style="height:70%"></div>
          <div class="mock-bar bar-4" style="height:85%"></div>
          <div class="mock-bar bar-5" style="height:60%"></div>
          <div class="mock-bar bar-6" style="height:75%"></div>
        </div>
        <div class="mock-chart-labels">
          <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
        </div>
      </div>
    `,
    status: `
      <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Bar Sync</strong>Excise compliant</div></div>
      <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Main Gate</strong>Camera online</div></div>
      <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Staff Duty</strong>Night shift assigned</div></div>
    `
  },
  raipur: {
    metrics: `
      <div class="mock-metric"><div class="mock-metric-num m-blue">7</div><div class="mock-metric-lbl">Delayed<br>Checkout</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-gold">8</div><div class="mock-metric-lbl">Pending<br>Check-In</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-green">9</div><div class="mock-metric-lbl">Active<br>Bookings</div></div>
      <div class="mock-metric"><div class="mock-metric-num m-red">4</div><div class="mock-metric-lbl">Available<br>Rooms</div></div>
    `,
    grid: `
      <div class="mock-bookings">
        <div class="mock-section-title">Active Bookings (HRG Raipur)</div>
        <div class="mock-row">
          <div><div class="mock-row-name">Amit Sahu</div><div class="mock-row-sub">Room 304 · Jan 18</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,400</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Nitesh Sharma</div><div class="mock-row-sub">Room 102 · Jan 20</div></div>
          <div style="text-align:right"><div class="mock-tag tag-daily">Daily</div><div class="mock-amount" style="margin-top:3px">₹1,121</div></div>
        </div>
        <div class="mock-row">
          <div><div class="mock-row-name">Kiran Patel</div><div class="mock-row-sub">Room 302 · Jan 21</div></div>
          <div style="text-align:right"><div class="mock-tag tag-hourly">2h Hourly</div><div class="mock-amount" style="margin-top:3px">₹450</div></div>
        </div>
      </div>
      <div class="mock-chart-box">
        <div class="mock-section-title">Revenue (INR)</div>
        <div class="mock-bars">
          <div class="mock-bar bar-1" style="height:25%"></div>
          <div class="mock-bar bar-2" style="height:35%"></div>
          <div class="mock-bar bar-3" style="height:50%"></div>
          <div class="mock-bar bar-4" style="height:70%"></div>
          <div class="mock-bar bar-5" style="height:85%"></div>
          <div class="mock-bar bar-6" style="height:60%"></div>
        </div>
        <div class="mock-chart-labels">
          <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
        </div>
      </div>
    `,
    status: `
      <div class="mock-status"><div class="status-dot dot-green"></div><div class="mock-status-text"><strong>Restaurant POS</strong>Printer ready</div></div>
      <div class="mock-status"><div class="status-dot dot-blue"></div><div class="mock-status-text"><strong>Power Backup</strong>100% load OK</div></div>
      <div class="mock-status"><div class="status-dot dot-gold"></div><div class="mock-status-text"><strong>Checkout Alert</strong>Room 204 ready</div></div>
    `
  }
};

let selectedHotel = 'all';

function toggleHotelDropdown(event) {
  event.stopPropagation();
  const dropdown = document.getElementById('hotelDropdown');
  dropdown.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', () => {
  const dropdown = document.getElementById('hotelDropdown');
  if (dropdown) dropdown.classList.remove('show');
});

function selectHotel(hotelKey, hotelName, event) {
  event.stopPropagation();
  selectedHotel = hotelKey;
  
  // Update header text
  document.getElementById('currentHotel').textContent = hotelName;
  
  // Close dropdown
  document.getElementById('hotelDropdown').classList.remove('show');
  
  // Highlight active item
  const items = document.querySelectorAll('.switcher-item');
  items.forEach(item => {
    if (item.textContent === hotelName) {
      item.classList.add('active');
    } else {
      item.classList.remove('active');
    }
  });
  
  // If the hotel tab is active, trigger update with transition
  const hotelTab = document.querySelector('.mock-tab.active');
  if (hotelTab && hotelTab.textContent.includes('Hotel')) {
    updateHotelDashboardData();
  }
}

function updateHotelDashboardData() {
  const metrics = document.getElementById('heroMetrics');
  const grid = document.getElementById('heroGrid');
  const status = document.getElementById('heroStatus');
  
  [metrics, grid, status].forEach(el => {
    el.style.opacity = 0;
    el.style.transform = 'translateY(8px)';
    el.style.transition = 'opacity 0.2s, transform 0.2s';
  });
  
  setTimeout(() => {
    metrics.innerHTML = hotelData[selectedHotel].metrics;
    grid.innerHTML = hotelData[selectedHotel].grid;
    status.innerHTML = hotelData[selectedHotel].status;
    
    [metrics, grid, status].forEach(el => {
      el.style.opacity = 1;
      el.style.transform = 'translateY(0)';
    });
  }, 200);
}

// ── FLUTTER MOBILE APP SLIDESHOW LOOP ──
const phoneScreenStates = [
  // State 1: Dashboard
  `
  <div class="phone-screen-content" id="phoneAppContent">
    <div class="phone-header">
      <div class="phone-logo">PixelGo</div>
      <div class="phone-notif">🔔</div>
    </div>
    <div class="phone-metrics">
      <div class="ph-metric"><div class="ph-num" style="color:var(--electric)">47</div><div class="ph-lbl">Active Bookings</div></div>
      <div class="ph-metric"><div class="ph-num" style="color:var(--mint)">20</div><div class="ph-lbl">Rooms Available</div></div>
      <div class="ph-metric"><div class="ph-num" style="color:var(--gold-bright)">₹3.2L</div><div class="ph-lbl">Month Revenue</div></div>
      <div class="ph-metric"><div class="ph-num" style="color:#FF6B8A">34</div><div class="ph-lbl">Delayed CO</div></div>
    </div>
    <div class="phone-actions">
      <div class="ph-action" style="border:1px solid rgba(76,111,255,0.3);background:rgba(76,111,255,0.1)"><span class="ph-action-icon">📋</span>Book Room</div>
      <div class="ph-action"><span class="ph-action-icon">🍽️</span>POS</div>
      <div class="ph-action"><span class="ph-action-icon">📊</span>Reports</div>
      <div class="ph-action"><span class="ph-action-icon">👤</span>Staff</div>
    </div>
    <div style="font-size:0.55rem;color:var(--muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.08em">Recent Bookings</div>
    <div class="phone-bookings">
      <div class="ph-book-row">
        <div><div class="ph-book-name">Nitesh S.</div><div class="ph-book-sub">Room 201 · Daily</div></div>
        <span class="ph-book-status status-in">Checked In</span>
      </div>
      <div class="ph-book-row">
        <div><div class="ph-book-name">Ankit V.</div><div class="ph-book-sub">Suite A · Monthly</div></div>
        <span class="ph-book-status status-pending">Pending CI</span>
      </div>
    </div>
  </div>
  `,
  // State 2: Check-in Guest form
  `
  <div class="phone-screen-content" id="phoneAppContent">
    <div class="phone-header" style="border-bottom:1px solid rgba(255,255,255,0.05);padding-bottom:6px;margin-bottom:8px">
      <div class="phone-logo" style="color:var(--white);font-size:0.75rem">← Check In Guest</div>
      <div style="font-size:0.6rem;color:var(--mint)">Step 2 of 2</div>
    </div>
    <div style="flex-grow:1;display:flex;flex-direction:column;gap:8px;margin-top:4px">
      <div>
        <label style="font-size:0.5rem;color:var(--muted);display:block;margin-bottom:2px">GUEST NAME</label>
        <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:6px;padding:6px 8px;font-size:0.65rem;color:var(--white);font-weight:600">Hans Ojha</div>
      </div>
      <div>
        <label style="font-size:0.5rem;color:var(--muted);display:block;margin-bottom:2px">ASSIGNED ROOM</label>
        <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:6px;padding:6px 8px;font-size:0.65rem;color:var(--white);display:flex;justify-content:space-between;align-items:center">
          <span>Room 102 (Deluxe)</span>
          <span style="color:var(--mint);font-size:0.55rem">● Clean</span>
        </div>
      </div>
      <div>
        <label style="font-size:0.5rem;color:var(--muted);display:block;margin-bottom:2px">RATE PLAN</label>
        <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:6px;padding:6px 8px;font-size:0.65rem;color:var(--white)">Daily · ₹1,800/night</div>
      </div>
      <button style="background:var(--mint);color:#0a0c16;border:none;border-radius:8px;padding:8px;font-size:0.65rem;font-weight:700;margin-top:auto;cursor:pointer;box-shadow:0 4px 10px rgba(0,212,168,0.25)">✓ Confirm Check-In</button>
    </div>
  </div>
  `,
  // State 3: POS checkout
  `
  <div class="phone-screen-content" id="phoneAppContent">
    <div class="phone-header" style="border-bottom:1px solid rgba(255,255,255,0.05);padding-bottom:6px;margin-bottom:8px">
      <div class="phone-logo" style="color:var(--white);font-size:0.75rem">← Restaurant POS</div>
      <div style="font-size:0.6rem;color:var(--gold-bright)">Table 5</div>
    </div>
    <div style="flex-grow:1;display:flex;flex-direction:column;gap:8px;margin-top:4px">
      <div style="font-size:0.55rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.08em">Ordered Items</div>
      <div style="display:flex;flex-direction:column;gap:6px">
        <div style="display:flex;justify-content:space-between;font-size:0.65rem;color:var(--white)">
          <span>Butter Chicken x1</span>
          <span>₹425</span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:0.65rem;color:var(--white)">
          <span>Garlic Naan x3</span>
          <span>₹120</span>
        </div>
        <div style="border-top:1px dashed rgba(255,255,255,0.1);padding-top:6px;margin-top:2px;display:flex;justify-content:space-between;font-size:0.7rem;font-weight:700;color:var(--gold-bright)">
          <span>Total Bill</span>
          <span>₹545</span>
        </div>
      </div>
      <button style="background:var(--electric);color:#fff;border:none;border-radius:8px;padding:8px;font-size:0.65rem;font-weight:700;margin-top:auto;cursor:pointer;box-shadow:0 4px 10px rgba(76,111,255,0.25)">⚡ Push to Room Invoice</button>
    </div>
  </div>
  `
];

let phoneStateIdx = 0;
function rotatePhoneScreen() {
  const screen = document.getElementById('phoneAppScreen');
  if(!screen) return;
  const content = screen.querySelector('.phone-screen-content');
  if(!content) return;

  content.style.opacity = 0;
  content.style.transform = 'translateX(-15px)';
  content.style.transition = 'opacity 0.25s, transform 0.25s';

  setTimeout(() => {
    phoneStateIdx = (phoneStateIdx + 1) % phoneScreenStates.length;
    screen.innerHTML = phoneScreenStates[phoneStateIdx];
    
    const newContent = screen.querySelector('.phone-screen-content');
    newContent.style.opacity = 0;
    newContent.style.transform = 'translateX(15px)';
    
    newContent.offsetHeight;

    newContent.style.transition = 'opacity 0.25s, transform 0.25s';
    newContent.style.opacity = 1;
    newContent.style.transform = 'translateX(0)';
  }, 250);
}

setInterval(rotatePhoneScreen, 4000);
</script>
@endsection