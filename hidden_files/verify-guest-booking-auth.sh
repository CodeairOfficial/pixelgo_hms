#!/bin/bash
# Baseline + verification for the guest-booking auth flow (PixelGo, beta).
# Usage: bash verify-guest-booking-auth.sh [baseline|verify]
# Tenant host on the :8001 workdir stack. Prints HTTP codes + short bodies.
set -u
BASE="http://g10test.pixelgo.local:8001"
RESOLVE="--resolve g10test.pixelgo.local:8001:127.0.0.1"
JAR="/tmp/guest-auth-verify-cookies.txt"
TOKEN_FILE="/tmp/guest-auth-verify-token.txt"
MODE="${1:-verify}"
rm -f "$JAR" "$TOKEN_FILE"

curl_t() { curl -s --noproxy '*' $RESOLVE "$@"; }

get_token() { # $1 = url -> writes token to TOKEN_FILE, prints http code
  local body code
  body=$(curl_t -c "$JAR" -b "$JAR" -w "\n%{http_code}" "$1")
  code=$(echo "$body" | tail -1)
  echo "$body" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/' > "$TOKEN_FILE"
  echo "$code"
}

echo "== 1. room detail page (anon) =="
code=$(curl_t -c "$JAR" -b "$JAR" -o /tmp/room-detail.html -w "%{http_code}" "$BASE/room/details/63")
echo "GET /room/details/63 -> $code"
grep -oE 'name="_token" value="[^"]+"' /tmp/room-detail.html | head -1 | sed -E 's/.*value="([^"]+)".*/\1/' > "$TOKEN_FILE"
echo "token: $(cut -c1-12 < "$TOKEN_FILE")..."

echo "== 2. anonymous POST /booking/selection (room-detail form) =="
TOKEN=$(cat "$TOKEN_FILE")
code=$(curl_t -b "$JAR" -c "$JAR" -o /tmp/sel-anon.body -w "%{http_code}" -X POST "$BASE/booking/selection" \
  --data-urlencode "_token=$TOKEN" --data-urlencode "booking_type=daily" \
  --data-urlencode "room_type_id=63" --data-urlencode "rooms=1" \
  --data-urlencode "checkin_date=2026-11-20" --data-urlencode "checkout_date=2026-11-22")
echo "POST /booking/selection anon -> $code"
head -c 300 /tmp/sel-anon.body; echo

if [ "$MODE" = "baseline" ]; then exit 0; fi

echo "== 3. follow the login redirect (anon) =="
code=$(curl_t -b "$JAR" -c "$JAR" -o /tmp/login-page.html -w "%{http_code}" "$BASE/guest/login")
echo "GET /guest/login -> $code"
grep -qi "continue your booking" /tmp/login-page.html && echo "login page shows pending-booking notice: YES" || echo "login page shows pending-booking notice: NO"

echo "== 4. register a fresh guest (resumes the pending booking) =="
get_token "$BASE/guest/register" > /tmp/reg-get.code
echo "GET /guest/register -> $(cat /tmp/reg-get.code)"
TOKEN=$(cat "$TOKEN_FILE")
EMAIL="verify-guest-$(date +%s)@test.local"
echo "registering as $EMAIL"
code=$(curl_t -b "$JAR" -c "$JAR" -D /tmp/register.hdr -o /dev/null -w "%{http_code}" -X POST "$BASE/guest/register" \
  --data-urlencode "_token=$TOKEN" --data-urlencode "name=Verify Guest" \
  --data-urlencode "email=$EMAIL" --data-urlencode "phone=9000000015" \
  --data-urlencode "password=TestPass123")
echo "POST /guest/register -> $code (expect 302 to /booking/checkout)"
grep -i "location:" /tmp/register.hdr

echo "== 5. checkout page + data after resumed registration =="
code=$(curl_t -b "$JAR" -c "$JAR" -o /tmp/checkout.html -w "%{http_code}" "$BASE/booking/checkout")
echo "GET /booking/checkout -> $code"
code=$(curl_t -b "$JAR" -c "$JAR" -o /tmp/checkout-data.json -w "%{http_code}" "$BASE/booking/checkout/data")
echo "GET /booking/checkout/data -> $code"
head -c 500 /tmp/checkout-data.json; echo

