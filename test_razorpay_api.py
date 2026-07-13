import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('147.93.100.120', port=65002, username='u707957660', password='DummyPW@123')

# Write a temp PHP script on server, run it, then delete
php_script = r'''<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$key = config('razorpay.key');
$secret = config('razorpay.secret');
echo "Key: " . $key . "\n";
echo "Secret: " . $secret . "\n";

try {
    $api = new Razorpay\Api\Api($key, $secret);
    $order = $api->order->create([
        'receipt' => 'test_' . time(),
        'amount' => 10000,
        'currency' => 'INR'
    ]);
    echo "SUCCESS - Order ID: " . $order->id . "\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "CODE: " . $e->getCode() . "\n";
}
'''

# Upload script
transport = paramiko.Transport(('147.93.100.120', 65002))
transport.connect(username='u707957660', password='DummyPW@123')
sftp = paramiko.SFTPClient.from_transport(transport)
remote_path = 'domains/pixelgo.live/public_html/core/test_razorpay.php'
with sftp.open(remote_path, 'w') as f:
    f.write(php_script)
sftp.close()
transport.close()

# Run the script
stdin, stdout, stderr = ssh.exec_command(f'cd domains/pixelgo.live/public_html/core && php test_razorpay.php && rm test_razorpay.php')
print("OUT:", stdout.read().decode())
print("ERR:", stderr.read().decode())
ssh.close()
