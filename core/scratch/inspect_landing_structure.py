with open(r'F:\Codes\WIP\hotel\landing2.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()

for i, line in enumerate(lines):
    if '<style' in line or '</style>' in line or '<body' in line or '<header' in line or '<!-- ══' in line or '<script' in line:
        print(f"Line {i+1}: {line.strip()}")
