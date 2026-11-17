<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Phase 3: Create booking_holds table for 10-minute inventory locks
     * and add non-destructive metadata columns to bookings.
     */
    public function up(): void
    {
        if (!Schema::hasTable('booking_holds')) {
            Schema::create('booking_holds', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('room_type_id')->index();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->unsignedBigInteger('outlet_id')->nullable()->index();
                $table->date('check_in')->index();
                $table->date('check_out')->index();
                $table->string('booking_type', 32)->default('daily');
                $table->integer('rooms')->default(1);
                $table->string('hold_token', 64)->unique();
                $table->dateTime('expires_at')->index();
                $table->tinyInteger('status')->default(1)->comment('1: active, 2: consumed, 3: released');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'hold_token')) {
                    $table->string('hold_token', 64)->nullable()->index()->after('booking_number');
                }
                if (!Schema::hasColumn('bookings', 'price_breakup')) {
                    $table->json('price_breakup')->nullable()->after('tax_charge');
                }
                if (!Schema::hasColumn('bookings', 'cancellation_policy_snapshot')) {
                    $table->json('cancellation_policy_snapshot')->nullable()->after('cancellation_fee');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Strictly non-destructive in production; preserve data
    }
};
