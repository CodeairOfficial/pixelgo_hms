with open(r'F:\Codes\WIP\hotel\landing2.html', 'r', encoding='utf-8') as f:
    content = f.read()

import re
matches = re.findall(r'\.module-card[^{]*\{[^}]*\}', content)
for m in matches:
    print(m)
    print("-" * 40)
