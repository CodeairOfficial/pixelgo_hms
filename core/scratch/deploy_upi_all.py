import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

files = [
    # Hotel booking payment (already has UPI - verify deployed)
    'core/resources/views/owner/booking/payment.blade.php',
    # Resort booking detail
    'core/resources/views/owner/resort/booking/detail.blade.php',
    # Event/Banquet BEO
    'core/resources/views/owner/events/bookings/beo.blade.php',
    # Event booking controller (new recordPayment method)
    'core/app/Http/Controllers/Owner/EventBookingController.php',
    # Resort booking controller (UPI validation already added)
    'core/app/Http/Controllers/Owner/ResortBookingController.php',
    # Routes (new event payment route)
    'core/routes/owner.php',
]

print("Connecting via SFTP...")
ssh = paramiko.SSHClient()
ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
ssh.connect(HOST, port=PORT, username=USER, password=PASS)
sftp = ssh.open_sftp()

for f in files:
    local_path = f'F:/Codes/WIP/hotel/{f}'
    remote_path = f'{REMOTE_BASE}/{f}'
    print(f"Deploying {f}...")
    sftp.put(local_path, remote_path)

sftp.close()
ssh.close()
print("SUCCESS: All UPI modules deployed!")