echo "== 6. logged-in regression: POST /booking/selection again =="
TOKEN=$(curl_t -b "$JAR" -c "$JAR" "$BASE/booking/checkout" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
# checkout page may not carry a token; fall back to the room-detail page
if [ -z "$TOKEN" ]; then
  TOKEN=$(curl_t -b "$JAR" -c "$JAR" "$BASE/room/details/63" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
fi
echo "token: $(echo "$TOKEN" | cut -c1-12)..."
curl_t -b "$JAR" -c "$JAR" -o /tmp/sel-loggedin.body -w "POST /booking/selection logged-in -> %{http_code}\n" -X POST "$BASE/booking/selection" \
  --data-urlencode "_token=$TOKEN" --data-urlencode "booking_type=daily" \
  --data-urlencode "room_type_id=63" --data-urlencode "rooms=1" \
  --data-urlencode "checkin_date=2026-11-20" --data-urlencode "checkout_date=2026-11-22"
echo "(expect 200 JSON success)"; head -c 300 /tmp/sel-loggedin.body; echo

echo "== 7. /guest-preview while logged in =="
code=$(curl_t -b "$JAR" -c "$JAR" -o /dev/null -w "%{http_code}" "$BASE/guest-preview")
echo "GET /guest-preview logged-in -> $code (expect 200)"

echo "== 8. anonymous JSON fetch POST /booking/selection (booking page fetch path) =="
echo "(note: GET /booking itself 404s on tenant hosts, pre-existing catch-all issue; the fetch branch is exercised here with a token from the room-detail page)"
rm -f /tmp/anon2-cookies.txt
TOKEN2=$(curl_t -c /tmp/anon2-cookies.txt -b /tmp/anon2-cookies.txt "$BASE/room/details/63" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
echo "token2: $(echo "$TOKEN2" | cut -c1-12)..."
curl_t -b /tmp/anon2-cookies.txt -H 'Content-Type: application/json' -H "X-CSRF-TOKEN: $TOKEN2" \
  -d '{"booking_type":"daily","room_type_id":63,"rooms":1,"checkin_date":"2026-11-20","checkout_date":"2026-11-22"}' \
  -o /tmp/sel-json.body -w "POST /booking/selection anon JSON -> %{http_code}\n" "$BASE/booking/selection"
echo "(expect 401 JSON with login_url)"; head -c 400 /tmp/sel-json.body; echo

echo "== 9. login-resume path (existing g10 guest) =="
# fresh anon jar: stash a selection, then log in as g10-guest@test.local
rm -f /tmp/anon3-cookies.txt
TOKEN3=$(curl_t -c /tmp/anon3-cookies.txt -b /tmp/anon3-cookies.txt "$BASE/room/details/63" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
curl_t -b /tmp/anon3-cookies.txt -c /tmp/anon3-cookies.txt -o /dev/null -w "anon selection -> %{http_code}\n" -X POST "$BASE/booking/selection" \
  --data-urlencode "_token=$TOKEN3" --data-urlencode "booking_type=daily" \
  --data-urlencode "room_type_id=63" --data-urlencode "rooms=1" \
  --data-urlencode "checkin_date=2026-11-20" --data-urlencode "checkout_date=2026-11-22"
TOKEN3=$(curl_t -b /tmp/anon3-cookies.txt -c /tmp/anon3-cookies.txt "$BASE/guest/login" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
curl_t -b /tmp/anon3-cookies.txt -c /tmp/anon3-cookies.txt -D /tmp/login.hdr -o /dev/null -w "POST /guest/login (g10 guest) -> %{http_code}\n" -X POST "$BASE/guest/login" \
  --data-urlencode "_token=$TOKEN3" --data-urlencode "email=g10-guest@test.local" --data-urlencode "password=G10Guest@123"
grep -i "location:" /tmp/login.hdr
echo "(expect 302 to /booking/checkout)"
curl_t -b /tmp/anon3-cookies.txt -s "$BASE/booking/checkout/data" | head -c 400; echo
