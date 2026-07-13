import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('147.93.100.120', port=65002, username='u707957660', password='DummyPW@123')

code = """<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\\Contracts\\Console\\Kernel::class);
$kernel->bootstrap();

use App\\Models\\OwnerSubscription;

$s = OwnerSubscription::with('businessPlan')->find(1);
$planModes = @$s->businessPlan->modes;
echo "Type of planModes: " . gettype($planModes) . "\n";
if (is_array($planModes)) {
    echo "Is Array with count: " . count($planModes) . "\n";
    print_r($planModes);
} elseif (is_string($planModes)) {
    echo "Is String: " . $planModes . "\n";
    $decoded = json_decode($planModes, true);
    echo "Decoded type: " . gettype($decoded) . "\n";
    print_r($decoded);
} else {
    echo "Other type: " . var_export($planModes, true) . "\n";
}
"""

sftp = paramiko.SFTPClient.from_transport(ssh.get_transport())
with sftp.file('domains/pixelgo.live/public_html/core/test_modes_temp.php', 'w') as f:
    f.write(code)
sftp.close()

stdin, stdout, stderr = ssh.exec_command('cd domains/pixelgo.live/public_html/core && php test_modes_temp.php && rm test_modes_temp.php')
print(stdout.read().decode())
print(stderr.read().decode())
ssh.close()
