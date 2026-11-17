# Phase 10 — Competitor Pain-Point Implementation (summary)

Branch `coord/phase10`, based on beta `78483a184`. NOT merged to beta.
Local proof server: `http://127.0.0.1:8004`, isolated DB `pixelgo_phase10`.
Tables: 269 → 278 (+9).

## Commits

| Commit | Group | Rows closed |
|---|---|---|
| `f80feefa6` | G1 group bookings | 131, 229, 238, 399, 470, 575, 611, 623, 675, 729, 754, 867–871, 942, 1082, 1114, 1115, 1143, 1164, 1167, 1168, 1193 |
| `84bc2a415` | G2 billing | 836, 1134, 785, 794, 1132 |
| `f9358ab97` | G3 guest safety & docs | 1144, 1158, 1157, 799 |
| `cf82ddc71` | G4 reports & pricing | 394, 784, 803, 805, 808, 752, 1142, 1126, 830, 1183 |
| `cb8a15c50` | G5 offline room status | 101, 107, 135, 885, 943 |

New migrations (4 files, +9 tables):
- `2026_11_18_000001_phase10_group_bookings.php` — `group_quotations`
- `2026_11_18_000002_phase10_billing.php` — `booking_bill_splits`, `booking_instalments`, `service_prepayments`
- `2026_11_18_000003_phase10_guest_safety.php` — `guest_blacklists`, `guest_documents`
- `2026_11_18_000004_phase10_reports.php` — `night_audit_locks`, `budgets`, `booking_short_links`

## NOT SOLVED rows verified already solved in current code (localhost evidence this session)

- 1133 retroactive/back-date correction — `POST /bookings/283/correct` moved check-in to 2026-12-09 with audit trail.
- 1136 online restaurant reservations — `GET /api/owner/restaurant/reservations` returns success with reservations + counts.
- 170 ledger cash-box expense — ledger account "Front Desk Cash" (code CASH-01, cash_box_type cash) saved, id 20.
- 505/771/779/816/1020/1192 accounting exports — Tally CSV export returns real rows; Xero/MYOB/QuickBooks export formats exist in LedgerController; live sync to any of them needs external credentials, not built.
- 739 migration import — booking-history import exists (`DataExportController::importHistory`, `BookingHistoryImport` model).
- 305 document management — business documents existed; guest documents added in G3.
- 896 mobile apps exist — `mobile-apps/customer_app`, `mobile-apps/vendor_app`, `mobile-apps/shared_core`.

## NOT SOLVED rows NOT done (honest reasons)

- 87, 114, 124, 146, 818, 1120, 1191, 1195 (Google Hotel Ads / meta-search) — C10 user decision owed (sell or state). Code already states "does not sell Google Hotel Ads or meta-search" on the public page (200, verified). Nothing to build until the user decides.
- 809 GDS — needs a GDS connection (external, commercial); no GDS provider is integrated.
- 835 TripAdvisor — needs TripAdvisor connectivity (external); same C10 decision family.
- 744 smart lock — needs a lock-vendor integration (external hardware); no vendor chosen.
- 1141 travel insurance — needs an insurance product/partner; not a PMS build.
- 747 AI rates — needs a rate engine / user decision on provider; no engine in scope.
- 753 SMS masking (US) — provider capability, not code; US masking rules differ by carrier.
- 813 Bizim Hesap — external Turkish accounting product; export exists, live sync needs credentials.
- 823 multi-company invoicing — needs user decision on company model.
- 834 custom forms — new module, no roadmap fit; recorded unmapped, not invented as R15+.
- 745 map booking — map view exists in the customer app (A6 scope); clickable booking from map pins is partial, needs A6 work.
- 1043 app clumsy — subjective app-quality complaint; no specific defect named.
- 1084 e-sign — group quotation e-sign built in G1 (signer + signature + timestamp); standalone document e-sign for other flows not built.
- 869 online group booking + deposit — API side done (G1); guest-facing online flow + Razorpay deposit path still open.
- 594 calendar-page group booking — API done (G1); vendor-app calendar screen not built.
- 463 4-person cap — no cap exists in code; RoomType adult/child counts are configurable, so nothing to remove.
- 1183 Swiss forms/tourist tax — guest origins built in G4 from Form C (India); Swiss police forms are jurisdiction-specific, not built.
- 1192 MYOB live sync — export exists; live API sync needs credentials.

## PARTIALLY (1056) — per-roadmap-item status

The roadmap defines R1–R14 only (C1–C14). There is no R15 or R16 in
`roadmap/master-roadmap-2026-11-11.md`; nothing was invented.

