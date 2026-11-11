<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('demo_requests')) {
            Schema::create('demo_requests', function (Blueprint $table) {
                $table->id();
                $table->string('name')->index();
                $table->string('phone')->index();
                $table->string('property_name')->nullable();
                $table->string('property_type')->nullable();
                $table->string('city')->nullable();
                $table->string('biggest_pain')->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->tinyInteger('status')->default(0)->index()->comment('0: Unread, 1: Read, 2: Replied');
                $table->text('admin_notes')->nullable();
                $table->timestamp('replied_at')->nullable();
                $table->timestamps();
            });
        }

        // Notification template for the admin email, mirroring CONTACT_FORM_SUBMITTED.
        if (Schema::hasTable('notification_templates')
            && !DB::table('notification_templates')->where('act', 'DEMO_REQUEST_SUBMITTED')->exists()) {
            DB::table('notification_templates')->insert([
                'act' => 'DEMO_REQUEST_SUBMITTED',
                'name' => 'A New Demo Request has been Submitted',
                'subject' => 'A Demo Request has been Submitted',
                'email_body' => '<div style="font-family: Montserrat, sans-serif;">A new demo request has been submitted.</div><div style="font-family: Montserrat, sans-serif;"><b>Person:</b>&nbsp;{{name}}</div><div style="font-family: Montserrat, sans-serif;"><b>Phone:</b>&nbsp;{{phone}}</div><div style="font-family: Montserrat, sans-serif;"><b>Property:</b>&nbsp;{{property_name}} ({{property_type}}, {{city}})</div><div style="font-family: Montserrat, sans-serif;"><b>Biggest pain:</b>&nbsp;{{biggest_pain}}</div>',
                'sms_body' => 'A new demo request has been submitted by {{name}} ({{phone}}).',
                'whatsapp_body' => 'A new demo request has been submitted by {{name}} ({{phone}}).',
                'shortcodes' => json_encode([
                    'name' => 'Person Name',
                    'phone' => 'Phone / WhatsApp',
                    'property_name' => 'Property Name',
                    'property_type' => 'Property Type',
                    'city' => 'City',
                    'biggest_pain' => 'Biggest Pain Point',
                ]),
                'email_status' => 1,
                'sms_status' => 0,
                'whatsapp_status' => 0,
                'push_status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_requests');
        DB::table('notification_templates')->where('act', 'DEMO_REQUEST_SUBMITTED')->delete();
    }
};
