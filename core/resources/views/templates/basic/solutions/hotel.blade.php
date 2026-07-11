@extends($activeTemplate . 'layouts.frontend')

@section('content')
@include($activeTemplate . 'partials.solution_theme_css')

<!-- SEO Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Intelligent Hotel Management Software",
  "operatingSystem": "Web, iOS, Android",
  "applicationCategory": "BusinessApplication",
  "description": "Redefining luxury hospitality with an AI-driven Property Management System. Features contactless check-in, revenue management, and housekeeping optimization."
}
</script>

<!-- ── 1. PARALLAX HERO SECTION ── -->
<section class="sol-hero">
  <div class="sol-hero-grid-bg"></div>
  <div class="sol-hero-content">
    <div class="sol-badge">✨ AI-Powered Hotel PMS & Revenue Engine</div>
    <h1 class="sol-hero-title">Redefine Hospitality with <span class="gradient-text">Autonomous Front Desk AI</span></h1>
    <p class="sol-hero-subtitle">Eliminate manual check-in queues, sync 50+ OTAs instantly without overbookings, and automate room inventory, billing, and housekeeping from a single deep-obsidian command center.</p>
    <div class="sol-cta-group">
      <a href="{{ route('vendor.request') }}" class="btn-sol-primary">Get Started Free →</a>
      <a href="{{ route('contact') }}" class="btn-sol-gold">Schedule Live Demo</a>
    </div>
  </div>
  
  <!-- Parallax Interactive Mockup Visual -->
  <div class="sol-hero-visual">
    <div class="parallax-mockup-frame">
      <div class="mockup-top-bar">
        <div class="mockup-dots">
          <span class="mockup-dot red"></span>
          <span class="mockup-dot yellow"></span>
          <span class="mockup-dot green"></span>
        </div>
        <div class="mockup-title-bar">pixelgo-pms://live-front-desk/hotel-operations</div>
        <div style="font-size: 0.75rem; color: var(--sol-mint); font-weight:600;">● SYSTEM ONLINE</div>
      </div>
      
      <!-- Mockup Inner Content -->
      <div style="display: flex; flex-direction: column; gap: 14px;">
        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); padding: 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
          <div>
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Live Property Occupancy</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: #ffffff;">94.8% <span style="font-size:0.85rem; color: var(--sol-mint); font-weight: 600;">▲ +12.4% vs last week</span></div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Today's RevPAR</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: var(--sol-gold-bright);">$184.50</div>
          </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
          <div style="background: rgba(255,255,255,0.02); padding: 12px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
            <div style="font-size: 0.72rem; color: var(--sol-muted);">Pending Check-ins</div>
            <div style="font-size: 1.25rem; font-weight: 700; color: #ffffff;">14 Rooms</div>
          </div>
          <div style="background: rgba(255,255,255,0.02); padding: 12px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
            <div style="font-size: 0.72rem; color: var(--sol-muted);">Housekeeping</div>
            <div style="font-size: 1.25rem; font-weight: 700; color: var(--sol-mint);">38 Cleaned</div>
          </div>
          <div style="background: rgba(255,255,255,0.02); padding: 12px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.05);">
            <div style="font-size: 0.72rem; color: var(--sol-muted);">OTA Sync Status</div>
            <div style="font-size: 1.25rem; font-weight: 700; color: var(--sol-electric);">0.8s Sync</div>
          </div>
        </div>
        
        <div style="background: rgba(76,111,255,0.08); padding: 12px 16px; border-radius: 10px; border: 1px solid rgba(76,111,255,0.25); display: flex; align-items: center; justify-content: space-between;">
          <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 1.2rem;">🛎️</span>
            <div>
              <div style="font-size: 0.85rem; font-weight: 600; color: #ffffff;">VIP Guest Arrival: Mr. Jonathan Sterling</div>
              <div style="font-size: 0.75rem; color: var(--sol-muted);">Presidential Suite • Digital Key Pre-Allocated</div>
            </div>
          </div>
          <span style="background: var(--sol-electric); padding: 4px 10px; border-radius: 6px; font-size: 0.72rem; font-weight: 700;">CHECKED IN</span>
        </div>
      </div>
    </div>
    
    <!-- Floating Parallax Card 1 -->
    <div class="parallax-float-card float-card-1">
      <span style="font-size: 1.6rem;">⚡</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Zero Overbooking Guarantee</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-gold-bright);">Two-Way Channel Manager</div>
      </div>
    </div>
    
    <!-- Floating Parallax Card 2 -->
    <div class="parallax-float-card float-card-2">
      <span style="font-size: 1.6rem;">📱</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Contactless Guest Experience</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-mint);">QR Check-in & Room Folio</div>
      </div>
    </div>
  </div>
</section>

