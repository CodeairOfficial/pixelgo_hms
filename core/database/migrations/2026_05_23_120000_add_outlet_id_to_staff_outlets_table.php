<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('staff_outlets')) {
            return;
        }

        Schema::table('staff_outlets', function (Blueprint $table) {
            if (!Schema::hasColumn('staff_outlets', 'outlet_id')) {
                $table->unsignedBigInteger('outlet_id')->nullable()->after('hotel_id');
                $table->index(['staff_id', 'outlet_id'], 'staff_outlets_staff_outlet_idx');
            }
        });

        // Backfill outlet_id from hotel_id where the hotel itself was scoped to an outlet
        if (Schema::hasColumn('hotels', 'outlet_id')) {
            DB::statement('
                UPDATE staff_outlets so
                INNER JOIN hotels h ON h.id = so.hotel_id
                SET so.outlet_id = h.outlet_id
                WHERE so.outlet_id IS NULL AND h.outlet_id IS NOT NULL
            ');
        }

        // Backfill remaining rows: pick the staff owner's default hotel outlet
        $rows = DB::table('staff_outlets as so')
            ->whereNull('so.outlet_id')
            ->select('so.id', 'so.staff_id')
            ->get();

        foreach ($rows as $row) {
            $parentId = DB::table('owners')->where('id', $row->staff_id)->value('parent_id');
            if (!$parentId) {
                continue;
            }

            $outletId = DB::table('business_outlets')
                ->where('owner_id', $parentId)
                ->where('module', 'hotel')
                ->where('is_default', true)
                ->value('id');

            if (!$outletId) {
                $outletId = DB::table('business_outlets')
                    ->where('owner_id', $parentId)
                    ->where('module', 'hotel')
                    ->value('id');
            }

            if ($outletId) {
                DB::table('staff_outlets')->where('id', $row->id)->update(['outlet_id' => $outletId]);
            }
        }

        // Add FK after backfill. (Was Blueprint::getConnection()
        // ->getDoctrineSchemaManager(); Blueprint has no getConnection
        // and doctrine/dbal is not installed. Use INFORMATION_SCHEMA.)
        $fkExists = DB::selectOne("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'staff_outlets' AND CONSTRAINT_NAME = 'staff_outlets_outlet_id_foreign' AND REFERENCED_TABLE_NAME IS NOT NULL");
        if (!$fkExists && Schema::hasColumn('staff_outlets', 'outlet_id')) {
            Schema::table('staff_outlets', function (Blueprint $table) {
                $table->foreign('outlet_id', 'staff_outlets_outlet_id_foreign')
                    ->references('id')->on('business_outlets')
                    ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('staff_outlets')) {
            return;
        }

        $fkExists = DB::selectOne("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'staff_outlets' AND CONSTRAINT_NAME = 'staff_outlets_outlet_id_foreign' AND REFERENCED_TABLE_NAME IS NOT NULL");
        if ($fkExists) {
            Schema::table('staff_outlets', function (Blueprint $table) {
                $table->dropForeign('staff_outlets_outlet_id_foreign');
            });
        }

        $indexExists = DB::selectOne("SELECT INDEX_NAME FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'staff_outlets' AND INDEX_NAME = 'staff_outlets_staff_outlet_idx'");
        if ($indexExists) {
            Schema::table('staff_outlets', function (Blueprint $table) {
                $table->dropIndex('staff_outlets_staff_outlet_idx');
            });
        }

        Schema::table('staff_outlets', function (Blueprint $table) {
            if (Schema::hasColumn('staff_outlets', 'outlet_id')) {
                $table->dropColumn('outlet_id');
            }
        });
    }
};
