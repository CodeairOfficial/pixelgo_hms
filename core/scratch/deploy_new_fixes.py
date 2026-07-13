import paramiko
import os

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

files_to_deploy = [
    'core/app/Http/Controllers/Owner/OutletController.php',
    'core/app/Http/Controllers/Owner/WebsiteBuilderController.php',
    'core/app/Http/Controllers/Reseller/WithdrawController.php',
    'core/app/Http/Controllers/VendorWebsite/GuestDashboardController.php',
    'core/app/Models/WebsiteSlider.php',
    'core/app/Models/Withdrawal.php',
    'core/app/Models/Booking.php',
    'core/resources/views/vendor-sites/guest/sidebar.blade.php',
    'core/routes/owner.php',
    'core/routes/web.php',
    'core/resources/views/reseller/withdraw/methods.blade.php',
    'core/resources/views/reseller/withdraw/preview.blade.php',
    'core/resources/views/reseller/withdraw/history.blade.php'
]

print("Connecting via SFTP...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
sftp = ssh.open_sftp()

def ensure_remote_dir(sftp, remote_dir):
    parts = remote_dir.split('/')
    current = ""
    for part in parts:
        if not part:
            continue
        current = f"{current}/{part}" if current else part
        try:
            sftp.stat(current)
        except IOError:
            print(f"Creating remote directory: {current}")
            sftp.mkdir(current)

for file_path in files_to_deploy:
    local_path = f'F:/Codes/WIP/hotel/{file_path}'
    remote_path = f'{REMOTE_BASE}/{file_path}'
    
    remote_dir = os.path.dirname(remote_path).replace('\\', '/')
    ensure_remote_dir(sftp, remote_dir)
    
    print(f"Deploying {file_path}...")
    sftp.put(local_path, remote_path)

sftp.close()
ssh.close()
print("SUCCESS: All new fixes and views deployed successfully!")
