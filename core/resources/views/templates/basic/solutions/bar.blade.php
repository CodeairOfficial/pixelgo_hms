@extends($activeTemplate . 'layouts.frontend')

@section('content')
@include($activeTemplate . 'partials.solution_theme_css')

<!-- SEO Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Excise-Compliant Bar & Nightclub POS System",
  "operatingSystem": "Web, iOS, Android, Touch POS terminal",
  "applicationCategory": "BusinessApplication",
  "description": "Precision Bar & Beverage POS with exact ML peg tracking, automated excise compliance registers, happy hour pricing scheduler, and bottle service management."
}
</script>

<section class="sol-hero">
  <div class="sol-hero-grid-bg"></div>
  <div class="sol-hero-content">
    <div class="sol-badge">🍻 Excise-Compliant Bar POS</div>
    <h1 class="sol-hero-title">Precision Peg Tracking & <span class="gradient-text">Excise Compliance Register</span></h1>
    <p class="sol-hero-subtitle">Stop revenue leakage with milliliter-exact liquor inventory deduction, automated daily excise report generation, dynamic happy hour pricing, and lightning-fast bar tab management.</p>
    <div class="sol-cta-group">
      <a href="{{ route('vendor.request') }}" class="btn-sol-primary">Deploy Bar POS System →</a>
      <a href="{{ route('contact') }}" class="btn-sol-gold">Request Excise Compliance Demo</a>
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
        <div class="mockup-title-bar">pixelgo-bar://liquor-inventory/excise-register</div>
        <div style="font-size: 0.75rem; color: var(--sol-mint); font-weight:600;">● EXCISE LOG ACTIVE</div>
      </div>
      
      <div style="display: flex; flex-direction: column; gap: 14px;">
        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); padding: 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
          <div>
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Today's Liquor Pours Tracked</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: #ffffff;">4,820 ML <span style="font-size:0.85rem; color: var(--sol-mint); font-weight: 600;">(100% Reconciled)</span></div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Active Happy Hour</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: var(--sol-gold-bright);">2-for-1 Draft</div>
          </div>
        </div>
        
        <div style="background: rgba(201,168,76,0.08); padding: 14px; border-radius: 10px; border: 1px solid rgba(201,168,76,0.3); display: flex; flex-direction: column; gap: 8px;">
          <div style="display:flex; justify-content:space-between; font-weight:700; color:#ffffff; font-size:0.88rem;"><span>Glenfiddich 18 Yr (Bottle #402)</span><span style="color:var(--sol-gold-bright);">Remaining: 410 ML</span></div>
          <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.1); border-radius: 4px; overflow: hidden;">
            <div style="width: 54%; height: 100%; background: linear-gradient(90deg, #ffd700, #00d4a8);"></div>
          </div>
          <div style="font-size: 0.78rem; color: var(--sol-muted);">Last Peg: 60 ML Large Pour dispensed at Counter 2 (Bartender: Alex)</div>
        </div>
      </div>
    </div>
    
    <div class="parallax-float-card float-card-1">
      <span style="font-size: 1.6rem;">🍾</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Milliliter-Exact Peg Accounting</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-gold-bright);">Zero Theft & Wastage</div>
      </div>
    </div>
    <div class="parallax-float-card float-card-2">
      <span style="font-size: 1.6rem;">📋</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Daily Government Reports</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-mint);">Automated FLR Formats</div>
      </div>
    </div>
  </div>
</section>

<section class="sol-stats-bar">
  <div>
    <div class="stat-item-num">99.9%</div>
    <div class="stat-item-lbl">Liquor Inventory Tracking Accuracy</div>
  </div>
  <div>
    <div class="stat-item-num">1-Click</div>
    <div class="stat-item-lbl">Automated Daily Excise Report Generation</div>
  </div>
  <div>
    <div class="stat-item-num">2 Sec</div>
    <div class="stat-item-lbl">Speed per Drink Pour & Bar Tab Charge</div>
  </div>
  <div>
    <div class="stat-item-num">100%</div>
    <div class="stat-item-lbl">Surge & Happy Hour Automated Pricing</div>
  </div>
</section>

<section class="sol-bento-section">
  <div class="sol-section-header">
    <span class="sol-section-tag">Beverage Intelligence</span>
    <h2 class="sol-section-title">Engineered for High-Volume Bars & Nightclubs</h2>
    <p class="sol-section-desc">Manage rush-hour bar crowds with rapid tab pre-authorizations, exact peg deductions, and automated compliance.</p>
  </div>
  
  <div class="bento-grid">
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">📊</div>
      <h3 class="bento-title">Automated Government Excise Register & FLR Compliance</h3>
      <p class="bento-desc">Say goodbye to hours spent calculating closing stock registers by hand. Every 30 ML / 60 ML peg or full bottle sold automatically updates daily opening and closing registers formatted exactly to state excise department guidelines (FLR-3, FLR-4).</p>
      <div class="bento-visual-box" style="color:var(--sol-mint);">
        ✔ FLR Register Generated: Opening 14,200 ML | Dispensed 4,820 ML | Closing Stock 9,380 ML (Audit Verified)
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">⚡</div>
      <h3 class="bento-title">Dynamic Happy Hour & Surge Scheduler</h3>
      <p class="bento-desc">Set rules to auto-switch drink prices exactly at 5:00 PM for happy hours and revert smoothly at 8:00 PM with zero manual intervention.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>⚡ Happy Hour Triggered (17:00): Draft Beer $8 → $5 | Single Malt $18 → $14 ✔ Active</span>
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">💳</div>
      <h3 class="bento-title">Rapid Bar-Tab & Pre-Auth Billing</h3>
      <p class="bento-desc">Open tabs with credit card pre-authorizations in 2 seconds. Add drinks seamlessly as guests order throughout the night.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>💳 Tab #84 Open: Pre-Auth $250 Verified → Added 4 Cocktails ($64) | Balance Available: $186</span>
      </div>
    </div>
    
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">🍸</div>
      <h3 class="bento-title">VIP Bottle Service & Table Minimum Tracker</h3>
      <p class="bento-desc">Track VIP lounge tables, minimum spend limits, dedicated bottle servers, and customized sparkler presentations directly from the host terminal with real-time server tips and split checks.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🍸 VIP Booth 3: Min Spend $1,000 | Current Spend $840 | Sparkler Alert Fired: Don Julio 1942</span>
      </div>
    </div>
  </div>
</section>

<section class="sol-final-cta">
  <div class="sol-cta-card">
    <h2 style="font-size: clamp(2rem, 3.5vw, 2.8rem); font-weight: 800; color: #ffffff; margin-bottom: 16px;">Take Control of Your Bar & Beverage Operations</h2>
    <p style="color: var(--sol-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto 32px;">Never worry about excise audit discrepancies or unaccounted drink pours again.</p>
    <a href="{{ route('vendor.request') }}" class="btn-sol-primary" style="padding: 16px 36px; font-size: 1.05rem;">Start 14-Day Free Trial →</a>
  </div>
</section>
@endsection
