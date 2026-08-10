<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        $this->fixIdsAndEnableAutoIncrement('bookings', ['booking_number']);
        $this->fixIdsAndEnableAutoIncrement('booked_rooms', ['booking_id', 'room_id', 'booked_for']);
    }

    private function fixIdsAndEnableAutoIncrement(string $table, array $identityColumns): void
    {
        // Fix rows with id = 0
        $maxId = (int) (DB::table($table)->max('id') ?? 0);
        $zeroRows = DB::table($table)->where('id', 0)->get();
        foreach ($zeroRows as $row) {
            $query = DB::table($table);
            foreach ($identityColumns as $col) {
                $query->where($col, $row->{$col});
            }
            $query->update(['id' => ++$maxId]);
        }

        // Fix duplicate ids (> 0)
        $dups = DB::table($table)
            ->select('id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('id')
            ->having('cnt', '>', 1)
            ->get();

        foreach ($dups as $dup) {
            $rows = DB::table($table)->where('id', $dup->id)->orderBy('created_at')->get();
            $first = true;
            foreach ($rows as $row) {
                if ($first) { $first = false; continue; }
                $query = DB::table($table);
                foreach ($identityColumns as $col) {
                    $query->where($col, $row->{$col});
                }
                $query->update(['id' => ++$maxId]);
            }
        }

        // Finally enable AUTO_INCREMENT
        DB::statement("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT");
    }

    public function down(): void
    {
        // No-op
    }
};