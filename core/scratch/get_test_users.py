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

echo "Owner ID: " . \App\Models\Owner::first()?->id . "\n";
echo "Admin ID: " . \App\Models\Admin::first()?->id . "\n";
echo "Guest ID: " . \App\Models\Guest::first()?->id . "\n";
echo "Reseller ID: " . \App\Models\Reseller::first()?->id . "\n";
"""

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

sftp = ssh.open_sftp()
remote_path = f'{REMOTE_BASE}/get_test_users.php'
with sftp.file(remote_path, 'w') as f:
    f.write(php_content)
sftp.close()

cmd = f'php {REMOTE_BASE}/get_test_users.php'
stdin, stdout, stderr = ssh.exec_command(cmd)
print(stdout.read().decode('utf-8'))

ssh.exec_command(f'rm {REMOTE_BASE}/get_test_users.php')
ssh.close()
