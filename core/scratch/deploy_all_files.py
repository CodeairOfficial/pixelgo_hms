import os
import paramiko

HOST = '147.93.100.120'
PORT = 65002
USER = 'u707957660'
PASS = 'DummyPW@123'
REMOTE_BASE = 'domains/pixelgo.live/public_html'
LOCAL_DIR = r'f:\Codes\WIP\hotel'

# Files list from git diff --name-only 77f2c1e20~1 HEAD
files_to_upload = [
    "core/app/Http/Controllers/Admin/GeneralSettingController.php",
    "core/app/Http/Controllers/Admin/ManageResellersController.php",
    "core/app/Http/Controllers/Admin/NotificationController.php",
    "core/app/Http/Controllers/Api/Owner/Bar/BarOrderController.php",
    "core/app/Http/Controllers/Api/Owner/ChannelManagerController.php",
    "core/app/Http/Controllers/Api/Owner/Restaurant/PosController.php",
    "core/app/Http/Controllers/Api/Owner/ShiftController.php",
    "core/app/Http/Controllers/Guest/BookingController.php",
    "core/app/Http/Controllers/Guest/RestaurantController.php",
    "core/app/Http/Controllers/Owner/Auth/LoginController.php",
    "core/app/Http/Controllers/Owner/Bar/BarOrderController.php",
    "core/app/Http/Controllers/Owner/BookRoomController.php",
    "core/app/Http/Controllers/Owner/BookingController.php",
    "core/app/Http/Controllers/Owner/CancelBookingController.php",
    "core/app/Http/Controllers/Owner/EventBookingController.php",
    "core/app/Http/Controllers/Owner/GstReportController.php",
    "core/app/Http/Controllers/Owner/HotelSettingController.php",
    "core/app/Http/Controllers/Owner/ManageBookingController.php",
    "core/app/Http/Controllers/Owner/ManageBookingRequestController.php",
    "core/app/Http/Controllers/Owner/OutletController.php",
    "core/app/Http/Controllers/Owner/OwnerController.php",
    "core/app/Http/Controllers/Owner/PaymentGatewayController.php",
    "core/app/Http/Controllers/Owner/PwaController.php",
    "core/app/Http/Controllers/Owner/ResortBookingController.php",
    "core/app/Http/Controllers/Owner/ResortSettingController.php",
    "core/app/Http/Controllers/Owner/Restaurant/PosController.php",
    "core/app/Http/Controllers/Owner/RoomTypeController.php",
    "core/app/Http/Controllers/Owner/SubscriptionController.php",
    "core/app/Http/Controllers/Owner/WebsiteBuilderController.php",
    "core/app/Http/Controllers/Reseller/WithdrawController.php",
    "core/app/Http/Controllers/VendorWebsite/GuestDashboardController.php",
    "core/app/Http/Controllers/Webhook/RazorpayWebhookController.php",
    "core/app/Http/Helpers/helpers.php",
    "core/app/Lib/ShiftSummaryHelper.php",
    "core/app/Lib/TaxHelper.php",
    "core/app/Models/Booking.php",
    "core/app/Models/BusinessOutlet.php",
    "core/app/Models/GstCreditNote.php",
    "core/app/Models/Guest.php",
    "core/app/Models/HotelSetting.php",
    "core/app/Models/Reseller.php",
    "core/app/Models/RoomType.php",
    "core/app/Models/WebsiteSlider.php",
    "core/app/Models/Withdrawal.php",
    "core/app/Notify/Notify.php",
    "core/app/Notify/Whatsapp.php",
    "core/app/Notify/WhatsappGateway.php",
    "core/app/Providers/ChannelManagerServiceProvider.php",
    "core/app/Services/ChannelManager/ChannelManagerSyncService.php",
    "core/app/Services/ChannelManager/Providers/ChannexChannelManager.php",
    "core/app/Services/NotificationService.php",
    "core/bootstrap/app.php",
    "core/composer.json",
    "core/config/app.php",
    "core/config/razorpay.php",
    "core/database/migrations/2026_07_13_000001_add_upi_fields_to_owners_and_outlets.php",
    "core/database/migrations/2026_07_13_000002_add_india_gst_engine_fields.php",
    "core/database/migrations/2026_07_13_000003_add_gst_fields_to_resellers_and_reseller_transactions.php",
    "core/database/migrations/2026_07_13_000004_add_whatsapp_notification_fields.php",
    "core/database/migrations/2026_07_13_000005_copy_sms_body_to_whatsapp_body.php",
    "core/database/migrations/2026_07_13_000006_add_checkin_checkout_notification_templates.php",
    "core/database/migrations/2026_07_13_000007_add_cleanliness_status_to_rooms.php",
    "core/database/migrations/2026_07_13_000008_add_channex_settings_to_general_settings_and_hotels.php",
    "core/database/migrations/2026_07_13_000009_add_channex_fields_to_room_types_table.php",
    "core/resources/views/admin/app_launcher.blade.php",
    "core/resources/views/admin/notification/global_template_nav.blade.php",
    "core/resources/views/admin/notification/global_whatsapp_template.blade.php",
    "core/resources/views/admin/notification/template/nav.blade.php",
    "core/resources/views/admin/notification/template/whatsapp.blade.php",
    "core/resources/views/admin/notification/top_bar.blade.php",
    "core/resources/views/admin/notification/whatsapp_setting.blade.php",
    "core/resources/views/admin/partials/sidenav.json",
    "core/resources/views/admin/setting/channex.blade.php",
    "core/resources/views/admin/setting/configuration.blade.php",
    "core/resources/views/admin/setting/settings.json",
    "core/resources/views/owner/app_launcher.blade.php",
    "core/resources/views/owner/bar/pos/index.blade.php",
    "core/resources/views/owner/booking/book.blade.php",
    "core/resources/views/owner/booking/payment.blade.php",
    "core/resources/views/owner/events/bookings/beo.blade.php",
    "core/resources/views/owner/events/bookings/create.blade.php",
    "core/resources/views/owner/hotel/room_type/create.blade.php",
    "core/resources/views/owner/hotel/setting.blade.php",
    "core/resources/views/owner/layouts/master.blade.php",
    "core/resources/views/owner/outlets/edit.blade.php",
    "core/resources/views/owner/outlets/index.blade.php",
    "core/resources/views/owner/partials/thermal_receipt.blade.php",
    "core/resources/views/owner/partials/topnav.blade.php",
    "core/resources/views/owner/payment_gateways/index.blade.php",
    "core/resources/views/owner/pwa/dashboard.blade.php",
    "core/resources/views/owner/pwa/housekeeping.blade.php",
    "core/resources/views/owner/pwa/waiter.blade.php",
    "core/resources/views/owner/reports/gst/gstr1.blade.php",
    "core/resources/views/owner/reports/gst/gstr3b.blade.php",
    "core/resources/views/owner/reports/gst/gstr4.blade.php",
    "core/resources/views/owner/reports/gst/gstr9.blade.php",
    "core/resources/views/owner/resort/booking/create.blade.php",
    "core/resources/views/owner/resort/booking/detail.blade.php",
    "core/resources/views/owner/resort/booking/invoice.blade.php",
    "core/resources/views/owner/resort/settings/index.blade.php",
    "core/resources/views/owner/restaurant/order/bill.blade.php",
    "core/resources/views/owner/restaurant/pos/index.blade.php",
    "core/resources/views/owner/subscriptions/index.blade.php",
    "core/resources/views/partials/event_invoice.blade.php",
    "core/resources/views/partials/invoice.blade.php",
    "core/resources/views/reseller/commissions.blade.php",
    "core/resources/views/reseller/withdraw/history.blade.php",
    "core/resources/views/reseller/withdraw/methods.blade.php",
    "core/resources/views/reseller/withdraw/preview.blade.php",
    "core/resources/views/vendor-sites/guest/bookings.blade.php",
    "core/resources/views/vendor-sites/guest/dashboard.blade.php",
    "core/resources/views/vendor-sites/guest/profile.blade.php",
    "core/resources/views/vendor-sites/guest/sidebar.blade.php",
    "core/resources/views/vendor-sites/layout/app.blade.php",
    "core/resources/views/vendor-sites/partials/footer.blade.php",
    "core/resources/views/vendor-sites/partials/header.blade.php",
    "core/routes/admin.php",
    "core/routes/api.php",
    "core/routes/owner.php",
    "core/routes/vendor.php",
    "core/routes/web.php",
    "core/scratch/run_changelog_update_430.php"
]

