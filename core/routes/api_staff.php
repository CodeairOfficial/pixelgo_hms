<?php

use Illuminate\Support\Facades\Route;

Route::post('login', [\App\Http\Controllers\Api\Staff\Auth\LoginController::class, 'login']);

Route::middleware(['auth:sanctum', 'staff', 'outlet.resolve'])->group(function () {
    Route::prefix('housekeeping')->controller(\App\Http\Controllers\Api\Staff\HousekeepingController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('{id}', 'show');
        Route::post('status/{id}', 'updateStatus');
        Route::post('{id}/checklist/{checklistId}', 'toggleChecklistItem');
    });

    Route::prefix('operations/laundry')->controller(\App\Http\Controllers\Api\Owner\LaundryController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('{id}/status', 'updateStatus');
    });

    Route::prefix('maintenance')->controller(\App\Http\Controllers\Api\Owner\MaintenanceController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('store', 'store');
        Route::post('status/{id}', 'updateStatus');
    });

    Route::prefix('restaurant/kitchen')->controller(\App\Http\Controllers\Api\Owner\Restaurant\KitchenController::class)->group(function () {
        Route::get('/', 'index');
        Route::post('status/{id}', 'updateStatus');
    });
});

