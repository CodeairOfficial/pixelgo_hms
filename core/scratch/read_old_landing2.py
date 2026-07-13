path = r'F:\Codes\WIP\hotel\core\scratch\old_landing2.html'

print("Reading old_landing2.html:")
with open(path, 'rb') as f:
    raw = f.read()
    # Let's try to decode as UTF-16LE, otherwise UTF-8
    try:
        content = raw.decode('utf-16')
    except Exception:
        content = raw.decode('utf-8')
    print("\n".join(content.splitlines()[:100]))
