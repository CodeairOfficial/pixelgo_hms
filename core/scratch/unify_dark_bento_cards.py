landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. REMOVE NESTED #modules STYLE OVERRIDES FROM @media (min-width: 1024px) ──
print("Removing modules card overrides from @media (min-width: 1024px) block...")

old_min_1024_modules_css = """      /* Modules Dark Cards */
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
        background: transparent !important;
        color: rgba(255, 255, 255, 0.8) !important;
        border: none !important;
        padding: 0 !important;
      }"""

# Remove it from the 1024px query
content = content.replace(old_min_1024_modules_css, '')


# ── 2. WRITE GLOBAL DARK THEME OVERRIDES FOR #modules ──
print("Writing global dark theme styles for #modules to apply on all viewports...")

global_dark_modules_css = """
    /* ── GLOBAL DARK BENTO THEME FOR BUSINESS MODULES (ALL VIEWPORTS) ── */
    #modules .module-card {
      background: #120f17 !important; /* Consistent premium dark background */
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      color: #ffffff !important;
      border-radius: 20px !important;
      padding: 1.75rem !important;
      position: relative !important;
      overflow: hidden !important;
      transition: all 0.3s ease !important;
    }
    
    #modules .module-card.core-module {
      background: #120f17 !important;
      border-color: rgba(255, 255, 255, 0.08) !important;
    }
    
    #modules .module-icon {
      background: rgba(255, 255, 255, 0.03) !important;
      border: 1px solid rgba(255, 255, 255, 0.08) !important;
      color: #ffffff !important;
    }
    
    #modules .mod-name {
      color: #ffffff !important;
    }
    
    #modules .mod-desc {
      color: rgba(255, 255, 255, 0.6) !important;
    }
    
    #modules .mod-feat {
      background: transparent !important;
      color: rgba(255, 255, 255, 0.8) !important;
      border: none !important;
      padding: 0 !important;
    }
    
    #modules .mod-badge {
      background: rgba(var(--glow-color, 76, 111, 255), 0.12) !important;
      color: rgba(var(--glow-color, 76, 111, 255), 0.95) !important;
      border: 1px solid rgba(var(--glow-color, 76, 111, 255), 0.25) !important;
    }
"""

content = content.replace(
    '/* ── MAGIC BENTO CARD BORDER GLOW AND PARTICLES ── */',
    global_dark_modules_css + '\n    /* ── MAGIC BENTO CARD BORDER GLOW AND PARTICLES ── */'
)

# ── 3. SAVE CHANGES ──
print("Saving changes to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Business modules dark bento theme unified across all viewports!")
