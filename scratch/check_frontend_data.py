import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Check brand and feature data via tinker
cmd = f"""cd {REMOTE_BASE}/core && php artisan tinker --execute="
\\$brands = \\App\\Models\\Frontend::where('data_keys','like','brand%')->get();
echo 'BRAND count: ' . \\$brands->count() . PHP_EOL;
foreach(\\$brands as \\$b) {{ echo '  key=' . \\$b->data_keys . ' temp=' . \\$b->tempname . ' vals=' . json_encode(\\$b->data_values) . PHP_EOL; }}
\\$features = \\App\\Models\\Frontend::where('data_keys','like','feature%')->get();
echo 'FEATURE count: ' . \\$features->count() . PHP_EOL;
foreach(\\$features as \\$f) {{ echo '  key=' . \\$f->data_keys . ' temp=' . \\$f->tempname . ' vals=' . json_encode(\\$f->data_values) . PHP_EOL; }}
"
"""

stdin, stdout, stderr = ssh.exec_command(cmd)
print(stdout.read().decode())
err = stderr.read().decode()
if err: print("ERR:", err)
ssh.close()
