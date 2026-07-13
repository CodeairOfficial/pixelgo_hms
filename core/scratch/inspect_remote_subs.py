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

echo "--- OWNER SUBSCRIPTIONS ---\n";
foreach (OwnerSubscription::all() as $s) {
    echo "ID: {$s->id} | OwnerID: {$s->owner_id} | PlanID: {$s->business_plan_id} | Mode: {$s->mode} | Modes: " . json_encode($s->modes) . " | Price: {$s->price}\n";
    $p = $s->businessPlan;
    echo "   -> Linked Plan: " . ($p ? "{$p->id} ({$p->name}) | Modes: " . json_encode($p->modes) : "NULL (Plan deleted or invalid)") . "\n";
}

echo "\n--- AVAILABLE BUSINESS PLANS ---\n";
foreach (BusinessPlan::all() as $p) {
    echo "ID: {$p->id} | Name: {$p->name} | Modes: " . json_encode($p->modes) . " | BasePrice: {$p->base_price}\n";
}
"""

sftp = paramiko.SFTPClient.from_transport(ssh.get_transport())
with sftp.file('domains/pixelgo.live/public_html/core/inspect_temp.php', 'w') as f:
    f.write(code)
sftp.close()

stdin, stdout, stderr = ssh.exec_command('cd domains/pixelgo.live/public_html/core && php inspect_temp.php && rm inspect_temp.php')
print(stdout.read().decode())
print(stderr.read().decode())
ssh.close()
