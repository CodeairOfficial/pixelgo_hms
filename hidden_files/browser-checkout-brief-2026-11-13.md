# Browser checkout brief — fresh captured TEST payment (pay → cancel → refund E2E)
Date: 2026-11-13 ~01:00 IST. Workdir ~/workspace/pixelgo-hms-flutter/, branch beta.
Prepared for the parent to dispatch as a live-browser task. TEST merchant ONLY.
Never use live keys. Never touch the live server. Never use a real card. No real money moves.

## 0. PREREQUISITE — parent must complete BEFORE dispatching (blocking)
The vendor-site checkout requires the tenant host `g10test.pixelgo.local` on the
:8001 workdir stack. `DomainMapping` resolves the tenant ONLY when the request
Host ends with `.pixelgo.local` (APP_URL host). The main-domain booking flow
404s by design (no tenant), so a plain tunnel host will NOT work.
- Current public tunnel (bore.pub:32651) forwards to :8000 (OLD stack) only.
- The browser must reach the :8001 stack with Host `g10test.pixelgo.local`.
- Parent: expose :8001 so that Host is preserved, then fill in PUBLIC_BASE below
  and record the exact URL used. Do NOT dispatch until this is done.

```
VM-LOCAL BASE (verified 200): http://g10test.pixelgo.local:8001
PUBLIC_BASE (parent to fill in): ________________________________________
```

## 1. Context — the two Rs 2 orders (DO NOT pay these)
The gate re-run (00:56 IST Nov 13) created two unpaid Rs 2 TEST orders directly
via the Razorpay API to prove order creation works. They have NO app booking
attached, so they CANNOT be used for the pay → cancel → refund E2E.
Verified live at Razorpay just now (TEST keys, read-only fetch):
- order_TzNVXBgmjjEKHr — amount 200 paise (Rs 2), status created, amount_paid 0,
  receipt gate13_1794511442
- order_TzNVjv35VXpmI6 — amount 200 paise (Rs 2), status created, amount_paid 0,
  receipt gate13_1794511451
The browser pays the NEW order the app creates at checkout (step 5). Leave the
two Rs 2 orders alone (unpaid, no money moved, no cleanup needed).

## 2. Stack + fixtures (verified 01:00 IST Nov 13)
- :8001 up, `/` returns 200. RAZORPAY_KEY prefix rzp_test_ (TEST keys only;
  key id rzp_test_Tz62S6wrPAfmpw). APP_URL=http://pixelgo.local:8001.
- Fixtures present in the :8001 DB: guest 1, owner 1, hotel 1, room type 1,
  vendor site 1, pending bookings 0 (clean slate).
  - Hotel: 'G10 Test Hotel' (id 61, owner_id 36), vendor site subdomain `g10test`
  - Room type: 'G10 Deluxe' (id 63), Rs 1000/night, cancellation_fee = 0
  - Dates for this run: check-in 2026-11-13, check-out 2026-11-15 (2 nights),
    1 room. Expected total: 1000 x 2 = Rs 2000 + 18% GST = **Rs 2360**
    (verify the exact total on the checkout page; do not assume).
  - Expected refund on cancel: full paid amount (fee is 0) — record the exact
    refund amount returned; do not assume.

## 3. Accounts (TEST fixtures only)
- Guest: g10-guest@test.local / G10Guest@123
- Owner: g10-owner@test.local / G10Owner@123
- Auth bucket: 5 logins / 15 min / shared IP across ALL login paths. Log in ONCE
  per account. If a login fails, STOP and report — do NOT retry-burn the bucket.

## 4. Razorpay TEST card (TEST mode only — never a real card)
- Card: 4111 1111 1111 1111, expiry 12/30, CVV 123, name: Gate Test
- Contact: 9000000015, email: gate-test@example.local (use prefilled values if shown)
- 3D Secure OTP if asked (Razorpay TEST): 123456

