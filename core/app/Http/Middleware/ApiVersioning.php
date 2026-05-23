<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Stamps API version metadata on every response so clients (esp. the Flutter app)
 * can detect deprecation status without a separate config call.
 *
 * Conventions:
 *   - `v1` is the canonical, supported version.
 *   - `legacy` is the un-prefixed `/api/...` route group; it stays alive for the
 *     Flutter app's existing endpoints but is deprecated and will be removed at the
 *     sunset date below.
 */
class ApiVersioning
{
    private const CANONICAL_VERSION = 'v1';

    private const SUNSET_DATES = [
        'legacy' => '2027-06-30',
        'v1'     => null,
        'v2'     => null,
    ];

    public function handle(Request $request, Closure $next, string $version = 'v1')
    {
        $request->attributes->set('api_version', $version);

        $response = $next($request);

        if ($response instanceof Response) {
            $response->headers->set('X-API-Version', $version);
            $deprecated = $this->isDeprecated($version);
            $response->headers->set('X-API-Deprecated', $deprecated ? 'true' : 'false');
            $sunset = $this->getSunsetDate($version);
            if ($sunset) {
                $response->headers->set('X-API-Sunset-Date', $sunset);
                if ($deprecated) {
                    // RFC 8594 Sunset header — clients/proxies can act on this.
                    $response->headers->set('Sunset', gmdate('D, d M Y H:i:s', strtotime($sunset)) . ' GMT');
                }
            }
            if ($deprecated) {
                $response->headers->set('Deprecation', 'true');
                $response->headers->set('Link', '</api/v1>; rel="successor-version"');
            }
        }

        return $response;
    }

    private function isDeprecated(string $version): bool
    {
        return $version !== self::CANONICAL_VERSION && $version !== 'v2';
    }

    private function getSunsetDate(string $version): ?string
    {
        return self::SUNSET_DATES[$version] ?? null;
    }
}
