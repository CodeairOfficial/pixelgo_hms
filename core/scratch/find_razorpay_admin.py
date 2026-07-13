import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Let's search the whole codebase for "razorpay" to find where it's being configured
stdin, stdout, stderr = ssh.exec_command(
    f'grep -rn "razorpay" {REMOTE_BASE}/core/app/Http/Controllers/Admin/ --include="*.php" | head -n 30'
)
print("=== Admin Controllers containing 'razorpay' ===")
print(stdout.read().decode())

# Check the models
stdin, stdout, stderr = ssh.exec_command(
    f'grep -rn "Razorpay" {REMOTE_BASE}/core/app/Models/ --include="*.php" | head -n 30'
)
print("\\n=== Models containing 'Razorpay' ===")
print(stdout.read().decode())

# Check how the ProcessController is getting the keys exactly
stdin, stdout, stderr = ssh.exec_command(
    f'cat {REMOTE_BASE}/core/app/Http/Controllers/Gateway/Razorpay/ProcessController.php | grep -n "gateway_parameter\|key_id\|key_secret"'
)
print("\\n=== ProcessController.php grep ===")
print(stdout.read().decode())


ssh.close()
