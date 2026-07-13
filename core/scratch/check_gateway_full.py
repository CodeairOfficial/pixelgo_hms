import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
DB_USER = 'u707957660_hms'
DB_PASS = 'Qidz_9CpT3_nj5q'
DB_NAME = 'u707957660_hms'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

def query(sql):
    cmd = f"mysql -u{DB_USER} -p{DB_PASS} {DB_NAME} -e \"{sql}\" 2>/dev/null"
    stdin, stdout, stderr = ssh.exec_command(cmd)
    return stdout.read().decode()

# 1. Get gateway info
print("=== GATEWAYS (razorpay) ===")
print(query("SELECT id,name,alias FROM gateways WHERE alias='razorpay'"))

# 2. Get gateway_parameter JSON from gateway_currencies
print("\n=== GATEWAY_CURRENCIES for razorpay ===")
print(query("SELECT gc.id, gc.method_code, gc.currency, gc.gateway_parameter FROM gateway_currencies gc JOIN gateways g ON g.id=gc.method_code WHERE g.alias='razorpay'"))

# 3. Check EventPaymentController
stdin, stdout, stderr = ssh.exec_command(f'head -30 {REMOTE_BASE}/core/app/Http/Controllers/EventPaymentController.php')
print("\n=== EventPaymentController head ===")
print(stdout.read().decode())

# 4. Check RestaurantController head
stdin, stdout, stderr = ssh.exec_command(f'head -30 {REMOTE_BASE}/core/app/Http/Controllers/Guest/RestaurantController.php')
print("\n=== RestaurantController head ===")
print(stdout.read().decode())

# 5. Check razorpay view to see where key is used
stdin, stdout, stderr = ssh.exec_command(f'cat {REMOTE_BASE}/core/resources/views/owner/payment/razorpay.blade.php 2>/dev/null || echo NOT_FOUND')
print("\n=== razorpay.blade.php ===")
print(stdout.read().decode()[:1000])

ssh.close()
