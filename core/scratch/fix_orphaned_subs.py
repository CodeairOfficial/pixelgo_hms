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

$validIds = BusinessPlan::pluck('id')->toArray();
if (empty($validIds)) {
    echo "No valid business plans found.\n";
    exit;
}

$count = 0;
foreach (OwnerSubscription::all() as $s) {
    if (!in_array($s->business_plan_id, $validIds)) {
        $newId = $validIds[$s->id % count($validIds)];
        $s->business_plan_id = $newId;
        $s->save();
        $count++;
        echo "Updated subscription ID {$s->id} from invalid plan to plan ID {$newId}\n";
    }
}
echo "Total orphaned subscriptions repaired: {$count}\n";
"""

sftp = paramiko.SFTPClient.from_transport(ssh.get_transport())
with sftp.file('domains/pixelgo.live/public_html/core/fix_subs_temp.php', 'w') as f:
    f.write(code)
sftp.close()

stdin, stdout, stderr = ssh.exec_command('cd domains/pixelgo.live/public_html/core && php fix_subs_temp.php && rm fix_subs_temp.php')
print(stdout.read().decode())
print(stderr.read().decode())
ssh.close()
