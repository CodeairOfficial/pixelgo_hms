<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class RedisCacheService
{
    /**
     * Cache duration in seconds (1 hour)
     */
    const DEFAULT_CACHE_DURATION = 3600;

    /**
     * Cache keys
     */
    const CACHE_KEYS = [
        'room_availability' => 'room_availability:hotel:%s:date:%s',
        'room_pricing' => 'room_pricing:hotel:%s:room_type:%s',
        'hotel_details' => 'hotel_details:%s',
        'amenities_list' => 'amenities_list:hotel:%s',
        'booking_rates' => 'booking_rates:hotel:%s:date_range:%s:%s',
        'user_sessions' => 'user_sessions:%s',
    ];

    /**
     * Get room availability with caching
     */
    public function getRoomAvailability(int $hotelId, string $date, callable $callback)
    {
        $cacheKey = sprintf(self::CACHE_KEYS['room_availability'], $hotelId, $date);
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $callback);
    }

    /**
     * Get room pricing with caching
     */
    public function getRoomPricing(int $hotelId, int $roomTypeId, callable $callback)
    {
        $cacheKey = sprintf(self::CACHE_KEYS['room_pricing'], $hotelId, $roomTypeId);
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $callback);
    }

    /**
     * Get hotel details with caching
     */
    public function getHotelDetails(int $hotelId, callable $callback)
    {
        $cacheKey = sprintf(self::CACHE_KEYS['hotel_details'], $hotelId);
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $callback);
    }

    /**
     * Get amenities list with caching
     */
    public function getAmenitiesList(int $hotelId, callable $callback)
    {
        $cacheKey = sprintf(self::CACHE_KEYS['amenities_list'], $hotelId);
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $callback);
    }

    /**
     * Get booking rates with caching
     */
    public function getBookingRates(int $hotelId, string $checkIn, string $checkOut, callable $callback)
    {
        $cacheKey = sprintf(self::CACHE_KEYS['booking_rates'], $hotelId, $checkIn, $checkOut);
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $callback);
    }

    /**
     * Invalidate room availability cache
     */
    public function invalidateRoomAvailability(int $hotelId, string $date = null): void
    {
        if ($date) {
            $cacheKey = sprintf(self::CACHE_KEYS['room_availability'], $hotelId, $date);
            Cache::forget($cacheKey);
        } else {
            // Invalidate all dates for this hotel
            $pattern = sprintf(self::CACHE_KEYS['room_availability'], $hotelId, '*');
            $this->invalidateByPattern($pattern);
        }
    }

    /**
     * Invalidate room pricing cache
     */
    public function invalidateRoomPricing(int $hotelId, int $roomTypeId = null): void
    {
        if ($roomTypeId) {
            $cacheKey = sprintf(self::CACHE_KEYS['room_pricing'], $hotelId, $roomTypeId);
            Cache::forget($cacheKey);
        } else {
            // Invalidate all room types for this hotel
            $pattern = sprintf(self::CACHE_KEYS['room_pricing'], $hotelId, '*');
            $this->invalidateByPattern($pattern);
        }
    }

    /**
     * Invalidate hotel details cache
     */
    public function invalidateHotelDetails(int $hotelId): void
    {
        $cacheKey = sprintf(self::CACHE_KEYS['hotel_details'], $hotelId);
        Cache::forget($cacheKey);
    }

    /**
     * Invalidate amenities cache
     */
    public function invalidateAmenitiesList(int $hotelId): void
    {
        $cacheKey = sprintf(self::CACHE_KEYS['amenities_list'], $hotelId);
        Cache::forget($cacheKey);
    }

    /**
     * Invalidate booking rates cache
     */
    public function invalidateBookingRates(int $hotelId, string $checkIn = null, string $checkOut = null): void
    {
        if ($checkIn && $checkOut) {
            $cacheKey = sprintf(self::CACHE_KEYS['booking_rates'], $hotelId, $checkIn, $checkOut);
            Cache::forget($cacheKey);
        } else {
            // Invalidate all date ranges for this hotel
            $pattern = sprintf(self::CACHE_KEYS['booking_rates'], $hotelId, '*', '*');
            $this->invalidateByPattern($pattern);
        }
    }

    /**
     * Invalidate cache by pattern (Redis only)
     */
    private function invalidateByPattern(string $pattern): void
    {
        if (config('cache.default') === 'redis') {
            $redis = Redis::connection('cache');
            $keys = $redis->keys($pattern);
            
            if (!empty($keys)) {
                $redis->del($keys);
            }
        }
    }

    /**
     * Get cache statistics
     */
    public function getStats(): array
    {
        $stats = [
            'driver' => config('cache.default'),
            'redis_connected' => false,
            'keys_count' => 0,
            'memory_usage' => 0,
        ];

        if (config('cache.default') === 'redis') {
            try {
                $redis = Redis::connection('cache');
                $stats['redis_connected'] = $redis->ping() === 'PONG';
                
                if ($stats['redis_connected']) {
                    $info = $redis->info();
                    $stats['keys_count'] = $info['db0']['keys'] ?? 0;
                    $stats['memory_usage'] = $info['used_memory_human'] ?? '0';
                }
            } catch (\Exception $e) {
                // Redis not available
            }
        }

        return $stats;
    }

    /**
     * Clear all cache
     */
    public function clearAll(): void
    {
        Cache::flush();
    }
}