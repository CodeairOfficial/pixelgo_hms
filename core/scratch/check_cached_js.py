import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

cached_file = f'{REMOTE_BASE}/core/storage/framework/views/dc7d1ae6f85a6f026482d26c9cb99241.php'

# Get the allPlans JS array rendered output
stdin, stdout, stderr = ssh.exec_command(
    f'sed -n "840,870p" {cached_file}'
)
print("=== allPlans JS in cached view (lines 840-870) ===")
print(stdout.read().decode())

# Get the click handler section
stdin, stdout, stderr = ssh.exec_command(
    f'sed -n "870,895p" {cached_file}'
)
print("\n=== click handler section (lines 870-895) ===")
print(stdout.read().decode())

# Check if the script tag opens properly just before allPlans
stdin, stdout, stderr = ssh.exec_command(
    f'sed -n "830,845p" {cached_file}'
)
print("\n=== Before allPlans (830-845) ===")
print(stdout.read().decode())

# Check master.blade.php on server - critical section
stdin, stdout, stderr = ssh.exec_command(
    f'sed -n "83,115p" {REMOTE_BASE}/core/resources/views/owner/layouts/master.blade.php'
)
print("\n=== master.blade.php lines 83-115 ON SERVER ===")
print(stdout.read().decode())

ssh.close()
