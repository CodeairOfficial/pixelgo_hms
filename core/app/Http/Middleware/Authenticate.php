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
            if (app()->bound(\App\Services\VendorContext::class)) {
                return route('vendor.login');
            }
            if (currentAuth()['type'] == 'owner') {
                return route('owner.login');
            } else {
                return route('home');
            }
        }
    }
}
