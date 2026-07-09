@extends('templates.basic.layouts.landing_master')

@section('content')

<!-- NAV -->
<nav id="navbar">
  <a href="#" class="nav-logo">
    <div class="logo-mark">P</div>
    <span class="logo-text">Pixel<span>Go</span> HMS</span>
  </a>
  <div class="nav-links">
    <a href="#modules">Business Modules</a>
    <a href="#features">Features</a>
    <a href="#comparison">Why PixelGo</a>
    <a href="#mobile">Mobile App</a>
  </div>
  <div class="nav-cta">
    <a href="#" class="btn-ghost">Sign In</a>
    <a href="#" class="btn-primary">Get Started Free</a>
  </div>
</nav>

<!-- MAIN CONTENT -->
<!-- ══ HERO ══ -->
<section class="hero">
  <div class="hero-bg">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>

  <div class="hero-left">
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      <span>India's First Unified Hospitality SaaS — Now in V3</span>
    </div>

    <h1 class="display display-xl hero-heading">
      The Hotel<br>
      <em>Operating</em><br>
      System.
    </h1>

    <p class="hero-sub">
      One platform managing Hotels, Restaurants, Bars, Resorts, and Banquets
      — with real-time sync, Flutter mobile control, and zero revenue leakage.
    </p>

    <div class="hero-actions">
      <a href="#" class="btn-primary btn-lg">Start Free Trial</a>
      <a href="#" class="btn-ghost btn-lg">Watch Demo →</a>
    </div>

    <div class="hero-trust">
      <div class="trust-item"><strong>5</strong>Business Modules</div>
      <div class="trust-line"></div>
      <div class="trust-item"><strong>∞</strong>Outlets Per Vendor</div>
      <div class="trust-line"></div>
      <div class="trust-item"><strong>100%</strong>Real-Time Sync</div>
      <div class="trust-line"></div>
      <div class="trust-item"><strong>0</strong>Revenue Leakage</div>
    </div>
  </div>

  <div class="hero-right">
    <div class="dashboard-mock">
      <div class="mock-topbar">
        <div class="mock-tabs">
          <div class="mock-tab active">Hotel Operations</div>
          <div class="mock-tab">Restaurant POS</div>
          <div class="mock-tab">Bar</div>
        </div>
        <div class="mock-switcher">All Hotels ▾</div>
      </div>

      <div class="mock-metrics">
        <div class="mock-metric">
          <div class="mock-metric-num m-blue">34</div>
          <div class="mock-metric-lbl">Delayed<br>Checkout</div>
        </div>
        <div class="mock-metric">
          <div class="mock-metric-num m-gold">30</div>
          <div class="mock-metric-lbl">Pending<br>Check-In</div>
        </div>
        <div class="mock-metric">
          <div class="mock-metric-num m-green">47</div>
          <div class="mock-metric-lbl">Active<br>Bookings</div>
        </div>
        <div class="mock-metric">
          <div class="mock-metric-num m-red">20</div>
          <div class="mock-metric-lbl">Available<br>Rooms</div>
        </div>
      </div>

      <div class="mock-grid">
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
      </div>

      <div class="mock-status-row">
        <div class="mock-status">
          <div class="status-dot dot-green"></div>
          <div class="mock-status-text"><strong>Restaurant POS</strong>3 live orders</div>
        </div>
        <div class="mock-status">
          <div class="status-dot dot-blue"></div>
          <div class="mock-status-text"><strong>Bar Operations</strong>Table 9 pending</div>
        </div>
        <div class="mock-status">
          <div class="status-dot dot-gold"></div>
          <div class="mock-status-text"><strong>Event BEO</strong>Hans Wedding</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ MARQUEE ══ -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Daily / Hourly / Monthly Bookings</strong> — One Engine, Three Business Models</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Real-Time POS Sync</strong> — Restaurant bills auto-charge to room invoices</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Multi-Vendor SaaS</strong> — Each hotel is an independent vendor with isolated data</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Flutter Mobile App</strong> — Full hotel control from your smartphone</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Banquet BEO</strong> — Create event booking orders in seconds</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Bar Inventory</strong> — Preloaded Indian liquor catalogue with stock tracking</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>White-Label Websites</strong> — Every outlet gets its own branded booking portal</span></div>
    <!-- duplicate for seamless loop -->
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Daily / Hourly / Monthly Bookings</strong> — One Engine, Three Business Models</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Real-Time POS Sync</strong> — Restaurant bills auto-charge to room invoices</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Multi-Vendor SaaS</strong> — Each hotel is an independent vendor with isolated data</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Flutter Mobile App</strong> — Full hotel control from your smartphone</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Banquet BEO</strong> — Create event booking orders in seconds</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>Bar Inventory</strong> — Preloaded Indian liquor catalogue with stock tracking</span></div>
    <div class="marquee-item"><span class="marq-dot"></span><span><strong>White-Label Websites</strong> — Every outlet gets its own branded booking portal</span></div>
  </div>
