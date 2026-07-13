import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect("147.93.100.120", 65002, "u707957660", "DummyPW@123")

_, stdout, _ = ssh.exec_command("sed -n '650,690p' domains/pixelgo.live/public_html/core/resources/views/owner/subscriptions/index.blade.php")
print(stdout.read().decode())
ssh.close()
