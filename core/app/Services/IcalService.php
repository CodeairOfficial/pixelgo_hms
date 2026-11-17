<?php

namespace App\Services;

use App\Constants\Status;
use App\Models\BookedRoom;
use App\Models\IcalFeed;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

/**
 * C5 — the $0 iCal stopgap (availability only).
 *
 * HONEST LIMITS, stated everywhere this is surfaced:
 *  - iCal carries availability only: no rates, no guest names, no
 *    booking details, no cancellations that arrive as anything but a
 *    removed event.
 *  - Feeds refresh on a 2-6 hour lag (OTAs poll iCal on their own
 *    schedule; PixelGo cannot push). A room can still double-book
 *    inside that window — the desk must confirm same-day arrivals.
 *  - MakeMyTrip does NOT support iCal at all (per the channel-manager
 *    audit). MMT/Goibibo need Channex; see the coverage note.
 *  - Never run iCal import and a channel manager on the same property
 *    at once: two systems updating one calendar overwrite each other.
 */
class IcalService
{
    /** Build an .ics feed: one VEVENT per booked night (busy). */
    public static function exportIcs(int $ownerId, ?int $roomTypeId = null, ?int $hotelId = null): string
    {
        $nights = BookedRoom::whereHas('booking', function ($q) use ($ownerId, $hotelId) {
            $q->where('owner_id', $ownerId);
            if ($hotelId) {
                $q->where('hotel_id', $hotelId);
            }
        })
            ->when($roomTypeId, function ($q) use ($roomTypeId) {
                $q->whereHas('room', fn ($r) => $r->where('room_type_id', $roomTypeId));
            })
            ->where('status', '!=', Status::ROOM_CANCELED)
            ->whereDate('booked_for', '>=', now()->toDateString())
            ->orderBy('booked_for')
            ->with('booking:id,booking_number')
            ->get();

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//PixelGo HMS//Availability//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:PixelGo Availability',
            // Availability only; OTAs poll this feed every 2-6 hours.
            'X-PIXELGO-NOTE:Availability only. 2-6 hour sync lag. Double-booking possible inside the lag window.',
        ];
        foreach ($nights as $night) {
            $start = Carbon::parse($night->booked_for)->format('Ymd');
            $end = Carbon::parse($night->booked_for)->addDay()->format('Ymd');
            $uid = 'pixelgo-' . $night->booking_id . '-' . $night->booked_for . '@pixelgo';
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:' . $uid;
            $lines[] = 'DTSTAMP:' . now()->format('Ymd\THis\Z');
            $lines[] = 'DTSTART;VALUE=DATE:' . $start;
            $lines[] = 'DTEND;VALUE=DATE:' . $end;
            $lines[] = 'SUMMARY:Booked — ' . ($night->booking?->booking_number ?? $night->booking_id);
            $lines[] = 'END:VEVENT';
        }
        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines) . "\r\n";
    }

    /** Parse VEVENT date ranges out of raw .ics text. */
    public static function parseBlockedDates(string $ics): array
    {
        $dates = [];
        preg_match_all('/DTSTART(?:;[^:]*)?:(\d{8})(?:T\d{6}Z?)?\s*\nDTEND(?:;[^:]*)?:(\d{8})(?:T\d{6}Z?)?/i', $ics, $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            try {
                $start = Carbon::createFromFormat('Ymd', $m[1]);
                $end = Carbon::createFromFormat('Ymd', $m[2]);
            } catch (\Throwable $e) {
                continue;
            }
            $cursor = $start->copy();
            while ($cursor->lt($end)) {
                $dates[] = $cursor->toDateString();
                $cursor->addDay();
                if (count($dates) > 3660) {
                    break 2;
                }
            }
        }

        return array_values(array_unique($dates));
    }

    /** Sync one feed: fetch, parse, store blocked dates. */
    public static function syncFeed(IcalFeed $feed): array
    {
        $feed->last_synced_at = now();
        try {
            $response = Http::timeout(30)->get($feed->feed_url);
            if (!$response->successful()) {
                throw new \RuntimeException('Feed HTTP ' . $response->status());
            }
            $dates = static::parseBlockedDates($response->body());
            $feed->blocked_dates = json_encode($dates);
            $feed->blocked_dates_imported = count($dates);
            $feed->last_success_at = now();
            $feed->last_error = null;
            $feed->save();

            return ['feed_id' => $feed->id, 'source' => $feed->source, 'blocked_dates' => count($dates), 'message' => 'OK — ' . count($dates) . ' blocked dates imported (availability only; 2-6h lag applies).'];
        } catch (\Throwable $e) {
            $feed->last_error = $e->getMessage();
            $feed->save();

            return ['feed_id' => $feed->id, 'source' => $feed->source, 'blocked_dates' => 0, 'message' => 'FAILED — ' . $e->getMessage()];
        }
    }

    public static function syncAll(): array
    {
        if (!Schema::hasTable('ical_feeds')) {
            return [];
        }

        return IcalFeed::where('is_active', true)->where('direction', 'import')->get()
            ->map(fn (IcalFeed $feed) => static::syncFeed($feed))->all();
    }
}
