import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

php_script = """<?php
$app = require '/home/u707957660/domains/pixelgo.live/public_html/core/bootstrap/app.php';
$kernel = $app->make(Illuminate\\Contracts\\Http\\Kernel::class);
$kernel->bootstrap();

$gc = \\App\\Models\\GatewayCurrency::whereHas('method', function ($q) {
    $q->where('alias', 'razorpay');
})->first();

if ($gc) {
    echo "Found GatewayCurrency ID: " . $gc->id . "\\n";
    echo "Params: " . $gc->gateway_parameter . "\\n";
} else {
    echo "GatewayCurrency for Razorpay not found!\\n";
}
"""

stdin, stdout, stderr = ssh.exec_command(f'cat > {REMOTE_BASE}/core/scratch_test_gc.php', get_pty=True)
stdin.write(php_script)
stdin.close()

stdin, stdout, stderr = ssh.exec_command(
    f'cd {REMOTE_BASE}/core && php scratch_test_gc.php'
)
print("=== Output ===")
print(stdout.read().decode())
print(stderr.read().decode())

ssh.close()
