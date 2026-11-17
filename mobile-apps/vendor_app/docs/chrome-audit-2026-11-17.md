# B5 — Persistent chrome audit (2026-11-17)

Rule: persistent chrome (AppBar + bottom navigation + any persistent
banner) is at most 112px on every vendor screen, measured at 390px width.

Method: grep of every `AppBar(` (default toolbar height 56 unless
`toolbarHeight` is set), every `bottomNavigationBar:`, and every
AppBar `bottom:` (TabBar adds 48). The login-as banner floats over body
content (Positioned) and adds 0px to persistent chrome by design.

## Results

| Screen / shell | Top chrome | Bottom chrome | Total | Verdict |
|---|---|---|---|---|
| Staff shell (`staff_shell_screen.dart`) | AppBar 52 + 1 divider | BottomNavigationBar 56 | 109 | PASS |
| Owner dashboard (`owner_dashboard_screen.dart`) | AppBar 56 (CompactScopeRow 44 inside it) | — | 56 | PASS |
| Payment gateways (`payment_gateway_screen.dart`) | AppBar 56 + TabBar 48 | — | 104 | PASS |
| Loyalty (`owner_loyalty_screen.dart`) | AppBar 56 + TabBar 48 | — | 104 | PASS |
| Audit log (new, `audit_log_screen.dart`) | AppBar 52 | — | 52 | PASS |
| All branches (new, `aggregated_dashboard_screen.dart`) | AppBar 52 | — | 52 | PASS |
| All other owner screens (bookings, rooms, guests, reports, HRM, pricing, restaurant, bar, resort, events, parking, website, …) | AppBar 56 default | — | 56 | PASS |
| All staff screens inside the shell (KDS, housekeeping, POS/KOT, guest requests) | Shell AppBar 52 + 1 | Shell bottom nav 56 | 109 | PASS |
| Login / splash / onboarding / shift selection | No AppBar | — | 0 | PASS |

Notes:
- The only `bottomNavigationBar:` in the vendor app is the staff shell.
- `bar_pos_screen.dart` and `restaurant_pos_screen.dart` put their TabBar
  in the body, not in AppBar.bottom; even counting it as chrome, the
  dashboard AppBar (56) + TabBar (48) = 104, still within budget.
- Screens rendered inside the owner dashboard body get their own AppBar
  collapsed to height 0 by the dashboard Theme on mobile, so their
  effective top chrome is the dashboard's 56.
- No screen exceeded 112px. No chrome fixes were needed.

Re-measure after any AppBar / bottom-nav change with:
`grep -rn "toolbarHeight\|bottomNavigationBar:\|bottom: TabBar" mobile-apps/vendor_app/lib`