<!-- ── 2. STATS BAR ── -->
<section class="sol-stats-bar">
  <div>
    <div class="stat-item-num">50+</div>
    <div class="stat-item-lbl">OTA & Booking Engine Connections</div>
  </div>
  <div>
    <div class="stat-item-num">0.8s</div>
    <div class="stat-item-lbl">Real-Time Inventory Sync Speed</div>
  </div>
  <div>
    <div class="stat-item-num">+24%</div>
    <div class="stat-item-lbl">Average RevPAR Lift for Properties</div>
  </div>
  <div>
    <div class="stat-item-num">99.9%</div>
    <div class="stat-item-lbl">System Uptime & Offline Fallback</div>
  </div>
</section>

<!-- ── 3. 2026 BENTO GRID FEATURES (`DEEP HOTEL CAPABILITIES`) ── -->
<section class="sol-bento-section">
  <div class="sol-section-header">
    <span class="sol-section-tag">Deep Architecture</span>
    <h2 class="sol-section-title">Engineered for Autonomous Hotel Management</h2>
    <p class="sol-section-desc">Every subsystem inside PixelGo Hotel PMS is hyper-connected, eliminating siloed departments and billing discrepancies.</p>
  </div>
  
  <div class="bento-grid">
    <!-- Bento Card 1 -->
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">🌐</div>
      <h3 class="bento-title">Two-Way AI Channel Manager & Direct Booking Engine</h3>
      <p class="bento-desc">Connect directly to Booking.com, Expedia, Agoda, Airbnb, and your direct website. When a room is booked on any channel, inventory is universally deducted across all channels in under 800 milliseconds, completely eradicating overbooking nightmares.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: center; text-align: center;">
        <div><b>Booking.com</b><br><span style="color:var(--sol-mint);">● Synced</span></div>
        <div style="color:var(--sol-muted);">⇄ 0.8s ⇄</div>
        <div><b>Expedia</b><br><span style="color:var(--sol-mint);">● Synced</span></div>
        <div style="color:var(--sol-muted);">⇄ 0.8s ⇄</div>
        <div><b>Direct Web</b><br><span style="color:var(--sol-gold-bright);">★ 0% Commission</span></div>
      </div>
    </div>
    
    <!-- Bento Card 2 -->
    <div class="bento-card">
      <div class="bento-icon-wrap">📈</div>
      <h3 class="bento-title">Dynamic Revenue Management</h3>
      <p class="bento-desc">AI algorithms monitor local market occupancy, seasonal demand, and weekend spikes to automatically adjust your room tariff, maximizing ADR and total yield.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span style="color:var(--sol-mint);">✔ Occupancy 88% → Tariff Auto-Adjusted: +$45/night</span>
        <span style="color:var(--sol-gold-bright);">★ RevPAR Yield Lift: +24.8%</span>
      </div>
    </div>
    
    <!-- Bento Card 3 -->
    <div class="bento-card">
      <div class="bento-icon-wrap">🧹</div>
      <h3 class="bento-title">Automated Housekeeping & Maintenance AI</h3>
      <p class="bento-desc">Room check-outs instantly trigger cleaning tasks on room attendants' mobile app. Once cleaned, rooms auto-update to 'Ready for Check-in' on front desk terminal.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🧹 Room 304: Attendant Assigned (10:15 AM)</span>
        <span style="color:var(--sol-mint);">✔ Inspected → Front Desk Synced (10:42 AM)</span>
      </div>
    </div>
    
    <!-- Bento Card 4 -->
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">💳</div>
      <h3 class="bento-title">Unified Room Folio & Cross-Outlet Billing</h3>
      <p class="bento-desc">Whether a guest orders food at your restaurant, drinks at the bar, or books a spa session, every transaction is instantly charged to their master room folio with single-click express checkout and automated GST/tax split billing.</p>
      <div class="bento-visual-box" style="background: rgba(201,168,76,0.08); border-color: rgba(201,168,76,0.25); color: #ffffff; display: flex; flex-wrap: wrap; justify-content: center; text-align: center; line-height: 1.6;">
        <span>✔ Room 402 Master Folio: $320 Room + $48 Restaurant KOT + $22 Pool Bar = $390 Total (Pre-authorized)</span>
      </div>
    </div>
  </div>
</section>

