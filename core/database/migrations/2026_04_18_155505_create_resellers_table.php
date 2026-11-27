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
        // Merged 2026-11-28: resellers is already created earlier in
        // the chain by database/migrations/2026_04_18_155504_create_resellers_table.php. Skip so a fresh install does not
        // fail on a duplicate create. Live databases already
        // ran this migration, so this never executes there.
        if (Schema::hasTable('resellers')) {
            return;
        }
        Schema::create('resellers', function (Blueprint $table) {
            $table->id();
            $table->string('firstname', 40)->nullable();
            $table->string('lastname', 40)->nullable();
            $table->string('username', 40)->unique();
            $table->string('email', 40)->unique();
            $table->string('mobile', 40)->unique();
            $table->string('password');
            $table->string('referral_code', 20)->unique();
            $table->decimal('balance', 28, 8)->default(0);
            $table->decimal('total_earned', 28, 8)->default(0);
            $table->decimal('withdrawn', 28, 8)->default(0);
            $table->string('image')->nullable();
            $table->text('address')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1: Active, 0: Banned');
            $table->tinyInteger('ev')->default(0)->comment('0: email unverified, 1: email verified');
            $table->tinyInteger('sv')->default(0)->comment('0: mobile unverified, 1: mobile verified');
            $table->tinyInteger('kyc_status')->default(0)->comment('0: not submitted, 1: pending, 2: approved, 3: rejected');
            $table->string('ver_code', 40)->nullable()->comment('verification code');
            $table->timestamp('ver_code_send_at')->nullable()->comment('verification code send at');
            $table->timestamp('ts')->nullable()->comment('2fa status');
            $table->string('tv', 40)->nullable()->comment('2fa verification code');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resellers');
    }
};
