<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 6.2 — Excise stock register.
 *
 * Indian state excise rules require a daily brand-wise opening / receipts /
 * consumption / closing register, exportable in a state-prescribed format
 * for inspector audit. This table holds those daily snapshots.
 *
 * Each row is "for one bar_item on one date, one vendor". Reports aggregate
 * across the date range an inspector asks for.
 *
 * Columns:
 *   - opening_qty / opening_ml    — what was on hand at start of day
 *   - receipts_qty / receipts_ml  — stock added during the day (purchases)
 *   - consumed_qty / consumed_ml  — what was poured/sold (from POS)
 *   - wastage_ml                  — recorded breakage/spillage
 *   - closing_qty / closing_ml    — what should be on hand at end of day
 *   - physical_closing_qty / _ml  — what was actually counted (variance)
 *   - variance_ml                 — closing minus physical, for theft detection
 *   - submitted_to_excise         — whether this snapshot has been exported
 *                                   to the excise portal
 *
 * Generation: a daily job (or admin-triggered "End of day" button) walks
 * bar_order_items + bar_items to compute the snapshot and inserts a row
 * per active brand. Vendors enter physical_closing_* during the closing
 * count; variance is computed automatically.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('excise_stock_registers')) {
            Schema::create('excise_stock_registers', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('owner_id')->index();
                $t->unsignedBigInteger('bar_item_id')->index();
                $t->date('register_date')->index();

                $t->integer('opening_qty')->default(0);
                $t->integer('opening_ml')->nullable();
                $t->integer('receipts_qty')->default(0);
                $t->integer('receipts_ml')->nullable();
                $t->integer('consumed_qty')->default(0);
                $t->integer('consumed_ml')->nullable();
                $t->integer('wastage_ml')->default(0);

                $t->integer('closing_qty')->default(0);
                $t->integer('closing_ml')->nullable();
                $t->integer('physical_closing_qty')->nullable();
                $t->integer('physical_closing_ml')->nullable();
                $t->integer('variance_ml')->nullable();

                $t->boolean('submitted_to_excise')->default(false);
                $t->timestamp('submitted_at')->nullable();
                $t->text('notes')->nullable();
                $t->timestamps();

                $t->unique(['owner_id', 'bar_item_id', 'register_date'], 'excise_owner_item_date_uniq');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('excise_stock_registers');
    }
};
