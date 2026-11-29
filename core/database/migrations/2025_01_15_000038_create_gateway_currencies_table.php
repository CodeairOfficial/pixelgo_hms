<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `gateway_currencies`.
 *
 * Automatic/ManualGatewayController write name, gateway_alias, currency, symbol, method_code, min_amount, max_amount, fixed_charge, percent_charge, rate, gateway_parameter (encrypted cast on the model) and read image; Deposit::gatewayCurrency() looks up by method_code + currency.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gateway_currencies')) {
            return;
        }

        Schema::create('gateway_currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('gateway_alias')->nullable();
            $table->string('currency')->nullable();
            $table->string('symbol')->nullable();
            $table->integer('method_code')->default(0);
            $table->decimal('min_amount', 28, 8)->default(0);
            $table->decimal('max_amount', 28, 8)->default(0);
            $table->decimal('fixed_charge', 28, 8)->default(0);
            $table->decimal('percent_charge', 28, 8)->default(0);
            $table->decimal('rate', 28, 8)->default(0);
            $table->text('gateway_parameter')->nullable();
            $table->string('image')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gateway_currencies');
    }
};
