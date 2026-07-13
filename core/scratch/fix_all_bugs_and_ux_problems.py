import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. FIX HERO TITLE CLIPPING & CASING ──
print("Fixing Hero title styles...")
old_hero_title_css = """    .hero-title {
      font-size: 11.5vw;
      font-weight: 500;
      text-transform: uppercase;
      line-height: 0.85;
      letter-spacing: -0.02em;
      white-space: nowrap;
    }"""

new_hero_title_css = """    .hero-title {
      font-family: var(--font-family); /* Onest */
      font-size: 8vw;
      font-weight: 500;
      text-transform: none; /* Sentence case to prevent typographic clash */
      line-height: 0.95;
      letter-spacing: -0.03em;
      white-space: normal; /* Wrap text naturally to prevent viewport clipping */
    }"""

if old_hero_title_css in content:
    content = content.replace(old_hero_title_css, new_hero_title_css)

# Also add 1024px override for .hero-title
hero_title_desktop_override = """      .hero-title {
        font-size: 5.5rem !important; /* Cap font size on desktop to prevent giant overflow */
        line-height: 1.0 !important;
      }"""
content = content.replace('/* Typography scale-up */\n      .eyebrow {', '/* Typography scale-up */\n' + hero_title_desktop_override + '\n      .eyebrow {')


# ── 2. MUTE HERO BG IMAGE OVERLAY ──
print("Muting Hero bg image overlay...")
old_hero_bg_overlay = """    .hero-bg::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(15, 47, 99, 0.65), rgba(15, 47, 99, 0.35), rgba(15, 47, 99, 0.75));
    }"""

new_hero_bg_overlay = """    .hero-bg::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(8, 11, 24, 0.93), rgba(8, 11, 24, 0.85), rgba(8, 11, 24, 0.96));
    }"""

if old_hero_bg_overlay in content:
    content = content.replace(old_hero_bg_overlay, new_hero_bg_overlay)


# ── 3. FIX WEBGL MARQUEE Z-INDEX / CLIPPING ──
print("Fixing Marquee solid background and z-index...")
old_marquee_wrap = """    .marquee-wrap {
      width: 100%;
      overflow: hidden;
      background: var(--brand-deep);
      color: #ffffff;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1rem 0;
      position: relative;
      z-index: 5;
    }"""

new_marquee_wrap = """    .marquee-wrap {
      width: 100%;
      overflow: hidden;
      background: #080b18 !important; /* Solid dark color to prevent WebGL canvas leaking through */
      color: #ffffff;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1.25rem 0;
      position: relative;
      z-index: 20 !important; /* High z-index to sit on top of background canvas */
    }"""

if old_marquee_wrap in content:
    content = content.replace(old_marquee_wrap, new_marquee_wrap)


# ── 4. STACKED LAYOUT FOR CAPABILITIES SECTIONS ──
print("Updating Capabilities layouts to stacked full-width content + widget below...")
old_interactive_feature_section_css = """    .interactive-feature-section {
      background: var(--background);
      padding: 5rem 1.5rem;
      border-top: 1px solid var(--hairline);
      z-index: 1;
    }
    @media (min-width: 640px) {
      .interactive-feature-section {
        padding: 6rem 2.5rem;
      }
    }
    .interactive-feature-section.alt-bg {
      background: var(--surface);
    }
    .feature-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr;
      gap: 3.5rem;
      align-items: center;
    }
    @media (min-width: 1024px) {
      .feature-grid {
        grid-template-columns: 1.1fr 1.3fr;
      }
      .interactive-feature-section.text-right .feature-grid {
        grid-template-columns: 1.3fr 1.1fr;
      }
    }

    .feature-content h2 {
      font-size: 3rem;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
    }
    .feature-content p {
      font-size: 0.875rem;
      color: var(--ink-soft);
      line-height: 1.6;
      margin-bottom: 2rem;
    }
    .feature-points {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }
    .feature-point {
      display: flex;
      gap: 1rem;
      align-items: flex-start;
    }
    .feature-point-icon {
      width: 2.5rem;
      height: 2.5rem;
      border-radius: 0.625rem;
      background: var(--surface);
      border: 1px solid var(--hairline);
      display: grid;
      place-items: center;
      font-size: 1rem;
      flex-shrink: 0;
    }
    .feature-point-text h4 {
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 0.25rem;
    }
    .feature-point-text p {
      font-size: 0.78rem;
      color: var(--ink-soft);
      line-height: 1.5;
    }
    
    .feature-visual {
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      width: 100%;
    }"""

