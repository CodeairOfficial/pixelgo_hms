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
Route::post('password/email', [\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class, 'sendResetCodeEmail']);

// Protected routes
Route::middleware(['auth:sanctum', 'owner', 'outlet.resolve'])->group(function () {
    
    // Dashboard & Analytics
    Route::controller(\App\Http\Controllers\Api\Owner\DashboardController::class)->group(function () {
        Route::get('dashboard', 'index');
        Route::get('analytics/advanced', 'advancedAnalytics');
        Route::get('analytics/real-time', 'realTimeMetrics');
        Route::get('analytics/revenue', 'revenueAnalytics');
        Route::get('analytics/occupancy', 'occupancyAnalytics');
    });
    
    // Staff Performance
    Route::controller(\App\Http\Controllers\Api\Owner\StaffPerformanceController::class)->prefix('staff-performance')->group(function () {
        Route::get('/', 'index');
        Route::get('trends', 'performanceTrends');
        Route::get('report/{staffId}', 'staffReport');
        Route::get('department/{departmentId}', 'departmentPerformance');
        Route::get('download-report', 'downloadReport');
    });
    
    // Recommendations - Now implemented with proper controller
    Route::controller(\App\Http\Controllers\Api\Owner\RecommendationController::class)->prefix('recommendations')->group(function () {
        Route::get('/', 'index');
        Route::get('performance', 'performance');
        Route::get('upselling', 'upselling');
        Route::post('feedback/{id}', 'submitFeedback');
        Route::post('train', 'train');
    });
    
    // Webhooks - Now implemented with proper controller
    Route::controller(\App\Http\Controllers\Api\Owner\WebhookController::class)->prefix('webhooks')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::post('/{id}/test', 'test');
        Route::post('/{id}/retry/{eventId}', 'retry');
        Route::get('/events', 'events');
        Route::get('/deliveries', 'deliveries');
    });
    
    // Custom Reports - Now implemented with proper controller
    Route::controller(\App\Http\Controllers\Api\Owner\CustomReportController::class)->prefix('custom-reports')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'create');
        Route::get('/{id}', 'show');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::post('/{id}/generate', 'generate');
        Route::get('/{id}/download', 'download');
        Route::get('/templates', 'templates');
    });
    
    // Multi-currency - Now implemented with proper controller
    Route::controller(\App\Http\Controllers\Api\Owner\CurrencyController::class)->prefix('currencies')->group(function () {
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
    
    Route::controller(\App\Http\Controllers\Api\Owner\StaffController::class)->prefix('staff')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'save');
        Route::get('/{id}', 'status');
        // NOTE: POST /{id}/login (staff impersonation via loginUsingId) was
        // removed (Group 1, FA-029). Staff sign in only through
        // POST /api/staff/login with email + password.
    });
    
    Route::controller(\App\Http\Controllers\Api\Owner\HotelController::class)->prefix('hotel')->group(function () {
        Route::get('settings', 'settings');
        Route::post('settings/update', 'updateSettings');
    });
    
    Route::controller(\App\Http\Controllers\Api\Owner\BookingController::class)->prefix('bookings')->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::post('/{id}/manage', 'manage');
        Route::post('/{id}/cancel', 'cancel');
    });
    
    Route::controller(\App\Http\Controllers\Api\Owner\ReportController::class)->prefix('reports')->group(function () {
        Route::get('transaction', 'transaction');
        Route::get('bookings', 'bookings');
        Route::get('late-checkouts', 'lateCheckouts');
        Route::get('waived-amounts', 'waivedAmounts');
        Route::get('loyalty-tracking', 'loyaltyTracking');
        Route::get('aggregated-overview', 'aggregatedOverview');
        Route::get('hotel-comparison', 'hotelComparison');
    });
});