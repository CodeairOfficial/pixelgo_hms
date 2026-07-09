import paramiko
HOST,PORT,USER,PASS='147.93.100.120',65002,'u707957660','DummyPW@123'
BASE='domains/pixelgo.live/public_html/core'

t=paramiko.Transport((HOST,PORT)); t.connect(username=USER,password=PASS)
s=paramiko.SFTPClient.from_transport(t)
s.put('F:/Codes/WIP/hotel/core/app/Http/Controllers/Admin/ManageUsersController.php',f'{BASE}/app/Http/Controllers/Admin/ManageUsersController.php')
s.close(); t.close()
print('UPLOADED')

ssh=paramiko.SSHClient(); ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST,port=PORT,username=USER,password=PASS,timeout=10)

# Clear config cache
_,o,e=ssh.exec_command(f'cd {BASE} && php artisan config:clear 2>&1')
print(o.read().decode().strip())

# Test
_,o,e=ssh.exec_command('curl -s -L -c /tmp/cookies.txt -b /tmp/cookies.txt -w "\nFINAL:%{http_code}|%{url_effective}" https://pixelgo.live/admin/users/login-as-guest/2 2>&1 | tail -5')
print(o.read().decode().strip())

# Also check latest error
_,o,e=ssh.exec_command(f'cd {BASE} && tail -2 storage/logs/laravel.log')
print('\nLOG LAST:',o.read().decode().strip()[:300])

ssh.close()
