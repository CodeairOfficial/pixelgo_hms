import paramiko

ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect('147.93.100.120', port=65002, username='u707957660', password='DummyPW@123')

cmd = 'cd domains/pixelgo.live/public_html/core && php artisan tinker --execute="echo json_encode(App\Models\Changelog::select(\'id\',\'version\',\'title\',\'release_date\')->orderBy(\'id\')->get());"'
stdin, stdout, stderr = ssh.exec_command(cmd)
print("STDOUT:", stdout.read().decode())
print("STDERR:", stderr.read().decode())
ssh.close()
