<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * RestaurantOrderController::status() validates and assigns 'hold'
     * and 'void', but the enum only listed open/in_kitchen/served/
     * billed/paid, so those saves stored '' (non-strict) or threw
     * (strict) while the API still answered "updated". ALTER ... MODIFY
     * keeps every live row; dropping and re-adding the column would not.
     */
    public function up(): void
    {
        if (!Schema::hasTable('restaurant_orders')) {
            return;
        }
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('open','in_kitchen','served','billed','paid','hold','void') NOT NULL DEFAULT 'open'");
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('restaurant_orders')) {
            return;
        }
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('open','in_kitchen','served','billed','paid') NOT NULL DEFAULT 'open'");
        }
    }
};
