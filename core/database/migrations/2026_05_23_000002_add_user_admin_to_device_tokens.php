<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Extend device_tokens so user (guest) and admin tokens can be stored
 * alongside owner tokens. Existing owner_id rows are untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('device_tokens')) {
            return;
        }
        Schema::table('device_tokens', function (Blueprint $table) {
            if (!Schema::hasColumn('device_tokens', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('owner_id')->index();
            }
            if (!Schema::hasColumn('device_tokens', 'admin_id')) {
                $table->unsignedBigInteger('admin_id')->nullable()->after('user_id')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('device_tokens', function (Blueprint $table) {
            if (Schema::hasColumn('device_tokens', 'user_id')) {
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('device_tokens', 'admin_id')) {
                $table->dropColumn('admin_id');
            }
        });
    }
};
