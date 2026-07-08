<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 6.1 — peg-level bar POS.
 *
 * Indian bars sell hard liquor in measured pours (typically 30/60/90 ml) per
 * peg, not by the bottle. The current schema only tracks `qty` (integer
 * pegs) without recording the pour size, which means:
 *   - reports can't differentiate a "1 × 60ml whiskey" line from a "1 × 30ml"
 *   - variance reports (ideal-vs-actual pour for theft detection) are
 *     impossible because the served ml is unknown
 *   - the bar_items.stock_qty decrement has no relationship to ml served
 *
 * Add `pour_ml` to bar_order_items and `pour_sizes` (json) to bar_items so
 * a vendor can configure which pours are sold for each brand (typically
 * `["30","60","90"]` for spirits, `["330","500","650"]` for beer, etc.).
 *
 * Variance accounting is layered on top by the excise register (S6.2).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bar_order_items')) {
            Schema::table('bar_order_items', function (Blueprint $t) {
                if (!Schema::hasColumn('bar_order_items', 'pour_ml')) {
                    $t->integer('pour_ml')->nullable()->after('qty');
                }
                if (!Schema::hasColumn('bar_order_items', 'pour_total_ml')) {
                    $t->integer('pour_total_ml')->nullable()->after('pour_ml');
                }
            });
        }

        if (Schema::hasTable('bar_items')) {
            Schema::table('bar_items', function (Blueprint $t) {
                if (!Schema::hasColumn('bar_items', 'pour_sizes')) {
                    // Per-brand list of legal pour sizes for the POS dropdown.
                    // e.g. ["30","60","90"] for spirits, ["330","500"] for beer.
                    $t->json('pour_sizes')->nullable()->after('volume_ml');
                }
                if (!Schema::hasColumn('bar_items', 'stock_ml')) {
                    // Total ml on hand. Bigger than stock_qty * volume_ml when
                    // tracking partial bottles. Reporting reconciles this
                    // against pour_total_ml summed across orders.
                    $t->integer('stock_ml')->nullable()->after('stock_qty');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bar_order_items')) {
            Schema::table('bar_order_items', function (Blueprint $t) {
                if (Schema::hasColumn('bar_order_items', 'pour_ml')) {
                    $t->dropColumn('pour_ml');
                }
                if (Schema::hasColumn('bar_order_items', 'pour_total_ml')) {
                    $t->dropColumn('pour_total_ml');
                }
            });
        }
        if (Schema::hasTable('bar_items')) {
            Schema::table('bar_items', function (Blueprint $t) {
                if (Schema::hasColumn('bar_items', 'pour_sizes')) {
                    $t->dropColumn('pour_sizes');
                }
                if (Schema::hasColumn('bar_items', 'stock_ml')) {
                    $t->dropColumn('stock_ml');
                }
            });
        }
    }
};
