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
_,o,e=ssh.exec_command(f'cd {BASE} && php artisan config:clear 2>&1')
print(o.read().decode().strip())

# Test
_,o,e=ssh.exec_command('curl -s -L -w "\nFINAL:%{http_code}|%{url_effective}" https://pixelgo.live/admin/users/login-as-guest/2 2>&1 | tail -3')
print(o.read().decode().strip())

# Check error
_,o,e=ssh.exec_command(f'cd {BASE} && tail -1 storage/logs/laravel.log | grep ERROR')
print('ERR:',o.read().decode().strip() or 'NONE')

ssh.close()
