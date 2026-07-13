import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

print("Connecting to remote Hostinger server via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Let's get the last 500 lines of laravel.log
print("Fetching last 500 lines of laravel.log...")
cmd = f'tail -n 500 {REMOTE_BASE}/core/storage/logs/laravel.log'
stdin, stdout, stderr = ssh.exec_command(cmd)

log_output = stdout.read().decode('utf-8', errors='ignore')
ssh.close()

print("\n--- REMOTE LARAVEL LOGS ---")
print(log_output)
