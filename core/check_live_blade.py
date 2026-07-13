import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('147.93.100.120', port=65002, username='u707957660', password='DummyPW@123')

stdin, stdout, stderr = ssh.exec_command('sed -n "20,50p" domains/pixelgo.live/public_html/core/resources/views/owner/subscriptions/index.blade.php')
print(stdout.read().decode())
print(stderr.read().decode())
ssh.close()