## 5. Steps — PAY (guest, vendor site)
1. Open {PUBLIC_BASE}/guest/login, log in as the guest above.
2. On the vendor site, open Rooms, choose 'G10 Deluxe', check-in 2026-11-13,
   check-out 2026-11-15, 1 room, submit the selection.
   (Under the hood: POST /booking/selection → pending booking, status 0.)
3. Open the checkout page {PUBLIC_BASE}/booking/checkout. It shows "Choose online
   Razorpay checkout or offline Pay at Hotel cash payment."
4. Click **LAUNCH RAZORPAY**. (Under the hood: POST /booking/payment/public/initiate
   {booking_id, gateway: razorpay, currency: INR} → confirm → Razorpay checkout.js
   opens with the real TEST key and a NEW order_id.)
5. In the Razorpay modal, pay with the TEST card above. Complete 3DS with 123456
   if asked. Do NOT close the modal early.
6. On success the page verifies server-side (POST /booking/payment/public/verify)
   and redirects to booking/summary?ref=<booking_number> showing "Booking Confirmed"
   with the REAL booking number (never a BK-TAJ-style fallback).
7. RECORD: booking number, booking id, Razorpay payment id (pay_...), Razorpay
   order id (order_... — must be a NEW order, NOT one of the two Rs 2 orders),
   amount charged, screenshot of the confirmation page.
8. Verify in the app: {PUBLIC_BASE}/guest/bookings shows the booking ACTIVE;
   {PUBLIC_BASE}/guest/booking/{id} detail loads with no 500.

## 6. Steps — CANCEL + REFUND (owner, admin panel)
The web guest UI has no cancel button; guest cancel exists only in the mobile API.
The cancel step is OWNER-side (this is the G3 double-refund scenario: owner-cancel).
1. Log in as the owner at {PUBLIC_BASE}/admin (g10-owner@test.local / G10Owner@123).
2. Open Bookings, find the booking from step 5, open its Cancel page, submit the
   FULL cancel (POST owner/cancel-full/{id}).
   (Under the hood: CancelBookingController::cancelFullBooking refunds through
   Razorpay FIRST via RazorpayVerifyService::refundBookingDeposit, then cancels.
   A failed refund must leave the booking active — if the cancel fails, STOP and
   report the exact error; do NOT retry blindly.)
3. RECORD: refund id (rfnd_...), refund amount, screenshot of the cancel confirmation.
4. Verify in the app: the booking shows CANCELED; /guest/bookings reflects it.
5. OPTIONAL G3 re-proof: attempt the same cancel a second time. Expected: NO
   second refund is created (exactly 1 refund at Razorpay) and the retry reports
   the already-existing refund / a graceful error. Record exactly what happens.
   If a second refund IS created, that is a FAIL — report it immediately.

## 7. Verification the parent does after (not the browser)
- DB: booking status CANCELED; deposit PAYMENT_REFUNDED; exactly 1
  BOOKING_PAYMENT_RETURNED log row; exactly 1 refund for the payment at Razorpay.
- Razorpay (TEST keys, read-only): payment status refunded; refund list shows
  exactly 1 rfnd_... for the full amount.

## 8. What NOT to do
- Never use live keys, never touch the live server, never use a real card.
- Never pay order_TzNVXBgmjjEKHr or order_TzNVjv35VXpmI6 (no booking attached).
- Never create a second booking if the first succeeds. Never delete the test
  booking afterwards — it stays in the DB as the E2E artifact.
- Never exceed the auth bucket (5 logins / 15 min). Never invent ids or amounts —
  record exactly what the pages and Razorpay return.

## 9. Success criteria + evidence to return
- Booking confirmed in the app with a real booking number; payment captured at
  Razorpay TEST (pay_... + new order_... + Rs amount).
- Booking canceled; exactly 1 refund (rfnd_...) for the full amount; deposit
  PAYMENT_REFUNDED.
- Evidence: booking number, booking id, payment id, order id, refund id, amounts,
  screenshots of (a) confirmation/summary page, (b) cancel confirmation.
