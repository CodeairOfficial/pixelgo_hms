<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('permissions')) {
            return;
        }

        $maxId = (int) (DB::table('permissions')->max('id') ?? 0);

        $zeroRows = DB::table('permissions')->where('id', 0)->get();
        foreach ($zeroRows as $row) {
            DB::table('permissions')
                ->where('id', 0)
                ->where('code', $row->code)
                ->update(['id' => ++$maxId]);
        }

        $dups = DB::table('permissions')
            ->select('id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('id')
            ->having('cnt', '>', 1)
            ->get();

        foreach ($dups as $dup) {
            $rows = DB::table('permissions')->where('id', $dup->id)->orderBy('code')->get();
            $first = true;
            foreach ($rows as $row) {
                if ($first) { $first = false; continue; }
                DB::table('permissions')
                    ->where('id', $row->id)
                    ->where('code', $row->code)
                    ->update(['id' => ++$maxId]);
            }
        }

        try {
            DB::statement('ALTER TABLE `permissions` MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT');
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
    }
};