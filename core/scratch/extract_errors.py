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

# Search for the last 30 occurrences of production.ERROR
print("Fetching lines containing production.ERROR...")
cmd = f'grep -n "production.ERROR" {REMOTE_BASE}/core/storage/logs/laravel.log | tail -n 15'
stdin, stdout, stderr = ssh.exec_command(cmd)
error_lines = stdout.read().decode('utf-8', errors='ignore')

print("\n--- RECENT 500 ERRORS FOUND IN LOGS ---")
print(error_lines)

# Now let's fetch the detailed stack trace for the most recent error
# We can find the line number of the last error, and read the next 50 lines from that line number!
if error_lines:
    last_line = error_lines.strip().split('\n')[-1]
    match = re.match(r'^(\d+):', last_line)
    if match:
        line_num = int(match.group(1))
        print(f"\nFetching detailed stack trace starting from log line {line_num}...")
        cmd_trace = f'sed -n "{line_num},{line_num+40}p" {REMOTE_BASE}/core/storage/logs/laravel.log'
        stdin, stdout, stderr = ssh.exec_command(cmd_trace)
        print("\n--- DETAILED STACK TRACE ---")
        print(stdout.read().decode('utf-8', errors='ignore'))

# Let's check for other errors (like the last 5 errors and their details)
lines_found = re.findall(r'^(\d+):', error_lines, re.M)
if lines_found:
    print("\n--- LAST 5 DETAILED ERRORS ---")
    for l_num in lines_found[-5:]:
        l_num = int(l_num)
        cmd_trace = f'sed -n "{l_num},{l_num+5}p" {REMOTE_BASE}/core/storage/logs/laravel.log'
        stdin, stdout, stderr = ssh.exec_command(cmd_trace)
        print(f"\n[Line {l_num}]")
        print(stdout.read().decode('utf-8', errors='ignore'))

ssh.close()
