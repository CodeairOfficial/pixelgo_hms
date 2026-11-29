<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Services\ChannelManager\ChannelManagerSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Sprint 8.3 — vendor-facing OTA channel manager endpoints.
 *
 * Mounted under `/api/owner/channel-manager` (see routes/api_owner.php).
 *
 * Status endpoint:
 *   GET  /channel-manager/status                — returns provider name +
 *                                                 isConfigured + last sync
 *
 * Manual sync triggers (typically run by the scheduler, exposed for ops):
 *   POST /channel-manager/push-availability     {hotel_id, from, to}
 *   POST /channel-manager/push-rates            {hotel_id, from, to}
 *   POST /channel-manager/pull-reservations     {hotel_id, since}
 *
 * Authorization: validates `hotel_id` belongs to the authenticated vendor's
 * owner_id before passing to the sync service.
 */
class ChannelManagerController extends Controller
{
    public function __construct(
        protected ChannelManagerSyncService $sync,
    ) {
    }

    public function status()
    {
        $provider = $this->sync->provider();
        $ownerId = getOwnerParentId();
        $lastSync = \App\Models\ChannelSyncLog::where('owner_id', $ownerId)->latest()->first();
        return responseSuccess('success', ['Channel manager status'], [
            'provider'        => $provider->name(),
            'is_configured'   => $provider->isConfigured(),
            'last_sync'       => $lastSync ? [
                'event' => $lastSync->event,
                'status' => $lastSync->status,
                'detail' => $lastSync->detail,
                'at' => $lastSync->created_at,
            ] : null,
            'ical_note'       => 'No channel manager configured: availability is served by the public iCal export (2-6 hour OTA lag). No paid provider is signed up by this app.',
        ]);
    }

    /** Phase 8 (A5): re-run the booking-change sync for one booking. */
    public function syncBooking(Request $request, $bookingId)
    {
        $ownerId = getOwnerParentId();
        $booking = \App\Models\Booking::where('owner_id', $ownerId)->findOrFail($bookingId);
        $result = $this->sync->syncForBooking($booking, 'booking.manual_sync');
        return responseSuccess('success', ['Booking sync complete'], $result);
    }

    public function pushAvailability(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|integer',
            'from'     => 'required|date',
            'to'       => 'required|date|after_or_equal:from',
        ]);
        $this->ensureHotel($request->hotel_id);

        $result = $this->sync->pushAvailability(
            (int) $request->hotel_id,
            Carbon::parse($request->from)->startOfDay(),
            Carbon::parse($request->to)->startOfDay(),
        );
        return responseSuccess('success', ['Push availability complete'], $result);
    }

    public function pushRates(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|integer',
            'from'     => 'required|date',
            'to'       => 'required|date|after_or_equal:from',
        ]);
        $this->ensureHotel($request->hotel_id);

        $result = $this->sync->pushRates(
            (int) $request->hotel_id,
            Carbon::parse($request->from)->startOfDay(),
            Carbon::parse($request->to)->startOfDay(),
        );
        return responseSuccess('success', ['Push rates complete'], $result);
    }

    public function pullReservations(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required|integer',
            'since'    => 'required|date',
        ]);
        $this->ensureHotel($request->hotel_id);

        $result = $this->sync->pullReservations(
            (int) $request->hotel_id,
            Carbon::parse($request->since),
        );
        return responseSuccess('success', ['Pull complete'], $result);
    }

    /**
     * Public Webhook endpoint for Channex booking notifications.
     */
    public function webhook(Request $request)
    {
        Log::info('Channex Webhook received payload', $request->all());

        $payload = $request->all();
        $event   = $payload['event'] ?? '';
        $data    = $payload['data'] ?? [];
        $attrs   = $data['attributes'] ?? [];
        $propertyId = $attrs['property_id'] ?? null;

        if (!$propertyId) {
            return response()->json(['ok' => false, 'error' => 'No property_id in payload'], 400);
        }

        $hotel = \App\Models\Hotel::where('channex_property_id', $propertyId)->first();
        if (!$hotel) {
            return response()->json(['ok' => false, 'error' => 'Property mapping not found'], 404);
        }

        // Handle cancellations
        if ($event === 'booking.cancelled') {
            $externalId = $data['id'] ?? null;
            if ($externalId) {
                $booking = \App\Models\Booking::where('owner_id', $hotel->owner_id)
                    ->where('contact_info', 'LIKE', '%"external_id":"' . $externalId . '"%')
                    ->first();
                if ($booking) {
                    $booking->status = 9; // BOOKING_CANCELED
                    $booking->save();
                    return response()->json(['ok' => true, 'message' => 'Booking cancelled.']);
                }
            }
            return response()->json(['ok' => true, 'message' => 'Cancellation processed (no booking found).']);
        }

        // Normalize details for creation/modification
        $guestName = $attrs['customer']['name'] ?? $attrs['customer']['first_name'] ?? 'OTA Guest';
        if (isset($attrs['customer']['last_name'])) {
            $guestName .= ' ' . $attrs['customer']['last_name'];
        }

        $reservation = [
            'external_id' => $data['id'] ?? null,
            'channel'     => $attrs['ota_name'] ?? 'ota',
            'guest_name'  => $guestName,
            'guest_email' => $attrs['customer']['email'] ?? null,
            'guest_phone' => $attrs['customer']['phone'] ?? null,
            'check_in'    => $attrs['checkin_date'] ?? null,
            'check_out'   => $attrs['checkout_date'] ?? null,
            'total_rooms' => count($attrs['rooms'] ?? [1]),
            'total_amount'=> (float) ($attrs['amount'] ?? 0),
        ];

        $res = $this->sync->importReservation($hotel->id, $reservation);

        if ($res['ok']) {
            return response()->json(['ok' => true, 'message' => 'Booking synchronized successfully']);
        }

        return response()->json(['ok' => false, 'error' => $res['error'] ?? 'Import failed'], 500);
    }

    /**
     * Tight ownership check — the route is in the owner-auth group so
     * `auth()->user()` is already the vendor; we just verify the hotel
     * belongs to them (or to their parent vendor for child-staff users).
     */
    protected function ensureHotel(int $hotelId): void
    {
        $ownerId = (int) (getOwnerParentId() ?? auth()->user()->id);
        $exists = \App\Models\Hotel::where('owner_id', $ownerId)
            ->where('id', $hotelId)
            ->exists();
        if (!$exists) {
            abort(response()->json([
                'remark'  => 'forbidden',
                'status'  => 'error',
                'message' => ['error' => ['Hotel not found or not owned by you.']],
            ], 403));
        }
    }
}
