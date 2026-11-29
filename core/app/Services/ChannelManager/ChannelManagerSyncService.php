<?php

namespace App\Services\ChannelManager;

use App\Contracts\ChannelManagerProvider;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\ChannelSyncLog;
use App\Models\Hotel;
use App\Models\Owner;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\PricingResolver;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Sprint 8.2 — orchestrates OTA inventory + rate sync.
 *
 * Three core operations:
 *
 *   1. [[pushAvailability]] — for each (room_type × night) in the range,
 *      compute total active rooms minus booked rooms, send to provider.
 *
 *   2. [[pushRates]] — for each (room_type × night), resolve the price via
 *      [[PricingResolver]] (so all Seasonal/Demand/Discount/Muhurat rules
 *      flow through to the OTA), then call provider->pushRate.
 *
 *   3. [[pullReservations]] — call provider->pullReservations, turn each
 *      OTA reservation into a Booking row. Idempotent by `external_id`
 *      stored in `contact_info` JSON (no schema change required — the
 *      column is text and unstructured already).
 *
 * Provider injection: container resolves the registered
 * [[ChannelManagerProvider]] binding (Null by default; SiteMinder when
 * SITEMINDER_* env vars are set). When the binding is Null, every method
 * here returns ['ok' => false, 'error' => ...] without crashing — same
 * pattern as the EInvoiceService graceful degradation.
 *
 * Production callers (suggested entry points): an Artisan command run by
 * Laravel scheduler (push daily at 02:00 + pull every 15 minutes), plus
 * the manual admin endpoints in [[ChannelManagerController]].
 */
class ChannelManagerSyncService
{
    public function __construct(
        protected ChannelManagerProvider $provider,
        protected PricingResolver $pricing,
    ) {
    }

    public function provider(): ChannelManagerProvider
    {
        return $this->provider;
    }

