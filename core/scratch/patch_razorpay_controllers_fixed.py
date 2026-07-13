import paramiko
import os
import re

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

controllers = [
    'core/app/Http/Controllers/Gateway/BookingPaymentController.php',
    'core/app/Http/Controllers/Gateway/PaymentController.php',
    'core/app/Http/Controllers/EventPaymentController.php',
    'core/app/Http/Controllers/Guest/RestaurantController.php'
]

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

def patch_controller(file_path):
    print(f"Processing {file_path}...")
    remote_path = f"{REMOTE_BASE}/{file_path}"
    local_path = os.path.join(LOCAL_DIR, "scratch", os.path.basename(file_path))
    
    sftp.get(remote_path, local_path)
    
    with open(local_path, 'r', encoding='utf-8') as f:
        content = f.read()
        
    new_auth_logic = r"""
        // Fetch keys from Database (Super Admin settings)
        $key = null;
        $secret = null;
        try {
            $razorpayGateway = \App\Models\GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('alias', 'razorpay');
            })->first();

            if ($razorpayGateway && $razorpayGateway->gateway_parameter) {
                $razorAcc = json_decode($razorpayGateway->gateway_parameter);
                $key = $razorAcc->key_id ?? null;
                $secret = $razorAcc->key_secret ?? null;
            }
        } catch (\Exception $e) {
            // Ignore DB errors in constructor
        }

        // Fallback to .env if DB not configured
        if (!$key || !$secret) {
            $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY', '')));
            $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET', '')));
        }
"""
    # Replace backslashes in replacement string so re.sub doesn't treat them as escapes
    new_auth_logic = new_auth_logic.replace('\\', '\\\\')
    
    pattern1 = r"\$key\s*=\s*config\('razorpay\.key',\s*env\('RAZORPAY_KEY'\)\);[\s\n]*\$secret\s*=\s*config\('razorpay\.secret',\s*env\('RAZORPAY_SECRET'\)\);"
    pattern2 = r"\$key\s*=\s*trim\(\(string\)\s*\(\s*config\('razorpay\.key'\)\s*\?:\s*env\('RAZORPAY_KEY',\s*''\)\s*\)\);[\s\n]*\$secret\s*=\s*trim\(\(string\)\s*\(\s*config\('razorpay\.secret'\)\s*\?:\s*env\('RAZORPAY_SECRET',\s*''\)\s*\)\);"
    
    content = re.sub(pattern1, new_auth_logic, content)
    content = re.sub(pattern2, new_auth_logic, content)
    
    inline_replacement = r"((\App\Models\GatewayCurrency::whereHas('method', function($q){$q->where('alias','razorpay');})->first()) ? (json_decode(\App\Models\GatewayCurrency::whereHas('method', function($q){$q->where('alias','razorpay');})->first()->gateway_parameter)->key_id ?? config('razorpay.key', env('RAZORPAY_KEY'))) : config('razorpay.key', env('RAZORPAY_KEY')))"
    inline_replacement = inline_replacement.replace('\\', '\\\\')
    
    content = re.sub(r"config\('razorpay\.key',\s*env\('RAZORPAY_KEY'\)\)", inline_replacement, content)
    content = re.sub(r"config\('razorpay\.key',\s*env\('RAZORPAY_KEY',\s*''\)\)", inline_replacement, content)
    
    with open(local_path, 'w', encoding='utf-8') as f:
        f.write(content)
        
    sftp.put(local_path, remote_path)
    print("Done.\n")

for ctrl in controllers:
    try:
        patch_controller(ctrl)
    except Exception as e:
        print(f"Error patching {ctrl}: {e}")

sftp.close()
transport.close()

print("Clearing cache...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan cache:clear && php artisan config:clear')
ssh.close()
print("All done!")
