<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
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
            return redirect()->route('guest.dashboard');
        }

        return view('vendor-sites.guest.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $guest = GuestAccount::where('email', $credentials['email'])
            ->where('hotel_id', $this->vendorContext->getHotelId())
            ->where('is_active', true)
            ->first();

        if (!$guest || !Hash::check($credentials['password'], $guest->password)) {
            return back()->withErrors([
                'email' => 'Invalid credentials or account inactive',
            ])->onlyInput('email');
        }

        Auth::guard('guest')->login($guest);
        $guest->markAsOnline();

        return redirect()->intended(route('guest.dashboard'));
    }

    public function showRegister()
    {
        if (Auth::guard('guest')->check()) {
            return redirect()->route('guest.dashboard');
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

        return redirect()->route('guest.dashboard')->with('success', 'Registration successful! Welcome!');
    }

    public function logout(Request $request)
    {
        Auth::guard('guest')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('vendor.home')->with('success', 'Logged out successfully');
    }
}
