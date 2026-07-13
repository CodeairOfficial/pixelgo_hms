import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

f = 'core/database/migrations/2026_07_13_000002_add_india_gst_engine_fields.php'

print("Connecting via SFTP...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
sftp = ssh.open_sftp()

local_path = f'F:/Codes/WIP/hotel/{f}'
remote_path = f'{REMOTE_BASE}/{f}'
print(f"Deploying {f}...")
sftp.put(local_path, remote_path)

print("Running migration on server...")
# Run artisan migrate with --force
stdin, stdout, stderr = ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan migrate --force --path=database/migrations/2026_07_13_000002_add_india_gst_engine_fields.php')
out = stdout.read().decode()
err = stderr.read().decode()
print("STDOUT:")
print(out)
print("STDERR:")
print(err)

sftp.close()
ssh.close()
print("Migration deployment script completed.")