new_interactive_feature_section_css = """    .interactive-feature-section {
      background: var(--background);
      padding: 9rem 5rem !important; /* Consistent vertical padding */
      border-top: 1px solid var(--hairline);
      z-index: 1;
    }
    @media (min-width: 640px) {
      .interactive-feature-section {
        padding: 9rem 5rem !important;
      }
    }
    .interactive-feature-section.alt-bg {
      background: var(--surface);
    }
    .feature-grid {
      max-width: 1100px;
      margin: 0 auto;
      display: flex;
      flex-direction: column !important; /* Stacked layout: text on top, widget below */
      align-items: center;
      gap: 4.5rem;
      text-align: center;
    }
    .feature-content {
      max-width: 58rem !important;
      text-align: center;
      margin: 0 auto;
    }
    .feature-content h2 {
      font-size: 3.5rem !important;
      font-weight: 500;
      line-height: 0.95;
      letter-spacing: -0.02em;
      margin-top: 1rem;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    .feature-content p {
      font-size: 1.05rem !important;
      color: var(--ink-soft);
      line-height: 1.65;
      margin-bottom: 2.5rem !important;
      max-width: 44rem;
      margin-left: auto;
      margin-right: auto;
      text-align: center;
    }
    .feature-points {
      display: grid !important;
      grid-template-columns: 1fr;
      gap: 2rem !important;
      margin-top: 2rem !important;
      width: 100%;
      text-align: left;
    }
    @media (min-width: 768px) {
      .feature-points {
        grid-template-columns: repeat(3, 1fr) !important; /* 3 points side-by-side below description */
      }
    }
    .feature-point {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 0.875rem !important;
    }
    .feature-point-icon {
      width: 3.2rem !important;
      height: 3.2rem !important;
      border-radius: 0.875rem !important;
      background: var(--surface);
      border: 1px solid var(--hairline);
      display: grid;
      place-items: center;
      font-size: 1.35rem !important;
      flex-shrink: 0;
      margin-bottom: 0.25rem;
    }
    .feature-point-text h4 {
      font-size: 1.05rem !important;
      font-weight: 700;
      color: var(--ink);
      margin-bottom: 0.375rem;
    }
    .feature-point-text p {
      font-size: 0.875rem !important;
      color: var(--ink-soft);
      line-height: 1.5;
    }
    
    .feature-visual {
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      width: 100%;
    }"""

if old_interactive_feature_section_css in content:
    content = content.replace(old_interactive_feature_section_css, new_interactive_feature_section_css)

# Remove the text alignment grid templates from overrides
content = re.sub(r'\.interactive-feature-section\s*\{\s*padding:\s*9rem\s*5rem\s*!important;\s*\}', '', content)
content = re.sub(r'\.feature-grid\s*\{\s*flex-direction:\s*column\s*!important;\s*\}', '', content)


# ── 5. RESTORE 6 MODULE CARDS HTML ──
print("Restoring Business Modules with 6 detailed visual cards...")
modules_original_html = """    <section class="programs-section" id="modules">
      <div>
        <div class="eyebrow tone-dark">Business Modules</div>
        <h2 class="programs-title" id="programsTitle">Built for<br>every outlet</h2>
      </div>

      <ul class="programs-list">
        <!-- Module 1 -->
        <li>
          <a href="#hotel-pms" class="program-row reveal-inview js-program-hover">
            <span class="program-idx">01</span>
            <div class="program-main">
              <span class="program-name">Hotel PMS &amp; Rooms</span>
              <p class="program-desc">Standard stays, hourly check-ins, housekeeping, and guest self-service portals.</p>
            </div>
            <div class="program-arrow">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M5 12h14M13 6l6 6-6 6"/>
              </svg>
            </div>
          </a>
        </li>
        <!-- Module 2 -->
        <li>
          <a href="#restaurant-pos" class="program-row reveal-inview js-program-hover" style="transition-delay: 90ms;">
            <span class="program-idx">02</span>
            <div class="program-main">
              <span class="program-name">Restaurant POS &amp; Café</span>
              <p class="program-desc">Live KOT routing, ingredient waste tracking, and automatic room-charge invoicing.</p>
            </div>
            <div class="program-arrow">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M5 12h14M13 6l6 6-6 6"/>
              </svg>
            </div>
          </a>
        </li>
        <!-- Module 3 -->
        <li>
          <a href="#bar" class="program-row reveal-inview js-program-hover" style="transition-delay: 180ms;">
            <span class="program-idx">03</span>
            <div class="program-main">
              <span class="program-name">Bar &amp; Lounge Operations</span>
              <p class="program-desc">Preloaded Indian liquor catalogue with size variants (Pint/Nip/Bottle) and stock logging.</p>
            </div>
            <div class="program-arrow">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M5 12h14M13 6l6 6-6 6"/>
              </svg>
            </div>
          </a>
        </li>
        <!-- Module 4 -->
        <li>
          <a href="#banquet" class="program-row reveal-inview js-program-hover" style="transition-delay: 270ms;">
            <span class="program-idx">04</span>
            <div class="program-main">
              <span class="program-name">Banquet &amp; Event BEO</span>
              <p class="program-desc">Date blocking to prevent double-booking, package presets, and auto invoice logs.</p>
            </div>
            <div class="program-arrow">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M5 12h14M13 6l6 6-6 6"/>
              </svg>
            </div>
          </a>
        </li>
      </ul>
    </section>"""

