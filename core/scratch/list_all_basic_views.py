import os

base_dir = r'F:\Codes\WIP\hotel\core\resources\views\templates\basic'

print(f"Listing files in {base_dir}:")
if os.path.exists(base_dir):
    for root, dirs, files in os.walk(base_dir):
        for file in files:
            rel_path = os.path.relpath(os.path.join(root, file), base_dir)
            print(f"- {rel_path}")
else:
    print("Directory does not exist!")
