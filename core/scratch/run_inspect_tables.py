import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

# Raw string for PHP content to prevent escape sequence issues
php_content = r"""<?php
require __DIR__ . '/core/vendor/autoload.php';
$app = require_once __DIR__ . '/core/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "--- CHECKING COLUMNS ON HOTELS ---\n";
try {
    $columns = Schema::getColumnListing('hotels');
    print_r($columns);
    echo "Has outlet_id? " . (Schema::hasColumn('hotels', 'outlet_id') ? "YES" : "NO") . "\n";
} catch (\Exception $e) {
    echo "Error hotels: " . $e->getMessage() . "\n";
}

echo "\n--- CHECKING COLUMNS ON WEBSITE_ANALYTICS ---\n";
try {
    $columns = Schema::getColumnListing('website_analytics');
    print_r($columns);
    echo "Has visitor_ip? " . (Schema::hasColumn('website_analytics', 'visitor_ip') ? "YES" : "NO") . "\n";
} catch (\Exception $e) {
    echo "Error website_analytics: " . $e->getMessage() . "\n";
}

echo "\n--- CHECKING COLUMNS ON SLIDER_IMAGES ---\n";
try {
    $columns = Schema::getColumnListing('slider_images');
    print_r($columns);
    echo "Has website_slider_id? " . (Schema::hasColumn('slider_images', 'website_slider_id') ? "YES" : "NO") . "\n";
} catch (\Exception $e) {
    echo "Error slider_images: " . $e->getMessage() . "\n";
}
"""

print("Connecting SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

sftp = ssh.open_sftp()
remote_path = f'{REMOTE_BASE}/inspect_tables.php'

print(f"Uploading script to {remote_path}...")
with sftp.file(remote_path, 'w') as f:
    f.write(php_content)
sftp.close()

# 2. Execute via SSH
print("Executing script on remote server...")
cmd = f'php {REMOTE_BASE}/inspect_tables.php'
stdin, stdout, stderr = ssh.exec_command(cmd)

output = stdout.read().decode('utf-8')
error = stderr.read().decode('utf-8')

print("\n--- OUTPUT ---")
print(output)

if error:
    print("\n--- ERROR ---")
    print(error)

# Clean up
print("Cleaning up remote script...")
ssh.exec_command(f'rm {REMOTE_BASE}/inspect_tables.php')

ssh.close()
