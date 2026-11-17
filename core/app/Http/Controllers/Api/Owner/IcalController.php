<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\IcalFeed;
use App\Services\IcalService;
use Illuminate\Http\Request;

/**
 * C5 — iCal stopgap endpoints + public availability export.
 * Availability only; 2-6 hour lag and double-booking risk are stated on
 * every response. See docs/channex-ota-coverage-note-2026-11-17.md.
 */
class IcalController extends Controller
{
    public function index(Request $request)
    {
        $owner = auth('sanctum')->user();
        $feeds = IcalFeed::where('owner_id', $owner->id)->orderByDesc('id')->paginate(getPaginate());

        return responseSuccess('ical_feeds', ['iCal feeds fetched'], [
            'feeds' => $feeds,
            'lag_notice' => 'iCal is availability only. OTAs poll feeds every 2-6 hours; a room can double-book inside that window. MakeMyTrip does not support iCal — it needs Channex.',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'source' => 'required|string|in:booking_com,airbnb,agoda,expedia,other',
            'feed_url' => 'required|url|max:1000',
            'room_type_id' => 'nullable|integer|exists:room_types,id',
            'direction' => 'nullable|string|in:import,export',
        ]);

        $owner = auth('sanctum')->user();
        $feed = IcalFeed::create([
            'owner_id' => $owner->id,
            'hotel_id' => $request->header('X-Property-Id') ?: null,
            'room_type_id' => $request->room_type_id,
            'source' => $request->source,
            'feed_url' => $request->feed_url,
            'direction' => $request->direction ?? 'import',
        ]);

        return responseSuccess('ical_feed_created', ['iCal feed added'], ['feed' => $feed]);
    }

    public function sync($id)
    {
        $owner = auth('sanctum')->user();
        $feed = IcalFeed::where('owner_id', $owner->id)->findOrFail($id);
        $result = IcalService::syncFeed($feed);

        return responseSuccess('ical_synced', [$result['message']], ['result' => $result]);
    }

    public function destroy($id)
    {
        $owner = auth('sanctum')->user();
        IcalFeed::where('owner_id', $owner->id)->findOrFail($id)->delete();

        return responseSuccess('success', ['iCal feed removed']);
    }

    /** Public .ics export — the URL a hotel pastes into an OTA extranet. */
    public function export($ownerId, $roomTypeId = null)
    {
        $ics = IcalService::exportIcs((int) $ownerId, $roomTypeId ? (int) $roomTypeId : null);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="pixelgo-availability-' . (int) $ownerId . '.ics"',
        ]);
    }
}
