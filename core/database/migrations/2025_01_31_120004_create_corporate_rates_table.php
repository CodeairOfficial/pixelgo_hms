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
        Schema::create('corporate_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('room_type_id')->nullable(); // null means applies to all room types
            $table->string('company_name');
            $table->string('company_email')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('contact_person')->nullable();
            $table->text('company_address')->nullable();
            $table->string('contract_number')->nullable();
            $table->enum('rate_type', ['percentage_discount', 'fixed_discount', 'fixed_rate']);
            $table->decimal('daily_rate', 10, 2)->nullable(); // fixed rate or discount amount
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('monthly_rate', 10, 2)->nullable();
            $table->decimal('discount_percentage', 5, 2)->nullable(); // for percentage discounts
            $table->integer('minimum_nights')->nullable();
            $table->integer('minimum_rooms')->nullable();
            $table->date('contract_start_date');
            $table->date('contract_end_date');
            $table->json('applicable_booking_types')->nullable(); // ['daily', 'hourly', 'monthly']
            $table->json('applicable_days')->nullable(); // ['monday', 'tuesday', ...] or null for all days
            $table->boolean('requires_approval')->default(false);
            $table->text('terms_and_conditions')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('cascade');
            $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('cascade');
            
            $table->index(['owner_id', 'company_name', 'is_active']);
            $table->index(['contract_start_date', 'contract_end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corporate_rates');
    }
};