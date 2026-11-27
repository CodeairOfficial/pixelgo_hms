<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            // E10 fix (2026-11-27): the old code checked
            // app()->bound(VendorContext::class), which is always true
            // (the singleton is registered in AppServiceProvider), so
            // every unauthenticated request was sent to the owner login,
            // including logged-out guests hitting /guest/dashboard.
            // Route by the requested path first, then by vendor context.
            if ($request->is('guest/*')) {
                return route('guest.login');
            }
            if ($request->is('admin/*')) {
                return route('admin.login');
            }
            if ($request->is('vendor/*')) {
                return route('owner.login');
            }
            if (app()->bound(\App\Services\VendorContext::class)
                && app(\App\Services\VendorContext::class)->isVendorSite()) {
                return route('owner.login');
            }
            if (currentAuth()['type'] == 'owner') {
                return route('owner.login');
            } else {
                return route('home');
            }
        }
    }
}
