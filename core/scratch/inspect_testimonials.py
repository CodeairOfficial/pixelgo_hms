import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

php_content = r"""<?php
require __DIR__ . '/core/vendor/autoload.php';
$app = require_once __DIR__ . '/core/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "--- CHECKING COLUMNS ON TESTIMONIALS ---\n";
try {
    $columns = Schema::getColumnListing('testimonials');
    print_r($columns);
} catch (\Exception $e) {
    echo "Error testimonials: " . $e->getMessage() . "\n";
}
"""

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

sftp = ssh.open_sftp()
remote_path = f'{REMOTE_BASE}/inspect_testimonials.php'

with sftp.file(remote_path, 'w') as f:
    f.write(php_content)
sftp.close()

cmd = f'php {REMOTE_BASE}/inspect_testimonials.php'
stdin, stdout, stderr = ssh.exec_command(cmd)
print(stdout.read().decode('utf-8'))

ssh.exec_command(f'rm {REMOTE_BASE}/inspect_testimonials.php')
ssh.close()
