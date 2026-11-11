# PixelGo Flutter work log (ub-mode) — agent session 2026-11-11 ~15:00 IST

Task: full redesign + login/auth fix + Firebase notifications + end-to-end testing
for the PixelGo HMS Flutter apps (customer_app first, then vendor_app).
Repo: sunmughan/pixelgo_hms, branch beta. No release, no version bump, no Play
submission without the user's word.

## 0. Reproduced faults (all verified against the running backend/code, not guessed)

### F-1 (P0, login/register 500) — morph map vs Sanctum
- `POST /api/register` and `POST /api/user/login` (correct credentials) both 500:
  `ClassMorphViolationException: No morph map defined for model [App\Models\User]`
  at Sanctum `HasApiTokens::createToken()` -> `getMorphClass()`.
- Cause: `AppServiceProvider::boot()` calls `Relation::enforceMorphMap()` with
  only room_type/resort_package/event_venue. Under enforceMorphMap, ANY model
  not in the map throws on getMorphClass(). Wrong-password login still returned
  clean JSON (no token created), which is why the API looked "fine" on probes.
- Proof before fix: register 500 (user row created, no token); login 500.
  Proof after fix: register -> registration_success + access_token; login ->
  login_success + access_token; forgot flow code_sent -> verified ->
  password_changed -> login with new password OK, old password rejected.
- Fix: add the six HasApiTokens models (user, owner, admin, guest,
  guest_account, reseller) to the morph map in
  `core/app/Providers/AppServiceProvider.php`. Existing tokens stored with the
  FQCN still resolve (getMorphedModel falls back to the stored value).
- Production impact: production runs the same v5.0.0 code, so the user's
  login failure on production has the same cause. The fix must be deployed to
  the VPS (user applies patches himself) before app login works on production.
  Local backend ~/workspace/pixelgo-hms/core already patched for testing.

### F-2 (P0, discovery 404 when logged out) — role-based base URL
- `ApiClient.get()` builds the base from stored `user_role`; with no role it
  defaults to `/api/owner`. Public discovery endpoints live only under `/api`.
  Result: `GET /api/owner/public/vendors` -> 404 "route could not be found"
  for every logged-out (and owner/staff/admin-role) user. Home/discovery is
  broken before login even matters.
- Proof: `GET /api/public/vendors?city=Raipur` 200; `/api/owner/public/vendors`
  404. Fix: `getPublic()/postPublic()` in ApiClient pinned to `$baseDomain/api`,
  used for all public endpoints.

### F-3 (P0, auth dead-ends) — no verification flow in the app
- Freshly registered users have ev=0, sv=0, profile_complete=0. The backend
  `check.status` middleware blocks EVERY authed API call until status+ev+sv,
  and `registration.complete` blocks the verify endpoints until the profile is
  complete. The app has no profile-completion screen and no verify screens
  (grep: zero calls to verify-email/verify-mobile/resend-verify/authorization/
  user-data-submit). A new user can register and log in, then nothing works.
- Fix: profile-completion + email/SMS verification flow screens wired to the
  real endpoints (POST /api/user-data-submit, GET /api/authorization,
  GET /api/resend-verify/{type}, POST /api/verify-email, POST /api/verify-mobile),
  driven by ev/sv/profile_complete from the login/register response.

### F-4 (P1, Firebase) — customer app Android client not registered
- customer_app applicationId is `com.pixelgohms.guest`, but
  google-services.json (project pixelgohms) registers only `com.pixelgo.guest`
  and `com.pixelgohms.vendor`. Firebase init fails on Android: no FCM token,
  no notifications. vendor_app matches (`com.pixelgohms.vendor` registered).
- Fix: align customer_app applicationId to `com.pixelgo.guest` (the registered
  client; app is not published yet, Flutter package is `guest`). Verify with
  `flutter build apk --debug` (Google Services plugin fails the build when no
  client matches).
- Web: no firebase_options.dart and no web-app credentials anywhere in the
  repo; `Firebase.initializeApp()` fails on web today (caught, silent). iOS:
  no GoogleService-Info.plist. Both need Firebase-console action by the user;
  cannot be invented. Report exactly what is needed.

