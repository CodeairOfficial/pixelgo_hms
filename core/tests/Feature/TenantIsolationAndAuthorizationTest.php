<?php

namespace Tests\Feature;

use App\Constants\Status;
use App\Models\BusinessOutlet;
use App\Models\Owner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TenantIsolationAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function createOwner(array $overrides = []): Owner
    {
        $owner = new Owner();
        $owner->firstname = $overrides['firstname'] ?? 'Owner';
        $owner->lastname = $overrides['lastname'] ?? 'User';
        $owner->username = $overrides['username'] ?? ('owner_' . uniqid());
        $owner->email = $overrides['email'] ?? (uniqid() . '@example.com');
        $owner->password = Hash::make('password');
        $owner->parent_id = $overrides['parent_id'] ?? 0;
        $owner->status = $overrides['status'] ?? Status::USER_ACTIVE;
        $owner->save();

        if (!empty($overrides['outlet_id'])) {
            \Illuminate\Support\Facades\DB::table('staff_outlets')->insert([
                'owner_id' => $owner->id,
                'outlet_id' => $overrides['outlet_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $owner;
    }

    private function createOutlet(Owner $owner, array $overrides = []): BusinessOutlet
    {
        return BusinessOutlet::create([
            'owner_id' => $owner->id,
            'module' => $overrides['module'] ?? 'hotel',
            'name' => $overrides['name'] ?? ('Outlet ' . uniqid()),
            'slug' => $overrides['slug'] ?? ('outlet-' . uniqid()),
            'is_default' => $overrides['is_default'] ?? false,
            'is_active' => $overrides['is_active'] ?? true,
        ]);
    }

    public function test_primary_owner_cannot_access_another_owners_outlet_via_header(): void
    {
        $ownerA = $this->createOwner();
        $ownerB = $this->createOwner();
        $this->createOutlet($ownerA, ['is_default' => true]);
        $outletB = $this->createOutlet($ownerB, ['is_default' => true]);

        Sanctum::actingAs($ownerA);

        $response = $this->withHeaders(['X-Outlet-Id' => $outletB->id])
            ->getJson('/api/owner/v1/dashboard');

        $response->assertStatus(403)
            ->assertJsonPath('remark', 'unauthorized_outlet');
    }

    public function test_staff_cannot_access_unassigned_outlet_even_under_same_vendor(): void
    {
        $owner = $this->createOwner();
        $outlet1 = $this->createOutlet($owner, ['name' => 'Outlet 1', 'is_default' => true]);
        $outlet2 = $this->createOutlet($owner, ['name' => 'Outlet 2']);

        $staff = $this->createOwner([
            'parent_id' => $owner->id,
            'outlet_id' => $outlet1->id,
        ]);

        Sanctum::actingAs($staff);

        $response = $this->withHeaders(['X-Outlet-Id' => $outlet2->id])
            ->getJson('/api/staff/outlets');

        $response->assertStatus(403)
            ->assertJsonPath('remark', 'unauthorized_outlet');
    }

    public function test_inactive_or_revoked_staff_is_rejected(): void
    {
        $owner = $this->createOwner();
        $outlet = $this->createOutlet($owner, ['is_default' => true]);
        $staff = $this->createOwner([
            'parent_id' => $owner->id,
            'outlet_id' => $outlet->id,
            'status' => Status::USER_BAN,
        ]);

        Sanctum::actingAs($staff);

        $response = $this->getJson('/api/staff/outlets');
        $response->assertStatus(403);
    }

    public function test_staff_cannot_switch_to_cross_tenant_outlet(): void
    {
        $ownerA = $this->createOwner();
        $ownerB = $this->createOwner();
        $outletA = $this->createOutlet($ownerA, ['is_default' => true]);
        $outletB = $this->createOutlet($ownerB, ['is_default' => true]);

        $staffA = $this->createOwner([
            'parent_id' => $ownerA->id,
            'outlet_id' => $outletA->id,
        ]);

        Sanctum::actingAs($staffA);

        $response = $this->postJson('/api/staff/outlets/switch', [
            'outlet_id' => $outletB->id,
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('remark', 'unauthorized_outlet');
    }

    public function test_owner_cannot_overwrite_another_owners_staff_or_restaurant_order(): void
    {
        $ownerA = $this->createOwner();
        $ownerB = $this->createOwner();
        $staffB = $this->createOwner(['parent_id' => $ownerB->id]);

        $tableA = \App\Models\Restaurant\RestaurantTable::forceCreate([
            'owner_id' => $ownerA->id, 'name' => 'TA', 'capacity' => 4, 'is_active' => true,
        ]);
        $tableB = \App\Models\Restaurant\RestaurantTable::forceCreate([
            'owner_id' => $ownerB->id, 'name' => 'TB', 'capacity' => 4, 'is_active' => true,
        ]);
        $orderB = \App\Models\Restaurant\RestaurantOrder::forceCreate([
            'vendor_id' => $ownerB->id, 'table_id' => $tableB->id, 'total_amount' => 500, 'status' => 'open',
        ]);

        Sanctum::actingAs($ownerA);
        $this->postJson('/api/owner/staff/' . $staffB->id, [
            'firstname' => 'Hijacked',
            'lastname' => 'User',
            'email' => $staffB->email,
        ])->assertStatus(404);

        // Unauthorized table_id assignment rejected
        $this->postJson('/api/owner/restaurant/orders/save', [
            'table_id' => $tableB->id,
            'total_amount' => 100,
        ])->assertStatus(403);

        // Cross-tenant RestaurantOrder update rejected
        $this->postJson('/api/owner/restaurant/orders/save/' . $orderB->id, [
            'table_id' => $tableA->id,
            'total_amount' => 1,
        ])->assertStatus(404);
    }

    public function test_disabling_staff_revokes_tokens_and_blocks_subsequent_api_access(): void
    {
        $owner = $this->createOwner();
        $outlet = $this->createOutlet($owner, ['is_default' => true]);
        $staff = $this->createOwner([
            'parent_id' => $owner->id,
            'outlet_id' => $outlet->id,
        ]);

        $token = $staff->createToken('staff_token', ['staff'])->plainTextToken;
        $this->assertEquals(1, $staff->tokens()->count());

        Sanctum::actingAs($owner);
        $this->postJson('/api/owner/staff/status/' . $staff->id)->assertStatus(200);

        $this->assertEquals(Status::DISABLE, (int) $staff->fresh()->status);
        $this->assertEquals(0, $staff->tokens()->count());

        // Subsequent API access with revoked token must be rejected
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/staff/outlets')
            ->assertStatus(401);
    }

    public function test_booking_lookup_prevents_enumeration_and_owner_pii_disclosure(): void
    {
        $owner = $this->createOwner(['firstname' => 'Private', 'lastname' => 'Owner']);
        $hotel = \App\Models\Hotel::forceCreate([
            'owner_id' => $owner->id, 'name' => 'Grand Hotel', 'business_type' => 'hotel',
        ]);
        $booking = \App\Models\Booking::forceCreate([
            'booking_number' => 'BK-ENUM-1',
            'owner_id' => $owner->id,
            'hotel_id' => $hotel->id,
            'guest_name' => 'Alice Wonderland',
            'total_amount' => 1000,
            'paid_amount' => 0,
            'status' => Status::BOOKING_ACTIVE,
        ]);

        // Wrong surname & nonexistent booking return identical 404 message (no oracle)
        $r1 = $this->postJson('/api/bookings/lookup', ['booking_number' => 'BK-ENUM-1', 'last_name' => 'Wrong']);
        $r2 = $this->postJson('/api/bookings/lookup', ['booking_number' => 'BK-MISSING', 'last_name' => 'Wrong']);
        $r1->assertStatus(404);
        $r2->assertStatus(404);
        $this->assertEquals($r1->json('message'), $r2->json('message'));

        // First-name-only guess rejected (must match surname)
        $this->postJson('/api/bookings/lookup', ['booking_number' => 'BK-ENUM-1', 'last_name' => 'Alice'])
            ->assertStatus(404);

        // Valid surname succeeds without disclosing private owner fullname
        $ok = $this->postJson('/api/bookings/lookup', ['booking_number' => 'BK-ENUM-1', 'last_name' => 'Wonderland']);
        $ok->assertStatus(200)
            ->assertJsonPath('data.booking_number', 'BK-ENUM-1')
            ->assertJsonMissingPath('data.hotel.owner_name');
    }
}
