<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guest_accounts', function (Blueprint $table) {
            if (!Schema::hasColumn('guest_accounts', 'module_type')) {
                $table->string('module_type', 50)->nullable()->after('outlet_id')
                    ->comment('hotel|restaurant|bar|banquet|resort');
            }
        });

        Schema::table('guests', function (Blueprint $table) {
            if (!Schema::hasColumn('guests', 'outlet_id')) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('guests', 'module_type')) {
                $table->string('module_type', 50)->nullable()->after('outlet_id')
                    ->comment('hotel|restaurant|bar|banquet|resort');
            }
            if (!Schema::hasColumn('guests', 'hotel_id')) {
                $table->unsignedBigInteger('hotel_id')->nullable()->after('module_type');
            }
        });

        // Add foreign keys only if they don't exist
        if (Schema::hasColumn('guests', 'outlet_id')) {
            try { Schema::table('guests', fn(Blueprint $t) => $t->foreign('outlet_id')->references('id')->on('business_outlets')->onDelete('set null')); } catch (\Exception $e) {}
        }
        if (Schema::hasColumn('guests', 'hotel_id')) {
            try { Schema::table('guests', fn(Blueprint $t) => $t->foreign('hotel_id')->references('id')->on('hotels')->onDelete('set null')); } catch (\Exception $e) {}
        }
    }

    public function down(): void
    {
        Schema::table('guest_accounts', function (Blueprint $table) {
            if (Schema::hasColumn('guest_accounts', 'module_type')) {
                $table->dropColumn('module_type');
            }
        });

        Schema::table('guests', function (Blueprint $table) {
            if (Schema::hasColumn('guests', 'outlet_id')) {
                try { $table->dropForeign(['outlet_id']); } catch (\Exception $e) {}
                $table->dropColumn('outlet_id');
            }
            if (Schema::hasColumn('guests', 'module_type')) {
                $table->dropColumn('module_type');
            }
            if (Schema::hasColumn('guests', 'hotel_id')) {
                try { $table->dropForeign(['hotel_id']); } catch (\Exception $e) {}
                $table->dropColumn('hotel_id');
            }
        });
    }
};
