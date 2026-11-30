# PixelGo HMS — Daily Implementation Log

## 2026-11-30 — Application-Wide Defect Elimination & Shared Hosting Compatibility

- **Branch:** `remediation/master-implementation`
- **Additional Defects Discovered & Fixed:**
  1. **Shared Hosting Compatibility (`core/.env.example`, `core/.env.shared-hosting.example`, `core/routes/console.php`, `core/app/Console/Commands/StorageSyncPublicCommand.php`):** Replaced VPS-only `redis` defaults in `.env.example` with `file`/`database` drivers; added `.env.shared-hosting.example`; scheduled `queue:work --stop-when-empty` in `console.php` for cron-only hosts; added `storage:sync-public` for hosts with `symlink()` disabled. Regression test: `core/tests/Feature/SharedHostingCompatibilityTest.php`.
  2. **Staff Login Parent-Owner Active Check (`core/app/Http/Controllers/Api/Staff/Auth/LoginController.php`):** Added check that the staff member's parent owner exists and is active (`status == 1`) before issuing a Sanctum token.
  3. **Bar 30/60/90 ml Pour Stock Deduction, Cross-Tenant IDOR & Cancellation Restore (`core/app/Services/Bar/BarInventoryService.php`, `core/app/Http/Controllers/Api/Owner/Bar/BarOrderController.php`):** Fixed `BarOrderController::placeOrder` missing `owner_id`/`outlet_id` filter on `BarItem` and `Booking`, added `lockForUpdate()`, fixed ml-level `stock_ml` oversell & bottle-count sync for 30/60/90 ml pours, and added atomic stock restoration on order cancellation. Regression test: `core/tests/Feature/BarAndRestaurantPosIntegrityTest.php`.
  4. **Restaurant POS Cross-Outlet Table/Item IDOR & Missing Rollback (`core/app/Http/Controllers/Api/Owner/Restaurant/PosController.php`):** Enforced `table_id` and `items.*.id` ownership/outlet checks and added `DB::rollBack()` on early 422/403 returns.
  5. **Notification Log IDOR (`core/app/Http/Controllers/Api/Owner/ReportController.php`):** Scoped `emailDetails($id)` to `owner_id` when present.
  6. **Web Banquet, Resort & Staff IDOR/Concurrency Fixes (`core/app/Http/Controllers/Owner/EventBookingController.php`, `core/app/Http/Controllers/Owner/ResortBookingController.php`, `core/app/Http/Controllers/Owner/StaffController.php`, `core/app/Http/Controllers/Api/Owner/Restaurant/RestaurantOrderController.php`):** Enforced venue/package ownership, capacity, and locked time-slot overlap in web `EventBookingController::store` (and moved `hsn_code` inside transaction); wired `ResortAvailabilityService::reserveWithLock` into web `ResortBookingController::store` (and coerced non-overnight `checkout_date` + excluded `REFUNDED`/`NO_SHOW` in `ResortAvailabilityService`); fixed unscoped `Owner::findOrFail($id)` in web `StaffController::save` + added token revocation on disable; scoped `RestaurantOrderController::save` to `forCurrentVendor()` and tenant-owned `table_id`.
  7. **Guest Booking Lookup Enumeration Fix (`core/app/Http/Controllers/Api/BookingLookupController.php`):** Replaced 1-char substring `str_contains` check with whole-word match (`>= 2` chars) so single-letter `last_name` guesses cannot bypass guest lookup verification.
