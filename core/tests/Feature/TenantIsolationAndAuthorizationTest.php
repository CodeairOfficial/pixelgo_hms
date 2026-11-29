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
        $owner->outlet_id = $overrides['outlet_id'] ?? null;
        $owner->save();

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
}
