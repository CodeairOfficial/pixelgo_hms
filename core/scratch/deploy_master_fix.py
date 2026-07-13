import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

files_to_upload = [
    ('core/resources/views/owner/layouts/master.blade.php', f'{REMOTE_BASE}/core/resources/views/owner/layouts/master.blade.php'),
    ('core/resources/views/owner/subscriptions/index.blade.php', f'{REMOTE_BASE}/core/resources/views/owner/subscriptions/index.blade.php'),
]

print("1. Connecting via SFTP to Hostinger...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

for local_rel, remote_path in files_to_upload:
    local_full = os.path.join(LOCAL_DIR, local_rel.replace('/', os.sep))
    print(f"Uploading {local_rel} ...")
    try:
        sftp.put(local_full, remote_path)
        print(f"  [SUCCESS]")
    except Exception as e:
        print(f"  [FAILED]: {e}")

sftp.close()
transport.close()

print("\n2. Connecting via SSH to clear ALL caches...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
stdin, stdout, stderr = ssh.exec_command(
    f'cd {REMOTE_BASE}/core && php artisan view:clear && php artisan config:clear && php artisan cache:clear && php artisan route:clear'
)
print("STDOUT:", stdout.read().decode())
print("STDERR:", stderr.read().decode())

# 3. VERIFY the fix is on the server NOW
print("\n3. Verifying fix on server (lines 105-115 of master.blade.php)...")
stdin, stdout, stderr = ssh.exec_command(
    f'sed -n "105,115p" {REMOTE_BASE}/core/resources/views/owner/layouts/master.blade.php'
)
print(stdout.read().decode())

ssh.close()
print("Done!")
