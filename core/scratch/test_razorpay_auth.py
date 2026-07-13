import paramiko
import requests

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Get the exact key and secret from .env (no truncation)
stdin, stdout, stderr = ssh.exec_command(
    f'grep "RAZORPAY_KEY\|RAZORPAY_SECRET" {REMOTE_BASE}/core/.env | cat'
)
env_lines = stdout.read().decode().strip()
print("=== Raw .env RAZORPAY lines ===")
print(repr(env_lines))

# Parse key and secret
rzp_key = ''
rzp_secret = ''
for line in env_lines.split('\n'):
    line = line.strip()
    if line.startswith('RAZORPAY_KEY='):
        rzp_key = line.split('=', 1)[1].strip()
    elif line.startswith('RAZORPAY_SECRET='):
        rzp_secret = line.split('=', 1)[1].strip()

print(f"\nKey: '{rzp_key}' (len={len(rzp_key)})")
print(f"Secret: '{rzp_secret}' (len={len(rzp_secret)})")

# Test credentials directly against Razorpay API
print("\n=== Testing Razorpay API authentication ===")
try:
    resp = requests.get(
        'https://api.razorpay.com/v1/orders',
        auth=(rzp_key, rzp_secret),
        params={'count': 1},
        timeout=10
    )
    print(f"Status: {resp.status_code}")
    data = resp.json()
    if resp.status_code == 200:
        print("SUCCESS - credentials are VALID")
    elif resp.status_code == 401:
        print(f"AUTHENTICATION FAILED: {data}")
    else:
        print(f"Response: {data}")
except Exception as e:
    print(f"Error: {e}")

# Also check how the Razorpay payment controller uses the key
stdin, stdout, stderr = ssh.exec_command(
    f'find {REMOTE_BASE}/core/app -name "*.php" | xargs grep -l "razorpay\|Razorpay" 2>/dev/null | head -10'
)
print("\n=== PHP files using Razorpay ===")
files = stdout.read().decode().strip()
print(files)

# Check the main razorpay payment handler
stdin, stdout, stderr = ssh.exec_command(
    f'grep -rn "createOrder\|razorpay_key\|RAZORPAY_KEY\|config.*razorpay\|Api(" {REMOTE_BASE}/core/app/Http/Controllers/ | grep -i razor | head -20'
)
print("\n=== Razorpay API usage in controllers ===")
print(stdout.read().decode())

ssh.close()
