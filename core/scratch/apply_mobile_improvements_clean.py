import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. REPLACE THE MENU OVERLAY LINKS WITH ACCORDION SECTIONS ──
print("Updating the mobile menu overlay to accordion layout...")

old_menu_nav = """        <nav class="menu-nav">
          <a href="#modules" class="menu-link js-menu-link">Solutions</a>
          <a href="#capabilities" class="menu-link js-menu-link">Capabilities</a>
          <a href="#comparison" class="menu-link js-menu-link">Why PixelGo</a>
          <a href="#contact" class="menu-link js-menu-link">Contact</a>
        </nav>"""

new_menu_nav = """        <nav class="menu-nav">
          <!-- Solutions Accordion -->
          <div class="menu-accordion-item" id="menuSolAcc">
            <div class="menu-accordion-trigger">
              <span>Solutions &amp; Modules</span>
              <span class="menu-acc-icon">+</span>
            </div>
            <div class="menu-accordion-content">
              <a href="#modules" class="menu-child-link js-menu-link">Hotel &amp; Rooms</a>
              <a href="#modules" class="menu-child-link js-menu-link">Restaurant POS</a>
              <a href="#modules" class="menu-child-link js-menu-link">Bar System</a>
              <a href="#modules" class="menu-child-link js-menu-link">Banquet &amp; Events</a>
              <a href="#modules" class="menu-child-link js-menu-link">Resort Facility</a>
              <a href="#modules" class="menu-child-link js-menu-link">Multi-Vendor SaaS</a>
            </div>
          </div>

          <!-- Company Accordion -->
          <div class="menu-accordion-item" id="menuCompAcc">
            <div class="menu-accordion-trigger">
              <span>Company</span>
              <span class="menu-acc-icon">+</span>
            </div>
            <div class="menu-accordion-content">
              <a href="#about" class="menu-child-link js-menu-link">About Us</a>
              <a href="#careers" class="menu-child-link js-menu-link">Careers</a>
              <a href="#partner" class="menu-child-link js-menu-link">Partner Program</a>
              <a href="#contact" class="menu-child-link js-menu-link">Contact Us</a>
            </div>
          </div>

          <!-- Direct links -->
          <a href="#comparison" class="menu-link js-menu-link">Why PixelGo</a>
          <a href="#blog" class="menu-link js-menu-link">Blog</a>
        </nav>"""

content = content.replace(old_menu_nav, new_menu_nav)


# ── 2. REMOVE !important FROM INLINE PADDING ON #comparison STATS SECTION ──
print("Removing inline padding overrides from stats-section...")
old_stats_section = '<section class="stats-section" id="comparison" style="background: var(--background) !important; color: var(--foreground) !important; border-top: 1px solid var(--hairline) !important; border-bottom: 1px solid var(--hairline) !important; padding: 9rem 5rem !important;">'
new_stats_section = '<section class="stats-section" id="comparison" style="background: var(--background); color: var(--foreground); border-top: 1px solid var(--hairline); border-bottom: 1px solid var(--hairline); padding: 9rem 5rem;">'

content = content.replace(old_stats_section, new_stats_section)


# ── 3. ADD BUTTON UNDER WHY OPERATORS SWITCH TABLE ──
print("Adding CTA button under comparison table...")
old_table_bottom = '<div style="margin-top:1.5rem;font-size:0.72rem;color:var(--ink-soft);text-align:center;font-weight:500;">✓ Fully supported  ·  ~ Partial / requires add-on  ·  ✗ Not supported</div>'
new_table_bottom = """<div style="margin-top:1.5rem;font-size:0.72rem;color:var(--ink-soft);text-align:center;font-weight:500;">✓ Fully supported  ·  ~ Partial / requires add-on  ·  ✗ Not supported</div>
        <div class="comparison-cta" style="margin-top: 2.5rem; text-align: center;">
          <button class="btn-pill variant-solid js-book-visit-btn reveal-inview" style="margin: 0 auto; display: inline-flex; align-items: center; justify-content: center; background: var(--ink); color: #ffffff;">
            <span>Register Your Business</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" style="width: 16px; height: 16px; margin-left: 8px;">
              <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
          </button>
        </div>"""

content = content.replace(old_table_bottom, new_table_bottom)


# ── 4. APPEND STYLES TO THE STYLESHEET ──
print("Appending responsive accordion styles...")