</div>

<!-- ══ STATS ══ -->
<section class="stats">
  <div class="stats-inner">
    <div class="stats-eyebrow">
      <span class="label" style="color:#6b7280">Platform Performance</span>
    </div>
    <div class="stats-grid">
      <div class="stat-card reveal">
        <span class="stat-number" data-count="5" data-suffix=" Modules"><span class="counter">5</span></span>
        <div class="stat-label">Business Models Supported</div>
        <div class="stat-sub">Hotel · Restaurant · Bar · Resort · Banquet</div>
      </div>
      <div class="stat-card reveal stagger-1">
        <span class="stat-number" data-count="25" data-suffix="%" style="color:#C9A84C"><span class="counter">25</span><sup>%</sup></span>
        <div class="stat-label">Revenue Leakage Eliminated</div>
        <div class="stat-sub">Average across hotel clients on legacy tools</div>
      </div>
      <div class="stat-card reveal stagger-2">
        <span class="stat-number" style="color:#00D4A8"><span class="counter">100</span><sup>%</sup></span>
        <div class="stat-label">Real-Time Data Sync</div>
        <div class="stat-sub">POS ↔ Room Invoice ↔ Analytics</div>
      </div>
      <div class="stat-card reveal stagger-3">
        <span class="stat-number" style="color:#4C6FFF"><span class="counter">3</span><sub>x</sub></span>
        <div class="stat-label">Booking Type Support</div>
        <div class="stat-sub">Daily · Hourly · Monthly in one engine</div>
      </div>
    </div>
  </div>
</section>

