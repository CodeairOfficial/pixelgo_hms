<?php

use Illuminate\Support\Facades\Route;

Route::namespace('Auth')->group(function () {
    Route::controller('LoginController')->group(function () {
        Route::get('login', 'showLoginForm')->name('login');
        Route::post('login', 'login');
        Route::get('logout', 'logout')->middleware('reseller')->name('logout');
    });

    Route::controller('RegisterController')->group(function () {
        Route::get('register', 'showRegistrationForm')->name('register');
        Route::post('register', 'register');
    });

    Route::controller('ForgotPasswordController')->group(function () {
        Route::get('password/reset', 'showLinkRequestForm')->name('password.request');
        Route::post('password/email', 'sendResetCodeEmail')->name('password.email');
        Route::get('password/code-verify', 'codeVerify')->name('password.code.verify');
        Route::post('password/verify-code', 'verifyCode')->name('password.verify.code');
    });

    Route::controller('ResetPasswordController')->group(function () {
        Route::post('password/reset', 'reset')->name('password.update');
        Route::get('password/reset/{token}', 'showResetForm')->name('password.reset');
    });
});

Route::middleware(['reseller', 'check.status'])->group(function () {
    Route::controller('ResellerController')->group(function () {
        Route::get('dashboard', 'dashboard')->name('dashboard');
        Route::get('profile', 'profile')->name('profile');
        Route::post('profile', 'submitProfile');
        Route::get('change-password', 'changePassword')->name('change.password');
        Route::post('change-password', 'submitPassword');

        // Referrals
        Route::get('referrals', 'referrals')->name('referrals');
        Route::get('referral/detail/{id}', 'referralDetail')->name('referral.detail');

        // Commissions
        Route::get('commissions', 'commissions')->name('commissions');

        // Changelog
        Route::get('changelog/unviewed', 'getUnviewed')->name('changelog.unviewed');
        Route::post('changelog/mark-viewed', 'markAsViewed')->name('changelog.mark-viewed');
        Route::post('changelog/hide-popup', 'hideChangelogPopup')->name('changelog.hide-popup');
        Route::get('changelog', 'index')->name('changelog.index');
    });

    // Withdrawals
    Route::controller('WithdrawController')->group(function () {
        Route::get('withdraw', 'withdrawMethods')->name('withdraw');
        Route::post('withdraw', 'withdrawStore');
        Route::get('withdraw/preview', 'withdrawPreview')->name('withdraw.preview');
        Route::post('withdraw/preview', 'withdrawSubmit');
        Route::get('withdraw/history', 'withdrawLog')->name('withdraw.history');
    });
});
