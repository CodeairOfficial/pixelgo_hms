landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. ADD CSS RULES FOR MOBILE HEADING SIZE AND PADDING OVERRIDES ──
print("Adding mobile heading size and section padding overrides...")

mobile_heading_overrides_css = """
    /* ── MOBILE HEADING AND PADDING OVERRIDES ── */
    @media (max-width: 767px) {
      /* Force all major section titles and headers to 2.6rem */
      .hero-title,
      .dashboard-intro h2,
      .clip-mask-wrapper,
      .programs-title,
      .stats-title,
      .testimonials-title,
      .footer-cta-title,
      .problem-header h2,
      .feature-content h2,
      .mobile-content h2,
      .comparison-header h2 {
        font-size: 2.6rem !important;
        line-height: 1.05 !important;
      }

      /* Force exactly 20px left and right padding on all section wrappers and header inner containers */
      .dashboard-section,
      .problem-section,
      .programs-section,
      .interactive-feature-section,
      .mobile-section,
      .comparison-section,
      .testimonials-section,
      .footer-cta-band,
      .dashboard-intro,
      .problem-header,
      .feature-content,
      .mobile-content,
      .comparison-header {
        padding-left: 20px !important;
        padding-right: 20px !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        box-sizing: border-box !important;
        max-width: 100% !important;
      }
    }
"""

content = content.replace(
    '</style>',
    mobile_heading_overrides_css + '\n</style>'
)

# ── 2. SAVE CHANGES ──
print("Saving changes to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Mobile heading font size and section padding overrides applied successfully!")
