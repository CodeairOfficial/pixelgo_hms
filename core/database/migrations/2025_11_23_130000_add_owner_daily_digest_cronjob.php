<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('cron_jobs') || !Schema::hasTable('cron_schedules')) {
            return;
        }

        $scheduleId = DB::table('cron_schedules')->where('interval', 86400)->value('id');
        if (!$scheduleId) {
            $scheduleId = DB::table('cron_schedules')->insertGetId([
                'interval' => 86400,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $exists = DB::table('cron_jobs')->where('alias', 'owner_daily_digest')->exists();
        if (!$exists) {
            DB::table('cron_jobs')->insert([
                'alias' => 'owner_daily_digest',
                'cron_schedule_id' => $scheduleId,
                'is_default' => 1,
                'is_running' => 1,
                'action' => json_encode(["\\App\\Http\\Controllers\\CronController", "ownerDailyDigest"]),
                'next_run' => now()->addDay()->startOfDay(),
                'last_run' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
    }
};

