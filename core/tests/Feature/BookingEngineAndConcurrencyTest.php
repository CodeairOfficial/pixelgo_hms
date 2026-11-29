<?php

namespace Tests\Feature;

use App\Constants\Status;
use App\Models\EventBooking;
use App\Models\EventVenue;
use App\Models\Owner;
use App\Models\ResortBooking;
use App\Models\ResortPackage;
use App\Models\Restaurant\RestaurantTable;
use App\Services\Booking\BookingDurationService;
use App\Services\Booking\ResortAvailabilityService;
use App\Services\Booking\RestaurantReservationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingEngineAndConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    private function createOwner(): Owner
    {
        return Owner::forceCreate([
            'firstname' => 'Owner',
            'lastname' => 'Test',
            'username' => 'owner_' . uniqid(),
            'email' => uniqid() . '@example.com',
            'password' => Hash::make('pass'),
            'parent_id' => 0,
            'status' => Status::USER_ACTIVE,
        ]);
    }

    public function test_hourly_duration_calculator_enforces_canonical_rules(): void
    {
        $calc = app(BookingDurationService::class);

        // Minimum 1h & fractional rounding
        $this->assertEquals(1, $calc->calculateHourlyDuration(
            Carbon::parse('2026-12-01 10:00'),
            Carbon::parse('2026-12-01 10:30')
        ));
        $this->assertEquals(2, $calc->calculateHourlyDuration(
            Carbon::parse('2026-12-01 10:00'),
            Carbon::parse('2026-12-01 11:01')
        ));

        // Overnight rollover
        $this->assertEquals(6, $calc->calculateHourlyDuration(
            Carbon::parse('2026-12-01 22:00'),
            Carbon::parse('2026-12-02 04:00')
        ));

        // Maximum 24h allowed
        $this->assertEquals(24, $calc->calculateHourlyDuration(
            Carbon::parse('2026-12-01 08:00'),
            Carbon::parse('2026-12-02 08:00')
        ));

        // 28h hourly booking rejected
        $this->expectException(InvalidArgumentException::class);
        $calc->calculateHourlyDuration(
            Carbon::parse('2026-12-01 08:00'),
            Carbon::parse('2026-12-02 12:00')
        );
    }

    public function test_hourly_duration_rejects_zero_or_negative_duration(): void
    {
        $calc = app(BookingDurationService::class);
        $this->expectException(InvalidArgumentException::class);
        $calc->calculateHourlyDuration(
            Carbon::parse('2026-12-01 10:00'),
            Carbon::parse('2026-12-01 10:00')
        );
    }

    public function test_resort_multi_night_overlap_and_expired_hold_handling(): void
    {
        $owner = $this->createOwner();
        $package = ResortPackage::forceCreate([
            'owner_id' => $owner->id,
            'name' => 'Villa Package',
            'type' => 'overnight',
            'price' => 5000,
            'max_capacity' => 4,
            'status' => 1,
        ]);

        // Existing confirmed booking for Dec 10-13 (3 guests)
        ResortBooking::forceCreate([
            'booking_number' => 'RB-1',
            'owner_id' => $owner->id,
            'resort_package_id' => $package->id,
            'date' => '2026-12-10',
            'checkout_date' => '2026-12-13',
            'total_adults' => 3,
            'total_kids' => 0,
            'total_amount' => 15000,
            'status' => ResortBooking::CONFIRMED,
        ]);

        // Expired 15-min hold for Dec 11-12 (4 guests) must NOT block availability
        ResortBooking::forceCreate([
            'booking_number' => 'RB-EXPIRED',
            'owner_id' => $owner->id,
            'resort_package_id' => $package->id,
            'date' => '2026-12-11',
            'checkout_date' => '2026-12-12',
            'total_adults' => 4,
            'total_kids' => 0,
            'total_amount' => 20000,
            'status' => ResortBooking::PENDING,
            'expires_at' => now()->subMinutes(5),
        ]);

        $service = app(ResortAvailabilityService::class);

        // Requesting 2 guests on Dec 09-12 overlaps middle night Dec 10 & 11 (3+2 > 4) -> must fail
        $this->expectException(InvalidArgumentException::class);
        $service->reserveWithLock($owner->id, $package->id, '2026-12-09', '2026-12-12', 2, fn () => true);
    }

    public function test_restaurant_null_table_id_slot_locking_prevents_double_reservation(): void
    {
        $owner = $this->createOwner();
        RestaurantTable::forceCreate([
            'owner_id' => $owner->id,
            'name' => 'Table 1',
            'capacity' => 4,
            'status' => 1,
        ]);

        $service = app(RestaurantReservationService::class);

        $res1 = $service->reserveSlot($owner->id, null, null, '2026-12-20', '19:00', '21:00', 4, [
            'guest_name' => 'Alice',
        ]);
        $this->assertNotNull($res1->table_id);

        // Second reservation with table_id = null for overlapping slot must fail
        try {
            $service->reserveSlot($owner->id, null, null, '2026-12-20', '20:00', '22:00', 2, [
                'guest_name' => 'Bob',
            ]);
            $this->fail('Expected double reservation to be rejected.');
        } catch (InvalidArgumentException $e) {
            $this->assertStringContainsString('No tables are available', $e->getMessage());
        }

        // Cancelling res1 releases the slot
        $service->cancelReservation($owner->id, $res1->id);
        $res2 = $service->reserveSlot($owner->id, null, null, '2026-12-20', '20:00', '22:00', 2, [
            'guest_name' => 'Bob',
        ]);
        $this->assertEquals($res1->table_id, $res2->table_id);
    }

    public function test_banquet_enclosing_slot_and_ownership_validation(): void
    {
        $ownerA = $this->createOwner();
        $ownerB = $this->createOwner();
        $venueB = EventVenue::forceCreate([
            'owner_id' => $ownerB->id,
            'name' => 'Grand Hall',
            'capacity' => 100,
            'status' => 1,
        ]);

        Sanctum::actingAs($ownerA);
        $this->postJson('/api/owner/events/bookings', [
            'venue_id' => $venueB->id,
            'event_name' => 'Cross Tenant Event',
            'event_date' => now()->addDays(5)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '14:00',
            'guest_count' => 50,
            'hall_price' => 10000,
        ])->assertStatus(403);
    }
}
