<?php

use Illuminate\Support\Facades\Route;


Route::post('login', [\App\Http\Controllers\Api\Auth\LoginController::class, 'login']);

Route::namespace('User\Auth')->middleware('guest')->group(function () {
    Route::controller('\\App\\Http\\Controllers\\User\\Auth\\SocialiteController')->group(function () {
        Route::get('social-login/{provider}', 'socialLogin');
        Route::get('social-login/callback/{provider}', 'callback');
    });
});

Route::name('user.')->group(function () {
    Route::middleware(['auth:sanctum'])->group(function () {
        
        Route::controller(\App\Http\Controllers\Api\User\BanquetController::class)->prefix('banquets')->group(function () {
            Route::get('venues', 'venues')->name('venues');
            Route::get('venues/{venueId}/packages', 'packages')->name('venues.packages');
            Route::post('check-availability', 'checkAvailability')->name('check.availability');
            Route::post('quick-book', 'quickBook')->name('quick.book');
        });

        Route::middleware(['check.status'])->group(function () {
            // Payment
            Route::controller('\\App\\Http\\Controllers\\Gateway\\PaymentController')->prefix('payment')->group(function () {
                Route::any('/', 'deposit');
                Route::post('insert', 'depositInsert');
                Route::get('confirm', 'depositConfirm');
                Route::get('manual', 'manualDepositConfirm');
                Route::post('manual', 'manualDepositUpdate');
            });

            Route::post('add-device-token', '\App\Http\Controllers\Api\User\UserController@addDeviceToken');
            Route::post('notifications/update-fcm-token', '\App\Http\Controllers\Api\User\NotificationController@updateFcmToken');
        });
    });
});
