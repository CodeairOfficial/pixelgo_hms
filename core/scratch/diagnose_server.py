import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

print("Connecting via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# 1. Check what PHP version is running
stdin, stdout, stderr = ssh.exec_command('php -v | head -1')
print("PHP:", stdout.read().decode().strip())

# 2. Check the actual blade file on server - look at the JS section around line 830-870
stdin, stdout, stderr = ssh.exec_command(
    f'sed -n "830,880p" {REMOTE_BASE}/core/resources/views/owner/subscriptions/index.blade.php'
)
print("\n=== Blade JS (lines 830-880) on SERVER ===")
print(stdout.read().decode())

# 3. Check for any cached views related to subscriptions
stdin, stdout, stderr = ssh.exec_command(
    f'ls -la {REMOTE_BASE}/core/storage/framework/views/ | grep -i sub | head -10'
)
print("\n=== Cached subscription views ===")
print(stdout.read().decode())

# 4. Check PHP error log
stdin, stdout, stderr = ssh.exec_command(
    f'tail -30 {REMOTE_BASE}/core/storage/logs/laravel.log 2>/dev/null || echo "No log file"'
)
print("\n=== Last 30 lines of Laravel log ===")
print(stdout.read().decode())

ssh.close()
