<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 Owner Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API v1 routes for owners. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group and "api.version:v1" middleware.
|
*/

// Public routes
Route::post('login', [\App\Http\Controllers\Api\Owner\Auth\LoginController::class, 'login']);
// Group 4 (FA-147/FA-148): v1 twins of the dead reset endpoints.
Route::post('password/email', [\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class, 'sendResetCodeEmail']);
Route::post('password/verify-code', [\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class, 'verifyCode']);
Route::post('password/reset', [\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class, 'resetPassword']);

// Protected routes
// Group 4: 'owner' (RedirectIfNotOwner) 302-redirected bearer-token users
// to /vendor, breaking the v1 owner API for legitimate owners. owner.api
// enforces main-owner-only with a proper 403, and outlet.resolve:strict
// requires a resolvable outlet context on writes.
Route::middleware(['auth:sanctum', 'owner.api', 'outlet.resolve:strict'])->group(function () {

    // Group 4: owner logout was dead on v1 too (method existed, no route).
    Route::post('logout', [\App\Http\Controllers\Api\Owner\Auth\LoginController::class, 'logout']);
    
    // Dashboard & Analytics
    Route::controller(\App\Http\Controllers\Api\Owner\DashboardController::class)->middleware('check.permission:owner.dashboard')->group(function () {
        Route::get('dashboard', 'index');
        Route::get('analytics/advanced', 'advancedAnalytics');
        Route::get('analytics/real-time', 'realTimeMetrics');
        Route::get('analytics/revenue', 'revenueAnalytics');
        Route::get('analytics/occupancy', 'occupancyAnalytics');
    });
    
    // Staff Performance
    Route::controller(\App\Http\Controllers\Api\Owner\StaffPerformanceController::class)->prefix('staff-performance')->middleware('check.permission:hrm.view')->group(function () {
        Route::get('/', 'index');
        Route::get('trends', 'performanceTrends');
        Route::get('department/{departmentId}', 'departmentPerformance');
    });
    
    // Recommendations - Now implemented with proper controller
    Route::controller(\App\Http\Controllers\Api\Owner\RecommendationController::class)->prefix('recommendations')->middleware('check.permission:reports.view')->group(function () {
        Route::get('/', 'index');
        Route::get('performance', 'performance');
        Route::get('upselling', 'upselling');
        Route::post('feedback/{id}', 'submitFeedback');
        Route::post('train', 'train');
    });
    
    // Webhooks - Now implemented with proper controller
    Route::controller(\App\Http\Controllers\Api\Owner\WebhookController::class)->prefix('webhooks')->middleware('check.permission:settings.edit')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::post('/{id}/test', 'test');
        Route::post('/{id}/retry/{eventId}', 'retry');
        Route::get('/events', 'events');
        Route::get('/deliveries', 'deliveries');
    });
    
    
    // Multi-currency - Now implemented with proper controller
    Route::controller(\App\Http\Controllers\Api\Owner\CurrencyController::class)->prefix('currencies')->middleware('check.permission:finance.view')->group(function () {
        Route::get('/', 'index');
        Route::get('/rates', 'exchangeRates');
        Route::post('/convert', 'convert');
        Route::post('/update-rates', 'updateRates');
    });
    
    // Legacy compatibility routes (redirect to v1 controllers)
    Route::controller(\App\Http\Controllers\Api\Owner\OwnerController::class)->group(function () {
        Route::get('profile', 'profile');
        Route::post('profile/update', 'profileUpdate');
        Route::get('notifications', 'notifications');
        Route::post('notifications/read/{id}', 'notificationRead');
        Route::post('notifications/read-all', 'readAll');
    });
    
    Route::controller(\App\Http\Controllers\Api\Owner\StaffController::class)->prefix('staff')->middleware('check.permission:team.manage,hrm.manage')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'save');
        // NOTE: POST /{id}/login (staff impersonation via loginUsingId) was
        // removed (Group 1, FA-029). Staff sign in only through
        // POST /api/staff/login with email + password.
    });
    
    Route::controller(\App\Http\Controllers\Api\Owner\HotelController::class)->prefix('hotel')->middleware('check.permission:settings.edit')->group(function () {
        Route::get('settings', 'settings');
        Route::post('settings/update', 'updateSettings');
    });
    
    Route::controller(\App\Http\Controllers\Api\Owner\BookingController::class)->prefix('bookings')->middleware('check.permission:bookings.view,bookings.edit,bookings.refund_void')->group(function () {    // B4: audit log (read-only).
    Route::controller(\App\Http\Controllers\Api\Owner\AuditLogController::class)->prefix('audit-logs')->middleware('check.permission:audit.view')->group(function () {
        Route::get('', 'index');
        Route::get('{id}', 'show');
    });


        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::post('/{id}/manage', 'manage');
        Route::post('/{id}/cancel', 'cancel');
    });
    
});