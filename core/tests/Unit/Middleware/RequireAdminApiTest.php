<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\RequireAdminApi;
use App\Models\Admin;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

/**
 * A9 (2026-11-27): only an Admin tokenable carrying the admin ability
 * may pass the admin API gate. Unit-level: no database needed.
 */
class RequireAdminApiTest extends TestCase
{
    private RequireAdminApi $middleware;

    protected function setUp(): void
    {
        parent::setUp();
        $this->middleware = new RequireAdminApi();
    }

    private function requestWithUser($user): Request
    {
        $request = Request::create('/api/admin/dashboard', 'GET');
        $request->setUserResolver(fn () => $user);
        return $request;
    }

    private function tokenWithAbilities(array $abilities): PersonalAccessToken
    {
        $token = new PersonalAccessToken(['abilities' => $abilities]);
        $token->id = 1;
        return $token;
    }

    public function test_unauthenticated_request_gets_403(): void
    {
        $result = $this->middleware->handle(
            $this->requestWithUser(null),
            fn () => new Response('ok', 200)
        );

        $this->assertEquals(403, $result->getStatusCode());
    }

    public function test_owner_token_gets_403(): void
    {
        $owner = new Owner();
        $owner->forceFill(['username' => 'owner1', 'email' => 'owner@example.com']);
        $owner->id = 1;
        $owner->withAccessToken($this->tokenWithAbilities(['owner']));

        $result = $this->middleware->handle(
            $this->requestWithUser($owner),
            fn () => new Response('ok', 200)
        );

        $this->assertEquals(403, $result->getStatusCode());
        $this->assertStringContainsString('administrators only', $result->getContent());
    }

    public function test_user_token_gets_403(): void
    {
        $user = new User();
        $user->forceFill(['username' => 'user1', 'email' => 'user@example.com']);
        $user->id = 1;
        // A plain user token is issued with Sanctum's wildcard ['*']:
        // tokenCan('admin') alone would pass it, so the type check must
        // reject it. This case proves the type check is decisive.
        $user->withAccessToken($this->tokenWithAbilities(['*']));

        $result = $this->middleware->handle(
            $this->requestWithUser($user),
            fn () => new Response('ok', 200)
        );

        $this->assertEquals(403, $result->getStatusCode());
    }

    public function test_admin_token_without_admin_ability_gets_403(): void
    {
        $admin = new Admin();
        $admin->forceFill(['username' => 'admin1', 'email' => 'admin@example.com']);
        $admin->id = 1;
        $admin->withAccessToken($this->tokenWithAbilities(['owner']));

        $result = $this->middleware->handle(
            $this->requestWithUser($admin),
            fn () => new Response('ok', 200)
        );

        $this->assertEquals(403, $result->getStatusCode());
    }

    public function test_admin_token_with_admin_ability_passes(): void
    {
        $admin = new Admin();
        $admin->forceFill(['username' => 'admin1', 'email' => 'admin@example.com']);
        $admin->id = 1;
        $admin->withAccessToken($this->tokenWithAbilities(['admin']));

        $result = $this->middleware->handle(
            $this->requestWithUser($admin),
            fn () => new Response('ok', 200)
        );

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals('ok', $result->getContent());
    }

    public function test_admin_without_a_token_passes(): void
    {
        $admin = new Admin();
        $admin->forceFill(['username' => 'admin1', 'email' => 'admin@example.com']);
        $admin->id = 1;

        $result = $this->middleware->handle(
            $this->requestWithUser($admin),
            fn () => new Response('ok', 200)
        );

        $this->assertEquals(200, $result->getStatusCode());
    }
}
