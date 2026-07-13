import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

local_path = os.path.join(LOCAL_DIR, 'core', 'resources', 'views', 'templates', 'basic', 'home.blade.php')
remote_path = f'{REMOTE_BASE}/core/resources/views/templates/basic/home.blade.php'

print("Uploading restored home.blade.php via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)
sftp.put(local_path, remote_path)
sftp.close()
transport.close()

print("Clearing view cache via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
cmd = f'cd {REMOTE_BASE}/core && php artisan view:clear && php artisan cache:clear'
stdin, stdout, stderr = ssh.exec_command(cmd)
print("OUT:", stdout.read().decode())
ssh.close()
print("home.blade.php reverted successfully on remote server!")
