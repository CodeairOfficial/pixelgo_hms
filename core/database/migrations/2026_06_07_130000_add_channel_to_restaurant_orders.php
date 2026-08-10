<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sprint 5.2 — channel-tagged restaurant orders.
 *
 * `mode` (dine_in/takeaway/room_delivery) was the only channel-ish column;
 * it doesn't capture the *source* of an online order (Zomato vs Swiggy vs
 * DotPe vs direct). Petpooja's anti-leakage feature pivots on channel-tagged
 * reconciliation reports, and Indian aggregator commission accounting
 * requires per-channel tracking.
 *
 * Columns added (all nullable):
 *   - source_channel    : 'direct' | 'zomato' | 'swiggy' | 'dotpe' | 'dunzo' | 'shadowfax' | 'other'
 *   - channel_order_id  : external id from the aggregator
 *   - channel_commission: ₹ amount the aggregator deducts (their commission)
 *   - channel_payout    : ₹ net payout the aggregator settles
 *   - channel_payload   : full JSON of the aggregator webhook payload (audit trail)
 *
 * Plus a `restaurant_order_channels` config table where vendors set the
 * per-channel commission rate so reports can validate aggregator deductions
 * against what was contracted.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $t) {
                if (!Schema::hasColumn('restaurant_orders', 'source_channel')) {
                    $t->string('source_channel', 32)->default('direct')->after('mode');
                }
                if (!Schema::hasColumn('restaurant_orders', 'channel_order_id')) {
                    $t->string('channel_order_id', 128)->nullable()->after('source_channel');
                }
                if (!Schema::hasColumn('restaurant_orders', 'channel_commission')) {
                    $t->decimal('channel_commission', 28, 8)->default(0)->after('channel_order_id');
                }
                if (!Schema::hasColumn('restaurant_orders', 'channel_payout')) {
                    $t->decimal('channel_payout', 28, 8)->default(0)->after('channel_commission');
                }
                if (!Schema::hasColumn('restaurant_orders', 'channel_payload')) {
                    $t->json('channel_payload')->nullable()->after('channel_payout');
                }
            });

            try {
                $exists = DB::select("SHOW INDEX FROM `restaurant_orders` WHERE Key_name = ?", ['restaurant_orders_vendor_channel_idx']);
                if (empty($exists)) {
                    Schema::table('restaurant_orders', function (Blueprint $t) {
                        $t->index(['vendor_id', 'source_channel'], 'restaurant_orders_vendor_channel_idx');
                    });
                }
            } catch (\Exception $e) {}
        }

        if (!Schema::hasTable('restaurant_order_channels')) {
            Schema::create('restaurant_order_channels', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('owner_id')->index();
                $t->string('channel', 32);
                $t->decimal('commission_pct', 5, 2)->default(0);
                $t->string('webhook_secret', 191)->nullable();
                $t->boolean('is_active')->default(true);
                $t->timestamps();
                $t->unique(['owner_id', 'channel']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('restaurant_orders')) {
            Schema::table('restaurant_orders', function (Blueprint $t) {
                try { $t->dropIndex('restaurant_orders_vendor_channel_idx'); } catch (\Throwable $e) {}
                foreach (['source_channel', 'channel_order_id', 'channel_commission', 'channel_payout', 'channel_payload'] as $c) {
                    if (Schema::hasColumn('restaurant_orders', $c)) {
                        $t->dropColumn($c);
                    }
                }
            });
        }
        Schema::dropIfExists('restaurant_order_channels');
    }
};
