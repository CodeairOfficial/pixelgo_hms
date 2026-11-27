<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `transactions`.
 *
 * No migration in the repo ever created this table, yet the Transaction
 * model and the payment / balance / withdrawal flows all write to it,
 * and three later migrations alter it (performance indexes, FKs,
 * currency columns — all guarded by table/column existence). Columns
 * are taken from the code that writes them. The currency columns are
 * NOT created here: the 2026_04_22_000003 migration adds them.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transactions')) {
            return;
        }

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('amount', 28, 8)->default(0);
            $table->decimal('post_balance', 28, 8)->nullable();
            $table->decimal('charge', 28, 8)->default(0);
            $table->string('trx_type', 10)->nullable();
            $table->text('details')->nullable();
            $table->string('trx')->nullable();
            $table->string('remark')->nullable();
            $table->timestamps();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
