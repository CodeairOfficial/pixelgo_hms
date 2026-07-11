import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'f:\Codes\WIP\hotel'

files_to_upload = [
    ('core/resources/views/templates/basic/layouts/marketing.blade.php', 'core/resources/views/templates/basic/layouts/marketing.blade.php'),
    ('core/resources/views/templates/basic/contact.blade.php', 'core/resources/views/templates/basic/contact.blade.php'),
    ('core/resources/views/templates/basic/blog/detail.blade.php', 'core/resources/views/templates/basic/blog/detail.blade.php'),
]

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

for local_rel, remote_rel in files_to_upload:
    local_path = os.path.join(LOCAL_DIR, local_rel.replace('/', '\\'))
    remote_path = f"{REMOTE_BASE}/{remote_rel}"
    print(f"Uploading {local_rel}...")
    sftp.put(local_path, remote_path)

sftp.close()
transport.close()
print("All files uploaded!")

print("Clearing view cache via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
stdin, stdout, stderr = ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan view:clear && php artisan cache:clear')
print(stdout.read().decode())
err = stderr.read().decode()
if err: print("stderr:", err)
ssh.close()
print("Done!")
