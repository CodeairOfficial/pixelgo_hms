landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. REMOVE !important FROM INLINE STYLE ON #modules HTML TAG ──
print("Removing !important from #modules inline style...")
old_modules_tag = '<section class="programs-section" id="modules" style="background: #080b18 !important; padding: 9rem 5rem !important; border-top: 1px solid rgba(255,255,255,0.06); border-bottom: 1px solid rgba(255,255,255,0.06);">'
new_modules_tag = '<section class="programs-section" id="modules" style="background: #080b18; padding: 9rem 5rem; border-top: 1px solid rgba(255,255,255,0.06); border-bottom: 1px solid rgba(255,255,255,0.06);">'

content = content.replace(old_modules_tag, new_modules_tag)

# ── 2. UPDATE THE CSS MEDIA QUERY TO APPLY THE USER'S EXACT STYLE FOR .programs-section ──
print("Updating the mobile media queries for .programs-section...")

old_mobile_padding_override = """    /* Mobile Modules Section Padding Override */
    @media (max-width: 767px) {
      #modules {
        padding: 4rem 1.25rem !important; /* Total 20px padding left and right */
      }
      #modules > div {
        max-width: 100% !important;
        width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }
      #modules .modules-grid {
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        gap: 1rem !important;
      }
      #modules .module-card {
        padding: 1.5rem 1.25rem !important; /* Internal padding inside card */
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100% !important;
      }
    }"""

new_mobile_padding_override = """    /* Mobile Modules Section Padding Override */
    @media (max-width: 767px) {
      .programs-section {
        background: #080b18 !important;
        padding: 20px !important;
        border-top: 1px solid rgba(255, 255, 255, 0.06) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
      }
      #modules > div {
        max-width: 100% !important;
        width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }
      #modules .modules-grid {
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        gap: 1rem !important;
      }
      #modules .module-card {
        padding: 1.5rem 1.25rem !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        width: 100% !important;
      }
    }"""

content = content.replace(old_mobile_padding_override, new_mobile_padding_override)

# ── 3. SAVE CHANGES ──
print("Saving changes to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Mobile modules padding styles updated to match user request exactly!")
