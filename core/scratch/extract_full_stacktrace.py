import paramiko
import re

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

print("Connecting to remote Hostinger server via SSH...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Search for the line number of "Unknown column 'outlet_id' in 'WHERE'"
print("Locating outlet_id error line number...")
cmd = f'grep -n "Unknown column \'outlet_id\' in \'WHERE\'" {REMOTE_BASE}/core/storage/logs/laravel.log | tail -n 2'
stdin, stdout, stderr = ssh.exec_command(cmd)
lines = stdout.read().decode('utf-8', errors='ignore').strip().split('\n')

for line in lines:
    if not line:
        continue
    match = re.match(r'^(\d+):', line)
    if match:
        line_num = int(match.group(1))
        print(f"\nFetching stack trace starting at line {line_num}...")
        cmd_trace = f'sed -n "{line_num},{line_num+25}p" {REMOTE_BASE}/core/storage/logs/laravel.log'
        stdin, stdout, stderr = ssh.exec_command(cmd_trace)
        print(stdout.read().decode('utf-8', errors='ignore'))

ssh.close()
