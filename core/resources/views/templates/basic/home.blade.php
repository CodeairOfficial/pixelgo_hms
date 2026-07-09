@extends('templates.basic.layouts.landing_master')

@section('content')
<nav id="navbar">
  <a href="#" class="nav-logo">
    <img src="{{ siteLogo() }}" alt="PixelGo HMS" style="height:34px;flex-shrink:0">
  </a>
  <div class="nav-links">
    <a href="#modules">Business Modules</a>
    <a href="#features">Features</a>
    <a href="#comparison">Why PixelGo</a>
    <a href="#mobile">Mobile App</a>
  </div>
  <div class="nav-cta">
    <a href="{{ route('owner.login') }}" class="btn-ghost">Sign In</a>
    <a href="{{ route('vendor.request') }}" class="btn-primary">Get Started Free</a>
  </div>
</nav>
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
<footer class="bg-neutral-coffee-05 font-host text-neutral-chalk-05 text-sm">
 
 <div class="max-w-screen-desktop mx-auto pb-8 pt-10 flex flex-col md:flex-row justify-between items-start gap-8 overflow-hidden px-4 xl:px-4 2xl:px-0">
 <div class=space-y-4>
 <div class="flex items-center gap-2">
 <img src=data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNDAiIGhlaWdodD0iMzUiIHZpZXdCb3g9IjAgMCAyNDAgMzUiIGZpbGw9Im5vbmUiPjxwYXRoIGQ9Ik01OC42MzM3IDI0LjkwOTVINjMuNjg4OEM2My44NTU0IDI0LjkwOTUgNjMuOTg3IDI1LjA0NzkgNjMuOTgxMSAyNS4yMTM5QzYzLjgzMzUgMjkuNTI4NiA2MC41NDgyIDMzLjc4NjYgNTMuMjg5MiAzMy43ODY2QzQ2LjAzMDIgMzMuNzg2NiA0MS45MjA3IDI5LjAxMyA0MS45MjA3IDIxLjYwODZDNDEuOTIwNyAxNC4yMDQyIDQ2LjI2MjYgOS40NzQzMyA1My4yODkyIDkuNDc0MzNDNTkuNjUyMyA5LjQ3NDMzIDYzLjczNDEgMTMuMTE5IDYzLjg5MiAxOC4wNTU3QzYzLjg5NzggMTguMjE4OSA2My43NjM0IDE4LjM1MTQgNjMuNTk5NyAxOC4zNTE0SDU4LjU0NkM1OC4zODY3IDE4LjM1MTQgNTguMjU4MSAxOC4yMjMyIDU4LjI1MzcgMTguMDY0NUM1OC4xNjE3IDE1LjA5NTcgNTYuNjI4NiAxMi4zNzMyIDUzLjI5MDcgMTIuMzczMkM0OS40NDEyIDEyLjM3MzIgNDcuODMwNyAxNy4wMTI3IDQ3LjgzMDcgMjEuNjA3MUM0Ny44MzA3IDI2LjIwMTYgNDguODU5NiAzMC44ODYzIDUzLjI5MDcgMzAuODg2M0M1Ni43NDg0IDMwLjg4NjMgNTguMjQ1IDI3LjgwNjggNTguMzQyOSAyNS4xODQ4QzU4LjM0ODcgMjUuMDMwNCA1OC40Nzg4IDI0LjkwOCA1OC42MzM3IDI0LjkwOFYyNC45MDk1WiIgZmlsbD0id2hpdGUiPjwvcGF0aD48cGF0aCBkPSJNNjYuNTE1MiAxLjcxMTU4SDcxLjc5MzlDNzEuOTU0NyAxLjcxMTU4IDcyLjA4NjIgMS44NDI2OCA3Mi4wODYyIDIuMDAyOTJWMzIuOTE1NEM3Mi4wODYyIDMzLjA3NTcgNzEuOTU0NyAzMy4yMDY4IDcxLjc5MzkgMzMuMjA2OEg2Ni41MTUyQzY2LjM1NDQgMzMuMjA2OCA2Ni4yMjI5IDMzLjA3NTcgNjYuMjIyOSAzMi45MTU0VjIuMDAyOTJDNjYuMjIyOSAxLjg0MjY4IDY2LjM1NDQgMS43MTE1OCA2Ni41MTUyIDEuNzExNThaIiBmaWxsPSJ3aGl0ZSI+PC9wYXRoPjxwYXRoIGQ9Ik05Ny44MjA4IDIxLjYwODZDOTcuODIwOCAyOC43OTAxIDkyLjk4NzggMzMuNzg2NiA4Ni4wNTAzIDMzLjc4NjZDNzkuMTEyOSAzMy43ODY2IDc0LjMyMzcgMjguNzkwMSA3NC4zMjM3IDIxLjYwODZDNzQuMzIzNyAxNC40MjcxIDc5LjA2NzYgOS40NzQzMyA4Ni4wNTAzIDkuNDc0MzNDOTMuMDMzMSA5LjQ3NDMzIDk3LjgyMDggMTQuMzM2OCA5Ny44MjA4IDIxLjYwODZaTTkxLjczMzkgMjEuNjA4NkM5MS43MzM5IDE2LjA3NzUgODkuNDUxMSAxMi4zNzQ2IDg2LjA1MDMgMTIuMzc0NkM4Mi42NDk2IDEyLjM3NDYgODAuNDEwNiAxNi4wNzc1IDgwLjQxMDYgMjEuNjA4NkM4MC40MTA2IDI3LjEzOTcgODIuNTEzNyAzMC44ODc3IDg2LjA1MDMgMzAuODg3N0M4OS41ODcgMzAuODg3NyA5MS43MzM5IDI3LjQwNzcgOTEuNzMzOSAyMS42MDg2WiIgZmlsbD0id2hpdGUiPjwvcGF0aD48cGF0aCBkPSJNMTE0LjIyNCAxMC4wOTkySDExOS4zMjNDMTE5LjQ4NCAxMC4wOTkyIDExOS42MTUgMTAuMjMwMyAxMTkuNjE1IDEwLjM5MDZWMjMuNzA2MkMxMTkuNjE1IDI5LjUwNTMgMTE3LjUxMiAzMy43ODggMTA5LjgxMyAzMy43ODhDMTAzLjAxIDMzLjc4OCAxMDAuMDU3IDMwLjMwOCAxMDAuMDU3IDIzLjYxNzRWMTAuMzkyQzEwMC4wNTcgMTAuMjMxOCAxMDAuMTg4IDEwLjEwMDcgMTAwLjM0OSAxMC4xMDA3SDEwNS40NDhDMTA1LjYwOSAxMC4xMDA3IDEwNS43NCAxMC4yMzE4IDEwNS43NCAxMC4zOTJWMjUuMjY3OEMxMDUuNzQgMjguNjU3NSAxMDYuNjggMzAuODg5MiAxMDkuODEzIDMwLjg4OTJDMTEyLjI3NSAzMC44ODkyIDExMy45MyAyOS4xMDQ3IDExMy45MyAyNS40NDdWMTAuMzkyQzExMy45MyAxMC4yMzE4IDExNC4wNjIgMTAuMTAwNyAxMTQuMjIzIDEwLjEwMDdMMTE0LjIyNCAxMC4wOTkyWiIgZmlsbD0id2hpdGUiPjwvcGF0aD48cGF0aCBkPSJNMTQ0LjA5NyAyLjAwMjkyVjMyLjkxNTRDMTQ0LjA5NyAzMy4wNzU3IDE0My45NjYgMzMuMjA2OCAxNDMuODA1IDMzLjIwNjhIMTM5LjMzMkMxMzkuMTcxIDMzLjIwNjggMTM5LjAzOSAzMy4wNzU3IDEzOS4wMzkgMzIuOTE1NFYzMC4wNDg2QzEzOS4wMzkgMjkuOTAwMSAxMzguODQxIDI5Ljg0NjIgMTM4Ljc2NyAyOS45NzU4QzEzNy44OTQgMzEuNTE4NSAxMzUuNjM0IDMzLjc4NjUgMTMxLjgzNCAzMy43ODY1QzEyNS4xNjYgMzMuNzg2NSAxMjEuNjMxIDI4LjkyNDEgMTIxLjYzMSAyMS42MDg2QzEyMS42MzEgMTQuMjkzIDEyNS4zNDYgOS40NzQzIDEzMS44MzQgOS40NzQzQzEzNS41IDkuNDc0MyAxMzcuMjIxIDExLjE2ODQgMTM3Ljk3NyAxMi4wNjE0QzEzOC4wNjUgMTIuMTY0OCAxMzguMjM0IDEyLjEwMjIgMTM4LjIzNCAxMS45NjY3VjIuMDAyOTJDMTM4LjIzNCAxLjg0MjY4IDEzOC4zNjYgMS43MTE1OCAxMzguNTI2IDEuNzExNThIMTQzLjgwNUMxNDMuOTY2IDEuNzExNTggMTQ0LjA5NyAxLjg0MjY4IDE0NC4wOTcgMi4wMDI5MlpNMTM4LjIzNCAyMS42NTIzQzEzOC4yMzQgMTUuODUzMiAxMzYuMTMxIDEyLjM3MzEgMTMyLjU5NCAxMi4zNzMxQzEyOS43NzUgMTIuMzczMSAxMjcuNzE2IDE1Ljg1MzIgMTI3LjcxNiAyMS42NTIzQzEyNy43MTYgMjcuNDUxNCAxMjkuNDE3IDMwLjg4NjIgMTMyLjU5NCAzMC44ODYyQzEzNS45NTEgMzAuODg2MiAxMzguMjM0IDI3LjE4MzMgMTM4LjIzNCAyMS42NTIzWiIgZmlsbD0id2hpdGUiPjwvcGF0aD48cGF0aCBkPSJNMTY5LjI0OSAyMS42MDg2QzE2OS4yNDkgMjguOTI0MSAxNjUuNjY4IDMzLjc4NjUgMTU5IDMzLjc4NjVDMTU1LjIyIDMzLjc4NjUgMTUyLjk2MSAzMS40OTUxIDE1Mi4wNjcgMjkuOTUyNUMxNTEuOTkyIDI5LjgyNDMgMTUxLjc5NSAyOS44Nzk3IDE1MS43OTUgMzAuMDI2OFYzMi45MTU0QzE1MS43OTUgMzMuMDc1NyAxNTEuNjYzIDMzLjIwNjggMTUxLjUwMiAzMy4yMDY4SDE0Ny4wNzRDMTQ2LjkxNCAzMy4yMDY4IDE0Ni43ODIgMzMuMDc1NyAxNDYuNzgyIDMyLjkxNTRWMi4wMDI5MkMxNDYuNzgyIDEuODQyNjggMTQ2LjkxNCAxLjcxMTU4IDE0Ny4wNzQgMS43MTE1OEgxNTIuMzUzQzE1Mi41MTQgMS43MTE1OCAxNTIuNjQ1IDEuODQyNjggMTUyLjY0NSAyLjAwMjkyVjExLjk2NjdDMTUyLjY0NSAxMi4xMDIyIDE1Mi44MTUgMTIuMTY0OCAxNTIuOTAzIDEyLjA2MTRDMTUzLjY1OCAxMS4xNjg0IDE1NS4zNzUgOS40NzQzIDE1OS4wMDEgOS40NzQzQzE2NS41MzUgOS40NzQzIDE2OS4yNSAxNC40NzA4IDE2OS4yNSAyMS42MDg2SDE2OS4yNDlaTTE2My4xNjMgMjEuNjUyM0MxNjMuMTYzIDE1Ljg1MzIgMTYxLjEwNCAxMi4zNzMxIDE1OC4yODUgMTIuMzczMUMxNTQuNzUgMTIuMzczMSAxNTIuNjQ1IDE1Ljg1MzIgMTUyLjY0NSAyMS42NTIzQzE1Mi42NDUgMjcuNDUxNCAxNTQuODgzIDMwLjg4NjIgMTU4LjI4NSAzMC44ODYyQzE2MS40NjIgMzAuODg2MiAxNjMuMTYzIDI3LjE4MzMgMTYzLjE2MyAyMS42NTIzWiIgZmlsbD0id2hpdGUiPjwvcGF0aD48cGF0aCBkPSJNMTkzLjAxNSAyMS42NTIzVjIyLjc0MzRDMTkzLjAxNSAyMi45MDM2IDE5Mi44ODMgMjMuMDM0NyAxOTIuNzIyIDIzLjAzNDdIMTc3LjE1MUMxNzYuOTg5IDIzLjAzNDcgMTc2Ljg1NyAyMy4xNjczIDE3Ni44NTkgMjMuMzI5QzE3Ni44NzUgMjUuNjU1MyAxNzcuMTgzIDMwLjg4NjMgMTgyLjQ1MSAzMC44ODYzQzE4NS4zOTIgMzAuODg2MyAxODcuMjg5IDI4LjU1NDIgMTg3LjQxMyAyNS45NDA4QzE4Ny40MiAyNS43ODY0IDE4Ny41NDkgMjUuNjY3IDE4Ny43MDQgMjUuNjY3SDE5Mi41MzVDMTkyLjcwMiAyNS42NjcgMTkyLjgzNSAyNS44MDY4IDE5Mi44MjggMjUuOTcyOUMxOTIuNjY0IDI5Ljg4NyAxODkuMzQ1IDMzLjc4NTEgMTgyLjU0MSAzMy43ODUxQzE3NS43MzYgMzMuNzg1MSAxNzEuMDM5IDI5LjA1NjcgMTcxLjAzOSAyMS42NTA5QzE3MS4wMzkgMTQuMjQ1IDE3NS4zODEgOS40NzI5MiAxODIuMDA0IDkuNDcyOTJDMTg4LjYyOCA5LjQ3MjkyIDE5My4wMTUgMTQuMTEyNSAxOTMuMDE1IDIxLjY1MDlWMjEuNjUyM1pNMTg2LjcyMiAxOS42NDVDMTg2Ljg4NCAxOS42NDUgMTg3LjAxNyAxOS41MTI1IDE4Ny4wMTQgMTkuMzUwOEMxODYuOTYxIDE1LjM5IDE4NS44MSAxMi4zNzMyIDE4Mi4yNzIgMTIuMzczMkMxNzguNzM0IDEyLjM3MzIgMTc3LjExNyAxNS41MTI0IDE3Ny4wMzggMTkuMzQ5M0MxNzcuMDM1IDE5LjUxMSAxNzcuMTY4IDE5LjY0MzYgMTc3LjMzMSAxOS42NDM2SDE4Ni43MkwxODYuNzIyIDE5LjY0NVoiIGZpbGw9IndoaXRlIj48L3BhdGg+PHBhdGggZD0iTTIxNy4yNzIgMi4wMDI5MlYzMi45MTU0QzIxNy4yNzIgMzMuMDc1NyAyMTcuMTQgMzMuMjA2OCAyMTYuOTc5IDMzLjIwNjhIMjEyLjUwNkMyMTIuMzQ1IDMzLjIwNjggMjEyLjIxNCAzMy4wNzU3IDIxMi4yMTQgMzIuOTE1NFYzMC4wNDg2QzIxMi4yMTQgMjkuOTAwMSAyMTIuMDE1IDI5Ljg0NjIgMjExLjk0MiAyOS45NzU4QzIxMS4wNjggMzEuNTE4NSAyMDguODA4IDMzLjc4NjUgMjA1LjAwOSAzMy43ODY1QzE5OC4zNCAzMy43ODY1IDE5NC44MDUgMjguOTI0MSAxOTQuODA1IDIxLjYwODZDMTk0LjgwNSAxNC4yOTMgMTk4LjUyIDkuNDc0MyAyMDUuMDA5IDkuNDc0M0MyMDguNjc0IDkuNDc0MyAyMTAuMzk2IDExLjE2OTkgMjExLjE1MSAxMi4wNjE0QzIxMS4yMzkgMTIuMTY0OCAyMTEuNDA4IDEyLjEwMjIgMjExLjQwOCAxMS45NjY3VjIuMDAyOTJDMjExLjQwOCAxLjg0MjY4IDIxMS41NCAxLjcxMTU4IDIxMS43MDEgMS43MTE1OEgyMTYuOTc5QzIxNy4xNCAxLjcxMTU4IDIxNy4yNzIgMS44NDI2OCAyMTcuMjcyIDIuMDAyOTJaTTIxMS40MDggMjEuNjUyM0MyMTEuNDA4IDE1Ljg1MzIgMjA5LjMwNSAxMi4zNzMxIDIwNS43NjkgMTIuMzczMUMyMDIuOTUgMTIuMzczMSAyMDAuODkgMTUuODUzMiAyMDAuODkgMjEuNjUyM0MyMDAuODkgMjcuNDUxNCAyMDIuNTkxIDMwLjg4NjIgMjA1Ljc2OSAzMC44ODYyQzIwOS4xMjYgMzAuODg2MiAyMTEuNDA4IDI3LjE4MzMgMjExLjQwOCAyMS42NTIzWiIgZmlsbD0id2hpdGUiPjwvcGF0aD48cGF0aCBkPSJNMjI1LjExMyAyNS40Njc0SDIxOS44NjRDMjE5LjY5NiAyNS40Njc0IDIxOS41NjMgMjUuNjA4NyAyMTkuNTcyIDI1Ljc3NzdDMjE5Ljg0NyAzMS4xMDYzIDIyMy43NzIgMzMuNzg2NiAyMzAuMTkgMzMuNzg2NkMyMzYuMjE5IDMzLjc4NjYgMjQwIDMxLjAwMjkgMjQwIDI2LjgyNTFDMjQwIDIyLjM3NjMgMjM3LjA3IDIwLjkwNjUgMjMzLjAxNiAxOS45OTAyQzIzMC4yMjMgMTkuMzc4NCAyMjUuMzg0IDE4Ljg4MDIgMjI1LjM4NCAxNS40MTYyQzIyNS4zODQgMTMuMzc4MyAyMjcuMTIyIDEyLjIyNDYgMjI5LjIgMTIuMjI0NkMyMzIuMTMzIDEyLjIyNDYgMjMzLjM0NSAxMy44NDU5IDIzMy40MjEgMTYuNTk2MUMyMzMuNDI1IDE2Ljc1MiAyMzMuNTU1IDE2Ljg3NTggMjMzLjcxMyAxNi44NzU4SDIzOC44NzJDMjM5LjA0MyAxNi44NzU4IDIzOS4xNzYgMTYuNzI4NyAyMzkuMTYzIDE2LjU1ODNDMjM4LjgxOSAxMS45NzI2IDIzNS4zMzggOS40NzI5MiAyMjkuNjQzIDkuNDcyOTJDMjIzLjk0OCA5LjQ3MjkyIDIyMC4wMDIgMTIuMzkzNiAyMjAuMDAyIDE2LjYzODRDMjIwLjAwMiAyMS42OTc1IDIyNC42NyAyMy4wMjE2IDIyOC45NjIgMjMuNzM1NEMyMzIuNzQzIDI0LjQ0OTIgMjM1LjA2MSAyNS4zMjE3IDIzNS4wNjEgMjcuODM0NUMyMzUuMDYxIDI5Ljc0MTQgMjMzLjI4OSAzMS4wMDI5IDIzMC42NjYgMzEuMDAyOUMyMjcuNjc3IDMxLjAwMjkgMjI1LjY1OSAyOS4yMjcxIDIyNS40MDIgMjUuNzM5OEMyMjUuMzkgMjUuNTg2OSAyMjUuMjY2IDI1LjQ2ODkgMjI1LjExMyAyNS40Njg5VjI1LjQ2NzRaIiBmaWxsPSJ3aGl0ZSI+PC9wYXRoPjxwYXRoIGQ9Ik0zMS41OTQgMTAuMDYxNEMyOC4zOTM0IDYuODcxMjQgMjMuNTk5OSA2LjI0MTk0IDE5Ljc2OCA4LjE2OTE1QzE5LjYxNiA4LjI0NjM2IDE5LjQ3NDMgOC4wNDk3IDE5LjU5NTYgNy45Mjg4TDI0LjAzNTQgMy41MDMzNkMyNC4xODc0IDMuMzUxODYgMjQuMTgwMSAzLjEwNDIzIDI0LjAyMjMgMi45NTg1NkMyMC4wMTUgLTAuNzQxNDQ2IDEzLjc1NzEgLTAuNjUxMTMxIDkuODYwOSAzLjIzMjQxQzYuNjIzOCA2LjQ1ODk5IDYuMDE1ODQgMTEuMzEyNyA4LjAzNDA5IDE1LjE1MjVDOC4xMTQ0NyAxNS4zMDQgNy45MTcxOCAxNS40NDgzIDcuNzk1ODggMTUuMzI3M0wzLjI2Mzk1IDEwLjgxMDFDMy4xMTE5NiAxMC42NTg2IDIuODYzNTEgMTAuNjY1OSAyLjcxNzM3IDEwLjgyMzJDLTAuOTk0NjkzIDE0LjgxNzUgLTAuOTA0MDg0IDIxLjA1NTEgMi45OTIxMiAyNC45Mzg2QzYuMTkyNjggMjguMTI4OCAxMC45ODc3IDI4Ljc1ODEgMTQuODE4MSAyNi44MzA5QzE0Ljk3MDEgMjYuNzUzNyAxNS4xMTE5IDI2Ljk1MDMgMTQuOTkwNiAyNy4wNzEyTDEwLjU1MDcgMzEuNDk2NkMxMC4zOTg3IDMxLjY0ODEgMTAuNDA2IDMxLjg5NTggMTAuNTYzOSAzMi4wNDE1QzE0LjU3MTEgMzUuNzQxNSAyMC44MjkgMzUuNjUxMSAyNC43MjUyIDMxLjc2NzZDMjcuOTYyMyAyOC41NDEgMjguNTcwMyAyMy42ODczIDI2LjU1MiAxOS44NDc1QzI2LjQ3MTYgMTkuNjk2IDI2LjY2ODkgMTkuNTUxOCAyNi43OTAyIDE5LjY3MjdMMzEuMzIyMiAyNC4xODk5QzMxLjQ3NDIgMjQuMzQxNCAzMS43MjI2IDI0LjMzNDEgMzEuODY4NyAyNC4xNzY4QzM1LjU4MDggMjAuMTgyNSAzNS40OTAyIDEzLjk0NDkgMzEuNTk0IDEwLjA2MTRaTTIzLjk5ODkgMTcuNjg0M0MyMS44OTE1IDE4LjUyNzcgMTguMzIyNiAyMi4wODY0IDE3LjQ3NjUgMjQuMTg1NUMxNy40MTA3IDI0LjM1MDEgMTcuMTc1NCAyNC4zNTAxIDE3LjEwOTYgMjQuMTg1NUMxNi4yNjM1IDIyLjA4NDkgMTIuNjkzMiAxOC41Mjc3IDEwLjU4NzIgMTcuNjg0M0MxMC40MjIxIDE3LjYxODcgMTAuNDIyMSAxNy4zODQyIDEwLjU4NzIgMTcuMzE3MkMxMi42OTQ2IDE2LjQ3MzggMTYuMjYzNSAxMi45MTUxIDE3LjEwOTYgMTAuODE2QzE3LjE3NTQgMTAuNjUxNCAxNy40MTA3IDEwLjY1MTQgMTcuNDc2NSAxMC44MTZDMTguMzIyNiAxMi45MTY1IDIxLjg5MjkgMTYuNDczOCAyMy45OTg5IDE3LjMxNzJDMjQuMTY0IDE3LjM4MjcgMjQuMTY0IDE3LjYxNzMgMjMuOTk4OSAxNy42ODQzWiIgZmlsbD0id2hpdGUiPjwvcGF0aD48L3N2Zz4g alt="Cloudbeds Logo" class=h-6>
 </div>
 <p class="text-base text-neutral-white">Turn your PMS into an intelligent growth engine</p>
 <a href={{ route('home') }}request-a-demo/ class="font-host px-4 py-2 rounded inline-flex items-center gap-2 transition-colors duration-500 cursor-pointer yellow-regular-btn no-underline">
 <span>Request a Demo</span>
 <svg xmlns=https://www.w3.org/2000/svg width=20 height=20 fill=currentColor viewBox="0 0 256 256">
 <path d=M221.66,133.66l-72,72a8,8,0,0,1-11.32-11.32L196.69,136H40a8,8,0,0,1,0-16H196.69L138.34,61.66a8,8,0,0,1,11.32-11.32l72,72A8,8,0,0,1,221.66,133.66Z></path>
 </svg>
 </a>
 </div>
 <div class="flex items-center justify-center md:justify-end gap-4 shrink-0 max-w-2xl -ml-[15px] md:ml-0">
 
 <style class=>@keyframes cb-scroll-x{to{transform:translateX(-50%)}}@media (prefers-reduced-motion:reduce){.cb-marquee-track{animation:none!important;transform:none!important}}</style>
 <div class="relative w-full overflow-hidden py-6 lg:border-r lg:border-l border-neutral-coffee-03" style=--cb-duration:40s aria-label="Cloudbeds awards and partner badges carousel">
 
 <div class=[mask-image:linear-gradient(to_right,transparent,black_12%,black_88%,transparent)]>
 <ul class="cb-marquee-track flex w-[200%] items-center gap-10 will-change-transform animate-[cb-scroll-x_var(--cb-duration)_linear_infinite]" role=list>
 
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best PMS 2025 Finalist" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-63)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best Channel Manager 2025 Finalist" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-64)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Hoteliers Choice Awards 2025" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-65)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best All in One Hotel Management System 2025" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-66)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best Places to Work 2025" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-67)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Whistle for Cloudbeds HotelTechReport rating" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-68)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Deloitte rating" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-69)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Airbnb partner" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-70)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Expedia partner" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-71)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Booking.com partner" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-72)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best PMS 2025 Finalist" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-63)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best Channel Manager 2025 Finalist" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-64)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Hoteliers Choice Awards 2025" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-65)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best All in One Hotel Management System 2025" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-66)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Best Places to Work 2025" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-67)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Whistle for Cloudbeds HotelTechReport rating" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-68)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Deloitte rating" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-69)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Airbnb partner" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-70)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Expedia partner" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-71)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 <li class=flex-shrink-0>
 <img class="h-[120px] md:h-[120px] lg:h-[135px] w-auto object-contain" src='data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="800" height="800"><rect fill-opacity="0"/></svg>' alt="Cloudbeds Booking.com partner" loading=lazy decoding=async style="background-blend-mode:normal!important;background-clip:content-box!important;background-position:50% 50%!important;background-color:rgba(0,0,0,0)!important;background-image:var(--sf-img-72)!important;background-size:contain!important;background-origin:content-box!important;background-repeat:no-repeat!important">
 </li>
 </ul>
 </div>
 </div>
 
 </div>
 </div>
 
 <div class="max-w-screen-desktop mx-auto border-t border-neutral-coffee-03 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 text-sm gap-y-6 px-4 xl:px-4 2xl:px-0">
 
 <div class="pr-4 lg:border-r border-neutral-coffee-03 pt-8 relative">
 <div class="font-host text-[16px] leading-[24px] font-semibold not-italic mb-2">Platform</div>
 <ul id=menu-footer-v2025-platform class="space-y-1 font-light"><li id=menu-item-50015><a href={{ route('home') }}property-management-system/ class="no-underline hover:underline text-neutral-white">PMS</a></li>
