@extends($activeTemplate . 'layouts.frontend')

@section('content')
@include($activeTemplate . 'partials.solution_theme_css')

<!-- SEO Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Enterprise Banquet & Event Management Software",
  "operatingSystem": "Web, iOS, Android",
  "applicationCategory": "BusinessApplication",
  "description": "Complete Banquet & Event Management system with floor layout planner, BEO generator, per-plate catering profitability, and vendor management."
}
</script>

<section class="sol-hero">
  <div class="sol-hero-grid-bg"></div>
  <div class="sol-hero-content">
    <div class="sol-badge">🎪 Enterprise Banquet & Event Engine</div>
    <h1 class="sol-hero-title">Flawless Event Execution & <span class="gradient-text">Automated BEO Generation</span></h1>
    <p class="sol-hero-subtitle">Manage grand conventions, multi-day weddings, and corporate summits effortlessly with interactive floor planning, per-plate menu costing, advance deposit tracking, and automated Banquet Event Orders (BEO).</p>
    <div class="sol-cta-group">
      <a href="{{ route('vendor.request') }}" class="btn-sol-primary">Explore Banquet Suite →</a>
      <a href="{{ route('contact') }}" class="btn-sol-gold">Schedule BEO Walkthrough</a>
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
        <div class="mockup-title-bar">pixelgo-events://grand-ballroom/beo-dashboard</div>
        <div style="font-size: 0.75rem; color: var(--sol-mint); font-weight:600;">● BEO #2049 LIVE</div>
      </div>
      
      <div style="display: flex; flex-direction: column; gap: 14px;">
        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); padding: 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
          <div>
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Event: Global Tech Summit 2026</div>
            <div style="font-size: 1.4rem; font-weight: 800; color: #ffffff;">Grand Ballroom <span style="font-size:0.85rem; color: var(--sol-gold-bright); font-weight: 600;">(450 Guests)</span></div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Catering Margin</div>
            <div style="font-size: 1.4rem; font-weight: 800; color: var(--sol-mint);">34.2% Profit</div>
          </div>
        </div>
        
        <div style="background: rgba(255,255,255,0.02); padding: 14px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.05); display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; text-align: center;">
          <div>
            <div style="font-size: 0.72rem; color: var(--sol-muted);">Advance Deposit</div>
            <div style="font-size: 1.1rem; font-weight: 700; color: var(--sol-mint);">$12,500 Paid</div>
          </div>
          <div>
            <div style="font-size: 0.72rem; color: var(--sol-muted);">Table Setup</div>
            <div style="font-size: 1.1rem; font-weight: 700; color: #ffffff;">45 Round Tables</div>
          </div>
          <div>
            <div style="font-size: 0.72rem; color: var(--sol-muted);">AV & Stage Decor</div>
            <div style="font-size: 1.1rem; font-weight: 700; color: var(--sol-electric);">✔ Confirmed</div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="parallax-float-card float-card-1">
      <span style="font-size: 1.6rem;">🗺️</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Interactive 2D/3D Layouts</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-gold-bright);">Seating & Stage Planner</div>
      </div>
    </div>
    <div class="parallax-float-card float-card-2">
      <span style="font-size: 1.6rem;">📝</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Automated BEO Generation</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-mint);">Instant Kitchen & AV Sync</div>
      </div>
    </div>
  </div>
</section>

<section class="sol-stats-bar">
  <div>
    <div class="stat-item-num">1-Click</div>
    <div class="stat-item-lbl">Banquet Event Order (BEO) Auto-Generator</div>
  </div>
  <div>
    <div class="stat-item-num">100%</div>
    <div class="stat-item-lbl">Accurate Per-Plate Catering Costing & Margin</div>
  </div>
  <div>
    <div class="stat-item-num">0</div>
    <div class="stat-item-lbl">Double-Booking Errors across Halls & Lawns</div>
  </div>
  <div>
    <div class="stat-item-num">360°</div>
    <div class="stat-item-lbl">Vendor, Decorator & Audio-Visual Task Sync</div>
  </div>
</section>

<section class="sol-bento-section">
  <div class="sol-section-header">
    <span class="sol-section-tag">Event Architecture</span>
    <h2 class="sol-section-title">Built for Multi-Day Conventions & Weddings</h2>
    <p class="sol-section-desc">Coordinate complex itineraries, dietary requirements, and multi-stage deposits from initial client inquiry right through to final settlement.</p>
  </div>
  
  <div class="bento-grid">
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">📑</div>
      <h3 class="bento-title">Digital Banquet Event Orders (BEO) & Department Sync</h3>
      <p class="bento-desc">Generate professional, comprehensive BEO documents in one click. Every dietary preference, AV microphone requirement, seating arrangement, and floral arrangement is automatically dispatched to kitchen chefs, banqueting captains, and decorators.</p>
      <div class="bento-visual-box" style="color:#ffffff;">
        ✔ BEO Dispatched: Kitchen (Menu Approved) | Housekeeping (Stage Setup 2:00 PM) | Accounts (Advance Received)
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">🍽️</div>
      <h3 class="bento-title">Per-Plate Menu Costing & Profitability</h3>
      <p class="bento-desc">Calculate exact food cost per plate based on recipe ingredients, helping you quote competitive buffet rates while protecting margins.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🍽️ Buffet Quote #302: $42/Plate | Raw Ingredient Cost: $11.80/Plate | Gross Margin: 71.9%</span>
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">📅</div>
      <h3 class="bento-title">Multi-Venue Interactive Booking Calendar</h3>
      <p class="bento-desc">Color-coded master calendar displaying available ballrooms, conference halls, and outdoor lawns with setup and breakdown buffers.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>📅 Grand Ballroom: Blocked for Wedding (Nov 14-16) | Setup Buffer: 4 Hours ✔ Verified</span>
      </div>
    </div>
    
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">💰</div>
      <h3 class="bento-title">Milestone Billing & Deposit Ledger</h3>
      <p class="bento-desc">Track initial confirmation deposits, pre-event milestone tranches, and post-event additional consumption invoices with automated payment reminder alerts via WhatsApp and Email.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>💰 Invoice #9014: Total $25,000 | Tranche 1 ($10,000 Paid) | Final Settlement Due: 3 Days Prior</span>
      </div>
    </div>
  </div>
</section>

<section class="sol-final-cta">
  <div class="sol-cta-card">
    <h2 style="font-size: clamp(2rem, 3.5vw, 2.8rem); font-weight: 800; color: #ffffff; margin-bottom: 16px;">Elevate Your Banquet & Event Operations</h2>
    <p style="color: var(--sol-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto 32px;">Bring absolute clarity and precision to your banqueting sales and operational teams.</p>
    <a href="{{ route('vendor.request') }}" class="btn-sol-primary" style="padding: 16px 36px; font-size: 1.05rem;">Start Free Trial Now →</a>
  </div>
</section>
@endsection
