import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_DIR = 'domains/pixelgo.live/public_html/core/storage/framework/views'

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

print(f"Listing files in {REMOTE_DIR}...")
try:
    files = sftp.listdir(REMOTE_DIR)
    for file in files:
        if file not in ['.', '..', '.gitignore']:
            file_path = f"{REMOTE_DIR}/{file}"
            print(f"Deleting cached view file: {file_path}")
            sftp.remove(file_path)
    print("SUCCESS: Laravel view cache successfully cleared on server!")
except Exception as e:
    print(f"Error or directory empty: {e}")

sftp.close()
transport.close()
