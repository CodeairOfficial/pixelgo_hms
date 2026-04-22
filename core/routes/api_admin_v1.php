<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API v1 routes for administrators. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group and "api.version:v1" middleware.
|
*/

// Public routes
Route::post('login', [\App\Http\Controllers\Api\V1\Admin\Auth\LoginController::class, 'login']);

// Protected routes
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    
    // Dashboard & Analytics
    Route::controller(\App\Http\Controllers\Api\V1\Admin\DashboardController::class)->group(function () {
        Route::get('dashboard', 'index');
        Route::get('analytics/system', 'systemAnalytics');
        Route::get('analytics/performance', 'performanceAnalytics');
        Route::get('analytics/revenue', 'revenueAnalytics');
    });
    
    // System Management
    Route::controller(\App\Http\Controllers\Api\V1\Admin\SystemController::class)->prefix('system')->group(function () {
        Route::get('health', 'health');
        Route::get('performance', 'performance');
        Route::get('logs', 'logs');
        Route::post('maintenance', 'maintenance');
        Route::post('backup', 'backup');
    });
    
    // User Management
    Route::controller(\App\Http\Controllers\Api\V1\Admin\UserController::class)->prefix('users')->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::post('/', 'store');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::post('/{id}/status', 'updateStatus');
        Route::post('/{id}/kyc', 'kycVerification');
    });
    
    // Owner Management
    Route::controller(\App\Http\Controllers\Api\V1\Admin\OwnerController::class)->prefix('owners')->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::post('/', 'store');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::post('/{id}/status', 'updateStatus');
        Route::post('/{id}/verify', 'verify');
    });
    
    // Hotel Management
    Route::controller(\App\Http\Controllers\Api\V1\Admin\HotelController::class)->prefix('hotels')->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'show');
        Route::post('/', 'store');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::post('/{id}/status', 'updateStatus');
        Route::post('/{id}/verify', 'verify');
    });
    
    // Settings
    Route::controller(\App\Http\Controllers\Api\V1\Admin\SettingController::class)->prefix('settings')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'update');
        Route::get('general', 'general');
        Route::post('general', 'updateGeneral');
        Route::get('payment', 'payment');
        Route::post('payment', 'updatePayment');
        Route::get('notification', 'notification');
        Route::post('notification', 'updateNotification');
        Route::get('security', 'security');
        Route::post('security', 'updateSecurity');
    });
    
    // Reports
    Route::controller(\App\Http\Controllers\Api\V1\Admin\ReportController::class)->prefix('reports')->group(function () {
        Route::get('financial', 'financial');
        Route::get('booking', 'booking');
        Route::get('user', 'user');
        Route::get('owner', 'owner');
        Route::get('system', 'system');
        Route::post('generate', 'generate');
        Route::get('download/{id}', 'download');
    });
    
    // Legacy compatibility routes
    Route::controller(\App\Http\Controllers\Api\V1\Admin\AdminController::class)->group(function () {
        Route::get('profile', 'profile');
        Route::post('profile/update', 'profileUpdate');
        Route::get('notifications', 'notifications');
        Route::post('notifications/read/{id}', 'notificationRead');
    });
});