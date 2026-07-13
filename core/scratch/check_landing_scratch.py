path = r'C:\Users\sunmu\.gemini\antigravity\brain\13abd113-5b12-4269-9555-c4d2f7c57da0\scratch\landing.html'

print("Searching scratch/landing.html:")
with open(path, 'rb') as f:
    raw = f.read()
    try:
        content = raw.decode('utf-8')
    except Exception:
        content = raw.decode('utf-16')

# Check some keywords
keywords = ['live-dashboard', 'problem', 'capabilities', 'mobile', 'comparison-table', 'initWebGLCinematic']
for kw in keywords:
    if kw in content:
        print(f"Keyword '{kw}': FOUND")
    else:
        print(f"Keyword '{kw}': NOT FOUND")
