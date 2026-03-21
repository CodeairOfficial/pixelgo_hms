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
        Schema::table('owners', function (Blueprint $table) {
            if (!Schema::hasColumn('owners', 'auto_payment')) {
                $table->boolean('auto_payment')->default(0)->after('expire_at');
            }
            if (!Schema::hasColumn('owners', 'razorpay_customer_id')) {
                $table->string('razorpay_customer_id')->nullable()->after('auto_payment');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->dropColumn(['auto_payment', 'razorpay_customer_id']);
        });
    }
};