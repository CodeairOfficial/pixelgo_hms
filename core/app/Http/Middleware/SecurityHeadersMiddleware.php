<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $request->header('Origin') ?: '*';

        // Preflight OPTIONS for API
        if ($request->isMethod('OPTIONS') && ($request->is('api/*') || $request->is('api'))) {
            return response('', 204, [
                'Access-Control-Allow-Origin' => $origin,
                'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, PATCH, OPTIONS',
                'Access-Control-Allow-Headers' => $request->header('Access-Control-Request-Headers') ?: '*',
                'Access-Control-Allow-Credentials' => 'true',
                'Access-Control-Max-Age' => '86400',
            ]);
        }

        $response = $next($request);

        // Add CORS for API responses
        if ($request->is('api/*') || $request->is('api')) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', $request->header('Access-Control-Request-Headers') ?: '*');
            $response->headers->set('Access-Control-Allow-Credentials', 'true');
        }

        // Add security headers to the response
        $this->addSecurityHeaders($request, $response);

        return $response;
    }

    /**
     * Add security headers to the response.
     */
    protected function addSecurityHeaders(Request $request, Response $response): void
    {
        // Content Security Policy (CSP)
        $csp = $this->buildContentSecurityPolicy($request);
        $response->headers->set('Content-Security-Policy', $csp);
        
        // HTTP Strict Transport Security (HSTS) - for HTTPS
        if ($this->isSecureRequest($request)) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }
        
        // X-Content-Type-Options
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        
        // Referrer-Policy
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        
        // Permissions-Policy
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
        
        // X-XSS-Protection
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        
        // Sensitive pages receive DENY for X-Frame-Options and anti-caching
        if ($this->isSensitivePage($request)) {
            $response->headers->set('X-Frame-Options', 'DENY');
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        } else {
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        }
    }

    /**
     * Build Content Security Policy string.
     */
    protected function buildContentSecurityPolicy($request): string
    {
        // Brand origins come from config (APP_BRAND_URL), not a
        // hardcoded host: the API subdomain and the wss wildcard
        // follow the brand host.
        $brandHost = parse_url((string) config('app.brand_url', 'https://pixelgo.live'), PHP_URL_HOST) ?: 'pixelgo.live';

        $directives = [
            "default-src 'self'",
            // Razorpay Checkout is the app's own payment flow: checkout.js,
            // the modal iframe and its API calls must be allowed, otherwise
            // the vendor-site payment page can never open the modal in a
            // real browser (2026-11-13 §33b: script-src + frame-src blocked it).
            // Google Maps JS API: the key is fetched via /secure-config and the
            // script injected from google-maps.js — without maps.googleapis.com
            // here the script is CSP-blocked and Maps never loads on any page.
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://code.jquery.com https://cdnjs.cloudflare.com https://checkout.razorpay.com https://api.razorpay.com https://maps.googleapis.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com",
            "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com",
            "img-src 'self' data: https: http:",
            // FCM web push: the Firebase JS SDK mints its token via
            // fcmregistrations.googleapis.com + firebaseinstallations.googleapis.com.
            // Without these hosts here, connect-src blocks those fetches in ANY
            // browser and messaging.getToken() can never succeed (2026-11-15 FCM test).
            "connect-src 'self' https://api.{$brandHost} wss://*.{$brandHost} https://checkout.razorpay.com https://api.razorpay.com https://maps.googleapis.com https://fcmregistrations.googleapis.com https://firebaseinstallations.googleapis.com",
            "frame-src 'self' https://checkout.razorpay.com https://api.razorpay.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];

        // upgrade-insecure-requests only on HTTPS. On a plain-HTTP stack it
        // rewrites every form target to https:, and form-action 'self' then
        // blocks the submission (page origin http vs target https) — no form
        // on the site can submit at all (2026-11-13 §33b: guest login POST
        // blocked client-side). On the live HTTPS server this is a no-op.
        if ($this->isSecureRequest($request)) {
            $directives[] = "upgrade-insecure-requests";
        }

        return implode('; ', $directives);
    }

    /**
     * Check if the request is secure (HTTPS).
     */
    protected function isSecureRequest(Request $request): bool
    {
        return $request->isSecure() || $request->header('X-Forwarded-Proto') === 'https';
    }

    /**
     * Check if the current page is sensitive (login, admin, payment, etc.).
     */
    protected function isSensitivePage(Request $request): bool
    {
        $path = $request->path();
        
        $sensitivePaths = [
            'login',
            'register',
            'password',
            'admin',
            'vendor',
            'user/dashboard',
            'payment',
            'checkout',
            'booking',
            'api/auth',
            'api/payment',
        ];

        foreach ($sensitivePaths as $sensitivePath) {
            if (str_contains($path, $sensitivePath)) {
                return true;
            }
        }

        return false;
    }
}