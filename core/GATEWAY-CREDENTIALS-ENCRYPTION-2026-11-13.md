# Gateway credentials encryption at rest — run log 2026-11-13

Gate item 6 (2026-11-12): gateway credentials plaintext at rest. Workdir
`~/workspace/pixelgo-hms-flutter/`, branch beta, NOT pushed, NOT committed.

## What was plaintext (verified in the workdir DB before the change)

| Table.column | Rows | State |
|---|---|---|
| `owner_payment_gateways.credentials` | 1 (id=1, UPI entry, keys upi_id + merchant_name) | plaintext JSON |
| `gateways.gateway_parameters` | 32 (31 plaintext JSON + 1 `[]`/`{}`) | plaintext JSON, incl. secret_key (12 rows), api_key (10), private_key, key_secret, clientSecret, access_token, store_password, signature_key |
| `gateway_currencies.gateway_parameter` | 0 | no data at rest |

The vendor table already had the model cast (`encrypted:array`, Group 10)
and the re-encryption migration `2026_11_12_000004` — but that migration
was Pending (never ran on this DB), so the row was still plaintext and
every model read of it would throw a DecryptException.

## Changes (4 files + 1 test)

1. `core/app/Models/Gateway.php` — cast `gateway_parameters`: `object` →
   `encrypted:object`. Drop-in: reads still return a stdClass, writes
   encrypt with the app key automatically. All read paths go through the
   model (AutomaticGatewayController web + Api, Binance/NowPayments
   ProcessControllers).
2. `core/app/Models/GatewayCurrency.php` — added cast
   `gateway_parameter => 'encrypted'` (raw JSON string). All ~40
   Gateway/* ProcessControllers do `json_decode($currency->gateway_parameter)`
   and keep working unchanged, because the cast decrypts before the decode.
3. `core/app/Http/Controllers/Gateway/MercadoPago/ProcessController.php:79` —
   `$param = json_decode($gateway->gateway_parameters)` →
   `$param = $gateway->gateway_parameters`. The old line threw TypeError
   (json_decode on the stdClass the cast returns) — verified live in tinker
   before the fix. Pre-existing bug on the exact column being encrypted.
4. `core/database/migrations/2026_11_13_000001_encrypt_gateway_credentials_at_rest.php`
   (new) — re-encrypts all three columns in place via query builder + Crypt
   (no model casts): try `Crypt::decryptString`, skip if it decrypts,
   else encrypt the raw stored string byte-for-byte. One-way down()
   (same stance as 000004). First attempt failed AFTER encrypting the
   gateways rows: anonymous migration classes have no `->command`
   property in this Laravel version (removed the info() call); the fixed
   re-run was a no-op for data (0 newly encrypted, all skipped) and
   recorded Ran. Idempotency proven in practice.
5. `core/tests/Unit/Models/GatewayEncryptionTest.php` (new) — 3 tests,
   9 assertions, all pass (in-memory cast round-trips, no DB).

Migration 000004 was also run (single-migration --path): it recorded Ran
(batch 225) and encrypted the vendor row + added room_types.slug and
payment_logs.event_booking_id. NOTE: between the first migrate:status
(all Stage 1 migrations Pending) and the migrate runs, batches 221-228
appeared (demo_requests + all 8 Stage 1 migrations) — another agent
working in this workdir ran them concurrently. My migration is batch 229.

## Verification (all firsthand, workdir DB, no secret values printed)

- `php -l` clean on all 5 touched/created files.
- PHPUnit: `GatewayEncryptionTest` 3 tests, 9 assertions, OK. (The
  "Risky: 3 — closed output buffers" notice also appears on the
  pre-existing CouponServiceTest; it is the test harness booting the app,
  not this change.)
- DB classification after the run: `owner_payment_gateways.credentials`
  1/1 encrypted, `gateways.gateway_parameters` 32/32 encrypted,
  `gateway_currencies.gateway_parameter` 0 rows — **0 plaintext anywhere**.
- Model reads: MercadoPago params decrypt to an object with access_token;
  Binance api_key present; opgw id=1 credentials decrypt to the original
  keys (upi_id, merchant_name). No value lost.
- Scratch round-trips (probe rows created, verified, deleted, 0 remain):
  Gateway (write via model -> stored value starts `eyJ`, secret absent
  from stored text -> read back matches), GatewayCurrency (same, plus
  json_decode path matches), OwnerPaymentGateway (same).
- Live server :8001 still serves: pixelgo.local root 200,
  grandindian.pixelgo.local root 200. (Bare 127.0.0.1:8001/ returns 404
  from tenant routing, unrelated to this change; bore tunnel URL from
  TUNNEL.md was dead at check time, also unrelated.)

## Still owed / production steps (for the user)

1. **Production migration (user runs on the live server, same single-migration
   pattern, NEVER a full migrate):**
   `php artisan migrate --path=database/migrations/2026_11_13_000001_encrypt_gateway_credentials_at_rest.php`
   plus, if not already run there,
   `php artisan migrate --path=database/migrations/2026_11_12_000004_group10_guest_kyc_and_payment_logs.php`
   (my migration defensively re-encrypts the vendor table too, so the new
   one alone closes the credential gap).
2. **Encrypted values are NOT portable between environments.** Encryption
   uses each environment's APP_KEY. Production must run the migration
   itself against its own plaintext rows with the live APP_KEY; do NOT
   copy the workdir DB values to production.
3. **If APP_KEY ever rotates, all three columns must be re-encrypted**
   (decrypt with the old key, encrypt with the new one) or every gateway
   read throws. There is no key-rotation tooling in the repo.
4. Commit is owed (parent-side; this agent did NOT commit, per brief).

## shortcut: / deferred

- `gateway_currencies.gateway_parameter` had 0 rows, so the migration was
  a no-op for data there; the `encrypted` cast now protects future rows.
- `Gateway` model does NOT hide `gateway_parameters` from serialization
  (unlike OwnerPaymentGateway's `$hidden = ['credentials']`). Admin API
  responses still carry the decrypted values to an authenticated admin —
  same exposure as before this change, no new leak; hiding them from API
  responses is a separate hardening step (the admin edit screen needs the
  values to display them).
- `general_settings` and other settings tables may hold other API secrets
  (mail/SMS keys) as plaintext — out of scope for gate item 6, not checked.