<!-- ══ MODULES ══ -->
<section class="modules" id="modules">
  <div class="modules-bg"></div>
  <div class="section-header">
    <div class="section-header-text">
      <span class="label reveal">Business Modules</span>
      <h2 class="display display-lg reveal stagger-1">One Platform.<br><em class="gold">Five Worlds.</em></h2>
    </div>
    <p class="section-desc reveal stagger-2">Each business model comes with its own dedicated operations module, POS system, inventory tracking, and analytics — all sharing one unified dashboard and guest database.</p>
  </div>

  <div class="module-cards">
    <div class="module-card mod-hotel reveal">
      <div class="module-icon icon-hotel">🏨</div>
      <div class="mod-name">Hotel &amp; Rooms</div>
      <div class="mod-desc">Full property management with triple booking engine, KYC, housekeeping, and car parking.</div>
      <div class="mod-features">
        <div class="mod-feat mod-feat-hotel">Daily / Hourly / Monthly bookings native</div>
        <div class="mod-feat mod-feat-hotel">Guest self-service portal with QR check-in</div>
        <div class="mod-feat mod-feat-hotel">Delayed checkout tracking and management</div>
        <div class="mod-feat mod-feat-hotel">Multi-property command centre dashboard</div>
      </div>
      <div class="mod-badge">✦ Core Module</div>
    </div>

    <div class="module-card mod-restaurant reveal stagger-1">
      <div class="module-icon icon-restaurant">🍽️</div>
      <div class="mod-name">Restaurant &amp; Café</div>
      <div class="mod-desc">Full POS with KOT, live kitchen orders, and room-charge sync — eliminating manual billing entirely.</div>
      <div class="mod-features">
        <div class="mod-feat mod-feat-restaurant">KOT auto-print to kitchen on order</div>
        <div class="mod-feat mod-feat-restaurant">Dine-In / Takeaway / Room Delivery modes</div>
        <div class="mod-feat mod-feat-restaurant">Auto room-charge sync on guest order</div>
        <div class="mod-feat mod-feat-restaurant">Ingredient inventory with waste tracking</div>
      </div>
    </div>

    <div class="module-card mod-bar reveal stagger-2">
      <div class="module-icon icon-bar">🍺</div>
      <div class="mod-name">Bar &amp; Lounge</div>
      <div class="mod-desc">Liquor POS with alcohol category separation, variant sizes, and preloaded Indian bar catalogue.</div>
      <div class="mod-features">
        <div class="mod-feat mod-feat-bar">Alcohol / Non-Alcohol category separation</div>
        <div class="mod-feat mod-feat-bar">Pint / Large / Nip / Bottle size variants</div>
        <div class="mod-feat mod-feat-bar">Preloaded Indian liquor catalogue (Seed Data)</div>
        <div class="mod-feat mod-feat-bar">Table-wise order and billing management</div>
      </div>
    </div>

    <div class="module-card mod-banquet reveal stagger-1">
      <div class="module-icon icon-banquet">🎪</div>
      <div class="mod-name">Banquet &amp; Events</div>
      <div class="mod-desc">Full BEO creation with venue management, package selection, and auto-generated event invoices.</div>
      <div class="mod-features">
        <div class="mod-feat mod-feat-banquet">BEO (Banquet Event Order) creation</div>
        <div class="mod-feat mod-feat-banquet">Venue, package, and decoration pricing</div>
        <div class="mod-feat mod-feat-banquet">Silver / Gold / Platinum preset packages</div>
        <div class="mod-feat mod-feat-banquet">Date blocking to prevent double-booking</div>
      </div>
    </div>

    <div class="module-card mod-resort reveal stagger-2">
      <div class="module-icon icon-resort">🌴</div>
      <div class="mod-name">Resort Operations</div>
      <div class="mod-desc">Extended property management for resorts with activity booking, day-use passes, and zone-wise POS.</div>
      <div class="mod-features">
        <div class="mod-feat mod-feat-resort">Activity &amp; amenity package bundling</div>
        <div class="mod-feat mod-feat-resort">Multi-zone POS (pool, spa, restaurant)</div>
        <div class="mod-feat mod-feat-resort">Day-entry / visitor pass billing</div>
        <div class="mod-feat mod-feat-resort">Revenue breakdown per resort zone</div>
      </div>
    </div>

    <div class="module-card mod-unified reveal stagger-3">
      <div class="module-icon icon-unified">⚡</div>
      <div class="mod-name">Multi-Vendor Platform</div>
      <div class="mod-desc">Each vendor gets an isolated workspace. Run 1 or all 5 modules. Multiple outlets per module. One login.</div>
      <div class="mod-features">
        <div class="mod-feat" style="color:var(--gold-bright)">100% data isolation per vendor</div>
        <div class="mod-feat" style="color:var(--gold-bright)">Unlimited outlets per business module</div>
        <div class="mod-feat" style="color:var(--gold-bright)">White-label website per outlet or vendor</div>
        <div class="mod-feat" style="color:var(--gold-bright)">Super-admin aggregate analytics</div>
      </div>
      <div class="mod-badge">✦ Platform Core</div>
    </div>
  </div>
</section>

