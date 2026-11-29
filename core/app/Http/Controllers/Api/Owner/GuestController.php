<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\BusinessOutlet;
use App\Models\VendorWebsite;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $ownerId = getOwnerParentId();
        if (!$ownerId) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $perPage = min((int) $request->get('per_page', 20), 100);

        // Unified identity (2026-11-13): Guest rows belonging to this
        // owner's hotels. (Was GuestAccount.)
        $query = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $ownerId))
            ->with(['outlet', 'hotel']);

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        if ($request->module_type) {
            $query->where('module_type', $request->module_type);
        }

        if ($request->outlet_id) {
            $query->where('outlet_id', (int) $request->outlet_id);
        }

        if ($request->status === 'active') {
            $query->where('status', true);
        } elseif ($request->status === 'inactive') {
            $query->where('status', false);
        }

        $guests = $query->orderByDesc('created_at')->paginate($perPage);

        $data = $guests->map(function ($guest) {
            return [
                'id' => $guest->id,
                'full_name' => $guest->full_name,
                'firstname' => $guest->firstname,
                'lastname' => $guest->lastname,
                'email' => $guest->email,
                'phone' => $guest->phone,
                'module_type' => $guest->module_type,
                'module_label' => $guest->module_type ? ucfirst($guest->module_type) : null,
                'outlet' => $guest->outlet ? [
                    'id' => $guest->outlet->id,
                    'name' => $guest->outlet->display_name,
                    'module' => $guest->outlet->module,
                ] : null,
                'hotel' => $guest->hotel ? ['id' => $guest->hotel->id, 'name' => $guest->hotel->name] : null,
                'business_context' => $guest->business_context,
                'is_active' => $guest->is_active,
                'bookings_count' => $guest->bookings()->count(),
                'registered_at' => $guest->created_at?->toISOString(),
                'last_login_at' => $guest->last_login_at?->toISOString(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'meta' => [
                'current_page' => $guests->currentPage(),
                'last_page' => $guests->lastPage(),
                'total' => $guests->total(),
            ],
        ]);
    }

    public function show($id)
    {
        $ownerId = getOwnerParentId();

        $guest = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $ownerId))
            ->with([
                'outlet',
                'hotel.owner',
                'bookings' => function ($q) use ($ownerId) {
                    $q->where('owner_id', $ownerId)->latest()->limit(20);
                },
                'testimonials',
                'preferences',
            ])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $guest->id,
                'full_name' => $guest->full_name,
                'email' => $guest->email,
                'phone' => $guest->phone,
                'bio' => $guest->bio,
                'profile_image' => $guest->profile_image,
                'module_type' => $guest->module_type,
                'module_label' => $guest->module_type ? ucfirst($guest->module_type) : null,
                'outlet' => $guest->outlet ? [
                    'id' => $guest->outlet->id,
                    'name' => $guest->outlet->display_name,
                    'module' => $guest->outlet->module,
                    'address' => $guest->outlet->full_address,
                ] : null,
                'hotel' => $guest->hotel ? ['id' => $guest->hotel->id, 'name' => $guest->hotel->name] : null,
                'business_context' => $guest->business_context,
                'is_active' => $guest->is_active,
                'email_verified' => (bool) $guest->email_verified_at,
                'registered_at' => $guest->created_at?->toISOString(),
                'last_login_at' => $guest->last_login_at?->toISOString(),
                'last_login_ip' => $guest->last_login_ip,
                'bookings' => $guest->bookings->map(function ($b) {
                    return [
                        'id' => $b->id,
                        'booking_number' => $b->booking_number,
                        'check_in' => $b->check_in,
                        'check_out' => $b->check_out,
                        'total_amount' => (float) $b->total_amount,
                        'paid_amount' => (float) $b->paid_amount,
                        'status' => $b->is_active ? 'active' : ($b->is_canceled ? 'cancelled' : 'completed'),
                    ];
                }),
                'testimonials' => $guest->testimonials->map(function ($t) {
                    return [
                        'id' => $t->id,
                        'title' => $t->title,
                        'rating' => (int) $t->rating,
                        'review' => $t->review_text,
                        'is_approved' => $t->is_approved,
                    ];
                }),
            ],
        ]);
    }

    public function inHouse(Request $request)
    {
        $ownerId = getOwnerParentId();

        $perPage = min((int) $request->get('per_page', 20), 100);

        $query = Guest::whereHas('bookings', function ($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        })->with([
            'bookings' => function ($q) use ($ownerId) {
                $q->where('owner_id', $ownerId)->latest()->limit(1);
            },
            'outlet',
            'hotel',
        ]);

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        if ($request->module_type) {
            $query->where('module_type', $request->module_type);
        }

        if ($request->outlet_id) {
            $query->where('outlet_id', (int) $request->outlet_id);
        }

        $guests = $query->orderByDesc('id')->paginate($perPage);

        $data = $guests->map(function ($guest) {
            $lastBooking = $guest->bookings->first();

            return [
                'id' => $guest->id,
                'name' => $guest->name,
                'email' => $guest->email,
                'mobile' => $guest->mobile,
                'module_type' => $guest->module_type,
                'module_label' => $guest->module_type ? ucfirst($guest->module_type) : null,
                'outlet' => $guest->outlet ? [
                    'id' => $guest->outlet->id,
                    'name' => $guest->outlet->display_name,
                ] : null,
                'hotel' => $guest->hotel ? ['id' => $guest->hotel->id, 'name' => $guest->hotel->name] : null,
                'id_proof_type' => $guest->id_proof_type,
                'id_proof_type_display' => $guest->id_proof_type_display,
                'kyc_status' => $guest->kyc_status,
                'nationality' => $guest->nationality,
                'last_booking' => $lastBooking ? [
                    'id' => $lastBooking->id,
                    'booking_number' => $lastBooking->booking_number,
                    'check_in' => $lastBooking->check_in,
                    'check_out' => $lastBooking->check_out,
                    'status' => $lastBooking->is_active ? 'active' : 'completed',
                ] : null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'meta' => [
                'current_page' => $guests->currentPage(),
                'last_page' => $guests->lastPage(),
                'total' => $guests->total(),
            ],
        ]);
    }

    public function toggle($id)
    {
        $ownerId = getOwnerParentId();
        $guest = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $ownerId))->findOrFail($id);
        $guest->update(['status' => !$guest->status]);

        return response()->json([
            'status' => 'success',
            'message' => $guest->is_active ? 'Guest activated' : 'Guest deactivated',
            'data' => ['id' => $guest->id, 'is_active' => $guest->is_active],
        ]);
    }

    public function export()
    {
        $ownerId = getOwnerParentId();
        $guests = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $ownerId))
            ->with(['outlet', 'hotel'])
            ->get();

        $csvData = "Name,Email,Phone,Business Model,Outlet,Registered,Status\n";
        foreach ($guests as $g) {
            $csvData .= implode(',', [
                '"' . str_replace('"', '""', $g->full_name) . '"',
                $g->email,
                $g->phone ?? '',
                $g->module_type ?? '',
                $g->outlet ? $g->outlet->display_name : '',
                $g->created_at?->format('Y-m-d H:i'),
                $g->is_active ? 'Active' : 'Inactive',
            ]) . "\n";
        }

        return response($csvData, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="guests_' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    public function outletsByModule(Request $request)
    {
        $ownerId = getOwnerParentId();
        $module = $request->get('module', 'hotel');

        $outlets = BusinessOutlet::where('owner_id', $ownerId)
            ->where('module', $module)
            ->where('is_active', true)
            ->select('id', 'module', 'name', 'business_name', 'city', 'is_default')
            ->get()
            ->map(function ($o) {
                return [
                    'id' => $o->id,
                    'module' => $o->module,
                    'name' => $o->display_name,
                    'city' => $o->city,
                    'is_default' => $o->is_default,
                ];
            });

        return response()->json(['status' => 'success', 'data' => $outlets]);
    }
}
