<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Webhook-secret encryption at rest (2026-11-15): the 2026-11-15
     * gate log noted webhook-secret tables had no encrypted cast.
     * Audit found three plaintext stores (LOCAL DB has 0 rows in all
     * three today, so this run only widens the columns — the
     * re-encryption below closes the gap for production rows):
     * - webhooks.secret: owner outbound-webhook signing secret
     *   (varchar(255) NULL, Webhook model — cast added in this change).
     * - kyc_webhooks.secret: KYC webhook signing secret
     *   (varchar(255) NOT NULL, KycWebhook model — cast added).
     * - restaurant_order_channels.webhook_secret: per-channel aggregator
     *   signing secret (varchar(191) NULL, no model existed — new
     *   RestaurantOrderChannel model with the cast, both controllers
     *   switched from DB::table() to it).
     *
     * Already covered elsewhere, NOT touched here:
     * - owner_payment_gateways.credentials['webhook_secret'] (vendor
     *   Razorpay webhook secret): `encrypted:array` cast + migration
     *   229. gateways.gateway_parameters: `encrypted:object` + 229.
     * - Global Razorpay webhook secret: env RAZORPAY_WEBHOOK_SECRET
     *   (config/razorpay.php), not a DB column.
     *
     * Uses the query builder + Crypt directly (no model casts), so it
     * works on plaintext rows regardless of the casts. Rows that
     * already decrypt are skipped; NULL rows are skipped; '' rows are
     * set to NULL where the column allows it. kyc_webhooks.secret is
     * NOT NULL, so an '' row there gets a fresh random secret
     * encrypted in place (same as the regenerate endpoint — an empty
     * secret signs nothing, and '' would throw on read once the
     * encrypted cast is active). No value is ever lost (encrypt the
     * raw stored string byte-for-byte).
     *
     * Schema: a 32-char secret encrypts to a ~256-char payload, which
     * does NOT fit varchar(255) — and definitely not varchar(191).
     * All three columns are widened to TEXT first (raw ALTER, no
     * doctrine/dbal needed).
     *
     * NOTE: encryption uses the app key (APP_KEY) of the environment
     * the migration runs in. Encrypted values are NOT portable
     * between environments: production must run this migration itself
     * against its own plaintext rows with the live APP_KEY. Run it
     * BEFORE serving traffic after the code deploy (the new encrypted
     * casts throw on any plaintext row they meet).
     */
    public function up(): void
    {
        // Widen first: encrypted payloads exceed varchar(255)/varchar(191).
        DB::statement('ALTER TABLE `webhooks` MODIFY `secret` TEXT NULL');
        DB::statement('ALTER TABLE `kyc_webhooks` MODIFY `secret` TEXT NOT NULL');
        DB::statement('ALTER TABLE `restaurant_order_channels` MODIFY `webhook_secret` TEXT NULL');

        $this->reencrypt('webhooks', 'secret', true);
        $this->reencrypt('kyc_webhooks', 'secret', false);
        $this->reencrypt('restaurant_order_channels', 'webhook_secret', true);
    }

    private function reencrypt(string $table, string $column, bool $nullable): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        foreach (DB::table($table)->select('id', $column)->get() as $row) {
            $value = $row->{$column};

            if ($value === null) {
                continue;
            }

            if ($value === '') {
                // Empty string is not valid ciphertext: the encrypted
                // cast throws on read. Nullable columns go to NULL;
                // the NOT NULL kyc_webhooks.secret gets a fresh secret.
                $replacement = $nullable ? null : Crypt::encryptString(Str::random(32));
                DB::table($table)->where('id', $row->id)->update([$column => $replacement]);
                continue;
            }

            try {
                Crypt::decryptString($value);
                continue; // Already encrypted.
            } catch (\Throwable $e) {
                // Plaintext — encrypt it.
            }

            DB::table($table)
                ->where('id', $row->id)
                ->update([$column => Crypt::encryptString($value)]);
        }
    }

    public function down(): void
    {
        // One-way by design: decrypting back to plaintext on rollback
        // would re-expose secrets. (Same stance as migrations 229/233.)
    }
};
