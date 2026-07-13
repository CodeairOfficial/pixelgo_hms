import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

files = [
    'core/app/Http/Controllers/Api/Owner/Bar/BarOrderController.php',
    'core/resources/views/owner/bar/pos/index.blade.php'
]

print("Connecting via SFTP...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
sftp = ssh.open_sftp()

for f in files:
    local_path = f'F:/Codes/WIP/hotel/{f}'
    remote_path = f'{REMOTE_BASE}/{f}'
    print(f"Deploying {f}...")
    sftp.put(local_path, remote_path)

sftp.close()
ssh.close()
print("SUCCESS: Bar POS deployed successfully!")
