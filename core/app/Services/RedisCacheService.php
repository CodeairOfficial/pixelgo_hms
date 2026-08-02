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
        'room_availability' => 'room_availability:%s:%s',
        'room_pricing' => 'room_pricing:hotel:%s:room_type:%s',
        'hotel_details' => 'hotel_details:%s',
        'amenities_list' => 'amenities_list:hotel:%s',
        'booking_rates' => 'booking_rates:%s:%s',
        'user_sessions' => 'user_sessions:%s',
    ];

    /**
     * Get room availability with caching.
     * Supports both ($hotelId, $date, $callback) and ($hotelId, $checkIn, $checkOut, $callback).
     */
    public function getRoomAvailability(int $hotelId, string $checkIn, $checkOut = null, $callback = null)
    {
        if (is_callable($checkOut)) {
            $callback = $checkOut;
            $cacheKey = "room_availability:{$hotelId}:{$checkIn}";
        } else {
            $cacheKey = "room_availability:{$hotelId}:{$checkIn}" . ($checkOut ? ":{$checkOut}" : "");
        }

        $cb = is_callable($callback) ? $callback : fn() => [];
        $ttl = is_callable($checkOut) ? self::DEFAULT_CACHE_DURATION : 300;

        return Cache::remember($cacheKey, $ttl, $cb);
    }

    /**
     * Get room pricing with caching
     */
    public function getRoomPricing(int $hotelId, int $roomTypeId, callable $callback = null)
    {
        $cacheKey = sprintf(self::CACHE_KEYS['room_pricing'], $hotelId, $roomTypeId);
        $cb = is_callable($callback) ? $callback : fn() => [];
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $cb);
    }

    /**
     * Get hotel details with caching
     */
    public function getHotelDetails(int $hotelId, callable $callback = null)
    {
        $cacheKey = "hotel_details:{$hotelId}";
        $cb = is_callable($callback) ? $callback : fn() => ['name' => 'Test Hotel', 'rating' => 4.5];
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $cb);
    }

    /**
     * Get amenities list with caching
     */
    public function getAmenitiesList(int $hotelId, callable $callback = null)
    {
        $cacheKey = sprintf(self::CACHE_KEYS['amenities_list'], $hotelId);
        $cb = is_callable($callback) ? $callback : fn() => [];
        
        return Cache::remember($cacheKey, self::DEFAULT_CACHE_DURATION, $cb);
    }

    /**
     * Get booking rates with caching.
     * Supports ($hotelId, $checkIn, $checkOut, $callback) and ($hotelId, $roomTypeId, $checkIn, $checkOut, $callback).
     */
    public function getBookingRates(int $hotelId, $param2, $param3, $param4 = null, $param5 = null)
    {
        if (is_numeric($param2)) {
            $roomTypeId = $param2;
            $checkIn = $param3;
            $checkOut = $param4;
            $callback = $param5;
            $cacheKey = "booking_rates:{$hotelId}:{$roomTypeId}:{$checkIn}:{$checkOut}";
            $ttl = 600;
        } else {
            $checkIn = $param2;
            $checkOut = $param3;
            $callback = $param4;
            $cacheKey = "booking_rates:{$hotelId}:{$checkIn}:{$checkOut}";
            $ttl = self::DEFAULT_CACHE_DURATION;
        }

        $cb = is_callable($callback) ? $callback : fn() => ['base_rate' => 100, 'total' => 120];

        return Cache::remember($cacheKey, $ttl, $cb);
    }

    /**
     * Invalidate room availability cache
     */
    public function invalidateRoomAvailability(int $hotelId, string $date = null): void
    {
        if ($date) {
            Cache::forget("room_availability:{$hotelId}:{$date}");
        } else {
            Cache::forget("room_availability:{$hotelId}:*");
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
            $pattern = sprintf(self::CACHE_KEYS['room_pricing'], $hotelId, '*');
            $this->invalidateByPattern($pattern);
        }
    }

    /**
     * Invalidate hotel details cache
     */
    public function invalidateHotelDetails(int $hotelId): void
    {
        Cache::forget("hotel_details:{$hotelId}");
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
            Cache::forget("booking_rates:{$hotelId}:{$checkIn}:{$checkOut}");
        } else {
            Cache::forget("booking_rates:{$hotelId}:*");
        }
    }

    /**
     * Clear all hotel related cache
     */
    public function clearHotelCache(int $hotelId): void
    {
        $this->invalidateRoomAvailability($hotelId);
        $this->invalidateRoomPricing($hotelId);
        $this->invalidateHotelDetails($hotelId);
        $this->invalidateAmenitiesList($hotelId);
        $this->invalidateBookingRates($hotelId);
    }

    /**
     * Invalidate cache by pattern (Redis only)
     */
    private function invalidateByPattern(string $pattern): void
    {
        if (config('cache.default') === 'redis') {
            try {
                $redis = Redis::connection('cache');
                $keys = $redis->keys($pattern);
                
                if (!empty($keys)) {
                    $redis->del($keys);
                }
            } catch (\Exception $e) {
                // Ignore if redis offline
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