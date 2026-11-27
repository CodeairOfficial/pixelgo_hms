<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `withdraw_methods`.
 *
 * Admin WithdrawMethodController writes form_id, name, image, rate, min_limit, max_limit, fixed_charge, percent_charge, description (from instruction), currency; the model casts user_data to object and belongsTo Form.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('withdraw_methods')) {
            return;
        }

        Schema::create('withdraw_methods', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('form_id')->default(0);
            $table->string('name')->nullable();
            $table->string('image')->nullable();
            $table->string('currency')->nullable();
            $table->decimal('rate', 28, 8)->default(0);
            $table->decimal('min_limit', 28, 8)->default(0);
            $table->decimal('max_limit', 28, 8)->default(0);
            $table->decimal('fixed_charge', 28, 8)->default(0);
            $table->decimal('percent_charge', 28, 8)->default(0);
            $table->text('description')->nullable();
            $table->text('user_data')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdraw_methods');
    }
};
