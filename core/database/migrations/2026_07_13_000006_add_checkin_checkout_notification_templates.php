<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add CHECKIN_WELCOME template if it doesn't exist
        $checkinExists = DB::table('notification_templates')->where('act', 'CHECKIN_WELCOME')->exists();
        if (!$checkinExists) {
            DB::table('notification_templates')->insert([
                'act' => 'CHECKIN_WELCOME',
                'name' => 'Guest Check-in Welcome',
                'subject' => 'Welcome to {{site_name}}',
                'push_title' => 'Checked In Successfully',
                'email_body' => '<p>Dear {{fullname}},</p><p>Welcome! You have checked in to room(s): {{room_numbers}}.</p><p>Booking Number: {{booking_number}}</p><p>Access our digital room service menu here to place orders:</p><p><a href="{{menu_url}}">Digital Room Service Menu</a></p><p>Enjoy your stay!</p>',
                'sms_body' => 'Welcome {{fullname}}! Checked in to Room(s) {{room_numbers}}. Access digital room service menu here: {{menu_url}}',
                'whatsapp_body' => 'Welcome {{fullname}}! Checked in to Room(s) {{room_numbers}}. Access digital room service menu here: {{menu_url}}',
                'push_body' => 'Welcome {{fullname}}! Checked in to Room(s) {{room_numbers}}.',
                'shortcodes' => json_encode([
                    'fullname' => 'Guest Full Name',
                    'room_numbers' => 'Checked in Room Numbers',
                    'booking_number' => 'Booking Reference Number',
                    'menu_url' => 'Digital Room Service Menu URL'
                ]),
                'email_status' => 1,
                'sms_status' => 1,
                'whatsapp_status' => 1,
                'push_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // 2. Add BOOKING_CHECKOUT template if it doesn't exist
        $checkoutExists = DB::table('notification_templates')->where('act', 'BOOKING_CHECKOUT')->exists();
        if (!$checkoutExists) {
            DB::table('notification_templates')->insert([
                'act' => 'BOOKING_CHECKOUT',
                'name' => 'Booking Checked Out & Invoice',
                'subject' => 'Booking Checkout Confirmation & Invoice',
                'push_title' => 'Checked Out Successfully',
                'email_body' => '<p>Dear {{fullname}},</p><p>Thank you for staying with us. You have successfully checked out of room(s): {{room_numbers}}.</p><p>Your Booking Number: {{booking_number}}</p><p>You can download your final invoice using the link below:</p><p><a href="{{invoice_url}}">Download Invoice PDF</a></p><p>Best Regards,<br>{{site_name}}</p>',
                'sms_body' => 'Dear {{fullname}}, you have successfully checked out. Room(s): {{room_numbers}}. Download your final invoice: {{invoice_url}}',
                'whatsapp_body' => 'Dear {{fullname}}, you have successfully checked out. Room(s): {{room_numbers}}. Download your final invoice: {{invoice_url}}',
                'push_body' => 'Dear {{fullname}}, checked out successfully. Room(s): {{room_numbers}}.',
                'shortcodes' => json_encode([
                    'fullname' => 'Guest Full Name',
                    'room_numbers' => 'Checked out Room Numbers',
                    'booking_number' => 'Booking Reference Number',
                    'invoice_url' => 'Invoice Download PDF URL'
                ]),
                'email_status' => 1,
                'sms_status' => 1,
                'whatsapp_status' => 1,
                'push_status' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('notification_templates')->whereIn('act', ['CHECKIN_WELCOME', 'BOOKING_CHECKOUT'])->delete();
    }
};
