<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\RateLimitMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RateLimitMiddlewareTest extends TestCase
{
    private RateLimitMiddleware $middleware;

    protected function setUp(): void
    {
        parent::setUp();
        $this->middleware = new RateLimitMiddleware();
    }

    public function test_rate_limit_allows_requests_within_limit(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->server->set('REMOTE_ADDR', '192.168.1.1');
        
        RateLimiter::shouldReceive('tooManyAttempts')
            ->once()
            ->with('rate_limit:192.168.1.1:api_general', 60)
            ->andReturn(false);
        
        RateLimiter::shouldReceive('hit')
            ->once()
            ->with('rate_limit:192.168.1.1:api_general', 60);
        
        $next = function ($request) {
            return response('Success', 200);
        };
        
        $response = $this->middleware->handle($request, $next);
        
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('Success', $response->getContent());
    }

    public function test_rate_limit_blocks_requests_exceeding_limit(): void
    {
        $request = Request::create('/api/auth/login', 'POST');
        $request->server->set('REMOTE_ADDR', '192.168.1.1');
        
        RateLimiter::shouldReceive('tooManyAttempts')
            ->once()
            ->with('rate_limit:192.168.1.1:auth', 5)
            ->andReturn(true);
        
        RateLimiter::shouldReceive('availableIn')
            ->once()
            ->with('rate_limit:192.168.1.1:auth')
            ->andReturn(30);
        
        $next = function ($request) {
            return response('Success', 200);
        };
        
        $response = $this->middleware->handle($request, $next);
        
        $this->assertEquals(429, $response->getStatusCode());
        $this->assertJson($response->getContent());
        
        $content = json_decode($response->getContent(), true);
        $this->assertEquals('Too Many Attempts', $content['message']);
        $this->assertEquals(30, $content['retry_after']);
    }

    public function test_different_endpoints_have_different_rate_limits(): void
    {
        $testCases = [
            ['path' => '/api/auth/login', 'expectedLimit' => 5, 'expectedKey' => 'auth'],
            ['path' => '/api/auth/password/reset', 'expectedLimit' => 3, 'expectedKey' => 'password_reset'],
            ['path' => '/api/payment/process', 'expectedLimit' => 10, 'expectedKey' => 'payment'],
            ['path' => '/api/bookings', 'expectedLimit' => 30, 'expectedKey' => 'booking'],
            ['path' => '/api/test', 'expectedLimit' => 60, 'expectedKey' => 'api_general'],
        ];
        
        foreach ($testCases as $testCase) {
            $request = Request::create($testCase['path'], 'POST');
            $request->server->set('REMOTE_ADDR', '192.168.1.1');
            
            RateLimiter::shouldReceive('tooManyAttempts')
                ->once()
                ->with("rate_limit:192.168.1.1:{$testCase['expectedKey']}", $testCase['expectedLimit'])
                ->andReturn(false);
            
            RateLimiter::shouldReceive('hit')
                ->once()
                ->with("rate_limit:192.168.1.1:{$testCase['expectedKey']}", $testCase['expectedLimit']);
            
            $next = function ($request) {
                return response('Success', 200);
            };
            
            $response = $this->middleware->handle($request, $next);
            
            $this->assertEquals(200, $response->getStatusCode());
        }
    }

    public function test_rate_limit_key_includes_user_id_when_authenticated(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->server->set('REMOTE_ADDR', '192.168.1.1');
        $request->setUserResolver(function () {
            return (object) ['id' => 123];
        });
        
        RateLimiter::shouldReceive('tooManyAttempts')
            ->once()
            ->with('rate_limit:192.168.1.1:123:api_general', 60)
            ->andReturn(false);
        
        RateLimiter::shouldReceive('hit')
            ->once()
            ->with('rate_limit:192.168.1.1:123:api_general', 60);
        
        $next = function ($request) {
            return response('Success', 200);
        };
        
        $response = $this->middleware->handle($request, $next);
        
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_response_includes_retry_headers_when_rate_limited(): void
    {
        $request = Request::create('/api/auth/login', 'POST');
        $request->server->set('REMOTE_ADDR', '192.168.1.1');
        
        RateLimiter::shouldReceive('tooManyAttempts')
            ->once()
            ->with('rate_limit:192.168.1.1:auth', 5)
            ->andReturn(true);
        
        RateLimiter::shouldReceive('availableIn')
            ->once()
            ->with('rate_limit:192.168.1.1:auth')
            ->andReturn(45);
        
        $next = function ($request) {
            return response('Success', 200);
        };
        
        $response = $this->middleware->handle($request, $next);
        
        $this->assertEquals(429, $response->getStatusCode());
        $this->assertTrue($response->headers->has('Retry-After'));
        $this->assertEquals(45, $response->headers->get('Retry-After'));
        $this->assertTrue($response->headers->has('X-RateLimit-Limit'));
        $this->assertEquals(5, $response->headers->get('X-RateLimit-Limit'));
    }
}