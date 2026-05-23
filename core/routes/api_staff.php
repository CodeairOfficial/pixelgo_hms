<?php

use App\Http\Controllers\Api\Staff\Auth\LoginController as StaffLoginController;
use App\Http\Controllers\Api\Staff\HousekeepingController;
use App\Http\Controllers\Api\Owner\LaundryController;
use App\Http\Controllers\Api\Owner\MaintenanceController;
use App\Http\Controllers\Api\Owner\NotificationController as OwnerNotificationController;
use App\Http\Controllers\Api\Owner\Restaurant\KitchenController;
use Illuminate\Support\Facades\Route;

Route::post('login', [StaffLoginController::class, 'login']);

Route::middleware(['auth:sanctum', 'staff', 'outlet.resolve'])->group(function () {
    Route::prefix('notifications')->controller(OwnerNotificationController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('read/{id}', 'read');
        Route::post('read-all', 'readAll');
        Route::post('update-fcm-token', 'updateFcmToken');
    });

    Route::prefix('housekeeping')->controller(HousekeepingController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('{id}', 'show');
        Route::post('status/{id}', 'updateStatus');
        Route::post('{id}/checklist/{checklistId}', 'toggleChecklistItem');
    });

    Route::prefix('operations/laundry')->controller(LaundryController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('{id}/status', 'updateStatus');
    });

    Route::prefix('maintenance')->controller(MaintenanceController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('store', 'store');
        Route::post('status/{id}', 'updateStatus');
    });

    Route::prefix('restaurant/kitchen')->controller(KitchenController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('status/{id}', 'updateStatus');
    });
});
