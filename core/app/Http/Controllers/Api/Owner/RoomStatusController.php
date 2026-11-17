<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * C7 — 7-day room status view + calendar view data for the staff app.
 * One row per room, one column per day: vacant / occupied / checkout /
 * blocked (inventory hold) / out_of_order. Room numbers are the key —
 * the app renders the number, never just a room-type name.
 */
class RoomStatusController extends Controller
{
    public function week(Request $request)
    {
        $owner = auth('sanctum')->user();
        $start = $request->input('start', now()->toDateString());
        $startDate = Carbon::parse($start)->startOfDay();
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $days[] = $startDate->copy()->addDays($i)->toDateString();
        }

        $hotelId = $request->header('X-Property-Id') ?: $request->header('X-Hotel-Id');
        if (!$hotelId) {
            $hotel = Hotel::where('owner_id', $owner->id)->first();
            $hotelId = $hotel ? $hotel->id : null;
        }

        $rooms = Room::active()
            ->when($hotelId, fn ($q) => $q->whereIn('room_type_id', RoomType::where('hotel_id', $hotelId)->pluck('id')))
            ->when(!$hotelId, fn ($q) => $q->where('owner_id', $owner->id))
            ->with('roomType:id,name')
            ->orderBy('room_number')
            ->get();

        $nights = BookedRoom::whereIn('booking_id', function ($q) use ($owner, $hotelId) {
            $q->select('id')->from('bookings');
            if ($hotelId) {
                $q->where('hotel_id', $hotelId);
            } else {
                $q->where('owner_id', $owner->id);
            }
        })
            ->whereDate('booked_for', '>=', $days[0])
            ->whereDate('booked_for', '<=', $days[6])
            ->where('status', '!=', Status::ROOM_CANCELED)
            ->with('booking:id,booking_number,status,check_in,check_out,reservation_notes')
            ->get()
            ->groupBy(fn (BookedRoom $br) => $br->room_id . '|' . $br->booked_for);

        $rows = $rooms->map(function (Room $room) use ($days, $nights) {
            $cells = [];
            foreach ($days as $day) {
                $key = $room->id . '|' . $day;
                $night = $nights->get($key)?->first();
                if (!$night) {
                    $cells[$day] = ['status' => 'vacant', 'booking_number' => null, 'notes' => null];
                    continue;
                }
                $booking = $night->booking;
                $isCheckout = $booking && $booking->check_out === $day;
                $cells[$day] = [
                    'status' => $isCheckout ? 'checkout' : 'occupied',
                    'booking_number' => $booking?->booking_number,
                    'notes' => $booking?->reservation_notes,
                ];
            }

            return [
                'room_id' => $room->id,
                'room_number' => $room->room_number,
                'room_type' => $room->roomType?->name,
                'status' => $room->status,
                'days' => $cells,
            ];
        });

        return responseSuccess('room_status_week', ['7-day room status fetched'], [
            'start' => $days[0],
            'end' => $days[6],
            'days' => $days,
            'rooms' => $rows,
        ]);
    }

    /**
     * POST /api/owner/room-status/{roomId} — set a room's cleanliness
     * status (clean / dirty / cleaning). This is the room-status flow's
     * single endpoint: the vendor app calls it through postOrEnqueue,
     * so it works offline (queued, replayed once on reconnect) and is
     * idempotent under the outbox key (row 101/107/135/885/943: the
     * room-status flow previously had a badge but no enqueue call site).
     */
    public function updateStatus(Request $request, $roomId)
    {
        $request->validate([
            'cleanliness_status' => 'required|in:clean,dirty,cleaning',
            'idempotency_key' => 'nullable|string|max:128',
        ]);

        $owner = auth('sanctum')->user();
        $room = Room::where('owner_id', $owner->id)->findOrFail($roomId);

        $key = (string) ($request->idempotency_key ?? '');
        if ($key !== '' && \App\Services\OfflineSyncService::priorResult($owner->id, $key)) {
            return responseSuccess('room_status_duplicate', ['Room status already applied under this key'], [
                'room' => $room,
                'result' => 'duplicate',
            ]);
        }

        $room->cleanliness_status = $request->cleanliness_status;
        $room->save();

        if ($key !== '') {
            \App\Services\OfflineSyncService::record(
                $owner->id, $key, 'room_status', '/room-status/' . $room->id,
                ['cleanliness_status' => $room->cleanliness_status], 'applied'
            );
        }

        return responseSuccess('room_status_updated', ['Room status updated'], ['room' => $room]);
    }
}
