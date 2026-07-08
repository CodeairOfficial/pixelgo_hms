# Pixelgo HMS — Deep Audit Report (2026-06-06)

Comprehensive audit of Laravel backend, Flutter vendor app, Flutter guest app, plus Indian industry research (Petpooja, Posist, IDS Next, eZee, Djubo, Banqetly) to map gaps and plan the next sprints.

**Methodology:** Static code analysis across `core/app/Http/Controllers/Api/Owner/`, `mobile-apps/vendor_app/lib/features/owner/`, `mobile-apps/customer_app/lib/features/guest/`. Industry research via web search of Indian SaaS benchmarks and tax/compliance sources. This is a static report — no end-to-end runtime testing.

---

## TL;DR

Backend mein ~70+ controllers spread across 5 business modes. Vendor app mein ~150 screens. Customer app mein basic guest flow. **Massive coverage but with three structural problems**:

1. **Inconsistent response envelopes** — same wrapper called 3 different ways across modes → Flutter clients have to handle two payload shapes.
2. **Duplicate orphan controllers** — 7 controller pairs exist (`EventVenue` / `Events/EventVenue`, `Seasonal` / `Pricing/Seasonal`, etc.) with the orphan versions still containing arity bugs that would surface if anyone wired routes to them.
3. **Pricing/booking concepts mis-scoped per business model** — Pricing only exists for hotels; resort has no rate rules; banquet has no rate rules; restaurant + bar have menu/POS but lack proper reservation; customer app banquet is essentially non-functional.

Three explicit asks from your message + 41 other concrete issues catalogued below.

---

## Part 1 — Your three explicit asks, mapped

### Ask 1: Resort should have its own pricing (like hotel)
**Current state:** Resort has only `ResortPackage` (flat price) + `ResortActivity` (flat price). No seasonal/demand/discount/corporate rules.
**Hotel currently has** (via `pricing/seasonal|demand|discounts|corporate`): all 4 rule types, scoped to `RoomType`.

**Indian resort reality:**
- Weekend surge (Sat/Sun typically 1.3–1.6× day-outing rate).
- Muhurat / long-weekend / festival premium pricing (Diwali, Christmas-NY week, school summer break).
- Corporate offsite contracts (TCS/Infosys-style fixed rates negotiated for FY).
- School-picnic group discounts (per child < 12, slabs of 25/50/100 kids).
- Wedding-cum-stay bundled rate (room block + banquet + decor).

**Plan to fix:** Mirror the hotel pricing engine but key it off `resort_package_id` instead of `room_type_id`. Either fork the four controllers or generalise them via polymorphic `pricable_type`. **Recommendation: polymorphic** — same UI/UX, much less duplicated code.

