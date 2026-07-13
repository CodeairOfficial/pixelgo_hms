header_path = r'F:\Codes\WIP\hotel\core\resources\views\templates\basic\partials\header.blade.php'
landing_header_path = r'F:\Codes\WIP\hotel\core\resources\views\templates\basic\partials\landing_header.blade.php'

print("Reading templates/basic/partials/header.blade.php:")
with open(header_path, 'rb') as f:
    print(f.read().decode('utf-8')[:1500])

print("\nReading templates/basic/partials/landing_header.blade.php:")
with open(landing_header_path, 'rb') as f:
    print(f.read().decode('utf-8')[:1500])
