import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'f:\Codes\WIP\hotel'

files = [
    "core/resources/views/admin/app_launcher.blade.php",
    "core/resources/views/owner/app_launcher.blade.php"
]

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

for relative_path in files:
    local_path = os.path.join(LOCAL_DIR, relative_path)
    remote_path = f"{REMOTE_BASE}/{relative_path}"
    print(f"Uploading {relative_path} -> {remote_path}")
    sftp.put(local_path, remote_path)

sftp.close()
transport.close()
print("Uploaded launcher files successfully!")

# Clear view cache on Hostinger via SSH
print("Clearing view cache via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
stdin, stdout, stderr = ssh.exec_command(f"cd {REMOTE_BASE}/core && php artisan view:clear")
print(stdout.read().decode('utf-8'))
ssh.close()
print("Completed deployment to Hostinger!")
