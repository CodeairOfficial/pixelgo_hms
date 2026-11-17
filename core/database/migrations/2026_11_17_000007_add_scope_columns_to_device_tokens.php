<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * B4: FCM routing by role and scope.
 *
 * Adds the role/scope a device token was registered with so
 * NotificationService::notifyRoleScope() can address "all Housekeepers
 * at outlet 12" instead of blasting every token the vendor owns.
 * Tokens with NULL scope columns are all-scope tokens (registered before
 * this change, or from a device with no scope selected) and still receive
 * every vendor notification.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('device_tokens')) {
            return;
        }

        Schema::table('device_tokens', function (Blueprint $table) {
            if (!Schema::hasColumn('device_tokens', 'role')) {
                $table->string('role')->nullable()->after('token');
            }
            if (!Schema::hasColumn('device_tokens', 'property_id')) {
                $table->unsignedBigInteger('property_id')->nullable()->after('role');
            }
            if (!Schema::hasColumn('device_tokens', 'outlet_id')) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('property_id');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('device_tokens')) {
            return;
        }

        Schema::table('device_tokens', function (Blueprint $table) {
            foreach (['role', 'property_id', 'outlet_id'] as $column) {
                if (Schema::hasColumn('device_tokens', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
