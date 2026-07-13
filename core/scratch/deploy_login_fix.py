import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

file_path = 'core/app/Http/Controllers/Owner/Auth/LoginController.php'

print("Connecting via SFTP...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
sftp = ssh.open_sftp()

local_path = f'F:/Codes/WIP/hotel/{file_path}'
remote_path = f'{REMOTE_BASE}/{file_path}'
print(f"Deploying {file_path}...")
sftp.put(local_path, remote_path)

sftp.close()
ssh.close()
print("SUCCESS: LoginController deployed successfully!")
