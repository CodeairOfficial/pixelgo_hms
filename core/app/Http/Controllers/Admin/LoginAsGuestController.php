<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginAsGuestController extends Controller
{
    /**
     * Admin login as a guest to test guest features
     */
    public function loginAsGuest($guestId)
    {
        $guest = Guest::findOrFail($guestId);
        Auth::guard('guest')->login($guest);

        $notify[] = ['success', "Logged in as guest: {$guest->full_name}"];
        return redirect()->route('guest.preview')->withNotify($notify);
    }

    /**
     * Show guest selection page for admins
     */
    public function guestSelector()
    {
        $pageTitle = 'Login as Guest';
        $guests = Guest::with(['hotel.owner', 'outlet'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.guests.selector', compact('pageTitle', 'guests'));
    }
}
