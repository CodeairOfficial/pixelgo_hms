landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# Let's write the CSS override for mobile padding constraint of #modules
mobile_padding_override = """
    /* Mobile Modules Section Padding Override */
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
    }
"""

content = content.replace(
    """    /* Mobile Modules Section Padding Override */
    @media (max-width: 767px) {
      #modules {
        padding: 4rem 1.25rem !important;
      }
    }""",
    mobile_padding_override
)

print("Saving changes to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Modules mobile container constraints resolved!")
