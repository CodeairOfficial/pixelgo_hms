<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\GuestBlacklist;
use App\Models\GuestDocument;
use Illuminate\Http\Request;

/**
 * Phase 10 G3 — guest blacklist (competitor row 1144) and guest
 * documents (row 1158).
 *
 * Blacklist: a blocked guest cannot be booked through the owner booking
 * flow (guard in BookRoomController::book). Removing a block keeps the
 * row with status removed, so the decision stays auditable.
 *
 * Documents: extra guest documents beyond ID proof — a late-arrival
 * welcome letter, a contract, or any other file/text the front desk
 * needs to attach to a guest or a booking.
 */
class GuestSafetyController extends Controller
{
    /** GET /api/owner/guest-blacklist */
    public function indexBlacklist(Request $request)
    {
        $rows = GuestBlacklist::currentOwner()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('id')
            ->paginate(getPaginate());

        return responseSuccess('guest_blacklist', ['Blacklist fetched'], ['blacklist' => $rows]);
    }

    /** POST /api/owner/guest-blacklist */
    public function storeBlacklist(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:40|required_without:email',
            'email' => 'nullable|email|max:255|required_without:mobile',
            'guest_id' => 'nullable|integer|exists:guests,id',
            'reason' => 'required|string|max:1000',
        ]);

        $owner = auth('sanctum')->user();

        if (GuestBlacklist::blockedFor($owner->id, $request->mobile, $request->email)) {
            return responseError('validation_error', ['This guest is already blocked']);
        }

        $row = GuestBlacklist::create([
            'owner_id' => $owner->id,
            'guest_id' => $request->guest_id,
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'reason' => $request->reason,
            'blocked_by' => $owner->id,
        ]);

        return responseSuccess('guest_blocked', ['Guest blocked'], ['entry' => $row]);
    }

    /** GET /api/owner/guest-blacklist/check?mobile=&email= */
    public function checkBlacklist(Request $request)
    {
        $request->validate([
            'mobile' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:255',
        ]);

        $owner = auth('sanctum')->user();
        $entry = GuestBlacklist::blockedFor($owner->id, $request->mobile, $request->email);

        return responseSuccess('blacklist_check', ['Check complete'], [
            'blocked' => (bool) $entry,
            'entry' => $entry,
        ]);
    }

    /** POST /api/owner/guest-blacklist/{id}/remove */
    public function removeBlacklist($id)
    {
        $row = GuestBlacklist::currentOwner()->findOrFail($id);
        $row->status = 'removed';
        $row->save();

        return responseSuccess('success', ['Guest unblocked'], ['entry' => $row]);
    }

    /** GET /api/owner/guests/{guestId}/documents (+ ?booking_id=) */
    public function indexDocuments(Request $request, $guestId)
    {
        $rows = GuestDocument::currentOwner()
            ->where('guest_id', $guestId)
            ->when($request->filled('booking_id'), fn ($q) => $q->where('booking_id', $request->booking_id))
            ->orderByDesc('id')
            ->paginate(getPaginate());

        return responseSuccess('guest_documents', ['Guest documents fetched'], ['documents' => $rows]);
    }

    /** POST /api/owner/guests/{guestId}/documents */
    public function storeDocument(Request $request, $guestId)
    {
        $request->validate([
            'doc_type' => 'required|string|in:id_proof,late_arrival_letter,welcome_letter,contract,other',
            'title' => 'required|string|max:255',
            'booking_id' => 'nullable|integer|exists:bookings,id',
            'content' => 'nullable|string|required_without:file',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120|required_without:content',
        ]);

        $owner = auth('sanctum')->user();
        $guest = \App\Models\Guest::where('id', $guestId)->firstOrFail();

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('guest-documents/' . $owner->id, 'public');
        }

        $doc = GuestDocument::create([
            'owner_id' => $owner->id,
            'guest_id' => $guest->id,
            'booking_id' => $request->booking_id,
            'doc_type' => $request->doc_type,
            'title' => $request->title,
            'file_path' => $path,
            'content' => $request->content,
            'created_by' => $owner->id,
        ]);

        return responseSuccess('guest_document_created', ['Guest document saved'], ['document' => $doc]);
    }

    /** DELETE /api/owner/guests/{guestId}/documents/{docId} */
    public function destroyDocument($guestId, $docId)
    {
        $doc = GuestDocument::currentOwner()->where('guest_id', $guestId)->findOrFail($docId);
        $doc->delete();

        return responseSuccess('success', ['Guest document deleted']);
    }

    /**
     * GET /api/owner/bookings/{id}/registration-card — the guest
     * registration card (competitor row 799). Booking channel, stay
     * dates and room number sit on top, as the front desk needs them;
     * `?fields=a,b,c` reorders or trims the card.
     */
    public function registrationCard(Request $request, $id)
    {
        $booking = \App\Models\Booking::currentOwner()
            ->with(['guest', 'activeBookedRooms.roomType'])
            ->findOrFail($id);

        $rooms = $booking->activeBookedRooms->map(fn ($r) => [
            'room_number' => $r->room_number,
            'room_type' => $r->roomType?->name,
            // booked_for has no date cast on the model: it is a Y-m-d string already.
            'date' => $r->booked_for,
        ])->values();

        $card = [
            'channel' => $booking->source_channel,
            'check_in' => $booking->check_in,
            'check_out' => $booking->check_out,
            'room_numbers' => $rooms->pluck('room_number')->unique()->values(),
            'booking_number' => $booking->booking_number,
            'guest_name' => $booking->guest?->name,
            'guest_mobile' => $booking->guest?->mobile,
            'guest_email' => $booking->guest?->email,
            'id_proof_type' => $booking->guest?->id_proof_type,
            'id_proof_number' => $booking->guest?->id_proof_number,
            'id_proof_on_file' => (bool) $booking->guest?->id_proof_front_image,
            'kyc_status' => $booking->guest?->kyc_status,
            'rooms' => $rooms,
            'reservation_notes' => $booking->reservation_notes,
        ];

        if ($request->filled('fields')) {
            $wanted = array_values(array_filter(array_map('trim', explode(',', $request->fields))));
            $ordered = [];
            foreach ($wanted as $key) {
                if (array_key_exists($key, $card)) {
                    $ordered[$key] = $card[$key];
                }
            }
            $card = $ordered;
        }

        return responseSuccess('registration_card', ['Registration card fetched'], ['card' => $card]);
    }

    /**
     * GET /api/owner/bookings/{id}/emails — every email/notification
     * sent for this reservation, inside the reservation itself
     * (competitor row 1157).
     */
    public function emails($id)
    {
        $booking = \App\Models\Booking::currentOwner()->findOrFail($id);
        $guest = $booking->guest_id ? \App\Models\Guest::find($booking->guest_id) : null;

        $sentTo = array_values(array_filter([$guest?->email, $guest?->mobile]));
        $logs = \App\Models\NotificationLog::where('owner_id', $booking->owner_id)
            ->where(function ($q) use ($booking, $sentTo) {
                if ($booking->user_id) {
                    $q->orWhere('user_id', $booking->user_id);
                }
                if ($sentTo) {
                    $q->orWhereIn('sent_to', $sentTo);
                }
            })
            ->orderByDesc('id')
            ->paginate(getPaginate());

        return responseSuccess('booking_emails', ['Booking emails fetched'], [
            'booking_number' => $booking->booking_number,
            'emails' => $logs,
        ]);
    }
}
