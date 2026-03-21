<?php

namespace App\Http\Middleware;

use Closure;
use Carbon\Carbon;

class OwnerValidity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $owner = getParentOwner();
        $paymentDeadline = null;

        if ($owner && $owner->expire_at !== null) {
            // Ensure expire_at is parsed and grace_days is cast to int
            $paymentDeadline = Carbon::parse($owner->expire_at)->addDays((int) $owner->grace_days);
        }

        if ($paymentDeadline !== null && now() >= $paymentDeadline) {
            if (!authOwner()->parent_id) {
                $message = authOwner()
                    ->deposits()
                    ->where('pay_for', 'subscription')
                    ->latest()
                    ->first()?->status ?? 'Your subscription has expired.';

                $notify[] = ['error', $message];
                return to_route('owner.dashboard')->withNotify($notify);
            }

            $notify[] = ['error', 'Unauthorized action'];
            return to_route('owner.dashboard')->withNotify($notify);
        }

        return $next($request);
    }
}
