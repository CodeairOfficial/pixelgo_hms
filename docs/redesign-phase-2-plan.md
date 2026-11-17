# Redesign Phase 2 — Plan

Date: 2026-11-17
Status: PLAN (this document is the deliverable; implementation is phased below)
Repo: `sunmughan/pixelgo_hms`, branch `beta`

## 1. What Phase 1 did (done, do not redo)

Phase 1 redesigned the **mobile apps only** (vendor app + customer app)
to the Mistral design system:

- Tokens: `mobile-apps/shared_core/lib/core/theme/app_mistral_theme.dart`
  (light only, one accent orange `#ff8204`, ink `#18181B` / steel
  `#101013`, bg `#FBFBF8`, 6px radius, cards 12px with a 1px border OR a
  soft shadow, never both, no gradients, no second accent).
- Type scale: 28 / 20 / 18 / 15 / 14 / 12 / 11 (`MistralType`), 4pt
  spacing grid (gaps 8 / 12 / 16 / 24, page padding 20, card padding 12),
  48dp primary CTAs, full-width primary actions.
- Source of truth for the tokens: the live homepage
  (`core/resources/views/templates/basic/mistral_home.blade.php`) and
  `redesign-2026-11-10/DESIGN-TOKENS.md`.

Phase 1 did **not** touch the web surfaces. That is Phase 2.

## 2. Phase 2 scope (in priority order)

### P1 — Owner web panel (Laravel blades, `core/resources/views/owner/`)
The desk lives here all day. Highest priority.
- Front-desk screens: bookings list, booking detail, check-in/out,
  billing, night audit, daily report.
- Operations: housekeeping, rooms, linen, restaurant/bar POS web views.
- Settings, reports, ledger, support, feature board.
- Changes vs Phase 1: same Mistral tokens ported to CSS (the homepage
  already uses them — extend `mistral_home` styles into a shared
  `mistral.css` for the panel instead of inventing a second theme);
  390px-first layout; 48px minimum tap targets; one primary CTA per
  screen; reservation notes and room numbers prominent (C8).

### P2 — Vendor website storefront (`core/resources/views/vendor-sites/`)
Guest-facing booking flow: search, room, checkout, confirmation,
guest dashboard. Changes vs Phase 1: Mistral tokens (already partly
there via the homepage), confirmation screen with real booking number
and room numbers, honest offline/availability states, no invented
prices or availability.

### P3 — Marketplace guest flows on web (`core/resources/views/templates/basic/`)
Search, property detail, booking, confirmation, my bookings, reviews.
Changes vs Phase 1: same tokens; price shown is the price charged
(no hidden fees — C3 transparency applies here too); confirmation
screen with real booking number.

### P4 — Consistency pass (all surfaces)
- 390px render check on every redesigned screen (the standing gate).
- Contrast check on ink/orange; screen-reader labels on every action.
- Offline honesty: every screen that can queue work shows the offline
  badge state (C1); no screen claims a sync that did not happen.
- Remove remaining dead/duplicated styles (luxury theme is not the
  PixelGo theme — confirm whether `app_luxury_theme.dart` stays for
  white-label use or is deleted; see decisions).

## 3. What does NOT change in Phase 2

- No IA / navigation restructuring (scope switcher, role nav and the
  112px chrome rule from B5 stay as they are).
- No new features: Phase 2 is visual + UX consistency only. Feature
  work stays in its own stream (A/B/C items).
- No brand change: logo, wordmark and Mistral orange stay.
- No changelog section in README (standing rule).

## 4. Screens inventory (Phase 2 checklist)

| Surface | Screens | Phase 1? | Phase 2 action |
|---|---|---|---|
| Vendor app | Dashboard, bookings, housekeeping, night audit, POS, reports | Done | None, except new screens ship in Mistral tokens (see §6) |
| Customer app | Home, search, detail, booking, my bookings, profile | Done | None |
| Owner web panel | Bookings, billing, night audit, daily report, housekeeping, rooms, linen, reports, ledger, settings | No | P1 — full Mistral pass |
| Vendor website | Search, room, checkout, confirmation, guest dashboard | No | P2 — Mistral pass |
| Marketplace web | Search, detail, booking, confirmation, my bookings, reviews | No | P3 — Mistral pass |
| Marketing pages | Pricing, cancel-anytime, meta-search, feature board (new, C3/C10/C11/C14) | New | Ship in Mistral tokens from day one |

## 5. Sequencing

1. Extract shared web tokens (`mistral.css`) from the homepage — one file, no per-page copies.
2. P1 owner panel, screen by screen, front desk first.
3. P2 vendor website, then P3 marketplace web.
4. P4 consistency pass + 390px verification on a real phone.
5. Each screen lands only with a 390px screenshot/render check; a
   screen without the check is not called done.

## 6. Implemented in this session (Phase 2 starter)

- New C7 room-status screen (`room_status_week_screen.dart`) ships in
  Mistral tokens from day one (`MistralColors` / `MistralType`).
- New C3/C10/C11/C14 public pages use the existing frontend layout
  classes (`pg-hero`, `sec`, `wrap`, `prose`) so they inherit the
  Mistral homepage styling instead of a one-off look.
- The offline badge (`OfflineSyncBadge`) is the Phase 2 offline-honesty
  pattern for app screens: it shows the real queued count and hides
  when the queue is empty.

## 7. Open decisions (user)

1. Order: owner web panel first (recommended — the desk lives there),
   or vendor website first?
2. `app_luxury_theme.dart`: keep for white-label use or delete?
3. 390px verification: who renders each screen (owner's OnePlus 11, or
   an agent device run) — same gate as B5.
4. Web token file: new shared `mistral.css`, or extend the existing
   homepage stylesheet?

## 8. Exit criteria

- Every P1–P3 screen renders in Mistral tokens at 390px with no
  horizontal scroll, 48px tap targets, and one primary CTA.
- No screen shows a claim the code cannot enforce (no 24/7, no fake
  sync, no invented price).
- Luxury theme decision recorded; dead styles removed or kept
  deliberately with a reason.
