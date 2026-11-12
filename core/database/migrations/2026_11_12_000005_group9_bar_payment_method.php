<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Group 9 (2026-11-12): bar_orders.payment_method.
//
// BarOrderController::placeOrder assigns payment_method on every order
// (and verifyRazorpay assigns 'razorpay'), but the column never
// existed, so EVERY bar order failed on insert (the controller catches
// the QueryException and returns a 200 with status=error, so the
// failure looked like a silent no-op). Without this column no bar
// order — and no room-charge folio posting — can ever persist.
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('bar_orders', 'payment_method')) {
            Schema::table('bar_orders', function (Blueprint $table) {
                $table->string('payment_method', 20)->nullable()->after('payment_status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('bar_orders', 'payment_method')) {
            Schema::table('bar_orders', function (Blueprint $table) {
                $table->dropColumn('payment_method');
            });
        }
    }
};
