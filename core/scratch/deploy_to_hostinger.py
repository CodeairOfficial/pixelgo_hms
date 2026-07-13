import paramiko
import sys

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'

def run_ssh_commands(commands):
    print(f"Connecting to Hostinger SSH {HOST}:{PORT}...")
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(HOST, port=PORT, username=USER, password=PASS)
    
    for cmd in commands:
        print(f"\nExecuting: {cmd}")
        stdin, stdout, stderr = ssh.exec_command(cmd)
        
        # Wait for command completion
        exit_status = stdout.channel.recv_exit_status()
        
        out_msg = stdout.read().decode('utf-8', errors='ignore').strip()
        err_msg = stderr.read().decode('utf-8', errors='ignore').strip()
        
        if out_msg:
            print("OUTPUT:")
            print(out_msg)
        if err_msg:
            print("ERROR:")
            print(err_msg)
        print(f"Exit Status: {exit_status}")
        
    ssh.close()
    print("\nSSH commands completed.")

# Commands to run on Hostinger
commands = [
    f"cd {REMOTE_BASE} && git pull origin beta",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000001_add_upi_fields_to_owners_and_outlets.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000002_add_india_gst_engine_fields.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000003_add_gst_fields_to_resellers_and_reseller_transactions.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000004_add_whatsapp_notification_fields.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000005_copy_sms_body_to_whatsapp_body.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000006_add_checkin_checkout_notification_templates.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000007_add_cleanliness_status_to_rooms.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000008_add_channex_settings_to_general_settings_and_hotels.php --force",
    f"cd {REMOTE_BASE}/core && php artisan migrate --path=database/migrations/2026_07_13_000009_add_channex_fields_to_room_types_table.php --force",
    f"cd {REMOTE_BASE}/core && php artisan route:clear && php artisan config:clear && php artisan view:clear",
    f"cd {REMOTE_BASE} && php core/scratch/run_changelog_update_430.php"
]

if __name__ == '__main__':
    run_ssh_commands(commands)
