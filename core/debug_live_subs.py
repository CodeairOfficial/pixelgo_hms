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

echo "--- CHECKING ALL OWNER SUBSCRIPTIONS IN DB ---\n";
foreach (OwnerSubscription::with('businessPlan')->get() as $s) {
    $plan = $s->businessPlan;
    $pName = $plan ? $plan->name : 'No Plan';
    $pModes = $plan ? $plan->modes : 'No Plan Modes';
    $pModesStr = is_array($pModes) ? json_encode($pModes) : (string)$pModes;
    $sModesStr = is_array($s->modes) ? json_encode($s->modes) : (string)$s->modes;
    echo "Sub ID: {$s->id} | Owner ID: {$s->owner_id} | PlanID: {$s->business_plan_id} ({$pName}) | PlanModes: {$pModesStr} | SubModes: {$sModesStr}\n";
}

echo "\n--- CHECKING ALL BUSINESS PLANS ---\n";
foreach (BusinessPlan::all() as $p) {
    $mStr = is_array($p->modes) ? json_encode($p->modes) : (string)$p->modes;
    echo "Plan ID: {$p->id} | Name: {$p->name} | Modes: {$mStr} | Raw Modes: " . $p->getRawOriginal('modes') . "\n";
}
"""

sftp = paramiko.SFTPClient.from_transport(ssh.get_transport())
with sftp.file('domains/pixelgo.live/public_html/core/debug_subs_temp.php', 'w') as f:
    f.write(code)
sftp.close()

stdin, stdout, stderr = ssh.exec_command('cd domains/pixelgo.live/public_html/core && php debug_subs_temp.php && rm debug_subs_temp.php')
print(stdout.read().decode())
print(stderr.read().decode())
ssh.close()
