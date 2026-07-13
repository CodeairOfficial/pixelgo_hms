import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. REPLACE THE :root VARIABLES BLOCK ──
print("Updating CSS variables to Baseline light/navy editorial theme...")

old_root = """    :root {
      --background: #080b18;   /* Deep space dark */
      --foreground: #ffffff;
      --brand: #4c6fff;       /* Electric blue */
      --brand-deep: #0d1226;  /* Deep navy/blue card bg */
      --brand-light: #00d4a8; /* Mint green accent */
      --accent-gold: #c9a84c;  /* Editorial Gold */
      --gold-bright: #ffd700;  /* Bright Gold */
      --surface: #0f132a;     /* Muted section background */
      --surface-card: rgba(255, 255, 255, 0.03);
      --ink: #ffffff;
      --ink-soft: #8b92b0;    /* Muted grey */
      --ghost: rgba(255, 255, 255, 0.06);
      --hairline: rgba(255, 255, 255, 0.08);
      --on-brand: #ffffff;
      
      /* radii */
      --radius-card: 1.25rem;
      --radius-card-lg: 2rem;
      --radius-pill: 62.5rem;
    }"""

new_root = """    :root {
      --background: #ffffff;
      --foreground: #0a0a0a;
      --brand: #2563c9;       /* primary royal blue */
      --brand-deep: #0f2f63;  /* deep navy — hero/stats/footer base */
      --brand-light: #5790e6; /* light blue accent / focus ring */
      --accent-teal: #0b6e97; /* blue court caption tint */
      --accent-gold: #c9a84c;  /* Editorial Gold */
      --gold-bright: #ffd700;  /* Bright Gold */
      --surface: #f4f4f4;     /* off-white section bg */
      --surface-card: #ffffff;
      --ink: #0a0a0a;         /* near-black headings */
      --ink-soft: #717784;    /* muted body */
      --ghost: #d7dae1;       /* oversized ghost text */
      --hairline: #e6e8ec;    /* subtle borders */
      --on-brand: #ffffff;    /* text on navy */
      
      /* radii */
      --radius-card: 1.5rem;
      --radius-card-lg: 2rem;
      --radius-pill: 62.5rem;
    }"""

content = content.replace(old_root, new_root)


# ── 2. SECTION PADDINGS AND BACKGROUND OVERRIDES ──
print("Configuring section styles for alternating light/navy rhythm...")

# Stats section should be deep navy with white text
old_stats = """    .stats-section {
      background: var(--background);
      padding: 5rem 1.5rem;
      z-index: 1;
    }"""
new_stats = """    .stats-section {
      background: var(--brand-deep);
      color: #ffffff;
      padding: 5rem 1.5rem;
      z-index: 1;
      border-radius: var(--radius-card-lg);
    }"""
content = content.replace(old_stats, new_stats)

# Modules section should be off-white with dark text
old_modules = """    .modules-section {
      background: var(--brand-deep);
      padding: 6rem 1.5rem;
      display: flex;
      flex-direction: column;
      z-index: 1;
      border-radius: var(--radius-card-lg);
    }"""
new_modules = """    .modules-section {
      background: var(--surface);
      color: var(--ink);
      padding: 6rem 1.5rem;
      display: flex;
      flex-direction: column;
      z-index: 1;
      border-radius: var(--radius-card-lg);
    }"""
content = content.replace(old_modules, new_modules)


# ── 3. CARD AND LIST DETAILS STYLES ──
print("Updating card and rows styles for light mode...")

# Module rows
old_module_row_hover = "background: rgba(255, 255, 255, 0.02);"
new_module_row_hover = "background: var(--surface-card); box-shadow: 0 4px 12px rgba(0,0,0,0.02);"
content = content.replace(old_module_row_hover, new_module_row_hover)

old_module_idx = """    .module-idx {
      width: 2.5rem;
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--brand-light);
    }"""
new_module_idx = """    .module-idx {
      width: 2.5rem;
      font-size: 0.875rem;
      font-weight: 600;
      color: var(--brand);
    }"""
content = content.replace(old_module_idx, new_module_idx)

