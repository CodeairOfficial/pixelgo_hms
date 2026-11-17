# Channex OTA coverage note — 2026-11-17

Question: does Channex cover MakeMyTrip and Goibibo?

## Finding: yes, in principle — per-property enablement required

Multiple independent sources agree Channex connects MakeMyTrip and Goibibo
(and Booking.com, Agoda, Expedia, Airbnb, Cleartrip, Yatra, Ixigo):

- Santara AI's Channex channel guide for MakeMyTrip/Goibibo
  (docs.santara.ai/channel-guides/makemytrip/): "Ask MakeMyTrip to
  connect Channex, enter your Hotel ID and access token, and map rooms
  per guest count." And: "MakeMyTrip and Goibibo has to allow the
  connection first. Channex is Santara AI's connectivity partner — it is
  the name MakeMyTrip and Goibibo knows us by."
- Vasuttam PMS and Stayvora/LomaRoomz marketing both list MakeMyTrip
  and Goibibo among the OTAs reached through Channex.

## What that means for a PixelGo hotel

1. The hotel needs its **own contract with MakeMyTrip/Goibibo** first,
   with the property already in the extranet. Channex cannot create the
   listing.
2. The hotel asks **MakeMyTrip/Goibibo extranet support** to connect
   Channex as its channel manager. MakeMyTrip/Goibibo then issue a
   **Hotel ID + access token**, which is entered in PixelGo's Channex
   settings (hotel `channex_property_id` + API key).
3. **No other channel manager or iCal link** may be active on the same
   property in MakeMyTrip/Goibibo — two systems updating one calendar
   overwrite each other.
4. Guest messages from MakeMyTrip/Goibibo do **not** come into the PMS;
   they stay in the OTA inbox.

## What is NOT proven

- No live two-way sync has been run from PixelGo: no rate change in
  PixelGo has been observed arriving on MakeMyTrip/Goibibo, and no
  booking from either OTA has been observed arriving in PixelGo.
  `ChannexChannelManager` exists in code (`pushAvailability` /
  `pushRate` / booking pull) with no live proof.
- Channex production pricing (from the channel-manager audit):
  $130/month + $7/hotel/month. Whether that spend is approved is an
  open user decision (roadmap decision 30).

## The $0 stopgap: iCal (implemented, C5)

- iCal export of availability per property/room-type:
  `GET /api/ical/export/{ownerId}/{roomTypeId?}` (public .ics URL).
- iCal import/sync from Booking.com / Airbnb / Agoda / Expedia feeds:
  `IcalFeed` records + `ical:sync` command (every 2 hours).
- Honest limits, stated in code, on the sync screen and in the export
  itself: **availability only** (no rates, no guest data), **2–6 hour
  lag** (OTAs poll on their own schedule), **double-booking possible
  inside the lag window**, and **MakeMyTrip does not support iCal at
  all** — MMT needs Channex. Never run iCal and a channel manager on
  the same property at once.

## Next step to prove it

On Channex staging ($0): connect one test property, enable MakeMyTrip
in the extranet, push one availability change from PixelGo, and confirm
it lands on MakeMyTrip; then make one test booking on MakeMyTrip and
confirm it arrives in PixelGo. Until that run, "Channex covers MMT/
Goibibo" is a documented vendor capability, not a proven PixelGo sync.