def mkdir_p(sftp, remote_directory):
    dirs = []
    parts = remote_directory.split('/')
    for i in range(len(parts)):
        d = '/'.join(parts[:i+1])
        if d:
            dirs.append(d)
    
    for d in dirs:
        try:
            sftp.mkdir(d)
        except IOError:
            pass

def deploy():
    print("Connecting via SFTP...")
    transport = paramiko.Transport((HOST, PORT))
    transport.connect(username=USER, password=PASS)
    sftp = paramiko.SFTPClient.from_transport(transport)
    
    count = 0
    total = len(files_to_upload)
    
    for relative_path in files_to_upload:
        count += 1
        local_path = os.path.join(LOCAL_DIR, relative_path)
        remote_path = f"{REMOTE_BASE}/{relative_path}"
        
        # Ensure remote directory exists
        remote_dir = os.path.dirname(remote_path).replace("\\", "/")
        mkdir_p(sftp, remote_dir)
        
        print(f"[{count}/{total}] Uploading {relative_path} -> {remote_path}")
        sftp.put(local_path, remote_path)
        
    sftp.close()
    transport.close()
    print("All modified files successfully uploaded via SFTP!")
    
    # Run SSH migration and cache clear commands
    print("Connecting via SSH to clear cache and run migrations...")
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    ssh.connect(HOST, port=PORT, username=USER, password=PASS)
    
    migrate_cmds = [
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
    
    for cmd in migrate_cmds:
        print(f"\nSSH command: {cmd}")
        stdin, stdout, stderr = ssh.exec_command(cmd)
        exit_status = stdout.channel.recv_exit_status()
        out = stdout.read().decode('utf-8', errors='ignore').strip()
        err = stderr.read().decode('utf-8', errors='ignore').strip()
        
        if out:
            print("OUTPUT:")
            print(out)
        if err:
            print("ERROR:")
            print(err)
            
    ssh.close()
    print("\nRemote deployment successfully completed!")

if __name__ == '__main__':
    deploy()
