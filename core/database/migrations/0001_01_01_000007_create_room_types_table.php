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
        // Merged 2026-11-28: room_types is already created earlier in
        // the chain by database/migrations/0001_01_01_000003b_create_room_types_table.php. Skip so a fresh install does not
        // fail on a duplicate create. Live databases already
        // ran this migration, so this never executes there.
        if (Schema::hasTable('room_types')) {
            return;
        }
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 40);
            $table->unsignedBigInteger('owner_id');
            $table->decimal('daily_price', 28, 8)->default(0);
            $table->decimal('hourly_price', 28, 8)->default(0);
            $table->decimal('monthly_price', 28, 8)->default(0);
            $table->integer('discount_percentage')->default(0);
            $table->integer('total_adult')->default(1);
            $table->integer('total_child')->default(0);
            $table->text('description')->nullable();
            $table->string('image', 255)->nullable();
            $table->tinyInteger('status')->default(1)->comment('0: inactive, 1: active');
            $table->boolean('is_hourly_enabled')->default(false);
            $table->boolean('is_monthly_enabled')->default(false);
            $table->integer('minimum_monthly_days')->default(30);
            $table->decimal('monthly_discount_percentage', 5, 2)->default(0);
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};