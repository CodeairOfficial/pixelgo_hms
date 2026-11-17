# B5 — Role-matrix live checklist (390px phone, live server)

Automated half: `mobile-apps/shared_core/test/role_matrix_test.dart`
(11 roles x endpoint codes, All-branches rule, POS-block state) — run with
`flutter test test/` in `mobile-apps/shared_core`. All 14 tests pass.

This file is the live half the automated test cannot do: real accounts,
real outlet types, real scope switches, and a direct-API denial check.
Run it on a 390px phone against the live server after B2/B3/B4 land.

## Test accounts needed (owner creates these)

- 1 owner account (main owner, parent_id 0).
- 1 staff account per template role (10 staff roles): Property Manager,
  Branch Manager, Front Desk, Housekeeping Lead, Housekeeper,
  Kitchen / Chef, Bar Operator, Restaurant POS / Waiter, Accounts, Auditor.
- Property with 3 branches (hotel + restaurant + bar outlets), plus one
  resort outlet and one banquet outlet on a second property, so all five
  outlet types (hotel, restaurant, bar, banquet, resort) exist.
- Each staff account authorised for exactly 1 outlet, except the Property
  Manager (all outlets of property 1) and the Branch Manager (all outlets
  of branch 1 only).

## 1. Visible nav matches the role matrix (per role)

Log in as each role and confirm the visible nav matches. Denied screens
must not appear in nav AND must 403 on a direct API call.

| Role | Must see | Must NOT see (nav + direct API 403) |
|---|---|---|
| Owner | Everything | — |
| Property Manager | Dashboard, bookings, POS, KDS, housekeeping, maintenance, pricing, reports incl. GST, staff, audit log, All branches | Roles manage (`POST /api/owner/roles/save` 403), withdrawals (`POST /api/owner/withdraw` 403) |
| Branch Manager | Dashboard, bookings, POS, KDS, housekeeping, reports | Pricing (`GET /api/owner/pricing/seasonal` 403), roles manage 403, withdrawals 403, audit log (`GET /api/staff/audit-logs` 403), All branches row absent |
| Front Desk | Dashboard, bookings, check-in/out, guest requests, payments view | POS (`POST /api/staff/pos/kot/fire` 403), housekeeping manage (`POST /api/staff/housekeeping/status/1` 403), pricing 403, audit log 403 |
| Housekeeping Lead | Dashboard, housekeeping, maintenance, guest requests (view) | Bookings (`GET /api/staff/...` no booking route; owner booking list 403), POS 403 |
| Housekeeper | Dashboard, own housekeeping tasks | Housekeeping assign screen absent; `POST /api/staff/housekeeping/status/1` on a task not assigned to them 403 |
| Kitchen / Chef | Dashboard, KDS, menu view | POS sell (`POST /api/staff/pos/kot/fire` 403), bar 403, bookings 403 |
| Bar Operator | Dashboard, bar terminal, bar orders | Kitchen status (`POST /api/staff/restaurant/kitchen/status/1` 403), bookings 403 |
| Restaurant POS / Waiter | Dashboard, POS | KDS complete (`POST /api/staff/restaurant/kitchen/1/complete` 403), menu manage 403 |
| Accounts | Dashboard, reports incl. GST, payments, withdrawals, audit log | Bookings (`GET /api/owner/booking/all-bookings` 403), POS 403, roles manage 403 |
| Auditor | Dashboard, reports incl. GST, bookings (view), audit log | Roles manage 403, withdrawals 403, POS sell 403 |

Note: the alias table (Role::$codeAliases, PermissionProvider) resolves
bidirectionally, so a legacy wildcard grants its modern codes — e.g. a
Housekeeper holding `owner.housekeeping.*` passes `housekeeping.manage`,
and a Branch Manager passes `audit.view` via `owner.report.*`. The
automated test pins this behaviour. If strict separation is wanted, the
templates must drop the broad legacy wildcards (user decision, not code).

## 2. Outlet types (per role x outlet type)

For each staff role, open each outlet type they are authorised for and
one they are not:

1. Hotel outlet: Front Desk sees bookings; Housekeeper sees only tasks.
2. Restaurant outlet: Waiter sees POS; Chef sees KDS; Front Desk gets 403
   on `POST /api/staff/pos/kot/fire`.
3. Bar outlet: Bar Operator sees bar terminal; Waiter gets 403 on bar
   order status.
4. Banquet outlet: Property Manager sees event bookings; Branch Manager
   of another branch gets 403.
5. Resort outlet: Property Manager sees resort bookings; Branch Manager
   of another branch gets 403.

## 3. Scope switches

1. Owner, 2 properties, 5 branches: switch property + branch in under 2
   taps from any screen; body reloads for the new branch.
2. Staff member: sees only authorised outlets in the switcher; tapping a
   sibling branch returns `invalid_outlet` / `forbidden`, no data leaks.
3. All branches: owner and Property Manager see the "All branches" row
   per property and the aggregated dashboard totals match the sum of the
   branches. Branch Manager, Front Desk, Housekeeper, Auditor: no
   "All branches" row; `GET /api/owner/scope/aggregated-dashboard`
   returns 403; `POST /api/owner/scope/switch` with `scope_mode=all`
   returns 403.
4. POS block: on the restaurant POS, add items to the cart (unplaced)
   and try to switch branch → dialog offers "Save as draft & switch".
   Choose it → cart is placed as a held order, switch completes, and the
   held order appears in the new branch's order list with status `hold`.
   Repeat with a placed unpaid order → switch is refused with
   `pos_order_open` until "Save as draft & switch" is chosen, after which
   the order is `hold` and the switch completes. "Stay here" leaves the
   scope unchanged.
5. Deep link: send a test notification with `property_id` + `outlet_id`
   + `route=/owner/notifications` to a Housekeeper device → tapping it
   switches scope to that outlet, then opens notifications.
6. Login-as: owner starts login-as for a staff member → staff shell shows
   the orange "Acting as staff" banner; `GET /api/owner/audit-logs`
   shows `login_as_started` with the owner as actor; after 30 minutes
   the token is expired (API returns 401); "Return" revokes the token,
   logs `login_as_ended`, and returns to the login screen.

## 4. Audit log live run

Change a role, void a bill, switch a scope → all three appear in
`GET /api/owner/audit-logs` (and in the app's Audit Log screen) with the
right actor, outlet, and time. The void row shows the order id and total.
