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

# Show all tables 
print("=== ALL TABLES ===")
print(query("SHOW TABLES"))

# Check general_settings for razorpay keys
print("\n=== general_settings with razorpay ===")
print(query("SELECT * FROM general_settings WHERE slug LIKE '%razorpay%' OR value LIKE '%razorpay%'"))

# Check any settings tables
print("\n=== admin_setting / system_settings ===")
print(query("SELECT * FROM admin_settings WHERE slug LIKE '%razorpay%' OR key_name LIKE '%razorpay%' LIMIT 10 2>/dev/null") or "no admin_settings table")

# Now find all .php files in admin controllers that handle payment gateway saving
stdin, stdout, stderr = ssh.exec_command(
    f'grep -rn "razorpay\|RAZORPAY" {REMOTE_BASE}/core/app/Http/Controllers/Admin/ --include="*.php" -l 2>/dev/null'
)
print("\n=== Admin controllers with razorpay ===")
admin_files = stdout.read().decode().strip()
print(admin_files)

# Read the payment gateway admin controller
for f in admin_files.split('\n')[:3]:
    if f.strip():
        stdin, stdout, stderr = ssh.exec_command(f'grep -n "razorpay\|RAZORPAY\|gateway_parameter\|key_id\|key_secret\|.env\|putenv" {f.strip()} | head -30')
        print(f"\n=== {f.strip()} ===")
        print(stdout.read().decode())

ssh.close()
