<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->path();
        $ip = $request->ip() ?: '127.0.0.1';
        $user = $request->user();
        $userId = $user ? ($user->id ?? null) : null;

        // A5/T2: login and password-reset pages are safe GETs — only POST
        // submissions count against the auth throttle, so loading the
        // login form can never 429 it.
        if ($request->isMethodSafe() && (str_contains($path, 'login') || str_contains($path, 'auth') || str_contains($path, 'password') || str_contains($path, 'reset'))) {
            return $next($request);
        }

        $limits = $this->getRateLimits($path);
        
        foreach ($limits as $limitKey => $limitConfig) {
            $key = $this->resolveRateLimitKey($ip, $userId, $limitKey);
            $maxAttempts = $limitConfig['maxAttempts'];
            $decaySeconds = $limitConfig['decayMinutes'] * 60;
            
            if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
                $retryAfter = RateLimiter::availableIn($key);
                return $this->buildRateLimitResponse($request, $limitKey, $maxAttempts, $limitConfig['decayMinutes'], $retryAfter);
            }

            RateLimiter::hit($key, $decaySeconds);
        }

        return $next($request);
    }

    /**
     * Get rate limits based on the request path.
     */
    protected function getRateLimits(string $path): array
    {
        $limits = [];
        
        // Password reset endpoints
        if (str_contains($path, 'password') || str_contains($path, 'reset')) {
            $limits['password_reset'] = [
                'maxAttempts' => 3,
                'decayMinutes' => 60,
            ];
            return $limits;
        }

        // Authentication endpoints
        if (str_contains($path, 'login') || str_contains($path, 'auth')) {
            $limits['auth'] = [
                'maxAttempts' => 5,
                'decayMinutes' => 15,
            ];
            return $limits;
        }

        // Payment endpoints
        if (str_contains($path, 'payment') || str_contains($path, 'checkout') || str_contains($path, 'deposit')) {
            $limits['payment'] = [
                'maxAttempts' => 10,
                'decayMinutes' => 10,
            ];
            return $limits;
        }

        // Booking endpoints
        if (str_contains($path, 'booking') || str_contains($path, 'reservation')) {
            $limits['booking'] = [
                'maxAttempts' => 30,
                'decayMinutes' => 5,
            ];
            return $limits;
        }

        // API endpoints (general)
        if (str_contains($path, 'api/')) {
            $limits['api_general'] = [
                'maxAttempts' => 60,
                'decayMinutes' => 1,
            ];
            return $limits;
        }

        // Default rate limit
        $limits['default'] = [
            'maxAttempts' => 60,
            'decayMinutes' => 1,
        ];
        
        return $limits;
    }

    /**
     * Resolve rate limit key.
     */
    protected function resolveRateLimitKey(string $ip, $userId, string $limitKey): string
    {
        if ($userId) {
            return "rate_limit:{$ip}:{$userId}:{$limitKey}";
        }
        return "rate_limit:{$ip}:{$limitKey}";
    }

    /**
     * Build rate limit response. Web requests get the friendly 429 page
     * (resources/views/errors/429.blade.php); API/JSON requests keep JSON.
     */
    protected function buildRateLimitResponse(Request $request, string $limitKey, int $maxAttempts, int $decayMinutes, int $retryAfter = 60): Response
    {
        if (! $request->expectsJson() && ! $request->is('api/*')) {
            $response = response()->view('errors.429', ['retryAfter' => $retryAfter], 429);
        } else {
            $response = response()->json([
                'message' => 'Too Many Attempts',
                'retry_after' => $retryAfter,
            ], 429);
        }

        $response->headers->set('Retry-After', (string)$retryAfter);
        $response->headers->set('X-RateLimit-Limit', (string)$maxAttempts);

        return $response;
    }
}