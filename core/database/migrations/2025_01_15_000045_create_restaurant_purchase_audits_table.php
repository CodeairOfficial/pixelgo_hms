<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fresh-install base table for `restaurant_purchase_audits`.
 *
 * Owner and Api RestaurantPurchaseController insert exactly purchase_id, vendor_id, hotel_id, deleted_by, deleted_at, notes (plus outlet_id when the column exists) on purchase deletion, guarded by Schema::hasTable.
 * Guarded with Schema::hasTable so re-running on the live database,
 * where the table may already exist, does not fail. No foreign keys,
 * following the foundation base tables (pages, extensions, frontends).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('restaurant_purchase_audits')) {
            return;
        }

        Schema::create('restaurant_purchase_audits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_id')->default(0);
            $table->unsignedBigInteger('vendor_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->unsignedBigInteger('outlet_id')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_purchase_audits');
    }
};
