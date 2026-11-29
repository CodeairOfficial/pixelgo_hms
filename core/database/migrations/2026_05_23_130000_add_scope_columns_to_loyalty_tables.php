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

            // Composite index (owner_id, outlet_id) for scoped queries.
            // (Was Schema::getConnection()->getDoctrineSchemaManager();
            // doctrine/dbal is not installed. Use INFORMATION_SCHEMA.)
            $idxName = "{$table}_owner_outlet_idx";
            $idxExists = DB::selectOne("SELECT INDEX_NAME FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?", [$table, $idxName]);
            if (!$idxExists) {
                Schema::table($table, function (Blueprint $t) use ($idxName) {
                    $t->index(['owner_id', 'outlet_id'], $idxName);
                });
            }

            // FK to business_outlets (set null on delete)
            $fkName = "{$table}_outlet_id_foreign";
            $fkExists = DB::selectOne("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL", [$table, $fkName]);
            if (!$fkExists && Schema::hasTable('business_outlets')) {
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

            $fkName = "{$table}_outlet_id_foreign";
            $fkExists = DB::selectOne("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL", [$table, $fkName]);
            if ($fkExists) {
                Schema::table($table, function (Blueprint $t) use ($fkName) {
                    $t->dropForeign($fkName);
                });
            }

            $idxName = "{$table}_owner_outlet_idx";
            $idxExists = DB::selectOne("SELECT INDEX_NAME FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?", [$table, $idxName]);
            if ($idxExists) {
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
