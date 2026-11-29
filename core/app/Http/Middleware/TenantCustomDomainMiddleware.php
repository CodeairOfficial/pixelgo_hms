<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\TenantCustomDomain;
use App\Models\VendorWebsite;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;
use App\Services\VendorContext;

class TenantCustomDomainMiddleware
{
    protected $vendorContext;

    public function __construct(VendorContext $vendorContext)
    {
        $this->vendorContext = $vendorContext;
    }

    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost();
        $mainDomain = parse_url(config('app.url'), PHP_URL_HOST);

        if ($host === $mainDomain) {
            return $next($request);
        }

        $vendorWebsite = null;

        // 1. Check Custom Domain (Cloudflare)
        $customDomain = TenantCustomDomain::where('custom_domain', $host)
            ->whereIn('verification_status', ['verified', 'active'])
            ->first();

        if ($customDomain) {
            $vendorWebsite = VendorWebsite::where('owner_id', $customDomain->vendor_id)
                ->with(['template', 'owner.plan', 'activeModules'])
                ->active()
                ->first();
        } else {
            // 2. Check Subdomain
            if (str_ends_with($host, '.' . $mainDomain)) {
                $subdomain = substr($host, 0, -strlen('.' . $mainDomain));
            } else {
                // Fallback for hosts that are neither a registered custom
                // domain nor a .{mainHost} subdomain — e.g.
                // grandindian.localhost when APP_URL host is 127.0.0.1.
                // Treat the first label as the subdomain (same heuristic
                // as GuestDomainMiddleware). If no website has that
                // subdomain, $vendorWebsite stays null and the request
                // passes through exactly as before.
                $parts = explode('.', $host);
                $subdomain = count($parts) >= 2 ? $parts[0] : null;
            }

            if ($subdomain) {
                // Group 10: route('vendor.*') generation never fills
                // {subdomain} from the current request (Laravel only uses
                // explicit args or URL::defaults), so without this every
                // vendor link in every blade 500d with "Missing required
                // parameter: subdomain". Set it once per request here.
                URL::defaults(['subdomain' => $subdomain]);

                $vendorWebsite = VendorWebsite::where('subdomain', $subdomain)
                    ->with(['template', 'owner.plan', 'activeModules'])
                    ->active()
                    ->first();
            }
        }

        if ($vendorWebsite) {
            $response = $this->setTenantContext($request, $vendorWebsite);
            if ($response) {
                return $response;
            }
        }

        return $next($request);
    }

    protected function setTenantContext(Request $request, VendorWebsite $vendorWebsite)
    {
        $plan = $vendorWebsite->owner->plan;
        $allowGuestSite = ($plan && $plan->allow_guest_site);

        if (!$allowGuestSite) {
            if (!$request->is('owner*') && !$request->is('admin*') && !$request->is('reseller*')) {
                $pageTitle = 'Vendor Login';
                // Group 10: this view is returned from inside the
                // middleware, BEFORE ShareErrorsFromSession runs, so the
                // @error directives in owner/auth/login.blade.php 500d
                // on undefined $errors. Share an empty bag so the login
                // form renders instead of a 500.
                View::share('errors', new \Illuminate\Support\ViewErrorBag());
                // Gate (2026-11-12): this view extends
                // Template::layouts.frontend, but ActiveTemplateMiddleware
                // (which registers the Template namespace) runs AFTER this
                // middleware in the web group, so the login wall 500d with
                // "No hint path defined for [Template]". Register the
                // namespace here too; activeTemplateName() falls back to
                // the system default template at this point (no vendor
                // context, session or auth yet).
                View::addNamespace('Template', resource_path('views/templates/'.activeTemplateName()));
                return response()->view('owner.auth.login', compact('pageTitle'));
            }
        }

        // Determine active module from URL segment
        $activeModule = $this->resolveActiveModule($request, $vendorWebsite);

        // Set Vendor Context
        $this->vendorContext->setContext($vendorWebsite);

        // Same root fix as the subdomain branch above (Group 10): a
        // custom-domain request has no {subdomain} in its route params,
        // so without this every route('vendor.*') call in the rendered
        // page 500d with "Missing required parameter: subdomain".
        if ($vendorWebsite->subdomain) {
            URL::defaults(['subdomain' => $vendorWebsite->subdomain]);
        }

        // Share core data with all views
        View::share('currentWebsite', $vendorWebsite);
        View::share('vendorWebsite', $vendorWebsite);
        View::share('websiteModules', $vendorWebsite->activeModules);
        View::share('activeModule', $activeModule);

        if ($activeModule && $activeModule->hotel) {
            View::share('currentHotel', $activeModule->hotel);
        }

        $request->merge([
            'vendor_website' => $vendorWebsite,
            'active_module' => $activeModule?->module,
            'active_hotel' => $activeModule?->hotel,
        ]);

        // Set Theme View Path
        $theme = $vendorWebsite->template ? $vendorWebsite->template->slug : 'basic';

        if (is_dir(resource_path("views/templates/{$theme}"))) {
            View::addNamespace('theme', resource_path("views/templates/{$theme}"));
        } else {
            View::addNamespace('theme', resource_path("views/templates/basic"));
        }

        View::share('currentTheme', $theme);
        session()->put('template', $theme);
        session()->put('vendor_website_id', $vendorWebsite->id);

        return null;
    }

    protected function resolveActiveModule(Request $request, VendorWebsite $vendorWebsite)
    {
        $segments = $request->segments();

        if (empty($segments)) {
            return $vendorWebsite->activeModules()->first();
        }

        $firstSegment = strtolower($segments[0]);

        $module = $vendorWebsite->activeModules()
            ->where(function ($q) use ($firstSegment) {
                $q->where('module', $firstSegment)
                    ->orWhere('section_slug', $firstSegment);
            })
            ->first();

        return $module ?: $vendorWebsite->activeModules()->first();
    }
}
