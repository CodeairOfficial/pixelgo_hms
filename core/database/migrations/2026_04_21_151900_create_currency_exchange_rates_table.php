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
        if (!Schema::hasTable('currency_exchange_rates')) {
            Schema::create('currency_exchange_rates', function (Blueprint $table) {
                $table->id();
                $table->string('base_currency', 10)->default('USD');
                $table->string('target_currency', 10);
                $table->decimal('exchange_rate', 20, 8);
                $table->decimal('inverse_rate', 20, 8)->nullable();
                $table->string('source', 50)->default('manual'); // manual, openexchangerates, fixer, etc.
                $table->timestamp('last_updated_at');
                $table->timestamp('next_update_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->decimal('surcharge_percentage', 5, 2)->default(0); // Additional charge for conversion
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->unique(['base_currency', 'target_currency']);
                $table->index(['base_currency', 'is_active']);
                $table->index(['target_currency', 'is_active']);
            });
        }

        if (!Schema::hasTable('currency_conversion_logs')) {
            Schema::create('currency_conversion_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->unsignedBigInteger('booking_id')->nullable();
                $table->unsignedBigInteger('transaction_id')->nullable();
                $table->string('from_currency', 10);
                $table->decimal('from_amount', 28, 8);
                $table->string('to_currency', 10);
                $table->decimal('to_amount', 28, 8);
                $table->decimal('exchange_rate', 20, 8);
                $table->decimal('surcharge_amount', 28, 8)->default(0);
                $table->decimal('total_converted', 28, 8);
                $table->string('conversion_type', 50); // booking_payment, withdrawal, deposit, manual
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['owner_id', 'created_at']);
                $table->index(['booking_id']);
                $table->index(['transaction_id']);
                $table->index(['from_currency', 'to_currency', 'created_at'], 'curr_conv_log_from_to_created_idx');
            });
        }

        if (!Schema::hasTable('currency_configurations')) {
            Schema::create('currency_configurations', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('owner_id')->nullable();
                $table->string('default_currency', 10)->default('USD');
                $table->json('supported_currencies')->nullable(); // Array of supported currencies
                $table->boolean('auto_update_rates')->default(false);
                $table->string('exchange_rate_provider', 50)->nullable(); // openexchangerates, fixer, etc.
                $table->string('api_key', 255)->nullable();
                $table->integer('update_frequency_hours')->default(24);
                $table->decimal('default_surcharge_percentage', 5, 2)->default(0);
                $table->boolean('round_converted_amounts')->default(true);
                $table->integer('rounding_decimals')->default(2);
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->unique(['owner_id']);
                $table->index(['default_currency']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_configurations');
        Schema::dropIfExists('currency_conversion_logs');
        Schema::dropIfExists('currency_exchange_rates');
    }
};