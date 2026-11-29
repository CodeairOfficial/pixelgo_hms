<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\Authenticate;
use Illuminate\Http\Request;
use Tests\TestCase;

/**
 * E10 (2026-11-27): logged-out guests hitting /guest/dashboard must be
 * sent to the guest login, not the owner login. The old redirectTo()
 * checked app()->bound(VendorContext::class), which is always true, so
 * every unauthenticated request went to the owner login.
 */
class AuthenticateRedirectTest extends TestCase
{
    private function redirectTo(string $uri): ?string
    {
        $middleware = new Authenticate(app('auth'));
        $method = new \ReflectionMethod($middleware, 'redirectTo');
        $method->setAccessible(true);

        return $method->invoke($middleware, Request::create($uri, 'GET'));
    }

    public function test_guest_paths_redirect_to_guest_login(): void
    {
        $this->assertEquals(route('guest.login'), $this->redirectTo('/guest/dashboard'));
        $this->assertEquals(route('guest.login'), $this->redirectTo('/guest/profile'));
    }

    public function test_admin_paths_redirect_to_admin_login(): void
    {
        $this->assertEquals(route('admin.login'), $this->redirectTo('/admin/dashboard'));
    }

    public function test_vendor_paths_redirect_to_owner_login(): void
    {
        $this->assertEquals(route('owner.login'), $this->redirectTo('/vendor/dashboard'));
    }

    public function test_other_paths_redirect_home(): void
    {
        $this->assertEquals(route('home'), $this->redirectTo('/some-public-page'));
    }
}