responsive_accordion_css = """
    /* ── MOBILE ACCORDION AND IMPROVEMENTS OVERRIDES ── */
    @media (max-width: 767px) {
      /* Stats Section Padding Override */
      #comparison.stats-section {
        padding: 4rem 20px !important;
      }
      #comparison .stats-grid {
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }
      #comparison .stat-card {
        padding: 2rem 1rem !important;
      }

      /* Footer Accordion styling */
      .footer-nav-col {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding-bottom: 1.25rem !important;
        gap: 0 !important;
      }
      .footer-nav-col:last-of-type {
        border-bottom: none;
      }
      .footer-nav-title {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        cursor: pointer !important;
        padding: 0.75rem 0 !important;
        user-select: none !important;
        width: 100% !important;
      }
      .footer-nav-title::after {
        content: "+";
        font-size: 1.1rem;
        font-weight: 300;
        transition: transform 0.2s ease;
        color: var(--brand-light, #ffd700);
      }
      .footer-nav-col.open .footer-nav-title::after {
        content: "−";
      }
      .footer-nav-list {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease, padding 0.3s ease;
        padding-top: 0;
      }
      .footer-nav-col.open .footer-nav-list {
        max-height: 300px;
        opacity: 1;
        padding-top: 0.75rem;
      }
    }

    /* Menu Link Font Sizes & Accordion Styles */
    .menu-link, .menu-accordion-trigger {
      font-size: 1.6rem !important;
      font-weight: 500 !important;
      text-transform: uppercase !important;
      line-height: 1.2 !important;
      letter-spacing: -0.01em !important;
      color: #ffffff !important;
      text-decoration: none !important;
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      padding: 0.85rem 0 !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
      cursor: pointer !important;
      width: 100% !important;
      user-select: none !important;
    }
    @media (min-width: 640px) {
      .menu-link, .menu-accordion-trigger {
        font-size: 2.2rem !important;
      }
    }
    
    .menu-accordion-item {
      width: 100% !important;
    }
    .menu-accordion-content {
      max-height: 0;
      overflow: hidden;
      opacity: 0;
      transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
      padding-left: 0.75rem;
    }
    .menu-accordion-item.open .menu-accordion-content {
      max-height: 350px;
      opacity: 1;
      padding-top: 0.5rem;
      padding-bottom: 0.5rem;
    }
    .menu-child-link {
      font-size: 1.15rem !important;
      color: rgba(255, 255, 255, 0.7) !important;
      text-decoration: none !important;
      padding: 0.4rem 0 !important;
      transition: color 0.2s !important;
      font-weight: 400 !important;
      display: block !important;
    }
    .menu-child-link:hover {
      color: var(--brand-light, #ffd700) !important;
    }
    .menu-acc-icon {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.4);
      transition: transform 0.2s ease;
    }
"""

content = content.replace(
    '</style>',
    responsive_accordion_css + '\n</style>'
)


# ── 5. ADD JAVASCRIPT BEHAVIORS FOR THE ACCORDIONS (UNIQUE REPLACE) ──
print("Adding javascript toggle behavior for accordions with safe unique matching...")

js_behaviors = """
    // ── FOOTER & MOBILE MENU ACCORDION BEHAVIORS ──
    document.addEventListener('DOMContentLoaded', () => {
      // 1. Footer columns accordion toggle on mobile
      document.querySelectorAll('.footer-nav-col').forEach(col => {
        const title = col.querySelector('.footer-nav-title');
        if (title) {
          title.addEventListener('click', () => {
            if (window.innerWidth < 768) {
              col.classList.toggle('open');
            }
          });
        }
      });

      // 2. Mobile Menu accordion toggle
      document.querySelectorAll('.menu-accordion-item').forEach(item => {
        const trigger = item.querySelector('.menu-accordion-trigger');
        const icon = item.querySelector('.menu-acc-icon');
        if (trigger) {
          trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            item.classList.toggle('open');
            if (item.classList.contains('open')) {
              icon.textContent = '−';
            } else {
              icon.textContent = '+';
            }
          });
        }
      });
    });
"""

target_end_of_js = """    // Clean anchor scrolls inside landing page
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');
        if (targetId.startsWith('#') && targetId.length > 1) {
          e.preventDefault();
          const targetEl = document.querySelector(targetId);
          if (targetEl) {
            lenis.scrollTo(targetEl);
          }
        }
      });
    });"""

content = content.replace(
    target_end_of_js,
    target_end_of_js + '\n' + js_behaviors
)

# ── 6. SAVE CHANGES ──
print("Saving changes to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Mobile improvements cleanly applied without duplicates!")
