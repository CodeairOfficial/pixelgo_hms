<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use App\Models\VendorWebsite;
use App\Services\VendorContext;

class GuestDomainMiddleware
{
    protected $vendorContext;

    public function __construct(VendorContext $vendorContext)
    {
        $this->vendorContext = $vendorContext;
    }

    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();
        $website = null;

        // 1. Check Custom Domain
        $website = VendorWebsite::where('custom_domain', $host)
            ->where('is_active', true)
            ->where('is_domain_verified', true)
            ->with(['owner', 'hotel', 'template'])
            ->first();

        // 2. Check Subdomain if not found
        if (!$website) {
            // Extract subdomain from host
            // Assuming structure: subdomain.maindomain.com
            // We can match the 'subdomain' column against the first part of the host
            // OR check if the host *starts with* the subdomain + dot
            
            // Heuristic: Try to find a website where the host starts with the subdomain.
            // But 'subdomain' column usually stores just the name 'hotel1'.
            // So we need to match 'hotel1' from 'hotel1.app.com'.
            
            // To be safe, let's try splitting by dot.
            $parts = explode('.', $host);
            $subdomain = $parts[0];
            
            // Only proceed if it looks like a subdomain (at least 2 parts, usually 3 for sub.domain.com or localhost)
            // On localhost it might be 'hotel.localhost' (2 parts).
            
            if (count($parts) >= 2) {
                $website = VendorWebsite::where('subdomain', $subdomain)
                    ->where('domain_type', 'subdomain')
                    ->where('is_active', true)
                    ->with(['owner', 'hotel', 'template'])
                    ->first();
            }
        }

        if ($website) {
            // Set Vendor Context
            $this->vendorContext->setContext($website);

            // Same root fix as TenantCustomDomainMiddleware (Group 10):
            // route('vendor.*') generation needs {subdomain}, which a
            // non-domain-grouped web.php request never supplies — without
            // this, every vendor link in the rendered page 500d with
            // "Missing required parameter: subdomain" (e.g. /offers).
            if ($website->subdomain) {
                URL::defaults(['subdomain' => $website->subdomain]);
            }
            
            // Enforce Unified Ultra-Luxury Gold Theme as default for all vendor websites
            session()->put('template', 'vendor-sites');

            // Set Hotel Setting in Session (Legacy support & Helpers)
            if ($website->hotel && $website->hotel->setting) {
                session()->put('hotelSetting', $website->hotel->setting);
            }
             
            // Set Owner ID (Legacy support)
            $tenantOwnerId = $website->owner ? ($website->owner->parent_id ? $website->owner->parent_id : $website->owner->id) : $website->owner_id;
            session()->put('tenant_owner_id', $tenantOwnerId);
            
            // Set Active Hotel ID (Legacy support)
            $activeHotelId = $website->hotel_id ?? \App\Models\Hotel::where('owner_id', $tenantOwnerId)->value('id') ?? 1;
            session()->put('active_hotel_id', $activeHotelId);

            // Check if Guest Site is Enabled
            if ($website->hotel && $website->hotel->setting && !$website->hotel->setting->guest_site_enabled) {
                 $pageTitle = 'Vendor Login';
                 return response()->view('owner.auth.login', compact('pageTitle'));
            }
        }

        return $next($request);
    }
}
