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

foreach (\Illuminate\Support\Facades\Route::getRoutes() as $r) {
    if (strpos($r->uri(), 'guest') !== false || (method_exists($r, 'getName') && $r->getName() && strpos($r->getName(), 'guest') !== false)) {
        echo ($r->getName() ?: 'UNNAMED') . " -> " . $r->uri() . "\n";
    }
}
"""

print("Connecting SFTP...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

sftp = ssh.open_sftp()
remote_path = f'{REMOTE_BASE}/list_routes.php'
with sftp.file(remote_path, 'w') as f:
    f.write(php_content)
sftp.close()

# Execute
print("Running list_routes.php on production...")
cmd = f'php {REMOTE_BASE}/list_routes.php'
stdin, stdout, stderr = ssh.exec_command(cmd)
print(stdout.read().decode('utf-8'))

# Clean up
ssh.exec_command(f'rm {remote_path}')
ssh.close()
