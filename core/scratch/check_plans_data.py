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

# 1. Check what data the plans table has
stdin, stdout, stderr = ssh.exec_command(
    f'cd {REMOTE_BASE}/core && php artisan tinker --execute="echo json_encode(\\\\App\\\\Models\\\\BusinessPlan::all([\'id\',\'name\',\'base_price\',\'additional_outlet_price\',\'billing_cycle\',\'status\'])->toArray());"'
)
out = stdout.read().decode()
err = stderr.read().decode()
print("=== BusinessPlan data ===")
print(out)
if err:
    print("ERR:", err[:500])

# 2. Check if BusinessPlan is the right model or if it's Plan model
stdin, stdout, stderr = ssh.exec_command(
    f'cd {REMOTE_BASE}/core && php artisan tinker --execute="echo \\\\App\\\\Models\\\\Plan::all([\'id\',\'name\',\'base_price\',\'additional_outlet_price\',\'billing_cycle\',\'status\'])->count();"'
)
out2 = stdout.read().decode()
print("\n=== Plan model count ===")
print(out2)

# 3. Check the subscription controller to see what $availablePlans is
stdin, stdout, stderr = ssh.exec_command(
    f'grep -n "availablePlans" {REMOTE_BASE}/core/app/Http/Controllers/Owner/SubscriptionController.php | head -20'
)
print("\n=== $availablePlans in controller ===")
print(stdout.read().decode())

# 4. Check CSS on production - does calc-app-card exist?
stdin, stdout, stderr = ssh.exec_command(
    f'grep -n "calc-app-card\|cursor-pointer\|pointer-events" {REMOTE_BASE}/core/public/assets/owner/css/app.css | head -20'
)
print("\n=== calc-app-card in app.css ===")
print(stdout.read().decode())

ssh.close()
