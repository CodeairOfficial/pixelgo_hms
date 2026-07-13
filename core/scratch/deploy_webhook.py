import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

files_to_upload = [
    ('core/config/razorpay.php', f'{REMOTE_BASE}/core/config/razorpay.php'),
    ('core/bootstrap/app.php', f'{REMOTE_BASE}/core/bootstrap/app.php'),
    ('core/routes/web.php', f'{REMOTE_BASE}/core/routes/web.php'),
    ('core/app/Http/Controllers/Webhook/RazorpayWebhookController.php', f'{REMOTE_BASE}/core/app/Http/Controllers/Webhook/RazorpayWebhookController.php'),
]

print("1. Connecting via SFTP to Hostinger...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

# Ensure Webhook directory exists remotely
try:
    sftp.stat(f'{REMOTE_BASE}/core/app/Http/Controllers/Webhook')
except IOError:
    sftp.mkdir(f'{REMOTE_BASE}/core/app/Http/Controllers/Webhook')

for local_rel, remote_path in files_to_upload:
    local_full = os.path.join(LOCAL_DIR, local_rel.replace('/', os.sep))
    print(f"Uploading {local_rel} -> {remote_path} ...")
    try:
        sftp.put(local_full, remote_path)
        print(f"  [SUCCESS] {local_rel}")
    except Exception as e:
        print(f"  [FAILED] {local_rel}: {e}")

sftp.close()
transport.close()

print("\n2. Connecting via SSH to clear caches...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
stdin, stdout, stderr = ssh.exec_command(
    f'cd {REMOTE_BASE}/core && php artisan config:clear && php artisan route:clear && php artisan cache:clear'
)
print("STDOUT:", stdout.read().decode())
print("STDERR:", stderr.read().decode())
ssh.close()
print("Done!")
