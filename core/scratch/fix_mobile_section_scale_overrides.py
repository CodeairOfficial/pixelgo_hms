import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# Let's locate and replace the 1024px override for mobile app section
# The old one was:
#       /* Mobile App Section scaling */
#       .mobile-content h2 {
#         font-size: 3.8rem !important;
#         margin-bottom: 2rem !important;
#       }
#       .mobile-content p {
#         font-size: 1rem !important;
#         line-height: 1.65 !important;
#         margin-bottom: 2.5rem !important;
#       }
#       .mob-feat-card {
#         padding: 1.25rem 1.5rem !important;
#         border-radius: 1rem !important;
#       }
#       .mob-feat-card-icon {
#         font-size: 1.5rem !important;
#       }
#       .mob-feat-card-name {
#         font-size: 0.95rem !important;
#       }
#       .mob-feat-card-desc {
#         font-size: 0.78rem !important;
#       }
#       .phone-frame {
#         width: 300px !important; /* Scale up phone frame */
#         padding: 20px 18px !important;
#         border-radius: 44px !important;
#       }
#       .phone-screen {
#         min-height: 480px !important;
#         border-radius: 26px !important;
#       }

old_1024_block = """      /* Mobile App Section scaling */
      .mobile-content h2 {
        font-size: 3.8rem !important;
        margin-bottom: 2rem !important;
      }
      .mobile-content p {
        font-size: 1rem !important;
        line-height: 1.65 !important;
        margin-bottom: 2.5rem !important;
      }
      .mob-feat-card {
        padding: 1.25rem 1.5rem !important;
        border-radius: 1rem !important;
      }
      .mob-feat-card-icon {
        font-size: 1.5rem !important;
      }
      .mob-feat-card-name {
        font-size: 0.95rem !important;
      }
      .mob-feat-card-desc {
        font-size: 0.78rem !important;
      }
      .phone-frame {
        width: 300px !important; /* Scale up phone frame */
        padding: 20px 18px !important;
        border-radius: 44px !important;
      }
      .phone-screen {
        min-height: 480px !important;
        border-radius: 26px !important;
      }"""

new_1024_block = """      /* Mobile App Section scaling */
      .mobile-section {
        grid-template-columns: 1.3fr 0.9fr !important; /* Make left column larger, right column narrower */
        padding: 6rem 5rem !important; /* Increase horizontal padding on desktop to look more premium */
        gap: 5rem !important; /* Increase gap between columns */
      }
      .mobile-content {
        max-width: 44rem !important; /* Expand text column width constraint */
      }
      .mobile-content h2 {
        font-size: 3.8rem !important;
        margin-bottom: 2rem !important;
      }
      .mobile-content p {
        font-size: 1rem !important;
        line-height: 1.65 !important;
        margin-bottom: 2.5rem !important;
      }
      .mobile-feats {
        gap: 1.25rem !important; /* Increase spacing between cards */
      }
      .mob-feat-card {
        padding: 1.75rem 2rem !important; /* Larger cards */
        border-radius: 1.25rem !important;
      }
      .mob-feat-card-icon {
        font-size: 2rem !important; /* Larger icons */
        margin-bottom: 0.75rem !important;
      }
      .mob-feat-card-name {
        font-size: 1.2rem !important; /* Bold, clear title */
        font-weight: 700 !important;
        margin-bottom: 0.5rem !important;
      }
      .mob-feat-card-desc {
        font-size: 0.92rem !important; /* Make description highly legible */
        line-height: 1.5 !important;
        color: rgba(255, 255, 255, 0.75) !important;
      }
      .phone-frame {
        width: 340px !important; /* Much larger phone frame */
        padding: 24px 20px !important;
        border-radius: 48px !important;
      }
      .phone-screen {
        min-height: 540px !important; /* Taller screen */
        border-radius: 30px !important;
        padding: 18px !important;
      }
      /* Scale up phone content elements */
      .phone-header {
        margin-bottom: 16px !important;
      }
      .phone-logo {
        font-size: 1rem !important;
      }
      .phone-notif {
        font-size: 0.95rem !important;
      }
      .phone-metrics {
        gap: 10px !important;
        margin-bottom: 12px !important;
      }
      .ph-metric {
        padding: 10px 8px !important;
        border-radius: 10px !important;
      }
      .ph-num {
        font-size: 1.35rem !important;
      }
      .ph-lbl {
        font-size: 0.72rem !important;
        margin-top: 4px !important;
      }
      .phone-actions {
        gap: 8px !important;
        margin-bottom: 12px !important;
      }
      .ph-action {
        padding: 10px 6px !important;
        font-size: 0.8rem !important;
        border-radius: 8px !important;
      }
      .ph-action-icon {
        font-size: 1.2rem !important;
        margin-bottom: 4px !important;
      }
      .phone-bookings {
        gap: 8px !important;
      }
      .ph-book-row {
        padding: 8px 10px !important;
        border-radius: 8px !important;
      }
      .ph-book-name {
        font-size: 0.8rem !important;
      }
      .ph-book-sub {
        font-size: 0.68rem !important;
      }
      .ph-book-status {
        font-size: 0.7rem !important;
        padding: 2px 6px !important;
      }"""

