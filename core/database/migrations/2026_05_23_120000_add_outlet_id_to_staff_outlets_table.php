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

        // Add FK after backfill
        Schema::table('staff_outlets', function (Blueprint $table) {
            $sm = $table->getConnection()->getDoctrineSchemaManager();
            $existingFks = collect($sm->listTableForeignKeys('staff_outlets'))->map->getName()->toArray();

            if (!in_array('staff_outlets_outlet_id_foreign', $existingFks)) {
                $table->foreign('outlet_id', 'staff_outlets_outlet_id_foreign')
                    ->references('id')->on('business_outlets')
                    ->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('staff_outlets')) {
            return;
        }

        Schema::table('staff_outlets', function (Blueprint $table) {
            $sm = $table->getConnection()->getDoctrineSchemaManager();
            $existingFks = collect($sm->listTableForeignKeys('staff_outlets'))->map->getName()->toArray();

            if (in_array('staff_outlets_outlet_id_foreign', $existingFks)) {
                $table->dropForeign('staff_outlets_outlet_id_foreign');
            }

            $indexes = collect($sm->listTableIndexes('staff_outlets'))->keys()->toArray();
            if (in_array('staff_outlets_staff_outlet_idx', $indexes)) {
                $table->dropIndex('staff_outlets_staff_outlet_idx');
            }

            if (Schema::hasColumn('staff_outlets', 'outlet_id')) {
                $table->dropColumn('outlet_id');
            }
        });
    }
};
