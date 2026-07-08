<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Services\ChannelManager\ChannelManagerSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
        return responseSuccess('success', ['Channel manager status'], [
            'provider'        => $provider->name(),
            'is_configured'   => $provider->isConfigured(),
        ]);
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