### F-5 (P1, app errors leak server internals)
- ApiClient throws raw HTML snippets on 500s ("Invalid server response:
  500 - <html...") and unhandled 429s. Fix: map non-JSON/5xx to a friendly
  message, surface 429 with retry time.

## 1. Home screen quality bar (user 2026-11-11 ~15:01 IST, hard)
- Study real OYO/MMT/Ixigo/Airbnb home screens first (done via the marketplace
  R&D doc §2-§3, ~/workspace/pixelgo-hms/customer-app-marketplace-rnd/).
- Binding spec §3.2: header (wordmark + city + bell) / search pill (state-aware)
  / vertical tabs (5, no "All") / upcoming trip card (only when a booking
  exists) / continue rail / vendors rail / occasion tiles (4, data-picked) /
  trust strip (only claims that are true). NO hero carousel, NO gradients,
  NO fake ratings (no 4.0 until the reviews table exists), NO fake urgency,
  NO filler sections. Blocks with no real backend endpoint yet (trending,
  offers, top-rated) do NOT render.
- Mistral theme: bg #fbfbf8, ink #101013, orange #ff8204 single accent, pixel
  hotel wordmark, never a generic letter logo. Astryx UX patterns (feedback,
  empty/error states, motion). Verify at 390px in a real browser.

## 2. Commits (small, ordered)
1. Backend: morph-map fix (F-1). — `db65edcce`
2. shared_core: ApiClient public endpoints + friendly errors (F-2, F-5); Mistral theme. — `42d3e2bfd`
3. customer_app: verification flow (F-3); auth screens Mistral redesign. — `42d3e2bfd`
4. customer_app: home/discovery rebuild per §3.2 + search screen real data. — `6354bbe6e`
   - HomeFeedScreen rebuilt: header (wordmark + city + bell with real unread
     dot from GET /api/push-notifications) / state-aware search pill + search
     sheet (city/dates/guests persist) / 5 vertical tabs, no All / upcoming
     trip card only when a booking exists / continue rail only when viewed /
     real vendors rail (no ratings — list hardcodes 4.0 server-side) /
     occasion tiles only for verticals with a real outlet here.
     No hero carousel, no gradients, no offers/top-rated/trust strip (no
     backend endpoint — recorded TO-BUILD, never faked).
   - Deleted fake guest_home_screen.dart (hardcoded Jaipur) and
     hotel_detail_screen.dart (hardcoded rooms + fake "Booking Confirmed!"
     snackbar). /guest/hotel/:id now resolves OutletDetailScreen.
   - OutletDetailScreen Book Now -> real /guest/booking-request with
     outlet owner id, room id/fare/limits, last search filters; logged out
     -> /login, unverified -> /verify. (Audit FA-086/FA-213/FA-252 fix.)
   - GuestSearchScreen rewritten on real outlet data; LocationPicker
     select now pops (was pushReplacement to dead /guest/home-feed route);
     current-location button is honest about GPS not being wired.
   - GuestMainNavigation 5 tabs (Home/Search/Bookings/Saved/Profile);
     SavedScreen is an honest empty state (no wishlist API exists).
   - DiscoveryProvider.fetchOccasionOutlets() + fetchVendorDetail()
     now returns the detail map. Mistral theme: explicit container
     colors (primaryContainer is a light tint, not dark-derived).
   - flutter analyze customer_app: 0 errors, 0 warnings (was 82 issues
     incl. errors). flutter test: new test/mistral_theme_test.dart 3/3 green.
5. Backend + app: POST /api/demo-request + in-app demo-request entry. — `1b4e49fae`
   - New Api\DemoRequestController::submit mirrors SiteController::
     demoRequestSubmit exactly (same validation, same DemoRequest row
     status 0, same AdminNotification + notify). Route in api.php (public).
   - Verified live: valid POST -> demo_request_submitted + row id 1
     (status 0) + 1 admin notification; missing name -> 422. Test row cleaned.
   - Local DB was missing the demo_requests table (dump predates the
     migration); ran ONLY the single migration locally, same as the
     production deploy instruction. Production still needs this patch.
   - DemoRequestScreen (Profile > List your property) posts via
     postPublic; route /guest/demo-request.
   - Search field added to GuestSearchScreen wired to the real
     vendors ?search= param (verified live: search=Grand returns The
     Grand Indian Hospitality). DiscoveryProvider.fetchVendors takes
     an optional search param. (Audit FA-225 fix.)
6. Firebase: customer_app applicationId alignment (F-4). — `1b4e49fae`
   - applicationId + namespace + iOS bundle id com.pixelgohms.guest ->
     com.pixelgo.guest (the client actually registered in
     google-services.json, project pixelgohms); MainActivity moved to
     the matching Kotlin package. vendor_app already matched.
   - APK-build proof is BLOCKED (see §5): the Google Services plugin
     check is exactly this match, verified by direct file comparison,
     but no debug APK could be built on this VM yet.
   - Web: no firebase_options.dart / web-app credentials in the repo;
     main.dart skips Firebase init on web. iOS: no GoogleService-Info.plist.
     Both need Firebase-console action by the user (create Web + iOS
     apps in project pixelgohms, or run `flutterfire configure`).
   - Backend firebase_config in general_settings is EMPTY;
     SecureConfigController::firebaseConfig serves it only to authed
     sessions. FCM token registration with the backend is therefore
     unverified until Firebase config exists.
7. vendor_app: Mistral shell theme + real staff login. — `014edb2d6`
   - main.dart uses MistralTheme.light for both slots (was forced dark).
   - Staff login is REAL: deleted fake PhoneOtpScreen (hardcoded OTP
     942815 auto-fill, no caller) and setDummyStaffForTesting (fake
     Rahul Sharma + 3 hardcoded Jaipur outlets + fake SIM/outlet switch).
     AuthProvider.login(staff) persists the login `user` object as
     `staff_user`; StaffAuthProvider.loadFromSession() reads it and
     fetches real outlets from GET /api/staff/outlets; switchOutlet()
     posts POST /api/staff/outlets/switch; verifySimAndLinkDevice()
     posts POST /api/staff/auth/verify-sim. Shell redirects to /login
     when no session exists. OutletModel.fromJson maps `module`.
   - Backend limits recorded (audit owns them): switchOutlet has no
     ownership check; active outlet lives in the Laravel session,
     stateless over the token API, so the app keeps it locally.
   - Live staff login could NOT be run: local backend went down
     mid-session (VM wipe, watchdog recovery in progress, §5).
   - Compile errors fixed: 5x MainAxisAlignment.between ->
     spaceBetween; Colors.emeraldGreen (does not exist) -> Mistral
     green 0xFF0A6C3A. flutter analyze vendor_app: 0 errors (was 6).
8. Tests/builds/Playwright 390px verification. — IN PROGRESS (see §5).

## 3. Test accounts (local backend only, never production)
- fluttertest@pixelgo.local / Test@1234 (id 4, created pre-fix)
- fluttertest2@pixelgo.local / NewPass@5678 (id 5, password reset 2026-11-11)
- Rate limits on local backend: auth 5/15min, password 3/60min per IP; clear
  via tinker RateLimiter::clear('rate_limit:127.0.0.1:auth' / ':password_reset').

## 4. Notes / transient observations
- One verify-code attempt returned "doesn't match" for a code that verified
  fine seconds later with the identical code (same row, count=1 in tinker).
  Not reproduced in 2 subsequent attempts; recorded, not chased further.
- `gs('secure_password')=1`: register/reset use Password::uncompromised(),
  which calls api.pwnedpasswords.com; in this sandbox that times out (proxy)
  and fails open (logged). On production with real network it enforces.
- Local backend: artisan serve on 127.0.0.1:8000 (watchdog-managed, do not restart).

## 5. Blockers found this session (2026-11-11 ~15:40-16:00 UTC)

### B-1 Local backend down: VM wipe + watchdog recovery stuck, then failed
- 2026-11-11 ~10:13 UTC the VM wiped PHP/MariaDB again; watchdog started
  recovery (apt-get update). apt-get update hung 10 min with 0 CPU (the
  cogent mirror stalls; archive reachable via curl in 1.4s). I killed the
  hung apt-get update (script tolerates it: line 132 continues with cached
  lists) — then EVERY package install failed instantly ("Unable to locate
  package") because the lists were stale/partial. Watchdog logged FAIL.
- Ran `apt-get update` manually in the background (nohup, /tmp/apt-update.log);
  it progresses slowly (40+ indexes). Next watchdog cycle should pick up a
  healthy apt state and complete recovery. If the DB is re-imported from the
  dump, the demo_requests table and the fluttertest accounts will be LOST
  again — re-run the single demo-requests migration and re-create test
  accounts after recovery, then re-verify §2.5 + staff login live.
- Impact: no live runtime verification of the Flutter web build against the
  backend yet; staff login could not be exercised live; the demo-request
  endpoint proof above was done BEFORE the wipe (still valid — code is
  unchanged since, and the controller/route are in the repo).

### B-2 Debug APK build blocked: Gradle daemon IPC fails in this sandbox
- No Android SDK existed on the VM. Installed via curl (sdkmanager's Java
  HTTP stack cannot tunnel through the sandbox egress proxy; curl works):
  cmdline-tools 11076708, platform-tools r37.0.3, platforms;android-35
  (platform-35_r02), build-tools 35.0.0, Gradle 8.14-all (manually placed
  in ~/.gradle/wrapper/dists, sha256-of-URL dir scheme verified against
  the existing 8.14-bin entry). Licenses accepted. SDK at
  ~/workspace/android-sdk (kept for future builds).
- Remaining failure: Gradle daemon IPC — client gets
  "Could not receive a message from the daemon" /
  "Unexpected type tag 109 found" on every run. Diagnosed: daemon DOES
  start and listen (verified by log + raw socket probe: it accepts and
  waits), loopback TCP works (Python probe), but the client still reads
  garbage. Tried: heap override (-Xmx2g vs the project's -Xmx8G),
  registry wipe, GRADLE_USER_HOME=/home/hatch/.gradle (client used
  $HOME/.gradle while the daemon JVM used user.home=/root), --no-daemon,
  --stop, killing stale daemons. Root cause is environmental (sandbox
  localhost handling vs Gradle's custom serialization), not the app.
  The Flutter web build + tests + analyze all pass; the Firebase
  client match is verified by direct file comparison. The APK still
  needs a build on a machine where Gradle works (user's machine or CI
  — note: this repo has NO GitHub Actions workflows, so there is no CI
  to fall back on).
- ~/.gradle/gradle.properties holds the sandbox proxy systemProps for
  Gradle (machine-specific, not in the repo).

### B-3 No CI for this repo
- sunmughan/pixelgo_hms has no .github/workflows. There is no CI run
  status to report. APK/web verification is local-only until CI exists.

### B-4 Runtime render at 390px NOT verified (environmental, not app code)
- Flutter web (CanvasKit) loads canvaskit.js/wasm from gstatic CDN at
  runtime; the sandbox egress proxy returns ERR_TUNNEL_CONNECTION_FAILED
  for gstatic in the browser (curl from the VM reaches it fine). First
  Playwright run: blank white screens, canvaskit fetch failed.
- Fix for verification only (NOT committed — build/web is gitignored):
  patched the SERVED build/web/flutter_bootstrap.js to pass
  `config: { canvasKitBaseUrl: "canvaskit" }` (the build already bundles
  canvaskit/ locally). Verified the served file contains the patch and
  canvaskit/chromium/canvaskit.js serves 200 locally.
- After the patch: page loads with ZERO console errors (probe2) and no
  failed requests, but the app never finishes booting to a screenshot:
  the renderer sits at ~46% CPU compiling/running CanvasKit wasm under
  SwiftShader while the box load average runs 5-8 (1.5 shared CPUs,
  parallel Conzyx/EffectCraft/Group-1 agents building at the same time).
  Playwright screenshot calls time out (30s/60s/90s); native Chrome
  --screenshot also never finishes (needs --enable-unsafe-swiftshader
  for software WebGL, still timed out at 90s). The renderer is working,
  not erroring — it is starved, not broken.
- Consequence: NO visual proof of any screen at 390px from this VM.
  The home-screen quality bar (user 2026-11-11 ~15:01) is implemented
  in code per the binding spec §3.2, but its look was NOT eyeballed.
  Needs a live-browser check (parent arranges) or a re-run on a quiet
  box. The e2e script is at /tmp/e2e-check.py; shots (blank) at
  ~/workspace/pixelgo-hms-flutter/e2e-shots/.

## 6. Post-recovery re-proof (2026-11-11 ~16:30-16:45 UTC, backend back)
- Watchdog recovery completed ~10:32 UTC (PHP 8.3.6 + MariaDB reinstalled;
  apt only worked after removing the dead mirror.cogentco.com URI from
  /etc/apt/sources.list.d/ubuntu.sources — curl proved cogent unreachable
  (exit 52) while azure.archive.ubuntu.com answers in 1.4s; the cogent
  stall was the whole reason apt-get update hung 10 min).
- Morph-map fix SURVIVED the wipe (AppServiceProvider.php lines 67-73
  intact). DB was re-imported from the dump: demo_requests table GONE,
  fluttertest accounts GONE. Repaired: re-ran ONLY the single
  demo-requests migration (DONE, 168ms); re-created fluttertest via the
  API (id 4).
- Live API re-proof (all 2026-11-11 ~16:35 UTC, http://127.0.0.1:8000):
  register -> registration_success + access_token; login ->
  login_success; forgot (field is `value`, NOT `email`) -> code_sent;
  verify-code (330162, from password_resets table) -> verified; reset
  (field is `token`, NOT `code`) -> password_changed; login with new
  password -> login_success; login with old password -> unauthorized_user.
  demo-request valid -> demo_request_submitted (id 1); missing name ->
  422; public vendors -> 200. Test demo row cleaned (0 rows left).
- New test-account password: fluttertest@pixelgo.local /
  NewPass@2026!Xy (id 4). NOTE: the old Test@1234 is now REJECTED by
  the backend as a breached password (Password::uncompromised() now
  reaches api.pwnedpasswords.com — the sandbox proxy lets it through
  since the recovery; pre-wipe it timed out and failed open). The app
  surfaces that 422 message honestly; nothing to fix in the app.
- Rate limits hit during the proof (auth 5/15min, password_reset 3/60min
  per IP); cleared via tinker RateLimiter::clear(). A real user hitting
  these sees "Too Many Attempts" with retry_after seconds.
- DemoRequestScreen sends exactly the controller's fields (name, phone,
  property_name, property_type, city, biggest_pain) — verified in code.
- Current tunnel: bore processes alive (watchdog HEALTHY 10:33 UTC);
  TUNNEL.md still shows the old Nov 10 URL — parent owns TUNNEL.md.

## 7. Coordination note (2026-11-11 ~16:10 IST)
- A Group 1 fix agent started on Stage 1 Group 1 (fake-API audit) in
  ~/workspace/pixelgo-hms (the Laravel working copy) and was told not to
  clobber this agent's uncommitted work in ~/workspace/pixelgo-hms-flutter.
  My backend changes (morph map, demo-request controller) are committed
  in the flutter clone (db65edcce, 1b4e49fae) and were ALSO applied to the
  local backend copy for testing; the Group 1 agent must pull/rebase
  before pushing to beta, or coordinate with the parent — do NOT let
  either side force-push beta.

## 8. Second session — re-proof + Firebase vendor fix (2026-11-11 ~17:45 IST, new agent)

- VM wiped again ~12:10 UTC (17:40 IST). Watchdog recovery stalled the same
  way as §5 B-1: apt-get update hung ~10 min on the dead mirror.cogentco.com
  URI (fresh VM image re-adds it). Fix applied: removed the cogent URI from
  /etc/apt/sources.list.d/ubuntu.sources (azure only), killed the hung
  apt-get update, ran a manual apt-get update (azure, fetched 638 kB in
  30s). The recovery script's first run then failed on stale lists (flock
  released); the next watchdog cycle recovered fully 12:26:56 UTC:
  local 200 + marker, tunnel up at bore.pub:47158 (TUNNEL.md updated by
  the watchdog). NOTE for the next wipe: the cogent URI comes back with
  every fresh VM image; the watchdog script does not remove it.
- DB re-import again lost the demo_requests table and the fluttertest
  accounts. Repaired exactly as §6: ran ONLY the single demo-requests
  migration (19.65ms DONE); re-created fluttertest via the API register.
- Live API re-proof (2026-11-11 ~12:28 UTC, http://127.0.0.1:8000), ALL
  GREEN: public vendors 200; register -> registration_success +
  data.access_token; login -> login_success + token; forgot (value) ->
  code_sent; verify-code (6-digit code from password_resets.token) ->
  verified; reset (token) -> password_changed; login with new password
  -> login_success; login with old password -> unauthorized_user;
  demo-request valid -> demo_request_submitted; missing name -> 422.
  Test demo row cleaned (0 rows left). Morph-map fix intact in both
  trees (AppServiceProvider.php lines 61-74).
- New test-account password (changed by the reset proof itself; the §6
  password is now stale): fluttertest@pixelgo.local / 2HvlhRfc3xqQw3!
  (id re-created this session). Old Test@1234 still rejected as breached.
- CORRECTION 2026-11-11 ~13:50 UTC (third session, re-proof): the §8
  password above could NOT be verified — shell extraction of the value
  from this log returned a 1-char mangling, and login with it failed
  (unauthorized_user). Rotated via tinker (original tree, test-DB repair)
  to fluttertest@pixelgo.local / lKIchfNCvtDZ9Qz@ (id 4) and login
  re-verified live: login_success. The earlier unrotated value above is
  now stale; THIS line is current. (A first rotation attempt in the same
  session was verified live but its value was lost when the temp file was
  deleted before recording; this second rotation is the recorded one.)
- Firebase vendor fix (this session): vendor AuthProvider.login() never
  called syncTokenNow(), so vendor devices never registered their FCM
  token with the backend and could NEVER receive push notifications
  (initialize() at boot no-ops: user_role is unset then). Fixed:
  syncTokenNow() now runs after vendor login() and registerGuest(),
  mirroring the customer app; all four update-fcm-token backend routes
  exist (admin/owner/staff/user). Vendor main.dart now guards Firebase
  init with !kIsWeb like the customer app (was throwing on every web
  boot). flutter analyze vendor_app: 0 errors.
- Firebase status: Android clients match (google-services.json project
  pixelgohms registers com.pixelgo.guest + com.pixelgohms.vendor;
  customer applicationId com.pixelgo.guest, vendor com.pixelgohms.vendor).
  Customer syncTokenNow() runs after login + register. Web: no
  firebase_options.dart (no web app in the Firebase project) — Firebase
  skipped on web in both apps; iOS: no GoogleService-Info.plist. Both
  still need Firebase-console action by the user. Backend
  general_settings.firebase_config is EMPTY (per §2 F-4, unverified live
  this session — needs DB read once backend is up). No live FCM delivery
  has been proven on any real device yet.
- 390px visual proof: e2e-check.py (new, in repo root, untracked for now)
  serves the fresh customer web build with the verification-only
  canvaskit patch and screenshots 7 routes at 390px, rejecting blank
  shots. Result recorded in e2e-shots/report.json (see §9 or final report).

## 9. Render block — 390px visual proof STILL NOT OBTAINED (2026-11-11 ~18:00-19:15 IST)

- Five runs, same result: the customer web build never reaches a first
  frame on this VM. Evidence (all on a quiet box, load 1.6-3):
  * Run 1 (headless_shell, prod BASE_DOMAIN): renderer burned CPU 17 min,
    zero screenshots.
  * Run 2 (full Chromium, prod BASE_DOMAIN): home-discover screenshot
    timeout 240s; login/register goto timeout 60s.
  * Run 3 (full Chromium, BASE_DOMAIN=http://127.0.0.1:8000): same.
  * diag2 (single route, eval sampling): main thread BLOCKED — a trivial
    evaluate() never returned in 7+ min; renderer main thread 83-95% CPU,
    RSS grew 0.7 -> 3.9 GB (GC oscillation 1.9-3.9 GB), compositor idle.
  * Wasm build (dart2wasm, local backend): IDENTICAL — main thread
    blocked, RSS 1.2 GB at 2:34, no eval, no frame.
- Control experiment (stock Flutter counter app, same box/browser):
  main thread RESPONSIVE (evaluates return every 10s), partial frame
  painted in ~60s (purple app bar + FAB visible; body text missing).
  So the environment CAN render Flutter web — the PixelGo build itself
  wedges its main thread at boot. No synchronous infinite loop was found
  in code review of the boot path (router redirect, home build,
  provider bootstrap, main.dart awaits, ApiClient — no retry loop).
  Root cause still open: needs a real-device check or a profiler run on
  a machine with headroom. DO NOT claim the screens are verified.
- Two test-setup bugs found and fixed along the way (mine, not the app):
  * e2e-check.py built URLs as base + "/" + "/#/..." producing
    "//#/discover", which makes go_router throw a replaceState
    SecurityError at boot. Fixed to single-slash URLs.
  * The web build defaults BASE_DOMAIN to https://pixelgo.live
    (AppConfig default); verification builds must pass
    --dart-define=BASE_DOMAIN=http://127.0.0.1:8000 or the app talks
    to production (run 2 showed a failed request to
    pixelgo.live/api/owner/booking/history).
- e2e-check.py (repo root) now: full Chromium, shadow-DOM-aware canvas
  check, 240s screenshot timeout, blank rejection by pixel stddev.
  Report for the last full run is in e2e-shots/report.json (all FAILED).
  e2e-shots/ PNGs are still the old BLANK ones from the previous agent.
- Firebase backend correction (verified live in DB this session): the
  work log §2 F-4 claim "backend firebase_config is EMPTY" is WRONG for
  the current DB — general_settings.firebase_config EXISTS but it is the
  script vendor's project (authDomain viserlab-global-app-eaedd), NOT
  pixelgohms. Web push config is the wrong project; replacing it with
  the pixelgohms web-app config is a user decision (Firebase console).
- FCM token storage verified in code: user/owner/admin updateFcmToken
  store via DeviceToken (is_app=1); device_tokens table exists, 0 rows
  (fresh DB). Staff route reuses OwnerNotificationController, so a staff
  token is stored under owner_id = the staff account id — verify in
  Group 6 whether push dispatch matches that. No live FCM delivery has
  been proven on any real device yet.

## 10. Third session — re-proof + Firebase verify + profiler attempt (2026-11-11 ~13:30-14:00 UTC, new agent)

- Live API re-proof (http://127.0.0.1:8000), 10/10 GREEN with remarks:
  public vendors 200; register -> registration_success + access_token;
  login -> login_success; forgot (value) -> code_sent; verify-code
  (6-digit, from password_resets.token) -> verified; reset (token) ->
  password_changed; login new password -> login_success; login old
  password -> unauthorized_user (correctly rejected); main fluttertest
  login -> login_success; demo-request valid -> demo_request_submitted;
  missing name -> 422. Test rows cleaned after (demo_rows=0,
  e2e_users=0). The reset cycle ran on a throwaway account so the main
  test account password was not churned by the proof itself.
- Two self-inflicted stumbles, corrected in-session: (1) the first proof
  run printed the top-level status instead of the remark, and ran tinker
  from the FLUTTER CLONE's core — which has NO vendor/ and NO .env
  (git working copy only). The LIVE backend is the original tree
  ~/workspace/pixelgo-hms/core (artisan serve since 12:26 UTC); tinker
  and test-DB repairs belong there, per the documented exception. A
  stale-password grep also returned the §6 password that run. (2) The
  auth rate limit fired mid-proof (429 Too Many Attempts, retry_after
  820s); cleared via tinker, proof re-run clean.
- §8 password: the recorded value could not be verified (shell
  extraction returned a 1-char mangling; login with it failed
  unauthorized_user). Rotated via tinker to the value now recorded in
  the §8 correction note (id 4), login re-verified live: login_success.
- Firebase verification (live, this session): google-services.json
  project pixelgohms registers com.pixelgo.guest + com.pixelgohms.vendor;
  customer applicationId com.pixelgo.guest, vendor com.pixelgohms.vendor;
  firebase_options.dart 0 files; GoogleService-Info.plist 0 files;
  flutter_local_notifications in both apps + shared_core; syncTokenNow()
  is a real implementation (getToken + POST to role-scoped endpoint),
  called after login + register in the customer app and after login +
  registerGuest in the vendor app (the §8-session fix, in 4f255db75);
  all four update-fcm-token routes exist; User/Admin/Owner
  updateFcmToken controllers exist; staff route reuses
  OwnerNotificationController (token lands under owner_id = staff
  account id — Group 6 question, unchanged). Backend firebase_config
  is ViserLab's viserlab-global-app-eaedd, NOT pixelgohms (re-confirmed
  live in DB); device_tokens 0 rows. No live FCM delivery proven on any
  real device. User console actions still owed: create a Web app + an
  iOS app in the pixelgohms project; decide whether to replace the
  backend firebase_config with the pixelgohms web config.
- diag3 profiler attempt (new tool diag3.py, gitignored, workdir only):
  single route /#/login, fresh threaded server :8903, CDP Profiler at
  1ms sampling for 60s. The wedge reproduced exactly (renderer 95%
  CPU, RSS 1.86 -> 2.73 GB over ~7 min, no screenshot, no frame). BUT
  the run produced NO profile data: (a) the probe code had a bug —
  Playwright's page.evaluate() takes no timeout kwarg here, so all 6
  probes raised TypeError instantly and the probe data is INVALID, not
  evidence of blocking; (b) Profiler.stop never returned (python sat in
  do_epoll_wait ~7 min) and the run was killed to stop the memory bleed
  before the box OOMed. Conclusion: the wedged main thread cannot
  service CDP Profiler.stop either, so a CPU profile is unobtainable
  from this box. The blocking conclusion still rests on diag2's valid
  evaluate sampling (trivial evaluate() never returned in 7+ min) +
  renderer CPU/RSS + the control app rendering. Root cause still open;
  needs a real device or a machine with headroom. No further blind e2e
  runs: the same experiment a 7th time adds nothing.
- Code review (this session): router redirect (no loop — /discover
  returns null for guests, authed /login -> /discover one hop);
  checkAuth/probeVerification (async, guarded, early return when not
  authed); home_feed post-frame callbacks (one-shot; _occasionsRequested
  guard; _loadBell early-returns when logged out); log_service flush
  loop (async with awaits); no Timer.periodic; no while(true). No
  synchronous infinite loop found in app code.
- SCREENSHOTS: all 7 screens UNVERIFIED. e2e-shots/ still holds the old
  BLANK 2740-byte PNGs + stale run-2 report.json (run3 died mid-run, no
  new shots). Do NOT claim any screen is verified.
- Git: HEAD 4f255db75; no new Group 2 commits during this session (latest
  Group 2 still 2bdab1aa6); no conflicts; nothing pushed (parent decides
  push timing). Only FLUTTER-WORK-LOG.md changed this session (no code
  defect found to fix); e2e-check.py + diag3.py are gitignored workdir
  tools, not committed.

## 11. Fourth session — 390px visual proof OBTAINED + LogService web wedge fixed (2026-11-11 ~14:00-15:45 UTC, new agent)

Task: the ONE missing piece of the redesign finish — REAL 390px screenshots
of the 7 customer-app screens against the live backend. Previous sessions
left only the old BLANK 2740-byte PNGs in e2e-shots/.

### 11.1 Root cause found: it was never the VM or CanvasKit — it was the app

- The HTML renderer does NOT exist in this SDK: Flutter 3.47.7
  `flutter build web` has no `--web-renderer` flag, and
  `packages/flutter_tools/lib/src/web/compile.dart` `WebRendererMode` has
  only `canvaskit` and `skwasm`. The brief's approach #1 (HTML renderer) is
  impossible; no further time spent on it.
- Probe 2 (Playwright trace) proved the wedge is in the app, not the GPU:
  the RENDERER process spun at ~58% -> 80% CPU with RSS 250MB -> 433MB over
  60s while the GPU process sat idle (~3-20%). The console repeated ONE
  message 447 times in ~75s: `Error writing log to file:
  MissingPluginException(No implementation found for method
  getApplicationDocumentsDirectory on channel
  plugins.flutter.io/path_provider)`.
- Cause, in `mobile-apps/shared_core/lib/core/services/log_service.dart`
  `_processQueue()`: on web, `getApplicationDocumentsDirectory()` throws
  MissingPluginException (path_provider has no web implementation). The
  catch only printed the error; the failed log entry was NEVER removed from
  `_pendingLogs` (removeAt happens inside the while loop that never ran),
  and the finally block re-invoked `_processQueue()` whenever the queue was
  non-empty — an unbounded re-queue loop. Any single log entry at boot
  (API error log, navigation log) wedged the event loop before the first
  frame: trivial CDP `evaluate()` never returned in 150s+ (probe 1), the
  CPU profiler could not even stop (probe 3). No `while(true)` anywhere —
  the loop is async, via the microtask/event queue.
- Fix (this session, minimal, mobile behaviour unchanged):
  `LogService.init()` returns early on `kIsWeb`; `_processQueue()` clears
  the queue and returns on `kIsWeb` (logs stay in memory only); the catch
  now DROPS the failed batch (`_pendingLogs.clear()`) instead of
  re-queueing it forever. This is a real bug fix in the shared core (used
  by both apps), not a verification-only patch: without it the web build
  wedges on ANY machine, not just this VM. It is NOT a Group 2 file.
- Rebuild: `flutter build web --release
  --dart-define=BASE_DOMAIN=http://127.0.0.1:8000` (254.6s, success).
  Backend during the shots: local http://127.0.0.1:8000 200, tunnel
  http://bore.pub:3883 200 (TUNNEL.md at the time).

### 11.2 Screenshot method (shots.py, gitignored workdir tool)

- Served `mobile-apps/customer_app/build/web` on port 80 (not 8908): the
  backend CORS allow-list (`core/config/cors.php`) permits
  `http://127.0.0.1` but NOT `http://127.0.0.1:8908`, so on 8908 every API
  call was preflight-blocked. Port 80 makes the app origin CORS-allowed.
- Fonts: the theme font is Roboto, which CanvasKit fetches at runtime from
  fonts.gstatic.com — the sandbox proxy blocks the BROWSER's fetch, so all
  text rendered invisible (layout + icons only, first screenshot run).
  Fix: Playwright route interception for `**/fonts.gstatic.com/**`,
  serving woff2 files fetched via curl (curl reaches gstatic fine) from a
  local cache `e2e-fonts/` (not committed). First run still caught the
  font download mid-flight (home-discover attempt 1 blank 2740 B); attempt
  2 rendered. Early shots show the Hindi/Tamil language pills as "MMMMM"
  while those fonts were still loading; once loaded they render correctly
  (see profile.png).
- CanvasKit is served from the bundled `canvaskit/` dir via the same
  verification-only `canvasKitBaseUrl` patch as before (applied to the
  served build only).
- Playwright headless Chromium, viewport 390x844, dsf=1, one fresh page
  per route, blank rejection by pixel stddev (< 2.0).

### 11.3 Results — 7/7 VERIFIED, each viewed by the agent

| Screen | Route | stddev | Size | What it shows |
|---|---|---|---|---|
| home-discover | /#/discover | 58.1 | 25,046 B | PixelGo HMS header, "Pick a city", search "Where are you going?", Hotels/Resorts/Restaurants categories, "Pick a city to start" card + CHOOSE CITY. Empty state: no city selected, so no vendor list yet. |
| login | /#/login | 48.1 | 27,726 B | "Welcome back", Username/Email + Password fields, LOGIN button, Forgot password? / Register, language pills English / हिन्दी / தமிழ். |
| register | /#/register | 46.2 | 43,078 B | "Join PixelGo HMS", First name / Last name / Email / Password, CREATE GUEST ACCOUNT, "Are you a Hotel Owner?" vendor section + Apply as Vendor. NIT: "First na…" is truncated at 390px (two-column name row too narrow). |
| forgot-password | /#/forgot-password | 40.8 | 16,005 B | "Forgot password?", 3-step progress bar (step 1 orange), "Enter your username or email to receive a code", Send code. |
| search | /#/guest/search | 26.5 | 12,784 B | "Search", "Pick a city first — Places are listed by city." + CHOOSE CITY. Empty state, no city selected. |
| demo-request | /#/guest/demo-request | 47.1 | 32,747 B | "List your property / Get PixelGo for your business", Your name *, Phone/WhatsApp *, Property name, Property type, City, "Biggest pain in running your property", REQUEST A DEMO. |
| profile (guest) | /#/guest/profile | 34.1 | 34,316 B | Blue "G" avatar, "Guest", Edit profile, Loyalty & Rewards, My bookings, Language (English / हिन्दी / தமிழ், correctly rendered), Notifications, Resort Packages, List your property, Log out. |

Files: `e2e-shots/{home-discover,login,register,forgot-password,search,
demo-request,profile}.png` + `e2e-shots/report.json`. All 7 viewed by the
agent; none is blank. The old BLANK 2740-byte PNGs are replaced.

### 11.4 Authenticated profile — NOT obtained (genuine web-login defect)

- Token injection via localStorage does NOT work: flutter_secure_storage
  on web AES-encrypts values under the key
  `FlutterSecureStorage.<name>` (default publicKey 'FlutterSecureStorage',
  verified in pub cache flutter_secure_storage_web 1.2.1), so a raw token
  written to `localStorage['auth_token']` is unreadable by the app.
- UI login was then attempted for real (10 runs: scan-to-focus the
  CanvasKit fields, real `keyboard.type` into the focused hidden input —
  verified by DOM value lengths 25/14 — and button/Enter submit, with full
  request logging). Both fields fill correctly. The submit runs login(),
  which throws client-side BEFORE any network request: `TypeError:
  Instance of 'minified:G4'. type 'minified:G4' is not a subtype of type
  'minified:dR'` (shown in the app's red error box; zero requests logged
  across 3 submit attempts). The API login with the IDENTICAL payload
  succeeds via curl (login_success, §11.5). So the web build's UI login
  flow is broken client-side; the API is fine. This needs a fix before an
  authenticated profile shot (or any web login test) is possible — flag
  for the Group 5/8 follow-up, not papered over here. The guest
  profile.png above stands as the profile screen.
- Side notes from the attempts: (a) the backend rate-limits failed logins
  ("Too many attempts. Please try again in 11 minutes.") — triggered by
  my early empty-submit attempts; waited out before the real attempts.
  (b) CanvasKit field Y positions shift ~30-70px between runs (font-load
  timing + the error box pushing the form down when present), so fixed
  coordinates are unreliable; field-finding must scan. (c) The engine
  keeps the STALE text-editing input in the DOM when focus moves fields —
  always select inputs by type/active state, never first-match.
  (d) Never click y>=630 on the login screen (language pills switch the
  locale) or near the LOGIN button while scanning (an empty submit shows
  the error box and burns a rate-limit attempt).

### 11.5 Test account (local backend only — record is in this log ONLY, never in chat/reports)

- fluttertest@pixelgo.local, id 4, re-registered after the 2026-11-11
  19:43 IST VM wipe (DB re-import had wiped it again). Password:
  FtHRZUq8xV!7xQ
- Login verified via curl: `POST /api/user/login` with
  `{"username": "fluttertest@pixelgo.local", "password": <above>}` ->
  login_success, fresh Sanctum token (50-51 chars). Old passwords
  (Test@1234, 2HvlhRfc3xqQw3!, lKIchfNCvtDZ9Qz@) are stale.
- Also verified via curl with the app's exact payload shape
  (`{"username": ..., "password": ...}`): login_success, well-formed JSON.
  The UI-login TypeError (§11.4) is therefore client-side, not backend.

### 11.6 Git

- Commit on beta (this session, subject "390px visual proof: fix
  LogService web wedge, add 7 verified customer-app screenshots"): the
  LogService web fix
  (`mobile-apps/shared_core/lib/core/services/log_service.dart`) +
  FLUTTER-WORK-LOG.md §11 + the 7 e2e-shots PNGs + report.json. NOT
  pushed (parent decides push timing), no version bump, no release.
- Workdir tools NOT committed (gitignored `*.py`): shots.py,
  authed-shot.py, probe1/2/3.py, e2e-check.py, diag3.py, font-probe.py,
  login-*.py, authed-shot.json, probe reports; `e2e-fonts/` woff2 cache
  also not committed.
- No Group 2 files touched. No other code changed.

## 12. Fifth session — Phase 1 UI fix: design consistency + real listings + logged-in profile (2026-11-11 ~22:00 IST, new agent)

User verdict on the §11 shots: third-class UI — font sizes inconsistent,
button thickness/width inconsistent, bad button and text placement,
elements misaligned. This session fixed the design system, fixed web
login, fixed the city picker, and re-shot all 7 screens with real
listings and a logged-in profile. All 7 PNGs viewed by the agent.

### 12.1 One typography scale + one button spec (the fix for the complaint)

New `MistralType` in
`mobile-apps/shared_core/lib/core/theme/app_mistral_theme.dart` — the
ONLY sizes/weights used anywhere in the 7 screens (verified by grep:
zero ad-hoc `fontSize`, zero off-brand `Colors.grey/blue/red` left in
them):
- display 28/600 ls -0.7 (auth hero titles) · screen 20/600 ls -0.5
  (AppBar + in-page titles) · section 18/600 ls -0.45 (section heads)
- card 15/700 (vendor/outlet/trip names) · body 14/400 ink2 · bodyStrong
  14/600 ink · caption 12/400 muted · chip 11/500 ink2 · action 12/700
  orange (coloured inline actions)
- Button spec (theme, elevated + outlined): 48 tall, radius 6, label
  15/600 ls 0.5, horizontal padding 16; every primary CTA full-width.
  Chip theme label 13 → 12/600. Spacing grid 4pt (gaps 8/12/16/24,
  tight 4; page padding 20, card padding 12, section gaps 24/16).
- Screens refactored to it (8 files): login, register, forgot-password,
  home_feed, guest_search, demo_request, guest_profile + theme.
  Register "First na…" truncation fixed by dropping the first-name
  prefixIcon. Profile off-brand blue avatar → steel950, name 24 bold →
  display 28/600, menu titles → bodyStrong, destructive red →
  MistralColors.red. Auth padding 24 → 20 everywhere.
- `flutter analyze`: 0 errors, 0 warnings (42 pre-existing info only).

### 12.2 Web login TypeError — FIXED (child agent, folded in here)

Root cause (reproduced, not guessed): `NotificationService` field
initializer `final FirebaseMessaging _fcm = FirebaseMessaging.instance`
(`mobile-apps/shared_core/lib/core/services/notification_service.dart:14`)
calls `Firebase.app()`; on web Firebase is never initialized (no web
app, no JS SDK), so the JS-interop call throws `NullError is not a
subtype of JavaScriptObject` (minified: `G4` vs `dR`). It fired AFTER
the login POST + token store, when `AuthProvider.login()` constructs
`NotificationService()` for `syncTokenNow()` — so login looked like a
pre-network failure with zero requests. Fix (that file only): `_fcm`
lazy (`late final`) + `kIsWeb` early return in `initialize()` and
`syncTokenNow()`. Verified by the child in a release build: real UI
login → POST 200, token stored, navigated to /verify (fresh account
was unverified then). Proof `e2e-shots/login-verified.png` (child's,
NOT committed — not one of the 7).

### 12.3 City picker crash — list-envelope bug (found while shooting)

The picker opened to `Invalid argument (index): "data"`. Cause:
`ApiClient._processResponse` unwraps the `{status, data}` envelope, so
list payloads arrive as a bare `List` — and `DiscoveryProvider`
indexed `response['data']` on it, which throws on a List. Affected
`public/locations`, `public/cities/search`, `public/vendors` — i.e. NO
city could ever be selected and home/search could NEVER show listings
(the §11 empty states were this bug, not missing data). Fix (caller
layer only, `discovery_provider.dart`): `_asList` helper accepting
both shapes, used at the 3 list call sites. No shared
`_processResponse` change (vendor app + loyalty/order-options guards
untouched). Rebuilt + re-shot: picker lists Mumbai (8 venues),
Lonavala (1), Alibaug (1).

### 12.4 Vendor card overflow — found while shooting

Vendor card height 208 cut the 5 module chips: "Banquets · 2" /
"Bars · 2" spilled outside the card border over "Book by occasion".
Fixed: rail + skeleton height 208 → 248
(`home_feed_screen.dart`, both sites). Re-shot clean.

### 12.5 Test account verification (local backend only)

Router sends an unverified signed-in guest to `/verify` before ANY
`/guest` page, so the logged-in profile shot needed a verified
account. Set via tinker on the LOCAL DB only (no migration, no .env):
`fluttertest@pixelgo.local` (id 4, "Flutter Test") `ev=1, sv=1,
profile_complete=1`. Curl login returns `login_success` with ev/sv 1.
Note: `email_verified_at` is NOT a column on this users table (the
model casts it, the DB has no such column) — ev/sv are the flags.

### 12.6 Shoot method (shoot2.py, gitignored workdir tool)

Replaces shots.py: persistent Playwright contexts (guest + authed) so
city selection and session survive stages; real UI clicks at
visually-grounded coordinates (CanvasKit has no DOM); `document.fonts
.ready` + long waits; double-capture per shot (see below).
- City: Raipur has ZERO vendors (`/api/public/vendors?city=Raipur`
  total 0) — the brief's example city was wrong. Used Mumbai (8
  vendors, 1 vendor "The Grand Indian Hospitality", 10 outlets).
- Login pills tofu: Noto Sans Devanagari/Tamil ARE fetched (served
  from the `e2e-fonts/` cache, no failures) but CanvasKit does not
  repaint static text when a lazy webfont arrives — a single capture
  still shows tofu at t=45s. Fix: throwaway first capture forces a
  BeginFrame, second capture ~8s later has real glyphs (probe: A at
  32s tofu, B at 40s clean). All 7 shots use the double capture.
- UI login (real typing into CanvasKit fields at grounded coords):
  email field (195,391), password (195,460), LOGIN (195,524). Filled
  form verified by screenshot (email visible, 14 password dots);
  submit → logged-in home with bottom nav; profile shows the user.
  Note: `page.url` still printed `/#/login` at +8s while the
  screenshot already showed the logged-in home — the redirect
  committed between the print and the capture; the screenshots are
  the proof, not the printed URL.
- City pick coords: CHOOSE CITY (195,327), Mumbai row (195,261).
  Gotcha: a second run in the same guest profile already had Mumbai
  selected, so (195,327) hit the vendor card and opened vendor
  detail — the stage must run on a FRESH guest profile (rm -rf
  e2e-profile-guest first). Vendor detail itself is out of scope
  (not one of the 7); noted: its tab labels render dark-on-dark
  over the header image.

### 12.7 Screenshots (all viewed, 390px, real UI)

`e2e-shots/` + `report.json` (regenerated by shoot2 method):
- login.png 29,110 B — "Welcome back", clean हिन्दी/தமிழ் pills, no tofu.
- register.png 41,289 B — "First name"/"Last name" fully visible.
- forgot-password.png 16,203 B — step 1, Send code.
- home-discover.png 39,651 B — "Places in Mumbai", Grand Indian card
  (10 outlets, 5 chips inside the card), Book by occasion tiles.
- search.png 67,497 B — "10 places · All places · Mumbai", real
  outlet cards with addresses + module chips.
- demo-request.png 32,449 B — "Get PixelGo for your business".
- profile.png 37,786 B — LOGGED-IN "Flutter Test",
  fluttertest@pixelgo.local, steel950 avatar, Log out. NOT guest.

### 12.8 Git

- Commit on beta (this session): design pass (8 files) + login
  TypeError fix (`notification_service.dart`) + discovery `_asList`
  fix (`discovery_provider.dart`) + card height fix
  (`home_feed_screen.dart`) + FLUTTER-WORK-LOG.md §12 + the 7
  e2e-shots PNGs + report.json. NOT pushed (parent decides push
  timing), no version bump, no release.
- Workdir tools NOT committed (gitignored `*.py`): shoot2.py,
  fontprobe scripts, e2e-fonts/ cache, e2e-profile-*/ browser
  profiles, /tmp/shoot2-*.png, `e2e-shots/login-verified.png`
  (child's proof shot, kept untracked).
- `mobile-apps/shared_core/analysis_options.yaml` shows a 3-line
  analyzer-exclude change in git status — pre-existing, NOT mine,
  left uncommitted. No Group 1/2 payment files touched.

## 13. Sixth session — dead space after header: forgot-password fix + city picker check (2026-11-11 ~23:05 IST, new agent)

User looked at the 7 screenshots and flagged the "pick a city" screen:
content starts far too low, big empty space right after the header.

### 13.1 Root cause — forgot-password: `Center` vertically centered the card

`forgot_password_screen.dart` wrapped the form card in
`body: Center(child: Container(...))`, so the small card sat in the
middle of the 844px viewport with ~35-40% dead space above it.
Fix (same file only): `body: SingleChildScrollView(padding: 20,
child: Center(child: Container(maxWidth: 480, padding: 20, ...)))`
with the inner redundant `SingleChildScrollView` removed. Card now
flows directly under the AppBar at the standard 20px page padding.
No ad-hoc sizes introduced; MistralType + 48-tall button spec
unchanged. `flutter analyze` on the file: no issues; full-app
analyze: 0 errors, 0 warnings (42 pre-existing info lints only).

### 13.2 City picker screen — NO dead space (verified by screenshot)

`location_picker_screen.dart` uses `CustomScrollView` + `SliverAppBar`
with content flowing from the top (8px gap, then Use Current Location
button, search field, city list). No `Center` wrapper on the content
path. New extra shot `e2e-shots/city-picker.png` proves it: header,
button, search, Mumbai (8 venues), Lonavala (1), Alibaug (1) all flow
from the top. The home empty state `_buildPickCity` (padding 20,24)
also flows from the top. Note: the picker still uses ad-hoc sizes
(fontSize 17/13/12, radius 14, 52-tall button) — pre-existing, out of
this fix's scope, flagged for a later design pass if the user wants it.
First picker attempt hit the error state (`Failed to fetch,
uri=https://pixelgo.live/api/public/locations`): the rebuild had used
the default `BASE_DOMAIN=https://pixelgo.live`, which the sandbox
proxy blocks for the browser (curl reaches it fine). Rebuilt with
`--dart-define=BASE_DOMAIN=http://127.0.0.1:8000` per §11 (see
FLUTTER-WORK-LOG.md:388-390) and the list loaded.

### 13.3 Re-shoot (shoot2.py, same method as §12.6)

- `forgot-password.png` 16,080 B, stddev 46.5 — card directly under
  the header, no dead space above; empty area below is just end of
  content on a tall viewport.
- `city-picker.png` 23,476 B, stddev 20.9 — EXTRA shot, not one of
  the 7. Both viewed by the agent.
- guest-statics re-run also refreshed login/register/demo-request
  (byte-identical to §12: no code changed there).

## 13. Sixth session — dead space after header: forgot-password fix + city picker check (2026-11-11 ~23:05 IST, new agent)

User looked at the 7 screenshots and flagged the "pick a city" screen:
content starts far too low, big empty space right after the header.

### 13.1 Root cause — forgot-password: `Center` vertically centered the card

`forgot_password_screen.dart` wrapped the form card in
`body: Center(child: Container(...))`, so the small card sat in the
middle of the 844px viewport with ~35-40% dead space above it.
Fix (same file only): `body: SingleChildScrollView(padding: 20,
child: Center(child: Container(maxWidth: 480, padding: 20, ...)))`
with the inner redundant `SingleChildScrollView` removed. Card now
flows directly under the AppBar at the standard 20px page padding.
No ad-hoc sizes introduced; MistralType + 48-tall button spec
unchanged. `flutter analyze` on the file: no issues; full-app
analyze: 0 errors, 0 warnings (42 pre-existing info lints only).

### 13.2 City picker screen — NO dead space (verified by screenshot)

`location_picker_screen.dart` uses `CustomScrollView` + `SliverAppBar`
with content flowing from the top (8px gap, then Use Current Location
button, search field, city list). No `Center` wrapper on the content
path. New extra shot `e2e-shots/city-picker.png` proves it: header,
button, search, Mumbai (8 venues), Lonavala (1), Alibaug (1) all flow
from the top. The home empty state `_buildPickCity` (padding 20,24)
also flows from the top. Note: the picker still uses ad-hoc sizes
(fontSize 17/13/12, radius 14, 52-tall button) — pre-existing, out of
this fix's scope, flagged for a later design pass if the user wants it.
First picker attempt hit the error state (`Failed to fetch,
uri=https://pixelgo.live/api/public/locations`): the rebuild had used
the default `BASE_DOMAIN=https://pixelgo.live`, which the sandbox
proxy blocks for the browser (curl reaches it fine). Rebuilt with
`--dart-define=BASE_DOMAIN=http://127.0.0.1:8000` per §11 (see
FLUTTER-WORK-LOG.md:388-390) and the list loaded.

### 13.3 Re-shoot (shoot2.py, same method as §12.6)

- `forgot-password.png` 16,080 B, stddev 46.5 — card directly under
  the header, no dead space above; empty area below is just end of
  content on a tall viewport.
- `city-picker.png` 23,476 B, stddev 20.9 — EXTRA shot, not one of
  the 7. Both viewed by the agent.
- guest-statics re-run also refreshed login/register/demo-request
  (byte-identical to §12: no code changed there).

### 13.4 Git

- Commit on beta (this session): forgot-password layout fix (1 file)
  + FLUTTER-WORK-LOG.md §13 + re-shot forgot-password.png +
  city-picker.png + report.json. NOT pushed, no version bump, no
  release. No Group 1/2 payment files touched.

## 14. Seventh session — Phase 1 remaining nits: vendor name truncation, grey photo box, search all-one-vendor (2026-11-12 ~00:30 IST, new agent)

User said yes to fixing the two held nits. All three root causes were
verified against the LIVE local API before any code changed — none
guessed. ub-mode followed: failing test first for the pure grouping
function, smallest edits, analyze + tests + real-UI screenshots as
proof. Worked in `mobile-apps/customer_app` only; no backend change.

### 14.1 Root causes (live API, `http://127.0.0.1:8000`)

- Truncation: the home vendor card is 180 wide and the name used
  `maxLines: 1, ellipsis` — "The Grand Indian Hospitality" (29 chars)
  rendered "The Grand Indian Ho…". Pure layout, not data.
- Grey box: the DB has exactly TWO vendors total
  (`/api/public/vendors` total 2) — "The Grand Indian Hospitality"
  (10 outlets, Mumbai) and "Hans Ojha" (0 outlets) — and BOTH have
  `logo: null`; every outlet has `logo: null` and every module
  `hero_image: null`. There is NO real vendor photo anywhere in the
  DB, so the card always fell through to `_vendorPlaceholder`, a grey
  box with the first letter ("T"). Not a load failure — a data void.
- Search 10 rows, one vendor: the search screen flattens every
  vendor's outlets into one list, and Mumbai has exactly ONE vendor
  with outlets, so all 10 rows were that vendor's outlets — all named
  "The Grand Indian Hospitality Pvt Ltd", differing only by address.
  Not an API bug: the API is correct, the screen showed the wrong
  granularity.

### 14.2 FIX 1 — vendor name wraps in full (home card)

`home_feed_screen.dart` `_buildVendorCard`: name `maxLines: 1` →
`maxLines: 2` (ellipsis only if a name ever exceeds two lines).
"The Grand Indian Hospitality" now renders "The Grand Indian" /
"Hospitality" in full. Rail height 248 → 272 (and the `_HomeSkeleton`
to match) so the extra line plus all 5 module chips stay inside the
card — measured content is ~268px, 272 leaves headroom. No ad-hoc
sizes: card text still MistralType.card.

### 14.3 FIX 2 — real photo instead of the grey letter box (home card)

- Placeholder photo: `assets/images/hotel/cover/68b84dde04e601756909022.png`
  from the platform's own seeded imagery — a clean hotel-room photo
  with NO third-party brand signage (the other hotel covers show
  "fab HOTELS" / "DESTINY HOTELS" signs, so they were rejected).
  Copied to `mobile-apps/customer_app/assets/images/vendor_placeholder.png`
  and declared in `pubspec.yaml` assets. The template's own
  `assets/images/default.png` was also rejected: it IS a grey box with
  an image icon.
- `_vendorPlaceholder(name)` (grey box + first letter) DELETED.
  `_vendorPhoto()` returns the bundled photo; the card uses it when
  `logo` is null AND in the `Image.network` errorBuilder when a logo
  URL fails. When a vendor later uploads a logo, the network image
  shows and the placeholder is never used.

### 14.4 FIX 3 — search shows distinct vendors, not outlets

- Pure function `lib/features/guest/search/vendor_grouping.dart`:
  `groupOutletsByVendor` groups the flattened outlet list by
  `_vendor_slug` (first-seen order, slug-less outlets dropped), each
  group carrying name, city, outlet count, per-module counts.
- TDD: `test/vendor_grouping_test.dart` written FIRST (3 tests: 10
  outlets of 1 vendor → 1 group with module counts 2/2/2/2/2; 2
  vendors stay 2 groups in order; slug-less/empty → empty). Failed
  before the function existed, 3/3 pass after.
- `guest_search_screen.dart` now renders one card per vendor:
  photo thumbnail, full name (`maxLines: 2`), "N outlets · City",
  module chips, chevron. Tap opens vendor detail
  (`/discover/vendor/$slug`) instead of an outlet. Header changed
  from "10 places" to "1 vendor · All places · Mumbai". The search
  query and module filter still flow through `fetchVendors(search:)`
  unchanged.

### 14.5 Verification

- `flutter analyze`: 0 errors, 0 warnings (42 pre-existing info
  lints, same count as §12).
- `flutter test`: 6/6 pass (3 new grouping + 3 Mistral theme).
- HTML renderer note: the brief said shoot with the HTML renderer,
  but this Flutter SDK has NO `--web-renderer` flag (removed
  upstream; `flutter build web -h` lists no renderer option — the
  HTML renderer no longer exists in this SDK). Built with the default
  renderer and shot with the proven shoot2.py method from §12/§13
  (persistent guest profile, real UI city pick, double capture).
  The "CanvasKit wedge" from §11 was the LogService bug, already
  fixed — CanvasKit itself is not wedging.
- Rebuilt with `--dart-define=BASE_DOMAIN=http://127.0.0.1:8000`
  (per §13.2). Fresh guest profile (`rm -rf e2e-profile-guest`,
  §12.6 gotcha). `shoot2.py home-mumbai` (CHOOSE CITY 195,327;
  Mumbai 195,261). Both new shots VIEWED by the agent:
  - `home-discover.png` 67,492 B, stddev 63.9 — real hotel-room photo
    on the card, full name on two lines, all 5 chips inside the card.
  - `search.png` 25,579 B, stddev 20.2 — "1 vendor · All places ·
    Mumbai", one vendor card with photo, full name, "10 outlets ·
    Mumbai", 5 module chips.
- Real UI login verified: the §12 test account
  `fluttertest@pixelgo.local` was GONE from the live DB (a watchdog
  DB restore after a VM wipe rolled the DB back to the dump, which
  predates the account) — so the first login-submit run landed on the
  guest home and the profile shot showed the verify flow. Recreated
  the account the honest way (real `POST /api/register`, then tinker
  on the LIVE DB only: ev=1, sv=1, profile_complete=1, id 4 again,
  same as §12.5). Fresh authed profile + `shoot2.py login-submit`:
  profile shot is the logged-in "Flutter Test" profile
  (fluttertest@pixelgo.local, "Log out" visible), 37,786 B — same as
  §12. (The printed after-login URL still said `/#/login` at +8s;
  §12.6 timing quirk — the screenshots, not the printed URL, are the
  proof.) No auth code was changed in this session.
- `e2e-shots/report.json` updated for the two re-shot routes.

### 14.6 Still open (not in this fix's scope)

- "Book by occasion" tiles on home still truncate the outlet name
  ("The Grand Indian H…") — same truncation pattern, different
  component; needs its own pass (tile is a fixed 2-column grid cell,
  a 2-line name needs a layout rethink there).
- Vendor detail hero still has no photo (`hero_image` is null in the
  API) — the same bundled placeholder could be applied there in a
  later pass.
- One console 404 during the home-mumbai shoot (unidentified
  resource, single line, shots unaffected — the placeholder photo
  visibly loaded in both shots).
- The test account will vanish again on the next DB restore; the
  §12.5/§14.5 register+tinker recipe is the recovery path.

### 14.7 Git

- Commit on beta (this session): home card name wrap + rail/skeleton
  height (`home_feed_screen.dart`), placeholder asset + pubspec,
  vendor grouping function + unit test, search vendor cards
  (`guest_search_screen.dart`), FLUTTER-WORK-LOG.md §14, re-shot
  home-discover.png + search.png + profile.png + report.json. NOT
  pushed (redesign agent owns beta push timing), no version bump, no
  release. No Group 1/2 payment files touched. No backend change.

## 15. Eighth session — Phase 1 final pass: occasion-tile truncation + vendor-detail hero photo (2026-11-12 ~00:47 IST, new agent)

Parent brief: the two items §14.6 left open. Both root causes were
re-verified against the LIVE local API and the §14 screenshots before
any code changed — none guessed. ub-mode followed: smallest edits,
one decision in one place, analyze + existing tests + real-UI
screenshots as proof. Worked in `mobile-apps/customer_app` only; no
backend change, no auth code change.

### 15.1 Root causes (re-verified)

- Occasion tiles: reproduced in `home-discover.png` (§14 shot) — all
  four "Book by occasion" tiles show "The Grand Indian H…". The tile
  is a fixed 2-column grid cell (`childAspectRatio: 2.2`, tile 169px
  wide, text column ~115px after icon + padding) and the outlet name
  used `maxLines: 1, ellipsis`. "The Grand Indian Hospitality Pvt
  Ltd" cannot fit on one 12px line — pure layout, not data. Note the
  occasion label itself also wraps ("Weekend" / "Getaway", 2 lines),
  so the height budget must cover label 2 lines + name 2 lines.
- Vendor-detail hero: live `GET /api/public/vendors/grandindian`
  returns NO cover/banner/image keys at all, `logo: null`, and every
  module `hero_image: null` — same data void as §14.1. The hero
  always fell through to `_coverPlaceholder`, a primary-colour
  gradient container with no photo. Route is `/discover/vendor/:slug`
  (slug `grandindian`).

### 15.2 FIX 1 — occasion-tile name wraps in full (home)

`home_feed_screen.dart` `_buildOccasions`, smallest edit:
- outlet name `maxLines: 1` → `maxLines: 2` (ellipsis only if a
  name ever exceeds two lines, same pattern as §14.2).
- `childAspectRatio: 2.2` → `1.5`. Measured budget at 390px: tile
  169px wide → 112.7px tall, 24px padding → 88.7px content height;
  worst case label 2 lines (2 × 21px bodyStrong) + name 2 lines
  (2 × 16.8px caption) = 75.6px, 13px slack. No ad-hoc sizes: name
  still MistralType.caption, label still MistralType.bodyStrong.
- No unit test added: the tile is a private builder on the screen
  state with a live provider behind it — no honest pure function to
  extract, and ub-mode says do not write a bad test. Proof is
  analyze + existing tests + the viewed screenshot below.

### 15.3 FIX 2 — vendor-detail hero shows the seeded photo

`vendor_detail_screen.dart`: `_coverPlaceholder` (gradient container)
DELETED as a visual; it now returns the same bundled asset as the
home card (§14.3), `assets/images/vendor_placeholder.png`
(`BoxFit.cover`). The `FlexibleSpaceBar` background was restructured
into ONE Stack — photo-or-placeholder underneath, ONE scrim on top —
so the scrim is not duplicated between the cover branch and the
fallback (previously the errorBuilder path could have stacked two
scrims). When a vendor later uploads a cover/banner/image, the
network image shows and the placeholder is never used; the
`errorBuilder` still falls back to the photo on load failure.

### 15.4 Verification

- `flutter analyze`: 0 errors, 0 warnings (42 pre-existing info
  lints, same count as §12/§14).
- `flutter test`: 6/6 pass (3 grouping + 3 Mistral theme).
- Rebuilt with `--dart-define=BASE_DOMAIN=http://127.0.0.1:8000`.
  Fresh guest profile (`rm -rf e2e-profile-guest`, §12.6 gotcha).
  `shoot2.py home-mumbai` (CHOOSE CITY 195,327; Mumbai 195,261)
  + NEW stage `shoot2.py vendor-detail` (direct route
  `/#/discover/vendor/grandindian`, added to the gitignored workdir
  tool — no city selection needed, the detail fetches by slug).
  All three new shots VIEWED by the agent:
  - `home-discover.png` 70,081 B, stddev 64.4 — all 4 occasion
    tiles show "The Grand Indian / Hospitality Pvt Ltd" in full, no
    truncation, no mid-word cut. Vendor card unchanged (photo +
    2-line name + 5 chips).
  - `vendor-detail.png` 120,690 B, stddev 78.7 — NEW shot: hero
    shows the seeded hotel-room photo, title legible over the scrim.
  - `search.png` 25,579 B, stddev 20.2 — re-shot unchanged (still
    "1 vendor · All places · Mumbai").
- Real UI login verified: curl login as `fluttertest@pixelgo.local`
  succeeds (id 4, flags ev=1 sv=1 profile_complete=1 in live DB).
  First `login-submit` run used the STALE authed profile (stored
  token, `_user` never populated on boot, so `/guest/profile`
  redirected to `/verify` — `needsVerification` is true until a
  fresh login populates `_user`; pre-existing app behaviour, not a
  regression). Fresh authed profile (`rm -rf e2e-profile-authed`)
  + `login-submit` (email 195,391; password 195,460; LOGIN 195,524):
  `profile.png` 37,786 B, stddev 47.0 — logged-in "Flutter Test"
  (fluttertest@pixelgo.local, "Log out" visible), same as §12/§14.
  (Printed after-login URL still said `/#/login` at +8s — the §12.6
  timing quirk; the screenshots, not the printed URL, are the
  proof. The after-login shot shows the logged-in bottom nav.)
- `e2e-shots/report.json` updated (home-discover + profile notes,
  vendor-detail route added).
- One console 404 during both shoots (unidentified resource, single
  line, shots unaffected — same as §14.6).

### 15.5 Found during verification, NOT fixed (out of scope)

- Vendor-detail AppBar title reads "Vendor", not the vendor name:
  the screen reads `vendor['name'] ?? vendor['company_name']`, but
  the API payload carries the name as `title` ("The Grand Indian
  Hospitality") — neither `name` nor `company_name` exists. One-line
  fix (`?? vendor['title']`), left for the parent to approve.
- Vendor-detail tab labels (Hotel / Restaurant / Bar / …) still
  render dark-on-dark over the header image — known gap from §12,
  unchanged by this session.

### 15.6 Git

- Commit on beta (this session): occasion-tile name wrap + aspect
  (`home_feed_screen.dart`), vendor-detail hero photo + single-scrim
  restructure (`vendor_detail_screen.dart`), FLUTTER-WORK-LOG.md
  §15, re-shot home-discover.png + search.png + profile.png, NEW
  vendor-detail.png + report.json. NOT pushed (redesign agent owns
  beta push timing), no version bump, no release. Workdir tool
  `shoot2.py` gained a `vendor-detail` stage (gitignored, not
  committed). No Group 1/2 payment files touched. No backend change.

## 16. Ninth session — Phase 1 final pass: vendor-detail title + tab labels (2026-11-12 ~01:00 IST, new agent)

Parent brief: the two §15.5 defects, both seen by the parent in the
screenshots. Root causes re-verified against the LIVE local API and
the §15 screenshots before any code changed — none guessed. ub-mode
followed: TDD for the name fix (failing test first), smallest edits,
analyze + full tests + real-UI screenshots as proof. Worked in
`mobile-apps/customer_app` only; no backend change, no auth code
change.

### 16.1 Root causes (re-verified)

- AppBar title: live `GET /api/public/vendors/grandindian` returns
  `title: "The Grand Indian Hospitality"` and NO `name` or
  `company_name` key at vendor level. The screen read
  `vendor['name'] ?? vendor['company_name'] ?? 'Vendor'`, so it
  always fell through to "Vendor".
- Tab labels: the TabBar in the SliverAppBar bottom slot used
  `labelColor: onSurface` (dark ink) over the header photo — the
  §12 known gap, dark-on-dark, unreadable when expanded.

### 16.2 FIX 1 — vendor name from the `title` field

New pure function `vendorDisplayName` in
`lib/features/guest/discovery/vendor_display_name.dart` (same pattern
as the §14 grouping function + test): `title` first (the API's
canonical field), then `name`, then `company_name`, then `'Vendor'`.
The screen now calls it instead of the inline chain. Test
`test/vendor_display_name_test.dart` (4 cases: title wins, title
beats name, name/company_name fallback, empty map → 'Vendor') was
written FIRST and failed for the expected reason (function missing),
then passed after the fix.

### 16.3 FIX 2 — tab labels readable in BOTH bar states

First attempt (REJECTED by screenshot, kept out of the commit):
switch the label colours off `innerBoxIsScrolled`, the same flag the
title already used. The collapsed-state shot proved the flag NEVER
flips on this screen — title stayed white after 8000px of scroll
(20 wheel events; title-row dark-pixel count 0/2940). So that switch
would have traded the expanded-state bug for a collapsed-state one
(white-on-white). Root cause of the stuck flag not chased: the fix
below does not need it.

Shipped fix: the bar itself is dark in every state.
`SliverAppBar(backgroundColor: MistralColors.steel950)` + title and
tabs ALWAYS white (`labelColor: white`, `unselectedLabelColor:
white70`, `indicatorColor: white`). One colour scheme covers all
three states — expanded (white on photo + bottom scrim), mid-scroll
(white on photo), collapsed (white on steel950). No scroll tracking,
no threshold tuning. Side benefit: the pre-existing collapsed-state
title bug (white-on-light, same stuck flag) is fixed by the same
change. The unused `innerBoxIsScrolled` builder parameter is now
`_` with a comment explaining why it must not be used here.

### 16.4 Verification

- `flutter analyze`: 0 errors, 0 warnings (42 pre-existing info
  lints, same count as §12/§14/§15).
- `flutter test`: 10/10 pass (6 existing + 4 new display-name).
- Rebuilt with `--dart-define=BASE_DOMAIN=http://127.0.0.1:8000`.
  Fresh guest profile (`rm -rf e2e-profile-guest`, §12.6 gotcha).
  `shoot2.py vendor-detail` + a throwaway scroll script
  (`/tmp/check-collapsed.py`, NOT committed) for the collapsed
  state. All shots VIEWED by the agent:
  - `vendor-detail.png` 124,655 B, stddev 77.8 — EXPANDED: title
    "The Grand Indian Hospitality", tabs Overview/Hotel/Restaurant/
    Bar white and legible over the photo/scrim. (Byte-identical to
    the §15 shot: the expanded pixels are unchanged — the new
    backgroundColor sits behind the opaque photo. The collapsed shot
    below proves the new build is live.)
  - `vendor-detail-collapsed2.png` 32,644 B — COLLAPSED (deep
    scroll): dark steel950 bar, white title, white tabs with white
    indicator, all legible. The first-attempt collapsed shot
    (`vendor-detail-collapsed.png`, white-on-white) is kept in
    e2e-shots/ as the rejected-attempt evidence.
- Real UI login verified: curl login as `fluttertest@pixelgo.local`
  succeeds (id 4, ev=1 sv=1 — account survived this time, no
  re-register needed). Fresh authed profile (`rm -rf
  e2e-profile-authed`) + `shoot2.py login-submit` (email 195,391;
  password 195,460; LOGIN 195,524): `profile.png` 37,786 B,
  stddev 47.0 — logged-in "Flutter Test"
  (fluttertest@pixelgo.local, "Log out" visible), same as §12/§14/
  §15. (Printed after-login URL still said `/#/login` at +8s — the
  §12.6 timing quirk; the profile shot is the proof.)
- `e2e-shots/report.json` updated (vendor-detail + profile notes).
- One console 404 during the shoots (unidentified resource, single
  line, shots unaffected — same as §14.6/§15.4).

### 16.5 Still open (not in this fix's scope)

- `innerBoxIsScrolled` never flipping on this screen is unexplained
  (NestedScrollView + TabBarView + ListView body is the standard
  setup; the flag is simply not trusted here any more). If a future
  screen needs a scroll-dependent colour, track the offset with a
  NotificationListener instead of that flag — do not reintroduce it
  on this screen.
- The vendor-detail hero still uses the bundled placeholder photo
  (API has no cover/banner/image) — same data void as §14.1/§15.1.

### 16.6 Git

- Commit on beta (this session): vendor display-name pure function
  + unit test, screen wiring, dark collapsed bar + always-white
  title/tabs (`vendor_detail_screen.dart`), FLUTTER-WORK-LOG.md
  §16, re-shot vendor-detail.png + profile.png, NEW
  vendor-detail-collapsed.png (rejected attempt) +
  vendor-detail-collapsed2.png (shipped state) + report.json. NOT
  pushed (redesign agent owns beta push timing), no version bump,
  no release. No Group 1/2 payment files touched. No backend change.