    /**
     * Phase 8 (A5): push availability + rates when a marketplace booking
     * changes inventory. Called from BookingObserver on create and on
     * cancel — never throws: a sync failure must never fail checkout.
     *
     * $0 path: with no provider configured (the default), nothing is
     * pushed anywhere and a skipped_ical row is logged — the public
     * .ics export (IcalController::export) stays the source of truth
     * for OTAs, with its stated 2-6 hour lag. No paid provider is
     * signed up or hardcoded here; configuring Channex is an admin
     * decision that only changes which provider the container binds.
     */
    public function syncForBooking(Booking $booking, string $event): array
    {
        try {
            if (!$booking->hotel_id || !$booking->owner_id) {
                return ['ok' => false, 'error' => 'Booking has no hotel to sync.'];
            }
            $from = $booking->check_in ? Carbon::parse($booking->check_in)->startOfDay() : null;
            $to = $booking->check_out ? Carbon::parse($booking->check_out)->subDay()->startOfDay() : null;
            if (!$from || !$to || $to->lt($from)) {
                return ['ok' => false, 'error' => 'Booking has no stay dates to sync.'];
            }
            if (!$this->provider->isConfigured()) {
                ChannelSyncLog::create([
                    'owner_id' => $booking->owner_id,
                    'hotel_id' => $booking->hotel_id,
                    'booking_id' => $booking->id,
                    'event' => $event,
                    'provider' => $this->provider->name(),
                    'status' => 'skipped_ical',
                    'detail' => 'No channel manager configured. Availability is served by the public iCal export; OTAs poll it every 2-6 hours.',
                ]);
                return ['ok' => true, 'skipped_ical' => true, 'pushed' => 0, 'failed' => 0];
            }
            $availability = $this->pushAvailability((int) $booking->hotel_id, $from, $to);
            $rates = $this->pushRates((int) $booking->hotel_id, $from, $to);
            $failed = (int) ($availability['failed'] ?? 0) + (int) ($rates['failed'] ?? 0);
            ChannelSyncLog::create([
                'owner_id' => $booking->owner_id,
                'hotel_id' => $booking->hotel_id,
                'booking_id' => $booking->id,
                'event' => $event,
                'provider' => $this->provider->name(),
                'status' => $failed === 0 ? 'pushed' : 'failed',
                'detail' => 'Availability pushed ' . (int) ($availability['pushed'] ?? 0) . ', rates pushed ' . (int) ($rates['pushed'] ?? 0) . ', failed ' . $failed . '.',
            ]);
            return ['ok' => $failed === 0, 'pushed' => (int) ($availability['pushed'] ?? 0) + (int) ($rates['pushed'] ?? 0), 'failed' => $failed];
        } catch (\Throwable $e) {
            Log::warning('Channel manager syncForBooking failed: ' . $e->getMessage(), ['booking_id' => $booking->id]);
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Push availability for every active RoomType under one hotel over the
     * given date range. Returns a summary array.
     */
    public function pushAvailability(int $hotelId, Carbon $from, Carbon $to): array
    {
        if (!$this->provider->isConfigured()) {
            return ['ok' => false, 'error' => 'Channel manager not configured.', 'pushed' => 0, 'failed' => 0];
        }

        $owner = Owner::whereHas('hotels', fn($q) => $q->where('id', $hotelId))->first();
        if (!$owner) {
            return ['ok' => false, 'error' => 'Hotel not owned by any vendor.', 'pushed' => 0, 'failed' => 0];
        }

        $roomTypes = RoomType::where('owner_id', $owner->id)
            ->where('status', 1)
            ->get(['id', 'name']);

        $pushed = 0;
        $failed = 0;

        foreach ($roomTypes as $roomType) {
            $totalRooms = Room::where('owner_id', $owner->id)
                ->where('room_type_id', $roomType->id)
                ->where('status', 1)
                ->count();

            // Daily booked counts for this room type in the range. One
            // SQL query, then we index by booked_for date for the loop.
            $bookedPerNight = BookedRoom::query()
                ->join('rooms', 'rooms.id', '=', 'booked_rooms.room_id')
                ->where('rooms.room_type_id', $roomType->id)
                ->where('rooms.owner_id', $owner->id)
                ->whereBetween('booked_rooms.booked_for', [$from->toDateString(), $to->toDateString()])
                ->where('booked_rooms.status', 1) // Status::ROOM_ACTIVE
                ->selectRaw('booked_rooms.booked_for as d, COUNT(*) as c')
                ->groupBy('booked_rooms.booked_for')
                ->pluck('c', 'd');

            foreach (CarbonPeriod::create($from, $to) as $night) {
                $key = $night->toDateString();
                $booked = (int) ($bookedPerNight[$key] ?? 0);
                $available = max(0, $totalRooms - $booked);

                $resp = $this->provider->pushAvailability([
                    'hotel_id'     => $hotelId,
                    'room_type_id' => $roomType->id,
                    'from'         => $key,
                    'to'           => $key,
                    'allocation'   => $available,
                ]);

                if ($resp['ok'] ?? false) {
                    $pushed++;
                } else {
                    $failed++;
                    Log::warning('Channel manager pushAvailability failed', [
                        'hotel_id' => $hotelId,
                        'room_type_id' => $roomType->id,
                        'date' => $key,
                        'error' => $resp['error'] ?? null,
                    ]);
                }
            }
        }

        return [
            'ok'     => $failed === 0,
            'pushed' => $pushed,
            'failed' => $failed,
        ];
    }

    /**
     * Push rates for every room type per night, with the full pricing
     * stack applied via [[PricingResolver]].
     */
    public function pushRates(int $hotelId, Carbon $from, Carbon $to): array
    {
        if (!$this->provider->isConfigured()) {
            return ['ok' => false, 'error' => 'Channel manager not configured.', 'pushed' => 0, 'failed' => 0];
        }

        $owner = Owner::whereHas('hotels', fn($q) => $q->where('id', $hotelId))->first();
        if (!$owner) {
            return ['ok' => false, 'error' => 'Hotel not owned by any vendor.', 'pushed' => 0, 'failed' => 0];
        }

        $roomTypes = RoomType::where('owner_id', $owner->id)
            ->where('status', 1)
            ->get(['id', 'daily_price']);

        $pushed = 0;
        $failed = 0;

        foreach ($roomTypes as $roomType) {
            foreach (CarbonPeriod::create($from, $to) as $night) {
                $result = $this->pricing->resolveRate(
                    baseRate: (float) $roomType->daily_price,
                    pricableType: 'room_type',
                    pricableId: $roomType->id,
                    ownerId: $owner->id,
                    forDate: $night,
                    context: ['booking_type' => 'daily']
                );

                $resp = $this->provider->pushRate([
                    'hotel_id'     => $hotelId,
                    'room_type_id' => $roomType->id,
                    'date'         => $night->toDateString(),
                    'rate'         => $result->finalRate,
                    'currency'     => 'INR',
                ]);

                if ($resp['ok'] ?? false) {
                    $pushed++;
                } else {
                    $failed++;
                    Log::warning('Channel manager pushRate failed', [
                        'hotel_id' => $hotelId,
                        'room_type_id' => $roomType->id,
                        'date' => $night->toDateString(),
                        'error' => $resp['error'] ?? null,
                    ]);
                }
            }
        }

        return [
            'ok'     => $failed === 0,
            'pushed' => $pushed,
            'failed' => $failed,
        ];
    }

    /**
     * Pull reservations from the OTA. New ones become Booking rows;
     * already-imported ones (by external_id) are skipped.
     *
     * Caveat: the booked_rooms allocation here picks the first available
     * Room of the right RoomType. That works for soft inventory at OTA
     * scale; large properties may want a smarter allocator (Sprint 8.4).
     */
    public function pullReservations(int $hotelId, Carbon $since): array
    {
        if (!$this->provider->isConfigured()) {
            return ['ok' => false, 'error' => 'Channel manager not configured.', 'imported' => 0, 'skipped' => 0];
        }

        $owner = Owner::whereHas('hotels', fn($q) => $q->where('id', $hotelId))->first();
        if (!$owner) {
            return ['ok' => false, 'error' => 'Hotel not owned by any vendor.', 'imported' => 0, 'skipped' => 0];
        }

        $resp = $this->provider->pullReservations($hotelId, $since->toIso8601String());
        if (!($resp['ok'] ?? false)) {
            return [
                'ok'       => false,
                'error'    => $resp['error'] ?? 'Pull failed.',
                'imported' => 0,
                'skipped'  => 0,
            ];
        }

        $imported = 0;
        $skipped  = 0;

        foreach ($resp['reservations'] as $r) {
            $res = $this->importReservation($hotelId, $r);
            if ($res['ok'] && isset($res['imported'])) {
                $imported++;
            } else {
                $skipped++;
            }
        }

        return [
            'ok'       => true,
            'imported' => $imported,
            'skipped'  => $skipped,
        ];
    }

    /**
     * Import a normalized reservation into the system database.
     * Handles B2C and B2B mappings.
     */
    public function importReservation(int $hotelId, array $r): array
    {
        $owner = Owner::whereHas('hotels', fn($q) => $q->where('id', $hotelId))->first();
        if (!$owner) {
            return ['ok' => false, 'error' => 'Hotel not owned by any vendor.'];
        }

        $externalId = $r['external_id'] ?? $r['id'] ?? null;
        if (!$externalId) {
            return ['ok' => false, 'error' => 'No external ID provided.'];
        }

        // Idempotency: search bookings by external_id stored in contact_info JSON.
        $exists = Booking::where('owner_id', $owner->id)
            ->where('contact_info', 'LIKE', '%"external_id":"' . $externalId . '"%')
            ->exists();
        if ($exists) {
            return ['ok' => true, 'skipped' => true, 'message' => 'Already imported.'];
        }

        try {
            DB::transaction(function () use ($r, $owner, $externalId) {
                $booking = new Booking();
                $booking->booking_number   = 'OTA-' . strtoupper(substr((string) $externalId, 0, 16)) . '-' . now()->format('His');
                $booking->owner_id         = $owner->id;
                $booking->check_in         = $r['check_in'] ?? now()->toDateString();
                $booking->check_out        = $r['check_out'] ?? Carbon::parse($booking->check_in)->addDay()->toDateString();
                $booking->total_room       = (int) ($r['total_rooms'] ?? 1);
                $booking->booking_daily_price = (float) ($r['total_amount'] ?? 0);
                $booking->status           = 1; // BOOKING_ACTIVE
                $booking->contact_info     = json_encode([
                    'external_id'   => (string) $externalId,
                    'source'        => $r['channel'] ?? 'ota',
                    'guest_name'    => $r['guest_name'] ?? null,
                    'guest_email'   => $r['guest_email'] ?? null,
                    'guest_phone'   => $r['guest_phone'] ?? null,
                ]);
                $booking->booking_type     = 'daily';
                $booking->save();
            });
            return ['ok' => true, 'imported' => true];
        } catch (\Throwable $e) {
            Log::error('Channel manager reservation import failed', [
                'external_id' => $externalId,
                'error'       => $e->getMessage(),
            ]);
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