- **Regression Tests Expanded:** Added Section B tests to `TenantIsolationAndAuthorizationTest`, `BookingEngineAndConcurrencyTest`, and `RazorpayFinancialIntegrityTest` (banquet cross-owner/capacity/overlap/cancelled exclusion, failed payment webhook on reservation hold, disabled staff token revocation + subsequent 401 API check, and restaurant cross-tenant order/table rejection).
- **CI Execution Status:**
  - **Implemented & Locally Statically Verified:** All PHP headers/braces (`python3`), `booking.js` syntax (`node --check`).
  - **Blocked Locally:** `/usr/bin/php8.4` (`aarch64`) segfaults (`exit 139`); `core/vendor/`, `mariadb 10.4.32`, `flutter`, `chromium`, `gh` CLI, and `GITHUB_TOKEN` are absent in this container.
  - **CI Run Triggered (`6c80974af0d7f5c3e7c434be302a70af80911e81`):**
    - Run URL: `https://github.com/sunmughan/pixelgo_hms/actions/runs/46359077112`
    - `Backend PHPUnit & MariaDB 10.4.32 Migrations` (`141649865833`): `failure` (`steps: 0`) — annotation: `The job was not started because an Actions budget is preventing further use.`
    - `Flutter Analyze, Tests & Web Release Build` (`141649866092`): `failure` (`steps: 0`) — annotation: `The job was not started because an Actions budget is preventing further use.`
    - `Isolated QA Browser E2E` (`141649877940`): `skipped` (depends on the two upstream jobs).
    - **Blocker:** GitHub Actions billing/spending budget on `sunmughan/pixelgo_hms` prevents hosted runners from starting; increase the Actions budget or attach a self-hosted `x86_64` runner and re-run `46359077112`.
- **CI Workflow Updated:** `.github/workflows/qa-verification.yml` now triggers on `workflow_dispatch`, `push` to `remediation/master-implementation`, and `pull_request` to `beta`, and runs `backend-and-mariadb` (including `BarAndRestaurantPosIntegrityTest` and `SharedHostingCompatibilityTest`), `flutter-and-web`, and `browser-e2e` (Playwright/Chromium).
- **Tests Executed:** Static syntax/brace/paren checks passed via `python3` and `node --check`; PHPUnit, MariaDB 10.4.32, Flutter, and Browser E2E remain **not executed** in this `aarch64` container (`php8.4` SIGSEGV exit `139`; `flutter`/`mariadb`/`chromium` absent) and must run in GitHub Actions CI.

## 2026-11-30 — QA Runtime Recovery & Execution Gate

- **Branch:** `remediation/master-implementation` (fast-forwarded to `beta` at `f32c4c3e6`).
- **Environment Constraints & Lockfile Inspection:**
  - `core/composer.json`: `php: ^8.3` (`core/composer.lock` present).
  - `mobile-apps/*/pubspec.yaml`: Dart `>=3.10.0 <4.0.0`; `.github/workflows/release-apk.yml` pins Flutter `3.50.0` (`stable`) and JDK `17` on `ubuntu-latest`.
  - Current container: `aarch64` Ubuntu 20.04.6 LTS (`Linux localhost 6.1.162-android14-11...`); no `x86_64` runner, `gh`, `docker`, `podman`, or `qemu-x86_64` available.
  - `apt-cache policy`: `php8.3`/`php8.4` absent in `focal` repos; `mariadb-server` candidate in `focal` is `1:10.3.39` (not `10.4.32`).
- **Artifacts Added:**
  - `.github/workflows/qa-verification.yml` pinning `ubuntu-latest`, PHP `8.4`, MariaDB `10.4.32`, and Flutter `3.50.0` for isolated QA execution.
- **Tests Executed:** None in this container (`php8.4` segfaults with exit `139`; `core/vendor/`, `mariadb 10.4.32`, `flutter`, and `chromium`/`playwright` absent).
- **Release Blockers:** Real execution of Backend PHPUnit, MariaDB 10.4.32 migrations/concurrency, Flutter tests/builds, and isolated QA Browser E2E on an `x86_64` Linux QA/CI runner.

## 2026-11-29

