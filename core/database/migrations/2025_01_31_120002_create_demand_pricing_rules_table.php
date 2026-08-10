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
        Schema::create('demand_pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('room_type_id')->nullable(); // null means applies to all room types
            $table->string('name'); // e.g., "High Demand", "Low Occupancy"
            $table->text('description')->nullable();
            $table->integer('occupancy_threshold_min')->default(0); // minimum occupancy percentage
            $table->integer('occupancy_threshold_max')->default(100); // maximum occupancy percentage
            $table->enum('pricing_type', ['percentage', 'fixed_amount'])->default('percentage');
            $table->decimal('daily_adjustment', 10, 2)->default(0); // percentage or fixed amount
            $table->decimal('hourly_adjustment', 10, 2)->default(0);
            $table->decimal('monthly_adjustment', 10, 2)->default(0);
            $table->integer('days_in_advance')->default(0); // how many days in advance to apply
            $table->integer('priority')->default(1); // higher number = higher priority
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('cascade');
            
            $table->index(['owner_id', 'occupancy_threshold_min', 'occupancy_threshold_max'], 'demand_pricing_owner_occupancy_idx');
            $table->index(['room_type_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demand_pricing_rules');
    }
};