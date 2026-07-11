import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_PHP = r'f:\Codes\WIP\hotel\scratch\remote_safe_setup.php'
REMOTE_PHP = f'{REMOTE_BASE}/core/remote_safe_setup.php'

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)
sftp.put(LOCAL_PHP, REMOTE_PHP)
sftp.close()
transport.close()
print("Uploaded remote_safe_setup.php via SFTP!")

print("Executing PHP script via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

stdin, stdout, stderr = ssh.exec_command(f'cd {REMOTE_BASE}/core && php remote_safe_setup.php')
print(stdout.read().decode())
err = stderr.read().decode()
if err:
    print("stderr:", err)

print("Clearing view and cache...")
ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan view:clear')
ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan cache:clear')
ssh.exec_command(f'cd {REMOTE_BASE}/core && rm -f remote_safe_setup.php')
ssh.close()
print("Clean safe setup complete!")
