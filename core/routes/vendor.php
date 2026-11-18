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

    // Guest booking requests for the non-room models (restaurant / bar /
    // banquet). Hotel + resort keep the rooms flow (/book). The {module}
    // constraint means /hotel/book or /resort/book 404 here instead of
    // silently becoming a restaurant request.
    Route::get('/{module}/book', [VendorWebsiteController::class, 'moduleBook'])->where('module', 'restaurant|bar|banquet')->name('vendor.module.book');
    Route::post('/{module}/book', [VendorWebsiteController::class, 'storeModuleBooking'])->where('module', 'restaurant|bar|banquet')->name('vendor.module.book.store');

    // Rooms
    Route::get('/rooms', [VendorWebsiteController::class, 'rooms'])->name('vendor.rooms');
    Route::get('/rooms/{slug}', [VendorWebsiteController::class, 'roomDetail'])->name('vendor.room.detail');

    // S8 outlet selection + S27 search (before the /{slug} catch-all:
    // both would otherwise be swallowed by page() and 404).
    Route::get('/outlets', [VendorWebsiteController::class, 'outlets'])->name('vendor.outlets');
    Route::get('/search', [VendorWebsiteController::class, 'search'])->name('vendor.search');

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

    // S11 forgot / reset password (guests broker, see config/auth.php)
    Route::get('/guest/forgot-password', [GuestAuthController::class, 'showForgotPassword'])->name('vendor.guest.password.request');
    Route::post('/guest/forgot-password', [GuestAuthController::class, 'sendResetLink'])->name('vendor.guest.password.email');
    Route::get('/guest/reset-password/{token}', [GuestAuthController::class, 'showResetForm'])->name('vendor.guest.password.reset');
    Route::post('/guest/reset-password/{token}', [GuestAuthController::class, 'resetPassword'])->name('vendor.guest.password.update');

    // Guest Dashboard (protected)
    Route::middleware('auth:guest')->prefix('guest')->name('vendor.guest.')->group(function () {
        Route::get('/dashboard', [GuestDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/bookings', [GuestDashboardController::class, 'bookings'])->name('bookings');
        Route::get('/booking/{id}', [GuestDashboardController::class, 'bookingDetail'])->name('booking.detail');
        // S13: guest cancels their own booking (mirrors the API
        // UserController::cancelBooking rules for the guest guard).
        Route::post('/booking/{id}/cancel', [GuestDashboardController::class, 'cancelBooking'])->name('booking.cancel');
        Route::get('/profile', [GuestDashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [GuestDashboardController::class, 'updateProfile'])->name('profile.update');
        // Group 10 (FA-195/205): reviews() + submitReview() existed
        // with no routes — the sidebar link 404d and the
        // booking-detail review form 500d on its route() call.
        Route::get('/reviews', [GuestDashboardController::class, 'reviews'])->name('reviews');
        Route::post('/reviews', [GuestDashboardController::class, 'submitReview'])->name('reviews.submit');
    });

    // Guest dashboard preview. Registered here BEFORE the /{slug}
    // catch-all below: on vendor hosts the catch-all would otherwise
    // swallow /guest-preview first and 404 (page() firstOrFail on a
    // missing CMS page), which is where every login/register
    // redirect lands. The main-domain copy stays in web.php; both
    // generate the same /guest-preview URL.
    Route::get('/guest-preview', [GuestDashboardController::class, 'index'])->middleware('auth:guest')->name('guest.preview');

    // CMS page catch-all (must be last). sw.js / manifest.json are
    // real top-level routes in web.php (PWA): the catch-all must not
    // swallow them, or the service-worker fetch 500s on a null website.
    // Gaps-fix 2026-11-14 (S12): the where pattern MUST NOT match
    // slashes. The old `.*` let {slug} swallow every multi-segment
    // path on the subdomain (/booking/kyc, /booking/checkout, /booking)
    // before web.php's routes were reached, so the KYC form 404d and
    // the guest checkout flow was unreachable. [^/]+ keeps it to
    // single-segment CMS page slugs only. The lookahead also spares the
    // single-segment web.php vendor routes (/offers, /stories,
    // /experiences, /booking), which the catch-all would otherwise
    // swallow and 404 on every vendor subdomain.
    Route::get('/{slug}', [VendorWebsiteController::class, 'page'])
        ->where('slug', '^(?!sw\.js$|manifest\.json$|offers$|stories$|experiences$|booking$)[^/]+$')
        ->name('vendor.page');
};

// Group 10: the custom-domain group MUST register FIRST. Both groups
// register the same route names, and the LAST registration owns the
// named-route index — if the custom-domain group were last, every
// route('vendor.*') call would resolve to its {domain} param and URL
// generation would fail (missing 'domain') or build a bare-host URL.
// With the subdomain group last, generation resolves to
// {subdomain}.<mainHost> and fills the subdomain from the current
// request. Matching is unaffected by the order: {domain} ([^.]+) can
// never match a dotted subdomain host, and {subdomain}.<mainHost> can
// never match a bare custom host.
Route::group([
    'domain' => '{domain}',
    'where' => ['domain' => '^(?!' . preg_quote($mainHost) . '$).*$'],
    'middleware' => ['web'],
], $vendorRoutes);

// Subdomains
Route::group([
    'domain' => '{subdomain}.' . $mainHost,
    'middleware' => ['web'],
], $vendorRoutes);
