import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Check .env for razorpay keys
stdin, stdout, stderr = ssh.exec_command(
    f'grep -i "RAZORPAY" {REMOTE_BASE}/core/.env'
)
print("=== RAZORPAY keys in .env ===")
print(stdout.read().decode())

# Check what the config/razorpay.php resolves to
stdin, stdout, stderr = ssh.exec_command(
    f'cat {REMOTE_BASE}/core/config/razorpay.php'
)
print("\n=== config/razorpay.php ===")
print(stdout.read().decode())

# Check the gateway table to see what keys are stored in DB
stdin, stdout, stderr = ssh.exec_command(
    f'cd {REMOTE_BASE}/core && php artisan tinker --execute="'
    r"$gw = \App\Models\Gateway::where('alias','razorpay')->orWhere('name','like','%razorpay%')->orWhere('alias','like','%razor%')->first(); if(\$gw) { \$info = \$gw->parameters ?? \$gw->gateway_parameters ?? null; echo 'GW found: '.\$gw->name.' alias='.\$gw->alias.' | params: '.json_encode(\$info); } else { echo 'No razorpay gateway found'; echo ' | Available: '.json_encode(\App\Models\Gateway::pluck('alias','name')); }"
    '"'
)
print("\n=== Gateway model lookup ===")
print(stdout.read().decode())
print(stderr.read().decode()[:300])

ssh.close()
