<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurant_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_orders', 'tip_amount')) {
                $table->decimal('tip_amount', 28, 8)->nullable()->after('paid_amount');
            }
            if (!Schema::hasColumn('restaurant_orders', 'service_charge_amount')) {
                $table->decimal('service_charge_amount', 28, 8)->nullable()->after('tip_amount');
            }
            if (!Schema::hasColumn('restaurant_orders', 'in_kitchen_at')) {
                $table->timestamp('in_kitchen_at')->nullable()->after('charge_to_room');
            }
            if (!Schema::hasColumn('restaurant_orders', 'served_at')) {
                $table->timestamp('served_at')->nullable()->after('in_kitchen_at');
            }
            if (!Schema::hasColumn('restaurant_orders', 'billed_at')) {
                $table->timestamp('billed_at')->nullable()->after('served_at');
            }
            if (!Schema::hasColumn('restaurant_orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('billed_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('restaurant_orders', function (Blueprint $table) {
            if (Schema::hasColumn('restaurant_orders', 'tip_amount')) {
                $table->dropColumn('tip_amount');
            }
            if (Schema::hasColumn('restaurant_orders', 'service_charge_amount')) {
                $table->dropColumn('service_charge_amount');
            }
            if (Schema::hasColumn('restaurant_orders', 'in_kitchen_at')) {
                $table->dropColumn('in_kitchen_at');
            }
            if (Schema::hasColumn('restaurant_orders', 'served_at')) {
                $table->dropColumn('served_at');
            }
            if (Schema::hasColumn('restaurant_orders', 'billed_at')) {
                $table->dropColumn('billed_at');
            }
            if (Schema::hasColumn('restaurant_orders', 'paid_at')) {
                $table->dropColumn('paid_at');
            }
        });
    }
};

