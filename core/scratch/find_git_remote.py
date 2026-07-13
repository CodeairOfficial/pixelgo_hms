import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)

# Check folders and where .git is
stdin, stdout, stderr = ssh.exec_command("find . -name '.git' -type d -maxdepth 4")
print("Git directories found on Hostinger:")
print(stdout.read().decode('utf-8'))

stdin, stdout, stderr = ssh.exec_command("ls -la domains/pixelgo.live/public_html")
print("\nContents of public_html:")
print(stdout.read().decode('utf-8'))

ssh.close()
