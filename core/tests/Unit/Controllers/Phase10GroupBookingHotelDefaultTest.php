<?php

namespace Tests\Unit\Controllers;

use App\Models\Owner;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Phase 10 Defect #1 (QA 06697892): GroupBookingController::store saved
 * hotel_id NULL when no X-Property-Id header was sent, so the group was
 * invisible to every currentOwner() read (show 404, index empty, report
 * empty) even though the create returned 200. store() now defaults
 * hotel_id to the owner's current/default hotel (getCurrentHotelId()),
 * the same convention BookRoomController uses.
 *
 * Runs against the local MySQL database with one fixture owner, hotel,
 * room type and two rooms (emails p10fix-group*@example.test); tearDown
 * deletes every fixture row it created. This VM has no pdo_sqlite
 * driver, so the repo's sqlite :memory: pattern cannot run here.
 */
class Phase10GroupBookingHotelDefaultTest extends TestCase
{
    protected int $ownerId;
    protected int $hotelId;
    protected int $roomTypeId;
    protected array $groupIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.default' => 'array']);
        Cache::put('GeneralSetting', (object) ['paginate_number' => 15]);

        // Clear leftovers from an interrupted earlier run, then seed.
        DB::table('owners')->where('email', 'p10fix-group-owner@example.test')->delete();

        $this->ownerId = DB::table('owners')->insertGetId([
            'firstname' => 'P10Fix', 'lastname' => 'GroupOwner',
            'username' => 'p10fix-group-owner', 'email' => 'p10fix-group-owner@example.test',
            'password' => Hash::make('password'), 'status' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->hotelId = DB::table('hotels')->insertGetId([
            'owner_id' => $this->ownerId, 'name' => 'P10Fix Group Hotel',
            'slug' => 'p10fix-group-hotel', 'is_default' => 1, 'status' => 1,
            'business_type' => 'hotel', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->roomTypeId = DB::table('room_types')->insertGetId([
            'name' => 'P10Fix Group Deluxe', 'owner_id' => $this->ownerId,
            'hotel_id' => $this->hotelId, 'daily_price' => 5000,
            'total_adult' => 2, 'status' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach (['201', '202'] as $num) {
            DB::table('rooms')->insert([
                'room_number' => $num, 'room_type_id' => $this->roomTypeId,
                'owner_id' => $this->ownerId, 'status' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->groupIds as $id) {
            DB::table('group_booking_rooms')->where('group_booking_id', $id)->delete();
            DB::table('group_quotations')->where('group_booking_id', $id)->delete();
            DB::table('group_bookings')->where('id', $id)->delete();
        }
        DB::table('rooms')->where('owner_id', $this->ownerId)->delete();
        DB::table('room_types')->where('owner_id', $this->ownerId)->delete();
        DB::table('hotels')->where('owner_id', $this->ownerId)->delete();
        DB::table('owners')->where('id', $this->ownerId)->delete();

        parent::tearDown();
    }

    private function groupPayload(): array
    {
        return [
            'group_name' => 'P10Fix Regression Group',
            'contact_name' => 'Test',
            'check_in' => '2027-03-10',
            'check_out' => '2027-03-12',
            'rooms' => [
                ['room_type_id' => $this->roomTypeId, 'check_in' => '2027-03-10', 'check_out' => '2027-03-12'],
                ['room_type_id' => $this->roomTypeId, 'check_in' => '2027-03-10', 'check_out' => '2027-03-12'],
            ],
        ];
    }

    private function actingOwner()
    {
        return $this->actingAs(Owner::find($this->ownerId), 'sanctum');
    }

    /** No header: the group must be stored on the default hotel and readable back. */
    public function test_group_created_without_property_header_is_readable(): void
    {
        $create = $this->actingOwner()->postJson('/api/owner/group-bookings', $this->groupPayload());
        $create->assertStatus(200)->assertJsonPath('status', 'success');
        $groupId = (int) $create->json('data.group.id');
        $this->assertGreaterThan(0, $groupId);
        $this->groupIds[] = $groupId;

        $this->assertSame($this->hotelId, (int) DB::table('group_bookings')->where('id', $groupId)->value('hotel_id'));

        $this->actingOwner()->getJson("/api/owner/group-bookings/{$groupId}")
            ->assertStatus(200)
            ->assertJsonPath('data.group.id', $groupId);

        $index = $this->actingOwner()->getJson('/api/owner/group-bookings');
        $index->assertStatus(200);
        $this->assertContains($groupId, collect($index->json('data.groups.data'))->pluck('id')->all());

        $this->actingOwner()->getJson('/api/owner/group-bookings/report?from=2027-03-01&to=2027-03-31')
            ->assertStatus(200)
            ->assertJsonPath('data.totals.group_count', 1);
    }

    /** With header: the explicit property still wins. */
    public function test_group_created_with_property_header_keeps_header_hotel(): void
    {
        $create = $this->actingOwner()->withHeaders(['X-Property-Id' => (string) $this->hotelId])
            ->postJson('/api/owner/group-bookings', $this->groupPayload());
        $create->assertStatus(200)->assertJsonPath('status', 'success');
        $groupId = (int) $create->json('data.group.id');
        $this->groupIds[] = $groupId;

        $this->assertSame($this->hotelId, (int) DB::table('group_bookings')->where('id', $groupId)->value('hotel_id'));
        $this->actingOwner()->getJson("/api/owner/group-bookings/{$groupId}")->assertStatus(200);
    }
}