old_module_arrow = """    .module-arrow {
      width: 2.75rem;
      height: 2.75rem;
      border-radius: var(--radius-pill);
      border: 1px solid var(--hairline);
      display: grid;
      place-items: center;
      flex-shrink: 0;
      color: #ffffff;
      background: rgba(255, 255, 255, 0.03);
    }"""
new_module_arrow = """    .module-arrow {
      width: 2.75rem;
      height: 2.75rem;
      border-radius: var(--radius-pill);
      border: 1px solid var(--hairline);
      display: grid;
      place-items: center;
      flex-shrink: 0;
      color: var(--ink);
      background: var(--surface-card);
      box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }"""
content = content.replace(old_module_arrow, new_module_arrow)

# Pain cards
old_pain_card = """    .pain-card {
      width: 100%;
      background: var(--brand-deep);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      display: flex;
      gap: 1.25rem;
      box-shadow: 0 20px 45px rgba(0,0,0,0.3);
      transition: transform 0.3s ease;
    }"""
new_pain_card = """    .pain-card {
      width: 100%;
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      display: flex;
      gap: 1.25rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
      transition: transform 0.3s ease;
    }"""
content = content.replace(old_pain_card, new_pain_card)

old_pain_icon = """    .pain-icon {
      font-size: 2rem;
      padding: 0.5rem;
      background: rgba(255, 255, 255, 0.03);
      border-radius: 0.75rem;
      height: fit-content;
    }"""
new_pain_icon = """    .pain-icon {
      font-size: 2rem;
      padding: 0.5rem;
      background: var(--surface-card);
      border-radius: 0.75rem;
      height: fit-content;
      box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    }"""
content = content.replace(old_pain_icon, new_pain_icon)

old_pain_body_h4 = """    .pain-body h4 {
      font-size: 1.125rem;
      font-weight: 600;
      color: #ffffff;
      margin-bottom: 0.5rem;
    }"""
new_pain_body_h4 = """    .pain-body h4 {
      font-size: 1.125rem;
      font-weight: 600;
      color: var(--ink);
      margin-bottom: 0.5rem;
    }"""
content = content.replace(old_pain_body_h4, new_pain_body_h4)


# ── 4. FEATURE VISUAL MODULES AND SYNCS ──
print("Redesigning visual widgets for light mode...")

old_booking_vis = """    .booking-engine-vis {
      width: 100%;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      box-shadow: 0 20px 45px rgba(0,0,0,0.3);
      display: flex;
      flex-direction: column;
    }"""
new_booking_vis = """    .booking-engine-vis {
      width: 100%;
      background: var(--surface-card);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
      display: flex;
      flex-direction: column;
    }"""
content = content.replace(old_booking_vis, new_booking_vis)

old_pos_sync_vis = """    .pos-sync-vis {
      width: 100%;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      box-shadow: 0 20px 45px rgba(0,0,0,0.3);
      display: flex;
      flex-direction: column;
      position: relative;
    }"""
new_pos_sync_vis = """    .pos-sync-vis {
      width: 100%;
      background: var(--surface-card);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
      display: flex;
      flex-direction: column;
      position: relative;
    }"""
content = content.replace(old_pos_sync_vis, new_pos_sync_vis)

old_vendor_vis = """    .vendor-vis {
      width: 100%;
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      box-shadow: 0 20px 45px rgba(0,0,0,0.3);
      display: flex;
      flex-direction: column;
    }"""
new_vendor_vis = """    .vendor-vis {
      width: 100%;
      background: var(--surface-card);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
      display: flex;
      flex-direction: column;
    }"""
content = content.replace(old_vendor_vis, new_vendor_vis)

# Sync receipt background
content = content.replace(
    'background: rgba(255, 255, 255, 0.03);\n      border: 1px solid var(--hairline);\n      border-radius: 0.75rem;',
    'background: var(--surface);\n      border: 1px solid var(--hairline);\n      border-radius: 0.75rem;'
)


# ── 5. TESTIMONIALS AND BLOG CARDS ──
print("Updating testimonials and blog cards styles...")

old_test_card = """    .testimonial-card {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 2.25rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
      box-shadow: 0 20px 45px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }"""
