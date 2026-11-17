<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\GroupBooking;
use App\Models\GroupBookingRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * C4 — group reservation module (the widest competitor gap: 30 NOT
 * SOLVED rows). A group holds many rooms, each with its own dates
 * (split dates), under one group code. Rooms link to real bookings when
 * they are created through the normal booking flow; the group itself
 * never invents a booking — it groups bookings that already exist, or
 * reserves room-types/dates that a booking is later attached to.
 *
 * Group discount pricing reuses the existing `group_booking` discount
 * rules (DiscountRule / DiscountService); this module does not invent a
 * second discount engine.
 */
class GroupBookingController extends Controller
{
    public function index(Request $request)
    {
        $groups = GroupBooking::currentOwner()
            ->withCount('rooms')
            ->orderByDesc('id')
            ->paginate(getPaginate());

        return responseSuccess('group_bookings', ['Group bookings fetched'], ['groups' => $groups]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:255',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'group_discount_percent' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'rooms' => 'required|array|min:' . (int) config('pixelgo_competitor.group_booking.min_rooms', 2),
            'rooms.*.room_type_id' => 'required|integer|exists:room_types,id',
            'rooms.*.check_in' => 'required|date',
            'rooms.*.check_out' => 'required|date|after:rooms.*.check_in',
            'rooms.*.guest_name' => 'nullable|string|max:255',
            'rooms.*.room_id' => 'nullable|integer|exists:rooms,id',
        ]);

        $owner = auth('sanctum')->user();

        $group = DB::transaction(function () use ($request, $owner) {
            $group = GroupBooking::create([
                'owner_id' => $owner->id,
                'hotel_id' => $request->header('X-Property-Id') ?: null,
                'group_code' => 'GRP-' . strtoupper(Str::random(8)),
                'group_name' => $request->group_name,
                'contact_name' => $request->contact_name,
                'contact_phone' => $request->contact_phone,
                'contact_email' => $request->contact_email,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'group_discount_percent' => $request->group_discount_percent ?? 0,
                'notes' => $request->notes,
            ]);

            foreach ($request->rooms as $room) {
                $group->rooms()->create([
                    'room_type_id' => $room['room_type_id'],
                    'room_id' => $room['room_id'] ?? null,
                    'check_in' => $room['check_in'],
                    'check_out' => $room['check_out'],
                    'guest_name' => $room['guest_name'] ?? null,
                ]);
            }

            return $group;
        });

        return responseSuccess('group_booking_created', ['Group booking created'], [
            'group' => $group->load('rooms'),
        ]);
    }

    public function show($id)
    {
        $group = GroupBooking::currentOwner()->with(['rooms.booking:id,booking_number,status,check_in,check_out'])->findOrFail($id);

        return responseSuccess('group_booking', ['Group booking fetched'], ['group' => $group]);
    }

    /** Attach an existing booking to one of the group's rooms. */
    public function attachBooking(Request $request, $id)
    {
        $request->validate([
            'group_room_id' => 'required|integer|exists:group_booking_rooms,id',
            'booking_id' => 'required|integer|exists:bookings,id',
        ]);

        $group = GroupBooking::currentOwner()->findOrFail($id);
        $room = $group->rooms()->findOrFail($request->group_room_id);
        $booking = Booking::currentOwner()->findOrFail($request->booking_id);

        if ($room->booking_id) {
            return responseError('validation_error', ['This group room already has a booking attached']);
        }

        $room->booking_id = $booking->id;
        $room->check_in = $booking->check_in;
        $room->check_out = $booking->check_out;
        $room->save();

        $booking->createActionHistory('group_attached', 'Attached to group ' . $group->group_code);

        return responseSuccess('success', ['Booking attached to group'], ['group' => $group->load('rooms')]);
    }

    /** Remove a room from the group (the linked booking itself is untouched). */
    public function removeRoom($id, $roomId)
    {
        $group = GroupBooking::currentOwner()->findOrFail($id);
        $room = $group->rooms()->findOrFail($roomId);
        $room->delete();

        return responseSuccess('success', ['Room removed from group']);
    }

    public function cancel($id)
    {
        $group = GroupBooking::currentOwner()->findOrFail($id);
        $group->status = 'cancelled';
        $group->save();

        return responseSuccess('success', ['Group booking cancelled']);
    }
}
