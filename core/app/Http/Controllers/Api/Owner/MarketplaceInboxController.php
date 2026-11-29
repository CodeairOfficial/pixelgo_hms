<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingRequest;
use Illuminate\Http\Request;

/**
 * Phase 8 (A5): marketplace orders inbox for the vendor app.
 *
 * One call returns both halves of the inbox:
 *   requests — pending booking requests (request-mode vendors): guest,
 *     dates, rooms, and the accept / reject actions. Accept is the
 *     existing room-assignment flow (POST booking/assign-room with the
 *     chosen rooms); reject is the existing cancel
 *     (POST booking/request/cancel/{id}). This controller does not
 *     re-implement either; it only surfaces them with the enquiry.
 *   bookings — confirmed bookings flagged by channel (marketplace +
 *     OTA channels), with guest details for the vendor.
 *
 * GET /marketplace-inbox?channel=&status=
 */
class MarketplaceInboxController extends Controller
{
    public const MARKETPLACE_CHANNELS = [
        'pixelgo_marketplace', 'pixelgo_website', 'customer_app',
        'booking_com', 'agoda', 'expedia', 'makemytrip', 'goibibo',
        'airbnb', 'cleartrip', 'yatra',
    ];

    public function index(Request $request)
    {
        $ownerId = getOwnerParentId();

        $requests = BookingRequest::currentOwner()->initial()
            ->with(['user:id,firstname,lastname,email,mobile', 'bookingRequestDetails.roomType:id,name'])
            ->orderByDesc('id')
            ->get()
            ->map(function ($r) {
                $contact = (array) ($r->contact_info ?? []);
                return [
                    'id' => $r->id,
                    'kind' => 'request',
                    'guest' => $this->guestDetails($r->user, null, $contact),
                    'check_in' => $r->check_in,
                    'check_out' => $r->check_out,
                    'rooms' => $r->bookingRequestDetails->map(fn ($d) => [
                        'room_type' => $d->roomType?->name,
                        'rooms' => $d->number_of_rooms,
                    ])->values(),
                    'total_adult' => $r->total_adult,
                    'total_child' => $r->total_child,
                    'status' => $r->status,
                    'created_at' => $r->created_at,
                    'accept_endpoint' => '/booking/assign-room',
                    'reject_endpoint' => '/booking/request/cancel/' . $r->id,
                ];
            });

        $bookingsQuery = Booking::where('owner_id', $ownerId)
            ->whereIn('source_channel', self::MARKETPLACE_CHANNELS)
            ->with(['user:id,firstname,lastname,email,mobile', 'guest:id,name,email,mobile']);
        if ($request->filled('channel')) {
            $bookingsQuery->where('source_channel', $request->input('channel'));
        }
        if ($request->filled('status')) {
            $bookingsQuery->where('status', $request->input('status'));
        }
        $bookings = $bookingsQuery->orderByDesc('id')->paginate(getPaginate());
        $bookings->setCollection($bookings->getCollection()->map(function ($b) {
            $contact = (array) ($b->contact_info ?? []);
            return [
                'id' => $b->id,
                'kind' => 'booking',
                'booking_number' => $b->booking_number,
                'channel' => $b->source_channel,
                'guest' => $this->guestDetails($b->user, $b->guest, $contact),
                'check_in' => $b->check_in,
                'check_out' => $b->check_out,
                'total_amount' => (float) ($b->total_amount ?? 0),
                'paid_amount' => (float) ($b->paid_amount ?? 0),
                'status' => $b->status,
                'created_at' => $b->created_at,
            ];
        }));

        return responseSuccess('marketplace_inbox', ['Marketplace inbox fetched'], [
            'requests' => $requests,
            'bookings' => $bookings,
            'counts' => [
                'pending_requests' => $requests->count(),
                'marketplace_bookings' => $bookings->total(),
            ],
            'channels' => self::MARKETPLACE_CHANNELS,
        ]);
    }

    /** Guest name / email / mobile: user row first, then guest row, then contact_info. */
    private function guestDetails($user, $guest, array $contact): array
    {
        $name = trim(($user->firstname ?? '') . ' ' . ($user->lastname ?? ''))
            ?: ($guest->name ?? null)
            ?: ($contact['guest_name'] ?? $contact['name'] ?? null);
        return [
            'name' => $name ?: null,
            'email' => $user->email ?? $guest->email ?? ($contact['guest_email'] ?? $contact['email'] ?? null),
            'mobile' => $user->mobile ?? $guest->mobile ?? ($contact['guest_mobile'] ?? $contact['mobile'] ?? $contact['phone'] ?? null),
        ];
    }
}
