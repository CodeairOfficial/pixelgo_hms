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
        // Renamed from 0001_01_01_000007 so room_types exists before the
        // rooms migration (000004) references it. Guarded so a live
        // database that already ran the old name simply no-ops.
        if (!Schema::hasTable('room_types')) {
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};