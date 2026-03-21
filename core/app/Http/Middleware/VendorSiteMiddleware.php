<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\VendorContext;
use App\Models\VendorWebsite;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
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
        $host = $request->getHost();
        
        // Skip for main domain (configure this in .env or config)
        $mainDomain = config('app.url'); 
        $mainDomainHost = parse_url($mainDomain, PHP_URL_HOST) ?? $mainDomain;
        
        if ($host === $mainDomainHost || $host === 'localhost' || $host === '127.0.0.1') {
             // Optional: check for subdomain on localhost for testing, e.g. hotel1.localhost
             // For now, let's assume if it's localhost/127.0.0.1 it is NOT a vendor site unless we implement specific logic
             // But if the user is accessing via a custom domain or subdomain that points here:
        }

        // 1. Check for Custom Domain
        $website = Cache::remember("vendor_site_custom_{$host}", 60, function () use ($host) {
            return VendorWebsite::where('custom_domain', $host)
                ->where('is_active', true)
                ->where('is_domain_verified', true)
                ->with(['owner.plan', 'hotel.setting'])
                ->first();
        });

        // 2. Check for Subdomain
        if (!$website) {
             // Extract subdomain. Assuming app.com, then subdomain.app.com
             // This logic depends on the main domain configuration.
             // For simplicity, let's look up by subdomain if the host ends with our main domain.
             // Or better, just check if the host matches any subdomain record + main domain suffix.
             // A more robust way is to strip the main domain and see what's left.
             
             // Simplified for this implementation:
             // We'll search for the full host or just the subdomain part if we know the main domain.
             // Let's assume we store just the "slug" in subdomain field.
             
             $parts = explode('.', $host);
             $subdomain = $parts[0]; // simplistic
             
             $website = Cache::remember("vendor_site_sub_{$subdomain}", 60, function () use ($subdomain) {
                return VendorWebsite::where('subdomain', $subdomain)
                    ->where('is_active', true)
                    ->with(['owner.plan', 'hotel.setting'])
                    ->first();
             });
        }

        if ($website) {
            // Check if Guest Site is Enabled (Plan & Setting)
            $plan = $website->owner->plan;
            $setting = $website->hotel->setting;
            
            $isEnabled = ($plan && $plan->allow_guest_site) && ($setting && $setting->guest_site_enabled);
            
            if (!$isEnabled) {
                 // Redirect to Vendor Login
                 // We use the main domain login URL to avoid loops or dead ends
                 // If the current domain is a custom domain, we might want to redirect to the main domain
                 // But simply redirecting to route('owner.login') might keep the domain.
                 // Let's try redirecting to the named route.
                 return redirect()->route('owner.login');
            }

            // Set Context
            $this->vendorContext->setContext($website);
            
            // Share with all views
            View::share('vendorWebsite', $website);
            View::share('vendorOwner', $website->owner);
            View::share('vendorHotel', $website->hotel);
            
            // Update Config for Filesystem/Mail if needed (Tenant isolation)
            // Config::set('app.name', $website->seo_title ?? $website->hotel->name);
            
            config(['auth.defaults.guard' => 'guest']);
            config(['auth.guards.web' => config('auth.guards.guest')]);

            return $next($request);
        }

        // If not a vendor site, proceed as normal (or 404 if we want to enforce strict routing? 
        // No, this middleware likely wraps a group of routes or is global. 
        // If it's global, we just proceed. If the route group requires a vendor, we should check that.)
        
        return $next($request);
    }
}
