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
use App\\Models\\BusinessPlan;

$owner = \\App\\Models\\Owner::find(23);
if ($owner) {
    auth('owner')->login($owner);
}

$subscriptions = OwnerSubscription::where('owner_id', 23)->with('businessPlan')->orderBy('id', 'desc')->get();
$availablePlans = BusinessPlan::where('status', 1)->orderBy('id', 'desc')->get();
$pageTitle = 'My Subscriptions';

$html = view('owner.subscriptions.index', compact('pageTitle', 'subscriptions', 'availablePlans'))->render();
if (strpos($html, 'mode-badge') !== false) {
    echo "SUCCESS: mode-badge found in rendered HTML!\n";
    // print snippet around first mode-badge
    $pos = strpos($html, 'mode-badge');
    echo substr($html, max(0, $pos - 50), 200) . "\n";
} else {
    echo "ERROR: mode-badge not found in HTML\n";
}

if (strpos($html, 'My Active Subscriptions') !== false) {
    echo "WARNING: My Active Subscriptions still found in HTML!\n";
} else {
    echo "SUCCESS: My Active Subscriptions removed cleanly!\n";
}
"""

sftp = paramiko.SFTPClient.from_transport(ssh.get_transport())
with sftp.file('domains/pixelgo.live/public_html/core/test_render_temp.php', 'w') as f:
    f.write(code)
sftp.close()

stdin, stdout, stderr = ssh.exec_command('cd domains/pixelgo.live/public_html/core && php test_render_temp.php && rm test_render_temp.php')
print(stdout.read().decode())
print(stderr.read().decode())
ssh.close()
