import re

landing2_path = r'F:\Codes\WIP\hotel\landing2.html'

print("Reading landing2.html...")
with open(landing2_path, 'rb') as f:
    content = f.read().decode('utf-8')

content = content.replace('\r\n', '\n')

# 1. Regex replace for .feature-visual
feature_visual_pattern = r'\.feature-visual\s*\{[^}]*\}'
new_feature_visual = """.feature-visual {
      width: 100%;
      background: var(--surface-card);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-card);
      padding: 1.5rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }"""
content = re.sub(feature_visual_pattern, new_feature_visual, content)
print("✓ Replaced .feature-visual using regex")

# 2. Regex replace for .blog-card:hover
blog_card_hover_pattern = r'\.blog-card:hover\s*\{[^}]*\}'
new_blog_card_hover = """.blog-card:hover {
      background: var(--surface-card);
      border-color: var(--brand);
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }"""
content = re.sub(blog_card_hover_pattern, new_blog_card_hover, content)
print("✓ Replaced .blog-card:hover using regex")

# 3. Regex replace for .comp-table
comp_table_pattern = r'\.comp-table\s*\{[^}]*\}'
new_comp_table = """.comp-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
      font-size: 0.9375rem;
      color: var(--ink);
    }"""
content = re.sub(comp_table_pattern, new_comp_table, content)
print("✓ Replaced .comp-table using regex")

# 4. Regex replace for .form-input
form_input_pattern = r'\.form-input\s*\{[^}]*\}'
new_form_input = """.form-input {
      width: 100%;
      border-radius: 0.75rem;
      border: 1px solid var(--hairline);
      background: var(--surface);
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      color: var(--ink);
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
    }"""
content = re.sub(form_input_pattern, new_form_input, content)
print("✓ Replaced .form-input using regex")

with open(landing2_path, 'wb') as f:
    f.write(content.replace('\n', '\r\n').encode('utf-8'))

print("SUCCESS: Regex replacements completed!")
