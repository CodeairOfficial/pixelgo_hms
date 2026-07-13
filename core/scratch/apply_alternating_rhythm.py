import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. MAKE MODULES SECTION DARK & PREMIUM ──
print("Making modules section dark with glowing dark cards...")

# Let's replace the inline background-color for #modules HTML
content = content.replace(
    '<section class="programs-section" id="modules" style="background: var(--background); padding: 9rem 5rem !important;">',
    '<section class="programs-section" id="modules" style="background: #080b18 !important; padding: 9rem 5rem !important; border-top: 1px solid rgba(255,255,255,0.06); border-bottom: 1px solid rgba(255,255,255,0.06);">'
)

# Replace eyebrow and title inside #modules to look good on dark background
content = content.replace(
    '<div class="eyebrow tone-dark">Business Modules</div>',
    '<div class="eyebrow tone-light" style="color: var(--brand-light) !important;">Business Modules</div>'
)
content = content.replace(
    '<h2 class="programs-title" id="programsTitle" style="margin-bottom: 2rem;">Built for<br>every outlet</h2>',
    '<h2 class="programs-title" id="programsTitle" style="margin-bottom: 2rem; color: #ffffff !important;">Built for<br>every outlet</h2>'
)

# ── 2. MAKE FEATURE 2 (POS SYNC) A DARK NAVY SECTION ──
print("Making Feature 2 (POS Sync) a dark section...")

# Find the Feature 2 section tag and set style to dark navy background
# The HTML is: <!-- Feature 2: POS Sync -->\n    <section class="interactive-feature-section alt-bg">
content = content.replace(
    '<!-- Feature 2: POS Sync -->\n    <section class="interactive-feature-section alt-bg">',
    '<!-- Feature 2: POS Sync -->\n    <section class="interactive-feature-section alt-bg" style="background: #0c1020 !important; border-top: 1px solid rgba(255,255,255,0.06) !important; border-bottom: 1px solid rgba(255,255,255,0.06) !important;">'
)

# ── 3. ADD CSS STYLES FOR THE DARK RHYTHM OVERRIDES ──
print("Injecting CSS rules for dark modules & dark feature sections...")

dark_rhythm_css = """
      /* ── Dark Rhythm Overrides ── */
      /* Modules Dark Cards */
      #modules .module-card {
        background: rgba(255, 255, 255, 0.02) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
      }
      #modules .module-card:hover {
        border-color: rgba(76, 111, 255, 0.3) !important;
        background: rgba(255, 255, 255, 0.04) !important;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
      }
      #modules .mod-name {
        color: #ffffff !important;
      }
      #modules .mod-desc {
        color: rgba(255, 255, 255, 0.6) !important;
      }
      #modules .mod-feat {
        background: rgba(255, 255, 255, 0.04) !important;
        color: rgba(255, 255, 255, 0.8) !important;
        border: 1px solid rgba(255, 255, 255, 0.04) !important;
      }
      
      /* Feature 2 (Dark POS Sync) text adjustments */
      #modules + section + section.interactive-feature-section, /* Targets feature 2 if it's the second feature section */
      .interactive-feature-section[style*="#0c1020"] {
        color: #ffffff !important;
      }
      .interactive-feature-section[style*="#0c1020"] .eyebrow {
        color: var(--brand-light) !important;
      }
      .interactive-feature-section[style*="#0c1020"] h2 {
        color: #ffffff !important;
      }
      .interactive-feature-section[style*="#0c1020"] p {
        color: rgba(255, 255, 255, 0.65) !important;
      }
      .interactive-feature-section[style*="#0c1020"] .feature-point-text h4 {
        color: #ffffff !important;
      }
      .interactive-feature-section[style*="#0c1020"] .feature-point-text p {
        color: rgba(255, 255, 255, 0.55) !important;
      }
      .interactive-feature-section[style*="#0c1020"] .feature-point-icon {
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
      }
"""

content = content.replace('/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)\n       ========================================================================== */\n    @media (min-width: 1024px) {',
                          '/* ==========================================================================\n       TABLET & DESKTOP SCALE-UP OVERRIDES (1024px+)\n       ========================================================================== */\n    @media (min-width: 1024px) {' + dark_rhythm_css)

# Save the changes
print("Writing changes back to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Alternating visual rhythm applied!")
