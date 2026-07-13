with open(r'F:\Codes\WIP\hotel\landing2.html', 'r', encoding='utf-8') as f:
    lines = f.readlines()

line_numbers = [436, 442, 1170, 1255, 1424, 1518, 1795, 2210]
for ln in line_numbers:
    print(f"=== Line {ln} ===")
    for i in range(max(0, ln-3), min(len(lines), ln+3)):
        print(f"{i+1}: {lines[i].strip()}")