- R1 offline (C1): check-in/check-out/billing/room-status outbox types exist; G5 closed the room-status call-site gap. Still partial: live offline test on a device is Phase 11; the batch-sync endpoint records room_status/housekeeping as applied without re-applying state (the single-endpoint replay is the real path).
- R2 pricing (C3): pricing page exists; flat-rate value is the user's decision, not yet given.
- R3 night audit (C2): G4 built lock + canonical report; OTA auto-clearing entries exist in NightAuditController. Still partial: unverified on real hotel load.
- R4 group bookings (C4): G1 complete except 869/594 (above).
- R5 OTA India (C5): Channex provider + ChannelManagerSyncService + iCal exist. Still partial: live two-way sync needs Channex production (paid) — never faked.
- R6 support SLA (C6): SupportSlaController show/update/publicSla exist. Still partial: named owner per hotel + WhatsApp line are operational, not code.
- R7 staff app (C7): 7-day room status, calendar view, rate change from app (`/hotel/room-type/save`), offline housekeeping. Still partial: login-stability and 390px verification are Phase 11.
- R8 reporting (C8): one-page daily report exists; G4 added city tax, expected revenue, breakfast, guest origins. Still partial: unverified on real hotel load.
- R9 Form C (C9): capture exists; FormCController exists. Still partial: FRRO portal submission half not proven live.
- R10 Google Ads (C10): stated as not sold on the public page; user decision owed.
- R11 portability (C11): full CSV export + booking-history import exist; cancel-anytime page exists. Still partial: one-click full export not run against a real hotel's data volume.
- R12 store/linen (C12): LinenController + BlockedRoomService::releaseExpired + outstanding reminders exist. Still partial: unverified on real hotel load.
- R13 accounting (C13): ledger + cash-box categorisation + Tally/Xero/MYOB/QuickBooks export verified. Still partial: live sync needs credentials; marketing claim about a Tally/QuickBooks API still needs the claim removed or the API built (user decision).
- R14 feature board (C14): public board route + FeatureRequestController exist. Still partial: filed-request status flow not run live.

Keyword classification of the 1056 PARTIALLY rows was attempted and rejected as
unreliable (604/1056 matched, 452 unmapped on generic wording); the per-roadmap
status above is the honest record instead. No single PARTIALLY row was claimed
individually re-verified; the defining condition of PARTIALLY ("exists in code,
unverified on real hotel load") still holds except where G1–G5 closed the named
sub-part with localhost proof.

## Tests

- `php -l` clean on every touched PHP file (per group).
- `flutter analyze` on the touched Dart file: no errors (1 pre-existing info: material import deprecation, repo-wide).
- PHPUnit Models/Middleware/Controllers (excluding the RefreshDatabase PassServiceTest): 32 tests, 146 assertions, all pass.
- Flutter `shared_core` offline outbox tests: 2 passed.
- ub-mode gate tools (crapper/dryer/mutator): no PHP/Dart support — "No source files to analyze".

## Decisions taken (defaults used)

- Availability is room-type level (physical rooms minus active BookedRoom nights minus unattached held group rooms).
- Group payments stored as negative folio entries; balance = sum of amounts.
- Quotation validity 14 days; tax from config room rate; discount defaults to group discount.
- Split-booking fare pro-rating; paid amount stays on the original booking.
- Instalment schedule must equal amount due exactly (±0.01).
- Error responses: the oversell, split-bill, instalment and night-audit-lock guards return HTTP 200 with `"status":"error"` (the app-wide `responseError` convention in `helpers.php:621` — `buildResponse` never sets a status code). They are NOT HTTP 422. The guest-blacklist guard is the genuine exception: it returns HTTP 422 (`BookRoomController.php:511`).
- Long-stay monthly rate from RoomType monthly_price, fallback daily × 30.
- City-tax rate is caller-supplied (required), never defaulted in code.
- Night-audit lock created automatically on audit completion; unlock is owner-only and the row is kept for the trail.
- Guest origins from Form C records; Swiss police forms not built.
- Short-link codes: 6-char uppercase random, unique; public resolve returns no guest PII.
- Room-status change is idempotent under the outbox key (replay returns duplicate).

## Decisions still needing the user's word

- C10 Google Hotel Ads / meta-search: sell or state.
- C3 flat rate value.
- Vendor-owned gateways allow/deny; UPI auto-confirm rule; Channex production spend vs $0 iCal stopgap.
- Online group booking + deposit guest flow (869); multi-company invoicing (823); custom forms module (834); AI rate engine (747); smart-lock vendor (744).
- R13 marketing claim: remove the Tally/QuickBooks API claim or build the API.
