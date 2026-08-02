<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bar_items', function (Blueprint $table) {
            if (!Schema::hasColumn('bar_items', 'total_ml_dispensed')) {
                $table->decimal('total_ml_dispensed', 28, 8)->default(0)->after('stock_qty');
            }
            if (!Schema::hasColumn('bar_items', 'bottle_capacity_ml')) {
                $table->decimal('bottle_capacity_ml', 28, 8)->default(750)->after('volume_ml');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bar_items', function (Blueprint $table) {
            if (Schema::hasColumn('bar_items', 'total_ml_dispensed')) {
                $table->dropColumn('total_ml_dispensed');
            }
            if (Schema::hasColumn('bar_items', 'bottle_capacity_ml')) {
                $table->dropColumn('bottle_capacity_ml');
            }
        });
    }
};
