import urllib.request
import ssl

url = 'https://pixelgo.live/'
print(f"Fetching {url}...")

ctx = ssl.create_default_context()
ctx.check_hostname = False
ctx.verify_mode = ssl.CERT_NONE

try:
    with urllib.request.urlopen(url, context=ctx) as response:
        status = response.getcode()
        html = response.read().decode('utf-8')
        print(f"Response status: {status}")
        
        # Check elements
        elements = [
            'id="live-dashboard"',
            'id="problem"',
            'id="capabilities"',
            'id="mobile"',
            'id="comparison-table"',
            'initWebGLCinematic',
            'heroMetrics',
            'runSyncVisualAnimation',
            'rotateLayerHighlight',
            'rotatePhoneScreen'
        ]
        
        all_found = True
        for elem in elements:
            if elem in html:
                print(f"Element '{elem}': FOUND")
            else:
                print(f"Element '{elem}': NOT FOUND ❌")
                all_found = False
                
        if all_found:
            print("\nSUCCESS: All elements are present in the live homepage!")
        else:
            print("\nFAILURE: Some elements are missing in the live homepage!")
except Exception as e:
    print(f"Error fetching URL: {e}")
