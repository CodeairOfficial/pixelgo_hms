import re
import os

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'
home_blade_path = r'F:\Codes\WIP\hotel\core\resources\views\templates\basic\home.blade.php'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

# Extract CSS style block content
style_match = re.search(r'<style>(.*?)</style>', content, re.DOTALL)
if style_match:
    style_content = style_match.group(1)
else:
    style_content = ""

# Extract HTML content inside <body> (excluding scripts at the bottom)
# Let's find the first element in body (the curtain)
body_start_idx = content.find('<div class="curtain">')
if body_start_idx == -1:
    body_start_idx = content.find('<main>')
    
# Let's find the closing main tag or scripts start
scripts_start_idx = content.find('<script type="module">')
if scripts_start_idx == -1:
    scripts_start_idx = content.find('<script>')
    
if body_start_idx != -1 and scripts_start_idx != -1:
    body_content = content[body_start_idx:scripts_start_idx]
    # Strip any closing body or main tags if they are after
    body_content = re.sub(r'</main>\s*</body>\s*</html>', '</main>', body_content).strip()
else:
    body_content = ""

# Extract JavaScript content inside the last script tag
script_matches = re.findall(r'<script type="module">(.*?)</script>|<script>(.*?)</script>', content, re.DOTALL)
script_content = ""
for match in script_matches:
    script_content += (match[0] or match[1] or "") + "\n"

# Formulate the Blade view content
blade_view = f"""@extends('templates.basic.layouts.landing_master')
@section('content')

<style>
{style_content}
</style>

{body_content}

<script type="module">
{script_content}
</script>

@endsection
"""

print(f"Writing to {home_blade_path}...")
with open(home_blade_path, 'wb') as f:
    f.write(blade_view.encode('utf-8'))

print("SUCCESS: unified home.blade.php generated successfully!")
