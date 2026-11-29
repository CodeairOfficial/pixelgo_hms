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
        Schema::table('bookings', function (Blueprint $table) {
            // Base create already contains these columns (squashed in
            // later); guard so a fresh install does not duplicate them.
            if (!Schema::hasColumn('bookings', 'grace_period_minutes')) {
                $table->integer('grace_period_minutes')->nullable()->after('duration_months')->comment('Grace period in minutes for late checkout');
            }
            if (!Schema::hasColumn('bookings', 'late_checkout_type')) {
                $table->enum('late_checkout_type', ['hourly', 'daily'])->nullable()->after('grace_period_minutes')->comment('Type of late checkout charge applied');
            }
            if (!Schema::hasColumn('bookings', 'waived_off_amount')) {
                $table->decimal('waived_off_amount', 10, 2)->default(0.00)->after('late_checkout_type')->comment('Amount waived off for loyalty/goodwill');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['grace_period_minutes', 'late_checkout_type', 'waived_off_amount']);
        });
    }
};