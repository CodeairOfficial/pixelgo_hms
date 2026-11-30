# PixelGo HMS — Production Launch Readiness & Operational Runbook

- **Target Launch:** 1 January 2027
- **Production Domain:** `https://pixelgo.live`
- **Database:** MariaDB 10.4.32
- **Active Laravel Entry:** `index.php` -> `core/bootstrap/app.php` (`core/artisan`)

## 1. Pre-Release Database Backup & Restore Procedure

1. **Backup before migration:**
   ```bash
   mysqldump --single-transaction --routines --triggers -u "$DB_USER" -p "$DB_NAME" > "backup_pre_release_$(date +%Y%m%d_%H%M%S).sql"
   ```
2. **Verify backup integrity:**
   ```bash
   head -n 20 backup_pre_release_*.sql && tail -n 10 backup_pre_release_*.sql
   ```
3. **Restore procedure (rollback):**
   ```bash
   php core/artisan down
   mysql -u "$DB_USER" -p "$DB_NAME" < backup_pre_release_YYYYMMDD_HHMMSS.sql
   git checkout beta
   php core/artisan config:cache && php core/artisan route:cache && php core/artisan up
   ```

## 2. Additive Migration Execution Plan (MariaDB 10.4.32)

1. Verify `php core/artisan migrate:status`.
2. Run additive migrations:
   ```bash
   php core/artisan migrate --force
   ```
   New migrations added on `remediation/master-implementation`:
   - `2026_11_29_000001_create_razorpay_webhook_events_and_orders_tables.php`
   - `2026_11_29_000002_create_personal_access_tokens_table.php`
   - `2026_11_29_000003_add_booking_holds_and_table_reservations_tables.php`
   - `2026_11_29_000004_harden_mariadb_indexes_and_idempotency_constraints.php`
3. Run catalog backfill in dry-run first, then execute only if unambiguous:
   ```bash
   php core/artisan catalog:backfill --json
   php core/artisan catalog:backfill --execute --json
   ```

## 3. Payment Reconciliation Procedure

- Compare `razorpay_payment_orders` (`status IN ('captured', 'partially_paid')`) against `payment_logs` (`gateway_name = 'razorpay'`, `type = 'RECEIVED'`), `restaurant_order_payments`, and `razorpay_webhook_events`.
- Any `razorpay_webhook_events` row with `status = 'failed'` can be inspected via `error_message` and replayed after resolving the underlying issue.

## 4. Authorized QA / Staging Verification Commands

Run in a working PHP 8.4 + MariaDB 10.4.32 + Flutter environment before merging `remediation/master-implementation`:

```bash
cd core && composer install --no-interaction && ./vendor/bin/phpunit
cd core && php artisan migrate --force
cd mobile-apps/shared_core && flutter pub get && flutter test && flutter analyze
cd mobile-apps/customer_app && flutter pub get && flutter test && flutter analyze && flutter build web --release
cd mobile-apps/vendor_app && flutter pub get && flutter test && flutter analyze && flutter build web --release
```

### Execution Gate Status (2026-11-30)
- Branch `remediation/master-implementation` is aligned with `beta` (`f32c4c3e6`) and `.github/workflows/qa-verification.yml` is added to run PHP 8.4 + MariaDB 10.4.32 + Flutter 3.50.0 on `ubuntu-latest` (`x86_64`).
- `node --check` passed (exit `0`) for `core/public/assets/owner/js/booking.js`, `assets/owner/js/booking.js`, and `core/assets/owner/js/booking.js`.
- PHP syntax, Composer, `artisan route:list`, PHPUnit, MariaDB 10.4.32 migrations, Flutter, and Browser E2E remain **not executed** in this `aarch64` Ubuntu 20.04.6 container (`/usr/bin/php8.4` `SIGSEGV` exit `139`; `php8.3`/`php8.4` & `mariadb 10.4.32` unavailable in `focal` apt repos; `core/vendor/`, `flutter`, `chromium`, `gh`, `docker`, `podman`, `qemu-x86_64` absent).
