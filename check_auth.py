import paramiko
HOST,PORT,USER,PASS='147.93.100.120',65002,'u707957660','DummyPW@123'

ssh=paramiko.SSHClient(); ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST,port=PORT,username=USER,password=PASS,timeout=10)

# Check auth guards config
_,o,e = ssh.exec_command('cd domains/pixelgo.live/public_html/core && grep -A5 "guest" config/auth.php')
print('AUTH CONFIG:')
print(o.read().decode())

_,o,e = ssh.exec_command('cd domains/pixelgo.live/public_html/core && php -r "require \"vendor/autoload.php\"; \$a=require_once \"bootstrap/app.php\"; \$a->make(\"Illuminate\Contracts\Console\Kernel\")->bootstrap(); echo \"GuestAccounts: \" . DB::table(\"guest_accounts\")->count() . \"\n\"; echo \"Users count: \" . DB::table(\"users\")->count() . \"\n\";"')
print(o.read().decode())

ssh.close()
