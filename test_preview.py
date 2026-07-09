import paramiko
HOST,PORT,USER,PASS='147.93.100.120',65002,'u707957660','DummyPW@123'

ssh=paramiko.SSHClient(); ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST,port=PORT,username=USER,password=PASS,timeout=10)

# Test guest.preview directly
_,o,e=ssh.exec_command('curl -s -w "\nHTTP:%{http_code}" https://pixelgo.live/guest/preview 2>&1 | tail -5')
print('PREVIEW ROUTE:',o.read().decode().strip()[:300])

# Check if route exists
_,o,e=ssh.exec_command('cd domains/pixelgo.live/public_html/core && php artisan route:list 2>&1 | grep guest.preview')
print('\nROUTE LIST:',o.read().decode().strip())

# Check error log
_,o,e=ssh.exec_command('cd domains/pixelgo.live/public_html/core && tail -3 storage/logs/laravel.log | grep -i error')
print('\nERROR:',o.read().decode().strip() or 'NONE')

ssh.close()
