<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VendorWebsite\VendorWebsiteController;
use App\Http\Controllers\VendorWebsite\GuestAuthController;
use App\Http\Controllers\VendorWebsite\GuestDashboardController;

$appUrl = config('app.url');
$mainHost = parse_url($appUrl, PHP_URL_HOST) ?? $appUrl;

$vendorRoutes = function () {
    // Home / Landing page
    Route::get('/', [VendorWebsiteController::class, 'index'])->name('vendor.home');

    // Business model section pages (dynamic: /hotel, /restaurant, /bar, /banquet, /resort)
    $modules = ['hotel', 'restaurant', 'bar', 'banquet', 'resort'];
    foreach ($modules as $module) {
        Route::get('/' . $module, function () use ($module) {
            $website = app(\App\Services\VendorContext::class)->getWebsite();
            $activeModule = $website->activeModules()->byModule($module)->first();
            if (!$activeModule) abort(404);
            return app(VendorWebsiteController::class)->modulePage($activeModule);
        })->name('vendor.' . $module);
    }

    // Rooms
    Route::get('/rooms', [VendorWebsiteController::class, 'rooms'])->name('vendor.rooms');
    Route::get('/rooms/{slug}', [VendorWebsiteController::class, 'roomDetail'])->name('vendor.room.detail');

    // Static pages
    Route::get('/about', [VendorWebsiteController::class, 'about'])->name('vendor.about');
    Route::get('/contact', [VendorWebsiteController::class, 'contact'])->name('vendor.contact');

    // Booking
    Route::get('/book/{room_id?}', [VendorWebsiteController::class, 'book'])->name('vendor.book');

    // Guest Authentication
    Route::get('/guest/login', [GuestAuthController::class, 'showLogin'])->name('vendor.guest.login');
    Route::post('/guest/login', [GuestAuthController::class, 'login'])->name('vendor.guest.login.post');
    Route::get('/guest/register', [GuestAuthController::class, 'showRegister'])->name('vendor.guest.register');
    Route::post('/guest/register', [GuestAuthController::class, 'register'])->name('vendor.guest.register.post');
    Route::post('/guest/logout', [GuestAuthController::class, 'logout'])->name('vendor.guest.logout');

    // Guest Dashboard (protected)
    Route::middleware('auth:guest')->prefix('guest')->name('vendor.guest.')->group(function () {
        Route::get('/dashboard', [GuestDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/bookings', [GuestDashboardController::class, 'bookings'])->name('bookings');
        Route::get('/booking/{id}', [GuestDashboardController::class, 'bookingDetail'])->name('booking.detail');
        Route::get('/profile', [GuestDashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [GuestDashboardController::class, 'updateProfile'])->name('profile.update');
    });

    // CMS page catch-all (must be last)
    Route::get('/{slug}', [VendorWebsiteController::class, 'page'])->name('vendor.page');
};

// Subdomains
Route::group([
    'domain' => '{subdomain}.' . $mainHost,
    'middleware' => ['web'],
], $vendorRoutes);

// Custom Domains
Route::group([
    'domain' => '{domain}',
    'where' => ['domain' => '^(?!' . preg_quote($mainHost) . '$).*$'],
    'middleware' => ['web'],
], $vendorRoutes);
