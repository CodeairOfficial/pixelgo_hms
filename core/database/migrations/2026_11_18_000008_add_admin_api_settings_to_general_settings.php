<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// S2 (B6): the admin settings API returned success without persisting
// payment/security updates because there was nowhere to store them.
// These columns are the real store for those updates.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->string('default_payment_method')->nullable()->after('cur_sym');
            $table->decimal('currency_conversion_rate', 10, 4)->nullable()->after('default_payment_method');
            $table->boolean('security_two_factor_required')->default(false)->after('secure_password');
            $table->unsignedTinyInteger('security_password_min_length')->nullable()->after('security_two_factor_required');
            $table->unsignedTinyInteger('security_max_login_attempts')->nullable()->after('security_password_min_length');
            $table->unsignedSmallInteger('security_session_timeout_minutes')->nullable()->after('security_max_login_attempts');
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn([
                'default_payment_method',
                'currency_conversion_rate',
                'security_two_factor_required',
                'security_password_min_length',
                'security_max_login_attempts',
                'security_session_timeout_minutes',
            ]);
        });
    }
};
