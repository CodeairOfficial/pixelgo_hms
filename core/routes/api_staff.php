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

    // B4: login-as exit. The impersonated token lives on the staff API
    // (owner.api would 403 it), so exit is reachable here; the token
    // itself is the credential and exit() revokes it.
    Route::post('login-as/exit', [\App\Http\Controllers\Api\Owner\LoginAsController::class, 'exit']);

    // Group 8 (FA-322): staff bootstrap — identity, role +
    // permissions, authorised outlets, device-linked state.
    Route::get('me', [StaffLoginController::class, 'me']);

    // Group 8 (FA-107): device linking. The old verify-sim route is
    // gone: it accepted any SIM hash and 500d on a missing column.
    Route::post('auth/verify-device', [OperationsController::class, 'verifyDevice']);
    Route::post('outlets/switch', [OperationsController::class, 'switchOutlet']);

    // Unified Scope & Multi-Property Switcher
    Route::prefix('scope')->controller(\App\Http\Controllers\Api\Owner\ScopeController::class)->group(function () {
        Route::get('/', 'getScope');
        Route::post('switch', 'switchScope');
    });

    // Guest Requests Operational Lifecycle
    Route::prefix('guest-requests')->controller(OperationsController::class)->middleware('check.permission:guest_requests.manage,guest_requests.view')->group(function () {
        Route::get('/', 'getGuestRequests');
        Route::post('status/{id}', 'updateGuestRequestStatus');
    });

    // POS & KOT Operations
    Route::prefix('pos')->controller(OperationsController::class)->middleware('check.permission:pos.sell,pos.view')->group(function () {
        // Group 9: tables + menu for the staff KOT screen.
        Route::get('/', 'posData');
        Route::post('kot/fire', 'fireKot');
    });

    // Group 9 sweep: the notifications index route was removed (no
    // staff UI calls it); read / read-all / FCM token stay.
    Route::prefix('notifications')->controller(OwnerNotificationController::class)->group(function () {
        Route::post('read/{id}', 'read');
        Route::post('read-all', 'readAll');
        Route::post('update-fcm-token', 'updateFcmToken');
    });

    Route::prefix('housekeeping')->controller(HousekeepingController::class)->middleware('check.permission:housekeeping.manage,housekeeping.view,housekeeping.own_tasks')->group(function () {    // B4: audit log (read-only) for staff holding audit.view
    // (Auditor / Accounts templates).
    Route::prefix('audit-logs')->controller(\App\Http\Controllers\Api\Owner\AuditLogController::class)->middleware('check.permission:audit.view')->group(function () {
        Route::get('/', 'index');
        Route::get('{id}', 'show');
    });


        Route::get('/', 'index');
        Route::get('{id}', 'show');
        Route::post('status/{id}', 'updateStatus');
        Route::post('{id}/checklist/{checklistId}', 'toggleChecklistItem');
    });

    Route::prefix('operations/laundry')->controller(LaundryController::class)->middleware('check.permission:housekeeping.manage,housekeeping.view')->group(function () {
        Route::get('/', 'index');
        Route::post('{id}/status', 'updateStatus');
    });


    // Group 9 sweep: maintenance store + status routes removed (no
    // staff UI calls them); the index stays.
    Route::prefix('maintenance')->controller(MaintenanceController::class)->middleware('check.permission:maintenance.manage,maintenance.view')->group(function () {
        Route::get('/', 'index');
    });

    Route::prefix('restaurant/kitchen')->controller(KitchenController::class)->middleware('check.permission:kds.update,kds.view')->group(function () {
        Route::get('/', 'index');
        Route::post('status/{id}', 'updateStatus');
        // Group 9: dispatch/serve a ready ticket. The owner side already
        // had complete(); staff had no route for it, so the KDS could
        // never finish a ticket.
        Route::post('{id}/complete', 'complete');
    });
});
