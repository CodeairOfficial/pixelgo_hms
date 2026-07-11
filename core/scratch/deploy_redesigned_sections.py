import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

files_to_upload = [
    ('core/resources/views/templates/basic/home.blade.php', f'{REMOTE_BASE}/core/resources/views/templates/basic/home.blade.php'),
    ('core/resources/views/templates/basic/layouts/landing_master.blade.php', f'{REMOTE_BASE}/core/resources/views/templates/basic/layouts/landing_master.blade.php'),
    ('core/resources/views/templates/basic/partials/header.blade.php', f'{REMOTE_BASE}/core/resources/views/templates/basic/partials/header.blade.php'),
    ('core/resources/views/templates/basic/partials/landing_header.blade.php', f'{REMOTE_BASE}/core/resources/views/templates/basic/partials/landing_header.blade.php')
]

print("Connecting via SFTP to Hostinger...")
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

print("Connecting via SSH to clear Laravel view & cache...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

cmd = f'cd {REMOTE_BASE}/core && php artisan view:clear && php artisan cache:clear'
stdin, stdout, stderr = ssh.exec_command(cmd)
out = stdout.read().decode()
err = stderr.read().decode()
print("Command Output:\n", out)
if err:
    print("Error Output:\n", err)
ssh.close()
print("Deployment and cache clearing completed successfully!")
