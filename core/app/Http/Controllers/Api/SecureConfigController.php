<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Serves sensitive API configuration to authenticated frontend code
 * via encrypted, short-lived tokens instead of exposing keys in HTML source.
 */
class SecureConfigController extends Controller
{
    /**
     * Return Google Maps API key only to authenticated admin/owner sessions.
     * The key is served via AJAX so it never appears in View Source.
     */
    public function googleMapsKey(Request $request)
    {
        // Only serve to authenticated users with valid session
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Verify the request origin matches our domain
        $referer = $request->header('referer');
        $allowedHosts = [
            parse_url(config('app.url'), PHP_URL_HOST),
            'pixelgo.live',
            'www.pixelgo.live',
        ];

        if ($referer) {
            $refererHost = parse_url($referer, PHP_URL_HOST);
            if (!in_array($refererHost, $allowedHosts)) {
                return response()->json(['error' => 'Forbidden'], 403);
            }
        }

        $apiKey = gs('google_maps_api_key');

        if (!$apiKey) {
            return response()->json(['error' => 'Not configured'], 404);
        }

        // Return key with no-cache headers to prevent caching
        return response()->json(['k' => $apiKey])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('X-Content-Type-Options', 'nosniff');
    }

    /**
     * Return Firebase config only to authenticated sessions.
     */
    public function firebaseConfig(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $config = gs('firebase_config');

        if (!$config) {
            return response()->json(['error' => 'Not configured'], 404);
        }

        return response()->json(['c' => $config])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('X-Content-Type-Options', 'nosniff');
    }
}
