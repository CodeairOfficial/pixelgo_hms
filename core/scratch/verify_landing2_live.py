import urllib.request
import urllib.error

url = 'https://pixelgo.live/landing2.html'
print(f"Fetching {url}...")

try:
    with urllib.request.urlopen(url) as response:
        html = response.read().decode('utf-8')
        status = response.status
        print(f"Response status: {status}")
        
        # Verify elements
        elements = [
            'id="webgl-canvas"',
            'id="live-dashboard"',
            'class="marquee-wrap"',
            'id="problem"',
            'id="capabilities"',
            'id="mobile"',
            'id="comparison-table"',
            'initWebGLCinematic',
            'heroTabData',
            'runSyncVisualAnimation',
            'rotateLayerHighlight',
            'rotatePhoneScreen'
        ]
        
        all_found = True
        for elem in elements:
            found = elem in html
            print(f"Element '{elem}': {'FOUND' if found else 'NOT FOUND'}")
            if not found:
                all_found = False
        
        if all_found:
            print("\\nSUCCESS: All elements are present in the live landing2.html!")
        else:
            print("\\nWARNING: Some elements are missing in the live landing2.html!")
            
except urllib.error.URLError as e:
    print(f"Error fetching URL: {e}")
except Exception as e:
    print(f"General error: {e}")
