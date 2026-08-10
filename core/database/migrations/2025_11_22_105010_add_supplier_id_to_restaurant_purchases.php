<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('restaurant_purchases', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_purchases', 'supplier_id')) {
                $table->unsignedBigInteger('supplier_id')->nullable()->after('vendor_id');
                $table->index('supplier_id');
            }
        });
    }

    public function down(): void
    {
    }
};