<!-- ══ PROBLEM ══ -->
<section class="problem">
  <div class="problem-inner">
    <div class="reveal">
      <span class="label" style="color:var(--electric)">The Problem We Solve</span>
    </div>
    <div class="problem-grid">
      <div class="problem-left">
        <h2 class="display display-md reveal stagger-1" style="color:var(--ink)">The Fragmentation<br><em style="color:var(--electric);font-style:italic">Trap.</em></h2>
        <p class="reveal stagger-2">Indian hospitality businesses manage 4–5 separate tools — Excel for bookings, WhatsApp for orders, a standalone POS, a separate accounting system. The result is 25% of profit quietly disappearing between the cracks.</p>
        <div class="problem-stat reveal stagger-3">
          <div class="problem-stat-num">₹</div>
          <div class="problem-stat-text">
            <strong>Real money is disappearing every month.</strong>
            Restaurant orders not charged to rooms. Bar bills forgotten at checkout. Inventory untracked. Staff dependency creating operational fragility. PixelGo closes every one of these gaps.
          </div>
        </div>
      </div>

      <div class="problem-right">
        <div class="pain-card reveal stagger-1">
          <div class="pain-icon pi-1">💸</div>
          <div class="pain-body">
            <h4>Revenue Leakage Between Departments</h4>
            <p>Money disappears between restaurant POS and front desk. A guest orders food, it never gets added to their room bill. Multiplied across 30 guests — it's significant daily loss.</p>
          </div>
        </div>
        <div class="pain-card reveal stagger-2">
          <div class="pain-icon pi-2">🕳️</div>
          <div class="pain-body">
            <h4>Zero Real-Time Visibility</h4>
            <p>Owners ask "where am I losing money?" and get no answer. Legacy tools show total sales — not real profit, not waste, not pilferage. Every decision is a guess.</p>
          </div>
        </div>
        <div class="pain-card reveal stagger-3">
          <div class="pain-icon pi-3">👤</div>
          <div class="pain-body">
            <h4>Dangerous Staff Dependency</h4>
            <p>Operations collapse when a key staff member leaves. The process lives in people's heads — not in systems. PixelGo embeds the process in software, not in individuals.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ FEATURES ══ -->
