path = r'F:\Codes\WIP\hotel\core\resources\views\templates\basic\partials\landing_header.blade.php'

print("Part of landing_header.blade.php (lines 350-550):")
with open(path, 'r', encoding='utf-8') as f:
    lines = f.readlines()

start = 350
end = 550
for idx in range(start, min(len(lines), end)):
    print(f"{idx+1}: {lines[idx].strip()}")
