import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Check what blade views are cached
stdin, stdout, stderr = ssh.exec_command(
    f'ls -la {REMOTE_BASE}/core/storage/framework/views/ | wc -l'
)
print("=== Number of cached views ===")
print(stdout.read().decode())

# Find the cached subscription view (it will have the rendered JS)
stdin, stdout, stderr = ssh.exec_command(
    f'ls -lt {REMOTE_BASE}/core/storage/framework/views/ | head -5'
)
print("\n=== Most recently cached views ===")
print(stdout.read().decode())

# Get the most recent cached view and search for the JS
stdin, stdout, stderr = ssh.exec_command(
    f'ls -t {REMOTE_BASE}/core/storage/framework/views/ | head -1'
)
latest_file = stdout.read().decode().strip()
print(f"Latest cached view: {latest_file}")

if latest_file:
    stdin, stdout, stderr = ssh.exec_command(
        f'grep -n "allPlans\|calc-app-card\|calcOutletsInput\|btnMinusOutlet\|btnPlusOutlet" {REMOTE_BASE}/core/storage/framework/views/{latest_file} | head -30'
    )
    print("\n=== Search in latest cached view ===")
    print(stdout.read().decode())

# Check the actual blade file currently on server (key section)
stdin, stdout, stderr = ssh.exec_command(
    f'grep -n "cursor-pointer\|pointer-events\|calc-app-card" {REMOTE_BASE}/core/resources/views/owner/subscriptions/index.blade.php | head -20'
)
print("\n=== cursor-pointer usage in blade ===")
print(stdout.read().decode())

# Check if there's any z-index or overlay element blocking clicks
stdin, stdout, stderr = ssh.exec_command(
    f'grep -n "position-absolute\|z-index\|overlay\|backdrop" {REMOTE_BASE}/core/resources/views/owner/subscriptions/index.blade.php | head -20'
)
print("\n=== z-index / overlay elements ===")
print(stdout.read().decode())

ssh.close()
