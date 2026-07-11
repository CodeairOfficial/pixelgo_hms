import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

print("Connecting via SSH to Hostinger...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

print("Checking migrate status...")
stdin, stdout, stderr = ssh.exec_command(f'cd {REMOTE_BASE}/core && php artisan migrate --status')
print(stdout.read().decode())
print(stderr.read().decode())

print("\nChecking if tables exist directly...")
php_check = """php -r '
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
echo "contact_submissions exists: " . (Schema::hasTable("contact_submissions") ? "YES" : "NO") . "\n";
echo "blog_posts exists: " . (Schema::hasTable("blog_posts") ? "YES" : "NO") . "\n";
if (Schema::hasTable("blog_posts")) {
    echo "blog_posts count: " . DB::table("blog_posts")->count() . "\n";
}
'
"""
stdin, stdout, stderr = ssh.exec_command(f'cd {REMOTE_BASE}/core && {php_check}')
print(stdout.read().decode())
print(stderr.read().decode())

ssh.close()
