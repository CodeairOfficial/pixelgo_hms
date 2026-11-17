# Competitor stream C1–C14 — implementation notes (2026-11-17)

Worktree: `~/workspace/pixelgo-team/competitor`, base `713aaa33c` (v5.1.0).
**Uncommitted on purpose** — the lead applies, commits and pushes.
No `.env`, README, marketing-blade, payment-gateway or RBAC changes.

## What was built (per item)

- **C1 done**: `OfflineSyncService` (server idempotency + conflict rules:
  check-in/check-out 409 on replay, billing duplicate-by-key,
  housekeeping/room-status last-write-wins) wired into `ManageBookingController`
  (handover/payment/check-out), `HousekeepingController::updateStatus`,
  `RoomController::status`; `POST /api/owner/offline-sync` batch endpoint
  + sync log. Flutter: `postOrEnqueue()` in `OfflineOutboxService` (transport
  errors queue, validation errors rethrow), conflict/max-retry drop,
  `OfflineSyncBadge` wired into bookings + housekeeping screens, enqueue
  call sites in check-in (x2 via helper), billing, check-out, housekeeping (x2).
- **C2 done**: `NightAuditController::run` rewritten — real per-night room
  revenue/tax from `BookedRoom`, restaurant tax from configured rate,
  real no-shows, real other revenue from extra services, folio posting
  (`folio_entries`, idempotent re-run), reconciliation/variance,
  auto OTA clearing for channel-tagged settled bookings, `GET folio`.
  Tax rates from `config/pixelgo_competitor.php`, never hardcoded.
- **C4 done**: `GroupBookingController` (multi-room, split dates, attach
  existing booking, group discount reuses existing `group_booking` rules),
  `BookingCorrectionController` (date change without rebook, shifting
  booked nights; post-checkout/back-date correction, money fields excluded).
  Owner-only via the `owner.api` route group; every correction writes a
  `booking_corrections` row AND a `BookingActionHistory` entry.
- **C9 done**: `FormCController` — list/detail with 12h/24h countdowns from
  real check-in, FRRO CSV export, pre-filled PDF (dompdf), submit marking.
  No FRRO API is claimed: India has no public submission API; the export
  is the artefact the hotel uploads to indianfrro.gov.in.
- **C12 done**: `LinenController` (items + movements, live stock math);
  `GenerateReport` linen numbers now real (was hardcoded 120/85/35);
  `BlockedRoomService` + `rooms:release-blocked` (hourly) for holds past
  TTL/cut-off; `OutstandingReminderService` + `reminders:outstanding`
  (daily 09:00, in-app to owner/management; no guest SMS — no provider
  decision exists).
- **C3 done (page)**: public `/pricing` reads the price from config; the
  price is `null` by default and the page says "price to be announced".
  **Price decision still needed.**
- **C5 done (research + stopgap)**: Channex DOES cover MakeMyTrip/Goibibo
  in principle — per-property extranet enablement + own MMT contract +
  Hotel ID/access token required; see
  `docs/channex-ota-coverage-note-2026-11-17.md`. **No live sync proven.**
  $0 iCal stopgap built: public `.ics` export per property/room-type,
  `IcalFeed` import/sync (`ical:sync` every 2h), availability only,
  2–6h lag + double-booking risk stated in code, UI and export.
- **C6 done**: `SupportSetting` per hotel (named owner, published response
  hours, WhatsApp line from settings — never hardcoded, night cover) +
  public `/api/support-sla/{ownerId}`. The 24/7 marketing claim still
  lives in `support-center.blade.php` etc. — those blades belong to the
  defects stream; locations reported, not touched.
- **C7 done**: `GET /api/owner/room-status/week` + `RoomStatusWeekScreen`
  (7-day grid + calendar view, Mistral tokens), offline housekeeping
  wired to the C1 outbox.
- **C8 done**: `GET /api/owner/daily-report` (outstanding, revenue, room
  nights, pickup, pace, arrivals/departures); `Booking::roomNumbersText()`
  + `NotificationService::notifyBooking()` (room number in every booking
  notification; wired into check-in/check-out); reservation notes banner
  in the front-desk booking sheet.
- **C10 done (stated path)**: public `/meta-search` states PixelGo does
  not sell Google Hotel Ads/meta-search, fee-stated-up-front rule noted.
  **Sell-or-state decision still open for the user to flip.**
- **C11 done**: one-click full ZIP export (bookings/guests/invoices CSVs),
  cancel-anytime page `/cancel-anytime`, booking-history CSV import
  (dry-run supported, per-row imported/skipped report).
- **C13 done (ledger part)**: chart of accounts (seeded), ledger entries
  with cash-box categorisation, trial balance, P&L, CSV export in
  Tally/Xero/MYOB/QuickBooks formats. File exports, not live API sync.
  The false marketing claim is removed by the defects stream, not here.
- **C14 done**: public feature-request board (web `/feature-requests` +
  API `/api/feature-requests`: file, list, vote, shipped list; status
  update is owner-side).
- **Redesign Phase 2**: plan at `docs/redesign-phase-2-plan.md`
  (scope P1 owner web panel → P2 vendor website → P3 marketplace web →
  P4 consistency; what changes vs Phase 1; 4 open decisions). Starter
  implemented: new C7 screen + new public pages ship in Mistral tokens.

## Migrations to run (additive only)

- `2026_11_17_000006_create_competitor_gap_tables.php` (13 tables)
- `2026_11_17_000007_add_competitor_gap_columns.php` (night_audits,
  bookings, guest_frro_compliances columns)
- Schedule: `rooms:release-blocked` hourly, `reminders:outstanding`
  daily 09:00, `ical:sync` every 2h (in `routes/console.php`).

## Proof

- `php -l` clean on every changed/created PHP file (final sweep).
- `flutter analyze`: shared_core outbox "No issues found"; vendor_app
  files 0 errors (only repo-wide info lints, e.g. `material.dart`
  deprecated, pre-existing across the codebase).
- C1 grep: `postOrEnqueue` call sites in `owner_bookings_screen.dart`
  (check-in, billing, check-out) and `housekeeping_tasks_screen.dart`
  (status x2); `enqueue()` defined + called from `postOrEnqueue`.

## NOT verified (needs live run)

- No database was available in this worktree (no `vendor/`, no `.env`),
  so migrations were lint-checked only, never executed; no endpoint was
  hit live; no APK built; no live Channex/iCal/FRRO run.
- Live exits from the audit still apply: offline check-in → reconnect →
  single sync; night-audit run reconciling + clearing OTA balances;
  group booking + date change + correction in audit trail; Form C
  countdowns + export; full export download; board filing.
- Open user decisions: **C3 price**, **C10 sell-or-state**, **C13 live
  sync vs export**, **Channex $130+$7/mo spend**, **Phase 2 order +
  luxury-theme fate** (see the Phase 2 plan §7).

## Known judgement calls

- Guests have no `owner_id` column in any tracked migration (an
  existing controller queries it, which would SQL-error); export/import
  scope guests through the owner's bookings instead.
- `Booking::$fillable` is a short allow-list and `Guest::$fillable`
  lacks owner fields, so the history import uses `forceFill` (same
  pattern as the booking flow) for Booking rows and plain `create`
  for Guest rows.
