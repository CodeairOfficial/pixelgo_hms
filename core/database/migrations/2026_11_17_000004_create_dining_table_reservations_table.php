<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Additive only: creates dining_table_reservations table if it does not exist.
     */
    public function up(): void
    {
        if (!Schema::hasTable('dining_table_reservations')) {
            Schema::create('dining_table_reservations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedInteger('owner_id')->index();
                $table->unsignedBigInteger('outlet_id')->index();
                $table->unsignedBigInteger('hotel_id')->nullable()->index();
                $table->unsignedBigInteger('table_id')->nullable()->index();
                $table->string('reservation_type', 30)->default('restaurant'); // restaurant, bar
                $table->string('reservation_number', 50)->unique();
                $table->string('guest_name');
                $table->string('guest_email')->nullable();
                $table->string('guest_phone', 30);
                $table->integer('guests_count')->default(2);
                $table->date('reservation_date');
                $table->string('time_slot', 20); // e.g. "19:30"
                $table->text('special_requests')->nullable();
                $table->string('status', 30)->default('pending'); // pending, confirmed, seated, completed, cancelled
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dining_table_reservations');
    }
};
