<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Gate item 6 follow-up (2026-11-15): gateway credentials were
     * still plaintext at rest — just not in the two tables migration
     * 229 covered. The 2026-11-15 audit found, in the LOCAL DB:
     * - general_settings.google_maps_api_key (real key, 39 chars) and
     *   openweather_api_key (real key, 32 chars): plaintext varchar.
     * - general_settings.socialite_credentials: LinkedIn client_id
     *   (14 alnum) + client_secret (16 alnum) are REAL credentials in
     *   plaintext (Google/Facebook entries are dash placeholders).
     * - general_settings.firebase_config: real Firebase web apiKey
     *   (39 chars, AIza...) in plaintext.
     * - general_settings.sms_config: provider secrets are dash
     *   placeholders today, but this is where live SMS secrets land.
     * - general_settings.mail_config / whatsapp_config / channex_config:
     *   credential-bearing by design (SMTP password, SendGrid/Mailjet
     *   keys, WhatsApp provider keys, Channex api_key); empty or
     *   php-only today, encrypted now so a future save is never
     *   plaintext.
     * - wa_settings.access_token: 'demo_token' placeholder (seeded).
     * - currency_configurations.api_key: empty today; the column
     *   exists to hold an exchange-rate provider key.
     *
     * Uses the query builder + Crypt directly (no model casts), so it
     * works on plaintext rows regardless of the casts. Rows that
     * already decrypt are skipped; NULL rows are skipped; empty-string
     * rows are set to NULL (a plaintext '' would throw on read once
     * the encrypted casts are active, and NULL reads back as null).
     * No value is ever lost (encrypt the raw stored string
     * byte-for-byte).
     *
     * Schema: a 39-char key encrypts to a 256-char payload, which
     * does NOT fit varchar(255) — the three varchar key columns are
     * widened to TEXT first (raw ALTER, no doctrine/dbal needed).
     *
     * NOTE: encryption uses the app key (APP_KEY) of the environment
     * the migration runs in. Encrypted values are NOT portable
     * between environments: production must run this migration itself
     * against its own plaintext rows with the live APP_KEY.
     * Run it BEFORE serving traffic after the code deploy (the new
     * encrypted casts throw on any plaintext row they meet), then
     * `php artisan cache:clear` — gs() caches the GeneralSetting
     * model, and a stale cached copy still carries plaintext attrs.
     */
    public function up(): void
    {
        // Widen first: encrypted payloads exceed varchar(255).
        DB::statement('ALTER TABLE `general_settings` MODIFY `google_maps_api_key` TEXT NULL');
        DB::statement('ALTER TABLE `general_settings` MODIFY `openweather_api_key` TEXT NULL');
        DB::statement('ALTER TABLE `currency_configurations` MODIFY `api_key` TEXT NULL');

        $this->reencrypt('general_settings', 'mail_config');
        $this->reencrypt('general_settings', 'sms_config');
        $this->reencrypt('general_settings', 'whatsapp_config');
        $this->reencrypt('general_settings', 'socialite_credentials');
        $this->reencrypt('general_settings', 'firebase_config');
        $this->reencrypt('general_settings', 'channex_config');
        $this->reencrypt('general_settings', 'google_maps_api_key');
        $this->reencrypt('general_settings', 'openweather_api_key');
        $this->reencrypt('wa_settings', 'access_token');
        $this->reencrypt('currency_configurations', 'api_key');

        // A gs() cache entry from before this run still carries the
        // plaintext attributes; drop it so the next read reloads.
        Cache::forget('GeneralSetting');
    }

    private function reencrypt(string $table, string $column): void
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
                DB::table($table)->where('id', $row->id)->update([$column => null]);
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
        // would re-expose secrets. (Same stance as migration 229.)
    }
};
