<?php

namespace App\Http\Controllers\VendorWebsite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Guest\BookingController;
use App\Models\Guest;
use App\Services\VendorContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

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
        // S9: Email or mobile — the field accepts either; the lookup
        // tries email first, then the guest's mobile number.
        $credentials = $request->validate([
            'login' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        $hotelId = $this->vendorContext->getHotelId();

        $login = trim($credentials['login']);

        // Group 10: the 'guest' guard's provider is the Guest model, but
        // this method used to look up GuestAccount (the vendor
        // self-registration table) — so no platform guest could ever log
        // in here: the lookup found nothing, the login bounced back with
        // errors, and the session stayed anonymous, which broke the
        // subdomain checkout (bookings.guest_id was null, V14a 500).
        // A platform Guest belongs to a vendor site when they have a stay
        // there (or their hotel_id matches); guests carry no owner_id
        // column, so the stay is the scope. Unified 2026-11-13:
        // self-registrations now write Guest (see register()), so they
        // log in here; legacy GuestAccount rows were merged into guests.
        $guest = Guest::where(function ($q) use ($login) {
            $q->where('email', $login)->orWhere('mobile', $login);
        })
            ->where(function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId)
                    ->orWhereHas('bookings', fn ($b) => $b->where('hotel_id', $hotelId));
            })
            ->first();

        if (!$guest || !$guest->status || !Hash::check($credentials['password'], $guest->password)) {
            return back()->withErrors([
                'login' => 'Invalid credentials or account inactive',
            ])->onlyInput('login');
        }

        Auth::guard('guest')->login($guest, $request->boolean('remember'));

        // A room selection stashed before login becomes a real pending
        // booking now, and the guest lands on its checkout page instead
        // of the dashboard. No pending selection: the old landing.
        // NOTE: redirect by path, not route('guest.booking.checkout'):
        // that name is also on POST /guest/booking/check-out/{id}
        // (registered later, so it owns the name) and generating it
        // without an id throws UrlGenerationException.
        if (BookingController::resumePendingSelection($guest)) {
            return redirect('/booking/checkout');
        }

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
        // One name field, no password confirmation: the guest record
        // stores a single name, and the extra field was the only thing
        // standing between a guest and their booking.
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email'],
            'phone' => 'nullable|string|max:20',
            'password' => ['required', PasswordRule::defaults()],
        ]);

        $hotelId = $this->vendorContext->getHotelId();

        // Unified identity (2026-11-13): registration writes the Guest
        // row the `guest` guard resolves — never GuestAccount (the old
        // code wrote GuestAccount then logged it into the guard, whose
        // provider resolves Guest, so the account could never log in).
        // An in-house Guest row created at check-in for this email has
        // no password yet; registration claims it instead of duplicating.
        $existing = Guest::where('email', $validated['email'])
            ->where('hotel_id', $hotelId)
            ->first();

        if ($existing && $existing->password) {
            return back()->withErrors([
                'email' => 'An account with this email already exists. Please log in.',
            ])->onlyInput('email');
        }

        $name = trim($validated['name']);

        if ($existing) {
            $existing->update([
                'name' => $name,
                'password' => Hash::make($validated['password']),
                'mobile' => $validated['phone'] ?? $existing->mobile,
                'status' => true,
            ]);
            $guest = $existing;
        } else {
            $guest = Guest::create([
                'name' => $name,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'mobile' => $validated['phone'] ?? null,
                'hotel_id' => $hotelId,
                'status' => true,
            ]);
        }

        Auth::guard('guest')->login($guest);

        // Same resume as login: a stashed selection becomes a pending
        // booking and the guest lands on its checkout page.
        // (Path redirect, not route('guest.booking.checkout'): that
        // name is owned by POST /guest/booking/check-out/{id}.)
        if (BookingController::resumePendingSelection($guest)) {
            return redirect('/booking/checkout')->with('success', 'Registration successful! Welcome!');
        }

        return redirect()->route('guest.preview')->with('success', 'Registration successful! Welcome!');
    }

    public function showForgotPassword()
    {
        if (Auth::guard('guest')->check()) {
            return redirect()->route('guest.preview');
        }

        return view('vendor-sites.guest.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        Password::broker('guests')->sendResetLink($request->only('email'));

        // Same "link sent" state whether or not the address has an
        // account, so the form never confirms an address exists.
        return back()->with('status', 'sent');
    }

    // Group 10: $subdomain first — Laravel passes route params
    // positionally and the domain param precedes {token}.
    public function showResetForm($subdomain, $token)
    {
        return view('vendor-sites.guest.reset-password', [
            'token' => $token,
            'email' => request('email'),
        ]);
    }

    public function resetPassword(Request $request, $subdomain, $token)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => ['required', PasswordRule::defaults()],
        ]);

        // The broker's reset validator requires a matching
        // password_confirmation key even though the form has no
        // confirm field (same as register) — pass the password twice.
        $status = Password::broker('guests')->reset(
            [
                'email' => $request->email,
                'password' => $request->password,
                'password_confirmation' => $request->password,
                'token' => $token,
            ],
            function ($user, $password) {
                $user->forceFill(['password' => Hash::make($password)])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('vendor.guest.login')
                ->with('success', 'Password reset. Please log in with your new password.');
        }

        return back()->withErrors(['email' => __($status)])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('guest')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('vendor.home')->with('success', 'Logged out successfully');
    }
}
