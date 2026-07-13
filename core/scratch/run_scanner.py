import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

print("Connecting SFTP...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

sftp = ssh.open_sftp()
local_php = r'F:\Codes\WIP\hotel\core\scratch\scan_views_diagnostic.php'
remote_php = f'{REMOTE_BASE}/scan_views_diagnostic.php'

print(f"Uploading scanner script...")
sftp.put(local_php, remote_php)
sftp.close()

print("Executing scanner on remote server (this may take a minute)...")
# Execute command using php
cmd = f'php {REMOTE_BASE}/scan_views_diagnostic.php'
stdin, stdout, stderr = ssh.exec_command(cmd)

# Print output in real-time or wait
output = stdout.read().decode('utf-8', errors='ignore')
print(output)

print("Fetching generated report...")
sftp = ssh.open_sftp()
remote_report = f'{REMOTE_BASE}/diagnostic_report.md'
local_report = r'F:\Codes\WIP\hotel\core\scratch\diagnostic_report.md'
try:
    sftp.get(remote_report, local_report)
    print("Report successfully downloaded locally!")
except Exception as e:
    print(f"Error fetching report: {e}")
sftp.close()

# Cleanup
print("Cleaning up remote files...")
ssh.exec_command(f'rm {remote_php}')
ssh.exec_command(f'rm {remote_report}')

ssh.close()
print("SUCCESS!")
