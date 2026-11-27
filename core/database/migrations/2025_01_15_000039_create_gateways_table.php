<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `gateways`.
 *
 * Gateway model casts gateway_parameters (encrypted:object), supported_currencies, crypto, extra to object; Automatic/ManualGatewayController read/write code, name, alias, image, status, gateway_parameters, supported_currencies, crypto; Deposit belongsTo Gateway on method_code = code.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gateways')) {
            return;
        }

        Schema::create('gateways', function (Blueprint $table) {
            $table->id();
            $table->integer('code')->unique();
            $table->string('name')->nullable();
            $table->string('alias')->nullable()->unique();
            $table->string('image')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->text('gateway_parameters')->nullable();
            $table->text('supported_currencies')->nullable();
            $table->tinyInteger('crypto')->default(0);
            $table->text('extra')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gateways');
    }
};
