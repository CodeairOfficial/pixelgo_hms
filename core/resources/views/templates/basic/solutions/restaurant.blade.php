@extends($activeTemplate . 'layouts.frontend')

@section('content')
@include($activeTemplate . 'partials.solution_theme_css')

<!-- SEO Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Smart Restaurant POS & Kitchen Order System",
  "operatingSystem": "Web, iOS, Android, Touch POS terminal",
  "applicationCategory": "BusinessApplication",
  "description": "Enterprise Restaurant POS with Kitchen Display System (KDS), Table QR ordering, recipe costing, and Zomato/Swiggy direct integration."
}
</script>

<section class="sol-hero">
  <div class="sol-hero-grid-bg"></div>
  <div class="sol-hero-content">
    <div class="sol-badge">🍽️ Kitchen-Integrated Restaurant POS</div>
    <h1 class="sol-hero-title">High-Velocity Billing & <span class="gradient-text">Smart Kitchen Display AI</span></h1>
    <p class="sol-hero-subtitle">Turn tables 30% faster with instant digital Kitchen Order Tickets (KOT), Table QR self-ordering, ingredient-level recipe costing, and direct Zomato / Swiggy order routing right to your chef's screen.</p>
    <div class="sol-cta-group">
      <a href="{{ route('vendor.request') }}" class="btn-sol-primary">Deploy Restaurant POS →</a>
      <a href="{{ route('contact') }}" class="btn-sol-gold">Get POS Hardware Quote</a>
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
        <div class="mockup-title-bar">pixelgo-pos://kitchen-display/active-tables</div>
        <div style="font-size: 0.75rem; color: var(--sol-mint); font-weight:600;">● KDS CONNECTED</div>
      </div>
      
      <div style="display: flex; flex-direction: column; gap: 14px;">
        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.03); padding: 14px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.06);">
          <div>
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Active Tables Occupied</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: #ffffff;">18 / 22 <span style="font-size:0.85rem; color: var(--sol-gold-bright); font-weight: 600;">(Rush Hour Peak)</span></div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 0.8rem; color: var(--sol-muted);">Avg Kitchen Prep Time</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: var(--sol-mint);">11m 40s</div>
          </div>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
          <div style="background: rgba(201,168,76,0.08); padding: 12px; border-radius: 10px; border: 1px solid rgba(201,168,76,0.3);">
            <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--sol-gold-bright); font-size:0.85rem;"><span>Table 04 (4 Guests)</span><span>KOT #108</span></div>
            <div style="font-size: 0.8rem; color: #cbd5e1; margin-top: 6px;">2x Truffle Pasta • 1x Margherita Pizza<br><span style="color:var(--sol-mint); font-size:0.75rem;">✔ Preparing in Kitchen (8m elapsed)</span></div>
          </div>
          <div style="background: rgba(76,111,255,0.08); padding: 12px; border-radius: 10px; border: 1px solid rgba(76,111,255,0.3);">
            <div style="display:flex; justify-content:space-between; font-weight:700; color:var(--sol-electric); font-size:0.85rem;"><span>Swiggy Delivery #8821</span><span>ONLINE</span></div>
            <div style="font-size: 0.8rem; color: #cbd5e1; margin-top: 6px;">1x Paneer Tikka • 2x Garlic Naan<br><span style="color:#ffffff; font-size:0.75rem;">⚡ Rider Arriving in 4 mins</span></div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="parallax-float-card float-card-1">
      <span style="font-size: 1.6rem;">📱</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Direct Table QR Ordering</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-gold-bright);">Zero Waiter Delay</div>
      </div>
    </div>
    <div class="parallax-float-card float-card-2">
      <span style="font-size: 1.6rem;">🍕</span>
      <div>
        <div style="font-size: 0.76rem; color: var(--sol-muted); font-weight: 500;">Recipe & Ingredient Tracking</div>
        <div style="font-size: 0.95rem; font-weight: 700; color: var(--sol-mint);">Automated Food Cost AI</div>
      </div>
    </div>
  </div>
</section>

