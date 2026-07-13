landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# ── 1. ADD CSS MEDIA QUERY FOR MOBILE MODULES PADDING ──
print("Adding mobile modules padding override...")

padding_override_css = """
    /* Mobile Modules Section Padding Override */
    @media (max-width: 767px) {
      #modules {
        padding: 4rem 1.25rem !important;
      }
    }
"""

content = content.replace(
    '</style>',
    padding_override_css + '\n</style>'
)

# ── 2. SAVE CHANGES ──
print("Writing changes back to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Mobile modules padding override applied successfully!")
