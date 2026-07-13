import urllib.request
import ssl

url = 'https://pixelgo.live/landing2.html'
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
        headers = response.info()
        for key, value in headers.items():
            print(f"{key}: {value}")
except Exception as e:
    print(f"Error: {e}")
