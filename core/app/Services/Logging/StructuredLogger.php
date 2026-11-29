<?php

namespace App\Services\Logging;

use Illuminate\Support\Facades\Log;

/**
 * Emits structured operational logs with booking/payment correlation IDs
 * while redacting secrets, passwords, tokens, and payment signatures.
 */
class StructuredLogger
{
    private const REDACTED_KEYS = [
        'password',
        'password_confirmation',
        'secret',
        'api_secret',
        'webhook_secret',
        'token',
        'access_token',
        'authorization',
        'signature',
        'razorpay_signature',
        'x-razorpay-signature',
        'api_key',
    ];

    public static function info(string $event, array $context = []): void
    {
        Log::info($event, self::sanitize($context));
    }

    public static function warning(string $event, array $context = []): void
    {
        Log::warning($event, self::sanitize($context));
    }

    public static function error(string $event, array $context = []): void
    {
        Log::error($event, self::sanitize($context));
    }

    public static function sanitize(array $data): array
    {
        $clean = [];
        foreach ($data as $key => $value) {
            $lowerKey = strtolower((string) $key);
            $isSensitive = false;
            foreach (self::REDACTED_KEYS as $needle) {
                if (str_contains($lowerKey, $needle)) {
                    $isSensitive = true;
                    break;
                }
            }

            if ($isSensitive) {
                $clean[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $clean[$key] = self::sanitize($value);
            } else {
                $clean[$key] = $value;
            }
        }
        return $clean;
    }
}
