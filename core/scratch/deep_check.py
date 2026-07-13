import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Use php artisan to render the view and capture JS output
php_code = r"""
$app = require '/home/u707957660/domains/pixelgo.live/public_html/core/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

// Load plans
$plans = App\Models\BusinessPlan::where('status',1)->orderBy('id')->get();
echo "PLANS COUNT: " . $plans->count() . "\n";

// Simulate the allPlans JS output 
foreach ($plans->unique('name') as $p) {
    echo "id=" . $p->id . " name=" . $p->name . " base=" . $p->base_price . " add=" . $p->additional_outlet_price . " cycle=" . $p->billing_cycle . "\n";
}
"""

stdin, stdout, stderr = ssh.exec_command(
    f'php -r "{php_code}" 2>&1'
)
print("=== Plan check via PHP ===")
print(stdout.read().decode())
print(stderr.read().decode())

# Also dump the actual stack('script') section from the cached view
stdin, stdout, stderr = ssh.exec_command(
    f'ls -t {REMOTE_BASE}/core/storage/framework/views/ | xargs -I{{}} grep -l "allPlans\|calcOutletsInput" {REMOTE_BASE}/core/storage/framework/views/{{}} 2>/dev/null | head -3'
)
print("\n=== Cached views with allPlans ===")
files = stdout.read().decode().strip()
print(files)

if files:
    first_file = files.split('\n')[0].strip()
    stdin, stdout, stderr = ssh.exec_command(
        f'grep -n "allPlans\|btnMinusOutlet\|calcOutletsInput" {first_file} | head -20'
    )
    print(f"\n=== Relevant lines in {first_file} ===")
    print(stdout.read().decode())

# MOST IMPORTANTLY - check app.css for pointer-events:none on divs
stdin, stdout, stderr = ssh.exec_command(
    f'grep -n -B2 "pointer-events: none" {REMOTE_BASE}/core/public/assets/owner/css/app.css | head -30'
)
print("\n=== pointer-events:none in app.css ===")
print(stdout.read().decode())

ssh.close()
