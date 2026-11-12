<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Group 9 (2026-11-12): kitchen ticket states for the staff KDS.
//
// The order status enum (open/in_kitchen/served/billed/paid) has no
// Prepping or Ready state, and the KDS must move a ticket Received ->
// Prepping -> Ready -> Served with the state surviving refreshes and
// shared across devices. A separate nullable column is the smallest
// change: no enum rewrite on a hot table, no other status switch
// touched. NULL reads as 'received' (orders already in the kitchen
// predate this column).
//
// place_of_supply: PosController::placeOrder assigns it (and the
// request validates it) but the column never existed, so EVERY owner
// POS order 500d on the final save and rolled back — no POS order
// could ever reach the kitchen. Added here (unshipped migration)
// instead of a second file: one Group 9 migration, one command.
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('restaurant_orders', 'kitchen_status')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->string('kitchen_status', 20)->nullable()->after('status');
            });
        }
        if (!Schema::hasColumn('restaurant_orders', 'place_of_supply')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->string('place_of_supply', 2)->nullable()->after('customer_gstin');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('restaurant_orders', 'kitchen_status')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->dropColumn('kitchen_status');
            });
        }
        if (Schema::hasColumn('restaurant_orders', 'place_of_supply')) {
            Schema::table('restaurant_orders', function (Blueprint $table) {
                $table->dropColumn('place_of_supply');
            });
        }
    }
};
