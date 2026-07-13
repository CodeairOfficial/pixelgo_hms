import urllib.request
import re

url = "https://pixelgo.live/vendor/subscriptions"
try:
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
    response = urllib.request.urlopen(req)
    html = response.read().decode('utf-8')
    
    print("Page fetched successfully.")
    
    # Check if allPlans is present
    if "const allPlans" in html:
        print("Found const allPlans!")
        match = re.search(r'const allPlans = \[(.*?)\];', html, re.DOTALL)
        if match:
            print("Extracted allPlans:")
            print(match.group(1).strip())
        else:
            print("Could not extract allPlans array.")
    else:
        print("const allPlans NOT FOUND in HTML. Maybe it's cached?")
        
    # Check for jQuery
    if "jquery.min.js" in html.lower() or "jquery.js" in html.lower():
        print("jQuery is included.")
    else:
        print("WARNING: jQuery might not be included!")
        
except Exception as e:
    print(f"Error fetching page: {e}")
