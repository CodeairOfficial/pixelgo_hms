<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\TenantCustomDomain;
use App\Models\VendorWebsite;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\View;

class DomainMapping
{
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

        // 1. Check Custom Domain (Cloudflare)
        $customDomain = TenantCustomDomain::where('custom_domain', $host)
            ->where('verification_status', 'verified') // Or 'active', check your status enum
            ->first();

        if ($customDomain) {
            $this->setTenantContext($request, $customDomain->hotel_id);
            return $next($request);
        }

        // 2. Check Subdomain
        // Assuming subdomain format: {subdomain}.{mainDomain}
        if (str_ends_with($host, '.' . $mainDomain)) {
            $subdomain = substr($host, 0, -strlen('.' . $mainDomain));
            
            $vendorWebsite = VendorWebsite::where('subdomain', $subdomain)->first();
            
            if ($vendorWebsite) {
                $this->setTenantContext($request, $vendorWebsite->hotel_id);
                return $next($request);
            }
        }

        // If no tenant found but it's not main domain, maybe 404 or redirect to main
        // For now, let it proceed, maybe it's a generic route or will 404 later
        return $next($request);
    }

    protected function setTenantContext(Request $request, $hotelId)
    {
        // Fetch Hotel with VendorWebsite and other relations
        $hotel = \App\Models\Hotel::with(['vendorWebsite', 'owner'])->find($hotelId);

        if ($hotel && $hotel->vendorWebsite) {
            // Share with all views
            View::share('currentHotel', $hotel);
            View::share('vendorWebsite', $hotel->vendorWebsite);
            
            // Put in request for Controllers
            $request->merge([
                'current_hotel' => $hotel,
                'vendor_website' => $hotel->vendorWebsite
            ]);

            // Optional: Set theme view path if using themes
            // $theme = $hotel->vendorWebsite->template->slug ?? 'basic';
            // Config::set('view.paths', [resource_path("views/themes/{$theme}")]);
        }
    }
}
