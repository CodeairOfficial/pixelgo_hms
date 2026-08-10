<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('restaurant_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('restaurant_orders', 'hold_at')) {
                $table->timestamp('hold_at')->nullable()->after('billed_at');
            }
            if (!Schema::hasColumn('restaurant_orders', 'void_at')) {
                $table->timestamp('void_at')->nullable()->after('hold_at');
            }
            if (!Schema::hasColumn('restaurant_orders', 'void_reason')) {
                $table->string('void_reason')->nullable()->after('void_at');
            }
        });
    }

    public function down(): void
    {
    }
};

