<?php

use App\Http\Controllers\Api\Staff\Auth\LoginController as StaffLoginController;
use App\Http\Controllers\Api\Staff\HousekeepingController;
use App\Http\Controllers\Api\Staff\OperationsController;
use App\Http\Controllers\Api\Owner\LaundryController;
use App\Http\Controllers\Api\Owner\MaintenanceController;
use App\Http\Controllers\Api\Owner\NotificationController as OwnerNotificationController;
use App\Http\Controllers\Api\Owner\Restaurant\KitchenController;
use Illuminate\Support\Facades\Route;

Route::post('login', [StaffLoginController::class, 'login']);

// Group 4 (FA-058): staff.permission enforces Role::hasPermission on the
// staff API, and outlet.resolve:strict requires a resolvable outlet
// context on writes.
Route::middleware(['auth:sanctum', 'staff', 'staff.permission', 'outlet.resolve:strict'])->group(function () {

    // Group 4: staff logout was dead (no method, no route).
    Route::post('logout', [StaffLoginController::class, 'logout']);

    // Group 8 (FA-322): staff bootstrap — identity, role +
    // permissions, authorised outlets, device-linked state.
    Route::get('me', [StaffLoginController::class, 'me']);

    // Group 8 (FA-107): device linking. The old verify-sim route is
    // gone: it accepted any SIM hash and 500d on a missing column.
    Route::post('auth/verify-device', [OperationsController::class, 'verifyDevice']);
    Route::get('outlets', [OperationsController::class, 'getOutlets']);
    Route::post('outlets/switch', [OperationsController::class, 'switchOutlet']);

    // Guest Requests Operational Lifecycle
    Route::prefix('guest-requests')->controller(OperationsController::class)->group(function () {
        Route::get('/', 'getGuestRequests');
        Route::post('status/{id}', 'updateGuestRequestStatus');
    });

    // POS & KOT Operations
    Route::prefix('pos')->controller(OperationsController::class)->group(function () {
        Route::post('kot/fire', 'fireKot');
    });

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
