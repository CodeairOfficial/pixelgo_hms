import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'f:\Codes\WIP\hotel'

files_to_upload = [
    'core/resources/views/templates/basic/partials/header.blade.php',
    'core/resources/views/templates/basic/home.blade.php',
    'core/resources/views/templates/basic/blog/detail.blade.php',
    'core/resources/views/templates/basic/sections/brand.blade.php',
    'core/resources/views/templates/basic/sections/feature.blade.php',
]

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

for rel_path in files_to_upload:
    local_path = os.path.join(LOCAL_DIR, rel_path.replace('/', '\\'))
    remote_path = f"{REMOTE_BASE}/{rel_path}"
    print(f"  Uploading {rel_path}...")
    sftp.put(local_path, remote_path)
    print(f"    ✓ Done")

sftp.close()
transport.close()
print("\nAll files uploaded!")

print("Clearing all caches...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
cmds = [
    f'cd {REMOTE_BASE}/core && php artisan view:clear',
    f'cd {REMOTE_BASE}/core && php artisan cache:clear',
    f'rm -rf {REMOTE_BASE}/core/storage/framework/views/*',
]
for cmd in cmds:
    stdin, stdout, stderr = ssh.exec_command(cmd)
    out = stdout.read().decode().strip()
    if out: print(f"  {out}")
ssh.close()
print("Done! All caches cleared.")
