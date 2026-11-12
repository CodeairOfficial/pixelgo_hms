<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\GuestAccount;
use App\Services\VendorContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class GuestAuthController extends Controller
{
    public function __construct(protected VendorContext $vendorContext)
    {}

    public function showLogin()
    {
        if (Auth::guard('guest')->check()) {
            return redirect()->route('guest.preview');
        }

        return view('vendor-sites.guest.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $hotelId = $this->vendorContext->getHotelId();

        // Group 10: the 'guest' guard's provider is the Guest model, but
        // this method used to look up GuestAccount (the vendor
        // self-registration table) — so no platform guest could ever log
        // in here: the lookup found nothing, the login bounced back with
        // errors, and the session stayed anonymous, which broke the
        // subdomain checkout (bookings.guest_id was null, V14a 500).
        // A platform Guest belongs to a vendor site when they have a stay
        // there (or their hotel_id matches); guests carry no owner_id
        // column, so the stay is the scope. GuestAccount self-registrations
        // still cannot log in through this path — unifying the two guest
        // identities is a product decision, recorded in the run log.
        $guest = Guest::where('email', $credentials['email'])
            ->where(function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId)
                    ->orWhereHas('bookings', fn ($b) => $b->where('hotel_id', $hotelId));
            })
            ->first();

        if (!$guest || !$guest->status || !Hash::check($credentials['password'], $guest->password)) {
            return back()->withErrors([
                'email' => 'Invalid credentials or account inactive',
            ])->onlyInput('email');
        }

        Auth::guard('guest')->login($guest);

        return redirect()->intended(route('guest.preview'));
    }

    public function showRegister()
    {
        if (Auth::guard('guest')->check()) {
            return redirect()->route('guest.preview');
        }

        return view('vendor-sites.guest.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'email' => [
                'required',
                'email',
                'unique:guest_accounts,email,NULL,id,hotel_id,' . $this->vendorContext->getHotelId(),
            ],
            'phone' => 'nullable|string|max:20',
            'password' => ['required', Password::defaults()],
            'password_confirmation' => 'required|same:password',
        ]);

        $guest = GuestAccount::create([
            'owner_id' => $this->vendorContext->getOwnerId(),
            'hotel_id' => $this->vendorContext->getHotelId(),
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'] ?? '',
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        Auth::guard('guest')->login($guest);

        return redirect()->route('guest.preview')->with('success', 'Registration successful! Welcome!');
    }

    public function logout(Request $request)
    {
        Auth::guard('guest')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('vendor.home')->with('success', 'Logged out successfully');
    }
}
