<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\BusinessOutlet;
use App\Models\VendorWebsite;
use Illuminate\Http\Request;

class GuestManagementController extends Controller
{
    /**
     * List all registered guests with vendor > business_model > outlet binding
     */
    public function index(Request $request)
    {
        $pageTitle = 'Guest Management';
        $owner = authOwner();

        // Website guests — unified identity (2026-11-13): Guest rows
        // belonging to this owner's hotels. (Was GuestAccount.)
        $query = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $owner->id))
            ->with(['outlet', 'hotel', 'bookings']);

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
            $query->where('outlet_id', $request->outlet_id);
        }

        $guests = $query->orderByDesc('created_at')->paginate(20);

        $website = VendorWebsite::where('owner_id', $owner->id)->with('activeModules.outlets.outlet')->first();
        $outlets = BusinessOutlet::where('owner_id', $owner->id)->where('is_active', true)->get();
        $modules = $website ? $website->activeModules : collect();

        return view('owner.guests.index', compact('pageTitle', 'guests', 'website', 'outlets', 'modules'));
    }

    /**
     * Show specific guest details
     */
    public function show($id)
    {
        $pageTitle = 'Guest Details';
        $owner = authOwner();

        $guest = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $owner->id))
            ->with(['outlet', 'hotel.owner', 'bookings', 'preferences', 'wishlist', 'testimonials'])
            ->findOrFail($id);

        return view('owner.guests.show', compact('pageTitle', 'guest'));
    }

    /**
     * Show in-house guests (Guest model) with outlet/business binding
     */
    public function inHouseGuests(Request $request)
    {
        $pageTitle = 'In-House Guests';
        $owner = authOwner();

        $query = Guest::whereHas('bookings', function ($q) use ($owner) {
            $q->where('owner_id', $owner->id);
        })->with(['bookings' => function ($q) use ($owner) {
            $q->where('owner_id', $owner->id)->latest();
        }, 'outlet', 'hotel']);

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
            $query->where('outlet_id', $request->outlet_id);
        }

        $guests = $query->orderByDesc('id')->paginate(20);

        $outlets = BusinessOutlet::where('owner_id', $owner->id)->where('is_active', true)->get();
        $website = VendorWebsite::where('owner_id', $owner->id)->with('activeModules')->first();
        $modules = $website ? $website->activeModules : collect();

        return view('owner.guests.in_house', compact('pageTitle', 'guests', 'outlets', 'modules'));
    }

    /**
     * Toggle guest active status
     */
    public function toggleStatus($id)
    {
        $owner = authOwner();
        $guest = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $owner->id))->findOrFail($id);
        $guest->update(['status' => !$guest->status]);

        $status = $guest->is_active ? 'activated' : 'deactivated';
        $notify[] = ['success', "Guest {$status} successfully!"];
        return back()->withNotify($notify);
    }

    /**
     * Export guests data
     */
    public function export(Request $request)
    {
        $owner = authOwner();

        $query = Guest::whereHas('hotel', fn ($q) => $q->where('owner_id', $owner->id))
            ->with(['outlet', 'hotel']);

        if ($request->module_type) {
            $query->where('module_type', $request->module_type);
        }

        $guests = $query->get();

        $filename = 'guests_' . now()->format('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($guests) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Name', 'Email', 'Phone', 'Business Model', 'Outlet', 'Registered', 'Last Login', 'Bookings', 'Status']);

            foreach ($guests as $guest) {
                fputcsv($file, [
                    $guest->full_name,
                    $guest->email,
                    $guest->phone,
                    $guest->module_type ? ucfirst($guest->module_type) : 'N/A',
                    $guest->outlet ? $guest->outlet->display_name : 'N/A',
                    $guest->created_at?->format('Y-m-d H:i'),
                    $guest->last_login_at?->format('Y-m-d H:i'),
                    $guest->bookings()->count(),
                    $guest->is_active ? 'Active' : 'Inactive',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
