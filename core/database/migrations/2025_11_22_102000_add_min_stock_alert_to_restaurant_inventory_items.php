<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('restaurant_inventory_items', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_inventory_items', 'min_stock_alert')) {
                $table->decimal('min_stock_alert', 10, 4)->nullable()->after('current_qty');
            }
        });
    }

    public function down(): void
    {
    }
};

