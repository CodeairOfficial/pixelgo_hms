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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number', 40)->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->unsignedBigInteger('owner_id');
            $table->date('check_in');
            $table->date('check_out');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->integer('total_room');
            $table->decimal('booking_daily_price', 28, 8)->default(0);
            $table->decimal('tax_charge', 28, 8)->default(0);
            $table->decimal('service_cost', 28, 8)->default(0);
            $table->decimal('extra_charge', 28, 8)->default(0);
            $table->decimal('extra_charge_subtracted', 28, 8)->default(0);
            $table->decimal('cancellation_fee', 28, 8)->default(0);
            $table->decimal('paid_amount', 28, 8)->default(0);
            $table->tinyInteger('status')->default(1)->comment('0: canceled, 1: active, 9: checked out');
            $table->tinyInteger('key_status')->default(0)->comment('0: not given, 1: given');
            $table->text('contact_info')->nullable();
            $table->timestamp('checked_out_at')->nullable();
            $table->string('booking_type', 20)->default('daily')->comment('daily, hourly, monthly');
            $table->integer('duration_hours')->nullable();
            $table->integer('duration_days')->nullable();
            $table->integer('duration_months')->nullable();
            $table->integer('grace_period_minutes')->default(0);
            $table->string('late_checkout_type', 20)->nullable()->comment('waiver, charge');
            $table->decimal('waived_off_amount', 28, 8)->default(0);
            $table->text('loyalty_notes')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('guest_id')->references('id')->on('guests')->onDelete('set null');
            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};