<section class="sol-stats-bar">
  <div>
    <div class="stat-item-num">30%</div>
    <div class="stat-item-lbl">Faster Table Turnaround Rate</div>
  </div>
  <div>
    <div class="stat-item-num">0s</div>
    <div class="stat-item-lbl">Printer Lag (Instant Cloud KOT)</div>
  </div>
  <div>
    <div class="stat-item-num">-18%</div>
    <div class="stat-item-lbl">Reduction in Kitchen Wastage</div>
  </div>
  <div>
    <div class="stat-item-num">100%</div>
    <div class="stat-item-lbl">Offline Billing Continuous Support</div>
  </div>
</section>

<section class="sol-bento-section">
  <div class="sol-section-header">
    <span class="sol-section-tag">High Velocity POS</span>
    <h2 class="sol-section-title">Built for Busy Kitchens & Fast Dining Rooms</h2>
    <p class="sol-section-desc">Eliminate lost paper dockets, misheard orders, and cash counter queues with deep hardware and aggregator integration.</p>
  </div>
  
  <div class="bento-grid">
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">🖥️</div>
      <h3 class="bento-title">Smart Kitchen Display System (KDS) & Course Management</h3>
      <p class="bento-desc">Replace messy paper ticket printers with sleek touch-screen Kitchen Displays. Orders fired from the waiter terminal or table QR codes instantly appear categorized by appetizer, main course, and dessert with color-coded preparation timers.</p>
      <div class="bento-visual-box" style="display:flex; justify-content:space-between; color:#ffffff; flex-wrap: wrap; justify-content: center; text-align: center; max-width: 100%; word-break: break-word;">
        <span>🔥 Course 1: Fired (Appetizers)</span>
        <span style="color:var(--sol-mint);">✔ Course 2: Ready to Serve</span>
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">📦</div>
      <h3 class="bento-title">Recipe Costing & Inventory Deduction</h3>
      <p class="bento-desc">Every dish sold automatically deducts exact grams of cheese, flour, and spices from raw inventory, giving precise food cost reports.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🧀 Mozzarella: -120g | 🍕 Pizza Dough: -1 unit → Auto-Calculated Food Cost: 22.4%</span>
      </div>
    </div>
    
    <div class="bento-card">
      <div class="bento-icon-wrap">🛵</div>
      <h3 class="bento-title">Swiggy, Zomato & UberEats Direct Sync</h3>
      <p class="bento-desc">Receive online delivery orders directly into your single POS billing screen. Menu items, prices, and stock status sync automatically.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>🍔 Zomato Order #4819 Fired → KDS Terminal Synced (0.4s) | Stock Auto-Updated</span>
      </div>
    </div>
    
    <div class="bento-card col-span-2">
      <div class="bento-icon-wrap">📲</div>
      <h3 class="bento-title">Table QR Self-Ordering & Split Bill Payments</h3>
      <p class="bento-desc">Guests scan the table QR code to browse digital menus with high-res photos, customize orders, and pay directly via UPI, Apple Pay, or credit card—allowing your staff to focus entirely on exceptional hospitality.</p>
      <div class="bento-visual-box" style="display: flex; flex-wrap: wrap; justify-content: center; text-align: center; gap: 12px; line-height: 1.6;">
        <span>📲 Table 12: Split Bill $140 → Guest 1 paid $70 (UPI) | Guest 2 paid $70 (Apple Pay) ✔ Settled</span>
      </div>
    </div>
  </div>
</section>

<section class="sol-final-cta">
  <div class="sol-cta-card">
    <h2 style="font-size: clamp(2rem, 3.5vw, 2.8rem); font-weight: 800; color: #ffffff; margin-bottom: 16px;">Supercharge Your Restaurant Today</h2>
    <p style="color: var(--sol-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto 32px;">Deploy the exact POS hardware and software trusted by high-volume fine dining and quick-service brands across the country.</p>
    <a href="{{ route('vendor.request') }}" class="btn-sol-primary" style="padding: 16px 36px; font-size: 1.05rem;">Get Started Now →</a>
  </div>
</section>
@endsection
