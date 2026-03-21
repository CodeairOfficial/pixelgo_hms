<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('guests')) {
            try { DB::statement('ALTER TABLE `guests` MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT'); } catch (\Throwable $e) {}
        }
        if (Schema::hasTable('restaurant_tables')) {
            try { DB::statement('ALTER TABLE `restaurant_tables` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT'); } catch (\Throwable $e) {}
        }
        if (Schema::hasTable('restaurant_orders')) {
            try { DB::statement('ALTER TABLE `restaurant_orders` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT'); } catch (\Throwable $e) {}
        }
        if (Schema::hasTable('restaurant_order_items')) {
            try { DB::statement('ALTER TABLE `restaurant_order_items` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT'); } catch (\Throwable $e) {}
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('guests')) {
            try { DB::statement('ALTER TABLE `guests` MODIFY `id` bigint(20) NOT NULL'); } catch (\Throwable $e) {}
        }
        if (Schema::hasTable('restaurant_tables')) {
            try { DB::statement('ALTER TABLE `restaurant_tables` MODIFY `id` bigint(20) UNSIGNED NOT NULL'); } catch (\Throwable $e) {}
        }
    }
};