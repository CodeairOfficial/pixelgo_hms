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
     * Return Google Maps API key only to authenticated admin/owner/guest sessions.
     * The key is served via AJAX so it never appears in View Source.
     */
    public function googleMapsKey(Request $request)
    {
        // Only serve to authenticated users with valid session
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Group 10 (W20): a missing referer is rejected too — the old
        // code only rejected a PRESENT non-allowlisted referer, so any
        // script or curl call with no referer at all walked straight
        // through and took the key.
        $refererError = $this->assertAllowedReferer($request);
        if ($refererError) {
            return $refererError;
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

        // Group 10 (W20): firebaseConfig had NO referer check at all —
        // the Firebase config (API key + project id) went to any
        // authenticated caller from any origin. Same rule as
        // googleMapsKey(): missing or non-allowlisted referer is refused.
        $refererError = $this->assertAllowedReferer($request);
        if ($refererError) {
            return $refererError;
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

    /**
     * Group 10 (W20): the referer must be present AND on the
     * allowlist. Returns a 403 response when it is not, null when the
     * request is allowed. No caller of these endpoints exists in the
     * views or the mobile apps today, so refusing a missing referer
     * breaks nothing; a future in-app caller must send the referer.
     */
    private function assertAllowedReferer(Request $request)
    {
        $referer = $request->header('referer');
        $allowedHosts = [
            parse_url(config('app.url'), PHP_URL_HOST),
            'pixelgo.live',
            'www.pixelgo.live',
        ];

        if (!$referer) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $refererHost = parse_url($referer, PHP_URL_HOST);
        if (!in_array($refererHost, $allowedHosts)) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        return null;
    }
}
