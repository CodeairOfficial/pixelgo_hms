import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

cmd = "cd domains/pixelgo.live/public_html/core && php artisan tinker --execute=\"echo 'JSON_START:' . json_encode(App\Models\Frontend::where('data_keys', 'like', 'feature.%')->get()) . ':JSON_END';\""
stdin, stdout, stderr = ssh.exec_command(cmd)
print("OUT:", stdout.read().decode())
print("ERR:", stderr.read().decode())
ssh.close()
