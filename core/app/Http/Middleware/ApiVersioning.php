<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiVersioning
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $version
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $version = 'v1')
    {
        // Store the API version in the request for later use
        $request->attributes->set('api_version', $version);
        
        // Set the API version in response headers
        $response = $next($request);
        
        if ($response instanceof Response) {
            $response->headers->set('X-API-Version', $version);
            $response->headers->set('X-API-Deprecated', $this->isDeprecated($version) ? 'true' : 'false');
            $response->headers->set('X-API-Sunset-Date', $this->getSunsetDate($version));
        }
        
        return $response;
    }
    
    /**
     * Check if the API version is deprecated
     */
    private function isDeprecated(string $version): bool
    {
        $deprecatedVersions = ['v1']; // Mark v1 as deprecated when v2 is released
        return in_array($version, $deprecatedVersions);
    }
    
    /**
     * Get sunset date for deprecated versions
     */
    private function getSunsetDate(string $version): string
    {
        $sunsetDates = [
            'v1' => '2026-12-31', // v1 will be sunset on Dec 31, 2026
            'v2' => '2027-12-31', // v2 will be sunset on Dec 31, 2027
        ];
        
        return $sunsetDates[$version] ?? 'N/A';
    }
}