### Ask 2: Restaurant + Bar should be simple
**Reality check:** Restaurants and bars don't really *need* a booking flow on the customer app — they're walk-in / in-stay / aggregator (Zomato/Swiggy) order channels. What *should* be simple:
- **Vendor POS** (already exists in `restaurant/pos/`, `bar/screens/bar_pos_screen.dart`) — keep it focused, no clutter.
- **In-stay ordering** for hotel guests (already wired via `order_options_screen.dart`).
- **Optional table-reservation** for the few mid-/upscale places that need it (Posist supports — Petpooja doesn't, by design).

What's actually broken/missing for "simple":
- Bar POS doesn't have native Razorpay (cash/card/charge-to-room only).
- Restaurant POS doesn't have native Razorpay either.
- Bar has no item-delete / status-toggle.
- Restaurant has no table reservation (if you decide you need it).
- Bar `BarOrderController::placeOrder` returns raw `response()->json` not via `responseSuccess` → envelope inconsistency.
- `BarReportController` and `BanquetReportController` are **stubs returning empty arrays** (`[]`).

**Plan:** Don't add a separate "booking" concept. Add Razorpay native to both POS screens, fix the envelope, delete-toggle for bar items, and seed the report controllers with real queries.

### Ask 3: Banquet hall needs pricing (like hotel)
**Current state:** Banquet (events) has `EventVenue` + `EventPackage` + `EventBooking` only. No rules.

**Indian banquet reality:**
- **Muhurat date premium** — Hindu calendar dates (Akshaya Tritiya, Tulsi Vivah, Devuthani Ekadashi) command 1.5–2× tariff.
- **Lunch vs dinner slot pricing** — typically 0.6× lunch, 1.0× dinner, 1.5× full-day.
- **Per-PAX slabs** — base price for 250 guests, escalation per additional 50 PAX.
- **Off-season discounts** — June–September (monsoon, exam season) deeper discounts.
- **Corporate-rate contracts** — pre-negotiated rates for HR offsites.

**Plan to fix:** Same polymorphic pricing engine as resort. Plus a separate **Muhurat Calendar** seed (panchang dates per year — ~30 days/year carry premium; can be admin-uploaded annually).

---

## Part 2 — Indian industry reality (concise)

Based on web research (Petpooja, Posist, IDS Next, eZee, Djubo, Banqetly):

| Vertical | Daily ops core | India-specific must-have |
|---|---|---|
| **Hotel (3-star 50-150 rooms)** | Night audit → folio close, OTA reconciliation, Form C for foreigners, Aadhaar/PAN for Indians, walk-ins, restaurant POS posting to folio, late check-out hourly rates, T+1/T+2 OTA settlement | **GST 12% ≤₹7,500/night, 18% ≥₹7,500** (the old AC/non-AC distinction is **obsolete** as of 2025 — replaced by "specified premises" test); Form C via Bureau of Immigration portal; Aadhaar masking; E-invoice IRN+QR for turnover ≥₹5Cr |
| **Resort** | Day-pass + overnight segregation, activity package SKUs, school/corporate group folios, wedding-cum-stay, weekend surge | Day-pass wristbands; activity-package configurator; group rate slabs; vernacular UI for staff (Hindi/Marathi/Kannada) |
| **Restaurant** | Captain ordering app → KOT/BOT, channel-tagged orders (dine-in/parcel/Zomato/Swiggy/DotPe), ingredient-level wastage, aggregator reconciliation, online sync ON/OFF | **GST 5% w/o ITC for standalone** (18% only inside specified-premises hotel); FSSAI licence # on every bill; HSN 996331; Zomato/Swiggy commission accounting |
| **Bar** | Peg-level POS (30/60/90 ml), brand-wise inventory, cocktail recipe deduction, happy hour pricing, variance report at close | State liquor licence # + permit holder on every bill; dry-day calendar enforcement; age check (21 MH/KA, 25 DL hard liquor); excise stock register in state-specific format |
| **Banquet** | Phone/walk-in lead pipeline → tentative → confirmed, 25/50/25 advance schedule, multi-event/day (lunch+dinner), decor/catering/DJ vendor coordination, PAX escalation | Muhurat date premium; pure-veg/Jain/community menus; one-day alcohol permit (FL-IV-A MH, CL-6A KA); GST 18% rental + per-plate; TDS 194C on vendor payouts >₹30K |

**Benchmarks worth knowing:**
- **Petpooja** — [petpooja.com/poss](https://www.petpooja.com/poss) — 100K+ restaurants, captain app, ingredient-level deduction, channel tagging, ₹10k/yr entry.
- **Posist (Restroworks)** — enterprise chains, strong bar/excise.
- **IDS Next / eZee Absolute / Hotelogix / Djubo** — hotel/resort PMS.
- **Banqetly** — Indian banquet booking SaaS.

**Two corrections to common assumptions:**
- **AC vs non-AC GST split is obsolete** — replaced by "specified premises" test.
- **Hotel rooms aren't blanket 18% GST** — it's 12% under ₹7,500/night.

---

## Part 3 — Per-mode gap map (combining backend + vendor + guest + industry)

### HOTEL (most complete)

| Layer | State |
|---|---|
| Backend | Most mature; full booking lifecycle, 4 pricing rule types, GST reports. **Bugs**: 11+ controllers have unreachable `return redirect()->...` after `return responseSuccess(...)` using undefined `$notify`. Pricing controllers (`SeasonalPricingController.php:20,64,85,99,113` etc.) scope by `auth()->guard('owner')->id()` instead of `getOwnerParentId()` — **child-staff users see wrong scope**. Trailing-slash route bug class still exists (lines 95, 103, 111, 379, 384, 402, 421, 440, 580, 757, 884, 893, 907). |
| Vendor app | Strong — full CRUD on hotels/room-types/settings, mega `owner_bookings_screen.dart` (1788 lines), 8 acknowledgement screens, 12 reports, 5 GST reports. **Bugs**: `additional_features_screen.dart:25` fires 4 sequential GETs just for counts (should be one summary endpoint). Async-gap `mounted` violations in `hotels_screen.dart:34, 44, 53, 64` and most acknowledgement screens. |
| Customer app | Search → request → payment flow works. `payment_screen.dart` has Razorpay native via `RazorpayService`. **Gaps**: No cancel/review/receipt/rebook, no availability calendar, booking-request flow has no payment hand-off (user must navigate manually), only first cover photo shown. |
| Industry gaps | **No Form C / Form B integration** (mandatory for foreigners + Indians). **No e-invoice IRP** wiring. **No Aadhaar masking** in DB. **No OTA reconciliation** module. **No corporate BTC folios**. **Pricing engine doesn't ingest panchang** for muhurat premium. |

### RESORT

| Layer | State |
|---|---|
| Backend | Bookings, packages, activities, native Razorpay with vendor Route split. **Bugs**: `ResortBookingApiController.php:193,194` writes `hotel_id = getCurrentHotelId()` which returns 0 when no hotel context → FK violation or ghost rows. No DELETE for packages/activities (only toggle). No idempotency on `verifyRazorpay`. |
| Vendor app | Resort bookings has full lifecycle + Razorpay; packages/activities have edit + toggle but **NO delete**. No outlet subscription so screens don't refetch on outlet switch. **No reports at all** for resort. |
| Customer app | `ResortPackagesScreen(ownerId: 0)` is hardcoded to ownerId 0 → **no real resort discovery**. `resort_checkout_screen.dart` never hands off to `PaymentScreen` after booking. |
| Industry gaps | **No own pricing engine** (your Ask 1). No day-pass vs stay segregation. No group/school rate slabs. No wedding-cum-stay bundle. No multi-outlet POS posting to folio. |

### RESTAURANT

| Layer | State |
|---|---|
| Backend | ~70 routes, full inventory + POS + orders + reports. **Bugs**: `Restaurant/PosController.php:106-112` has manual `max(id)+1` PK fixup — race condition under concurrent POS load. Line 245 redirects to a route name that only exists in WEB routes (`owner.restaurant.pos.razorpay.confirm`) → throws RouteNotFoundException on API path. `RestaurantOrderController.php:36` `save()` lacks owner-scope check on `findOrFail($id)` → cross-tenant edit. POS Razorpay uses platform key only, **no vendor Route transfer**. |
| Vendor app | 16 CRUD screens + POS + 6 reports. Solid. **Gaps**: POS checkout has cash/card/room only — no Razorpay native UPI. 5 screens use deprecated `DropdownButtonFormField.value`. |
| Customer app | Only in-stay menu ordering via `order_options_screen.dart` (requires active hotel booking). No standalone restaurant browse/order. |
| Industry gaps | **No channel-tagged orders** (Zomato/Swiggy/DotPe integration). No aggregator reconciliation reports. **No FSSAI licence # printing**. No e-invoice for B2B catering. No happy-hour pricing. No menu engineering / item-cost analytics. **No table reservation** (your Ask 2 says keep simple — agree, don't add). |

### BAR

| Layer | State |
|---|---|
| Backend | Thinnest — 7 routes total. **Bugs**: `BarOrderController::placeOrder` returns raw `response()->json` not envelope → Flutter parser inconsistency. No tax calculation (subtotal = total). Stock decrement silently allows oversell. **`BarReportController` is a complete stub** returning `bookings: [], totals: [], sales: [], items: [], consumption: []`. No DELETE/toggle for bar items. Payment_method `online` only marks paid flag — **no real Razorpay init/verify**. |
| Vendor app | POS (458 lines), orders (286), items (296). **Gaps**: Items has no delete/toggle. Same Razorpay gap as restaurant. |
| Customer app | None — bar is on-premise only. |
| Industry gaps | **No peg-level POS** (30/60/90 ml). No brand-wise SKU inventory. No cocktail recipe → multi-ingredient deduction. **No happy-hour engine**. **No state liquor licence # / permit holder** printing. **No dry-day calendar**. **No age check** at sale. **No excise stock register**. |

### BANQUET / EVENTS

| Layer | State |
|---|---|
| Backend | Venues + packages + bookings + native Razorpay with vendor split. **Bugs**: Two parallel controller trees (root + `Api/Owner/Events/*`). Routes use root only. **Nested versions are orphan code with arity bugs** at `Events/EventVenueController.php:15,44,58` and `Events/EventPackageController.php:16,21,59`. Root controllers have unreachable `return redirect()->` with undefined `$notify` after `return responseSuccess`. `BanquetReportController` is a **stub returning `bookings: [], revenue: []`**. |
| Vendor app | Full CRUD on venues + packages + bookings with Razorpay. Two reports (banquet_bookings, banquet_revenue) but **they read from the stub backend** → empty UI. |
| Customer app | **Effectively non-functional**: `booking_options_screen.dart:93` pushes `BanquetBookingScreen(venue: {})` with an empty venue map. No venue browse, no real venue_id, hardcoded times `start_time:'10:00', end_time:'12:00'`, no payment, no enquiry workflow. Backend route `banquets/venues` exists but is never called. |
| Industry gaps | **No pricing engine** (your Ask 3). No muhurat calendar. No lunch/dinner slot pricing. No tentative→confirmed lead pipeline. No PAX escalation. No 25/50/25 advance schedule. **No vendor coordination ledger** (DJ/decor/caterer). **No one-day liquor permit** workflow. **No menu config** (veg/Jain/community-specific). |

---

## Part 4 — Cross-cutting issues (high-impact)

### Architectural / structural

1. **Response envelope inconsistency** — `responseSuccess($remark, $notify, $data)` is called 3 different ways:
   - Correct 3-arg (majority).
   - Correct 2-arg, data-less.
   - **Wrong arity** (data in notify slot): `Events/EventVenueController.php:15`, `Events/EventPackageController.php:16,59`.
   - **Raw `response()->json` bypassing envelope**: all Resort controllers, all Event-Razorpay returns, `BarOrderController`, `BanquetReportController`, `BarReportController`. Resort/Event payloads are `{status, data, message}`; Hotel/Restaurant payloads are `{remark, status, message, data}`. **Flutter needs two parsers**.

2. **`getCurrentHotelId()` returns 0** when no hotel context resolves (`core/app/Http/Helpers/helpers.php:788`) — writes that go through it (Resort booking/package, Restaurant POS) save `hotel_id=0` ghost rows or trip FK errors.

3. **`getOwnerParentId()` fallback missing in pricing controllers** — they use `auth()->guard('owner')->id()` exclusively, so **child-staff users get wrong scope** on Seasonal/Demand/Discount/Corporate pricing rules.

4. **Duplicate orphan controllers** (7 pairs):
   - `EventVenue` / `Events/EventVenue` (orphan has arity bug)
   - `EventPackage` / `Events/EventPackage` (orphan has arity bug)
   - `EventBooking` / `Events/EventBooking`
   - `Housekeeping` / `Operations/Housekeeping`
   - `Hrm` + `HrmAttendance` / `Hrm/HrmApi` + `Hrm/Attendance`
   - `SeasonalPricing` / `Pricing/SeasonalPricing`
   - `DemandPricing` / `Pricing/DemandPricing`
   - Plus `Role` / `Roles` (orphan `RoleController.php`)

5. **Trailing-slash route bug class** — `Route::get('/', ...)` inside `prefix('xxx')` registers `xxx/` and 404s clients calling `xxx`. We fixed `business-outlets`; still present at `api_owner.php` lines 95, 103, 111, 379, 384, 402, 421, 440, 580, 757, 884, 893, 907.

6. **Unreachable `redirect()->...withNotify($notify)` after `responseSuccess`** with undefined `$notify` — would throw if execution ever reached them. In: BookingController, Corporate/Demand/Discount/Seasonal Pricing controllers, EventVenue/EventPackage/EventBooking, ManageBookingController, HousekeepingController.

### Vendor app cross-cutting

7. **OutletProvider unused by mode screens** — only 4 files reference `outletVersion`. None of the 40+ list screens subscribe. Outlet switch → header (`X-Outlet-Id`) updates correctly, but **screens don't refetch** until manual navigation. Same gap on every `BaseReportWidget` report.

8. **Deprecation debt**: 211 `withOpacity` occurrences across 40 files; 33 files with `DropdownButtonFormField(value:)`. Async-gap `mounted` violations across acknowledgement screens.

9. **Visual inconsistency** — `dark_admin.dart` (`DarkSectionTitle`, `kSheetBg`, `darkInput()`) adopted by restaurant/kitchen but not by resort/bar/events. Same module, different look.

### Customer app cross-cutting

10. **FCM token never POSTed** — `NotificationService().initialize()` runs at boot but no call to `/notifications/update-fcm-token`. Push received locally; device unregistered server-side.

11. **No forgot-password / OTP / social login screens** despite backend support.

12. **Profile screen is a stub** — hardcoded "Guest" name, no edit, no avatar.

13. **No multi-vendor / tenant selector** — single `AppConfig.baseDomain` only.

14. **No use-points-at-checkout integration** despite full loyalty backend.

15. **No KYC screen for guests**.

---

## Part 5 — Concrete bug list (actionable)

### Critical (breaks user flow)

| # | Where | Issue |
|---|---|---|
| 1 | `customer_app/.../booking_options_screen.dart:93` | Banquet flow opens with `venue: {}` empty map → can't book anything |
| 2 | `customer_app/.../resort_checkout_screen.dart` | Resort booking has no payment hand-off after submit |
| 3 | `customer_app/.../guest_resort_browse` | Hardcoded `ownerId: 0` → no resort discovery |
| 4 | `customer_app/.../main.dart` | FCM token never sent → push silently fails server-side |
| 5 | `core/.../Restaurant/PosController.php:106-112` | Manual PK fixup race condition under concurrent POS load |
| 6 | `core/.../Restaurant/PosController.php:245` | Redirects to a WEB route name from API context → exception |
| 7 | `core/.../Restaurant/RestaurantOrderController.php:36` | `save($id)` no owner scope → cross-tenant edit possible |
| 8 | `core/.../Bar/BarOrderController.php` | `placeOrder` skips envelope; no tax; no real Razorpay; oversell silent |
| 9 | `core/.../BarReportController.php` + `BanquetReportController.php` | Both are stubs returning `[]` |
| 10 | `core/.../Resort/ResortBookingApiController.php:193` | `hotel_id = 0` ghost-row writes when no hotel context |

### Medium (UX/correctness)

| # | Where | Issue |
|---|---|---|
| 11 | All pricing controllers | `auth()->guard('owner')->id()` instead of `getOwnerParentId()` → child-staff wrong scope |
| 12 | `customer_app/.../payment_screen.dart` | Booking-request flow doesn't auto-navigate to payment |
| 13 | `customer_app/.../guest_profile_screen.dart` | Hardcoded "Guest" name, no edit |
| 14 | `vendor_app/.../additional_features_screen.dart:25` | 4 sequential GETs for counts; should be one summary endpoint |
| 15 | All vendor list screens | No `outletVersion` subscription → stale data on outlet switch |
| 16 | `vendor_app/.../resort/screens/resort_packages/activities` | No delete action |
| 17 | `vendor_app/.../bar/screens/bar_items_screen` | No delete / toggle |
| 18 | `vendor_app/.../restaurant/pos`, `bar/pos` | No native Razorpay UPI option |
| 19 | `api_owner.php` lines 95, 103, 111, 379, 384, 402, 421, 440, 580, 757, 884, 893, 907 | Trailing-slash bug class — clients missing `/` will 404 |

### Low (debt)

| # | Where | Issue |
|---|---|---|
| 20 | 11 controllers | Unreachable `return redirect()->...withNotify($notify)` after `responseSuccess` with undefined `$notify` |
| 21 | 7 controller pairs | Orphan duplicate controllers (some with arity bugs) — should be deleted |
| 22 | 40 Flutter files | `withOpacity` deprecation (211 occurrences) |
| 23 | 33 Flutter files | `DropdownButtonFormField.value` deprecation |
| 24 | Acknowledgement screens | Async-gap `mounted` violations |

---

## Part 6 — Industry features completely missing

### Hotel
- Form C (Bureau of Immigration online portal) for foreigners
- Form B register for Indians
- Aadhaar masking (last 8 digits)
- E-invoice IRP integration (NIC / ClearTax / Cygnet)
- OTA reconciliation 3-way match (PMS folio ↔ gateway ↔ bank)
- Corporate BTC (Bill-to-Company) folios
- GST split: 12% ≤₹7,500/night vs 18% ≥₹7,500 per "specified premises" test

### Resort
- **Own pricing engine** (Seasonal/Demand/Discount/Corporate keyed on resort_package_id) — your Ask 1
- Day-pass vs stay-guest segregation (wristbands)
- Group rate slabs (school picnics, corporate offsites)
- Wedding-cum-stay bundle
- Multi-outlet POS → single guest folio

### Restaurant
- Channel-tagged orders (Zomato/Swiggy/DotPe webhooks + commission accounting)
- Aggregator reconciliation reports
- FSSAI licence # on bills
- HSN 996331 on bills
- Captain app with KOT/BOT separation
- Ingredient-level wastage entry
- Item ON/OFF sync to aggregator menus
- Native Razorpay UPI on POS — your Ask 2

### Bar
- Peg-level POS (30/60/90 ml split per brand)
- Brand-wise SKU inventory
- Cocktail recipe (multi-ingredient deduction)
- Happy hour pricing engine
- State liquor licence # + permit holder name on bills
- Dry-day calendar (Republic Day, Independence Day, Gandhi Jayanti, election days)
- Age enforcement at sale (21 MH/KA, 25 DL hard liquor)
- Excise stock register (state-specific format)
- Real Razorpay init/verify — your Ask 2

### Banquet
- **Own pricing engine** (per slot, per PAX, muhurat premium) — your Ask 3
- Muhurat calendar (panchang dates, ~30 days/year premium)
- Lunch/dinner slot pricing (0.6× / 1.0× / 1.5× full-day)
- Tentative→Confirmed→Cancelled lead pipeline with follow-up SLAs
- 25/50/25 advance payment milestone schedule
- Multi-event/day with hall flip time
- PAX escalation per-plate up-charge
- Pure-veg / Jain / community-specific menu config
- One-day alcohol permit workflow (FL-IV-A MH, CL-6A KA)
- Vendor coordination ledger (DJ/decor/caterer with TDS 194C tracking)

### Cross-cutting India compliance (applies to all modes)
- E-invoice IRP for turnover ≥ ₹5 Cr
- TDS 194C on vendor payments >₹30K
- TDS 194-O on aggregator commissions
- Vernacular UI (Hindi + ≥2 regional languages, Lakh/Crore numbering, 12-hr clock)
- State tax board reporting (tourism cess, panchayat fees)

---

## Part 7 — Recommended next plan

Suggested phasing (4 sprints, prioritised by user pain vs effort):

### Sprint 1 — Stop the bleeding (~3-4 days)
- Fix bugs #1-#10 from the critical list (banquet customer flow, resort payment hand-off, FCM token POST, restaurant PoS PK race + cross-tenant, bar envelope+Razorpay+reports, resort hotel_id=0)
- Delete 7 orphan controller pairs
- Strip leading slashes in `api_owner.php` (the trailing-slash bug class)

### Sprint 2 — Your three explicit asks
- Polymorphic pricing engine (one set of controllers, `pricable_type` discriminator) → covers Resort + Banquet asks
- Muhurat calendar admin upload (CSV/JSON of ~30 dates/year)
- Razorpay native UPI on Restaurant + Bar POS (mirror existing Resort/Event pattern)

### Sprint 3 — Customer app gaps
- Resort discovery screen (real owner listing)
- Banquet venue browse screen + real enquiry flow
- Booking-request → payment hand-off wiring
- FCM token registration + forgot password + profile edit

### Sprint 4 — India compliance baseline
- GST per "specified premises" test (12/18 hotel rooms, 5/18 F&B)
- FSSAI / liquor licence # configurable + printed on bills
- Aadhaar masking + Form C/B at booking
- E-invoice IRP integration (start with ClearTax SDK; same for both hotel and banquet)
- Channel-tagged restaurant orders (Zomato/Swiggy/DotPe webhooks)

**Left out for later:**
- Sprint 5: OTA channel manager (large), bar peg/excise register, aggregator reconciliation
- Sprint 6: vernacular UI sweep, deprecation cleanup (low priority maintenance)

**Recommendation:** Start with Sprint 1 + Sprint 2 in parallel — they address the bugs you've personally hit + your three explicit asks. Estimated 5-7 days of focused implementation.

---

## Sources

Industry research draws on:
- [Hotelogix GST-compliant software](https://www.hotelogix.com/hotel-solutions/gst-compliant-hotel-software-india)
- [eZee FrontDesk GST](https://www.ezeefrontdesk.com/gst-ready-hotel-software.php)
- [Terra Insight hotel reconciliation](https://www.terra-insight.com/insights/hotel-reconciliation-india/)
- [Petpooja POSS](https://www.petpooja.com/poss)
- [Petpooja online orders](https://www.petpooja.com/poss/online-order-management-software)
- [Posist bars & breweries](https://www.posist.com/pubs-bar-breweries-software/)
- [Djubo](https://www.djubo.com/)
- [Razorpay GST on food](https://razorpay.com/learn/gst-on-food-and-restaurants/)
- [ClearTax GST food impact](https://cleartax.in/s/impact-gst-food-services-restaurant-business)
- [TaxTMI "specified premises" notification](https://www.taxtmi.com/article/detailed?id=13451)
- [Airbnb FRRO/Form C guide](https://www.airbnb.com/help/article/1641)
- [Delhi Excise licences](https://excise.delhi.gov.in/excise/licences)
- [Corpbiz UP bar licence](https://corpbiz.io/bar-license-in-up)
- [Banqetly](https://banqetly.com/best-banquet-hall-booking-software-in-india-2025/)
- [VenueLook](https://www.venuelook.com/)

**Audit performed:** 2026-06-06.
**Static analysis only** — no end-to-end runtime testing performed on this report. Action items should be verified against live system behavior before sprint start.
