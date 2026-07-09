import paramiko
HOST,PORT,USER,PASS='147.93.100.120',65002,'u707957660','DummyPW@123'
BASE='domains/pixelgo.live/public_html/core'

ssh=paramiko.SSHClient(); ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST,port=PORT,username=USER,password=PASS,timeout=10)

# Check if guest.preview exists on server web.php
_,o,e=ssh.exec_command(f'grep -n guest.preview {BASE}/routes/web.php')
print('SERVER web.php:', o.read().decode().strip() or 'NOT FOUND')

# Read the actual web.php from local and upload via SSH command
ssh.close()
