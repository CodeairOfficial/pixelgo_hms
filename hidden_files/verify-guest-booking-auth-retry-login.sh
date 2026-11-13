#!/bin/bash
# Retry ONLY the login-resume proof (step B). Two auth-bucket requests total.
set -u
BASE="http://g10test.pixelgo.local:8001"
RESOLVE="--resolve g10test.pixelgo.local:8001:127.0.0.1"
curl_t() { curl -s --noproxy '*' $RESOLVE "$@"; }

rm -f /tmp/anon5-cookies.txt
TOKEN=$(curl_t -c /tmp/anon5-cookies.txt -b /tmp/anon5-cookies.txt "$BASE/room/details/63" | grep -oE 'name="_token" value="[^"]+"' | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
echo "room token: $(echo "$TOKEN" | cut -c1-12)..."
curl_t -b /tmp/anon5-cookies.txt -c /tmp/anon5-cookies.txt -o /dev/null -w "anon selection POST -> %{http_code}\n" -X POST "$BASE/booking/selection" \
  --data-urlencode "_token=$TOKEN" --data-urlencode "booking_type=daily" \
  --data-urlencode "room_type_id=63" --data-urlencode "rooms=1" \
  --data-urlencode "checkin_date=2026-11-20" --data-urlencode "checkout_date=2026-11-22"
curl_t -b /tmp/anon5-cookies.txt -c /tmp/anon5-cookies.txt -o /tmp/retry-login-page.html -w "GET /guest/login -> %{http_code}\n" "$BASE/guest/login"
grep -qi "continue your booking" /tmp/retry-login-page.html && echo "login notice: YES" || echo "login notice: NO"
TOKEN=$(grep -oE 'name="_token" value="[^"]+"' /tmp/retry-login-page.html | head -1 | sed -E 's/.*value="([^"]+)".*/\1/')
echo "login token: $(echo "$TOKEN" | cut -c1-12)..."
curl_t -b /tmp/anon5-cookies.txt -c /tmp/anon5-cookies.txt -D /tmp/retry-login.hdr -o /dev/null -w "POST /guest/login (g10 guest) -> %{http_code}\n" -X POST "$BASE/guest/login" \
  --data-urlencode "_token=$TOKEN" --data-urlencode "email=g10-guest@test.local" --data-urlencode "password=G10Guest@123"
grep -i "location:" /tmp/retry-login.hdr
echo "(expect 302 to /booking/checkout)"
curl_t -b /tmp/anon5-cookies.txt -o /tmp/retry-login-data.json -w "GET /booking/checkout/data -> %{http_code}\n" "$BASE/booking/checkout/data"
head -c 500 /tmp/retry-login-data.json; echo
