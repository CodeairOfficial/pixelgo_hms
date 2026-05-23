<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $tables = [
        'loyalty_rewards',
        'loyalty_redemptions',
        'loyalty_point_histories',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) use ($table) {
                if (!Schema::hasColumn($table, 'owner_id')) {
                    $t->unsignedBigInteger('owner_id')->nullable()->after('id');
                }
                if (!Schema::hasColumn($table, 'hotel_id')) {
                    $t->unsignedBigInteger('hotel_id')->nullable()->after('owner_id');
                }
                if (!Schema::hasColumn($table, 'outlet_id')) {
                    $t->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id');
                }
            });

            // Composite index (owner_id, outlet_id) for scoped queries
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $indexes = collect($sm->listTableIndexes($table))->keys()->toArray();
            $idxName = "{$table}_owner_outlet_idx";
            if (!in_array($idxName, $indexes)) {
                Schema::table($table, function (Blueprint $t) use ($idxName) {
                    $t->index(['owner_id', 'outlet_id'], $idxName);
                });
            }

            // FK to business_outlets (set null on delete)
            $fks = collect($sm->listTableForeignKeys($table))->map->getName()->toArray();
            $fkName = "{$table}_outlet_id_foreign";
            if (!in_array($fkName, $fks) && Schema::hasTable('business_outlets')) {
                Schema::table($table, function (Blueprint $t) use ($fkName) {
                    $t->foreign('outlet_id', $fkName)
                        ->references('id')->on('business_outlets')
                        ->onDelete('set null');
                });
            }
        }

        // Backfill: rewards have no inherent user — leave owner_id null for existing global rewards.
        // For redemptions & histories: derive owner_id from the user's most recent booking,
        // and outlet_id from the booking's hotel if available. Safe best-effort backfill.
        if (Schema::hasTable('loyalty_redemptions') && Schema::hasTable('bookings')) {
            DB::statement('
                UPDATE loyalty_redemptions lr
                INNER JOIN (
                    SELECT b.user_id, b.owner_id, b.hotel_id, MAX(b.id) AS latest
                    FROM bookings b
                    GROUP BY b.user_id
                ) bx ON bx.user_id = lr.user_id
                SET lr.owner_id = bx.owner_id, lr.hotel_id = bx.hotel_id
                WHERE lr.owner_id IS NULL
            ');

            // Map hotel_id → outlet_id where the hotel has been outlet-tagged
            if (Schema::hasColumn('hotels', 'outlet_id')) {
                DB::statement('
                    UPDATE loyalty_redemptions lr
                    INNER JOIN hotels h ON h.id = lr.hotel_id
                    SET lr.outlet_id = h.outlet_id
                    WHERE lr.outlet_id IS NULL AND h.outlet_id IS NOT NULL
                ');
            }
        }

        if (Schema::hasTable('loyalty_point_histories') && Schema::hasTable('bookings')) {
            DB::statement('
                UPDATE loyalty_point_histories lph
                INNER JOIN (
                    SELECT b.user_id, b.owner_id, b.hotel_id, MAX(b.id) AS latest
                    FROM bookings b
                    GROUP BY b.user_id
                ) bx ON bx.user_id = lph.user_id
                SET lph.owner_id = bx.owner_id, lph.hotel_id = bx.hotel_id
                WHERE lph.owner_id IS NULL
            ');

            if (Schema::hasColumn('hotels', 'outlet_id')) {
                DB::statement('
                    UPDATE loyalty_point_histories lph
                    INNER JOIN hotels h ON h.id = lph.hotel_id
                    SET lph.outlet_id = h.outlet_id
                    WHERE lph.outlet_id IS NULL AND h.outlet_id IS NOT NULL
                ');
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }

            $sm = Schema::getConnection()->getDoctrineSchemaManager();

            $fks = collect($sm->listTableForeignKeys($table))->map->getName()->toArray();
            $fkName = "{$table}_outlet_id_foreign";
            if (in_array($fkName, $fks)) {
                Schema::table($table, function (Blueprint $t) use ($fkName) {
                    $t->dropForeign($fkName);
                });
            }

            $indexes = collect($sm->listTableIndexes($table))->keys()->toArray();
            $idxName = "{$table}_owner_outlet_idx";
            if (in_array($idxName, $indexes)) {
                Schema::table($table, function (Blueprint $t) use ($idxName) {
                    $t->dropIndex($idxName);
                });
            }

            Schema::table($table, function (Blueprint $t) use ($table) {
                if (Schema::hasColumn($table, 'outlet_id')) $t->dropColumn('outlet_id');
                if (Schema::hasColumn($table, 'hotel_id')) $t->dropColumn('hotel_id');
                if (Schema::hasColumn($table, 'owner_id')) $t->dropColumn('owner_id');
            });
        }
    }
};
