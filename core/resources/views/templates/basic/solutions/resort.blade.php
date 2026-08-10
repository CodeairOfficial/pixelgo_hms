@extends($activeTemplate . 'layouts.frontend')

@section('content')
@include($activeTemplate . 'partials.solution_theme_css')

<!-- SEO Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "All-in-One Resort & Day-Use Management System",
  "operatingSystem": "Web, iOS, Android",
  "applicationCategory": "BusinessApplication",
  "description": "Comprehensive Resort Management suite with activity & cabana scheduler, spa wellness booking, day-visitor wristband billing, and buggy dispatch AI."
}
</script>

<section class="sol-hero">
  <div class="sol-hero-grid-bg"></div>
  <div class="sol-hero-content">
    <div class="sol-badge">🏝️ Multi-Zone Resort Management Suite</div>
    <h1 class="sol-hero-title">Unified Resort Operations & <span class="gradient-text">Activity Scheduler AI</span></h1>
    <p class="sol-hero-subtitle">Connect your entire resort ecosystem seamlessly. Manage luxury villas, day-use pool passes, spa appointments, golf tee times, and internal buggy transport dispatch from a single, high-performance cloud platform.</p>
    <div class="sol-cta-group">
      <a href="{{ route('vendor.request') }}" class="btn-sol-primary">Deploy Resort Suite →</a>
      <a href="{{ route('contact') }}" class="btn-sol-gold">Explore Multi-Zone Demo</a>
    </div>
  </div>
  
  <div class="sol-hero-visual">
    <div class="parallax-mockup-frame">
      <div class="mockup-top-bar">
        <div class="mockup-dots">
          <span class="mockup-dot red"></span>
          <span class="mockup-dot yellow"></span>
          <span class="mockup-dot green"></span>
        </div>
        <div class="mockup-title-bar">pixelgo-resort://master-control/zones & activities</div>
        <div style="font-size: 0.75rem; color: var(--sol-mint); font-weight:600;">● ALL ZONES CONNECTED</div>
      </div>
      
      <div style="display: flex; flex-direction: column; gap: 14px;">
        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); padding: 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
          <div>
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Active Resort Guests</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #ffffff;">312 Resident • 84 Day-Pass</div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Spa & Wellness Slots</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--sol-gold-bright);">92% Booked</div>
          </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
          <div style="background: rgba(0,212,168,0.08); padding: 12px; border-radius: 10px; border: 1px solid rgba(0,212,168,0.3);">
            <div style="font-weight: 700; color: var(--sol-mint); font-size: 0.85rem;">Pool Cabana #04 (Reserved)</div>
            <div style="font-size: 0.78rem; color: #cbd5e1; margin-top: 4px;">Guest: Villa 18 (Mr. Harrison)<br>✔ F&B Package Pre-Loaded</div>
          </div>
          <div style="background: rgba(76,111,255,0.08); padding: 12px; border-radius: 10px; border: 1px solid rgba(76,111,255,0.3);">
            <div style="font-weight: 700; color: var(--sol-electric); font-size: 0.85rem;">Buggy Dispatch #12 Active</div>
            <div style="font-size: 0.78rem; color: #cbd5e1; margin-top: 4px;">Pickup: Lobby ➔ Drop: Beach Club<br>⚡ Driver: Rajesh (Arriving 1m)</div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="parallax-float-card float-card-1">
      <span style="font-size: 1.6rem;">🎟️</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Day-Visitor Wristband POS</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-gold-bright);">Cashless Tap-to-Pay</div>
      </div>
    </div>
    <div class="parallax-float-card float-card-2">
      <span style="font-size: 1.6rem;">🧘‍♀️</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Spa, Golf & Cabana Engine</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-mint);">Integrated Resource Calendar</div>
      </div>
    </div>
  </div>
</section>

<section class="sol-stats-bar">
  <div>
    <div class="stat-item-num">100%</div>
    <div class="stat-item-lbl">Cashless Wristband & Room Folio Cross-Billing</div>
  </div>
  <div>
    <div class="stat-item-num">All-in-1</div>
    <div class="stat-item-lbl">Villas, Spa, Golf, Waterpark & Dining Unified</div>
  </div>
  <div>
    <div class="stat-item-num">&lt; 3 Min</div>
    <div class="stat-item-lbl">Buggy & Internal Transport Dispatch Time</div>
  </div>
  <div>
    <div class="stat-item-num">+35%</div>
    <div class="stat-item-lbl">Increase in Ancillary Activity & Spa Revenue</div>
  </div>
</section>

<section class="sol-bento-section">
  <div class="sol-section-header">
    <span class="sol-section-tag">Resort Intelligence</span>
    <h2 class="sol-section-title">Designed for Spread-Out Luxury Properties</h2>
    <p class="sol-section-desc">Turn every guest touchpoint across your vast property into a seamless, high-yield revenue stream with autonomous billing.</p>
  </div>
  
  <div class="bento-grid">
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">🎡</div>
      <h3 class="bento-title">Day-Visitor Wristband Billing & Access Control</h3>
      <p class="bento-desc">Issue RFID or barcode wristbands to day-use guests visiting your waterpark, beach club, or dining outlets. Guests pre-load credits or link card deposits for effortless tap-to-pay across any resort kiosk without carrying cash or wallets.</p>
      <div class="bento-visual-box" style="color:var(--sol-mint);">
        ✔ Wristband #4029 Tapped at Pool Bar: $24 Deducted | Remaining Balance: $176 (Syncs in Real Time)
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">🌺</div>
      <h3 class="bento-title">Spa & Wellness Scheduler</h3>
      <p class="bento-desc">Manage massage therapist rotas, treatment rooms, and couple spa packages with direct online guest booking and room folio billing.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🌺 Spa Suite 2: Couple Ayurvedic Massage (14:00) → Therapist Rota Confirmed | Folio Billed ($180)</span>
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">🛺</div>
      <h3 class="bento-title">Buggy & Fleet Dispatch AI</h3>
      <p class="bento-desc">Guests request electric buggies from their mobile app. AI assigns the nearest available driver with GPS tracking and ETA notifications.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🛺 Villa 14 Request: Buggy #04 Dispatched (ETA: 2 Min) → GPS Tracked on Guest Mobile App ✔</span>
      </div>
    </div>
    
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">🏷️</div>
      <h3 class="bento-title">All-Inclusive Meal Plans & Package Engine</h3>
      <p class="bento-desc">Handle complex American Plan (AP), Modified American Plan (MAP), and custom honeymoon packages seamlessly. POS terminals automatically recognize eligible complimentary meals and drinks while billing upgrades to the room folio.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🏷️ Guest #502 (MAP Plan): Buffet Lunch $0.00 (Package Included) | Premium Wine Upgrade $42 → Room Folio</span>
      </div>
    </div>
  </div>
</section>

<section class="sol-final-cta">
  <div class="sol-cta-card">
    <h2 style="font-size: clamp(2rem, 3.5vw, 2.8rem); font-weight: 800; color: #ffffff; margin-bottom: 16px;">Transform Your Resort Operations</h2>
    <p style="color: var(--sol-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto 32px;">Unify your guest experience from check-in villa to cabana checkout.</p>
    <a href="{{ route('vendor.request') }}" class="btn-sol-primary" style="padding: 16px 36px; font-size: 1.05rem;">Start Free Resort Trial →</a>
  </div>
</section>
@endsection
