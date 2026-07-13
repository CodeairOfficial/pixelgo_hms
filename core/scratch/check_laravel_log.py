import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

cmd = f'tail -n 15 {REMOTE_BASE}/core/storage/logs/laravel.log'
stdin, stdout, stderr = ssh.exec_command(cmd)
print("LOGS:\n", stdout.read().decode())
ssh.close()
