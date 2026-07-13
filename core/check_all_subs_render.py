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

foreach (OwnerSubscription::with('businessPlan')->orderBy('id', 'desc')->get() as $s) {
    $planName = @$s->businessPlan->name ?: (@$s->plan_name ?: 'Hotel Pro');
    $planModes = @$s->businessPlan->modes;
    if (!$planModes && @$s->modes) {
        $planModes = $s->modes;
    }
    if (!$planModes && @$s->mode && $s->mode !== '') {
        $planModes = [$s->mode];
    }
    if (!$planModes || (is_array($planModes) && count($planModes) === 0)) {
        $planModes = ['hotel'];
    }
    if (is_string($planModes)) {
        $planModes = json_decode($planModes, true) ?? ['hotel'];
    }
    echo "SubID: {$s->id} | OwnerID: {$s->owner_id} | PlanName: {$planName} | PlanModes type: " . gettype($planModes) . " | Modes: " . json_encode($planModes) . "\n";
}
"""

sftp = paramiko.SFTPClient.from_transport(ssh.get_transport())
with sftp.file('domains/pixelgo.live/public_html/core/test_all_temp.php', 'w') as f:
    f.write(code)
sftp.close()

stdin, stdout, stderr = ssh.exec_command('cd domains/pixelgo.live/public_html/core && php test_all_temp.php && rm test_all_temp.php')
print(stdout.read().decode())
print(stderr.read().decode())
ssh.close()
