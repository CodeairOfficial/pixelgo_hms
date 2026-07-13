import paramiko
import os

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

# Files to deploy
files = [
    ('landing2.html', f"{REMOTE_BASE}/landing2.html"),
    ('core/resources/views/templates/basic/home.blade.php', f"{REMOTE_BASE}/core/resources/views/templates/basic/home.blade.php")
]

for local_rel, remote_rel in files:
    local_path = os.path.join(LOCAL_DIR, local_rel.replace('/', '\\'))
    print(f"Deploying {local_rel} to {remote_rel}...")
    sftp.put(local_path, remote_rel)

print("SUCCESS: Homepage and Laravel views deployed successfully!")

sftp.close()
transport.close()
