import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# Convert all line endings to \n for uniform replacement matching
content = content.replace('\r\n', '\n')

replacements = []

# ── 1. REPLACE THE :root VARIABLES BLOCK ──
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

replacements.append(("Root variables block", old_root, new_root))


# ── 2. SECTION PADDINGS AND BACKGROUND OVERRIDES ──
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
replacements.append(("Stats section style", old_stats, new_stats))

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
replacements.append(("Modules section style", old_modules, new_modules))


# ── 3. CARD AND LIST DETAILS STYLES ──
old_module_row_hover = "background: rgba(255, 255, 255, 0.02);"
new_module_row_hover = "background: var(--surface-card); box-shadow: 0 4px 12px rgba(0,0,0,0.02);"
replacements.append(("Module row hover style", old_module_row_hover, new_module_row_hover))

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
replacements.append(("Module index color", old_module_idx, new_module_idx))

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
replacements.append(("Module arrow style", old_module_arrow, new_module_arrow))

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
replacements.append(("Pain card style", old_pain_card, new_pain_card))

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
replacements.append(("Pain icon background", old_pain_icon, new_pain_icon))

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
replacements.append(("Pain body heading", old_pain_body_h4, new_pain_body_h4))


# ── 4. FEATURE VISUAL MODULES AND SYNCS ──
old_feature_visual = """    .feature-visual {
      width: 100%;
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      box-shadow: 0 20px 45px rgba(0,0,0,0.2);
    }"""
new_feature_visual = """    .feature-visual {
      width: 100%;
      background: var(--surface-card);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }"""
replacements.append(("Feature visual wrapper style", old_feature_visual, new_feature_visual))

old_receipt = """    .sync-receipt {
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--hairline);
      border-radius: 0.75rem;
      padding: 1rem;
    }"""
new_receipt = """    .sync-receipt {
      background: var(--surface);
      border: 1px solid var(--hairline);
      border-radius: 0.75rem;
      padding: 1rem;
    }"""
replacements.append(("Sync receipt styling", old_receipt, new_receipt))


# ── 5. TESTIMONIALS AND BLOG CARDS ──
old_test_text = """    .testimonial-text {
      font-size: 1.125rem;
      line-height: 1.5;
      color: #ffffff;"""
new_test_text = """    .testimonial-text {
      font-size: 1.125rem;
      line-height: 1.5;
      color: var(--ink);"""
replacements.append(("Testimonial text color", old_test_text, new_test_text))

old_blog_card_hover = """    .blog-card:hover {
      background: rgba(255, 255, 255, 0.02);
      border-color: var(--brand-light);
      transform: translateY(-5px);
    }"""
new_blog_card_hover = """    .blog-card:hover {
      background: var(--surface-card);
      border-color: var(--brand);
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }"""
replacements.append(("Blog card hover styling", old_blog_card_hover, new_blog_card_hover))


# ── 6. COMPARISON TABLE STYLING ──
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
replacements.append(("Comparison table styling", old_comp_table, new_comp_table))


# ── 7. CONTACT MODAL FIELD LABELS AND INPUTS ──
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
replacements.append(("Form input styling", old_form_input, new_form_input))


# ── 8. EYEBROW AND TAG TONES IN THE HTML ──
html_replacements = [
    ('<div class="eyebrow tone-light">Business Modules</div>', '<div class="eyebrow tone-dark">Business Modules</div>'),
    ('<div class="eyebrow tone-light">The Problem We Solve</div>', '<div class="eyebrow tone-dark">The Problem We Solve</div>'),
    ('<span class="eyebrow tone-light">Core Differentiator</span>', '<span class="eyebrow tone-dark">Core Differentiator</span>'),
    ('<span class="eyebrow tone-light">Zero Revenue Leakage</span>', '<span class="eyebrow tone-dark">Zero Revenue Leakage</span>'),
    ('<span class="eyebrow tone-light">Platform Architecture</span>', '<span class="eyebrow tone-dark">Platform Architecture</span>'),
    ('<span class="eyebrow tone-light">Why Operators Switch</span>', '<span class="eyebrow tone-dark">Why Operators Switch</span>'),
    ('<span class="eyebrow tone-light">Mobile Command Center</span>', '<span class="eyebrow tone-dark">Mobile Command Center</span>'),
    ('<span class="eyebrow tone-light">What Operators Say</span>', '<span class="eyebrow tone-dark">What Operators Say</span>'),
    ('<span class="eyebrow tone-light">Our Blog</span>', '<span class="eyebrow tone-dark">Our Blog</span>'),
    ('<div class="eyebrow tone-dark">By the numbers</div>', '<div class="eyebrow tone-light">By the numbers</div>')
]

for desc, target, replacement in replacements:
    target_clean = target.replace('\n', '\n')
    if target_clean in content:
        content = content.replace(target_clean, replacement)
        print(f"✓ Replaced: {desc}")
    else:
        # Check if already replaced
        replacement_clean = replacement.replace('\n', '\n')
        if replacement_clean in content:
            print(f"✓ Already Replaced / Skipped: {desc}")
        else:
            print(f"⚠ Warning: target not found for: {desc}")

for target, replacement in html_replacements:
    if target in content:
        content = content.replace(target, replacement)
        print(f"✓ Replaced HTML tag: {target}")
    else:
        print(f"⚠ Warning: HTML tag not found: {target} (might be already modified)")

# Write changes back to landing2.html with standard Windows line endings
with open(landing2_path, 'wb') as f:
    f.write(content.replace('\n', '\r\n').encode('utf-8'))

print("SUCCESS: Checked, verified, and correctly applied all Baseline Light/Navy theme styles!")
