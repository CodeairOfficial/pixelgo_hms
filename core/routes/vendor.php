<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VendorWebsite\VendorWebsiteController;

// Debugging / Host Resolution
$appUrl = config('app.url');
$mainHost = parse_url($appUrl, PHP_URL_HOST) ?? $appUrl;

// Define the Vendor Routes Closure
$vendorRoutes = function () {
    // These routes will use the 'theme' view namespace registered in middleware
    
    // Home
    Route::get('/', [VendorWebsiteController::class, 'index'])->name('vendor.home');
    
    // Rooms
    Route::get('/rooms', [VendorWebsiteController::class, 'rooms'])->name('vendor.rooms');
    Route::get('/rooms/{slug}', [VendorWebsiteController::class, 'roomDetail'])->name('vendor.room.detail');
    
    // About, Contact, etc.
    Route::get('/about', [VendorWebsiteController::class, 'about'])->name('vendor.about');
    Route::get('/contact', [VendorWebsiteController::class, 'contact'])->name('vendor.contact');
    
    // Booking
    Route::get('/book/{room_id?}', [VendorWebsiteController::class, 'book'])->name('vendor.book');
    
    // Guest Authentication (Login/Register/Dashboard)
    // We can implement these later or point to existing ones
};

// Subdomains
Route::group([
    'domain' => '{subdomain}.' . $mainHost,
    'middleware' => ['web'], // TenantCustomDomainMiddleware is already in 'web' group
], $vendorRoutes);

// Custom Domains (excluding main host)
Route::group([
    'domain' => '{domain}',
    'where' => ['domain' => '^(?!' . preg_quote($mainHost) . '$).*$'],
    'middleware' => ['web'],
], $vendorRoutes);
