#!/bin/bash
# Follow-up: re-prove the two points the rate limiter blocked in the main run.
# Minimal requests on purpose (auth bucket 5/15min, payment bucket 10/10min).
set -u
BASE="http://g10test.pixelgo.local:8001"
RESOLVE="--resolve g10test.pixelgo.local:8001:127.0.0.1"
JAR="/tmp/guest-auth-verify-cookies.txt"   # run-2 jar: registered guest, resumed booking

curl_t() { curl -s --noproxy '*' $RESOLVE "$@"; }

echo "== A. checkout data for the run-2 registered guest (resume proof) =="
curl_t -b "$JAR" -o /tmp/follow-checkout-data.json -w "GET /booking/checkout/data -> %{http_code}\n" "$BASE/booking/checkout/data"
head -c 500 /tmp/follow-checkout-data.json; echo
curl_t -b "$JAR" -o /dev/null -w "GET /booking/checkout -> %{http_code}\n" "$BASE/booking/checkout"

echo "== B. login-resume with the existing g10 guest (fresh anon jar) =="
rm -f /tmp/anon4-cookies.txt
TOKEN=$(curl_t -c /tmp/anon4-cookies.txt -b /tmp/anon4-cookies.txt "$BASE/room/details/63" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
curl_t -b /tmp/anon4-cookies.txt -c /tmp/anon4-cookies.txt -o /dev/null -w "anon selection -> %{http_code}\n" -X POST "$BASE/booking/selection" \
  --data-urlencode "_token=$TOKEN" --data-urlencode "booking_type=daily" \
  --data-urlencode "room_type_id=63" --data-urlencode "rooms=1" \
  --data-urlencode "checkin_date=2026-11-20" --data-urlencode "checkout_date=2026-11-22"
TOKEN=$(curl_t -b /tmp/anon4-cookies.txt -c /tmp/anon4-cookies.txt "$BASE/guest/login" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
curl_t -b /tmp/anon4-cookies.txt -c /tmp/anon4-cookies.txt -D /tmp/follow-login.hdr -o /dev/null -w "POST /guest/login (g10 guest) -> %{http_code}\n" -X POST "$BASE/guest/login" \
  --data-urlencode "_token=$TOKEN" --data-urlencode "email=g10-guest@test.local" --data-urlencode "password=G10Guest@123"
grep -i "location:" /tmp/follow-login.hdr
echo "(expect 302 to /booking/checkout)"
curl_t -b /tmp/anon4-cookies.txt -o /tmp/follow-login-data.json -w "GET /booking/checkout/data -> %{http_code}\n" "$BASE/booking/checkout/data"
head -c 500 /tmp/follow-login-data.json; echo