<!-- ── 4. INTERACTIVE TAB SHOWCASE ── -->
<section class="sol-tabs-section">
  <div class="sol-section-header">
    <span class="sol-section-tag">Interactive Workflow</span>
    <h2 class="sol-section-title">See How Departments Collaborate in Real Time</h2>
  </div>
  
  <div class="tab-buttons-wrap">
    <button class="sol-tab-btn active" data-tab="tab-hotel-1">Front Desk Terminal</button>
    <button class="sol-tab-btn" data-tab="tab-hotel-2">Housekeeping App</button>
    <button class="sol-tab-btn" data-tab="tab-hotel-3">Night Audit & Reports</button>
  </div>
  
  <!-- Tab 1 -->
  <div class="sol-tab-pane active" id="tab-hotel-1">
    <div class="tab-pane-grid">
      <div>
        <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #ffffff;">Lightning-Fast 45-Second Check-In</h3>
        <p style="color: var(--sol-muted); line-height: 1.65; margin-bottom: 20px;">Scan guest ID or passport to auto-populate registration details. Assign available clean rooms instantly, capture digital signature, and issue contactless keys in under a minute.</p>
        <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 12px;">
          <li style="display: flex; align-items: center; gap: 10px; color: #cbd5e1;"><span style="color: var(--sol-mint);">✔</span> Automated government ID verification & scanner integration</li>
          <li style="display: flex; align-items: center; gap: 10px; color: #cbd5e1;"><span style="color: var(--sol-mint);">✔</span> Pre-arrival registration link sent via SMS / WhatsApp</li>
          <li style="display: flex; align-items: center; gap: 10px; color: #cbd5e1;"><span style="color: var(--sol-mint);">✔</span> Split-folio capabilities for corporate & group check-ins</li>
        </ul>
      </div>
      <div style="background: rgba(8,11,24,0.9); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px; box-shadow: 0 15px 35px rgba(0,0,0,0.5);">
        <div style="font-weight: 700; color: var(--sol-gold-bright); margin-bottom: 12px; font-size: 0.9rem;">EXPRESS REGISTRATION CARD</div>
        <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.85rem;">
          <div style="background: rgba(255,255,255,0.03); padding: 10px; border-radius: 8px;"><b>Guest Name:</b> Alexander Vance (Returning VIP)</div>
          <div style="background: rgba(255,255,255,0.03); padding: 10px; border-radius: 8px;"><b>Assigned Room:</b> Suite 508 (Deluxe King • Ocean View)</div>
          <div style="background: rgba(255,255,255,0.03); padding: 10px; border-radius: 8px;"><b>Billing Type:</b> Corporate Master Account (Acme Corp)</div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Tab 2 -->
  <div class="sol-tab-pane" id="tab-hotel-2">
    <div class="tab-pane-grid">
      <div>
        <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #ffffff;">Real-Time Housekeeping Dispatch</h3>
        <p style="color: var(--sol-muted); line-height: 1.65; margin-bottom: 20px;">Room attendants receive push notifications when guests check out. One tap marks the room as inspected and instantly frees up room allocation at front desk.</p>
      </div>
      <div style="background: rgba(8,11,24,0.9); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px;">
        <div style="font-weight: 700; color: var(--sol-mint); margin-bottom: 12px;">HOUSEKEEPING STATUS GRID</div>
        <div style="display: flex; flex-direction: column; gap: 8px; font-size: 0.85rem;">
          <div style="display: flex; justify-content: space-between; padding: 10px; background: rgba(0,212,168,0.1); border-radius: 8px;"><span>Room 204</span><span style="color: var(--sol-mint);">● CLEAN & VERIFIED</span></div>
          <div style="display: flex; justify-content: space-between; padding: 10px; background: rgba(255,189,46,0.1); border-radius: 8px;"><span>Room 309</span><span style="color: #ffbd2e;">● CLEANING IN PROGRESS</span></div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Tab 3 -->
  <div class="sol-tab-pane" id="tab-hotel-3">
    <div class="tab-pane-grid">
      <div>
        <h3 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 16px; color: #ffffff;">1-Click Night Audit & Financial Ledger</h3>
        <p style="color: var(--sol-muted); line-height: 1.65; margin-bottom: 20px;">Automate daily accounting closing, revenue reconciliation, GST/tax ledger posting, and managerial summary generation with zero manual data entry.</p>
      </div>
      <div style="background: rgba(8,11,24,0.9); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 24px;">
        <div style="font-weight: 700; color: var(--sol-electric); margin-bottom: 12px;">NIGHT AUDIT COMPLETED (02:00 AM)</div>
        <div style="font-size: 0.85rem; color: #cbd5e1;">✔ All 114 room charges posted<br>✔ Payment gateway settlements matched<br>✔ PDF Audit Report sent to General Manager</div>
      </div>
    </div>
  </div>
</section>

<!-- ── 5. FINAL CTA ── -->
<section class="sol-final-cta">
  <div class="sol-cta-card">
    <h2 style="font-size: clamp(2rem, 3.5vw, 2.8rem); font-weight: 800; color: #ffffff; margin-bottom: 16px;">Ready to Upgrade Your Hotel PMS?</h2>
    <p style="color: var(--sol-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto 32px;">Join over 400+ luxury resorts, boutique hotels, and chain properties running their entire operation on PixelGo.</p>
    <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
      <a href="{{ route('vendor.request') }}" class="btn-sol-primary" style="padding: 16px 36px; font-size: 1.05rem;">Start Your 14-Day Free Trial →</a>
      <a href="{{ route('contact') }}" class="btn-sol-gold" style="padding: 16px 32px; font-size: 1.05rem;">Talk to an Architect</a>
    </div>
  </div>
</section>
@endsection
