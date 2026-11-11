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
1. Backend: morph-map fix (F-1).
2. shared_core: ApiClient public endpoints + friendly errors (F-2, F-5); Mistral theme.
3. customer_app: verification flow (F-3); auth screens Mistral redesign.
4. customer_app: home/discovery rebuild per §3.2 + search screen real data.
5. Backend + app: POST /api/demo-request + in-app demo-request entry.
6. Firebase: customer_app applicationId alignment (F-4); web/iOS documented block.
7. vendor_app: Mistral shell theme + owner login verification; staff auth assessment.
8. Tests/builds/Playwright 390px verification.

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
