<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Booking;

class EnsureActiveBooking
{
    public function handle(Request $request, Closure $next)
    {
        $bid = session()->get('guest_active_booking_id');
        if (!$bid) {
            return redirect()->route('home')->withErrors(['booking' => 'Active booking required']);
        }
        $exists = Booking::currentOwner()->active()->where('id', $bid)->exists();
        if (!$exists) {
            session()->forget('guest_active_booking_id');
            session()->forget('guest_active_booking_number');
            return redirect()->route('home')->withErrors(['booking' => 'Active booking required']);
        }
        return $next($request);
    }
}

