import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

commands = [
    f'cd {REMOTE_BASE}/core && php artisan view:clear',
    f'cd {REMOTE_BASE}/core && php artisan cache:clear',
    f'cd {REMOTE_BASE}/core && php artisan config:clear',
    f'cd {REMOTE_BASE}/core && php artisan route:clear',
    # Remove any compiled views directory
    f'rm -rf {REMOTE_BASE}/core/storage/framework/views/*',
]

for cmd in commands:
    stdin, stdout, stderr = ssh.exec_command(cmd)
    out = stdout.read().decode().strip()
    err = stderr.read().decode().strip()
    if out: print(out)
    if err: print("ERR:", err)

ssh.close()
print("Full cache cleared!")
