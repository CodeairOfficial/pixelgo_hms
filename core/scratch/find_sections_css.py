with open(r'F:\Codes\WIP\hotel\landing2.html', 'r', encoding='utf-8') as f:
    content = f.read()

import re
selectors = [
    r'\.hero-section\s*\{[^}]*\}',
    r'\.marquee-section\s*\{[^}]*\}',
    r'\.stats-section\s*\{[^}]*\}',
    r'\.modules-section\s*\{[^}]*\}',
    r'\.problem-section\s*\{[^}]*\}',
    r'\.features-section\s*\{[^}]*\}',
    r'\.comparison-section\s*\{[^}]*\}',
    r'\.mobile-section\s*\{[^}]*\}',
    r'\.testimonials-section\s*\{[^}]*\}',
    r'\.blog-section\s*\{[^}]*\}',
    r'footer\s*\{[^}]*\}'
]

for s in selectors:
    match = re.search(s, content)
    if match:
        print(match.group(0))
    else:
        print(f"No match for: {s}")
