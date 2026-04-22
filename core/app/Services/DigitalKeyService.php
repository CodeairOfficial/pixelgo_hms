<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\DigitalKey;
use App\Models\DigitalKeyAccessLog;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DigitalKeyService
{
    /**
     * Generate digital keys for a booking.
     */
    public function generateKeysForBooking(Booking $booking, array $keyTypes = ['qr', 'mobile']): array
    {
        $keys = [];

        foreach ($keyTypes as $keyType) {
            try {
                $key = DigitalKey::generateForBooking($booking, $keyType);
                $keys[] = $key;
                
                Log::info('Digital key generated', [
                    'booking_id' => $booking->id,
                    'key_type' => $keyType,
                    'key_id' => $key->id,
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to generate digital key', [
                    'booking_id' => $booking->id,
                    'key_type' => $keyType,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $keys;
    }

    /**
     * Validate a digital key for room access.
     */
    public function validateKey(string $keyHash, int $roomId, array $context = []): array
    {
        $cacheKey = "digital_key_validation_{$keyHash}_{$roomId}";
        
        // Check cache first
        if (Cache::has($cacheKey)) {
            $cachedResult = Cache::get($cacheKey);
            if ($cachedResult['valid']) {
                return $cachedResult;
            }
        }

        $key = DigitalKey::where('key_hash', $keyHash)
            ->where('is_active', true)
            ->first();

        if (!$key) {
            $result = [
                'valid' => false,
                'message' => 'Invalid digital key',
                'failure_reason' => 'invalid_key',
            ];
            
            Cache::put($cacheKey, $result, 60); // Cache negative result for 1 minute
            return $result;
        }

        // Check if key is for the correct room
        if ($key->room_id != $roomId) {
            $log = $key->recordAccessAttempt(array_merge($context, [
                'access_method' => $context['access_method'] ?? 'unknown',
                'failure_reason' => 'wrong_room',
            ]));

            $result = [
                'valid' => false,
                'message' => 'This key is not valid for this room',
                'failure_reason' => 'wrong_room',
                'log_id' => $log->id,
            ];
            
            Cache::put($cacheKey, $result, 60);
            return $result;
        }

        // Check if key is valid
        if (!$key->isValid()) {
            $failureReason = $key->is_used ? 'already_used' : 
                            (!$key->is_active ? 'not_active' : 'expired');
            
            $log = $key->recordAccessAttempt(array_merge($context, [
                'access_method' => $context['access_method'] ?? 'unknown',
                'failure_reason' => $failureReason,
            ]));

            $result = [
                'valid' => false,
                'message' => $failureReason === 'expired' ? 'Digital key has expired' : 
                            ($failureReason === 'already_used' ? 'Key has already been used' : 'Key is not active'),
                'failure_reason' => $failureReason,
                'log_id' => $log->id,
            ];
            
            Cache::put($cacheKey, $result, 60);
            return $result;
        }

        // Key is valid - grant access
        $log = $key->recordAccessAttempt(array_merge($context, [
            'access_method' => $context['access_method'] ?? 'validated',
            'access_granted' => true,
        ]));

        $result = [
            'valid' => true,
            'message' => 'Access granted',
            'key_id' => $key->id,
            'booking_id' => $key->booking_id,
            'guest_id' => $key->guest_id,
            'room_id' => $key->room_id,
            'log_id' => $log->id,
            'guest_name' => $key->guest->name ?? null,
            'room_number' => $key->room->room_number ?? null,
            'valid_until' => $key->valid_until?->toIso8601String(),
        ];

        Cache::put($cacheKey, $result, 300); // Cache positive result for 5 minutes
        
        // Trigger room access event
        // event(new RoomAccessGranted($key, $log));

        return $result;
    }

    /**
     * Get digital keys for a guest.
     */
    public function getGuestKeys(Guest $guest, bool $activeOnly = true): array
    {
        $query = DigitalKey::where('guest_id', $guest->id)
            ->with(['booking', 'room'])
            ->orderBy('valid_until', 'desc');

        if ($activeOnly) {
            $query->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('valid_until')
                        ->orWhere('valid_until', '>', now());
                });
        }

        $keys = $query->get();

        return $keys->map(function ($key) {
            return [
                'id' => $key->id,
                'key_type' => $key->key_type,
                'key_value' => $this->maskKeyValue($key->key_value, $key->key_type),
                'key_hash' => $key->key_hash,
                'valid_from' => $key->valid_from?->toIso8601String(),
                'valid_until' => $key->valid_until?->toIso8601String(),
                'is_active' => $key->is_active,
                'is_used' => $key->is_used,
                'usage_count' => $key->usage_count,
                'booking' => $key->booking ? [
                    'id' => $key->booking->id,
                    'booking_reference' => $key->booking->booking_reference,
                    'check_in' => $key->booking->check_in?->toIso8601String(),
                    'check_out' => $key->booking->check_out?->toIso8601String(),
                ] : null,
                'room' => $key->room ? [
                    'id' => $key->room->id,
                    'room_number' => $key->room->room_number,
                    'room_type' => $key->room->roomType->name ?? null,
                ] : null,
            ];
        })->toArray();
    }

    /**
     * Mask key value for security.
     */
    private function maskKeyValue(string $value, string $type): string
    {
        if ($type === 'pin') {
            return '••••••';
        }

        if (strlen($value) > 8) {
            return substr($value, 0, 4) . '••••' . substr($value, -4);
        }

        return $value;
    }

    /**
     * Get access logs for a digital key.
     */
    public function getAccessLogs(int $keyId, int $limit = 50): array
    {
        $logs = DigitalKeyAccessLog::where('digital_key_id', $keyId)
            ->with(['digitalKey', 'guest', 'room'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return $logs->map(function ($log) {
            return [
                'id' => $log->id,
                'access_method' => $log->access_method,
                'access_method_formatted' => $log->access_method_formatted,
                'device_type' => $log->device_type,
                'ip_address' => $log->ip_address,
                'location' => $log->location,
                'access_granted' => $log->access_granted,
                'failure_reason' => $log->failure_reason_formatted,
                'created_at' => $log->created_at->toIso8601String(),
                'guest' => $log->guest ? [
                    'id' => $log->guest->id,
                    'name' => $log->guest->name,
                ] : null,
                'room' => $log->room ? [
                    'id' => $log->room->id,
                    'room_number' => $log->room->room_number,
                ] : null,
            ];
        })->toArray();
    }

    /**
     * Deactivate a digital key.
     */
    public function deactivateKey(int $keyId, string $reason = 'manual_deactivation'): bool
    {
        $key = DigitalKey::find($keyId);
        
        if (!$key) {
            return false;
        }

        $key->update([
            'is_active' => false,
            'metadata' => array_merge($key->metadata ?? [], [
                'deactivated_at' => now()->toIso8601String(),
                'deactivation_reason' => $reason,
            ]),
        ]);

        Log::info('Digital key deactivated', [
            'key_id' => $keyId,
            'reason' => $reason,
        ]);

        return true;
    }

    /**
     * Extend key validity.
     */
    public function extendValidity(int $keyId, \DateTime $newValidUntil): bool
    {
        $key = DigitalKey::find($keyId);
        
        if (!$key) {
            return false;
        }

        $key->update([
            'valid_until' => $newValidUntil,
            'metadata' => array_merge($key->metadata ?? [], [
                'validity_extended_at' => now()->toIso8601String(),
                'previous_valid_until' => $key->valid_until?->toIso8601String(),
                'new_valid_until' => $newValidUntil->toIso8601String(),
            ]),
        ]);

        Log::info('Digital key validity extended', [
            'key_id' => $keyId,
            'previous_valid_until' => $key->valid_until,
            'new_valid_until' => $newValidUntil,
        ]);

        return true;
    }

    /**
     * Get statistics for digital keys.
     */
    public function getStatistics(int $hotelId = null): array
    {
        $query = DigitalKey::query();
        
        if ($hotelId) {
            $query->whereHas('room', function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            });
        }

        $totalKeys = $query->count();
        $activeKeys = $query->clone()->where('is_active', true)->count();
        $usedKeys = $query->clone()->where('is_used', true)->count();
        $expiredKeys = $query->clone()->where('valid_until', '<', now())->count();

        $accessLogsQuery = DigitalKeyAccessLog::query();
        
        if ($hotelId) {
            $accessLogsQuery->whereHas('room', function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            });
        }

        $totalAccessAttempts = $accessLogsQuery->count();
        $successfulAccesses = $accessLogsQuery->clone()->where('access_granted', true)->count();
        $failedAccesses = $totalAccessAttempts - $successfulAccesses;

        return [
            'keys' => [
                'total' => $totalKeys,
                'active' => $activeKeys,
                'used' => $usedKeys,
                'expired' => $expiredKeys,
                'active_percentage' => $totalKeys > 0 ? round(($activeKeys / $totalKeys) * 100, 2) : 0,
            ],
            'access' => [
                'total_attempts' => $totalAccessAttempts,
                'successful' => $successfulAccesses,
                'failed' => $failedAccesses,
                'success_rate' => $totalAccessAttempts > 0 ? round(($successfulAccesses / $totalAccessAttempts) * 100, 2) : 0,
            ],
            'key_types' => $this->getKeyTypeDistribution($hotelId),
            'recent_activity' => $this->getRecentActivity($hotelId),
        ];
    }

    /**
     * Get key type distribution.
     */
    private function getKeyTypeDistribution(?int $hotelId): array
    {
        $query = DigitalKey::query();
        
        if ($hotelId) {
            $query->whereHas('room', function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            });
        }

        return $query->selectRaw('key_type, COUNT(*) as count')
            ->groupBy('key_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->key_type => $item->count];
            })
            ->toArray();
    }

    /**
     * Get recent activity.
     */
    private function getRecentActivity(?int $hotelId): array
    {
        $query = DigitalKeyAccessLog::with(['digitalKey', 'guest', 'room'])
            ->orderBy('created_at', 'desc')
            ->limit(10);
        
        if ($hotelId) {
            $query->whereHas('room', function ($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            });
        }

        return $query->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'access_method' => $log->access_method_formatted,
                    'access_granted' => $log->access_granted,
                    'guest_name' => $log->guest->name ?? 'Unknown',
                    'room_number' => $log->room->room_number ?? 'Unknown',
                    'created_at' => $log->created_at->diffForHumans(),
                ];
            })
            ->toArray();
    }
}