import urllib.request
import ssl

url = 'https://pixelgo.live/'
print(f"Fetching {url}:")

ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

req = urllib.request.Request(
    url, 
    headers={'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)'}
)

try:
    with urllib.request.urlopen(req, context=ctx) as response:
        html = response.read().decode('utf-8')
        
        # Print lines around <body> tag
        lines = html.splitlines()
        for i, line in enumerate(lines):
            if '<body' in line:
                print(f"--- Found body tag at line {i+1} ---")
                for j in range(max(0, i-5), min(len(lines), i+40)):
                    print(f"{j+1}: {lines[j]}")
                break
except Exception as e:
    print(f"Error: {e}")
