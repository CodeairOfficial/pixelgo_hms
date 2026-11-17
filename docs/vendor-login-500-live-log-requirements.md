# Vendor login 500 — live server log requirements

**Status: OPEN — not fixed, not fixable from code alone. Do not report it fixed.**

Live symptom (2026-11-15 22:44 IST, user-tested): owner login as
`ojhahans@gmail.com` returns "Exception: Server Error" — live server 500
on `POST /api/owner/login` (legacy) and the same controller backs
`POST /api/v1/owner/login`.

Acceptance rule (unchanged): the fix is accepted ONLY when (a) the live
server error log / stack trace has been read and the root cause named in
writing, (b) a fix commit lands on `beta` changing the actual login path,
(c) an owner login succeeds against the live server and is verified
end to end.

## What was already ruled out in code (worktree, HEAD 713aaa33c)

Read end to end: `routes/api_owner.php` + `routes/api_owner_v1.php`,
`bootstrap/app.php` middleware, `LoginController.php`,
`AppServiceProvider.php` morph map, `Owner` model, `helpers.php`
(`responseSuccess`/`buildResponse`, `gs`, `getRealIP`, `getIpInfo`,
`osBrowser`), `ClientInfo`, `RateLimitMiddleware`, `ApiVersioning`,
`SecurityHeadersMiddleware`, `MaintenanceMode`.

1. **The `device_fingerprint` / missing-column theory is WRONG.**
   `device_fingerprint` is staff device binding
   (`Api/Staff/OperationsController.php:52-60`); `LoginController` never
   references it, and `saveLoginLog()` is try/catch-wrapped.
2. **Sanctum morph map is already fixed.** `db65edcce` (2026-11-11) added
   the tokenable aliases; `'owner' => Owner::class` is present in
   `AppServiceProvider.php:61-77`. `createToken()` cannot throw the
   `ClassMorphViolationException` from that fix.
3. **Null/empty stored password hash does NOT 500.** Tested on this VM
   (PHP 8.3.6): `password_verify('secret123', null)` and
   `password_verify('secret123', '')` both return `false` with no throw,
   so `Hash::check` returns unauthorized, not a 500.
4. **`saveLoginLog()` cannot 500 the login.** It is try/catch-wrapped in
   `login()`. `getIpInfo()` does an external HTTP call to geoplugin.net
   (can be slow if the live server has no outbound HTTP, but it cannot
   throw out of the wrapped call).
5. **The login route is OUTSIDE the `owner.api` group**, so
   `RequireOwnerApi` (including its old token wipe) cannot cause this
   500. The v1 twin uses the same controller.
6. **Global middleware would break ALL api routes, not just login.**
   `MaintenanceMode` (`gs('maintenance_mode')`), `RateLimitMiddleware`
   (cache), `SecurityHeadersMiddleware` — if any of these threw, every
   `/api/*` call would 500. Check whether other live API routes work;
   if they do, the cause is inside the login path, not middleware.

## What is still NOT eliminated (needs live data)

- **Corrupt JSON in the live owner row.** The login response serialises
  the `Owner` model, which casts `form_data`/`address` to `object` and
  `business_modes` to `array`. Invalid JSON in any of those columns for
  this owner throws during serialisation — AFTER the token is created.
- **Live schema drift on `personal_access_tokens` or `owners`.** A
  missing/extra column the live code does not expect would fail the
  `createToken()` insert.

## Why the log was NOT obtained from this VM (tested 2026-11-17)

- TCP to the Hostinger VPS `147.93.100.120:65002` is OPEN from this VM.
- SSH auth is denied: `Permission denied (publickey,password)`. This
  VM's Ed25519 key is NOT installed on the server (the `hostinger` SSH
  entry exists, `IdentitiesOnly yes`, key `~/.ssh/id_ed25519`).
- Password login was previously proven working, but the password is not
  stored anywhere and agents must not request or store it.
- No live login probe was attempted: without the owner's password a
  probe cannot reproduce the 500, and failed attempts count toward the
  password-path rate limit (3/hour).

## What is needed — one of these, run by the user (or the lead with SSH)

### Option A (preferred): user runs two commands on the VPS

Via Hostinger terminal / SSH as `u707957660`. First find the live Laravel
directory (the one holding `core/` and `storage/logs/laravel.log` — its
exact path on the VPS is not known to the agent):

```bash
cd <live-laravel-dir>
tail -n 500 storage/logs/laravel.log | grep -B 3 -A 30 'API exception'
```

The app already logs every API 5xx with file, line and trace
(`bootstrap/app.php` exception reporter), so the `POST /api/owner/login`
entry for 2026-11-15 ~22:44 IST names the root cause directly. Paste
that entry (or the whole tail) back to the team. Also run:

```sql
-- 1. Owner row JSON health (run in the live DB, u707957660_hms)
SELECT id, email, status, parent_id,
  form_data IS NULL AS form_null, address IS NULL AS addr_null,
  JSON_VALID(COALESCE(form_data, '{}')) AS form_json_ok,
  JSON_VALID(COALESCE(address, '{}')) AS addr_json_ok,
  JSON_VALID(COALESCE(business_modes, '[]')) AS modes_json_ok
FROM owners WHERE email = 'ojhahans@gmail.com';

-- 2. Token table shape
SHOW COLUMNS FROM personal_access_tokens;
SHOW COLUMNS FROM owners LIKE 'device_fingerprint';
```

If `APP_DEBUG` is still on live (it was reported active), a direct
`POST https://pixelgo.live/api/owner/login` with the owner's real
credentials returns the stack trace in the response body itself — the
user can paste that instead of the log file. Agents must not run this
probe (no credentials, rate-limit risk).

### Option B: give this VM key access (one-time, user action)

Add this public key to `~/.ssh/authorized_keys` for `u707957660` on the
VPS (one password login from the user's own machine, or via the
Hostinger file manager):

```
ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAICZ7fQWJa7/+aXplNN+9BQ1khoi+H+4XCvk5WCayQtBu hatch
```

Then the team can SSH in and read the log itself. The private key never
leaves this VM.

### Option C: paste the log excerpt in chat

The user copies the `storage/logs/laravel.log` lines around 2026-11-15
22:44 IST mentioning `api/owner/login` and pastes them in chat.

## Deliberately NOT changed

`LoginController.php` was left untouched: every code-level candidate
was eliminated with proof except the two live-data hypotheses above,
and editing the controller without a root cause would repeat the false
"fixed" claim this report is correcting.
