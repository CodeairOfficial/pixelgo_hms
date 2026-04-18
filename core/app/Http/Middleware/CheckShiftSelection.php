<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckShiftSelection
{
    public function handle(Request $request, Closure $next)
    {
        $owner = authOwner();
        
        // If they are not logged in, or are Super Vendor (parent_id == 0), bypass.
        if (!$owner || $owner->parent_id == 0) {
            return $next($request);
        }

        // If they are trying to access the shift selection or logout routes, let them through
        if ($request->routeIs('owner.shift.select') || $request->routeIs('owner.shift.start') || $request->routeIs('owner.logout')) {
            return $next($request);
        }

        // If no active shift hotel is set in session, redirect to shift selection
        if (!session()->has('active_hotel_id')) {
            return redirect()->route('owner.shift.select');
        }

        return $next($request);
    }
}
