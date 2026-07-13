import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

migration_file = 'core/database/migrations/2026_07_13_000001_add_upi_fields_to_owners_and_outlets.php'

print("Connecting via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

print("Opening SFTP...")
sftp = ssh.open_sftp()

local_path = f'F:/Codes/WIP/hotel/{migration_file}'
remote_path = f'{REMOTE_BASE}/{migration_file}'
print(f"Deploying {migration_file}...")
sftp.put(local_path, remote_path)
sftp.close()

print("Running specific migration on Hostinger...")
stdin, stdout, stderr = ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000001_add_upi_fields_to_owners_and_outlets.php --force')
out = stdout.read().decode()
err = stderr.read().decode()

print("Output:")
print(out)
if err:
    print("Error:")
    print(err)

ssh.close()
print("Migration process complete!")
