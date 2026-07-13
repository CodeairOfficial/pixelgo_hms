file_path = r'C:\Users\sunmu\.gemini\antigravity\brain\13abd113-5b12-4269-9555-c4d2f7c57da0\.system_generated\steps\7943\content.md'

print("Searching for <nav in HTML body:")
with open(file_path, 'r', encoding='utf-8') as f:
    lines = f.readlines()

count = 0
for idx, line in enumerate(lines):
    if idx < 1000:
        continue
    if '<nav' in line or 'nav-links' in line or '<header' in line:
        print(f"Line {idx+1}: {line.strip()}")
        # print context
        start = max(0, idx - 2)
        end = min(len(lines), idx + 10)
        for c_idx in range(start, end):
            print(f"  [{c_idx+1}] {lines[c_idx].strip()}")
        print("-" * 50)
        count += 1
        if count >= 3:
            break
