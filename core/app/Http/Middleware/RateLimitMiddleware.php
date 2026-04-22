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
        $ip = $request->ip();
        $userId = $request->user()?->id ?? 'guest';
        
        // Define rate limits for different endpoint categories
        $limits = $this->getRateLimits($path);
        
        foreach ($limits as $limitKey => $limitConfig) {
            $key = $this->resolveRateLimitKey($ip, $userId, $limitKey);
            
            $executed = RateLimiter::attempt(
                $key,
                $limitConfig['maxAttempts'],
                function () {
                    // Rate limit not exceeded
                },
                $limitConfig['decayMinutes'] * 60
            );

            if (!$executed) {
                return $this->buildRateLimitResponse($limitKey, $limitConfig['maxAttempts'], $limitConfig['decayMinutes']);
            }
        }

        return $next($request);
    }

    /**
     * Get rate limits based on the request path.
     */
    protected function getRateLimits(string $path): array
    {
        $limits = [];
        
        // Authentication endpoints - strictest limits
        if (str_contains($path, 'login') || str_contains($path, 'auth')) {
            $limits['auth'] = [
                'maxAttempts' => 5,  // 5 attempts
                'decayMinutes' => 15, // per 15 minutes
            ];
        }
        
        // Password reset endpoints
        if (str_contains($path, 'password') || str_contains($path, 'reset')) {
            $limits['password_reset'] = [
                'maxAttempts' => 3,  // 3 attempts
                'decayMinutes' => 60, // per hour
            ];
        }
        
        // Registration endpoints
        if (str_contains($path, 'register')) {
            $limits['registration'] = [
                'maxAttempts' => 10,  // 10 attempts
                'decayMinutes' => 60,  // per hour
            ];
        }
        
        // Payment endpoints
        if (str_contains($path, 'payment') || str_contains($path, 'checkout') || str_contains($path, 'deposit')) {
            $limits['payment'] = [
                'maxAttempts' => 20,  // 20 attempts
                'decayMinutes' => 10, // per 10 minutes
            ];
        }
        
        // Booking endpoints
        if (str_contains($path, 'booking') || str_contains($path, 'reservation')) {
            $limits['booking'] = [
                'maxAttempts' => 30,  // 30 attempts
                'decayMinutes' => 5,  // per 5 minutes
            ];
        }
        
        // API endpoints (general)
        if (str_contains($path, 'api/')) {
            $limits['api_general'] = [
                'maxAttempts' => 100, // 100 requests
                'decayMinutes' => 1,  // per minute
            ];
        }
        
        // Default rate limit for all other endpoints
        if (empty($limits)) {
            $limits['default'] = [
                'maxAttempts' => 60,  // 60 requests
                'decayMinutes' => 1,  // per minute
            ];
        }
        
        return $limits;
    }

    /**
     * Resolve rate limit key.
     */
    protected function resolveRateLimitKey(string $ip, string $userId, string $limitKey): string
    {
        return "rate_limit:{$limitKey}:{$userId}:{$ip}";
    }

    /**
     * Build rate limit response.
     */
    protected function buildRateLimitResponse(string $limitKey, int $maxAttempts, int $decayMinutes): Response
    {
        $retryAfter = RateLimiter::availableIn("rate_limit:{$limitKey}:" . request()->ip());
        
        $message = match($limitKey) {
            'auth' => 'Too many login attempts. Please try again in ' . ceil($retryAfter / 60) . ' minutes.',
            'password_reset' => 'Too many password reset attempts. Please try again in ' . ceil($retryAfter / 60) . ' minutes.',
            'registration' => 'Too many registration attempts. Please try again in ' . ceil($retryAfter / 60) . ' minutes.',
            'payment' => 'Too many payment requests. Please try again in ' . ceil($retryAfter / 60) . ' minutes.',
            'booking' => 'Too many booking requests. Please try again in ' . ceil($retryAfter / 60) . ' minutes.',
            default => 'Too many requests. Please try again in ' . ceil($retryAfter / 60) . ' minutes.',
        };
        
        if (request()->expectsJson() || request()->is('api/*')) {
            return response()->json([
                'remark' => 'rate_limit_exceeded',
                'status' => 'error',
                'message' => ['error' => $message],
                'data' => [
                    'retry_after' => $retryAfter,
                    'limit' => $maxAttempts,
                    'period' => $decayMinutes . ' minutes'
                ]
            ], 429);
        }
        
        return response()->view('errors.429', [
            'message' => $message,
            'retryAfter' => $retryAfter
        ], 429);
    }
}