<div class="features" id="features">

  <!-- Feature 1: Booking Engine -->
  <section class="feature-section feat-text-left">
    <div class="feature-inner">
      <div class="feat-content">
        <span class="label reveal">Core Differentiator</span>
        <h2 class="display display-md reveal stagger-1"><em>Triple-Threat</em><br>Booking Engine</h2>
        <p class="reveal stagger-2">Unlike competitors that patch hourly logic on top of daily-only code, PixelGo was built from day one to handle all three booking modes natively in the same calendar — zero workarounds, zero edge cases.</p>
        <div class="feat-points">
          <div class="feat-point reveal stagger-2">
            <div class="feat-point-icon">🗓️</div>
            <div class="feat-point-text"><h4>Daily Booking</h4><p>Standard check-in / checkout with auto-GST, full invoice, and guest portal access.</p></div>
          </div>
          <div class="feat-point reveal stagger-3">
            <div class="feat-point-icon">⏱️</div>
            <div class="feat-point-text"><h4>Hourly Booking</h4><p>Grace buffers, auto-pricing, room readiness tracking. Captures transit guests and day-use — pure new revenue.</p></div>
          </div>
          <div class="feat-point reveal stagger-4">
            <div class="feat-point-icon">📅</div>
            <div class="feat-point-text"><h4>Monthly Booking</h4><p>Long-stay logic for service apartments. Auto-rent cycles and monthly invoice generation built in.</p></div>
          </div>
        </div>
      </div>

      <div class="feat-visual reveal-right">
        <div class="booking-engine-vis">
          <div class="booking-types">
            <div class="booking-type bt-daily">
              <span class="bt-icon">🗓️</span>
              <span class="bt-name">Daily</span>
              <span class="bt-desc">Standard stays</span>
            </div>
            <div class="booking-type bt-hourly">
              <span class="bt-icon">⏱️</span>
              <span class="bt-name">Hourly</span>
              <span class="bt-desc">Grace buffers</span>
            </div>
            <div class="booking-type bt-monthly">
              <span class="bt-icon">📅</span>
              <span class="bt-name">Monthly</span>
              <span class="bt-desc">Long-stay lease</span>
            </div>
          </div>
          <div style="font-size:0.65rem;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.1em;font-weight:500">Smart Calendar — Week View</div>
          <div class="calendar-strip">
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
  </section>

  <!-- Feature 2: POS Sync -->
  <section class="feature-section feat-text-right">
    <div class="feature-inner">
      <div class="feat-content">
        <span class="label reveal" style="color:var(--mint)">Zero Revenue Leakage</span>
        <h2 class="display display-md reveal stagger-1">POS ↔ Room<br><em>Perfect Sync</em></h2>
        <p class="reveal stagger-2">The moment a guest orders food at the restaurant, the charge automatically appears on their room invoice. Bar bills, room delivery, minibar — all flow to one final checkout bill. No manual entry. No forgotten charges.</p>
        <div class="feat-points">
          <div class="feat-point reveal stagger-2">
            <div class="feat-point-icon">🔗</div>
            <div class="feat-point-text"><h4>Real-Time Charge Push</h4><p>Restaurant order → POS bill → Room invoice. Happens in milliseconds, not at checkout.</p></div>
          </div>
          <div class="feat-point reveal stagger-3">
            <div class="feat-point-icon">🧾</div>
            <div class="feat-point-text"><h4>Single Final Invoice</h4><p>Guests see one clean bill: Room + Restaurant + Bar + Room Service. No reconciliation needed.</p></div>
          </div>
          <div class="feat-point reveal stagger-4">
            <div class="feat-point-icon">💰</div>
            <div class="feat-point-text"><h4>Split Payment Option</h4><p>Guests can pay room bill separately or split across F&B items. Full flexibility, zero complexity for staff.</p></div>
          </div>
        </div>
      </div>

      <div class="feat-visual reveal-left">
        <div class="pos-sync-vis">
          <div style="font-size:0.65rem;color:var(--muted);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.1em;font-weight:500">Live Sync Flow</div>
          <div class="sync-nodes">
            <div class="sync-node">
              <span class="sync-node-name">🍽️ Restaurant</span>
              <span class="sync-node-sub">Order placed</span>
            </div>
            <div class="sync-connector"></div>
            <div class="sync-node">
              <span class="sync-node-name">⚡ POS</span>
              <span class="sync-node-sub">Bill created</span>
            </div>
            <div class="sync-connector"></div>
            <div class="sync-node">
              <span class="sync-node-name">🏨 Room</span>
              <span class="sync-node-sub">Auto-charged</span>
            </div>
          </div>
          <div class="sync-receipt" style="margin-top:14px">
            <div style="font-size:0.65rem;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.08em;font-weight:500">Room Invoice — Hans Ojha · Room 201</div>
            <div class="receipt-row"><span>Room charges (2 nights)</span><span>₹2,242</span></div>
            <div class="receipt-row"><span>Restaurant — Butter Chicken, Naan</span><span>₹425</span></div>
            <div class="receipt-row"><span>Bar — Kingfisher Premium ×2</span><span>₹400</span></div>
            <div class="receipt-row"><span>Room Service — Breakfast</span><span>₹180</span></div>
            <div class="receipt-row"><span>GST (12%)</span><span>₹393</span></div>
            <div class="receipt-row total"><span>Total Due</span><span>₹3,640</span></div>
          </div>
          <div class="sync-badge">
            <span class="sync-dot-live"></span>
            Syncing in real-time
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Feature 3: Multi-Vendor -->
  <section class="feature-section feat-text-left">
    <div class="feature-inner">
      <div class="feat-content">
        <span class="label reveal" style="color:var(--gold)">Platform Architecture</span>
        <h2 class="display display-md reveal stagger-1">Multi-Vendor.<br><em>Infinitely</em> Scalable.</h2>
        <p class="reveal stagger-2">PixelGo is a true multi-tenant SaaS. Each vendor gets a completely isolated workspace — their own data, staff, inventory, websites, and analytics. No cross-contamination. No shared credentials.</p>
        <div class="feat-points">
          <div class="feat-point reveal stagger-2">
            <div class="feat-point-icon">🏢</div>
            <div class="feat-point-text"><h4>Isolated Vendor Workspaces</h4><p>Hotel A staff can never see Hotel B data. 100% data isolation enforced at the database level.</p></div>
          </div>
          <div class="feat-point reveal stagger-3">
            <div class="feat-point-icon">🌐</div>
            <div class="feat-point-text"><h4>White-Label Guest Portals</h4><p>Each vendor gets booking.theirhotelname.com — their logo, their brand, their guest relationship.</p></div>
          </div>
          <div class="feat-point reveal stagger-4">
            <div class="feat-point-icon">📊</div>
            <div class="feat-point-text"><h4>Super-Admin Overview</h4><p>Platform owner sees aggregate analytics across all vendors. Revenue, occupancy, and growth — all in one view.</p></div>
          </div>
        </div>
      </div>

      <div class="feat-visual reveal-right">
        <div class="vendor-vis">
          <div style="font-size:0.65rem;color:var(--muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.1em;font-weight:500">Platform Architecture Layers</div>
          <div class="vendor-layers">
            <div class="v-layer vl-1">
              <div class="vl-dot"></div>
              <div><div class="vl-name">Super Admin</div><div class="vl-desc">Platform owner — all vendors, aggregate analytics</div></div>
              <div class="vl-tag">L1</div>
            </div>
            <div class="v-layer vl-2">
              <div class="vl-dot"></div>
              <div><div class="vl-name">Vendor Admin</div><div class="vl-desc">Hotel owner — isolated workspace, all their modules</div></div>
              <div class="vl-tag">L2</div>
            </div>
            <div class="v-layer vl-3">
              <div class="vl-dot"></div>
              <div><div class="vl-name">Business Modules</div><div class="vl-desc">Hotel / Restaurant / Bar / Resort / Banquet</div></div>
              <div class="vl-tag">L3</div>
            </div>
            <div class="v-layer vl-4">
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
  </section>
