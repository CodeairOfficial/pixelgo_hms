<?php

namespace Tests\Feature;

use App\Constants\Status;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthenticationAndSanctumTest extends TestCase
{
    use RefreshDatabase;

    public function test_personal_access_tokens_table_exists(): void
    {
        $this->assertTrue(Schema::hasTable('personal_access_tokens'));
    }

    public function test_vendor_login_and_alias_routes_render_and_authenticate(): void
    {
        $this->get('/vendor')->assertStatus(200);
        $this->get('/vendor/login')->assertRedirect('/vendor');
        $this->get('/vendor/login-alias')->assertStatus(200);

        $owner = Owner::forceCreate([
            'firstname' => 'Vendor',
            'lastname' => 'Owner',
            'username' => 'vendor_' . uniqid(),
            'email' => uniqid() . '@example.com',
            'password' => Hash::make('Secret123!'),
            'parent_id' => 0,
            'status' => Status::USER_ACTIVE,
        ]);

        // Unauthenticated cannot access protected dashboard
        $this->get('/vendor/dashboard')->assertRedirect();

        // Login via /vendor/login
        $response = $this->post('/vendor/login', [
            'username' => $owner->username,
            'password' => 'Secret123!',
        ]);
        $response->assertRedirect();
        $this->assertAuthenticatedAs($owner, 'owner');

        // Already-authenticated owner visiting /vendor/login is redirected
        $this->actingAs($owner, 'owner')
            ->get('/vendor/login')
            ->assertRedirect();
    }

    public function test_sanctum_logout_only_revokes_current_token(): void
    {
        $user = User::forceCreate([
            'firstname' => 'Guest',
            'lastname' => 'User',
            'username' => 'guest_' . uniqid(),
            'email' => uniqid() . '@example.com',
            'password' => Hash::make('Secret123!'),
            'status' => 1,
        ]);

        $token1 = $user->createToken('device-1')->plainTextToken;
        $token2 = $user->createToken('device-2')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token1)
            ->postJson('/api/logout')
            ->assertStatus(200);

        // Token 1 is revoked, Token 2 remains valid
        $this->assertEquals(1, $user->tokens()->count());
        $this->assertNotNull($user->tokens()->where('name', 'device-2')->first());
    }
}
