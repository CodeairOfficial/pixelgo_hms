import paramiko
import os

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

file_to_deploy = 'landing2.html'

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

local_path = os.path.join(LOCAL_DIR, file_to_deploy)
remote_path = f"{REMOTE_BASE}/{file_to_deploy}"

print(f"Deploying {file_to_deploy}...")
sftp.put(local_path, remote_path)
print("Done.")

sftp.close()
transport.close()
