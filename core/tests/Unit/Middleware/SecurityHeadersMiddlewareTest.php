<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Tests\TestCase;

class SecurityHeadersMiddlewareTest extends TestCase
{
    private SecurityHeadersMiddleware $middleware;

    protected function setUp(): void
    {
        parent::setUp();
        $this->middleware = new SecurityHeadersMiddleware();
    }

    public function test_security_headers_are_added_to_response(): void
    {
        $request = Request::create('/test', 'GET');
        $response = new Response('Test content', 200);
        
        $next = function ($request) use ($response) {
            return $response;
        };
        
        $result = $this->middleware->handle($request, $next);
        
        $this->assertInstanceOf(Response::class, $result);
        $this->assertEquals(200, $result->getStatusCode());
        
        // Check for security headers
        $this->assertNotEmpty($result->headers->get('X-Frame-Options'));
        $this->assertNotEmpty($result->headers->get('X-Content-Type-Options'));
        $this->assertNotEmpty($result->headers->get('Referrer-Policy'));
        $this->assertNotEmpty($result->headers->get('Permissions-Policy'));
    }

    public function test_csp_header_is_added(): void
    {
        $request = Request::create('/test', 'GET');
        $response = new Response('Test content', 200);
        
        $next = function ($request) use ($response) {
            return $response;
        };
        
        $result = $this->middleware->handle($request, $next);
        
        $cspHeader = $result->headers->get('Content-Security-Policy');
        $this->assertNotNull($cspHeader);
        $this->assertStringContainsString('default-src', $cspHeader);
        $this->assertStringContainsString('script-src', $cspHeader);
        $this->assertStringContainsString('style-src', $cspHeader);
    }

    public function test_hsts_header_is_added_for_secure_requests(): void
    {
        $request = Request::create('https://example.com/test', 'GET');
        $response = new Response('Test content', 200);
        
        $next = function ($request) use ($response) {
            return $response;
        };
        
        $result = $this->middleware->handle($request, $next);
        
        $hstsHeader = $result->headers->get('Strict-Transport-Security');
        $this->assertNotNull($hstsHeader);
        $this->assertStringContainsString('max-age=31536000', $hstsHeader);
        $this->assertStringContainsString('includeSubDomains', $hstsHeader);
    }

    public function test_sensitive_pages_get_additional_headers(): void
    {
        $sensitivePaths = [
            '/login',
            '/register',
            '/password/reset',
            '/admin',
            '/api/auth'
        ];
        
        foreach ($sensitivePaths as $path) {
            $request = Request::create($path, 'GET');
            $response = new Response('Test content', 200);
            
            $next = function ($request) use ($response) {
                return $response;
            };
            
            $result = $this->middleware->handle($request, $next);
            
            // Sensitive pages should have additional headers
            $this->assertNotEmpty($result->headers->get('X-Frame-Options'));
            $this->assertEquals('DENY', $result->headers->get('X-Frame-Options'));
        }
    }

    public function test_middleware_passes_request_to_next_handler(): void
    {
        $request = Request::create('/test', 'GET');
        $expectedResponse = new Response('Expected content', 201);
        
        $next = function ($request) use ($expectedResponse) {
            return $expectedResponse;
        };
        
        $result = $this->middleware->handle($request, $next);
        
        $this->assertSame($expectedResponse, $result);
        $this->assertEquals('Expected content', $result->getContent());
        $this->assertEquals(201, $result->getStatusCode());
    }
}