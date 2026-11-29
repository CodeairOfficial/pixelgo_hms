<?php

namespace App\Http\Controllers\Api\Owner;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\BookedRoom;
use App\Models\Booking;
use App\Models\FolioEntry;
use App\Models\GroupBooking;
use App\Models\GroupBookingRoom;
use App\Models\Room;
use Carbon\Carbon;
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

        // Row 868/399: a group must never be created on rooms that are
        // already sold. Reject with the nearest available windows instead
        // of silently overbooking.
        if ($error = $this->availabilityError($owner, $request->rooms)) {
            return $error;
        }

        $group = DB::transaction(function () use ($request, $owner) {
            $group = GroupBooking::create([
                'owner_id' => $owner->id,
                // A group stored with hotel_id NULL is invisible to every
                // currentOwner() read (the scope filters hotel_id = the
                // current hotel). Default to the owner's current/default
                // hotel, like BookRoomController; an explicit header wins.
                'hotel_id' => $request->header('X-Property-Id') ?: getCurrentHotelId() ?: null,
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

    /**
     * PUT /api/owner/group-bookings/{id} — edit the group (row 754: manual
     * group booking with no option to edit groups). Date changes re-check
     * availability for the rooms the group already holds.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'group_name' => 'nullable|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'contact_email' => 'nullable|email|max:255',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date|after:check_in',
            'group_discount_percent' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'allotment_release_date' => 'nullable|date',
        ]);

        $group = GroupBooking::currentOwner()->findOrFail($id);
        $owner = auth('sanctum')->user();

        $newIn = $request->check_in ?? $group->check_in->toDateString();
        $newOut = $request->check_out ?? $group->check_out->toDateString();

        if ($newIn !== $group->check_in->toDateString() || $newOut !== $group->check_out->toDateString()) {
            $held = $group->rooms->map(fn ($r) => [
                'room_type_id' => $r->room_type_id,
                'check_in' => $newIn,
                'check_out' => $newOut,
            ])->all();
            if ($error = $this->availabilityError($owner, $held, $group->id)) {
                return $error;
            }
        }

        $group->fill($request->only([
            'group_name', 'contact_name', 'contact_phone', 'contact_email',
            'check_in', 'check_out', 'group_discount_percent', 'notes',
            'allotment_release_date',
        ]));
        $group->save();

        return responseSuccess('success', ['Group booking updated'], ['group' => $group->load('rooms')]);
    }

    /**
     * POST {id}/rooms/{roomId}/change-dates — move one room's dates
     * without cancelling the group (row 470: date changes clunky).
     */
    public function changeRoomDates(Request $request, $id, $roomId)
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
        ]);

        $group = GroupBooking::currentOwner()->findOrFail($id);
        $room = $group->rooms()->findOrFail($roomId);
        $owner = auth('sanctum')->user();

        // Phase 10 G4 (row 394): a locked night-audit date refuses changes.
        if (\App\Models\NightAuditLock::isLocked($group->owner_id, $group->hotel_id, (string) $room->check_in, (string) $room->check_out)) {
            return responseError('validation_error', ['Night audit is locked for these dates. Unlock the audit date before changing them.']);
        }

        if ($error = $this->availabilityError($owner, [[
            'room_type_id' => $room->room_type_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
        ]], $group->id)) {
            return $error;
        }

        $room->check_in = $request->check_in;
        $room->check_out = $request->check_out;
        $room->save();

        return responseSuccess('success', ['Group room dates changed'], ['room' => $room]);
    }

    /**
     * POST {id}/rooms/{roomId}/guest-name — per-room guest names can be
     * entered afterwards, when the company sends them (row 1114).
     */
    public function updateGuestName(Request $request, $id, $roomId)
    {
        $request->validate(['guest_name' => 'required|string|max:255']);

        $group = GroupBooking::currentOwner()->findOrFail($id);
        $room = $group->rooms()->findOrFail($roomId);
        $room->guest_name = $request->guest_name;
        $room->save();

        return responseSuccess('success', ['Guest name saved'], ['room' => $room]);
    }

    /**
     * POST {id}/sync-to-bookings — group information entered once flows
     * to the individual reservations instead of being copied by hand
     * (row 1167).
     */
    public function syncToBookings($id)
    {
        $group = GroupBooking::currentOwner()->findOrFail($id);
        $synced = 0;

        foreach ($group->rooms()->whereNotNull('booking_id')->with('booking')->get() as $room) {
            $booking = $room->booking;
            if (!$booking) {
                continue;
            }
            if (empty($booking->contact_info) && $group->contact_name) {
                // contact_info casts to object on the model: assign the
                // array, never a pre-encoded JSON string (double-encodes).
                $booking->contact_info = [
                    'name' => $group->contact_name,
                    'phone' => $group->contact_phone,
                    'email' => $group->contact_email,
                ];
            }
            if ($group->notes && !str_contains((string) $booking->reservation_notes, $group->notes)) {
                $booking->reservation_notes = trim((string) $booking->reservation_notes . "\n" . $group->notes);
            }
            $booking->save();
            $booking->createActionHistory('group_info_synced', 'Group info synced from ' . $group->group_code);
            $synced++;
        }

        return responseSuccess('success', ["Group info synced to {$synced} bookings"], ['synced' => $synced]);
    }

    /**
     * POST {id}/folio-charge — post a charge to the group master folio,
     * the pay-master account (rows 238, 729: no group master to post a
     * payment to, pseudo rooms / Pay Masters missing).
     */
    public function folioCharge(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'tax_amount' => 'nullable|numeric|min:0',
            'payer_name' => 'nullable|string|max:255',
        ]);

        $group = GroupBooking::currentOwner()->findOrFail($id);
        $owner = auth('sanctum')->user();

        $entry = FolioEntry::create([
            'owner_id' => $owner->id,
            'booking_id' => null,
            'group_booking_id' => $group->id,
            'audit_date' => now()->toDateString(),
            'entry_type' => 'group_charge',
            'description' => $request->description,
            'payer_name' => $request->payer_name,
            'amount' => $request->amount,
            'tax_amount' => $request->tax_amount ?? 0,
        ]);

        return responseSuccess('group_charge_posted', ['Charge posted to group master folio'], ['entry' => $entry]);
    }

    /**
     * POST {id}/payments — split payments for a group booking (row 611):
     * each payer pays part of the balance; the folio tracks who paid
     * what. A payment is stored as a negative folio entry so the balance
     * is always charges minus payments.
     */
    public function recordPayment(Request $request, $id)
    {
        $request->validate([
            'payer_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
        ]);

        $group = GroupBooking::currentOwner()->findOrFail($id);
        $owner = auth('sanctum')->user();

        $entry = FolioEntry::create([
            'owner_id' => $owner->id,
            'booking_id' => null,
            'group_booking_id' => $group->id,
            'audit_date' => now()->toDateString(),
            'entry_type' => 'group_payment',
            'description' => 'Payment by ' . $request->payer_name
                . ($request->method ? ' via ' . $request->method : '')
                . ($request->reference ? ' (' . $request->reference . ')' : ''),
            'payer_name' => $request->payer_name,
            'amount' => -abs((float) $request->amount),
            'tax_amount' => 0,
        ]);

        return responseSuccess('group_payment_recorded', ['Payment recorded on group folio'], ['entry' => $entry]);
    }

    /** GET {id}/folio — the group master folio with its balance. */
    public function folio($id)
    {
        $group = GroupBooking::currentOwner()->with('rooms.booking:id,booking_number,total_amount,paid_amount')->findOrFail($id);
        $entries = FolioEntry::where('group_booking_id', $group->id)->orderBy('id')->get();

        return responseSuccess('group_folio', ['Group folio fetched'], [
            'group' => $group,
            'entries' => $entries,
            'charges' => round((float) $entries->where('entry_type', 'group_charge')->sum('amount'), 2),
            'payments' => round((float) $entries->where('entry_type', 'group_payment')->sum(fn ($e) => abs($e->amount)), 2),
            'balance_due' => round((float) $entries->sum('amount'), 2),
        ]);
    }

    /**
     * GET {id}/invoice — one single invoice for the whole group (row
     * 675: only invoices for individual guests), combining attached
     * bookings, folio charges and split payments.
     */
    public function invoice($id)
    {
        $group = GroupBooking::currentOwner()->with('rooms.booking')->findOrFail($id);
        $entries = FolioEntry::where('group_booking_id', $group->id)->get();

        $bookingsSubtotal = 0;
        $bookingsPaid = 0;
        $bookingLines = [];
        foreach ($group->rooms as $room) {
            if (!$room->booking) {
                continue;
            }
            $bookingsSubtotal += (float) $room->booking->total_amount;
            $bookingsPaid += (float) $room->booking->paid_amount;
            $bookingLines[] = [
                'booking_number' => $room->booking->booking_number,
                'guest_name' => $room->guest_name,
                'total' => (float) $room->booking->total_amount,
                'paid' => (float) $room->booking->paid_amount,
            ];
        }

        $discount = round($bookingsSubtotal * (float) $group->group_discount_percent / 100, 2);
        $folioCharges = round((float) $entries->where('entry_type', 'group_charge')->sum('amount'), 2);
        $payments = round((float) $entries->where('entry_type', 'group_payment')->sum(fn ($e) => abs($e->amount)), 2);

        return responseSuccess('group_invoice', ['Group invoice fetched'], [
            'group_code' => $group->group_code,
            'group_name' => $group->group_name,
            'booking_lines' => $bookingLines,
            'bookings_subtotal' => round($bookingsSubtotal, 2),
            'discount_percent' => (float) $group->group_discount_percent,
            'discount_amount' => $discount,
            'folio_charges' => $folioCharges,
            'folio_payments' => $payments,
            'bookings_paid' => round($bookingsPaid, 2),
            'balance_due' => round($bookingsSubtotal - $discount + $folioCharges - $payments - $bookingsPaid, 2),
        ]);
    }

    /**
     * GET group-bookings/report — group reporting (row 1168): groups,
     * room nights and revenue in a date range.
     */
    public function report(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ]);

        $from = $request->from ?? now()->subDays(30)->toDateString();
        $to = $request->to ?? now()->toDateString();

        $groups = GroupBooking::currentOwner()
            ->with('rooms.booking:id,total_amount,paid_amount')
            ->whereBetween('check_in', [$from, $to])
            ->orderBy('check_in')
            ->get();

        $rows = [];
        $roomNights = 0;
        $revenue = 0;
        $paid = 0;
        foreach ($groups as $group) {
            $nights = 0;
            $groupRevenue = 0;
            $groupPaid = 0;
            foreach ($group->rooms as $room) {
                $nights += Carbon::parse($room->check_in)->diffInDays(Carbon::parse($room->check_out));
                if ($room->booking) {
                    $groupRevenue += (float) $room->booking->total_amount;
                    $groupPaid += (float) $room->booking->paid_amount;
                }
            }
            $roomNights += $nights;
            $revenue += $groupRevenue;
            $paid += $groupPaid;
            $rows[] = [
                'group_code' => $group->group_code,
                'group_name' => $group->group_name,
                'check_in' => $group->check_in->toDateString(),
                'check_out' => $group->check_out->toDateString(),
                'rooms' => $group->rooms->count(),
                'room_nights' => $nights,
                'revenue' => round($groupRevenue, 2),
                'paid' => round($groupPaid, 2),
                'status' => $group->status,
            ];
        }

        return responseSuccess('group_report', ['Group report fetched'], [
            'from' => $from,
            'to' => $to,
            'groups' => $rows,
            'totals' => [
                'group_count' => count($rows),
                'room_nights' => $roomNights,
                'revenue' => round($revenue, 2),
                'paid' => round($paid, 2),
            ],
        ]);
    }

    /**
     * Room-type availability for a set of requested rooms. Returns an
     * HTTP 200 error-body response (the app-wide responseError
     * convention) when any room type is oversold on any night, with
     * the nearest alternative windows; null when everything fits.
     *
     * Committed on a date = distinct physical rooms with an active
     * BookedRoom night + unattached group rooms held for that date
     * (attached group rooms are already inside BookedRoom, so they are
     * not counted twice).
     */
    private function availabilityError($owner, array $rooms, $excludeGroupId = null)
    {
        $byType = [];
        foreach ($rooms as $room) {
            $byType[$room['room_type_id']][] = $room;
        }

        foreach ($byType as $typeId => $typeRooms) {
            $physical = Room::where('room_type_id', $typeId)
                ->where('owner_id', $owner->id)->where('status', 1)->count();
            if ($physical === 0) {
                return responseError('validation_error', ["No active rooms exist for room type {$typeId}"]);
            }

            $dates = [];
            foreach ($typeRooms as $room) {
                foreach ($this->nights($room['check_in'], $room['check_out']) as $date) {
                    $dates[$date] = ($dates[$date] ?? 0) + 1;
                }
            }

            foreach ($dates as $date => $wanted) {
                $committed = $this->committedOn($owner, $typeId, $date, $excludeGroupId);
                if ($wanted + $committed > $physical) {
                    $nights = (int) Carbon::parse($typeRooms[0]['check_in'])->diffInDays(Carbon::parse($typeRooms[0]['check_out']));
                    return responseError('validation_error', [
                        "Room type {$typeId} is sold out on {$date}: {$wanted} requested, only " . max(0, $physical - $committed) . ' free',
                    ], [
                        'room_type_id' => $typeId,
                        'date' => $date,
                        'free' => max(0, $physical - $committed),
                        'alternatives' => $this->alternatives($owner, $typeId, $wanted, $nights, $typeRooms[0]['check_in']),
                    ]);
                }
            }
        }

        return null;
    }

    private function committedOn($owner, int $typeId, string $date, $excludeGroupId): int
    {
        $booked = BookedRoom::where('room_type_id', $typeId)
            ->where('status', \App\Constants\Status::ROOM_ACTIVE)
            ->whereDate('booked_for', $date)
            ->distinct('room_id')->count('room_id');

        $held = GroupBookingRoom::where('room_type_id', $typeId)
            ->where('status', 'active')
            ->whereNull('booking_id')
            ->whereDate('check_in', '<=', $date)
            ->whereDate('check_out', '>', $date)
            ->whereHas('group', fn ($q) => $q->where('owner_id', $owner->id)
                ->when($excludeGroupId, fn ($q2) => $q2->where('id', '!=', $excludeGroupId)))
            ->count();

        return $booked + $held;
    }

    /** Nights of a stay as Y-m-d strings: check-in inclusive, check-out exclusive. */
    private function nights(string $from, string $to): array
    {
        $out = [];
        $day = Carbon::parse($from);
        $end = Carbon::parse($to);
        while ($day->lt($end)) {
            $out[] = $day->toDateString();
            $day = $day->addDay();
        }

        return $out;
    }

    /** Up to 3 alternative windows of the same length, scanning 30 days ahead. */
    private function alternatives($owner, int $typeId, int $wanted, int $nights, string $from): array
    {
        $found = [];
        $start = Carbon::parse($from)->addDay();
        for ($i = 0; $i < 30 && count($found) < 3; $i++, $start = $start->addDay()) {
            $ok = true;
            $day = $start->copy();
            for ($n = 0; $n < $nights; $n++, $day = $day->addDay()) {
                if ($wanted + $this->committedOn($owner, $typeId, $day->toDateString(), null) > Room::where('room_type_id', $typeId)->where('owner_id', $owner->id)->where('status', 1)->count()) {
                    $ok = false;
                    break;
                }
            }
            if ($ok) {
                $found[] = ['check_in' => $start->toDateString(), 'check_out' => $start->copy()->addDays($nights)->toDateString()];
            }
        }

        return $found;
    }
}
