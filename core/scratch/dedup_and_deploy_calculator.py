import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

files_to_upload = [
    ('core/resources/views/owner/subscriptions/index.blade.php', f'{REMOTE_BASE}/core/resources/views/owner/subscriptions/index.blade.php'),
]

print("1. Uploading fixed index.blade.php via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

for local_rel, remote_path in files_to_upload:
    local_full = os.path.join(LOCAL_DIR, local_rel.replace('/', os.sep))
    print(f"Uploading {local_rel} -> {remote_path} ...")
    try:
        sftp.put(local_full, remote_path)
        print(f"  [SUCCESS] {local_rel}")
    except Exception as e:
        print(f"  [ERROR] {e}")

sftp.close()
transport.close()

print("\n2. Connecting via SSH to clean DB duplicates & clear view/app cache...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

dedup_code = """<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\\Contracts\\Console\\Kernel::class);
$kernel->bootstrap();

use App\\Models\\BusinessPlan;
$plans = BusinessPlan::all();
$seen = [];
$deleted = 0;
foreach ($plans as $p) {
    $name = trim($p->name);
    if (isset($seen[$name])) {
        $p->delete();
        $deleted++;
    } else {
        $seen[$name] = true;
    }
}
echo 'Cleaned ' . $deleted . ' duplicate business plans from DB.' . PHP_EOL;
"""

# Write script remotely
sftp = paramiko.SFTPClient.from_transport(ssh.get_transport())
with sftp.file(f'{REMOTE_BASE}/core/dedup_temp.php', 'w') as f:
    f.write(dedup_code)
sftp.close()

cmd = f'cd {REMOTE_BASE}/core && php dedup_temp.php && rm dedup_temp.php && php artisan view:clear && php artisan cache:clear'
stdin, stdout, stderr = ssh.exec_command(cmd)
print("STDOUT:\n", stdout.read().decode())
print("STDERR:\n", stderr.read().decode())
ssh.close()
