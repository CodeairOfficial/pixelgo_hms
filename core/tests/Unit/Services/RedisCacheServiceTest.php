<?php

namespace Tests\Unit\Services;

use App\Services\RedisCacheService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RedisCacheServiceTest extends TestCase
{
    private RedisCacheService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RedisCacheService();
    }

    public function test_get_room_availability_caches_data(): void
    {
        $hotelId = 1;
        $checkIn = '2026-04-22';
        $checkOut = '2026-04-24';
        
        Cache::shouldReceive('remember')
            ->once()
            ->with("room_availability:{$hotelId}:{$checkIn}:{$checkOut}", 300, \Closure::class)
            ->andReturn(['available' => 10, 'total' => 20]);
        
        $result = $this->service->getRoomAvailability($hotelId, $checkIn, $checkOut);
        
        $this->assertEquals(['available' => 10, 'total' => 20], $result);
    }

    public function test_invalidate_room_availability_clears_cache(): void
    {
        $hotelId = 1;
        
        Cache::shouldReceive('forget')
            ->once()
            ->with("room_availability:{$hotelId}:*");
        
        $this->service->invalidateRoomAvailability($hotelId);
    }

    public function test_get_hotel_details_caches_data(): void
    {
        $hotelId = 1;
        
        Cache::shouldReceive('remember')
            ->once()
            ->with("hotel_details:{$hotelId}", 3600, \Closure::class)
            ->andReturn(['name' => 'Test Hotel', 'rating' => 4.5]);
        
        $result = $this->service->getHotelDetails($hotelId);
        
        $this->assertEquals(['name' => 'Test Hotel', 'rating' => 4.5], $result);
    }

    public function test_get_booking_rates_caches_data(): void
    {
        $hotelId = 1;
        $roomTypeId = 2;
        $checkIn = '2026-04-22';
        $checkOut = '2026-04-24';
        
        Cache::shouldReceive('remember')
            ->once()
            ->with("booking_rates:{$hotelId}:{$roomTypeId}:{$checkIn}:{$checkOut}", 600, \Closure::class)
            ->andReturn(['base_rate' => 100, 'total' => 120]);
        
        $result = $this->service->getBookingRates($hotelId, $roomTypeId, $checkIn, $checkOut);
        
        $this->assertEquals(['base_rate' => 100, 'total' => 120], $result);
    }

    public function test_clear_hotel_cache_clears_all_hotel_related_cache(): void
    {
        $hotelId = 1;
        
        Cache::shouldReceive('forget')
            ->times(4)
            ->with(\Mockery::pattern('/hotel_details:' . $hotelId . '.*/'));
        
        $this->service->clearHotelCache($hotelId);
    }
}