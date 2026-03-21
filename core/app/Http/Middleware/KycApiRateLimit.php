<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class KycApiRateLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $this->resolveRequestSignature($request);
        
        // Different rate limits for different operations
        $limits = $this->getRateLimits($request);
        
        foreach ($limits as $limitKey => $limit) {
            $executed = RateLimiter::attempt(
                $key . ':' . $limitKey,
                $limit['maxAttempts'],
                function () {
                    // This closure is executed if the rate limit is not exceeded
                },
                $limit['decayMinutes'] * 60
            );

            if (!$executed) {
                return $this->buildResponse($key . ':' . $limitKey, $limit['maxAttempts'], $limit['decayMinutes']);
            }
        }

        return $next($request);
    }

    /**
     * Resolve the request signature for rate limiting.
     */
    protected function resolveRequestSignature(Request $request): string
    {
        $userId = $request->user()?->id ?? 'guest';
        $ip = $request->ip();
        
        return "kyc_api:{$userId}:{$ip}";
    }

    /**
     * Get rate limits based on the request.
     */
    protected function getRateLimits(Request $request): array
    {
        $method = $request->method();
        $path = $request->path();

        // Bulk operations have stricter limits
        if (str_contains($path, '/bulk')) {
            return [
                'bulk' => [
                    'maxAttempts' => 5,
                    'decayMinutes' => 60, // 5 requests per hour
                ]
            ];
        }

        // Webhook operations have moderate limits
        if (str_contains($path, '/webhooks')) {
            return [
                'webhook' => [
                    'maxAttempts' => 30,
                    'decayMinutes' => 60, // 30 requests per hour
                ]
            ];
        }

        // File upload operations (POST/PUT with files) have stricter limits
        if (in_array($method, ['POST', 'PUT']) && $request->hasFile('id_proof_front_image', 'id_proof_back_image')) {
            return [
                'upload' => [
                    'maxAttempts' => 20,
                    'decayMinutes' => 60, // 20 uploads per hour
                ]
            ];
        }

        // Write operations (POST, PUT, DELETE)
        if (in_array($method, ['POST', 'PUT', 'DELETE'])) {
            return [
                'write' => [
                    'maxAttempts' => 60,
                    'decayMinutes' => 60, // 60 writes per hour
                ]
            ];
        }

        // Read operations (GET)
        return [
            'read' => [
                'maxAttempts' => 300,
                'decayMinutes' => 60, // 300 reads per hour
            ]
        ];
    }

    /**
     * Build the rate limit response.
     */
    protected function buildResponse(string $key, int $maxAttempts, int $decayMinutes): Response
    {
        $retryAfter = RateLimiter::availableIn($key);
        
        return response()->json([
            'success' => false,
            'message' => 'Rate limit exceeded. Too many requests.',
            'error' => [
                'type' => 'rate_limit_exceeded',
                'max_attempts' => $maxAttempts,
                'window_minutes' => $decayMinutes,
                'retry_after_seconds' => $retryAfter,
                'retry_after_human' => $this->formatRetryAfter($retryAfter),
            ]
        ], 429, [
            'Retry-After' => $retryAfter,
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => 0,
            'X-RateLimit-Reset' => now()->addSeconds($retryAfter)->timestamp,
        ]);
    }

    /**
     * Format retry after time in human readable format.
     */
    protected function formatRetryAfter(int $seconds): string
    {
        if ($seconds < 60) {
            return "{$seconds} seconds";
        }
        
        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;
        
        if ($minutes < 60) {
            return $remainingSeconds > 0 
                ? "{$minutes} minutes and {$remainingSeconds} seconds"
                : "{$minutes} minutes";
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        return $remainingMinutes > 0 
            ? "{$hours} hours and {$remainingMinutes} minutes"
            : "{$hours} hours";
    }
}