import paramiko
import os
import re

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'F:\Codes\WIP\hotel'

# Controllers to update
controllers = [
    'core/app/Http/Controllers/Gateway/BookingPaymentController.php',
    'core/app/Http/Controllers/Gateway/PaymentController.php',
    'core/app/Http/Controllers/EventPaymentController.php',
    'core/app/Http/Controllers/Guest/RestaurantController.php'
]

# We need to download them, patch them, and upload them back.

print("Connecting via SFTP...")
transport = paramiko.Transport((HOST, PORT))
transport.connect(username=USER, password=PASS)
sftp = paramiko.SFTPClient.from_transport(transport)

def patch_controller(file_path):
    print(f"Processing {file_path}...")
    remote_path = f"{REMOTE_BASE}/{file_path}"
    local_path = os.path.join(LOCAL_DIR, "scratch", os.path.basename(file_path))
    
    # Download
    sftp.get(remote_path, local_path)
    
    with open(local_path, 'r', encoding='utf-8') as f:
        content = f.read()
        
    # Standard replacement block
    new_auth_logic = """
        // Fetch keys from Database (Super Admin settings)
        $key = null;
        $secret = null;
        try {
            $razorpayGateway = \\App\\Models\\GatewayCurrency::whereHas('method', function ($gate) {
                $gate->where('alias', 'razorpay');
            })->first();

            if ($razorpayGateway && $razorpayGateway->gateway_parameter) {
                $razorAcc = json_decode($razorpayGateway->gateway_parameter);
                $key = $razorAcc->key_id ?? null;
                $secret = $razorAcc->key_secret ?? null;
            }
        } catch (\\Exception $e) {
            // Ignore DB errors in constructor
        }

        // Fallback to .env if DB not configured
        if (!$key || !$secret) {
            $key = trim((string) (config('razorpay.key') ?: env('RAZORPAY_KEY', '')));
            $secret = trim((string) (config('razorpay.secret') ?: env('RAZORPAY_SECRET', '')));
        }
"""
    
    # We want to replace the key/secret fetching in the __construct or any other place it happens
    # Specifically looking for: $key = config('razorpay.key', env('RAZORPAY_KEY'));
    
    # Patch 1: EventPaymentController & RestaurantController & BookingPaymentController
    pattern1 = r"\$key\s*=\s*config\('razorpay\.key',\s*env\('RAZORPAY_KEY'\)\);[\s\n]*\$secret\s*=\s*config\('razorpay\.secret',\s*env\('RAZORPAY_SECRET'\)\);"
    
    # Patch 2: PaymentController
    pattern2 = r"\$key\s*=\s*trim\(\(string\)\s*\(\s*config\('razorpay\.key'\)\s*\?:\s*env\('RAZORPAY_KEY',\s*''\)\s*\)\);[\s\n]*\$secret\s*=\s*trim\(\(string\)\s*\(\s*config\('razorpay\.secret'\)\s*\?:\s*env\('RAZORPAY_SECRET',\s*''\)\s*\)\);"
    
    # Patch 3: RestaurantController verify method & PaymentController verifyRazorpayPayment
    pattern3 = r"\$key\s*=\s*config\('razorpay\.key',\s*env\('RAZORPAY_KEY'\)\);[\s\n]*\$secret\s*=\s*config\('razorpay\.secret',\s*env\('RAZORPAY_SECRET'\)\);"
    
    content = re.sub(pattern1, new_auth_logic, content)
    content = re.sub(pattern2, new_auth_logic, content)
    
    # Also need to fix verify() methods where it might re-fetch
    # Example in RestaurantController line 204 & 223: 'razorpay_key' => config('razorpay.key', env('RAZORPAY_KEY'))
    # BookingPaymentController line 132 & 145
    # Let's replace those with a function call or just use the class property if possible
    # Wait, they just return the key to the frontend.
    
    # Let's add a helper function `getRazorpayKey()` and `getRazorpaySecret()` globally?
    # No, let's just do a simple replacement for the inline ones.
    
    inline_key = r"config\('razorpay\.key'(?:,\s*env\('RAZORPAY_KEY'\))?\)"
    # We can replace this with our DB lookup, but it's inline. 
    # Better to just use $this->razorpay ? Wait, Razorpay API doesn't expose the key.
    # I will replace the inline ones with:
    # (\\App\\Models\\GatewayCurrency::whereHas('method', fn($q)=>$q->where('alias','razorpay'))->first() ? json_decode(\\App\\Models\\GatewayCurrency::whereHas('method', fn($q)=>$q->where('alias','razorpay'))->first()->gateway_parameter)->key_id : config('razorpay.key', env('RAZORPAY_KEY')))
    
    inline_replacement = "((\\App\\Models\\GatewayCurrency::whereHas('method', function(\\$q){\\$q->where('alias','razorpay');})->first()) ? (json_decode(\\App\\Models\\GatewayCurrency::whereHas('method', function(\\$q){\\$q->where('alias','razorpay');})->first()->gateway_parameter)->key_id ?? config('razorpay.key', env('RAZORPAY_KEY'))) : config('razorpay.key', env('RAZORPAY_KEY')))"
    
    content = re.sub(r"config\('razorpay\.key',\s*env\('RAZORPAY_KEY'\)\)", inline_replacement, content)
    content = re.sub(r"config\('razorpay\.key',\s*env\('RAZORPAY_KEY',\s*''\)\)", inline_replacement, content)
    
    with open(local_path, 'w', encoding='utf-8') as f:
        f.write(content)
        
    print(f"Uploading patched {file_path}...")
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