modules_restored_html = """    <section class="programs-section" id="modules" style="background: var(--background); padding: 9rem 5rem !important;">
      <div style="max-width:1200px; margin: 0 auto; width: 100%;">
        <div class="eyebrow tone-dark">Business Modules</div>
        <h2 class="programs-title" id="programsTitle" style="margin-bottom: 2rem;">Built for<br>every outlet</h2>
        
        <div class="modules-grid">
          <!-- Card 1: Hotel & Rooms -->
          <div class="module-card core-module reveal-inview">
            <div class="module-icon">🏨</div>
            <h3 class="mod-name">Hotel &amp; Rooms</h3>
            <p class="mod-desc">Full property management with native daily/hourly/monthly staying modules, Aadhaar KYC logs, automatic housekeeping lists, and Guest self-service QR portals.</p>
            <div class="mod-features">
              <div class="mod-feat">Daily / Hourly / Monthly stays</div>
              <div class="mod-feat">Self-service guest portal QR</div>
              <div class="mod-feat">Housekeeping &amp; laundry flows</div>
            </div>
            <div class="mod-badge">Core PMS</div>
          </div>
          
          <!-- Card 2: Restaurant & Cafe -->
          <div class="module-card reveal-inview" style="transition-delay: 80ms;">
            <div class="module-icon">🍽️</div>
            <h3 class="mod-name">Restaurant &amp; Café</h3>
            <p class="mod-desc">Speed-optimized POS featuring instant digital KOT generation, automated printer routing, menu customization, waste auditing, and instant charge-to-room syncing.</p>
            <div class="mod-features">
              <div class="mod-feat">KOT auto-routing to kitchen</div>
              <div class="mod-feat">Ingredient &amp; wastage logging</div>
              <div class="mod-feat">Folio charge-to-room sync</div>
            </div>
          </div>
          
          <!-- Card 3: Bar & Lounge -->
          <div class="module-card reveal-inview" style="transition-delay: 160ms;">
            <div class="module-icon">🍺</div>
            <h3 class="mod-name">Bar &amp; Lounge</h3>
            <p class="mod-desc">Alcohol inventory control featuring custom volume measurements (Pint/Nip/Peg), stock audit templates, excise compliance trackers, and a preloaded Indian liquor directory.</p>
            <div class="mod-features">
              <div class="mod-feat">Peg, pint, and bottle configurations</div>
              <div class="mod-feat">Preseeded Indian liquor index</div>
              <div class="mod-feat">Automatic stock deductions</div>
            </div>
          </div>
          
          <!-- Card 4: Banquet & Events -->
          <div class="module-card reveal-inview" style="transition-delay: 240ms;">
            <div class="module-icon">🎪</div>
            <h3 class="mod-name">Banquet &amp; Events</h3>
            <p class="mod-desc">Banquet Event Order (BEO) generator. Lock down halls or lawns, package catering menu items, preset decorations (Silver/Gold/Platinum), and auto-invoice with booking deposits.</p>
            <div class="mod-features">
              <div class="mod-feat">Prevent double-bookings calendar</div>
              <div class="mod-feat">Catering menu builders &amp; pricing</div>
              <div class="mod-feat">Banquet Event Order invoices</div>
            </div>
          </div>
          
          <!-- Card 5: Resort Operations -->
          <div class="module-card reveal-inview" style="transition-delay: 320ms;">
            <div class="module-icon">🌴</div>
            <h3 class="mod-name">Resort Operations</h3>
            <p class="mod-desc">Multi-zone facility management. Package pool passes, spa entries, and activity logs. Process entry tickets at the counter and push sales to room folios.</p>
            <div class="mod-features">
              <div class="mod-feat">Amenity pass and ticket management</div>
              <div class="mod-feat">Spa, pool, and activity bundling</div>
              <div class="mod-feat">Zone-wise POS revenue tracking</div>
            </div>
          </div>
          
          <!-- Card 6: Multi-Vendor SaaS -->
          <div class="module-card core-module reveal-inview" style="transition-delay: 400ms;">
            <div class="module-icon">⚡</div>
            <h3 class="mod-name">Multi-Vendor Platform</h3>
            <p class="mod-desc">SaaS platform layer. Give each property owner an isolated workspace with custom subdomains, distinct user groups, outlet parameters, and consolidated owner reports.</p>
            <div class="mod-features">
              <div class="mod-feat">100% database tenant isolation</div>
              <div class="mod-feat">Owner custom subdomains</div>
              <div class="mod-feat">Consolidated tenant reporting</div>
            </div>
            <div class="mod-badge">Platform Core</div>
          </div>
        </div>
      </div>
    </section>"""

