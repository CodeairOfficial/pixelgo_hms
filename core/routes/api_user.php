<?php

use Illuminate\Support\Facades\Route;

Route::post('login', [\App\Http\Controllers\Api\User\Auth\LoginController::class, 'login']);


use Illuminate\Support\Facades\Route;

Route::namespace('User\Auth')->middleware('guest')->group(function () {
    Route::controller('\\App\\Http\\Controllers\\User\\Auth\\SocialiteController')->group(function () {
        Route::get('social-login/{provider}', 'socialLogin');
        Route::get('social-login/callback/{provider}', 'callback');
    });
});

Route::name('user.')->group(function () {
    Route::middleware(['auth:sanctum'])->group(function () {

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
        });
    });
});