</div>

<!-- ══ COMPARISON ══ -->
<section class="comparison" id="comparison">
  <div class="comparison-bg"></div>
  <div class="comparison-inner">
    <div class="comparison-header">
      <span class="label reveal">Why Operators Switch</span>
      <h2 class="display display-md reveal stagger-1">Legacy tools vs.<br><em class="gold">PixelGo HMS</em></h2>
      <p class="muted reveal stagger-2" style="margin-top:1rem">eZee and Hotelogix were built 15 years ago for daily bookings only. They patch new features on old foundations. PixelGo was designed from scratch for how Indian hospitality actually works.</p>
    </div>

    <div class="reveal stagger-1" style="overflow-x:auto">
      <table class="comp-table">
        <thead>
          <tr>
            <th class="th-feature">Feature</th>
            <th class="th-legacy">eZee / Hotelogix</th>
            <th class="th-legacy">Little Hotelier</th>
            <th class="th-pixelgo">
              <div style="font-size:0.9rem;font-weight:700">PixelGo HMS</div>
              <div class="th-pixelgo-badge"><span class="pixelgo-star">★</span><span style="font-size:0.7rem;color:var(--gold)">India's #1</span></div>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><div class="comp-feature">Daily / Hourly / Monthly Booking</div><div class="comp-sub">Native in one engine</div></td>
            <td class="comp-legacy"><span class="check-partial">~</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">Native Restaurant POS</div><div class="comp-sub">KOT + room sync</div></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">Bar / Liquor Operations</div><div class="comp-sub">Alcohol inventory + POS</div></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">Banquet / Events BEO</div><div class="comp-sub">Venue, packages, catering</div></td>
            <td class="comp-legacy"><span class="check-partial">~</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">Resort Module</div><div class="comp-sub">Activities, day-use, zone POS</div></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">Multi-Vendor SaaS</div><div class="comp-sub">Isolated vendor workspaces</div></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">POS ↔ Room Invoice Sync</div><div class="comp-sub">Real-time, automatic</div></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">Flutter Mobile App</div><div class="comp-sub">Full operations on phone</div></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-legacy"><span class="check-partial">~</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">White-Label Guest Website</div><div class="comp-sub">Custom domain + branding</div></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
          <tr>
            <td><div class="comp-feature">India-Specific</div><div class="comp-sub">GST, UPI, Aadhaar KYC, INR</div></td>
            <td class="comp-legacy"><span class="check-partial">~</span></td>
            <td class="comp-legacy"><span class="check-no">✗</span></td>
            <td class="comp-pg"><span class="check-yes">✓</span></td>
          </tr>
        </tbody>
      </table>
    </div>
    <div style="margin-top:1rem;font-size:0.74rem;color:var(--muted);text-align:center">✓ Fully supported  ·  ~ Partial / requires add-on  ·  ✗ Not supported</div>
  </div>