- **Phase:** Phases 0, 1, 2, 3, 4, 11, 5–8, 9, 10, 12–13
- **Implementation Completed:**
  - Created `remediation/master-implementation` branch from `beta` (`d0e72ca51`).
  - Implemented `TenantAuthorizationService`, hardened `ResolveOutletContext`, `EnsureStaff`, `OperationsController`, `BarOrderController::status`, and `HousekeepingController::laundryUpdate`.
  - Implemented `RazorpayVerificationService`, `RazorpayWebhookEvent`, `RazorpayPaymentOrder`, durable DB webhook idempotency, conflict detection, and captured-amount settlement across `PaymentController`, `RazorpayWebhookController`, `Guest/RestaurantController`, `ResortBookingApiController`, and `BarOrderController`.
  - Fixed `/vendor/login` & `/vendor/login-alias` in `core/routes/owner.php`, added `personal_access_tokens` migration, and scoped `Api/Auth/LoginController::logout` to `currentAccessToken()`.
  - Implemented `BookingDurationService` (1–24h), `ResortAvailabilityService` (per-night overlap + 15-min holds + `lockForUpdate()`), `RestaurantReservationService` (`table_id = null` slot locking), and `EventBookingController` venue/capacity/enclosing-slot locking.
  - Guarded duplicate `roles` migration and added additive MariaDB 10.4 composite indexes.
  - Implemented `OperationsDashboardService` (net received revenue minus refunds, excluding cancellations, outlet-isolated) and sanitized public resort discovery.
  - Updated Flutter `ApiClient` error parsing and `payment_screen.dart` Razorpay verify payload.
  - Deduplicated `core/assets/owner/js/booking.js`, implemented `CatalogBackfillCommand` (`catalog:backfill`), `StructuredLogger`, and `LAUNCH_READINESS_AND_RUNBOOK.md`.
- **Tests Added:**
  - `core/tests/Feature/TenantIsolationAndAuthorizationTest.php`
  - `core/tests/Feature/RazorpayFinancialIntegrityTest.php`
  - `core/tests/Feature/AuthenticationAndSanctumTest.php`
  - `core/tests/Feature/BookingEngineAndConcurrencyTest.php`
  - `core/tests/Feature/MigrationStabilityTest.php`
  - `core/tests/Feature/OperationsDashboardAndReportingTest.php`
  - `core/tests/Feature/CatalogBackfillAndLoggingTest.php`
- **Tests Executed (Execution & Fix Gate):**
  - `git branch --show-current` -> `remediation/master-implementation` (exit `0`).
  - `/usr/bin/php8.4 -v` and `/opt/php8.4/lib/ld-linux-aarch64.so.1 --library-path /opt/php8.4/lib /usr/bin/php8.4 -v` -> `Segmentation fault` (exit `139`).
  - `composer --version` -> `Segmentation fault` (exit `139`); `core/vendor/autoload.php` and `core/vendor/bin/phpunit` not present.
  - `node --check core/assets/owner/js/booking.js` -> initially failed (`MODULE_NOT_FOUND` due to 2-level relative symlink `../../public/...` instead of 3-level `../../../public/...`); fixed symlink to `../../../public/assets/owner/js/booking.js` and re-ran `node --check` on `core/public/assets/owner/js/booking.js`, `assets/owner/js/booking.js`, and `core/assets/owner/js/booking.js` -> `JS syntax OK` (exit `0`).
  - Python static verification on all 22 changed/new PHP files and 2 modified Dart files -> exit `0` (`<?php` header & balanced braces/parens).
- **Actual Pass/Fail/Skip Counts:** PHPUnit, MariaDB migrations, Flutter (`flutter` not in PATH), and Browser E2E not executed due to container runtime blockers.
- **Exact Blocker:** Container `/usr/bin/php8.4` (`aarch64` Ubuntu 20.04.6) segfaults on invocation (exit `139`); `core/vendor/`, `mariadb`/`mysqld`, `flutter`, and `chromium`/`playwright` are absent.
- **Next Implementation Tasks:** Run full PHPUnit and Flutter test/analyze suites and MariaDB 10.4.32 fresh + upgrade migration checks in a working QA/CI runner before merging `remediation/master-implementation`.
