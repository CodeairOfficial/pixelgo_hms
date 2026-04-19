<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\TenantCustomDomain;
use App\Models\VendorWebsite;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Config;
use App\Services\VendorContext;

class TenantCustomDomainMiddleware
{
    protected $vendorContext;

    public function __construct(VendorContext $vendorContext)
    {
        $this->vendorContext = $vendorContext;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();
        $mainDomain = parse_url(config('app.url'), PHP_URL_HOST);

        // Skip if it's the main domain
        if ($host === $mainDomain) {
            return $next($request);
        }

        $hotelId = null;

        // 1. Check Custom Domain (Cloudflare)
        $customDomain = TenantCustomDomain::where('custom_domain', $host)
            ->whereIn('verification_status', ['verified', 'active'])
            ->first();

        if ($customDomain) {
            $hotelId = $customDomain->hotel_id;
        } else {
            // 2. Check Subdomain
            if (str_ends_with($host, '.' . $mainDomain)) {
                $subdomain = substr($host, 0, -strlen('.' . $mainDomain));
                
                $vendorWebsite = VendorWebsite::where('subdomain', $subdomain)->first();
                
                if ($vendorWebsite) {
                    $hotelId = $vendorWebsite->hotel_id;
                }
            }
        }

        if ($hotelId) {
            $response = $this->setTenantContext($request, $hotelId);
            if ($response) {
                return $response;
            }
        }

        return $next($request);
    }

    protected function setTenantContext(Request $request, $hotelId)
    {
        // Fetch Hotel with VendorWebsite and other relations
        $hotel = \App\Models\Hotel::with(['vendorWebsite.template', 'owner.plan', 'setting'])->find($hotelId);

        if ($hotel && $hotel->vendorWebsite) {
            
            // Check Guest Site Logic
            $plan = $hotel->owner->plan;
            $setting = $hotel->setting;
            
            $allowGuestSite = ($plan && $plan->allow_guest_site) && ($setting && $setting->guest_site_enabled);
            
            if (!$allowGuestSite) {
                // If guest site is disabled, we allow owner routes (login, dashboard, etc.) to proceed
                // but block frontend/guest routes and show login page instead.
                if (!$request->is('owner*') && !$request->is('admin*') && !$request->is('reseller*')) {
                    // Return Login View
                    $pageTitle = 'Vendor Login';
                    return response()->view('owner.auth.login', compact('pageTitle'));
                }
            }

            // Set Vendor Context
            $this->vendorContext->setContext($hotel->vendorWebsite);

            // Share with all views
            View::share('currentHotel', $hotel);
            View::share('vendorWebsite', $hotel->vendorWebsite);
            
            // Put in request for Controllers
            $request->merge([
                'current_hotel' => $hotel,
                'vendor_website' => $hotel->vendorWebsite
            ]);

            // Set Theme View Path
            $theme = $hotel->vendorWebsite->template ? $hotel->vendorWebsite->template->slug : 'basic';
            
            // Register theme view namespace
            // usage: view('theme::home')
            View::addNamespace('theme', resource_path("views/templates/{$theme}"));
            
            // Also share theme data
            View::share('currentTheme', $theme);
            
            // Set session for ActiveTemplate helper fallback
            session()->put('template', $theme);
        }
        
        return null;
    }
}
