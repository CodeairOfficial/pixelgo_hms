import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Let's use Laravel's Tinker to get the gateways
php_code = r"""
$app = require '/home/u707957660/domains/pixelgo.live/public_html/core/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

$gateways = \App\Models\Gateway::all(['id', 'name', 'alias', 'gateway_parameters']);
echo "=== ALL GATEWAYS ===\n";
foreach ($gateways as $gw) {
    echo "ID: " . $gw->id . " | Name: " . $gw->name . " | Alias: " . $gw->alias . "\n";
    echo "Params: " . json_encode($gw->gateway_parameters) . "\n";
}

$gatewayCurrencies = \App\Models\GatewayCurrency::all(['id', 'method_code', 'currency', 'gateway_parameter']);
echo "\n=== ALL GATEWAY CURRENCIES ===\n";
foreach ($gatewayCurrencies as $gc) {
    echo "ID: " . $gc->id . " | Method: " . $gc->method_code . " | Currency: " . $gc->currency . "\n";
    echo "Params: " . json_encode($gc->gateway_parameter) . "\n";
}
"""

stdin, stdout, stderr = ssh.exec_command(
    f'php -r "{php_code}" 2>&1'
)
print(stdout.read().decode())
print(stderr.read().decode())

ssh.close()
