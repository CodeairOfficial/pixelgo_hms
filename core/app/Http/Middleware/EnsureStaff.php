<?php

namespace App\Http\Middleware;

use App\Models\Owner;
use App\Services\Authorization\TenantAuthorizationService;
use Closure;
use Illuminate\Http\Request;

class EnsureStaff
{
    public function __construct(private readonly TenantAuthorizationService $authz)
    {
    }

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user) {
            abort(401);
        }

        if (!$user instanceof Owner || $this->authz->isPrimaryOwner($user)) {
            abort(403, 'Staff access required.');
        }

        if (!$this->authz->isActiveAccount($user)) {
            abort(403, 'Your staff account is inactive or employment access has been revoked.');
        }

        return $next($request);
    }
}