new_test_card = """    .testimonial-card {
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 2.25rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
      box-shadow: 0 10px 30px rgba(0,0,0,0.02);
      transition: transform 0.3s ease;
    }"""
content = content.replace(old_test_card, new_test_card)

# Testimonial quote icon
content = content.replace(
    '.testimonial-quote {\n      font-size: 3rem;\n      line-height: 1;\n      font-family: Georgia, serif;\n      color: var(--brand-light);',
    '.testimonial-quote {\n      font-size: 3rem;\n      line-height: 1;\n      font-family: Georgia, serif;\n      color: var(--brand);'
)

# Blog cards
old_blog_card = """    .blog-card {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      overflow: hidden;
      box-shadow: 0 20px 45px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }"""
new_blog_card = """    .blog-card {
      background: var(--surface-card);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.02);
      transition: transform 0.3s ease;
    }"""
content = content.replace(old_blog_card, new_blog_card)


# ── 6. COMPARISON TABLE STYLING ──
print("Refining legacy vs pixelgo comparison table colors...")

old_comp_table = """    .comp-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 0.9375rem;
    }"""
new_comp_table = """    .comp-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 0.9375rem;
      color: var(--ink);
    }"""
content = content.replace(old_comp_table, new_comp_table)


# ── 7. CONTACT MODAL FIELD LABELS AND INPUTS ──
print("Theming contact form fields for light mode...")

old_form_input = """    .form-input {
      width: 100%;
      border-radius: 0.75rem;
      border: 1px solid var(--hairline);
      background: rgba(255, 255, 255, 0.03);
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      color: #ffffff;
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
    }"""
new_form_input = """    .form-input {
      width: 100%;
      border-radius: 0.75rem;
      border: 1px solid var(--hairline);
      background: var(--surface);
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      color: var(--ink);
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
    }"""
content = content.replace(old_form_input, new_form_input)

old_form_label = """    .form-label {
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.18em;
      color: var(--ink-soft);
    }"""
new_form_label = """    .form-label {
      font-size: 0.75rem;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.18em;
      color: var(--ink-soft);
    }"""
content = content.replace(old_form_label, new_form_label)


# ── 8. EYEBROW AND TAG TONES IN THE HTML ──
print("Adjusting eyebrow light/dark class tags...")

# Replace eyebrows in specific sections to match light backgrounds
content = content.replace('<div class="eyebrow tone-light">Business Modules</div>', '<div class="eyebrow tone-dark">Business Modules</div>')
content = content.replace('<div class="eyebrow tone-light">The Problem We Solve</div>', '<div class="eyebrow tone-dark">The Problem We Solve</div>')
content = content.replace('<span class="eyebrow tone-light">Core Differentiator</span>', '<span class="eyebrow tone-dark">Core Differentiator</span>')
content = content.replace('<span class="eyebrow tone-light">Zero Revenue Leakage</span>', '<span class="eyebrow tone-dark">Zero Revenue Leakage</span>')
content = content.replace('<span class="eyebrow tone-light">Platform Architecture</span>', '<span class="eyebrow tone-dark">Platform Architecture</span>')
content = content.replace('<span class="eyebrow tone-light">Why Operators Switch</span>', '<span class="eyebrow tone-dark">Why Operators Switch</span>')
content = content.replace('<span class="eyebrow tone-light">Mobile Command Center</span>', '<span class="eyebrow tone-dark">Mobile Command Center</span>')
content = content.replace('<span class="eyebrow tone-light">What Operators Say</span>', '<span class="eyebrow tone-dark">What Operators Say</span>')
content = content.replace('<span class="eyebrow tone-light">Our Blog</span>', '<span class="eyebrow tone-dark">Our Blog</span>')

# Keep Stats section eyebrow on light tone (since stats background is now brand-deep)
content = content.replace('<div class="eyebrow tone-dark">By the numbers</div>', '<div class="eyebrow tone-light">By the numbers</div>')


# ── 9. SAVE CHANGES ──
print("Saving redesigned landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: PixelGo landing page theme successfully redesigned to Baseline light/navy style!")
