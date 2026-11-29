<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 User Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API v1 routes for regular users. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group and "api.version:v1" middleware.
|
*/

// Public routes
Route::controller(\App\Http\Controllers\Api\User\Auth\LoginController::class)->group(function () {
    Route::post('login', 'login');
    // NOTE: the unverified POST social-login route was removed (Group 1,
    // FA-043). Social login lives only in the verified flow:
    // App\Http\Controllers\Api\Auth\LoginController (POST /api/social-login
    // and POST /api/v1/social-login), which verifies the token server-side.
});

// Temporarily commented out to allow migrations to run - missing __invoke method
// Route::post('register', \App\Http\Controllers\Api\User\Auth\RegisterController::class);

Route::controller(\App\Http\Controllers\Api\User\Auth\ForgotPasswordController::class)->prefix('password')->group(function () {
    Route::post('email', 'sendResetCodeEmail');
    Route::post('verify-code', 'verifyCode');
    Route::post('reset', 'reset');
});

// Phase 3: Instant Booking & Holds (accessible without mandatory login for seamless checkout)
Route::controller(\App\Http\Controllers\Api\User\InstantBookingController::class)->prefix('bookings')->group(function () {
    Route::post('hold', 'hold');
    Route::post('', 'book');
});

// Protected routes
Route::middleware(['auth:sanctum', 'check.status'])->group(function () {
    
    // User Profile
    Route::controller(\App\Http\Controllers\Api\User\ProfileController::class)->prefix('profile')->group(function () {
        Route::get('/', 'show');
        Route::post('/', 'update');
        Route::post('password', 'changePassword');
        Route::post('avatar', 'updateAvatar');
        Route::delete('account', 'deleteAccount');
    });
    
    // Dashboard
    Route::controller(\App\Http\Controllers\Api\User\DashboardController::class)->group(function () {
        Route::get('dashboard', 'index');
        Route::get('home', 'home');
        Route::get('user-info', 'userInfo');
    });
    
    // Group 5 (2026-11-12): the v1 user booking controller and the v1 hotel
    // controller are DELETED (zero callers in either app or the web views;
    // see fake-api-audit/group5-rebuild-vs-delete.md). Hotel booking runs
    // on POST /api/booking-request/send, My Bookings / detail / cancel on
    // the legacy Api\UserController trio, and discovery on the public
    // vendor/outlets endpoints. Do not re-add these route groups.
    // Group 7: guest property reviews (hotels & outlets).
    Route::controller(\App\Http\Controllers\Api\User\ReviewController::class)->group(function () {
        Route::get('hotels/{id}/reviews', 'index');
        Route::post('hotels/{id}/review', 'store');
        Route::get('outlets/{id}/reviews', 'index');
        Route::post('outlets/{id}/review', 'store');
    });

    // Wishlist
    Route::controller(\App\Http\Controllers\Api\User\WishlistController::class)->prefix('wishlist')->group(function () {
        Route::get('/', 'index');
        Route::post('toggle', 'toggle');
        Route::get('check', 'check');
    });

    // Phase 5: Dining Table Reservations & Orders
    Route::controller(\App\Http\Controllers\Api\User\DiningBookingController::class)->group(function () {
        Route::post('dining/{outletId}/table-reservations', 'bookTable');
        Route::get('dining-reservations', 'myReservations');
        Route::post('dining-reservations/{id}/cancel', 'cancelReservation');
        Route::post('restaurants/{outletId}/orders', 'placeRestaurantOrder');
        Route::post('bars/{outletId}/orders', 'placeBarOrder');
    });

    // Marketplace phase 2 (A1/A4): modify + rebook a hotel booking,
    // coupon apply, loyalty-burn quote, charge-to-room folio.
    Route::controller(\App\Http\Controllers\Api\User\InstantBookingController::class)->prefix('bookings')->group(function () {
        Route::post('coupon/apply', 'applyCoupon');
        Route::post('loyalty-quote', 'loyaltyQuote');
        Route::patch('{id}/modify', 'modify');
        Route::post('{id}/rebook', 'rebook');
    });
    Route::get('bookings/{id}/folio', [\App\Http\Controllers\Api\User\MarketplaceController::class, 'folio']);

    // Marketplace phase 2 (A4): guest price alerts.
    Route::controller(\App\Http\Controllers\Api\User\PriceAlertController::class)->prefix('price-alerts')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::delete('/{id}', 'destroy');
    });

    // Marketplace phase 2 (A6): funnel analytics (client events + summary).
    Route::controller(\App\Http\Controllers\Api\User\MarketplaceAnalyticsController::class)->prefix('marketplace/analytics')->group(function () {
        Route::post('events', 'recordEvent');
        Route::get('summary', 'summary');
    });

    // Payments — REMOVED (gate 2026-11-12): Api\User\PaymentController used
    // App\Models\Payment, which does not exist (no model, no payments table),
    // so every route under /payments 500d. No caller in either app.
    // (Route group deleted; controller file deleted with it.)

    // Notifications
    Route::controller(\App\Http\Controllers\Api\User\NotificationController::class)->prefix('notifications')->group(function () {
        Route::get('/', 'index');
        Route::post('/read/{id}', 'read');
        Route::post('/read-all', 'readAll');
        Route::post('/device-token', 'addDeviceToken');
    });
    
    // Support Tickets
    Route::controller(\App\Http\Controllers\Api\User\TicketController::class)->prefix('tickets')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'create');
        Route::get('/{id}', 'show');
        Route::post('/{id}/reply', 'reply');
        Route::post('/{id}/close', 'close');
        Route::get('/{id}/download/{attachmentId}', 'download');
    });
    
    // KYC
    Route::controller(\App\Http\Controllers\Api\User\KycController::class)->prefix('kyc')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'submit');
        Route::put('/', 'update');
        Route::delete('/', 'delete');
        Route::get('/status', 'status');
        Route::post('/documents', 'uploadDocuments');
    });
    
    // Recommendations - Commented out as controller may not exist
    // Route::controller(\App\Http\Controllers\Api\User\RecommendationController::class)->prefix('recommendations')->group(function () {
    //     Route::get('/', 'index');
    //     Route::get('/personalized', 'personalized');
    //     Route::post('/feedback', 'submitFeedback');
    // });
    
    // Loyalty & Rewards
    Route::controller(\App\Http\Controllers\Api\User\LoyaltyController::class)->prefix('loyalty')->group(function () {
        Route::get('/', 'points');
        Route::get('/rewards', 'rewards');
        Route::post('/redeem', 'redeem');
        Route::get('/history', 'history');
    });

    // In-stay ordering (ADR-007) — Sanctum-auth user, scoped to active booking's hotel
    Route::controller(\App\Http\Controllers\Api\User\InStayController::class)->prefix('in-stay')->group(function () {
        Route::get('/menu', 'menu');
        Route::post('/orders', 'placeOrder');
        Route::get('/orders', 'orders');
    });
    
    // Digital Keys
    Route::controller(\App\Http\Controllers\Api\User\DigitalKeyController::class)->prefix('digital-keys')->group(function () {
        Route::get('/', 'index');
        Route::get('/{bookingId}', 'show');
        Route::post('/{bookingId}/activate', 'activate');
        Route::post('/{bookingId}/deactivate', 'deactivate');
        Route::post('/{bookingId}/share', 'share');
    });
    
    // Chat
    Route::controller(\App\Http\Controllers\Api\User\ChatController::class)->prefix('chat')->group(function () {
        Route::get('/', 'conversations');
        Route::get('/{userId}', 'messages');
        Route::post('/{userId}', 'send');
        Route::post('/{userId}/read', 'markAsRead');
    });

    // Logout
    Route::post('logout', [\App\Http\Controllers\Api\User\Auth\LoginController::class, 'logout']);
});