</section>

<!-- ══ MOBILE APP ══ -->
<section class="mobile" id="mobile">
  <div class="mobile-inner">
    <div class="mobile-content">
      <span class="label mobile-label reveal">Flutter Mobile App</span>
      <h2 class="display display-lg reveal stagger-1">Your Hotel in<br><em class="gold">Your Pocket</em></h2>
      <p class="reveal stagger-2">The PixelGo Flutter app brings full hotel operations to your smartphone. Not just a dashboard — real actions: take bookings, manage POS, check staff attendance, and track live analytics from anywhere.</p>
      <div class="mobile-feats">
        <div class="mob-feat reveal stagger-1">
          <span class="mob-feat-icon">📊</span>
          <div class="mob-feat-name">Live Dashboard</div>
          <div class="mob-feat-desc">Real-time occupancy, revenue, and booking counts at a glance</div>
        </div>
        <div class="mob-feat reveal stagger-2">
          <span class="mob-feat-icon">🛎️</span>
          <div class="mob-feat-name">Booking Management</div>
          <div class="mob-feat-desc">Create, edit, and check-in guests directly from the app</div>
        </div>
        <div class="mob-feat reveal stagger-3">
          <span class="mob-feat-icon">🍽️</span>
          <div class="mob-feat-name">POS Operations</div>
          <div class="mob-feat-desc">Place orders, print KOT via Bluetooth, and manage payments</div>
        </div>
        <div class="mob-feat reveal stagger-4">
          <span class="mob-feat-icon">📈</span>
          <div class="mob-feat-name">Analytics &amp; Reports</div>
          <div class="mob-feat-desc">Revenue trends, occupancy rates, and staff performance metrics</div>
        </div>
        <div class="mob-feat reveal stagger-1">
          <span class="mob-feat-icon">👥</span>
          <div class="mob-feat-name">Staff &amp; HRM</div>
          <div class="mob-feat-desc">Attendance tracking, role management, and performance data</div>
        </div>
        <div class="mob-feat reveal stagger-2">
          <span class="mob-feat-icon">⚡</span>
          <div class="mob-feat-name">Quick Actions</div>
          <div class="mob-feat-desc">Banquet booking, parking, housekeeping status in one tap</div>
        </div>
      </div>
    </div>

    <div class="mobile-phone-wrap">
      <div class="phone-glow"></div>
      <div class="phone-frame">
        <div class="phone-notch"></div>
        <div class="phone-screen">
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
            <div class="ph-action"><span class="ph-action-icon">📋</span>Book Room</div>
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
      </div>
    </div>
  </div>
</section>