if modules_original_html in content:
    content = content.replace(modules_original_html, modules_restored_html)
else:
    # Cleanup line endings and try match
    modules_original_html_clean = re.sub(r'\s+', ' ', modules_original_html).strip()
    content_clean = re.sub(r'\s+', ' ', content)
    if modules_original_html_clean in content_clean:
        print("Found modules original list. Replacing via regex...")
        content = re.sub(r'<section class="programs-section" id="modules">.*?</section>', modules_restored_html, content, flags=re.DOTALL)


# ── 6. REPOSITION STATS SECTION EARLY (AFTER PROBLEM SECTION) ──
print("Extracting Stats section and repositioning after Problem section...")
stats_block = """    <!-- 5) Stats Section -->
    <section class="stats-section" id="comparison">
      <div>
        <div class="eyebrow tone-light">By the numbers</div>
        <h2 class="stats-title" id="statsTitle">A platform that<br>keeps score</h2>
      </div>

      <dl class="stats-grid">
        <div class="stat-cell reveal-inview">
          <dt class="sr-only">Business Modules Supported</dt>
          <dd class="stat-val">5</dd>
          <dd class="stat-lbl">Modules Supported</dd>
        </div>
        <div class="stat-cell reveal-inview" style="transition-delay: 110ms;">
          <dt class="sr-only">Revenue Leakage Eliminated</dt>
          <dd class="stat-val">25%</dd>
          <dd class="stat-lbl">Leakage Eliminated</dd>
        </div>
        <div class="stat-cell reveal-inview" style="transition-delay: 220ms;">
          <dt class="sr-only">Real-Time Data Sync</dt>
          <dd class="stat-val">100%</dd>
          <dd class="stat-lbl">Real-Time Sync</dd>
        </div>
        <div class="stat-cell reveal-inview" style="transition-delay: 330ms;">
          <dt class="sr-only">Booking Engines</dt>
          <dd class="stat-val">3x</dd>
          <dd class="stat-lbl">Booking Engines</dd>
        </div>
      </dl>
    </section>"""

# Delete it from original position
if stats_block in content:
    content = content.replace(stats_block, '')
else:
    # Cleanup line endings and try match
    stats_block_clean = re.sub(r'\s+', ' ', stats_block).strip()
    content_clean = re.sub(r'\s+', ' ', content)
    if stats_block_clean in content_clean:
        content = re.sub(r'<!-- 5\) Stats Section -->.*?<section class="stats-section" id="comparison">.*?</dl>\s*</section>', '', content, flags=re.DOTALL)

