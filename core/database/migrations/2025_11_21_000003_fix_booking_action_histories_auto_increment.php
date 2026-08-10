<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('booking_action_histories')) {
            return;
        }

        $max = (int) (DB::table('booking_action_histories')->max('id') ?? 0);

        $zero = DB::table('booking_action_histories')->where('id', 0)->get();
        foreach ($zero as $row) {
            DB::table('booking_action_histories')
                ->where('id', 0)
                ->where('booking_id', $row->booking_id)
                ->update(['id' => ++$max]);
        }

        $dups = DB::table('booking_action_histories')
            ->select('id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('id')
            ->having('cnt', '>', 1)
            ->get();

        foreach ($dups as $dup) {
            $rows = DB::table('booking_action_histories')->where('id', $dup->id)->orderBy('created_at')->get();
            $first = true;
            foreach ($rows as $row) {
                if ($first) { $first = false; continue; }
                DB::table('booking_action_histories')
                    ->where('id', $row->id)
                    ->where('booking_id', $row->booking_id)
                    ->update(['id' => ++$max]);
            }
        }

        try {
            DB::statement('ALTER TABLE `booking_action_histories` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
    }
};