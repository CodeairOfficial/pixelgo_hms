<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same missing-value defect as restaurant_orders.status: the
     * Housekeeping controllers (API + web) and the laundry blade validate
     * and assign lowercase pending/processing/completed/delivered, but the
     * enum only listed capitalised Pending/Processing/Ready/Delivered
     * (and has no 'completed' at all), so those saves stored '' or threw
     * while the API still answered success. Keep the capitalised values
     * too: LaundryController::updateStatus validates them.
     */
    public function up(): void
    {
        if (!Schema::hasTable('laundry_orders')) {
            return;
        }
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `laundry_orders` MODIFY `status` ENUM('Pending','Processing','Ready','Delivered','pending','processing','completed','delivered') NOT NULL DEFAULT 'Pending'");
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('laundry_orders')) {
            return;
        }
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `laundry_orders` MODIFY `status` ENUM('Pending','Processing','Ready','Delivered') NOT NULL DEFAULT 'Pending'");
        }
    }
};
