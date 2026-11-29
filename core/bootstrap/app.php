<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\CheckOwnerStatus;
use App\Http\Middleware\CheckStatus;
use App\Http\Middleware\Demo;
use App\Http\Middleware\EnsureStaff;
use App\Http\Middleware\MaintenanceMode;
use App\Http\Middleware\OwnerPermissionMiddleware;
use App\Http\Middleware\OwnerValidity;
use App\Http\Middleware\QueryPerformanceMiddleware;
use App\Http\Middleware\RedirectIfAdmin;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\RedirectIfNotAdmin;
use App\Http\Middleware\RedirectIfNotOwner;
use App\Http\Middleware\RedirectIfOwner;
use App\Http\Middleware\RegistrationStep;
use App\Http\Middleware\RequireOwnerApi;
use App\Http\Middleware\RequireStaffPermission;
use App\Http\Middleware\TenantCustomDomainMiddleware;
use App\Http\Middleware\ApiVersioning;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
// use Laramin\Utility\VugiChugi; // Removed - purchase code validation eliminated
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        using: function () {
            Route::namespace('App\Http\Controllers')->group(function () {
                // Versioned API routes
                Route::prefix('api/v1')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':v1'])
                    ->namespace('Api')
                    ->group(base_path('routes/api_v1.php'));

                Route::prefix('api/v1/owner')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':v1'])
                    ->namespace('Api\Owner')
                    ->group(base_path('routes/api_owner_v1.php'));

                Route::prefix('api/v1/admin')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':v1'])
                    ->namespace('Api\Admin')
                    ->group(base_path('routes/api_admin_v1.php'));

                Route::prefix('api/v1/user')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':v1'])
                    ->namespace('Api\User')
                    ->group(base_path('routes/api_user_v1.php'));

                // Legacy API routes (backward compatibility — DEPRECATED, sunset 2027-06-30)
                Route::prefix('api')
                    ->namespace('Api')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':legacy'])
                    ->group(base_path('routes/api.php'));

                Route::prefix('api/owner')
                    ->namespace('Api\Owner')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':legacy'])
                    ->group(base_path('routes/api_owner.php'));

                Route::prefix('api/admin')
                    ->namespace('Api\Admin')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':legacy'])
                    ->group(base_path('routes/api_admin.php'));

                Route::prefix('api/user')
                    ->namespace('Api\User')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class, \App\Http\Middleware\ApiVersioning::class . ':legacy'])
                    ->group(base_path('routes/api_user.php'));

                Route::prefix('api/staff')
                    ->middleware(['api', 'maintenance', \App\Http\Middleware\SecurityHeadersMiddleware::class])
                    ->group(base_path('routes/api_staff.php'));

                Route::middleware(['web'])
                    ->namespace('Admin')
                    ->prefix('admin')
                    ->name('admin.')
                    ->group(base_path('routes/admin.php'));

                Route::middleware(['web', 'maintenance'])
                    ->namespace('Owner')
                    ->prefix('vendor')
                    ->name('owner.')
                    ->group(base_path('routes/owner.php'));

                Route::middleware(['web', 'maintenance'])
                    ->namespace('Gateway')
                    ->prefix('ipn')
                    ->name('ipn.')
                    ->group(base_path('routes/ipn.php'));

                Route::middleware(['web', 'maintenance'])
                    ->namespace('Reseller')
                    ->prefix('reseller')
                    ->name('reseller.')
                    ->group(base_path('routes/reseller.php'));

                Route::middleware(['web', 'maintenance'])->prefix('user')->group(base_path('routes/user.php'));

                // Group 10: vendor (subdomain / custom-domain) routes MUST
                // register BEFORE web.php - web.php's /{slug} catch-all and
                // /{key} marketing routes would otherwise swallow every
                // subdomain path (/rooms, /about, /rooms/{slug}) before the
                // domain-constrained vendor routes are even considered.
                // Main-domain requests are unaffected: the vendor groups
                // only match their domain constraint and fall through.
                require base_path('routes/vendor.php');

                Route::middleware(['web', 'maintenance'])->group(base_path('routes/web.php'));
            });
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        
        $middleware->group('web', [
            \App\Http\Middleware\TenantCustomDomainMiddleware::class,
            \App\Http\Middleware\QueryPerformanceMiddleware::class,

            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\LanguageMiddleware::class,
            \App\Http\Middleware\ActiveTemplateMiddleware::class,
            \App\Http\Middleware\SecurityHeadersMiddleware::class,
            \App\Http\Middleware\RateLimitMiddleware::class,
        ]);

        $middleware->alias([
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'auth' => Authenticate::class,
            'guest' => RedirectIfAuthenticated::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'rate.limit' => \App\Http\Middleware\RateLimitMiddleware::class,
            'query.performance' => QueryPerformanceMiddleware::class,
            'api.version' => ApiVersioning::class,

            'admin' => RedirectIfNotAdmin::class,            'admin.api' => \App\Http\Middleware\RequireAdminApi::class,
            'admin.guest' => RedirectIfAdmin::class,

            'owner'                  => RedirectIfNotOwner::class,
            'owner.api'              => RequireOwnerApi::class,
            'owner.guest'            => RedirectIfOwner::class,
            'staff'                  => EnsureStaff::class,
            'staff.permission'       => RequireStaffPermission::class,
            'check.permission'       => \App\Http\Middleware\CheckPermission::class,
            'permission'             => \App\Http\Middleware\CheckPermission::class,
            'check.owner.status'     => CheckOwnerStatus::class,
            'owner.permission'       => OwnerPermissionMiddleware::class,
            'owner.validity'         => OwnerValidity::class,

            'reseller'               => \App\Http\Middleware\RedirectIfNotReseller::class,
            'reseller.guest'         => \App\Http\Middleware\RedirectIfReseller::class,

            'check.status'          => CheckStatus::class,
            'check.step'            => \App\Http\Middleware\CheckStep::class,
            'demo'                  => Demo::class,
            'registration.complete' => RegistrationStep::class,
            'maintenance'           => MaintenanceMode::class,
            'custom.domain'         => TenantCustomDomainMiddleware::class,
            'outlet.resolve'        => \App\Http\Middleware\ResolveOutletContext::class,
        ]);

        $middleware->appendToGroup('api', [
            \App\Http\Middleware\RateLimitMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(
            except: ['user/deposit', 'ipn*', 'subscription/checkout/*/verify', 'webhook/razorpay/*', 'webhook/razorpayx', 'webhook/payment/*', 'facebook/data-deletion'] // Group 2 (FA-120/PAY-12): the vendor webhook lives at webhook/payment/{gateway}/{owner_id}, which the old 'webhook/razorpay/*' pattern did NOT cover, so every real Razorpay webhook POST was rejected with 419 before reaching the handler. facebook/data-deletion is Facebook's external POST (it verifies its own HMAC signature, not a CSRF token).
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(function () {
            if (request()->is('api/*')) {
                return true;
            }
            // P1 fix 2026-11-13: returning null here (implicit) replaced the
            // framework's expectsJson() fallback, so every unauthenticated XHR
            // on a web route fell into the redirect branch, which calls
            // route('login') - a route that does not exist - and 500'd.
            // Fall through to expectsJson() so XHR gets a clean 401.
            return request()->expectsJson();
        });

        // Log every uncaught 5xx / non-HTTP exception on API routes with full context
        // so prod debugging doesn't require flipping APP_DEBUG=true.
        $exceptions->report(function (\Throwable $e) {
            if (!request()->is('api/*')) {
                return;
            }

            $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
            // Skip well-known client errors (401/403/404/422) — they're not bugs.
            if (in_array($status, [401, 403, 404, 422], true)) {
                return;
            }

            \Illuminate\Support\Facades\Log::error('API exception: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
                'url'       => request()->fullUrl(),
                'method'    => request()->method(),
                'ip'        => request()->ip(),
                'user_id'   => optional(request()->user())->id,
                'trace'     => collect(explode("\n", $e->getTraceAsString()))->take(8)->implode("\n"),
            ]);
        });

        $exceptions->respond(function (Response $response) {
            if ($response->getStatusCode() === 401) {
                if (request()->is('api/*')) {
                    $notify[] = 'Unauthorized request';
                    return response()->json([
                        'remark' => 'unauthenticated',
                        'status' => 'error',
                        'message' => ['error' => $notify]
                    ], 401);
                }
            }
            return $response;
        });
    })->create();
