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
        Schema::table('payment_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_logs', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->after('amount');
            }
            if (!Schema::hasColumn('payment_logs', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('transaction_id');
            }
            if (!Schema::hasColumn('payment_logs', 'status')) {
                $table->string('status')->default('completed')->comment('pending, completed, declined')->after('payment_proof');
            }
            if (!Schema::hasColumn('payment_logs', 'gateway_name')) {
                $table->string('gateway_name')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_logs', function (Blueprint $table) {
            $table->dropColumn(['transaction_id', 'payment_proof', 'status', 'gateway_name']);
        });
    }
};
