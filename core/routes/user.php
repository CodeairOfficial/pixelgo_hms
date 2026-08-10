<?php

use Illuminate\Support\Facades\Route;

Route::namespace('User\Auth')->middleware('guest')->name('user.')->group(function () {
    Route::controller('\\App\\Http\\Controllers\\User\\Auth\\SocialiteController')->group(function () {
        Route::get('social-login/{provider}', 'socialLogin')->name('social.login');
        Route::get('social-login/callback/{provider}', 'callback')->name('social.login.callback');
    });
});

Route::name('user.')->group(function () {
    Route::middleware('auth')->group(function () {

        Route::middleware(['check.status'])->group(function () {
            // Payment
            Route::controller('\\App\\Http\\Controllers\\Gateway\\PaymentController')->prefix('payment')->name('deposit.')->group(function () {
                Route::any('/', 'deposit')->name('index');
                Route::post('insert', 'depositInsert')->name('insert');
                Route::get('confirm', 'depositConfirm')->name('confirm');
                Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
                Route::post('manual', 'manualDepositUpdate')->name('manual.update');
            });

            Route::post('add-device-token', '\App\Http\Controllers\User\UserController@addDeviceToken')->name('add.device.token');
        });
    });
});
