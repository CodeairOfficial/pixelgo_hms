<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add fields to general_settings
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'wn')) {
                    $table->tinyInteger('wn')->default(0)->after('sn')->comment('WhatsApp notification status: 1 for active, 0 for inactive');
                }
                if (!Schema::hasColumn('general_settings', 'whatsapp_template')) {
                    $table->text('whatsapp_template')->nullable()->after('sms_template');
                }
                if (!Schema::hasColumn('general_settings', 'whatsapp_config')) {
                    $table->text('whatsapp_config')->nullable()->after('sms_config');
                }
            });
        }

        // 2. Add fields to notification_templates
        if (Schema::hasTable('notification_templates')) {
            Schema::table('notification_templates', function (Blueprint $table) {
                if (!Schema::hasColumn('notification_templates', 'whatsapp_status')) {
                    $table->tinyInteger('whatsapp_status')->default(1)->after('sms_status');
                }
                if (!Schema::hasColumn('notification_templates', 'whatsapp_body')) {
                    $table->text('whatsapp_body')->nullable()->after('sms_body');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('notification_templates')) {
            Schema::table('notification_templates', function (Blueprint $table) {
                $table->dropColumn(['whatsapp_status', 'whatsapp_body']);
            });
        }

        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $table->dropColumn(['wn', 'whatsapp_template', 'whatsapp_config']);
            });
        }
    }
};
