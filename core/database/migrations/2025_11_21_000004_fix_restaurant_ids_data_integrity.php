<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $this->fixIdsAndEnableAutoIncrement('restaurant_tables', ['vendor_id', 'area_id', 'name']);
        $this->fixIdsAndEnableAutoIncrement('restaurant_orders', ['vendor_id', 'mode', 'table_id', 'booking_id', 'created_at']);
        $this->fixIdsAndEnableAutoIncrement('restaurant_order_items', ['order_id', 'item_id', 'variant_id', 'created_at']);
    }

    private function fixIdsAndEnableAutoIncrement(string $table, array $identityColumns): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        $maxId = (int) (DB::table($table)->max('id') ?? 0);

        $zeroRows = DB::table($table)->where('id', 0)->get();
        foreach ($zeroRows as $row) {
            $query = DB::table($table);
            foreach ($identityColumns as $col) {
                if (Schema::hasColumn($table, $col)) {
                    $query->where($col, $row->{$col});
                }
            }
            $query->update(['id' => ++$maxId]);
        }

        $dups = DB::table($table)
            ->select('id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('id')
            ->having('cnt', '>', 1)
            ->get();

        foreach ($dups as $dup) {
            $orderColumn = Schema::hasColumn($table, 'created_at') ? 'created_at' : 'id';
            $rows = DB::table($table)->where('id', $dup->id)->orderBy($orderColumn)->get();
            $first = true;
            foreach ($rows as $row) {
                if ($first) { $first = false; continue; }
                $query = DB::table($table);
                foreach ($identityColumns as $col) {
                    if (Schema::hasColumn($table, $col)) {
                        $query->where($col, $row->{$col});
                    }
                }
                $query->update(['id' => ++$maxId]);
            }
        }

        try {
            DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
    }
};