# Replace block 1024
if old_1024_block in content:
    print("Found old 1024px overrides block. Replacing...")
    content = content.replace(old_1024_block, new_1024_block)
else:
    # Try cleaning spacing
    old_1024_block_clean = re.sub(r'\s+', ' ', old_1024_block).strip()
    content_clean = re.sub(r'\s+', ' ', content)
    if old_1024_block_clean in content_clean:
         print("Found old 1024px block with spacing differences. Replacing...")
         # Fallback search and replace using a regex
         content = re.sub(r'/\*\s*Mobile App Section scaling\s*\*/.*?\.phone-screen\s*\{\s*min-height:\s*480px\s*!important;\s*border-radius:\s*26px\s*!important;\s*\}', new_1024_block, content, flags=re.DOTALL)

# Let's locate and replace the 1440px override for mobile app section
# The old one was:
#       .phone-frame {
#         width: 340px !important;
#         padding: 22px 20px !important;
#       }
#       .phone-screen {
#         min-height: 550px !important;
#       }

old_1440_block = """      .phone-frame {
        width: 340px !important;
        padding: 22px 20px !important;
      }
      .phone-screen {
        min-height: 550px !important;
      }"""

new_1440_block = """      .mobile-section {
        grid-template-columns: 1.3fr 0.85fr !important;
        padding: 8rem 7rem !important;
        gap: 6rem !important;
      }
      .mobile-content {
        max-width: 50rem !important;
      }
      .phone-frame {
        width: 380px !important; /* Grand scale on 1440px+ screens */
        padding: 26px 22px !important;
      }
      .phone-screen {
        min-height: 600px !important;
        padding: 22px !important;
      }
      .ph-num {
        font-size: 1.5rem !important;
      }
      .ph-lbl {
        font-size: 0.78rem !important;
      }
      .ph-action {
        font-size: 0.875rem !important;
      }
      .ph-action-icon {
        font-size: 1.35rem !important;
      }
      .ph-book-name {
        font-size: 0.875rem !important;
      }
      .ph-book-sub {
        font-size: 0.72rem !important;
      }
      .ph-book-status {
        font-size: 0.78rem !important;
      }"""

# Replace block 1440
if old_1440_block in content:
    print("Found old 1440px overrides block. Replacing...")
    content = content.replace(old_1440_block, new_1440_block)
else:
    # Try cleaning spacing
    old_1440_block_clean = re.sub(r'\s+', ' ', old_1440_block).strip()
    content_clean = re.sub(r'\s+', ' ', content)
    if old_1440_block_clean in content_clean:
         print("Found old 1440px block with spacing differences. Replacing...")
         # Regex replace inside the 1440px block
         content = re.sub(r'\.phone-frame\s*\{\s*width:\s*340px\s*!important;\s*padding:\s*22px\s*20px\s*!important;\s*\}\s*\.phone-screen\s*\{\s*min-height:\s*550px\s*!important;\s*\}', new_1440_block, content, flags=re.DOTALL)

# Let's save the changes
print("Writing changes back to landing2.html...")
with open(landing2_path, 'wb') as f:
    f.write(content.encode('utf-8'))

print("SUCCESS: Mobile section scale-up overrides applied!")
