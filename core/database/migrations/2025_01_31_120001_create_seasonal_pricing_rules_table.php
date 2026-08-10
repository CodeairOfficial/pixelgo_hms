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
        Schema::create('seasonal_pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('room_type_id')->nullable(); // null means applies to all room types
            $table->string('name'); // e.g., "Summer Season", "Winter Holiday"
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('pricing_type', ['percentage', 'fixed_amount'])->default('percentage');
            $table->decimal('daily_adjustment', 10, 2)->default(0); // percentage or fixed amount
            $table->decimal('hourly_adjustment', 10, 2)->default(0);
            $table->decimal('monthly_adjustment', 10, 2)->default(0);
            $table->json('applicable_days')->nullable(); // ['monday', 'tuesday', ...] or null for all days
            $table->integer('priority')->default(1); // higher number = higher priority
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('cascade');
            
            $table->index(['owner_id', 'start_date', 'end_date']);
            $table->index(['room_type_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seasonal_pricing_rules');
    }
};