<li id=menu-item-50016><a href={{ route('home') }}payments/ class="no-underline hover:underline text-neutral-white">Payments</a></li>
<li id=menu-item-50017><a href={{ route('home') }}channel-manager/ class="no-underline hover:underline text-neutral-white">Channel Manager</a></li>
<li id=menu-item-50018><a href={{ route('home') }}booking-engine/ class="no-underline hover:underline text-neutral-white">Booking Engine</a></li>
<li id=menu-item-50019><a href={{ route('home') }}channels/ class="no-underline hover:underline text-neutral-white">Distribution Partners</a></li>
<li id=menu-item-58550><a href={{ route('home') }}guest-engagement-software/ class="no-underline hover:underline text-neutral-white">Guest Experience</a></li>
<li id=menu-item-58551><a href={{ route('home') }}revenue-intelligence/ class="no-underline hover:underline text-neutral-white">Revenue Intelligence</a></li>
<li id=menu-item-58552><a href={{ route('home') }}hotel-crm-solution/ class="no-underline hover:underline text-neutral-white">Guest Marketing CRM</a></li>
<li id=menu-item-58553><a href={{ route('home') }}digital-marketing-solution/ class="no-underline hover:underline text-neutral-white">Digital Marketing</a></li>
<li id=menu-item-58554><a href={{ route('home') }}websites/ class="no-underline hover:underline text-neutral-white">Websites</a></li>
<li id=menu-item-58555><a href={{ route('home') }}reputation-management/ class="no-underline hover:underline text-neutral-white">Reputation Management</a></li>
</ul> </div>
 
 <div class="px-4 pl-0 md:pl-4 lg:border-r border-neutral-coffee-03 pt-0 md:pt-8 pb-0 md:pb-8 relative">
 <div class="font-host text-[16px] leading-[24px] font-semibold not-italic mb-2">Signals</div>
 <ul id=menu-footer-v2025-signals class="space-y-1 font-light"><li id=menu-item-50028><a href={{ route('home') }}ai/ class="no-underline hover:underline text-neutral-white">Signals</a></li>
<li id=menu-item-50030><a href="{{ route('home') }}ai-research/?keywords=" class="no-underline hover:underline text-neutral-white">AI Research</a></li>
</ul> 
 <div class="font-host text-[16px] leading-[24px] font-semibold not-italic mb-2 mt-6">Solutions</div>
 <ul id=menu-footer-v2025-solutions class="space-y-1 font-light"><li id=menu-item-50032><a href={{ route('home') }}hotel-management-software/ class="no-underline hover:underline text-neutral-white">Hotels</a></li>
<li id=menu-item-50033><a href={{ route('home') }}hotel-groups/ class="no-underline hover:underline text-neutral-white">Multi-property Groups</a></li>
<li id=menu-item-50034><a href={{ route('home') }}vacation-rentals/ class="no-underline hover:underline text-neutral-white">Short-term Rentals</a></li>
<li id=menu-item-50035><a href={{ route('home') }}hostels/ class="no-underline hover:underline text-neutral-white">Hostels</a></li>
<li id=menu-item-50036><a href={{ route('home') }}bed-breakfasts/ class="no-underline hover:underline text-neutral-white">B&amp;Bs &amp; Inns</a></li>
<li id=menu-item-50039><a href={{ route('home') }}revenue-manager-software/ class="no-underline hover:underline text-neutral-white">Revenue Managers</a></li>
<li id=menu-item-50037><a href={{ route('home') }}general-manager-software/ class="no-underline hover:underline text-neutral-white">General Managers</a></li>
<li id=menu-item-50040><a href={{ route('home') }}owners/ class="no-underline hover:underline text-neutral-white">Owners</a></li>
<li id=menu-item-50041><a href={{ route('home') }}front-desk-managers/ class="no-underline hover:underline text-neutral-white">Front Desk Managers</a></li>
<li id=menu-item-50038><a href={{ route('home') }}it-managers/ class="no-underline hover:underline text-neutral-white">IT Managers</a></li>
</ul> </div>
 
 <div class="px-4 pl-0 md:pl-4 lg:border-r border-neutral-coffee-03 pt-0 md:pt-8 pb-0 md:pb-8 relative">
 <div class="font-host text-[16px] leading-[24px] font-semibold not-italic mb-2">Resources</div>
 <ul id=menu-footer-v2025-resources class="space-y-1 font-light"><li id=menu-item-50020><a href={{ route('home') }}resource-center/ class="no-underline hover:underline text-neutral-white">All Resources</a></li>
<li id=menu-item-50021><a href={{ route('home') }}articles/ class="no-underline hover:underline text-neutral-white">Articles</a></li>
<li id=menu-item-50023><a href={{ route('home') }}ebooks/ class="no-underline hover:underline text-neutral-white">Ebooks</a></li>
<li id=menu-item-50024><a href={{ route('home') }}the-turndown-podcast/ class="no-underline hover:underline text-neutral-white">Podcast</a></li>
<li id=menu-item-50025><a href={{ route('home') }}videos/ class="no-underline hover:underline text-neutral-white">Videos</a></li>
<li id=menu-item-50026><a href={{ route('home') }}webinars/ class="no-underline hover:underline text-neutral-white">Webinars</a></li>
<li id=menu-item-50027><a href={{ route('home') }}guides-reports/ class="no-underline hover:underline text-neutral-white">Whitepapers &amp; Reports</a></li>
</ul>
 <div class="font-host text-[16px] leading-[24px] font-semibold not-italic mb-2 mt-6">Customer Resources</div>
 <ul id=menu-footer-v2025-customer-resources class="space-y-1 font-light"><li id=menu-item-50006><a href=https://myfrontdesk.cloudbeds.com/hc/en-us class="no-underline hover:underline text-neutral-white">Help Center</a></li>
<li id=menu-item-50007><a href={{ route('home') }}product-updates/ class="no-underline hover:underline text-neutral-white">Product Updates</a></li>
<li id=menu-item-50009><a href={{ route('home') }}cloudbeds-university/ class="no-underline hover:underline text-neutral-white">Cloudbeds University</a></li>
</ul> </div>
 
 <div class="px-4 pl-0 md:pl-4 pt-0 md:pt-8 pb-8 relative">
 <div class="font-host text-[16px] leading-[24px] font-semibold not-italic mb-2">Partner with Cloudbeds</div>
 <ul id=menu-footer-v2025-partner-with-cloudbeds class="space-y-1 font-light"><li id=menu-item-50011><a href={{ route('home') }}partner-with-cloudbeds/ class="no-underline hover:underline text-neutral-white">Platform Integrations</a></li>
<li id=menu-item-50012><a href={{ route('home') }}ambassadors/ class="no-underline hover:underline text-neutral-white">Ambassador Program</a></li>
<li id=menu-item-50014><a href={{ route('home') }}horizon/ class="no-underline hover:underline text-neutral-white">Cloudbeds Horizon</a></li>
</ul> <div class="font-host text-[16px] leading-[24px] font-semibold not-italic mb-2 mt-4">Company</div>
 <ul id=menu-footer-v2025-company class="space-y-1 font-light"><li id=menu-item-50001><a href={{ route('home') }}our-story/ class="no-underline hover:underline text-neutral-white">Our Story</a></li>
