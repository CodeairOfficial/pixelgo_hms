<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\VendorContext;
use App\Models\VendorWebsite;
use Illuminate\Support\Facades\View;

class VendorSiteMiddleware
{
    protected $vendorContext;

    public function __construct(VendorContext $vendorContext)
    {
        $this->vendorContext = $vendorContext;
    }

    public function handle(Request $request, Closure $next)
    {
        $vendorWebsite = $this->vendorContext->getWebsite();

        if (!$vendorWebsite) {
            return $next($request);
        }

        // Share website data globally for all vendor site views
        View::share('vendorWebsite', $vendorWebsite);
        View::share('websiteModules', $vendorWebsite->activeModules);

        // If there's an active module, share its context
        $activeModule = session('active_module_data');
        if ($activeModule) {
            View::share('activeModule', $activeModule);
            $request->merge(['active_module' => $activeModule->module]);
        }

        // Set default guard to allow guest auth if needed
        if ($vendorWebsite->require_guest_login) {
            config(['auth.defaults.guard' => 'guest']);
        }

        return $next($request);
    }
}
