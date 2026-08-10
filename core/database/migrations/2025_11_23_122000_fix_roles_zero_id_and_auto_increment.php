<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('roles')) { return; }

        $zeros = DB::table('roles')->where('id', 0)->get();
        $max   = (int) (DB::table('roles')->max('id') ?? 0);
        foreach ($zeros as $row) {
            $max++;
            DB::table('roles')->where('id', 0)->where('name', $row->name)->update(['id' => $max]);
        }

        try {
            DB::statement('ALTER TABLE `roles` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
            $max = (int) (DB::table('roles')->max('id') ?? 0);
            DB::statement('ALTER TABLE `roles` AUTO_INCREMENT = '.($max + 1));
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        
    }
};

