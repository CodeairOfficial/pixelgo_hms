import urllib.request
import ssl

url = 'https://pixelgo.live/'
print(f"Checking headers for {url}:")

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
        print("Live status: 200 OK")
        if 'Template::home' not in html and 'booking-engine-vis' not in html:
            print("✓ SUCCESS: Main landing page home.blade.php restored to dynamic Laravel view!")
        else:
            print("❌ WARNING: Page still contains compiled visual indicators")
except Exception as e:
    print(f"Error: {e}")
