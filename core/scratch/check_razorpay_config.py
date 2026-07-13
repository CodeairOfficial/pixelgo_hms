import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('147.93.100.120', port=65002, username='u707957660', password='DummyPW@123')

cmd = """cd domains/pixelgo.live/public_html/core && php -r "
require 'vendor/autoload.php';
\\$app = require_once 'bootstrap/app.php';
\\$kernel = \\$app->make(Illuminate\\\\Contracts\\\\Console\\\\Kernel::class);
\\$kernel->bootstrap();
echo 'KEY: ' . config('razorpay.key') . PHP_EOL;
echo 'SECRET: ' . substr(config('razorpay.secret'), 0, 6) . '...' . PHP_EOL;
"
"""

stdin, stdout, stderr = ssh.exec_command(cmd)
print("OUT:", stdout.read().decode())
print("ERR:", stderr.read().decode())
ssh.close()
