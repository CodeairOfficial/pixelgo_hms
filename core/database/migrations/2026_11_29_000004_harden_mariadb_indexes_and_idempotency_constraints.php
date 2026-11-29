<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function indexExists(string $table, string $indexName): bool
    {
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            $indexes = DB::select("PRAGMA index_list('{$table}')");
            foreach ($indexes as $idx) {
                if (($idx->name ?? '') === $indexName) {
                    return true;
                }
            }
            return false;
        }

        $count = DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $indexName)
            ->count();

        return $count > 0;
    }

    private function addIndexIfMissing(string $table, array $columns, string $indexName): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $col) {
            if (!Schema::hasColumn($table, $col)) {
                return;
            }
        }

        if ($this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $t) use ($columns, $indexName) {
            $t->index($columns, $indexName);
        });
    }

    public function up(): void
    {
        // Booking & inventory lookup indexes
        $this->addIndexIfMissing('booked_rooms', ['room_id', 'booked_for', 'status'], 'booked_rooms_avail_idx');
        $this->addIndexIfMissing('bookings', ['owner_id', 'outlet_id', 'status'], 'bookings_owner_outlet_status_idx');
        $this->addIndexIfMissing('resort_bookings', ['resort_package_id', 'date', 'checkout_date', 'status'], 'resort_bookings_range_idx');
        $this->addIndexIfMissing('payment_logs', ['booking_id', 'transaction_id'], 'payment_logs_booking_trx_idx');
        $this->addIndexIfMissing('event_bookings', ['venue_id', 'event_date', 'status'], 'event_bookings_venue_date_idx');
    }

    public function down(): void
    {
        // Additive index hardening; safe no-op on rollback if tables remain
    }
};
