<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Gate item 6 (2026-11-13): gateway credentials plaintext at rest.
     *
     * Re-encrypts every plaintext credential value in place:
     * - gateways.gateway_parameters (31 rows, platform gateway keys:
     *   secret_key, api_key, private_key, key_secret, clientSecret,
     *   access_token, store_password, signature_key, ...).
     * - gateway_currencies.gateway_parameter (0 rows at the time of
     *   the change; same pattern, so any future row is covered if the
     *   migration is re-run).
     * - owner_payment_gateways.credentials (1 row, vendor UPI entry;
     *   migration 2026_11_12_000004 owns this table, but the
     *   re-encryption here is idempotent, so running this migration
     *   alone still closes the gap).
     *
     * Uses the query builder + Crypt directly (no model casts), so it
     * works on plaintext rows regardless of the casts. Rows that
     * already decrypt are skipped; empty rows are skipped; no value
     * is ever lost (encrypt the raw stored string byte-for-byte).
     *
     * NOTE: encryption uses the app key (APP_KEY) of the environment
     * the migration runs in. Encrypted values are NOT portable
     * between environments: production must run this migration itself
     * against its own plaintext rows with the live APP_KEY.
     */
    public function up(): void
    {
        $this->reencrypt('gateways', 'gateway_parameters');
        $this->reencrypt('gateway_currencies', 'gateway_parameter');
        $this->reencrypt('owner_payment_gateways', 'credentials');
    }

    private function reencrypt(string $table, string $column): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        $encrypted = $skipped = $empty = 0;

        foreach (DB::table($table)->select('id', $column)->get() as $row) {
            $value = $row->{$column};

            if ($value === null || $value === '') {
                $empty++;
                continue;
            }

            try {
                Crypt::decryptString($value);
                $skipped++; // Already encrypted.
                continue;
            } catch (\Throwable $e) {
                // Plaintext — encrypt it.
            }

            DB::table($table)
                ->where('id', $row->id)
                ->update([$column => Crypt::encryptString($value)]);
            $encrypted++;
        }

        // No $this->command output here: anonymous migration classes
        // in this Laravel version have no ->command property
        // (accessing it throws). Counts are verified by a DB query
        // after the run instead.
    }

    public function down(): void
    {
        // One-way by design: decrypting back to plaintext on rollback
        // would re-expose secrets. (Same stance as 000004.)
    }
};
