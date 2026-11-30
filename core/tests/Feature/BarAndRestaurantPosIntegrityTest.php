<?php

namespace Tests\Feature;

use App\Constants\Status;
use App\Models\BarItem;
use App\Models\BarOrder;
use App\Models\BusinessOutlet;
use App\Models\Owner;
use App\Models\Restaurant\RestaurantItem;
use App\Models\Restaurant\RestaurantTable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BarAndRestaurantPosIntegrityTest extends TestCase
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

    public function test_bar_30_60_90_ml_pour_deduction_oversell_rejection_and_cancellation_restore(): void
    {
        $owner = $this->createOwner();
        $outlet = BusinessOutlet::create([
            'owner_id' => $owner->id,
            'module' => 'bar',
            'name' => 'Sky Bar',
            'slug' => 'sky-bar-' . uniqid(),
            'is_default' => true,
            'is_active' => true,
        ]);

        $whisky = BarItem::forceCreate([
            'owner_id' => $owner->id,
            'name' => 'Single Malt 750ml',
            'price' => 500,
            'stock_qty' => 1,
            'volume_ml' => 750,
            'stock_ml' => 750,
            'pour_sizes' => [30, 60, 90],
            'is_alcohol' => true,
            'status' => 1,
        ]);

        Sanctum::actingAs($owner);

        // Order 30ml + 60ml + 90ml = 180ml
        $res = $this->withHeaders(['X-Outlet-Id' => $outlet->id])
            ->postJson('/api/owner/bar/pos/order', [
                'guest_type' => 'new',
                'payment_method' => 'cash',
                'items' => [
                    ['id' => $whisky->id, 'quantity' => 1, 'pour_ml' => 30],
                    ['id' => $whisky->id, 'quantity' => 1, 'pour_ml' => 60],
                    ['id' => $whisky->id, 'quantity' => 1, 'pour_ml' => 90],
                ],
            ]);
        $res->assertStatus(200);

        $whisky->refresh();
        $this->assertEquals(570, (int) $whisky->stock_ml);

        // Attempt to oversell 600ml when only 570ml remain -> must fail cleanly
        $this->withHeaders(['X-Outlet-Id' => $outlet->id])
            ->postJson('/api/owner/bar/pos/order', [
                'guest_type' => 'new',
                'payment_method' => 'cash',
                'items' => [
                    ['id' => $whisky->id, 'quantity' => 10, 'pour_ml' => 60],
                ],
            ])->assertStatus(422);
        $this->assertEquals(570, (int) $whisky->fresh()->stock_ml);

        // Cancel order -> restores 180ml back to 750ml
        $orderId = $res->json('data.order_id');
        $this->withHeaders(['X-Outlet-Id' => $outlet->id])
            ->postJson("/api/owner/bar/orders/status/{$orderId}", [
                'status' => 'cancelled',
            ])->assertStatus(200);

        $whisky->refresh();
        $this->assertEquals(750, (int) $whisky->stock_ml);
        $this->assertEquals(1, (int) $whisky->stock_qty);
    }

    public function test_bar_and_restaurant_pos_reject_cross_tenant_items_and_tables(): void
    {
        $ownerA = $this->createOwner();
        $ownerB = $this->createOwner();

        $barItemB = BarItem::forceCreate([
            'owner_id' => $ownerB->id,
            'name' => 'Other Bar Vodka',
            'price' => 300,
            'stock_qty' => 5,
            'status' => 1,
        ]);

        $tableB = RestaurantTable::forceCreate([
            'owner_id' => $ownerB->id,
            'vendor_id' => $ownerB->id,
            'area_id' => 1,
            'name' => 'Table B1',
            'capacity' => 4,
            'is_active' => true,
        ]);
        $groupId = \Illuminate\Support\Facades\DB::table('restaurant_groups')->insertGetId([
            'vendor_id' => $ownerA->id, 'name' => 'Mains', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $catId = \Illuminate\Support\Facades\DB::table('restaurant_categories')->insertGetId([
            'vendor_id' => $ownerA->id, 'group_id' => $groupId, 'name' => 'Pasta', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $itemA = RestaurantItem::forceCreate([
            'owner_id' => $ownerA->id,
            'vendor_id' => $ownerA->id,
            'group_id' => $groupId,
            'category_id' => $catId,
            'name' => 'Pasta',
            'price' => 250,
            'is_active' => true,
        ]);

        Sanctum::actingAs($ownerA);

        $this->postJson('/api/owner/bar/pos/order', [
            'guest_type' => 'new',
            'payment_method' => 'cash',
            'items' => [['id' => $barItemB->id, 'quantity' => 1]],
        ])->assertStatus(403);

        $this->postJson('/api/owner/restaurant/pos/order', [
            'mode' => 'dine_in',
            'guest_type' => 'new',
            'table_id' => $tableB->id,
            'payment_method' => 'cash',
            'items' => [['id' => $itemA->id, 'quantity' => 1]],
        ])->assertStatus(403);
    }
}
