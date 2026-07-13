import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

files_to_upload = [
    ('core/app/Http/Controllers/Owner/SubscriptionController.php', f'{REMOTE_BASE}/core/app/Http/Controllers/Owner/SubscriptionController.php'),
    ('core/resources/views/owner/subscriptions/index.blade.php', f'{REMOTE_BASE}/core/resources/views/owner/subscriptions/index.blade.php'),
    ('core/app/Http/Controllers/Owner/OwnerController.php', f'{REMOTE_BASE}/core/app/Http/Controllers/Owner/OwnerController.php'),
    ('core/app/Http/Controllers/Gateway/PaymentController.php', f'{REMOTE_BASE}/core/app/Http/Controllers/Gateway/PaymentController.php'),
]

print("1. Connecting via SFTP to Hostinger...")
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

print("\n2. Connecting via SSH to clear view/route/application caches...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

cmd = f'cd {REMOTE_BASE}/core && php artisan view:clear && php artisan cache:clear && php artisan route:clear'
stdin, stdout, stderr = ssh.exec_command(cmd)
print("STDOUT:\n", stdout.read().decode())
print("STDERR:\n", stderr.read().decode())
ssh.close()