<!-- ══ TESTIMONIALS ══ -->
<section class="testimonials">
  <div class="testimonials-bg"></div>
  <div class="testi-inner">
    <div class="testi-header">
      <span class="label reveal">What Hoteliers Say</span>
      <h2 class="display display-md reveal stagger-1" style="color:var(--white)">Trusted by<br><em class="gold">Modern Operators</em></h2>
    </div>
    <div class="testi-grid">
      <div class="testi-card reveal">
        <div class="testi-quote">"</div>
        <p class="testi-text">We switched from eZee six months ago. The difference is night and day — our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone that was previously being missed.</p>
        <div class="testi-author">
          <div class="testi-avatar">HO</div>
          <div>
            <div class="testi-name">Hans Ojha</div>
            <div class="testi-role">Owner, HRG Hospitality Group, Raipur</div>
            <div class="testi-stars">★★★★★</div>
          </div>
        </div>
      </div>
      <div class="testi-card reveal stagger-1">
        <div class="testi-quote">"</div>
        <p class="testi-text">We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems and one very stressed manager. Now everything is one screen. Banquet invoices, food orders, room bills — all in one place.</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:linear-gradient(135deg,var(--gold),var(--gold-bright));color:var(--ink)">RS</div>
          <div>
            <div class="testi-name">Rajesh Sharma</div>
            <div class="testi-role">GM, The Grand Residency, Nagpur</div>
            <div class="testi-stars">★★★★★</div>
          </div>
        </div>
      </div>
      <div class="testi-card reveal stagger-2">
        <div class="testi-quote">"</div>
        <p class="testi-text">The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer and auto-pricing logic is something no other HMS in India offers natively.</p>
        <div class="testi-author">
          <div class="testi-avatar" style="background:linear-gradient(135deg,var(--mint),var(--cyan));color:var(--ink)">PK</div>
          <div>
            <div class="testi-name">Pankaj Kumar</div>
            <div class="testi-role">Owner, Shiv Palace Hotels, Indore</div>
            <div class="testi-stars">★★★★★</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<section class="cta">
  <div class="cta-bg-orb"></div>
  <div class="cta-gold-line"></div>
  <div class="cta-inner">
    <div class="cta-eyebrow"><span class="label reveal">Get Started Today</span></div>
    <h2 class="reveal stagger-1">
      Stop Losing Money<br>
      to <em>Fragmented</em> Systems.
    </h2>
    <p class="cta-sub reveal stagger-2">PixelGo HMS replaces 5 disconnected tools with one intelligent platform. Setup takes under 30 minutes. Your first booking can be live today.</p>
    <div class="cta-actions reveal stagger-3">
      <a href="#" class="btn-cta btn-cta-primary">Start Free Trial →</a>
      <a href="#" class="btn-cta btn-cta-gold">Book a Demo</a>
    </div>
    <div class="cta-note reveal stagger-4">No credit card required · 14-day free trial · Full access to all 5 modules</div>
  </div>
</section>

<!-- ══ FOOTER ══ -->

<!-- FOOTER -->
<footer>
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <a href="#" class="nav-logo" style="margin-bottom:0.5rem;display:inline-flex">
          <div class="logo-mark">P</div>
          <span class="logo-text">Pixel<span>Go</span> HMS</span>
        </a>
        <p class="footer-tagline">India's first unified hospitality operating system. Hotels, Restaurants, Bars, Resorts, and Banquets — one platform.</p>
        <div class="footer-badge">✦ Built in India. Built for India.</div>
      </div>
      <div class="footer-links">
        <h4>Platform</h4>
        <ul>
          <li><a href="#">Hotel Module</a></li>
          <li><a href="#">Restaurant POS</a></li>
          <li><a href="#">Bar Operations</a></li>
          <li><a href="#">Banquet BEO</a></li>
          <li><a href="#">Resort Module</a></li>
          <li><a href="#">Flutter Mobile App</a></li>
        </ul>
      </div>
      <div class="footer-links">
        <h4>Company</h4>
        <ul>
          <li><a href="#">About PixelGo</a></li>
          <li><a href="#">Pricing</a></li>
          <li><a href="#">Documentation</a></li>
          <li><a href="#">Changelog</a></li>
          <li><a href="#">Contact Sales</a></li>
          <li><a href="#">Support</a></li>
        </ul>
      </div>
      <div class="footer-links">
        <h4>Integrations</h4>
        <ul>
          <li><a href="#">Razorpay</a></li>
          <li><a href="#">WhatsApp Alerts</a></li>
          <li><a href="#">Aadhaar KYC</a></li>
          <li><a href="#">GST Engine</a></li>
          <li><a href="#">Custom Domains</a></li>
          <li><a href="#">API Access</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-copy">© 2025 PixelGo HMS by <a href="#">Codeair Software Solutions</a>, Raipur, Chhattisgarh.</div>
      <div class="footer-meta">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">pixelgo.live</a>
      </div>
    </div>
  </div>
</footer>



<script>
// Scroll effect
window.addEventListener('scroll', function(){
  var n = document.querySelector('nav');
  if(n && window.scrollY > 10){ n.style.background='rgba(8,11,24,0.88)'; n.style.backdropFilter='blur(16px)'; n.style.borderColor='rgba(255,255,255,0.07)'; }
  else if(n){ n.style.background=''; n.style.backdropFilter=''; n.style.borderColor='transparent'; }
});
</script>
@endsection