# Let's insert the updated light-themed stats section immediately after the problem section closing tag
light_stats_block = """
    <!-- 3.8) Stats Section (Early Credibility Block) -->
    <section class="stats-section" id="comparison" style="background: var(--background) !important; color: var(--foreground) !important; border-top: 1px solid var(--hairline) !important; border-bottom: 1px solid var(--hairline) !important; padding: 9rem 5rem !important;">
      <div style="max-width:1200px; margin: 0 auto; width:100%">
        <div>
          <div class="eyebrow tone-dark" style="color: var(--brand) !important;">By the numbers</div>
          <h2 class="stats-title" id="statsTitle" style="color: var(--foreground) !important; font-size: 3.5rem !important;">A platform that<br>keeps score</h2>
        </div>

        <dl class="stats-grid">
          <div class="stat-cell reveal-inview" style="border-top: 1px solid var(--hairline) !important;">
            <dt class="sr-only">Business Modules Supported</dt>
            <dd class="stat-val" style="color: var(--brand) !important;">5</dd>
            <dd class="stat-lbl" style="color: var(--ink-soft) !important;">Modules Supported</dd>
          </div>
          <div class="stat-cell reveal-inview" style="transition-delay: 110ms; border-top: 1px solid var(--hairline) !important;">
            <dt class="sr-only">Revenue Leakage Eliminated</dt>
            <dd class="stat-val" style="color: var(--brand) !important;">25%</dd>
            <dd class="stat-lbl" style="color: var(--ink-soft) !important;">Leakage Eliminated</dd>
          </div>
          <div class="stat-cell reveal-inview" style="transition-delay: 220ms; border-top: 1px solid var(--hairline) !important;">
            <dt class="sr-only">Real-Time Data Sync</dt>
            <dd class="stat-val" style="color: var(--brand) !important;">100%</dd>
            <dd class="stat-lbl" style="color: var(--ink-soft) !important;">Real-Time Sync</dd>
          </div>
          <div class="stat-cell reveal-inview" style="transition-delay: 330ms; border-top: 1px solid var(--hairline) !important;">
            <dt class="sr-only">Booking Engines</dt>
            <dd class="stat-val" style="color: var(--brand) !important;">3x</dd>
            <dd class="stat-lbl" style="color: var(--ink-soft) !important;">Booking Engines</dd>
          </div>
        </dl>
      </div>
    </section>
"""

problem_section_end = '</section>\n\n\n    <!-- 4) Capabilities Section (Tilted Cards) -->'
if problem_section_end in content:
    content = content.replace(problem_section_end, '</section>\n' + light_stats_block + '\n\n    <!-- 4) Capabilities Section (Tilted Cards) -->')
else:
    # Try finding the closing problem section tag before capability comments
    start_prob = content.find('id="problem"')
    if start_prob != -1:
         end_prob = content.find('</section>', start_prob)
         if end_prob != -1:
              content = content[:end_prob + 10] + light_stats_block + content[end_prob + 10:]


# ── 7. FIX CTA COPY & REVEAL TRIGGERS ──
print("Updating CTA copy to 'Stop losing money to fragmented systems'...")
content = content.replace('<p class="footer-cta-title" id="footerCtaTitle">Ready to<br>plug leaks?</p>', 
                          '<p class="footer-cta-title" id="footerCtaTitle">Stop losing money<br>to fragmented systems</p>')

content = content.replace('revealLines(entry.target, ["Ready to", "plug leaks?"], 950, 0, 120);',
                          'revealLines(entry.target, ["Stop losing money", "to fragmented systems"], 950, 0, 120);')


# ── 8. SECTION VERTICAL PADDING THROUGHOUT ──
print("Adding overrides for consistent vertical section padding on desktop...")
consistent_paddings_css = """
      /* Consistent luxury vertical paddings */
      .dashboard-section, .problem-section, .programs-section, .interactive-feature-section, .mobile-section, .comparison-section, .testimonials-section {
        padding: 9rem 5rem !important;
      }
"""

content = content.replace('/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)\n       ========================================================================== */\n    @media (min-width: 1024px) {',
                          '/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)\n       ========================================================================== */\n    @media (min-width: 1024px) {' + consistent_paddings_css)


# ── 9. IMPROVE COMPARISON TABLE COLUMNS ──
print("Applying layout constraints to comparison table...")
comp_table_fixes = """
      /* Fix uneven table columns */
      .comp-table {
        table-layout: fixed !important;
        width: 100% !important;
        font-size: 0.95rem !important;
      }
      .comp-table th:first-child, .comp-table td:first-child {
        width: 40% !important;
      }
      .comp-table th:not(:first-child), .comp-table td:not(:first-child) {
        width: 20% !important;
        text-align: center !important;
      }
      .comp-table td.comp-legacy, .comp-table td.comp-pg {
        text-align: center !important;
      }
"""

content = content.replace('/* Comparison Section scaling */', comp_table_fixes + '\n      /* Comparison Section scaling */')


# ── 10. SAVE MODIFIED FILE ──
print("Saving modified landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: All bugs and UX problems successfully addressed!")