<li id=menu-item-50002><a href={{ route('home') }}careers/ class="no-underline hover:underline text-neutral-white">Careers</a></li>
<li id=menu-item-50003><a href={{ route('home') }}newsroom/ class="no-underline hover:underline text-neutral-white">Newsroom</a></li>
<li id=menu-item-50004><a href={{ route('home') }}reviews/ class="no-underline hover:underline text-neutral-white">Reviews</a></li>
<li id=menu-item-50005><a href={{ route('home') }}contact-us/ class="no-underline hover:underline text-neutral-white">Contact Us</a></li>
</ul> <div class=mt-4>
 <div class="flex gap-2">
 <a href="https://www.linkedin.com/company/cloudbeds/?trk=company_name/" target=_blank><img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIj48cGF0aCBkPSJNMjAuMjUgMi40Mzc1SDMuNzVDMy40MDE5IDIuNDM3NSAzLjA2ODA2IDIuNTc1NzggMi44MjE5MiAyLjgyMTkyQzIuNTc1NzggMy4wNjgwNiAyLjQzNzUgMy40MDE5IDIuNDM3NSAzLjc1VjIwLjI1QzIuNDM3NSAyMC41OTgxIDIuNTc1NzggMjAuOTMxOSAyLjgyMTkyIDIxLjE3ODFDMy4wNjgwNiAyMS40MjQyIDMuNDAxOSAyMS41NjI1IDMuNzUgMjEuNTYyNUgyMC4yNUMyMC41OTgxIDIxLjU2MjUgMjAuOTMxOSAyMS40MjQyIDIxLjE3ODEgMjEuMTc4MUMyMS40MjQyIDIwLjkzMTkgMjEuNTYyNSAyMC41OTgxIDIxLjU2MjUgMjAuMjVWMy43NUMyMS41NjI1IDMuNDAxOSAyMS40MjQyIDMuMDY4MDYgMjEuMTc4MSAyLjgyMTkyQzIwLjkzMTkgMi41NzU3OCAyMC41OTgxIDIuNDM3NSAyMC4yNSAyLjQzNzVaTTIwLjQzNzUgMjAuMjVDMjAuNDM3NSAyMC4yOTk3IDIwLjQxNzcgMjAuMzQ3NCAyMC4zODI2IDIwLjM4MjZDMjAuMzQ3NCAyMC40MTc3IDIwLjI5OTcgMjAuNDM3NSAyMC4yNSAyMC40Mzc1SDMuNzVDMy43MDAyNyAyMC40Mzc1IDMuNjUyNTggMjAuNDE3NyAzLjYxNzQyIDIwLjM4MjZDMy41ODIyNSAyMC4zNDc0IDMuNTYyNSAyMC4yOTk3IDMuNTYyNSAyMC4yNVYzLjc1QzMuNTYyNSAzLjcwMDI3IDMuNTgyMjUgMy42NTI1OCAzLjYxNzQyIDMuNjE3NDJDMy42NTI1OCAzLjU4MjI1IDMuNzAwMjcgMy41NjI1IDMuNzUgMy41NjI1SDIwLjI1QzIwLjI5OTcgMy41NjI1IDIwLjM0NzQgMy41ODIyNSAyMC4zODI2IDMuNjE3NDJDMjAuNDE3NyAzLjY1MjU4IDIwLjQzNzUgMy43MDAyNyAyMC40Mzc1IDMuNzVWMjAuMjVaTTguODEyNSAxMC41VjE2LjVDOC44MTI1IDE2LjY0OTIgOC43NTMyNCAxNi43OTIzIDguNjQ3NzUgMTYuODk3N0M4LjU0MjI2IDE3LjAwMzIgOC4zOTkxOCAxNy4wNjI1IDguMjUgMTcuMDYyNUM4LjEwMDgyIDE3LjA2MjUgNy45NTc3NCAxNy4wMDMyIDcuODUyMjUgMTYuODk3N0M3Ljc0Njc2IDE2Ljc5MjMgNy42ODc1IDE2LjY0OTIgNy42ODc1IDE2LjVWMTAuNUM3LjY4NzUgMTAuMzUwOCA3Ljc0Njc2IDEwLjIwNzcgNy44NTIyNSAxMC4xMDIzQzcuOTU3NzQgOS45OTY3NiA4LjEwMDgyIDkuOTM3NSA4LjI1IDkuOTM3NUM4LjM5OTE4IDkuOTM3NSA4LjU0MjI2IDkuOTk2NzYgOC42NDc3NSAxMC4xMDIzQzguNzUzMjQgMTAuMjA3NyA4LjgxMjUgMTAuMzUwOCA4LjgxMjUgMTAuNVpNMTcuMDYyNSAxMy4xMjVWMTYuNUMxNy4wNjI1IDE2LjY0OTIgMTcuMDAzMiAxNi43OTIzIDE2Ljg5NzcgMTYuODk3N0MxNi43OTIzIDE3LjAwMzIgMTYuNjQ5MiAxNy4wNjI1IDE2LjUgMTcuMDYyNUMxNi4zNTA4IDE3LjA2MjUgMTYuMjA3NyAxNy4wMDMyIDE2LjEwMjMgMTYuODk3N0MxNS45OTY4IDE2Ljc5MjMgMTUuOTM3NSAxNi42NDkyIDE1LjkzNzUgMTYuNVYxMy4xMjVDMTUuOTM3NSAxMi41NzggMTUuNzIwMiAxMi4wNTM0IDE1LjMzMzQgMTEuNjY2NkMxNC45NDY2IDExLjI3OTggMTQuNDIyIDExLjA2MjUgMTMuODc1IDExLjA2MjVDMTMuMzI4IDExLjA2MjUgMTIuODAzNCAxMS4yNzk4IDEyLjQxNjYgMTEuNjY2NkMxMi4wMjk4IDEyLjA1MzQgMTEuODEyNSAxMi41NzggMTEuODEyNSAxMy4xMjVWMTYuNUMxMS44MTI1IDE2LjY0OTIgMTEuNzUzMiAxNi43OTIzIDExLjY0NzcgMTYuODk3N0MxMS41NDIzIDE3LjAwMzIgMTEuMzk5MiAxNy4wNjI1IDExLjI1IDE3LjA2MjVDMTEuMTAwOCAxNy4wNjI1IDEwLjk1NzcgMTcuMDAzMiAxMC44NTIzIDE2Ljg5NzdDMTAuNzQ2OCAxNi43OTIzIDEwLjY4NzUgMTYuNjQ5MiAxMC42ODc1IDE2LjVWMTAuNUMxMC42ODc1IDEwLjM1MDggMTAuNzQ2OCAxMC4yMDc3IDEwLjg1MjMgMTAuMTAyM0MxMC45NTc3IDkuOTk2NzYgMTEuMTAwOCA5LjkzNzUgMTEuMjUgOS45Mzc1QzExLjM5OTIgOS45Mzc1IDExLjU0MjMgOS45OTY3NiAxMS42NDc3IDEwLjEwMjNDMTEuNzUzMiAxMC4yMDc3IDExLjgxMjUgMTAuMzUwOCAxMS44MTI1IDEwLjVWMTAuNjk3OEMxMi4yNzYxIDEwLjMwNDQgMTIuODQyNSAxMC4wNTE4IDEzLjQ0NDkgOS45Njk3M0MxNC4wNDc0IDkuODg3NyAxNC42NjA3IDkuOTc5NjggMTUuMjEyNiAxMC4yMzQ4QzE1Ljc2NDUgMTAuNDkgMTYuMjMxOSAxMC44OTc2IDE2LjU1OTcgMTEuNDA5N0MxNi44ODc0IDExLjkyMTggMTcuMDYxOSAxMi41MTcgMTcuMDYyNSAxMy4xMjVaTTkuMTg3NSA3Ljg3NUM5LjE4NzUgOC4wNjA0MiA5LjEzMjUyIDguMjQxNjggOS4wMjk1IDguMzk1ODVDOC45MjY0OSA4LjU1MDAyIDguNzgwMDcgOC42NzAxOCA4LjYwODc3IDguNzQxMTRDOC40Mzc0NiA4LjgxMjA5IDguMjQ4OTYgOC44MzA2NiA4LjA2NzEgOC43OTQ0OUM3Ljg4NTI1IDguNzU4MzEgNy43MTgyIDguNjY5MDIgNy41ODcwOSA4LjUzNzkxQzcuNDU1OTggOC40MDY4IDcuMzY2NjkgOC4yMzk3NSA3LjMzMDUxIDguMDU3OUM3LjI5NDM0IDcuODc2MDQgNy4zMTI5MSA3LjY4NzU0IDcuMzgzODYgNy41MTYyM0M3LjQ1NDgyIDcuMzQ0OTMgNy41NzQ5OCA3LjE5ODUxIDcuNzI5MTUgNy4wOTU1QzcuODgzMzIgNi45OTI0OCA4LjA2NDU4IDYuOTM3NSA4LjI1IDYuOTM3NUM4LjQ5ODY0IDYuOTM3NSA4LjczNzEgNy4wMzYyNyA4LjkxMjkxIDcuMjEyMDlDOS4wODg3MyA3LjM4NzkgOS4xODc1IDcuNjI2MzYgOS4xODc1IDcuODc1WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjwvc3ZnPiA=" alt=LinkedIn></a>
 <a href=https://www.instagram.com/Cloudbeds/ target=_blank><img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIj48cGF0aCBkPSJNMTIgNy42ODc1QzExLjE0NzEgNy42ODc1IDEwLjMxMzMgNy45NDA0MiA5LjYwNDEgOC40MTQyOUM4Ljg5NDkyIDguODg4MTUgOC4zNDIxNyA5LjU2MTY3IDguMDE1NzcgMTAuMzQ5N0M3LjY4OTM3IDExLjEzNzcgNy42MDM5NyAxMi4wMDQ4IDcuNzcwMzYgMTIuODQxM0M3LjkzNjc2IDEzLjY3NzkgOC4zNDc0OSAxNC40NDYzIDguOTUwNiAxNS4wNDk0QzkuNTUzNzIgMTUuNjUyNSAxMC4zMjIxIDE2LjA2MzIgMTEuMTU4NyAxNi4yMjk2QzExLjk5NTIgMTYuMzk2IDEyLjg2MjMgMTYuMzEwNiAxMy42NTAzIDE1Ljk4NDJDMTQuNDM4MyAxNS42NTc4IDE1LjExMTggMTUuMTA1MSAxNS41ODU3IDE0LjM5NTlDMTYuMDU5NiAxMy42ODY3IDE2LjMxMjUgMTIuODUyOSAxNi4zMTI1IDEyQzE2LjMxMSAxMC44NTY3IDE1Ljg1NjIgOS43NjA2NyAxNS4wNDc4IDguOTUyMjVDMTQuMjM5MyA4LjE0MzgyIDEzLjE0MzMgNy42ODg5OSAxMiA3LjY4NzVaTTEyIDE1LjE4NzVDMTEuMzY5NiAxNS4xODc1IDEwLjc1MzMgMTUuMDAwNiAxMC4yMjkxIDE0LjY1MDNDOS43MDQ5NCAxNC4zMDAxIDkuMjk2MzkgMTMuODAyMiA5LjA1NTEzIDEzLjIxOThDOC44MTM4OCAxMi42Mzc0IDguNzUwNzYgMTEuOTk2NSA4Ljg3Mzc1IDExLjM3ODFDOC45OTY3NCAxMC43NTk4IDkuMzAwMzIgMTAuMTkxOSA5Ljc0NjEgOS43NDYxQzEwLjE5MTkgOS4zMDAzMiAxMC43NTk4IDguOTk2NzQgMTEuMzc4MSA4Ljg3Mzc1QzExLjk5NjUgOC43NTA3NiAxMi42Mzc0IDguODEzODggMTMuMjE5OCA5LjA1NTEzQzEzLjgwMjIgOS4yOTYzOSAxNC4zMDAxIDkuNzA0OTQgMTQuNjUwMyAxMC4yMjkxQzE1LjAwMDYgMTAuNzUzMyAxNS4xODc1IDExLjM2OTYgMTUuMTg3NSAxMkMxNS4xODc1IDEyLjg0NTQgMTQuODUxNyAxMy42NTYxIDE0LjI1MzkgMTQuMjUzOUMxMy42NTYxIDE0Ljg1MTcgMTIuODQ1NCAxNS4xODc1IDEyIDE1LjE4NzVaTTE2LjUgMi40Mzc1SDcuNUM2LjE1NzggMi40Mzg5OSA0Ljg3MSAyLjk3Mjg0IDMuOTIxOTIgMy45MjE5MkMyLjk3Mjg0IDQuODcxIDIuNDM4OTkgNi4xNTc4IDIuNDM3NSA3LjVWMTYuNUMyLjQzODk5IDE3Ljg0MjIgMi45NzI4NCAxOS4xMjkgMy45MjE5MiAyMC4wNzgxQzQuODcxIDIxLjAyNzIgNi4xNTc4IDIxLjU2MSA3LjUgMjEuNTYyNUgxNi41QzE3Ljg0MjIgMjEuNTYxIDE5LjEyOSAyMS4wMjcyIDIwLjA3ODEgMjAuMDc4MUMyMS4wMjcyIDE5LjEyOSAyMS41NjEgMTcuODQyMiAyMS41NjI1IDE2LjVWNy41QzIxLjU2MSA2LjE1NzggMjEuMDI3MiA0Ljg3MSAyMC4wNzgxIDMuOTIxOTJDMTkuMTI5IDIuOTcyODQgMTcuODQyMiAyLjQzODk5IDE2LjUgMi40Mzc1Wk0yMC40Mzc1IDE2LjVDMjAuNDM3NSAxNy41NDQzIDIwLjAyMjcgMTguNTQ1OCAxOS4yODQyIDE5LjI4NDJDMTguNTQ1OCAyMC4wMjI3IDE3LjU0NDMgMjAuNDM3NSAxNi41IDIwLjQzNzVINy41QzYuNDU1NzEgMjAuNDM3NSA1LjQ1NDE5IDIwLjAyMjcgNC43MTU3NyAxOS4yODQyQzMuOTc3MzQgMTguNTQ1OCAzLjU2MjUgMTcuNTQ0MyAzLjU2MjUgMTYuNVY3LjVDMy41NjI1IDYuNDU1NzEgMy45NzczNCA1LjQ1NDE5IDQuNzE1NzcgNC43MTU3N0M1LjQ1NDE5IDMuOTc3MzQgNi40NTU3MSAzLjU2MjUgNy41IDMuNTYyNUgxNi41QzE3LjU0NDMgMy41NjI1IDE4LjU0NTggMy45NzczNCAxOS4yODQyIDQuNzE1NzdDMjAuMDIyNyA1LjQ1NDE5IDIwLjQzNzUgNi40NTU3MSAyMC40Mzc1IDcuNVYxNi41Wk0xNy44MTI1IDcuMTI1QzE3LjgxMjUgNy4zMTA0MiAxNy43NTc1IDcuNDkxNjggMTcuNjU0NSA3LjY0NTg1QzE3LjU1MTUgNy44MDAwMiAxNy40MDUxIDcuOTIwMTggMTcuMjMzOCA3Ljk5MTE0QzE3LjA2MjUgOC4wNjIwOSAxNi44NzQgOC4wODA2NiAxNi42OTIxIDguMDQ0NDlDMTYuNTEwMiA4LjAwODMxIDE2LjM0MzIgNy45MTkwMiAxNi4yMTIxIDcuNzg3OTFDMTYuMDgxIDcuNjU2OCAxNS45OTE3IDcuNDg5NzUgMTUuOTU1NSA3LjMwNzlDMTUuOTE5MyA3LjEyNjA0IDE1LjkzNzkgNi45Mzc1NCAxNi4wMDg5IDYuNzY2MjNDMTYuMDc5OCA2LjU5NDkzIDE2LjIgNi40NDg1MSAxNi4zNTQyIDYuMzQ1NUMxNi41MDgzIDYuMjQyNDggMTYuNjg5NiA2LjE4NzUgMTYuODc1IDYuMTg3NUMxNy4xMjM2IDYuMTg3NSAxNy4zNjIxIDYuMjg2MjcgMTcuNTM3OSA2LjQ2MjA5QzE3LjcxMzcgNi42Mzc5IDE3LjgxMjUgNi44NzYzNiAxNy44MTI1IDcuMTI1WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjwvc3ZnPiA=" alt=Instagram></a>
 <a href=https://www.facebook.com/Cloudbeds/ target=_blank><img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIj48cGF0aCBkPSJNMTIgMi40Mzc1QzEwLjEwODcgMi40Mzc1IDguMjU5OTEgMi45OTgzMyA2LjY4NzM2IDQuMDQ5MDdDNS4xMTQ4MiA1LjA5OTgxIDMuODg5MTcgNi41OTMyNyAzLjE2NTQxIDguMzQwNTlDMi40NDE2NCAxMC4wODc5IDIuMjUyMjcgMTIuMDEwNiAyLjYyMTI1IDEzLjg2NTZDMi45OTAyMiAxNS43MjA1IDMuOTAwOTYgMTcuNDI0NCA1LjIzODMgMTguNzYxN0M2LjU3NTY0IDIwLjA5OSA4LjI3OTUxIDIxLjAwOTggMTAuMTM0NSAyMS4zNzg4QzExLjk4OTQgMjEuNzQ3NyAxMy45MTIxIDIxLjU1ODQgMTUuNjU5NCAyMC44MzQ2QzE3LjQwNjcgMjAuMTEwOCAxOC45MDAyIDE4Ljg4NTIgMTkuOTUwOSAxNy4zMTI2QzIxLjAwMTcgMTUuNzQwMSAyMS41NjI1IDEzLjg5MTMgMjEuNTYyNSAxMkMyMS41NTk1IDkuNDY0NzggMjAuNTUxMSA3LjAzNDI1IDE4Ljc1ODQgNS4yNDE1OEMxNi45NjU4IDMuNDQ4OTEgMTQuNTM1MiAyLjQ0MDQ4IDEyIDIuNDM3NVpNMTIuNTYyNSAyMC40MTg4VjE0LjA2MjVIMTVDMTUuMTQ5MiAxNC4wNjI1IDE1LjI5MjMgMTQuMDAzMiAxNS4zOTc4IDEzLjg5NzdDMTUuNTAzMiAxMy43OTIzIDE1LjU2MjUgMTMuNjQ5MiAxNS41NjI1IDEzLjVDMTUuNTYyNSAxMy4zNTA4IDE1LjUwMzIgMTMuMjA3NyAxNS4zOTc4IDEzLjEwMjNDMTUuMjkyMyAxMi45OTY4IDE1LjE0OTIgMTIuOTM3NSAxNSAxMi45Mzc1SDEyLjU2MjVWMTAuNUMxMi41NjI1IDEwLjA1MjQgMTIuNzQwMyA5LjYyMzIzIDEzLjA1NjggOS4zMDY3NkMxMy4zNzMyIDguOTkwMjkgMTMuODAyNSA4LjgxMjUgMTQuMjUgOC44MTI1SDE1Ljc1QzE1Ljg5OTIgOC44MTI1IDE2LjA0MjMgOC43NTMyNCAxNi4xNDc4IDguNjQ3NzVDMTYuMjUzMiA4LjU0MjI2IDE2LjMxMjUgOC4zOTkxOCAxNi4zMTI1IDguMjVDMTYuMzEyNSA4LjEwMDgyIDE2LjI1MzIgNy45NTc3NCAxNi4xNDc4IDcuODUyMjVDMTYuMDQyMyA3Ljc0Njc2IDE1Ljg5OTIgNy42ODc1IDE1Ljc1IDcuNjg3NUgxNC4yNUMxMy41MDQxIDcuNjg3NSAxMi43ODg3IDcuOTgzODIgMTIuMjYxMyA4LjUxMTI2QzExLjczMzggOS4wMzg3MSAxMS40Mzc1IDkuNzU0MDggMTEuNDM3NSAxMC41VjEyLjkzNzVIOUM4Ljg1MDgyIDEyLjkzNzUgOC43MDc3NSAxMi45OTY4IDguNjAyMjYgMTMuMTAyM0M4LjQ5Njc3IDEzLjIwNzcgOC40Mzc1IDEzLjM1MDggOC40Mzc1IDEzLjVDOC40Mzc1IDEzLjY0OTIgOC40OTY3NyAxMy43OTIzIDguNjAyMjYgMTMuODk3N0M4LjcwNzc1IDE0LjAwMzIgOC44NTA4MiAxNC4wNjI1IDkgMTQuMDYyNUgxMS40Mzc1VjIwLjQxODhDOS4yNTMzNCAyMC4yNzI4IDcuMjExMzggMTkuMjgzNyA1Ljc0Mjg1IDE3LjY2MDRDNC4yNzQzMiAxNi4wMzcgMy40OTQxOSAxMy45MDY0IDMuNTY3MiAxMS43MTg2QzMuNjQwMjEgOS41MzA3OSA0LjU2MDY0IDcuNDU2OTggNi4xMzQxMyA1LjkzNTEzQzcuNzA3NjEgNC40MTMyOCA5LjgxMDk3IDMuNTYyNTIgMTIgMy41NjI1MkMxNC4xODkgMy41NjI1MiAxNi4yOTI0IDQuNDEzMjggMTcuODY1OSA1LjkzNTEzQzE5LjQzOTQgNy40NTY5OCAyMC4zNTk4IDkuNTMwNzkgMjAuNDMyOCAxMS43MTg2QzIwLjUwNTggMTMuOTA2NCAxOS43MjU3IDE2LjAzNyAxOC4yNTcyIDE3LjY2MDRDMTYuNzg4NiAxOS4yODM3IDE0Ljc0NjcgMjAuMjcyOCAxMi41NjI1IDIwLjQxODhaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PC9zdmc+IA==" alt=Facebook></a>
 <a href=https://twitter.com/CloudBeds/ target=_blank><img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIj48cGF0aCBkPSJNMTkuOTc0NCAxOS45NDgxTDE0LjAyODcgMTAuNjA1TDE5LjkxNjIgNC4xMjQ5OEMxOS45NzM1IDQuMDcxODUgMjAuMDE5IDQuMDA3MzkgMjAuMDUgMy45MzU2OUMyMC4wODA5IDMuODYzOTkgMjAuMDk2NiAzLjc4NjYyIDIwLjA5NjEgMy43MDg1M0MyMC4wOTU1IDMuNjMwNDMgMjAuMDc4NiAzLjU1MzMxIDIwLjA0NjYgMy40ODIwOEMyMC4wMTQ2IDMuNDEwODUgMTkuOTY4MSAzLjM0NzA3IDE5LjkxMDEgMy4yOTQ3OUMxOS44NTIgMy4yNDI1MiAxOS43ODM4IDMuMjAyOSAxOS43MDk2IDMuMTc4NDZDMTkuNjM1NCAzLjE1NDAyIDE5LjU1NyAzLjE0NTI5IDE5LjQ3OTIgMy4xNTI4NEMxOS40MDE1IDMuMTYwMzggMTkuMzI2MiAzLjE4NDAzIDE5LjI1ODEgMy4yMjIyOEMxOS4xOSAzLjI2MDUyIDE5LjEzMDYgMy4zMTI1MyAxOS4wODM3IDMuMzc0OThMMTMuNDA2MiA5LjYyMDYxTDkuNDc4MTEgMy40NDgxMUM5LjQyNyAzLjM2Nzc0IDkuMzU2MzEgMy4zMDE2NyA5LjI3MjY5IDMuMjU2MDhDOS4xODkwNiAzLjIxMDUgOS4wOTUyMyAzLjE4Njg5IDguOTk5OTggMy4xODc0OEg0LjQ5OTk4QzQuMzk5MjIgMy4xODc1MyA0LjMwMDMyIDMuMjE0NjQgNC4yMTM2MiAzLjI2NTk5QzQuMTI2OTIgMy4zMTczMyA0LjA1NTYgMy4zOTEwMiA0LjAwNzEyIDMuNDc5MzZDMy45NTg2NSAzLjU2NzY5IDMuOTM0NzkgMy42Njc0MyAzLjkzODA0IDMuNzY4MTRDMy45NDEyOSAzLjg2ODg1IDMuOTcxNTMgMy45NjY4MyA0LjAyNTYxIDQuMDUxODZMOS45NzEyMyAxMy4zOTVMNC4wODM3NCAxOS44NzVDMy45OTkzOCAxOS45ODczIDMuOTYwMTMgMjAuMTI3MiAzLjk3MzcgMjAuMjY3QzMuOTg3MjcgMjAuNDA2OSA0LjA1MjY4IDIwLjUzNjYgNC4xNTcwNyAyMC42MzA2QzQuMjYxNDUgMjAuNzI0NyA0LjM5NzI1IDIwLjc3NjIgNC41Mzc3NSAyMC43NzUyQzQuNjc4MjQgMjAuNzc0MSA0LjgxMzI2IDIwLjcyMDYgNC45MTYyMyAyMC42MjVMMTAuNTkzNyAxNC4zNzk0TDE0LjUyMTkgMjAuNTUxOUMxNC41NzMgMjAuNjMyMiAxNC42NDM3IDIwLjY5ODMgMTQuNzI3MyAyMC43NDM5QzE0LjgxMDkgMjAuNzg5NSAxNC45MDQ3IDIwLjgxMzEgMTUgMjAuODEyNUgxOS41QzE5LjYwMDcgMjAuODEyNCAxOS42OTk2IDIwLjc4NTMgMTkuNzg2MyAyMC43MzRDMTkuODczIDIwLjY4MjYgMTkuOTQ0NCAyMC42MDg5IDE5Ljk5MjggMjAuNTIwNkMyMC4wNDEzIDIwLjQzMjMgMjAuMDY1MiAyMC4zMzI1IDIwLjA2MTkgMjAuMjMxOEMyMC4wNTg3IDIwLjEzMTEgMjAuMDI4NCAyMC4wMzMxIDE5Ljk3NDQgMTkuOTQ4MVpNMTUuMzA4NCAxOS42ODc1TDUuNTI0NjcgNC4zMTI0OEg4LjY5MTU1TDE4LjQ3NTMgMTkuNjg3NUgxNS4zMDg0WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjwvc3ZnPiA=" alt=X></a>
 <a href=https://www.youtube.com/channel/UCyfR7GappZBy-uziWO9WLdQ/ target=_blank><img src=data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIj48cGF0aCBkPSJNMTUuMzEyMiAxMS41MzEzTDEwLjgxMjIgOC41MzEyN0MxMC43Mjc0IDguNDc0NzEgMTAuNjI4OSA4LjQ0MjI1IDEwLjUyNzEgOC40MzczNEMxMC40MjUzIDguNDMyNDMgMTAuMzI0MSA4LjQ1NTI2IDEwLjIzNDMgOC41MDMzOUMxMC4xNDQ1IDguNTUxNTIgMTAuMDY5NCA4LjYyMzE1IDEwLjAxNzIgOC43MTA2MkM5Ljk2NDg4IDguNzk4MDkgOS45MzczNSA4Ljg5ODEyIDkuOTM3NSA5LjAwMDAyVjE1QzkuOTM3MzUgMTUuMTAxOSA5Ljk2NDg4IDE1LjIwMTkgMTAuMDE3MiAxNS4yODk0QzEwLjA2OTQgMTUuMzc2OSAxMC4xNDQ1IDE1LjQ0ODUgMTAuMjM0MyAxNS40OTY2QzEwLjMyNDEgMTUuNTQ0OCAxMC40MjUzIDE1LjU2NzYgMTAuNTI3MSAxNS41NjI3QzEwLjYyODkgMTUuNTU3OCAxMC43Mjc0IDE1LjUyNTMgMTAuODEyMiAxNS40Njg4TDE1LjMxMjIgMTIuNDY4OEMxNS4zODk1IDEyLjQxNzUgMTUuNDUzIDEyLjM0NzggMTUuNDk2OSAxMi4yNjZDMTUuNTQwOCAxMi4xODQyIDE1LjU2MzggMTIuMDkyOCAxNS41NjM4IDEyQzE1LjU2MzggMTEuOTA3MiAxNS41NDA4IDExLjgxNTggMTUuNDk2OSAxMS43MzRDMTUuNDUzIDExLjY1MjIgMTUuMzg5NSAxMS41ODI2IDE1LjMxMjIgMTEuNTMxM1pNMTEuMDYyNSAxMy45NDkxVjEwLjA1MUwxMy45ODU2IDEyTDExLjA2MjUgMTMuOTQ5MVpNMjEuNzg3NSA2LjU2MjUyQzIxLjcwNjEgNi4yNDYzIDIxLjU1MDggNS45NTM5MyAyMS4zMzQ0IDUuNzA5NDVDMjEuMTE3OSA1LjQ2NDk4IDIwLjg0NjUgNS4yNzUzOCAyMC41NDI1IDUuMTU2MjdDMTcuMzQzOCAzLjkxNzgzIDEyLjIxMjggMy45Mzc1MiAxMiAzLjkzNzUyQzExLjc4NzIgMy45Mzc1MiA2LjY1NjI1IDMuOTE3ODMgMy40NTM3NSA1LjE1NjI3QzMuMTUwNDMgNS4yNzU4NyAyLjg3OTc4IDUuNDY1NjggMi42NjQwMiA1LjcxMDEzQzIuNDQ4MjUgNS45NTQ1OCAyLjI5MzUxIDYuMjQ2NjkgMi4yMTI1IDYuNTYyNTJDMS45NzM0NCA3LjQ4OTcxIDEuNjg3NSA5LjE4NzUyIDEuNjg3NSAxMkMxLjY4NzUgMTQuODEyNSAxLjk3MzQ0IDE2LjUxMDMgMi4yMTI1IDE3LjQzNzVDMi4yOTM4OSAxNy43NTM3IDIuNDQ5MiAxOC4wNDYxIDIuNjY1NjQgMTguMjkwNkMyLjg4MjA4IDE4LjUzNTEgMy4xNTM0OCAxOC43MjQ3IDMuNDU3NSAxOC44NDM4QzYuNjU2MjUgMjAuMDgyMiAxMS43ODYzIDIwLjA2MjUgMTIgMjAuMDYyNUgxMi4wNjY2QzEyLjcxNDQgMjAuMDYyNSAxNy41MDQxIDIwLjAyMTMgMjAuNTQ2MiAxOC44NDM4QzIwLjg1MDMgMTguNzI0NyAyMS4xMjE3IDE4LjUzNTEgMjEuMzM4MSAxOC4yOTA2QzIxLjU1NDYgMTguMDQ2MSAyMS43MDk5IDE3Ljc1MzcgMjEuNzkxMyAxNy40Mzc1QzIyLjAzMDMgMTYuNTEyMiAyMi4zMTYyIDE0LjgxOTEgMjIuMzE2MiAxMkMyMi4zMTYyIDkuMTgwOTYgMjIuMDMxMiA3LjQ4OTcxIDIxLjc4NzUgNi41NjI1MlpNMjAuNjk4MSAxNy4xNTYzQzIwLjY2MiAxNy4zMDA0IDIwLjU5MjIgMTcuNDMzOCAyMC40OTQ0IDE3LjU0NTZDMjAuMzk2NiAxNy42NTc1IDIwLjI3MzYgMTcuNzQ0NCAyMC4xMzU2IDE3Ljc5OTRDMTcuMTM1NiAxOC45NTUzIDEyLjA1NDQgMTguOTM3NSAxMiAxOC45Mzc1QzExLjk0NTYgMTguOTM3NSA2Ljg3MDk0IDE4Ljk1NjMgMy44NjcxOSAxNy43OTY2QzMuNzI5MTggMTcuNzQxNiAzLjYwNjIxIDE3LjY1NDYgMy41MDg0MSAxNy41NDI4QzMuNDEwNjIgMTcuNDMxIDMuMzQwNzkgMTcuMjk3NiAzLjMwNDY5IDE3LjE1MzVDMy4wNzg3NSAxNi4yOTE5IDIuODEyNSAxNC42OTgxIDIuODEyNSAxMkMyLjgxMjUgOS4zMDE4OSAzLjA3ODc1IDcuNzA4MTQgMy4zMDE4OCA2Ljg0Mzc3QzMuMzM3OTggNi42OTk2NyAzLjQwNzggNi41NjYyMiAzLjUwNTYgNi40NTQ0QzMuNjAzNCA2LjM0MjU5IDMuNzI2MzcgNi4yNTU2MSAzLjg2NDM4IDYuMjAwNjRDNi43NTU2MyA1LjA4Njg5IDExLjU4MDkgNS4wNjI1MiAxMS45Nzc1IDUuMDYyNTJIMTJDMTIuMDUwNiA1LjA2MjUyIDE3LjEyOTEgNS4wNDM3NyAyMC4xMzI4IDYuMjAzNDZDMjAuMjcwOCA2LjI1ODQyIDIwLjM5MzggNi4zNDU0IDIwLjQ5MTYgNi40NTcyMUMyMC41ODk0IDYuNTY5MDMgMjAuNjU5MiA2LjcwMjQ4IDIwLjY5NTMgNi44NDY1OEMyMC45MTg0IDcuNzA4MTQgMjEuMTg0NyA5LjMwMTg5IDIxLjE4NDcgMTIuMDAyOEMyMS4xODQ3IDE0LjcwMzggMjAuOTIxMiAxNi4yOTE5IDIwLjY5ODEgMTcuMTU2M1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48L3N2Zz4g alt=YouTube></a>
 </div>
 </div>
 </div>
 </div>
 
 <div class="max-w-screen-desktop mx-auto text-xs text-neutral-chalk-07 border-t border-neutral-coffee-03 pt-6 pb-6 space-y-6 px-4 xl:px-4 2xl:px-0">
 <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
 <div>
 <div class="flex flex-wrap gap-x-2 gap-y-1">
 <a class="no-underline hover:underline text-neutral-white" href={{ route('home') }}terms/>Terms of Service</a> |
 <a class="no-underline hover:underline text-neutral-white" href={{ route('home') }}privacy-policy/>Privacy Policy</a> |
 <a class="no-underline hover:underline text-neutral-white" href={{ route('home') }}cloudbeds-data-security/>Data Security</a> |
 <a class="no-underline hover:underline text-neutral-white" href={{ route('home') }}cookie-policy/>Cookie Policy</a> |
 <a class="no-underline hover:underline text-neutral-white" href={{ route('home') }}accessibility/>Accessibility</a> |
 <a class="no-underline hover:underline text-neutral-white" href={{ route('home') }}sitemap/>Sitemap</a> 
 </div>
 <div class=mt-2>
 <a class="no-underline hover:underline text-neutral-white" href={{ route('home') }}privacy-policy/#right-to-deletion>Do Not Sell or Share My Personal Information</a>
 </div>
 </div>
 <div class="flex gap-4">
 <img src=data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjEiIGhlaWdodD0iNTQiIHZpZXdCb3g9IjAgMCAxMjEgNTQiIGZpbGw9Im5vbmUiPjxnIGNsaXAtcGF0aD0idXJsKCNjbGlwMF8xMzEyXzM1ODQxKSI+PHBhdGggZD0iTTU4LjI5MTkgMjMuMDI5VjIyLjk4N0M1OC4yODM3IDIxLjk1OCA1OC40ODIyIDIwLjkzNzggNTguODc1NCAxOS45ODY5QzU5LjI2ODcgMTkuMDM2IDU5Ljg0ODggMTguMTczNyA2MC41ODEzIDE3LjQ1MUM2MS4zMTM5IDE2LjcyODMgNjIuMTg0IDE2LjE2IDYzLjE0MDIgMTUuNzc5N0M2NC4wOTYzIDE1LjM5OTQgNjUuMTE5MSAxNS4yMTQ5IDY2LjE0NzkgMTUuMjM3QzY4LjMwMzYgMTUuMTIyOSA3MC40MTc5IDE1Ljg2MDYgNzIuMDM0OCAxNy4yOTFMNjkuOTU4OSAxOS43OTZDNjguOTA0MSAxOC43OTMxIDY3LjQ5NiAxOC4yNDcyIDY2LjA0MDkgMTguMjc3QzY0Ljg1MjkgMTguMzI4OSA2My43MzM5IDE4Ljg0OSA2Mi45MjgyIDE5LjcyMzVDNjIuMTIyNCAyMC41OTc5IDYxLjY5NTYgMjEuNzU1OCA2MS43NDA4IDIyLjk0NFYyMi45ODdDNjEuNzA0OCAyMy42MDIzIDYxLjc5NTkgMjQuMjE4NSA2Mi4wMDg0IDI0Ljc5NzFDNjIuMjIwOSAyNS4zNzU4IDYyLjU1MDMgMjUuOTA0NSA2Mi45NzYgMjYuMzUwM0M2My40MDE3IDI2Ljc5NjEgNjMuOTE0NyAyNy4xNDk0IDY0LjQ4MjkgMjcuMzg4M0M2NS4wNTExIDI3LjYyNzIgNjUuNjYyNSAyNy43NDY2IDY2LjI3ODkgMjcuNzM5QzY3LjM4MSAyNy43NzExIDY4LjQ2NTMgMjcuNDU2MyA2OS4zNzg4IDI2LjgzOVYyNC42OTlINjYuMDYwOFYyMS44NDlINzIuNTY5OFYyOC4zNTdDNzAuNzkzMyAyOS44OTU2IDY4LjUyMDEgMzAuNzM5NiA2Ni4xNjk5IDMwLjczM0M2NS4xMzYyIDMwLjc4NTUgNjQuMTAyOCAzMC42MjM2IDYzLjEzNDggMzAuMjU3NEM2Mi4xNjY4IDI5Ljg5MTEgNjEuMjg1IDI5LjMyODUgNjAuNTQ1MSAyOC42MDQ4QzU5LjgwNTEgMjcuODgxMiA1OS4yMjI5IDI3LjAxMjIgNTguODM1MSAyNi4wNTI2QzU4LjQ0NzMgMjUuMDkzIDU4LjI2MjQgMjQuMDYzNSA1OC4yOTE5IDIzLjAyOVoiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNNzUuNzQ3MSAxNS40OTRIODEuNTkyMUM4Ni4zMDIxIDE1LjQ5NCA4OS41NTYxIDE4LjcyNiA4OS41NTYxIDIyLjk0NFYyMi45ODdDODkuNTU2MSAyNy4yMDQgODYuMzAyMSAzMC40NzkgODEuNTkyMSAzMC40NzlINzUuNzQ4MUw3NS43NDcxIDE1LjQ5NFpNODEuNTkyMSAyNy41MDNDODIuMTkwOSAyNy41Mzg2IDgyLjc5MDQgMjcuNDQ3NSA4My4zNTE3IDI3LjIzNTlDODMuOTEzIDI3LjAyNDIgODQuNDIzMyAyNi42OTY2IDg0Ljg0OTUgMjYuMjc0NUM4NS4yNzU3IDI1Ljg1MjQgODUuNjA4MSAyNS4zNDUyIDg1LjgyNTIgMjQuNzg2Qzg2LjA0MjIgMjQuMjI2NyA4Ni4xMzg5IDIzLjYyODEgODYuMTA5MSAyMy4wMjlWMjIuOTg3Qzg2LjE0MDQgMjIuMzg1NSA4Ni4wNDUxIDIxLjc4NDEgODUuODI5MiAyMS4yMjE4Qzg1LjYxMzMgMjAuNjU5NSA4NS4yODE3IDIwLjE0ODkgODQuODU1OCAxOS43MjNDODQuNDMgMTkuMjk3IDgzLjkxOTQgMTguOTY1MyA4My4zNTcxIDE4Ljc0OTNDODIuNzk0OSAxOC41MzMyIDgyLjE5MzYgMTguNDM3NyA4MS41OTIxIDE4LjQ2OUg3OS4wNDUxVjI3LjUwM0g4MS41OTIxWiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik05Mi40OTE5IDE1LjQ5NEg5OC42MTRDMTAyLjE4OSAxNS40OTQgMTA0LjM1MSAxNy42MTMgMTA0LjM1MSAyMC42NzRWMjAuNzE3QzEwNC4zNTEgMjQuMTg1IDEwMS42NTEgMjUuOTg0IDk4LjI5MzkgMjUuOTg0SDk1Ljc5MlYzMC40ODRIOTIuNDkxOVYxNS40OTRaTTk4LjQgMjMuMDVDOTguNzIzOSAyMy4wOTExIDk5LjA1MjggMjMuMDYzNCA5OS4zNjUzIDIyLjk2ODdDOTkuNjc3OCAyMi44NzM5IDk5Ljk2NjcgMjIuNzE0MyAxMDAuMjEzIDIyLjUwMDJDMTAwLjQ2IDIyLjI4NjEgMTAwLjY1OCAyMi4wMjI0IDEwMC43OTYgMjEuNzI2M0MxMDAuOTM0IDIxLjQzMDIgMTAxLjAwNyAyMS4xMDg0IDEwMS4wMTIgMjAuNzgyVjIwLjczOUMxMDEuMDEyIDE5LjI2MSA5OS45ODM5IDE4LjQ2OSA5OC4zMzU5IDE4LjQ2OUg5NS43OTJWMjMuMDQ5TDk4LjQgMjMuMDVaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTEwNi43OTIgMTUuNDk0SDExMy42NDJDMTE0LjQzNCAxNS40NDQyIDExNS4yMjkgMTUuNTUzIDExNS45NzggMTUuODEzOEMxMTYuNzI4IDE2LjA3NDYgMTE3LjQxOSAxNi40ODIzIDExOC4wMDkgMTcuMDEzQzExOC40NDEgMTcuNDY5MyAxMTguNzc3IDE4LjAwNzYgMTE4Ljk5OCAxOC41OTZDMTE5LjIxOSAxOS4xODQ0IDExOS4zMTkgMTkuODExIDExOS4yOTQgMjAuNDM5VjIwLjQ4MkMxMTkuMzQyIDIxLjUwMTEgMTE5LjA1NCAyMi41MDc4IDExOC40NzMgMjMuMzQ3MUMxMTcuODkzIDI0LjE4NjQgMTE3LjA1MyAyNC44MTE4IDExNi4wODMgMjUuMTI3TDExOS43NDQgMzAuNDc5SDExNS44OTJMMTEyLjY4MSAyNS42ODRIMTEwLjA5MlYzMC40NzlIMTA2Ljc5MlYxNS40OTRaTTExMy40MjggMjIuNzcyQzExNS4wMzQgMjIuNzcyIDExNS45NTUgMjEuOTE1IDExNS45NTUgMjAuNjUzVjIwLjYxQzExNS45NTUgMTkuMTk3IDExNC45NjkgMTguNDY5IDExMy4zNjQgMTguNDY5SDExMC4wOTJWMjIuNzY5TDExMy40MjggMjIuNzcyWiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik01OC4yOTE5IDM2LjU3NlYzNi41NTVDNTguMjgzNCAzNi4wNzUxIDU4LjM3MjEgMzUuNTk4NCA1OC41NTI3IDM1LjE1MzdDNTguNzMzMyAzNC43MDg5IDU5LjAwMjIgMzQuMzA1NCA1OS4zNDI5IDMzLjk2NzNDNTkuNjgzNyAzMy42MjkzIDYwLjA4OTQgMzMuMzYzNyA2MC41MzU1IDMzLjE4NjZDNjAuOTgxNyAzMy4wMDk2IDYxLjQ1OSAzMi45MjQ2IDYxLjkzODkgMzIuOTM3QzYyLjQ0OSAzMi45MTE3IDYyLjk1ODcgMzIuOTk0OCA2My40MzQzIDMzLjE4MUM2My45MDk5IDMzLjM2NzIgNjQuMzQwNSAzMy42NTIxIDY0LjY5NzkgMzQuMDE3TDYzLjcxNzkgMzUuMTQ2QzYzLjI0NzggMzQuNjU5IDYyLjYwNTUgMzQuMzc1NyA2MS45Mjg5IDM0LjM1N0M2MS42NTEyIDM0LjM2MjUgNjEuMzc3NSAzNC40MjM4IDYxLjEyNCAzNC41MzcyQzYwLjg3MDUgMzQuNjUwNSA2MC42NDIzIDM0LjgxMzcgNjAuNDUzIDM1LjAxNjlDNjAuMjYzOCAzNS4yMjAxIDYwLjExNzMgMzUuNDU5NCA2MC4wMjIzIDM1LjcyMDNDNTkuOTI3MyAzNS45ODEzIDU5Ljg4NTcgMzYuMjU4NyA1OS44OTk5IDM2LjUzNlYzNi41NTVDNTkuODgzNiAzNi44MzM5IDU5LjkyMzYgMzcuMTEzMiA2MC4wMTc2IDM3LjM3NjJDNjAuMTExNiAzNy42MzkzIDYwLjI1NzcgMzcuODgwNyA2MC40NDcxIDM4LjA4NkM2MC42MzY0IDM4LjI5MTMgNjAuODY1MyAzOC40NTY0IDYxLjExOTkgMzguNTcxNEM2MS4zNzQ1IDM4LjY4NjMgNjEuNjQ5NiAzOC43NDg4IDYxLjkyODkgMzguNzU1QzYyLjI3NTIgMzguNzUxOCA2Mi42MTcxIDM4LjY3NzQgNjIuOTMzNSAzOC41MzY1QzYzLjI0OTggMzguMzk1NiA2My41MzM4IDM4LjE5MTIgNjMuNzY3OSAzNy45MzZMNjQuNzQ3OSAzOC45MjVDNjQuMzk1NiAzOS4zMzcgNjMuOTU0MiAzOS42NjM1IDYzLjQ1NzIgMzkuODc5OUM2Mi45NjAyIDQwLjA5NjIgNjIuNDIwNSA0MC4xOTY4IDYxLjg3ODkgNDAuMTc0QzYxLjQwNDggNDAuMTgxNiA2MC45MzQgNDAuMDkzNyA2MC40OTQ3IDM5LjkxNTRDNjAuMDU1MyAzOS43MzcxIDU5LjY1NjQgMzkuNDcyMiA1OS4zMjE2IDM5LjEzNjRDNTguOTg2OSAzOC44MDA2IDU4LjcyMzIgMzguNDAwOSA1OC41NDYzIDM3Ljk2MUM1OC4zNjk0IDM3LjUyMTEgNTguMjgyOCAzNy4wNTAxIDU4LjI5MTkgMzYuNTc2WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik02NS40NzQ5IDM2LjU3NlYzNi41NTVDNjUuNTAzOSAzNS41ODk5IDY1LjkwNzEgMzQuNjczOSA2Ni41OTkyIDM0LjAwMDZDNjcuMjkxMyAzMy4zMjczIDY4LjIxODEgMzIuOTQ5NiA2OS4xODM3IDMyLjk0NzFDNzAuMTQ5MiAzMi45NDQ2IDcxLjA3NzkgMzMuMzE3NyA3MS43NzM0IDMzLjk4NzRDNzIuNDY4OSAzNC42NTcxIDcyLjg3NjggMzUuNTcxIDcyLjkxMDkgMzYuNTM2VjM2LjU1NUM3Mi44ODIgMzcuNTIwMSA3Mi40NzkxIDM4LjQzNjIgNzEuNzg3MiAzOS4xMDk3QzcxLjA5NTMgMzkuNzgzMiA3MC4xNjg2IDQwLjE2MTIgNjkuMjAzIDQwLjE2NEM2OC4yMzc1IDQwLjE2NjcgNjcuMzA4NyAzOS43OTM5IDY2LjYxMjkgMzkuMTI0M0M2NS45MTcyIDM4LjQ1NDggNjUuNTA5MSAzNy41NDA5IDY1LjQ3NDkgMzYuNTc2Wk03MS4zMDA5IDM2LjU3NlYzNi41NTVDNzEuMzExMSAzNi4yNzAyIDcxLjI2MzggMzUuOTg2MyA3MS4xNjIgMzUuNzIwMkM3MS4wNjAzIDM1LjQ1NDEgNzAuOTA2IDM1LjIxMTEgNzAuNzA4MyAzNS4wMDU5QzcwLjUxMDcgMzQuODAwNiA3MC4yNzM5IDM0LjYzNzIgNzAuMDExOCAzNC41MjU0QzY5Ljc0OTcgMzQuNDEzNiA2OS40Njc4IDM0LjM1NTYgNjkuMTgyOSAzNC4zNTVDNjguOSAzNC4zNTM3IDY4LjYxOTggMzQuNDA5NyA2OC4zNTkyIDM0LjUxOThDNjguMDk4NiAzNC42Mjk4IDY3Ljg2MyAzNC43OTE2IDY3LjY2NjcgMzQuOTk1M0M2Ny40NzA0IDM1LjE5ODkgNjcuMzE3NSAzNS40NDAzIDY3LjIxNzEgMzUuNzA0OEM2Ny4xMTY4IDM1Ljk2OTMgNjcuMDcxMSAzNi4yNTE0IDY3LjA4MjkgMzYuNTM0VjM2LjU1M0M2Ny4wNzI5IDM2LjgzNzcgNjcuMTIwNCAzNy4xMjE2IDY3LjIyMjMgMzcuMzg3N0M2Ny4zMjQzIDM3LjY1MzggNjcuNDc4NyAzNy44OTY2IDY3LjY3NjMgMzguMTAxOEM2Ny44NzQgMzguMzA3MSA2OC4xMTA5IDM4LjQ3MDUgNjguMzczIDM4LjU4MjNDNjguNjM1MSAzOC42OTQyIDY4LjkxNjkgMzguNzUyMiA2OS4yMDE4IDM4Ljc1M0M2OS40ODQ1IDM4Ljc1NDMgNjkuNzY0NSAzOC42OTgzIDcwLjAyNDkgMzguNTg4NEM3MC4yODUzIDM4LjQ3ODQgNzAuNTIwNyAzOC4zMTY4IDcwLjcxNjkgMzguMTEzNEM3MC45MTMxIDM3LjkwOTkgNzEuMDY2IDM3LjY2ODcgNzEuMTY2NCAzNy40MDQ1QzcxLjI2NjcgMzcuMTQwMyA3MS4zMTI1IDM2Ljg1ODQgNzEuMzAwOSAzNi41NzZaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTc0LjI4NDkgMzMuMDU3SDc1Ljk0MzlMNzcuNzgyOSAzNi4wMTZMNzkuNjIxOSAzMy4wNTdIODEuMjgwOVY0MC4wNTdINzkuNzUxOVYzNS40OUw3Ny43ODI5IDM4LjQ3OEg3Ny43NDI5TDc1Ljc5MzkgMzUuNTJWNDAuMDQ5SDc0LjI4NDlWMzMuMDU3WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik04Mi45NjQ4IDMzLjA1N0g4NS44MjI4Qzg2LjE2MjIgMzMuMDE3MiA4Ni41MDYyIDMzLjA1MDQgODYuODMxOCAzMy4xNTQzQzg3LjE1NzMgMzMuMjU4MSA4Ny40NTY5IDMzLjQzMDMgODcuNzEwNSAzMy42NTk0Qzg3Ljk2NDIgMzMuODg4NCA4OC4xNjYgMzQuMTY4OSA4OC4zMDI0IDM0LjQ4MjJDODguNDM4OSAzNC43OTU1IDg4LjUwNjkgMzUuMTM0MyA4OC41MDE5IDM1LjQ3NlYzNS40OTQ5Qzg4LjUwMTkgMzcuMTE0OSA4Ny4yNDE5IDM3Ljk1MzkgODUuNjcyOSAzNy45NTM5SDg0LjUwMzhWNDAuMDUzOUg4Mi45NjQ4VjMzLjA1N1pNODUuNzIyOSAzNi41ODVDODUuODc0MSAzNi42MDQxIDg2LjAyNzYgMzYuNTkxMSA4Ni4xNzM1IDM2LjU0NjlDODYuMzE5MyAzNi41MDI2IDg2LjQ1NDIgMzYuNDI4MSA4Ni41NjkyIDM2LjMyODFDODYuNjg0MyAzNi4yMjgyIDg2Ljc3NjkgMzYuMTA1IDg2Ljg0MTIgMzUuOTY2OEM4Ni45MDU0IDM1LjgyODYgODYuOTM5NyAzNS42NzgzIDg2Ljk0MTkgMzUuNTI1OVYzNS41MDU5Qzg2Ljk0MTkgMzQuODE1OSA4Ni40NjI5IDM0LjQ0NyA4NS42OTI5IDM0LjQ0N0g4NC41MDM4VjM2LjU4NUg4NS43MjI5WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik04OS42NDQgMzMuMDU3SDkxLjE4NDFWMzguNjU3SDk0LjY3MlY0MC4wNTdIODkuNjQ0VjMzLjA1N1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNOTUuOTA1IDMzLjA1N0g5Ny40NDRWNDAuMDU3SDk1LjkwNVYzMy4wNTdaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTEwMS41OTIgMzMuMDA3SDEwMy4wMTFMMTA2LjAxMSA0MC4wNTNIMTA0LjQwMkwxMDMuNzYyIDM4LjQ4NEgxMDAuODAzTDEwMC4xNjQgNDAuMDUzSDk4LjU5MkwxMDEuNTkyIDMzLjAwN1pNMTAzLjIxMiAzNy4xMjVMMTAyLjI4MiAzNC44NTZMMTAxLjM1MiAzNy4xMjVIMTAzLjIxMloiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNMTA3LjA5MiAzMy4wNTdIMTA4LjUxMUwxMTEuNzkgMzcuMzY1VjMzLjA1N0gxMTMuMzA5VjQwLjA1N0gxMTIuMDAyTDEwOC42MTQgMzUuNjFWNDAuMDQ5SDEwNy4wOTJWMzMuMDU3WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0xMTYuNjI0IDM0LjQ3NkgxMTQuNDkyVjMzLjA1N0gxMjAuMjkyVjM0LjQ3NkgxMTguMTYzVjQwLjA0OUgxMTYuNjI0VjM0LjQ3NloiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNMzMuMzAwOSAyMi45ODlWMjAuOTU2QzMzLjI4IDE5LjI5MzIgMzIuNjA0OCAxNy43MDU2IDMxLjQyMTUgMTYuNTM3MUMzMC4yMzgzIDE1LjM2ODcgMjguNjQyMyAxNC43MTM1IDI2Ljk3OTQgMTQuNzEzNUMyNS4zMTY1IDE0LjcxMzUgMjMuNzIwNSAxNS4zNjg3IDIyLjUzNzMgMTYuNTM3MUMyMS4zNTQgMTcuNzA1NiAyMC42Nzg4IDE5LjI5MzIgMjAuNjU3OSAyMC45NTZWMjIuOTlDMjAuMTEzNSAyMy4yODY1IDE5LjY1OTEgMjMuNzI0MSAxOS4zNDIzIDI0LjI1NjlDMTkuMDI1NiAyNC43ODk4IDE4Ljg1ODIgMjUuMzk4MSAxOC44NTc5IDI2LjAxOFYzNC4yNDlDMTguODU5IDM1LjE2MzQgMTkuMjIyNyAzNi4wNCAxOS44NjkzIDM2LjY4NjZDMjAuNTE1OCAzNy4zMzMyIDIxLjM5MjUgMzcuNjk2OSAyMi4zMDY5IDM3LjY5OEgzMS42NTI5QzMyLjU2NzMgMzcuNjk2OSAzMy40NDQgMzcuMzMzMiAzNC4wOTA1IDM2LjY4NjZDMzQuNzM3MSAzNi4wNCAzNS4xMDA4IDM1LjE2MzQgMzUuMTAxOSAzNC4yNDlWMjYuMDE2QzM1LjEwMDkgMjUuMzk2MyAzNC45MzMxIDI0Ljc4ODIgMzQuNjE2MiAyNC4yNTU3QzM0LjI5OTQgMjMuNzIzMSAzMy44NDUgMjMuMjg1NiAzMy4zMDA5IDIyLjk4OVpNMjEuOTA5OSAyMC45NTZDMjEuOTA5OSAxOS42MTE2IDIyLjQ0NCAxOC4zMjIzIDIzLjM5NDYgMTcuMzcxN0MyNC4zNDUyIDE2LjQyMSAyNS42MzQ1IDE1Ljg4NyAyNi45Nzg5IDE1Ljg4N0MyOC4zMjMzIDE1Ljg4NyAyOS42MTI2IDE2LjQyMSAzMC41NjMyIDE3LjM3MTdDMzEuNTEzOSAxOC4zMjIzIDMyLjA0NzkgMTkuNjExNiAzMi4wNDc5IDIwLjk1NlYyMi41OTRDMzEuOTE1MiAyMi41Nzc5IDMxLjc4MTYgMjIuNTY5NSAzMS42NDc5IDIyLjU2OUgzMS4zMDk5VjIxLjExNUMzMS4zMTg2IDIwLjU0MDIgMzEuMjEzIDE5Ljk2OTUgMzAuOTk5MSAxOS40MzU5QzMwLjc4NTEgMTguOTAyNCAzMC40NjczIDE4LjQxNjcgMzAuMDYzOSAxOC4wMDcyQzI5LjY2MDUgMTcuNTk3NyAyOS4xNzk4IDE3LjI3MjUgMjguNjQ5NSAxNy4wNTA1QzI4LjExOTMgMTYuODI4NSAyNy41NTAyIDE2LjcxNDEgMjYuOTc1NCAxNi43MTQxQzI2LjQwMDYgMTYuNzE0MSAyNS44MzE1IDE2LjgyODUgMjUuMzAxMyAxNy4wNTA1QzI0Ljc3MSAxNy4yNzI1IDI0LjI5MDMgMTcuNTk3NyAyMy44ODY5IDE4LjAwNzJDMjMuNDgzNSAxOC40MTY3IDIzLjE2NTcgMTguOTAyNCAyMi45NTE4IDE5LjQzNTlDMjIuNzM3OCAxOS45Njk1IDIyLjYzMjIgMjAuNTQwMiAyMi42NDA5IDIxLjExNVYyMi41NjlIMjIuMzAxOUMyMi4xNjgyIDIyLjU2OTYgMjIuMDM0NiAyMi41Nzc5IDIxLjkwMTkgMjIuNTk0TDIxLjkwOTkgMjAuOTU2Wk0zMC4wNjE5IDIyLjU2OUgyMy44OTE5VjIxLjExNUMyMy44ODQ1IDIwLjcwNTUgMjMuOTU4OCAyMC4yOTg3IDI0LjExMDQgMTkuOTE4MkMyNC4yNjIgMTkuNTM3OCAyNC40ODc5IDE5LjE5MTQgMjQuNzc0OSAxOC44OTkyQzI1LjA2MTggMTguNjA3IDI1LjQwNDEgMTguMzc0OSAyNS43ODE4IDE4LjIxNjVDMjYuMTU5NCAxOC4wNTgxIDI2LjU2NDkgMTcuOTc2NSAyNi45NzQ0IDE3Ljk3NjVDMjcuMzgzOSAxNy45NzY1IDI3Ljc4OTQgMTguMDU4MSAyOC4xNjcgMTguMjE2NUMyOC41NDQ3IDE4LjM3NDkgMjguODg3IDE4LjYwNyAyOS4xNzQgMTguODk5MkMyOS40NjA5IDE5LjE5MTQgMjkuNjg2OCAxOS41Mzc4IDI5LjgzODQgMTkuOTE4MkMyOS45OSAyMC4yOTg3IDMwLjA2NDMgMjAuNzA1NSAzMC4wNTY5IDIxLjExNUwzMC4wNjE5IDIyLjU2OVpNMzMuODQ4OSAzNC4yNTFDMzMuODQ4OSAzNC44MzQ1IDMzLjYxNzEgMzUuMzk0IDMzLjIwNDUgMzUuODA2NkMzMi43OTIgMzYuMjE5MiAzMi4yMzI0IDM2LjQ1MSAzMS42NDg5IDM2LjQ1MUgyMi4zMDI5QzIxLjcxOTQgMzYuNDUxIDIxLjE1OTggMzYuMjE5MiAyMC43NDczIDM1LjgwNjZDMjAuMzM0NyAzNS4zOTQgMjAuMTAyOSAzNC44MzQ1IDIwLjEwMjkgMzQuMjUxVjI2LjAxOEMyMC4xMDI5IDI1LjQzNDUgMjAuMzM0NyAyNC44NzQ5IDIwLjc0NzMgMjQuNDYyNEMyMS4xNTk4IDI0LjA0OTggMjEuNzE5NCAyMy44MTggMjIuMzAyOSAyMy44MThIMzEuNjQ4OUMzMi4yMzI0IDIzLjgxOCAzMi43OTIgMjQuMDQ5OCAzMy4yMDQ1IDI0LjQ2MjRDMzMuNjE3MSAyNC44NzQ5IDMzLjg0ODkgMjUuNDM0NSAzMy44NDg5IDI2LjAxOFYzNC4yNTFaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTI2Ljk3ODkgMjYuMTM4QzI2LjQ4MTkgMjYuMTM3NCAyNS45OTYxIDI2LjI4NTMgMjUuNTgzNyAyNi41NjI2QzI1LjE3MTMgMjYuODM5OSAyNC44NTExIDI3LjIzNCAyNC42NjQyIDI3LjY5NDVDMjQuNDc3MyAyOC4xNTUgMjQuNDMyMSAyOC42NjA4IDI0LjUzNDUgMjkuMTQ3MUMyNC42MzY5IDI5LjYzMzQgMjQuODgyMiAzMC4wNzggMjUuMjM4OSAzMC40MjRWMzIuMzkxQzI1LjIzODkgMzIuODUyNSAyNS40MjIyIDMzLjI5NTEgMjUuNzQ4NSAzMy42MjE0QzI2LjA3NDkgMzMuOTQ3NyAyNi41MTc0IDM0LjEzMSAyNi45Nzg5IDM0LjEzMUMyNy40NDA0IDM0LjEzMSAyNy44ODMgMzMuOTQ3NyAyOC4yMDkzIDMzLjYyMTRDMjguNTM1NiAzMy4yOTUxIDI4LjcxODkgMzIuODUyNSAyOC43MTg5IDMyLjM5MVYzMC40MjRDMjkuMDc1NiAzMC4wNzggMjkuMzIwOSAyOS42MzM0IDI5LjQyMzMgMjkuMTQ3MUMyOS41MjU3IDI4LjY2MDggMjkuNDgwNiAyOC4xNTUgMjkuMjkzNiAyNy42OTQ1QzI5LjEwNjcgMjcuMjM0IDI4Ljc4NjUgMjYuODM5OSAyOC4zNzQxIDI2LjU2MjZDMjcuOTYxNyAyNi4yODUzIDI3LjQ3NTkgMjYuMTM3NCAyNi45Nzg5IDI2LjEzOFpNMjcuNzE5OSAyOS42MzhDMjcuNjQxNyAyOS42OTU5IDI3LjU3ODIgMjkuNzcxMyAyNy41MzQyIDI5Ljg1ODFDMjcuNDkwMyAyOS45NDQ5IDI3LjQ2NzMgMzAuMDQwNyAyNy40NjY5IDMwLjEzOFYzMi4zOTJDMjcuNDY2OSAzMi41MjE0IDI3LjQxNTUgMzIuNjQ1NiAyNy4zMjQgMzIuNzM3MUMyNy4yMzI1IDMyLjgyODYgMjcuMTA4MyAzMi44OCAyNi45Nzg5IDMyLjg4QzI2Ljg0OTUgMzIuODggMjYuNzI1NCAzMi44Mjg2IDI2LjYzMzggMzIuNzM3MUMyNi41NDIzIDMyLjY0NTYgMjYuNDkwOSAzMi41MjE0IDI2LjQ5MDkgMzIuMzkyVjMwLjEzOEMyNi40OTA4IDMwLjA0MDggMjYuNDY3OSAyOS45NDUgMjYuNDI0MSAyOS44NTgyQzI2LjM4MDQgMjkuNzcxMyAyNi4zMTcgMjkuNjk2IDI2LjIzODkgMjkuNjM4QzI2LjAyODMgMjkuNDgyMiAyNS44NzIyIDI5LjI2MzkgMjUuNzkyOSAyOS4wMTQyQzI1LjcxMzUgMjguNzY0NSAyNS43MTUgMjguNDk2MSAyNS43OTcgMjguMjQ3M0MyNS44NzkxIDI3Ljk5ODUgMjYuMDM3NSAyNy43ODE5IDI2LjI0OTggMjcuNjI4NEMyNi40NjIxIDI3LjQ3NDggMjYuNzE3NCAyNy4zOTIyIDI2Ljk3OTQgMjcuMzkyMkMyNy4yNDE0IDI3LjM5MjIgMjcuNDk2NyAyNy40NzQ4IDI3LjcwOSAyNy42Mjg0QzI3LjkyMTMgMjcuNzgxOSAyOC4wNzk4IDI3Ljk5ODUgMjguMTYxOCAyOC4yNDczQzI4LjI0MzggMjguNDk2MSAyOC4yNDUzIDI4Ljc2NDUgMjguMTY1OSAyOS4wMTQyQzI4LjA4NjYgMjkuMjYzOSAyNy45MzA1IDI5LjQ4MjIgMjcuNzE5OSAyOS42MzhaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTI2Ljk3ODkgMC4zMDI5NzlMMjcuODM2OSAyLjk0Mjk4SDMwLjYxMTlMMjguMzY2OSA0LjU3Mzk4TDI5LjIyNDkgNy4yMTM5OEwyNi45Nzk5IDUuNTgyOThMMjQuNzM0OSA3LjIxMzk4TDI1LjU5MjkgNC41NzM5OEwyMy4zNDc5IDIuOTQyOThIMjYuMTIyOUwyNi45Nzg5IDAuMzAyOTc5WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0zOC42ODU5IDMuNDY0OTdMMzkuNTQzOSA2LjEwNDk3SDQyLjMxOUw0MC4wNzM5IDcuNzM1OTZMNDAuOTMxOSAxMC4zNzZMMzguNjg1OSA4Ljc0ODk2TDM2LjQ0MDkgMTAuMzhMMzcuMjk5IDcuNzM5OTdMMzUuMDU0IDYuMTA4OTZIMzcuODI4OUwzOC42ODU5IDMuNDY0OTdaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTQ3LjIyOTkgMTIuMDc3TDQ4LjA4NzkgMTQuNzE3SDUwLjg2MjlMNDguNjE3OSAxNi4zNDlMNDkuNDc1OSAxOC45ODlMNDcuMjMwOSAxNy4zNThMNDQuOTg1OSAxOC45ODlMNDUuODQzOSAxNi4zNDlMNDMuNTk4OSAxNC43MThINDYuMzczOUw0Ny4yMjk5IDEyLjA3N1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNNTAuMzI0OCAyMy43ODRMNTEuMTgyOCAyNi40MjRINTMuOTU3OEw1MS43MTI4IDI4LjA1NUw1Mi41NzA4IDMwLjY5NUw1MC4zMjU4IDI5LjA2NEw0OC4wODA4IDMwLjY5NUw0OC45Mzg4IDI4LjA1NUw0Ni42OTM4IDI2LjQyNEg0OS40Njg4TDUwLjMyNDggMjMuNzg0WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik00Ny4yOTggMzUuNDlMNDguMTU2IDM4LjEzSDUwLjkzMUw0OC42ODYgMzkuNzYxTDQ5LjU0NCA0Mi40MDFMNDcuMjk5IDQwLjc3TDQ1LjA1NCA0Mi40MDFMNDUuOTEyIDM5Ljc2MUw0My42NjcgMzguMTNINDYuNDQyTDQ3LjI5OCAzNS40OVoiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNMzguNjE5IDQ0LjAzNUwzOS40NzcgNDYuNjc1SDQyLjI1Mkw0MC4wMDcgNDguMzA2TDQwLjg2NSA1MC45NDZMMzguNjIgNDkuMzE1TDM2LjM3NSA1MC45NDZMMzcuMjMzIDQ4LjMwNkwzNC45ODggNDYuNjc1SDM3Ljc2M0wzOC42MTkgNDQuMDM1WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0yNi45Nzg5IDQ2Ljk5NUwyNy44MzY5IDQ5LjYzNUgzMC42MTE5TDI4LjM2NjkgNTEuMjY2TDI5LjIyNDkgNTMuOTA2TDI2Ljk3OTkgNTIuMjc1TDI0LjczNDkgNTMuOTA2TDI1LjU5MjkgNTEuMjY2TDIzLjM0NzkgNDkuNjM1SDI2LjEyMjlMMjYuOTc4OSA0Ni45OTVaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTE1LjM0IDQ0LjEwMkwxNi4xOTggNDYuNzQySDE4Ljk3M0wxNi43MjggNDguMzczTDE3LjU4NiA1MS4wMTNMMTUuMzQxIDQ5LjM4MkwxMy4wOTYgNTEuMDEzTDEzLjk1NCA0OC4zNzNMMTEuNzA5IDQ2Ljc0MkgxNC40ODRMMTUuMzQgNDQuMTAyWiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik02Ljc5MTg5IDM1LjU1N0w3LjY0OTg5IDM4LjE5N0gxMC40MjQ5TDguMTc5ODkgMzkuODI4TDkuMDM3ODkgNDIuNDY4TDYuNzkyODkgNDAuODM3TDQuNTQ3ODggNDIuNDY4TDUuNDA1ODggMzkuODI4TDMuMTYwODkgMzguMTk3SDUuOTM1ODhMNi43OTE4OSAzNS41NTdaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTMuNjMyOTUgMjMuODQ5TDQuNDkwOTUgMjYuNDg5SDcuMjY1OTVMNS4wMjA5NSAyOC4xMkw1Ljg3ODk1IDMwLjc2TDMuNjMzOTYgMjkuMTI5TDEuMzg4OTUgMzAuNzZMMi4yNDY5NSAyOC4xMkwwLjAwMTk1MzEyIDI2LjQ4OUgyLjc3Njk1TDMuNjMyOTUgMjMuODQ5WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik02Ljc5MTkyIDEyLjA3N0w3LjY0OTkyIDE0LjcxN0gxMC40MjQ5TDguMTgyOTIgMTYuMzQ5TDkuMDQwOTIgMTguOTg5TDYuNzkxOTIgMTcuMzU2TDQuNTQ2OTIgMTguOTg3TDUuNDA0OTIgMTYuMzQ3TDMuMTU5OTEgMTQuNzE2SDUuOTM0OTJMNi43OTE5MiAxMi4wNzdaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTE1LjI3MjggMy41MzE5OEwxNi4xMzA4IDYuMTcxOThIMTguOTA1OEwxNi42NjA4IDcuODAyOThMMTcuNTE4OCAxMC40NDNMMTUuMjczOCA4LjgxMTk4TDEzLjAyODggMTAuNDQzTDEzLjg4NjggNy44MDI5OEwxMS42NDE4IDYuMTcxOThIMTQuNDE2OEwxNS4yNzI4IDMuNTMxOThaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PC9nPjxkZWZzPjxjbGlwUGF0aCBpZD0iY2xpcDBfMTMxMl8zNTg0MSI+PHJlY3Qgd2lkdGg9IjEyMC4yOTIiIGhlaWdodD0iNTMuNjAzIiBmaWxsPSJ3aGl0ZSIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoMCAwLjMwMjk3OSkiPjwvcmVjdD48L2NsaXBQYXRoPjwvZGVmcz48L3N2Zz4g alt=GDPR class=h-8>
 <img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMzMiIGhlaWdodD0iNTEiIHZpZXdCb3g9IjAgMCAxMzMgNTEiIGZpbGw9Im5vbmUiPjxnIGNsaXAtcGF0aD0idXJsKCNjbGlwMF8xMzEyXzM1ODcwKSI+PHBhdGggZD0iTTkwLjg1MzkgMjguOTc4MUw5Mi4xODA5IDI5LjM3ODFDOTIuMTEzNCAyOS43MTU2IDkxLjk2OTggMzAuMDMzNCA5MS43NjA5IDMwLjMwNzFDOTEuNTc4MiAzMC41NTA3IDkxLjMzMzggMzAuNzQxMyA5MS4wNTI5IDMwLjg1OTFDOTAuNzEwNyAzMS4wMDM3IDkwLjM0MTIgMzEuMDcxOSA4OS45Njk5IDMxLjA1OTFDODkuNTI2IDMxLjA3NjEgODkuMDgzMyAzMS4wMDA4IDg4LjY2OTkgMzAuODM4MUM4OC4zMDcgMzAuNjU4MSA4OC4wMDY2IDMwLjM3MzEgODcuODA3OSAzMC4wMjAxQzg3LjU0MzkgMjkuNTcyNCA4Ny40MTM0IDI5LjA1ODUgODcuNDMxOSAyOC41MzkxQzg3LjM5NDUgMjcuODYwMSA4Ny42MjQ2IDI3LjE5MzQgODguMDcyOSAyNi42ODIxQzg4LjMxNDQgMjYuNDU1NyA4OC42MDAyIDI2LjI4MTkgODguOTEyMiAyNi4xNzE1Qzg5LjIyNDMgMjYuMDYxMiA4OS41NTU4IDI2LjAxNjggODkuODg1OSAyNi4wNDExQzkwLjM5MjIgMjYuMDE1OSA5MC44OTM5IDI2LjE0NzEgOTEuMzIyOSAyNi40MTcxQzkxLjcwODEgMjYuNjk3MyA5MS45ODE4IDI3LjEwNDYgOTIuMDk1OSAyNy41NjcxTDkwLjc2OTkgMjcuODU0MUM5MC43NDU5IDI3LjczMjUgOTAuNjkyNyAyNy42MTg2IDkwLjYxNDkgMjcuNTIyMUM5MC41MzMyIDI3LjQxMTYgOTAuNDI3NSAyNy4zMjEgOTAuMzA1OSAyNy4yNTcxQzkwLjE4MTQgMjcuMTk2NSA5MC4wNDQzIDI3LjE2NjMgODkuOTA1OSAyNy4xNjkxQzg5Ljc1MDkgMjcuMTYxOSA4OS41OTY5IDI3LjE5NzMgODkuNDYwNCAyNy4yNzEzQzg5LjMyNCAyNy4zNDUzIDg5LjIxMDQgMjcuNDU1MiA4OS4xMzE5IDI3LjU4OTFDODguOTc5NSAyNy44ODE0IDg4LjkxMDMgMjguMjEwMSA4OC45MzE5IDI4LjUzOTFDODguODk5OSAyOC45MjE5IDg4Ljk4NDYgMjkuMzA1NCA4OS4xNzQ5IDI5LjYzOTFDODkuMjU3NCAyOS43NDA0IDg5LjM2MjMgMjkuODIxMSA4OS40ODE0IDI5Ljg3NDlDODkuNjAwNCAyOS45Mjg3IDg5LjczMDQgMjkuOTU0MSA4OS44NjA5IDI5Ljk0OTFDODkuOTc5IDI5Ljk1NzUgOTAuMDk3NSAyOS45NDAxIDkwLjIwODIgMjkuODk4MUM5MC4zMTg5IDI5Ljg1NjIgOTAuNDE5MSAyOS43OTA2IDkwLjUwMTkgMjkuNzA2MUM5MC42ODM3IDI5LjUwMDIgOTAuODA1NCAyOS4yNDg0IDkwLjg1MzkgMjguOTc4MVoiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNOTIuNzEyOSAyOC41MzhDOTIuNjc4NSAyOC4xOTg2IDkyLjcyMDEgMjcuODU1OCA5Mi44MzQ2IDI3LjUzNDVDOTIuOTQ5MSAyNy4yMTMxIDkzLjEzMzYgMjYuOTIxMiA5My4zNzQ4IDI2LjY4QzkzLjYxNjEgMjYuNDM4OCA5My45MDc5IDI2LjI1NDIgOTQuMjI5MyAyNi4xMzk3Qzk0LjU1MDcgMjYuMDI1MyA5NC44OTM1IDI1Ljk4MzcgOTUuMjMyOSAyNi4wMThDOTUuOTE5MSAyNS45NzYyIDk2LjU5NDMgMjYuMjA2NSA5Ny4xMTE5IDI2LjY1OTFDOTcuMzQxOCAyNi45MDM0IDk3LjUxOTMgMjcuMTkyMyA5Ny42MzMzIDI3LjUwNzlDOTcuNzQ3NCAyNy44MjM1IDk3Ljc5NTUgMjguMTU5MSA5Ny43NzQ5IDI4LjQ5NEM5Ny43OTkgMjguOTc1MiA5Ny43MDAzIDI5LjQ1NDYgOTcuNDg3OSAyOS44ODdDOTcuMjk2NyAzMC4yNDM3IDk3LjAwNDUgMzAuNTM1OSA5Ni42NDc5IDMwLjcyN0M5Ni4yMzE3IDMwLjk0MjcgOTUuNzY3NSAzMS4wNDkxIDk1LjI5ODkgMzEuMDM2Qzk0LjgyODEgMzEuMDUxMSA5NC4zNiAzMC45NjA2IDkzLjkyODkgMzAuNzcxMUM5My41NTg4IDMwLjU4MjkgOTMuMjUxNiAzMC4yOTEgOTMuMDQ0OSAyOS45MzExQzkyLjgwMTEgMjkuNTA4OSA5Mi42ODU3IDI5LjAyNDggOTIuNzEyOSAyOC41MzhaTTk0LjIxMjkgMjguNTM4Qzk0LjE4MjIgMjguOTExNCA5NC4yNzU3IDI5LjI4NDMgOTQuNDc4OSAyOS41OTlDOTQuNTY4NyAyOS43MSA5NC42ODM3IDI5Ljc5OCA5NC44MTQzIDI5Ljg1NTdDOTQuOTQ0OSAyOS45MTM0IDk1LjA4NzMgMjkuOTM5MiA5NS4yMjk5IDI5LjkzMTFDOTUuMzcwMyAyOS45MzgzIDk1LjUxMDcgMjkuOTE0MiA5NS42NDA3IDI5Ljg2MDZDOTUuNzcwOCAyOS44MDcgOTUuODg3MyAyOS43MjUyIDk1Ljk4MTkgMjkuNjIxQzk2LjE4OTIgMjkuMjgzNyA5Ni4yODIyIDI4Ljg4ODQgOTYuMjQ2OSAyOC40OTRDOTYuMjg1NCAyOC4xMzYgOTYuMTgyNCAyNy43NzcxIDk1Ljk1OTkgMjcuNDk0Qzk1Ljg2NzIgMjcuMzg5MSA5NS43NTE2IDI3LjMwNyA5NS42MjIxIDI3LjI1MzlDOTUuNDkyNSAyNy4yMDA4IDk1LjM1MjUgMjcuMTc4MyA5NS4yMTI5IDI3LjE4ODFDOTUuMDczOSAyNy4xODE3IDk0LjkzNTMgMjcuMjA4NCA5NC44MDg2IDI3LjI2NkM5NC42ODE5IDI3LjMyMzUgOTQuNTcwNiAyNy40MTAyIDk0LjQ4MzkgMjcuNTE5Qzk0LjI3MTMgMjcuODEzOCA5NC4xNzQ5IDI4LjE3NjYgOTQuMjEyOSAyOC41MzhaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTk4LjU0NjkgMjYuMTA1SDEwMC41MTNMMTAxLjI2NSAyOS4wNjdMMTAyLjAxNiAyNi4xMDVIMTAzLjk4M1YzMC45NjhIMTAyLjc0NlYyNy4yNTRMMTAxLjc5NSAzMC45NjhIMTAwLjY5TDk5LjczODkgMjcuMjU0VjMwLjk2OEg5OC41MDI5VjI2LjEwNUg5OC41NDY5WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0xMDQuOTU3IDI2LjEwNTFIMTA3LjQ1N0MxMDcuNjc2IDI2LjA4NjkgMTA3Ljg5NyAyNi4xMTI5IDEwOC4xMDYgMjYuMTgxNkMxMDguMzE1IDI2LjI1MDMgMTA4LjUwNyAyNi4zNjAzIDEwOC42NzMgMjYuNTA1MUMxMDguODExIDI2LjY1MTMgMTA4LjkxOCAyNi44MjQ0IDEwOC45ODcgMjcuMDEzNkMxMDkuMDU2IDI3LjIwMjggMTA5LjA4NSAyNy40MDQxIDEwOS4wNzMgMjcuNjA1MUMxMDkuMDg0IDI3LjgxNjkgMTA5LjA1IDI4LjAyODcgMTA4Ljk3NCAyOC4yMjY3QzEwOC44OTcgMjguNDI0NyAxMDguNzggMjguNjA0MyAxMDguNjMgMjguNzU0MUMxMDguMjUzIDI5LjA2NiAxMDcuNzY5IDI5LjIxNjkgMTA3LjI4MiAyOS4xNzQxSDEwNi40NjRWMzAuOTg3MUgxMDQuOTY0VjI2LjEwNTFIMTA0Ljk1N1pNMTA2LjQ1NyAyOC4xODMxSDEwNi44MzNDMTA3LjA1MSAyOC4yMDQzIDEwNy4yNyAyOC4xNDk1IDEwNy40NTIgMjguMDI4MUMxMDcuNTA2IDI3Ljk4MTQgMTA3LjU1IDI3LjkyMzcgMTA3LjU4MSAyNy44NTg5QzEwNy42MTEgMjcuNzk0MiAxMDcuNjI4IDI3LjcyMzcgMTA3LjYyOSAyNy42NTIxQzEwNy42MzIgMjcuNTc4MyAxMDcuNjIgMjcuNTA0NiAxMDcuNTk0IDI3LjQzNTdDMTA3LjU2NyAyNy4zNjY5IDEwNy41MjYgMjcuMzA0MyAxMDcuNDc0IDI3LjI1MjFDMTA3LjMxIDI3LjEyNjYgMTA3LjEwNCAyNy4wNzA5IDEwNi44OTkgMjcuMDk3MUgxMDYuNDc5VjI4LjE4MTFMMTA2LjQ1NyAyOC4xODMxWiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0xMDkuODY0IDI2LjEwNUgxMTEuMzY0VjI5Ljc3NEgxMTMuNzEzVjMwLjk2OEgxMDkuODY2VjI2LjEwNUgxMDkuODY0WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0xMTQuNDYyIDI2LjEwNUgxMTUuOTYyVjMwLjk2OEgxMTQuNDYyVjI2LjEwNVoiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNMTIwLjAzMiAzMC4xNUgxMTguMzMyTDExOC4wODkgMzAuOTVIMTE2LjU2NEwxMTguMzk5IDI2LjA4N0gxMjAuMDM0TDEyMS44NjkgMzAuOTVIMTIwLjNMMTIwLjAzMiAzMC4xNVpNMTE5LjcyMyAyOS4xMTFMMTE5LjE5MiAyNy4zNjVMMTE4LjY2MiAyOS4xMTFIMTE5LjcyM1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNMTIyLjMzMSAyNi4xMDVIMTIzLjcyNEwxMjUuNTU5IDI4LjgwNVYyNi4xMDVIMTI2Ljk3M1YzMC45NjhIMTI1LjU1OUwxMjMuNzQ2IDI4LjI5M1YzMC45NjhIMTIyLjMzMVYyNi4xMDVaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTEyNy42MzYgMjYuMTA1SDEzMi4yMTNWMjcuMjk4SDEzMC42ODhWMzAuOTY4SDEyOS4xODhWMjcuMjk4SDEyNy42NjNWMjYuMTA1SDEyNy42MzZaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTc1LjcxMyAyOUM3NC42MjE5IDMwLjQyNzkgNzMuNjM5MSAzMS45MzU1IDcyLjc3MjkgMzMuNTFMNzcuMTI3IDMyLjEzOEw3NS43MTMgMjlaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTIxLjcxMyAyMC4yMTQxSDE5Ljg1M1YyNS40OTdIMjEuOTMxQzIyLjU2NDEgMjUuNDY5OSAyMy4xNzAzIDI1LjIzMzQgMjMuNjU0NCAyNC44MjQ1QzI0LjEzODYgMjQuNDE1NyAyNC40NzMzIDIzLjg1NzcgMjQuNjA2IDIzLjIzOEMyNC42NTAyIDIyLjg3ODQgMjQuNjUwMiAyMi41MTQ3IDI0LjYwNiAyMi4xNTVDMjQuMzg1IDIwLjMyNCAyMS43MTMgMjAuMjE0MSAyMS43MTMgMjAuMjE0MVoiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNMC4yOTE5OTIgMy42OTEwMkwxNy42IDUwLjkwNkw1MC45MTMgNDAuNDA2QzUwLjAwNTIgMzkuMTU1NyA0OS4zNzA0IDM3LjcyODUgNDkuMDUgMzYuMjE3SDQ5LjAxM0M0OC43OTIgMzYuMjE3IDQ2LjU2IDM2LjMwNSA0NS40MTMgMzYuMjE3QzMzLjcxMyAzNS40ODggMzMuNzEzIDI3LjE1NSAzMy43MTMgMjYuOTExVjI0LjkyMkMzMy43MTMgMjQuNTY4IDM0LjEzMyAxNi40MTIgNDUuNDA2IDE1LjUwNkM0Ni42MDM5IDE1LjQwNDcgNDcuODA4MSAxNS40MDQ3IDQ5LjAwNiAxNS41MDZDNTIuMTA2IDE1LjY4MiA1My4xMTggMTYuMzQ1IDUzLjExOCAxNi4zNDVDNTMuMTQ5MSAxNi4zNjM2IDUzLjE3NTQgMTYuMzg5NCA1My4xOTQ1IDE2LjQyMDJDNTMuMjEzNiAxNi40NTA5IDUzLjIyNTEgMTYuNDg1OSA1My4yMjggMTYuNTIyVjIxLjY1MUM1My4yMjggMjEuNzE3IDUzLjE4NCAyMS43MzkgNTMuMTE4IDIxLjcxN0M1MS44NjgzIDIxLjAwNDUgNTAuNDk2NCAyMC41MzIxIDQ5LjA3MyAyMC4zMjRINDcuMTUzQzQyLjA0NiAyMC43NjYgNDEuNjkzIDI0Ljg1NiA0MS42OTMgMjQuODU2QzQxLjY3MzYgMjQuOTI4IDQxLjY2NjIgMjUuMDAyNiA0MS42NzEgMjUuMDc3VjI2LjUzOEM0MS42NzEgMjYuNTgyIDQxLjY5MyAyNi42OTIgNDEuNjkzIDI2Ljc1OUM0MS42OTMgMjYuNzU5IDQxLjkzNiAzMC41NTkgNDcuMTUzIDMxLjQ0NUM0Ny43OTA1IDMxLjUzOTMgNDguNDM4NSAzMS41MzkzIDQ5LjA3NiAzMS40NDVDNTIuNzQ1IDMxLjA2OSA1My41ODUgMzAuNDA2IDUzLjU4NSAzMC40MDZDNTMuNjI5IDMwLjM2MiA1My42NzMgMzAuMzg0IDUzLjY3MyAzMC40NVYzMS4yOThDNTQuODUxMyAzMS41MzM0IDU1Ljk2NjUgMzIuMDE1NiA1Ni45NDUgMzIuNzEzVjE1LjgxM0g2NC42ODJWMjguNDM4QzY3LjQxNiAyNC41MDUgNzAuMzIyIDIwLjQ5MiA3MS4yOTIgMTkuMTY4TDYyLjc1OSAwLjE1ODAyTDAuMjkxOTkyIDMuNjkxMDJaTTIwLjA5MiAyOS45ODRDMjAuMDc3IDI5Ljk4MjMgMjAuMDYxOCAyOS45ODM5IDIwLjA0NzUgMjkuOTg4OUMyMC4wMzMyIDI5Ljk5MzggMjAuMDIwMyAzMC4wMDE5IDIwLjAwOTYgMzAuMDEyNkMxOS45OTg5IDMwLjAyMzMgMTkuOTkwOCAzMC4wMzYzIDE5Ljk4NTggMzAuMDUwNUMxOS45ODA5IDMwLjA2NDggMTkuOTc5MiAzMC4wOCAxOS45ODEgMzAuMDk1VjM1Ljk3NEMxOS45ODI4IDM1Ljk4OSAxOS45ODExIDM2LjAwNDIgMTkuOTc2MSAzNi4wMTg1QzE5Ljk3MTIgMzYuMDMyOCAxOS45NjMxIDM2LjA0NTcgMTkuOTUyNCAzNi4wNTY0QzE5Ljk0MTcgMzYuMDY3MSAxOS45Mjg3IDM2LjA3NTIgMTkuOTE0NSAzNi4wODAyQzE5LjkwMDIgMzYuMDg1MSAxOS44ODUgMzYuMDg2OCAxOS44NyAzNi4wODVIMTIuMzM4QzEyLjMyMyAzNi4wODY4IDEyLjMwNzggMzYuMDg1MSAxMi4yOTM1IDM2LjA4MDJDMTIuMjc5MiAzNi4wNzUyIDEyLjI2NjMgMzYuMDY3MSAxMi4yNTU2IDM2LjA1NjRDMTIuMjQ0OSAzNi4wNDU3IDEyLjIzNjggMzYuMDMyOCAxMi4yMzE4IDM2LjAxODVDMTIuMjI2OSAzNi4wMDQyIDEyLjIyNTIgMzUuOTg5IDEyLjIyNyAzNS45NzRWMTUuOTI1QzEyLjIyNTQgMTUuOTEwMSAxMi4yMjcyIDE1Ljg5NSAxMi4yMzIyIDE1Ljg4MDlDMTIuMjM3MiAxNS44NjY3IDEyLjI0NTQgMTUuODUzOSAxMi4yNTYgMTUuODQzM0MxMi4yNjY3IDE1LjgzMjggMTIuMjc5NiAxNS44MjQ3IDEyLjI5MzggMTUuODE5OEMxMi4zMDggMTUuODE0OSAxMi4zMjMxIDE1LjgxMzMgMTIuMzM4IDE1LjgxNUgyMi4xMTNDMjQuNTg5IDE1LjcwNCAzMi4xNDkgMTYuMzkgMzIuMTQ5IDIyLjc3OEMzMi4xNDQgMzAuODQ2IDIwLjA5NyAyOS45ODQgMjAuMDk3IDI5Ljk4NEgyMC4wOTJaTTY1LjU0NCA5LjQyNzAyQzY1LjU5ODcgMTAuMzc0MSA2NS4zNjc3IDExLjMxNTggNjQuODgxMSAxMi4xMzAyQzY0LjM5NDUgMTIuOTQ0NiA2My42NzQ3IDEzLjU5NDIgNjIuODE0NyAxMy45OTQ4QzYxLjk1NDggMTQuMzk1NCA2MC45OTQ0IDE0LjUyODcgNjAuMDU3OCAxNC4zNzczQzU5LjEyMTMgMTQuMjI1OSA1OC4yNTE4IDEzLjc5NjkgNTcuNTYxOSAxMy4xNDU4QzU2Ljg3MTkgMTIuNDk0NiA1Ni4zOTMzIDExLjY1MTMgNTYuMTg4MSAxMC43MjUxQzU1Ljk4MjggOS43OTg5MSA1Ni4wNjAzIDguODMyNDEgNTYuNDEwNiA3Ljk1MDc1QzU2Ljc2MDkgNy4wNjkwOSA1Ny4zNjc3IDYuMzEyODcgNTguMTUyNiA1Ljc4MDAyQzU4LjkzNzUgNS4yNDcxNiA1OS44NjQzIDQuOTYyMiA2MC44MTMgNC45NjIwMkM2Mi4wMzI0IDQuOTI2NzcgNjMuMjE2IDUuMzc3MzggNjQuMTAzMiA2LjIxNDcyQzY0Ljk5MDQgNy4wNTIwNyA2NS41MDg3IDguMjA3NTYgNjUuNTQ0IDkuNDI3MDJaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTYxLjAzNDkgNDUuOEM2MS42ODc3IDQ1Ljg0MDEgNjIuMzQwMyA0NS43MTg1IDYyLjkzNDkgNDUuNDQ2QzY1LjY3NTkgNDQuMDA5IDc0LjkzNDkgMjEuMzk2IDg0LjcwNzkgMTQuNDM0Qzg0Ljc3NzQgMTQuMzg2NSA4NC44Mzc0IDE0LjMyNjUgODQuODg0OSAxNC4yNTdDODQuOTIzOSAxNC4yMDU4IDg0Ljk0NjggMTQuMTQ0MiA4NC45NTA5IDE0LjA4Qzg0Ljk1MDkgMTQuMDggODQuOTUwOSAxMy42MTYgODMuNTE0OSAxMy42MTZDNzQuODI2OSAxMy4zNzIgNjUuNzg2OSAzMS42MDkgNjEuMDMzOSAzOC44MTZDNjAuOTY3OSAzOC45MDQgNjAuNjU3OSAzOC44MTYgNjAuNjU3OSAzOC44MTZDNjAuNjU3OSAzOC44MTYgNTcuNDc0OSAzNS4wNTggNTQuNzExOSAzMy42MjFDNTQuNDg1MyAzMy41Mzk5IDU0LjI0NTQgMzMuNTAyNiA1NC4wMDQ5IDMzLjUxMUM1My4yMzQxIDMzLjU5NjQgNTIuNTA0NyAzMy45MDM0IDUxLjkwNDkgMzQuMzk1QzUxLjYzMDggMzQuNjU5OSA1MS40MjUzIDM0Ljk4NzUgNTEuMzA1OSAzNS4zNDk1QzUxLjE4NjYgMzUuNzExNSA1MS4xNTcxIDM2LjA5NzEgNTEuMjE5OSAzNi40NzNDNTEuMjMxOCAzNi42NTYyIDUxLjI3NjUgMzYuODM1NyA1MS4zNTE5IDM3LjAwM0M1My4xNTkxIDM5LjgyMDYgNTUuMjcxOSA0Mi40MzAxIDU3LjY1MTkgNDQuNzg0QzU4LjAyODkgNDUuMDcxIDU4LjYyNTkgNDUuOCA2MS4wMzQ5IDQ1LjhaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTg3LjI3MjkgNy42MDI5OEg5NC41MDJDOTUuNjc4MyA3LjU2MDUzIDk2Ljg1MTEgNy43NTYxMSA5Ny45NSA4LjE3Nzk4Qzk4Ljc5NjMgOC41NDUzIDk5LjUzOTIgOS4xMTU0MiAxMDAuMTEzIDkuODM3OThDMTAwLjY5OSAxMC41ODEzIDEwMS4xMjEgMTEuNDQwMSAxMDEuMzUxIDEyLjM1OEMxMDEuNjIzIDEzLjM1MTcgMTAxLjc1NyAxNC4zNzc4IDEwMS43NTEgMTUuNDA4QzEwMS44MDMgMTYuNzM2NyAxMDEuNjA4IDE4LjA2MzUgMTAxLjE3NiAxOS4zMjFDMTAwLjgyNSAyMC4yMDk2IDEwMC4yODEgMjEuMDA5NiA5OS41ODUgMjEuNjY0Qzk4Ljk2MjEgMjIuMjQ3MSA5OC4yMTMgMjIuNjc4MyA5Ny4zOTYgMjIuOTI0Qzk2LjQ1MzUgMjMuMTkwMiA5NS40ODAyIDIzLjMzMTUgOTQuNTAxIDIzLjM0NEg4Ny4yNzI5VjcuNjAyOThaTTkyLjEzNTkgMTEuMTYyVjE5Ljc2Mkg5My4zMjk5Qzk0LjA2NzUgMTkuODExIDk0LjgwNjkgMTkuNjk3NyA5NS40OTU5IDE5LjQzQzk1Ljk1ODIgMTkuMTY2MiA5Ni4zMTY5IDE4Ljc1MjggOTYuNTEzIDE4LjI1OEM5Ni44MDk1IDE3LjM3NjEgOTYuOTM3MSAxNi40NDYyIDk2Ljg4OSAxNS41MTdDOTcuMDIwMSAxNC4zMTQ1IDk2LjczMTEgMTMuMTAzNiA5Ni4wNzEgMTIuMDlDOTUuNzEwOSAxMS43NDkyIDk1LjI4MTcgMTEuNDkgOTQuODEyNSAxMS4zMjk5Qzk0LjM0MzMgMTEuMTY5NyA5My44NDUyIDExLjExMjUgOTMuMzUyIDExLjE2Mkg5Mi4xMzU5WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0xMDMuMSAxOC4xNDdMMTA3Ljc0MiAxNy44NkMxMDcuNzk5IDE4LjQ3NzcgMTA4LjAxMiAxOS4wNzA4IDEwOC4zNjEgMTkuNTg0QzEwOC42MTcgMTkuOTAxNSAxMDguOTQ1IDIwLjE1MzMgMTA5LjMxOCAyMC4zMTg1QzEwOS42OTEgMjAuNDgzNyAxMTAuMDk4IDIwLjU1NzYgMTEwLjUwNSAyMC41MzRDMTExLjA4NCAyMC41NzM5IDExMS42NTggMjAuNDAxMSAxMTIuMTE5IDIwLjA0OEMxMTIuMjk0IDE5LjkyMDkgMTEyLjQzNyAxOS43NTQ5IDExMi41MzcgMTkuNTYzMkMxMTIuNjM3IDE5LjM3MTUgMTEyLjY5MSAxOS4xNTkyIDExMi42OTYgMTguOTQyOUMxMTIuNyAxOC43MjY3IDExMi42NTQgMTguNTEyNCAxMTIuNTYyIDE4LjMxNjlDMTEyLjQ2OSAxOC4xMjE0IDExMi4zMzMgMTcuOTQ5OSAxMTIuMTYzIDE3LjgxNkMxMTEuNDA2IDE3LjMzMzcgMTEwLjU1MyAxNy4wMjQxIDEwOS42NjMgMTYuOTA5QzEwOC4wMDkgMTYuNjMzNyAxMDYuNDQyIDE1Ljk3NTIgMTA1LjA4OCAxNC45ODZDMTA0LjY0MyAxNC42MTUgMTA0LjI4OCAxNC4xNDc2IDEwNC4wNTEgMTMuNjE5MUMxMDMuODEzIDEzLjA5MDcgMTAzLjY5OSAxMi41MTUxIDEwMy43MTcgMTEuOTM2QzEwMy43MjMgMTEuMTE2NiAxMDMuOTY5IDEwLjMxNjggMTA0LjQyNSA5LjYzNkMxMDQuOTQ1IDguODY4NDYgMTA1LjY4NCA4LjI3NTkgMTA2LjU0NyA3LjkzNkMxMDcuNzgxIDcuNDY5OTggMTA5LjA5NyA3LjI1OTQgMTEwLjQxNSA3LjMxN0MxMTIuMDI4IDcuMjA5ODcgMTEzLjYzNCA3LjYwMzQ3IDExNS4wMTUgOC40NDRDMTE1LjU2OCA4Ljg3MDE4IDExNi4wMjIgOS40MTA4NSAxMTYuMzQ2IDEwLjAyODlDMTE2LjY3IDEwLjY0NyAxMTYuODU3IDExLjMyNzkgMTE2Ljg5NCAxMi4wMjVMMTEyLjI5NCAxMi4yOUMxMTIuMjI4IDExLjY5NzcgMTExLjk1NSAxMS4xNDc4IDExMS41MjIgMTAuNzM4QzExMS4wNiAxMC4zODgyIDExMC40ODcgMTAuMjE1OCAxMDkuOTA5IDEwLjI1MkMxMDkuNDUzIDEwLjIxNDIgMTA4Ljk5OCAxMC4zMzkzIDEwOC42MjYgMTAuNjA1QzEwOC40OTIgMTAuNzEgMTA4LjM4NSAxMC44NDQ2IDEwOC4zMTIgMTAuOTk4MkMxMDguMjM5IDExLjE1MTcgMTA4LjIwMyAxMS4zMjAxIDEwOC4yMDYgMTEuNDlDMTA4LjIwOSAxMS42MjM2IDEwOC4yNDIgMTEuNzU0NyAxMDguMzA0IDExLjg3MzNDMTA4LjM2NSAxMS45OTIgMTA4LjQ1MyAxMi4wOTUyIDEwOC41NiAxMi4xNzVDMTA5LjA1NyAxMi40ODIzIDEwOS42MTUgMTIuNjc4NCAxMTAuMTk2IDEyLjc1QzExMS43NjkgMTMuMDQxIDExMy4zMDQgMTMuNTA3OSAxMTQuNzcyIDE0LjE0MkMxMTUuNTkzIDE0LjUyMjcgMTE2LjI5MSAxNS4xMjggMTE2Ljc4MyAxNS44ODhDMTE3LjIwMyAxNi41OTY1IDExNy40MTggMTcuNDA4MyAxMTcuNDAyIDE4LjIzMkMxMTcuNDA2IDE5LjIyMzMgMTE3LjExMyAyMC4xOTMyIDExNi41NjIgMjEuMDE3QzExNS45OTIgMjEuODgzOSAxMTUuMTc2IDIyLjU2MTEgMTE0LjIxOSAyMi45NjJDMTEzLjAxMSAyMy40NDE2IDExMS43MTggMjMuNjY3MyAxMTAuNDE5IDIzLjYyNUMxMDcuNzQ0IDIzLjYyNSAxMDUuODg3IDIzLjExNyAxMDQuODQ5IDIyLjA3OEMxMDMuODIyIDIxLjAxNCAxMDMuMjAzIDE5LjYyMjIgMTAzLjEgMTguMTQ3WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0xMTguNjQgMTguMTQ3TDEyMy4yODIgMTcuODZDMTIzLjMzOCAxOC40NzggMTIzLjU1MSAxOS4wNzEzIDEyMy45MDEgMTkuNTg0QzEyNC4xNTcgMTkuOTAxNiAxMjQuNDg1IDIwLjE1MzUgMTI0Ljg1OCAyMC4zMTg3QzEyNS4yMzEgMjAuNDg0IDEyNS42MzggMjAuNTU3OCAxMjYuMDQ1IDIwLjUzNEMxMjYuNjI0IDIwLjU3MzggMTI3LjE5OCAyMC40MDEgMTI3LjY1OSAyMC4wNDhDMTI3LjgzNCAxOS45MjA5IDEyNy45NzcgMTkuNzU1IDEyOC4wNzcgMTkuNTYzM0MxMjguMTc3IDE5LjM3MTUgMTI4LjIzMiAxOS4xNTkyIDEyOC4yMzYgMTguOTQzQzEyOC4yNCAxOC43MjY3IDEyOC4xOTQgMTguNTEyNCAxMjguMTAyIDE4LjMxNjlDMTI4LjAwOSAxOC4xMjE0IDEyNy44NzMgMTcuOTUgMTI3LjcwMyAxNy44MTZDMTI2Ljk0NiAxNy4zMzQyIDEyNi4wOTMgMTcuMDI0NSAxMjUuMjAzIDE2LjkwOUMxMjMuNTQ5IDE2LjYzMzUgMTIxLjk4MSAxNS45NzUgMTIwLjYyNyAxNC45ODZDMTIwLjE4NiAxNC42MTE2IDExOS44MzQgMTQuMTQzNSAxMTkuNTk3IDEzLjYxNTlDMTE5LjM2IDEzLjA4ODIgMTE5LjI0NCAxMi41MTQzIDExOS4yNTcgMTEuOTM2QzExOS4yNjMgMTEuMTE2OCAxMTkuNTA5IDEwLjMxNzIgMTE5Ljk2NCA5LjYzNjA0QzEyMC40ODQgOC44Njg4OCAxMjEuMjI0IDguMjc2NDMgMTIyLjA4NiA3LjkzNjA0QzEyMy4zMiA3LjQ3MDE4IDEyNC42MzYgNy4yNTk2IDEyNS45NTQgNy4zMTcwNEMxMjcuNTY3IDcuMjA5NzggMTI5LjE3MyA3LjYwMzM5IDEzMC41NTQgOC40NDQwNEMxMzEuMTA3IDguODcwMjIgMTMxLjU2MSA5LjQxMDg4IDEzMS44ODUgMTAuMDI5QzEzMi4yMDkgMTAuNjQ3MSAxMzIuMzk2IDExLjMyOCAxMzIuNDMzIDEyLjAyNUwxMjcuODMzIDEyLjI5QzEyNy43NjggMTEuNjk3NyAxMjcuNDk1IDExLjE0NzYgMTI3LjA2MiAxMC43MzhDMTI2LjU5OSAxMC4zODgzIDEyNi4wMjcgMTAuMjE1OCAxMjUuNDQ4IDEwLjI1MkMxMjQuOTkyIDEwLjIxNCAxMjQuNTM4IDEwLjMzOTEgMTI0LjE2NiAxMC42MDVDMTI0LjAzMiAxMC43MTAxIDEyMy45MjUgMTAuODQ0NyAxMjMuODUyIDEwLjk5ODJDMTIzLjc3OSAxMS4xNTE4IDEyMy43NDMgMTEuMzIwMSAxMjMuNzQ2IDExLjQ5QzEyMy43NDkgMTEuNjIzNiAxMjMuNzgzIDExLjc1NDcgMTIzLjg0NCAxMS44NzM0QzEyMy45MDUgMTEuOTkyMSAxMjMuOTkzIDEyLjA5NTIgMTI0LjEgMTIuMTc1QzEyNC41OTcgMTIuNDgyNCAxMjUuMTU1IDEyLjY3ODUgMTI1LjczNSAxMi43NUMxMjcuMzA4IDEzLjA0MDkgMTI4Ljg0MyAxMy41MDc4IDEzMC4zMTEgMTQuMTQyQzEzMS4xMzMgMTQuNTIyOCAxMzEuODMgMTUuMTI4MSAxMzIuMzIzIDE1Ljg4OEMxMzIuNzQzIDE2LjU5NjUgMTMyLjk1OCAxNy40MDgzIDEzMi45NDIgMTguMjMyQzEzMi45NDUgMTkuMjIzMyAxMzIuNjUzIDIwLjE5MyAxMzIuMTAyIDIxLjAxN0MxMzEuNTMxIDIxLjg4NCAxMzAuNzE1IDIyLjU2MTEgMTI5Ljc1OCAyMi45NjJDMTI4LjU1IDIzLjQ0MTkgMTI3LjI1NyAyMy42Njc2IDEyNS45NTggMjMuNjI1QzEyMy4yODQgMjMuNjI1IDEyMS40MjcgMjMuMTE3IDEyMC4zODggMjIuMDc4QzExOS4zNDQgMjEuMDI1NiAxMTguNzIyIDE5LjYyNzEgMTE4LjY0IDE4LjE0N1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48L2c+PGRlZnM+PGNsaXBQYXRoIGlkPSJjbGlwMF8xMzEyXzM1ODcwIj48cmVjdCB3aWR0aD0iMTMyLjY1IiBoZWlnaHQ9IjUwLjc1MiIgZmlsbD0id2hpdGUiIHRyYW5zZm9ybT0idHJhbnNsYXRlKDAuMjkxOTkyIDAuMTUzOTkyKSI+PC9yZWN0PjwvY2xpcFBhdGg+PC9kZWZzPjwvc3ZnPiA=" alt=PCI class=h-8>
 <img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4gPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDEiIGhlaWdodD0iNTQiIHZpZXdCb3g9IjAgMCAxMDEgNTQiIGZpbGw9Im5vbmUiPjxnIGNsaXAtcGF0aD0idXJsKCNjbGlwMF8xMzEyXzM1ODkyKSI+PHBhdGggZD0iTTUzLjg0NjkgMjcuMjIwM0w1Ni4xMzQ5IDI0LjQ3OTNDNTcuNTcwNSAyNS44MDQ0IDU5LjQzOCAyNi41NjQgNjEuMzkwOSAyNi42MTczQzYyLjk3NDkgMjYuNjE3MyA2My45Mjk5IDI1Ljk4ODMgNjMuOTI5OSAyNC45NTczVjI0LjkwNzNDNjMuOTI5OSAyMy45MjYzIDYzLjMyOTkgMjMuNDIzMyA2MC4zODQ5IDIyLjY2OTNDNTYuODM4OSAyMS43NjMzIDU0LjU1MDkgMjAuNzgzMyA1NC41NTA5IDE3LjI4ODNWMTcuMjM3M0M1NC41NTA5IDE0LjA0NDMgNTcuMTE1OSAxMS45MzEzIDYwLjcxMDkgMTEuOTMxM0M2My4wODQ5IDExLjg5MjkgNjUuMzk3NyAxMi42ODQ4IDY3LjI0OTkgMTQuMTcwM0w2NS4yMzc5IDE3LjA4NzNDNjMuOTIzMSAxNi4wNTk0IDYyLjMyNzcgMTUuNDU0MSA2MC42NjE5IDE1LjM1MTNDNTkuMTc3OSAxNS4zNTEzIDU4LjM5NzkgMTYuMDMwMyA1OC4zOTc5IDE2Ljg4NTNWMTYuOTM1M0M1OC4zOTc5IDE4LjA5MjMgNTkuMTUyOSAxOC40NjkzIDYyLjE5NzkgMTkuMjQ5M0M2NS43Njc5IDIwLjE3OTMgNjcuNzc5OSAyMS40NjIzIDY3Ljc3OTkgMjQuNTMwM1YyNC41ODAzQzY3Ljc3OTkgMjguMDc1MyA2NS4xMTQ5IDMwLjAzNzMgNjEuMzE2OSAzMC4wMzczQzU4LjU2NTQgMzAuMDQ3NyA1NS45MDY0IDI5LjA0NSA1My44NDY5IDI3LjIyMDNaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTY5LjY4NDggMjcuMjIwM0w3MS45NzI4IDI0LjQ3OTNDNzMuNDA4NCAyNS44MDQ0IDc1LjI3NTggMjYuNTY0IDc3LjIyODggMjYuNjE3M0M3OC44MTI4IDI2LjYxNzMgNzkuNzY3OCAyNS45ODgzIDc5Ljc2NzggMjQuOTU3M1YyNC45MDczQzc5Ljc2NzggMjMuOTI2MyA3OS4xNjc4IDIzLjQyMzMgNzYuMjIyOCAyMi42NjkzQzcyLjY3NjggMjEuNzYzMyA3MC4zODg4IDIwLjc4MzMgNzAuMzg4OCAxNy4yODgzVjE3LjIzNzNDNzAuMzg4OCAxNC4wNDQzIDcyLjk1MzggMTEuOTMxMyA3Ni41NDg4IDExLjkzMTNDNzguOTIyNSAxMS44OTI3IDgxLjIzNTEgMTIuNjg0NiA4My4wODY4IDE0LjE3MDNMODEuMDc1OCAxNy4wODczQzc5Ljc2MSAxNi4wNTk0IDc4LjE2NTUgMTUuNDU0MSA3Ni40OTk4IDE1LjM1MTNDNzUuMDE1OCAxNS4zNTEzIDc0LjIzNTggMTYuMDMwMyA3NC4yMzU4IDE2Ljg4NTNWMTYuOTM1M0M3NC4yMzU4IDE4LjA5MjMgNzQuOTkwOCAxOC40NjkzIDc4LjAzNTggMTkuMjQ5M0M4MS42MDU4IDIwLjE3OTMgODMuNjE3OCAyMS40NjIzIDgzLjYxNzggMjQuNTMwM1YyNC41ODAzQzgzLjYxNzggMjguMDc1MyA4MC45NTI4IDMwLjAzNzMgNzcuMTU0OCAzMC4wMzczQzc0LjQwMzMgMzAuMDQ3NyA3MS43NDQzIDI5LjA0NSA2OS42ODQ4IDI3LjIyMDNaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTg2Ljk4MTkgMTIuMTgzM0g5MC44NTQ5VjI2LjI2NTNIOTkuNjI5OVYyOS43ODUzSDg2Ljk4MTlWMTIuMTgzM1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNNTMuMzY5OSAzOC42OTkyTDU0LjI0OTggMzcuNjQ1MkM1NC44MDE3IDM4LjE1NTEgNTUuNTE5OSAzOC40NDcyIDU2LjI3MDkgMzguNDY3MkM1Ni44Nzk5IDM4LjQ2NzIgNTcuMjQ3OSAzOC4yMjUyIDU3LjI0NzkgMzcuODI5MlYzNy44MDkyQzU3LjI0NzkgMzcuNDMyMiA1Ny4wMTU5IDM3LjIzOTIgNTUuODgzOSAzNi45NDkyQzU0LjUyMDkgMzYuNjAxMiA1My42Mzk5IDM2LjIyMzIgNTMuNjM5OSAzNC44NzkyVjM0Ljg2MDJDNTMuNjQ4NSAzNC41NjYxIDUzLjcxODIgMzQuMjc3IDUzLjg0NDggMzQuMDExM0M1My45NzEzIDMzLjc0NTYgNTQuMTUxOSAzMy41MDkyIDU0LjM3NDggMzMuMzE3MkM1NC41OTc4IDMzLjEyNTIgNTQuODU4NCAzMi45ODE3IDU1LjEzOTkgMzIuODk2QzU1LjQyMTQgMzIuODEwMiA1NS43MTc3IDMyLjc4NDEgNTYuMDA5OSAzMi44MTkyQzU2LjkyMjYgMzIuODA0NSA1Ny44MTE4IDMzLjEwOTEgNTguNTIzOSAzMy42ODAyTDU3Ljc1MDkgMzQuODAyMkM1Ny4yNDQ4IDM0LjQwNjggNTYuNjMwOSAzNC4xNzM5IDU1Ljk4OTkgMzQuMTM0MkM1NS40MTk5IDM0LjEzNDIgNTUuMTE5OSAzNC4zOTUyIDU1LjExOTkgMzQuNzI0MlYzNC43NDQyQzU1LjExOTkgMzUuMTg4MiA1NS40MDk5IDM1LjMzNDIgNTYuNTgwOSAzNS42MzMyQzU3Ljk1MjkgMzUuOTkxMiA1OC43MjY5IDM2LjQ4NDIgNTguNzI2OSAzNy42NjQyVjM3LjY4NDJDNTguNzI2OSAzOS4wMjgyIDU3LjcwMTkgMzkuNzg0MiA1Ni4yNDE5IDM5Ljc4NDJDNTUuMTgzOCAzOS43ODc1IDU0LjE2MTUgMzkuNDAxMyA1My4zNjk5IDM4LjY5OTJaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTYwLjAzMDggMzIuOTE2SDY1LjEzNjhWMzQuMjQySDYxLjUwOThWMzUuNjE1SDY0LjcwMDhWMzYuOTQySDYxLjUwOThWMzguMzY0SDY1LjE4NThWMzkuNjg5SDYwLjAzMDhWMzIuOTE2WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik02Ni4yMTQgMzYuMzIwMlYzNi4zMDEyQzY2LjIwNTcgMzUuODM2OCA2Ni4yOTE2IDM1LjM3NTUgNjYuNDY2NSAzNC45NDUxQzY2LjY0MTMgMzQuNTE0OCA2Ni45MDE1IDM0LjEyNDMgNjcuMjMxNCAzMy43OTcyQzY3LjU2MTMgMzMuNDcwMiA2Ny45NTQgMzMuMjEzMyA2OC4zODU4IDMzLjA0MjFDNjguODE3NiAzMi44NzEgNjkuMjc5NiAzMi43ODkgNjkuNzQ0IDMyLjgwMTJDNzAuMjM3NCAzMi43NzY2IDcwLjczMDUgMzIuODU2OCA3MS4xOTA1IDMzLjAzNjhDNzEuNjUwNiAzMy4yMTY4IDcyLjA2NzMgMzMuNDkyMyA3Mi40MTMgMzMuODQ1Mkw3MS40NjYgMzQuOTM4MkM3MS4wMTExIDM0LjQ2NjQgNzAuMzg5MiAzNC4xOTIgNjkuNzM0IDM0LjE3NDJDNjkuNDY1NCAzNC4xNzk2IDY5LjIwMDYgMzQuMjM5IDY4Ljk1NTQgMzQuMzQ4NkM2OC43MTAxIDM0LjQ1ODMgNjguNDg5NCAzNC42MTYyIDY4LjMwNjMgMzQuODEyOEM2OC4xMjMyIDM1LjAwOTQgNjcuOTgxNSAzNS4yNDA4IDY3Ljg4OTYgMzUuNDkzMkM2Ny43OTc2IDM1Ljc0NTYgNjcuNzU3MyAzNi4wMTM5IDY3Ljc3MSAzNi4yODIyVjM2LjMwMjJDNjcuNzU1NCAzNi41NzE5IDY3Ljc5NDIgMzYuODQyIDY3Ljg4NTIgMzcuMDk2M0M2Ny45NzYyIDM3LjM1MDcgNjguMTE3NiAzNy41ODQxIDY4LjMwMDggMzcuNzgyNkM2OC40ODQgMzcuOTgxMSA2OC43MDUzIDM4LjE0MDcgNjguOTUxNiAzOC4yNTE4QzY5LjE5NzggMzguMzYyOSA2OS40NjM5IDM4LjQyMzIgNjkuNzM0IDM4LjQyOTJDNzAuMDY5MiAzOC40MjYzIDcwLjQwMDMgMzguMzU0MyA3MC43MDY1IDM4LjIxNzlDNzEuMDEyNyAzOC4wODE1IDcxLjI4NzYgMzcuODgzNSA3MS41MTQgMzcuNjM2Mkw3Mi40NjIgMzguNTk0MkM3Mi4xMjEgMzguOTkyOCA3MS42OTQgMzkuMzA4NyA3MS4yMTMxIDM5LjUxODFDNzAuNzMyMiAzOS43Mjc1IDcwLjIxIDM5LjgyNSA2OS42ODYgMzkuODAzMkM2OS4yMjcxIDM5LjgxMDYgNjguNzcxNCAzOS43MjU0IDY4LjM0NjEgMzkuNTUyOEM2Ny45MjA5IDM5LjM4MDMgNjcuNTM0NyAzOS4xMjM4IDY3LjIxMDYgMzguNzk4N0M2Ni44ODY2IDM4LjQ3MzcgNjYuNjMxNCAzOC4wODY3IDY2LjQ2MDIgMzcuNjYwOUM2Ni4yODg5IDM3LjIzNTEgNjYuMjA1MiAzNi43NzkxIDY2LjIxNCAzNi4zMjAyWiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik03My41NDg5IDM2Ljc4NFYzMi45MTZINzUuMDM3OVYzNi43NDJDNzUuMDM3OSAzNy44NDIgNzUuNTg5OSAzOC40MTQgNzYuNDk3OSAzOC40MTRDNzcuNDA1OSAzOC40MTQgNzcuOTU4OSAzNy44NjMgNzcuOTU4OSAzNi43OVYzMi45MTZINzkuNDQ3OVYzNi43MzZDNzkuNDk5NiAzNy4xNDIxIDc5LjQ1OTEgMzcuNTU0NiA3OS4zMjk1IDM3Ljk0MjlDNzkuMTk5OSAzOC4zMzEyIDc4Ljk4NDUgMzguNjg1MyA3OC42OTkyIDM4Ljk3ODlDNzguNDE0IDM5LjI3MjUgNzguMDY2MiAzOS40OTggNzcuNjgxOSAzOS42Mzg4Qzc3LjI5NzUgMzkuNzc5NiA3Ni44ODYzIDM5LjgzMTkgNzYuNDc4OSAzOS43OTJDNzYuMDc3NSAzOS44MzE2IDc1LjY3MjQgMzkuNzgwNCA3NS4yOTM1IDM5LjY0MkM3NC45MTQ2IDM5LjUwMzcgNzQuNTcxNyAzOS4yODE4IDc0LjI5MDMgMzguOTkyOUM3NC4wMDg4IDM4LjcwMzkgNzMuNzk2MSAzOC4zNTU0IDczLjY2NzcgMzcuOTczQzczLjUzOTQgMzcuNTkwNiA3My40OTg4IDM3LjE4NDIgNzMuNTQ4OSAzNi43ODRaIiBmaWxsPSIjRkJGQkY2Ij48L3BhdGg+PHBhdGggZD0iTTgwLjk3IDMyLjkxNjNIODQuMDdDODQuNDI3OSAzMi44OTM5IDg0Ljc4NjggMzIuOTQzIDg1LjEyNTUgMzMuMDYwOEM4NS40NjQzIDMzLjE3ODYgODUuNzc2MSAzMy4zNjI2IDg2LjA0MyAzMy42MDIzQzg2LjIzODEgMzMuODA4NiA4Ni4zODk5IDM0LjA1MTggODYuNDg5NSAzNC4zMTc2Qzg2LjU4OTEgMzQuNTgzNSA4Ni42MzQ1IDM0Ljg2NjYgODYuNjIzIDM1LjE1MDNWMzUuMTY5M0M4Ni42NDU0IDM1LjYzMDEgODYuNTE1NCAzNi4wODU1IDg2LjI1MzIgMzYuNDY1MUM4NS45OTA5IDM2Ljg0NDYgODUuNjEwOSAzNy4xMjczIDg1LjE3MiAzNy4yNjkzTDg2LjgyNiAzOS42ODczSDg1LjA4TDgzLjYzIDM3LjUyMDNIODIuNDU5VjM5LjY4NzNIODAuOTdWMzIuOTE2M1pNODMuOTcgMzYuMjA0M0M4NC42OTUgMzYuMjA0MyA4NS4xMTEgMzUuODE3MyA4NS4xMTEgMzUuMjQ3M1YzNS4yMjczQzg1LjExMSAzNC41ODkzIDg0LjY2NiAzNC4yNjAzIDgzLjk0MSAzNC4yNjAzSDgyLjQ2MVYzNi4yMDQzSDgzLjk3WiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik04Ny45Njk3IDMyLjkxNkg5My4wNjk3VjM0LjI0Mkg4OS40NDM3VjM1LjYxNUg5Mi42MzM3VjM2Ljk0Mkg4OS40NDM3VjM4LjM2NEg5My4xMTg3VjM5LjY4OUg4Ny45Njk3VjMyLjkxNloiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNOTQuNDQ5IDMyLjkxNjNIOTcuMDg5Qzk3LjU1IDMyLjg4NTMgOTguMDEyMyAzMi45NDk0IDk4LjQ0NzUgMzMuMTA0NUM5OC44ODI3IDMzLjI1OTUgOTkuMjgxNCAzMy41MDIzIDk5LjYxOSAzMy44MTc4Qzk5Ljk1NjUgMzQuMTMzMyAxMDAuMjI2IDM0LjUxNDcgMTAwLjQxIDM0LjkzODVDMTAwLjU5NCAzNS4zNjIyIDEwMC42ODkgMzUuODE5MyAxMDAuNjg5IDM2LjI4MTNWMzYuMzAxM0MxMDAuNjg5IDM2Ljc2NDMgMTAwLjU5NSAzNy4yMjI1IDEwMC40MTEgMzcuNjQ3NkMxMDAuMjI4IDM4LjA3MjcgOTkuOTU4OSAzOC40NTU2IDk5LjYyMTUgMzguNzcyOEM5OS4yODQyIDM5LjA5IDk4Ljg4NTQgMzkuMzM0NyA5OC40NDk4IDM5LjQ5MThDOTguMDE0MyAzOS42NDg5IDk3LjU1MTEgMzkuNzE1MSA5Ny4wODkgMzkuNjg2M0g5NC40NDlWMzIuOTE2M1pNOTcuMDg5IDM4LjM0MTNDOTcuMzU5NSAzOC4zNTczIDk3LjYzMDMgMzguMzE2MiA5Ny44ODM5IDM4LjIyMDZDOTguMTM3NSAzOC4xMjUgOTguMzY4IDM3Ljk3NyA5OC41NjA2IDM3Ljc4NjRDOTguNzUzMiAzNy41OTU3IDk4LjkwMzQgMzcuMzY2NiA5OS4wMDE1IDM3LjExNEM5OS4wOTk2IDM2Ljg2MTQgOTkuMTQzNCAzNi41OTA5IDk5LjEzIDM2LjMyMDNWMzYuMzAxM0M5OS4xNDM5IDM2LjAyOTYgOTkuMTAwNyAzNS43NTggOTkuMDAzIDM1LjUwNEM5OC45MDU0IDM1LjI1MDEgOTguNzU1NSAzNS4wMTk1IDk4LjU2MzEgMzQuODI3MUM5OC4zNzA4IDM0LjYzNDcgOTguMTQwMiAzNC40ODQ5IDk3Ljg4NjIgMzQuMzg3MkM5Ny42MzIzIDM0LjI4OTYgOTcuMzYwNyAzNC4yNDYzIDk3LjA4OSAzNC4yNjAzSDk1LjkzOFYzOC4zNDIzTDk3LjA4OSAzOC4zNDEzWiIgZmlsbD0iI0ZCRkJGNiI+PC9wYXRoPjxwYXRoIGQ9Ik0wLjk0MTg5NSAyNy42MjQzQzAuOTQxODk1IDQzLjExMzMgMTYuMDQxOSA1MC45NzUzIDIyLjUyNTkgNTMuNjM2M0wyMi43NTA5IDUzLjczMDNDMjIuOTg2NiA1My44NDYxIDIzLjI0NTggNTMuOTA2MyAyMy41MDg0IDUzLjkwNjNDMjMuNzcxIDUzLjkwNjMgMjQuMDMwMiA1My44NDYxIDI0LjI2NTkgNTMuNzMwM0wyNC40OTA5IDUzLjYzNjNDMzAuOTc5OSA1MC45NzUzIDQ2LjA2OTkgNDMuMTEzMyA0Ni4wNjk5IDI3LjYyNDNWNi44ODYyNkM0Ni4wNjk4IDYuNTAzNDIgNDUuOTQxOCA2LjEzMTU4IDQ1LjcwNjMgNS44Mjk3NUM0NS40NzA4IDUuNTI3OTIgNDUuMTQxMiA1LjMxMzQxIDQ0Ljc2OTkgNS4yMjAyNkwyMy45MjA5IDAuMDUwMjYzMkMyMy42NDkzIC0wLjAxNjc1NDQgMjMuMzY1NSAtMC4wMTY3NTQ0IDIzLjA5MzkgMC4wNTAyNjMyTDIuMjQ0ODkgNS4yMjAyNkMxLjg3MzU1IDUuMzEzNDEgMS41NDM5OCA1LjUyNzkyIDEuMzA4NDYgNS44Mjk3NUMxLjA3Mjk0IDYuMTMxNTggMC45NDQ5NjggNi41MDM0MiAwLjk0NDg4NSA2Ljg4NjI2TTQyLjY0NDkgMjcuNjI0M0M0Mi42NDQ5IDQwLjc5NjMgMjkuNTIxOSA0Ny44MDkzIDIzLjUxMTkgNTAuMzI0M0MxNy41MDE5IDQ3LjgwNjMgNC4zNzg4OSA0MC43OTIzIDQuMzc4ODkgMjcuNjI0M1Y4LjIyOTI2TDIzLjUxMTkgMy40ODQyNkw0Mi42NDQ5IDguMjI5MjZWMjcuNjI0M1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48cGF0aCBkPSJNMjMuNDQyOCAxMC4zNzkzQzIxLjU5NTQgMTAuMzgwMSAxOS44MjM4IDExLjExMzYgMTguNTE2NiAxMi40MTlDMTcuMjA5MyAxMy43MjQzIDE2LjQ3MzMgMTUuNDk0OSAxNi40Njk4IDE3LjM0MjNWMTkuMDU4M0MxNS44MTg4IDE5LjE2MzggMTUuMjI2NSAxOS40OTcxIDE0Ljc5ODUgMTkuOTk4N0MxNC4zNzA0IDIwLjUwMDQgMTQuMTM0NSAyMS4xMzc4IDE0LjEzMjggMjEuNzk3M1YzMy45ODUzQzE0LjEzMzkgMzQuNzIzNSAxNC40Mjc3IDM1LjQzMTEgMTQuOTQ5OCAzNS45NTNDMTUuNDcxOCAzNi40NzQ5IDE2LjE3OTYgMzYuNzY4NSAxNi45MTc4IDM2Ljc2OTNIMzAuMDkwOEMzMC44Mjg5IDM2Ljc2ODUgMzEuNTM2NiAzNi40NzQ5IDMyLjA1ODUgMzUuOTUzQzMyLjU4MDQgMzUuNDMxMSAzMi44NzQgMzQuNzIzNCAzMi44NzQ4IDMzLjk4NTNWMjEuODAyM0MzMi44NzI5IDIxLjEyMDggMzIuNjIwNSAyMC40NjM3IDMyLjE2NTYgMTkuOTU2M0MzMS43MTA3IDE5LjQ0ODggMzEuMDg1MSAxOS4xMjYzIDMwLjQwNzggMTkuMDUwM1YxNy4zNDIzQzMwLjQwNDQgMTUuNDk2MyAyOS42Njk0IDEzLjcyNjkgMjguMzYzOSAxMi40MjE4QzI3LjA1ODQgMTEuMTE2NyAyNS4yODg4IDEwLjM4MjIgMjMuNDQyOCAxMC4zNzkzWk0yMy40NDI4IDEzLjQxNTNDMjQuNDg1NCAxMy40MTYzIDI1LjQ4NSAxMy44MzA5IDI2LjIyMjQgMTQuNTY4QzI2Ljk1OTcgMTUuMzA1MiAyNy4zNzQ1IDE2LjMwNDcgMjcuMzc1OCAxNy4zNDczVjE5LjAxODNIMTkuNTA5OFYxNy4zNDIzQzE5LjUxMjUgMTYuMzAwNSAxOS45Mjc5IDE1LjMwMjMgMjAuNjY1MSAxNC41NjYzQzIxLjQwMjIgMTMuODMwMiAyMi40MDExIDEzLjQxNjMgMjMuNDQyOCAxMy40MTUzWk0yOS44NDI4IDMzLjczMzNIMTcuMTY5OFYyMi4wNTQzSDI5LjgzOThMMjkuODQyOCAzMy43MzMzWk0yNS45MTI4IDI0LjExMjNMMjguMDEyOCAyNi4yMTIzTDI0LjgyNzggMjkuMzk3M0wyMi43Mjc4IDMxLjQ5NzNMMjAuNjI3OCAyOS4zOTczTDE5LjAwMjggMjcuNzcyM0wyMS4xMDI4IDI1LjY3MjNMMjIuNzI2OCAyNy4yOTczTDI1LjkxMjggMjQuMTEyM1oiIGZpbGw9IiNGQkZCRjYiPjwvcGF0aD48L2c+PGRlZnM+PGNsaXBQYXRoIGlkPSJjbGlwMF8xMzEyXzM1ODkyIj48cmVjdCB3aWR0aD0iOTkuNzQ1IiBoZWlnaHQ9IjUzLjkwNiIgZmlsbD0id2hpdGUiIHRyYW5zZm9ybT0idHJhbnNsYXRlKDAuOTQxODk1KSI+PC9yZWN0PjwvY2xpcFBhdGg+PC9kZWZzPjwvc3ZnPiA=" alt=SSL class=h-8>
 </div>
 </div> 
 </div>
 <div class="max-w-screen-desktop mx-auto text-xs text-neutral-chalk-07 border-t border-neutral-coffee-03 pt-6 pb-6 space-y-6 px-4 xl:px-4 2xl:px-0">
 <div>
 <p class="text-xs text-neutral-chalk-05">© 2026 Cloudbeds. All Rights Reserved.</p>
 </div>
 <p class="text-xs max-w-2xl text-neutral-chalk-05">
 Cloudbeds is an independent hospitality software developer. Cloudbeds partners with many brands, but makes no claims upon their trademarks. All trademarks contained herein belong to their respective owners and registrations. </p>
 </div>
</footer>
<script>
window.addEventListener('scroll', function(){ 
  var n=document.querySelector('nav');
  if(n&&window.scrollY>10){ n.style.background='rgba(8,11,24,0.88)'; n.style.backdropFilter='blur(16px)'; n.style.borderColor='rgba(255,255,255,0.07)'; }
  else if(n){ n.style.background=''; n.style.backdropFilter=''; n.style.borderColor='transparent'; }
});
</script>
@endsection