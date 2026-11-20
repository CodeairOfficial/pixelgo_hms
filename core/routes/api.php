<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::name('api.')->group(function () {

    Route::controller('App\Http\Controllers\Api\AppController')->group(function () {
        Route::get('general-setting', 'generalSetting');
        Route::get('get-countries', 'getCountries');
        Route::get('get-states', 'getStates');
        Route::get('language/{key?}','getLanguage');
        Route::get('policies', 'policies');
        Route::get('policy/{slug}', 'policyContent');
        Route::get('faq', 'faq');
        Route::get('cookie', 'cookie');
        Route::post('cookie/accept', 'cookieAccept');

        Route::get('popular-hotels', 'getPopularHotels');
        Route::get('popular-cities', 'popularCities');
        Route::get('search-cities', 'searchCities');
        Route::get('featured-hotels', 'featuredHotels');
    });

    Route::post('newsletter/subscribe', 'App\Http\Controllers\Api\SiteNewsletterController@subscribe');

    // ── Public Discovery API (no auth) ──────────────────────────
    Route::controller(\App\Http\Controllers\Api\Public\VendorDiscoveryController::class)
        ->prefix('public')
        ->group(function () {
            Route::get('locations', 'locations');
            Route::get('cities/search', 'searchCities');
            Route::get('places/autocomplete', 'searchCities');
            Route::get('places/reverse-geocode', 'reverseGeocode');
            Route::get('vendors', 'vendors');
            Route::get('vendors/{slug}', 'vendorDetail');
            Route::get('outlets/{id}', 'outletDetail');
            Route::get('outlets/{id}/rooms', 'outletRooms');
            // Phase 3: Marketplace multi-vendor search & availability
            Route::get('search', [\App\Http\Controllers\Api\Public\MarketplaceSearchController::class, 'search']);
            Route::get('outlets/{id}/availability', [\App\Http\Controllers\Api\Public\MarketplaceSearchController::class, 'availability']);
            // Phase 4: Public verified reviews
            Route::get('outlets/{id}/reviews', [\App\Http\Controllers\Api\User\ReviewController::class, 'index']);
            Route::get('hotels/{id}/reviews', [\App\Http\Controllers\Api\User\ReviewController::class, 'index']);
            // Phase 5: Dining & Bar Menus & Tables
            Route::get('restaurants/{outletId}/menu', [\App\Http\Controllers\Api\Public\DiningApiController::class, 'restaurantMenu']);
            Route::get('bars/{outletId}/menu', [\App\Http\Controllers\Api\Public\DiningApiController::class, 'barMenu']);
            Route::get('restaurants/{outletId}/tables', [\App\Http\Controllers\Api\Public\DiningApiController::class, 'restaurantTables']);
            Route::get('bars/{outletId}/tables', [\App\Http\Controllers\Api\Public\DiningApiController::class, 'barTables']);
            // Phase 10 G4 — resolve a booking short link (row 830).
            Route::get('b/{code}', [\App\Http\Controllers\Api\Owner\ReportsController::class, 'resolveShortLink']);
            // Marketplace phase 2 (A3): outlet time slots with remaining seats.
            Route::get('restaurants/{outletId}/slots', [\App\Http\Controllers\Api\Public\DiningApiController::class, 'outletSlots']);
            Route::get('bars/{outletId}/slots', [\App\Http\Controllers\Api\Public\DiningApiController::class, 'outletSlots']);
            // Marketplace phase 2 (A2): resort detail + capacity-aware availability.
            Route::get('resorts/{ownerId}', [\App\Http\Controllers\Api\ResortBookingController::class, 'detail']);
            Route::get('resorts/{ownerId}/availability', [\App\Http\Controllers\Api\ResortBookingController::class, 'availability']);
        });

    // ── Demo request (public; mirrors POST /demo-request web) ──
    // Lets a property owner ask for a demo from inside the app without
    // an account. Lands in the same demo_requests table + admin inbox.
    Route::post('demo-request', [\App\Http\Controllers\Api\DemoRequestController::class, 'submit']);

    // ── Phase 8 (A5): vendor self onboarding (public) ──
    // JSON application + status check; approval stays a one-click
    // admin step in the existing review queue.
    Route::controller(\App\Http\Controllers\Api\Public\VendorOnboardingController::class)
        ->prefix('public/vendor-onboarding')
        ->group(function () {
            Route::post('apply', 'apply');
            Route::get('status', 'status');
        });

    // ── Booking Lookup & Creation API (no auth required for guest checkout) ──
    Route::post('bookings/lookup', [\App\Http\Controllers\Api\BookingLookupController::class, 'lookup']);
    // S4-19: public existence check for a booking number (confirmation
    // screen deep links / typed URLs). No guest identity is returned.
    Route::get('bookings/verify/{number}', [\App\Http\Controllers\Api\BookingLookupController::class, 'verify']);
    // Group 5: stateless app availability API (daily/hourly/monthly). The
    // web twin is session-based; this one takes outlet_id/hotel_id, so the
    // app can call it without a login.
    Route::get('guest/booking/availability', [\App\Http\Controllers\Api\Guest\BookingController::class, 'availability']);
    // Group 5 (2026-11-12): the Taj offline-booking demo endpoint
    // (POST v1/bookings/create-offline-booking) is DELETED. It created
    // bookings with string statuses into integer columns, no hotel, owner
    // or rooms, and a booking number that was never saved (Booking's
    // $fillable drops every field it passed). Pay-at-hotel is not offered
    // on the vendor site until a real offline-booking flow is built.
    Route::post('v1/bookings/create-razorpay-order', [\App\Http\Controllers\Guest\BookingController::class, 'createRazorpayOrder']);

    Route::group([], function () {
        Route::controller('App\Http\Controllers\Api\Auth\LoginController')->group(function () {
            Route::post('login', 'login');
            Route::post('check-token', 'checkToken');
            Route::post('social-login', 'socialLogin');
        });

        Route::post('register', 'App\Http\Controllers\Api\Auth\RegisterController@register');

        Route::controller('App\Http\Controllers\Api\Auth\ForgotPasswordController')->group(function () {
            Route::post('password/email', 'sendResetCodeEmail');
            Route::post('password/verify-code', 'verifyCode');
            Route::post('password/reset', 'reset');
        });

        // Sprint 5.2 — aggregator order webhooks (signature-verified, no auth).
        // Each aggregator hits /api/webhooks/orders/{channel}/{ownerId} with
        // an HMAC-SHA256 signature in X-Aggregator-Signature or
        // X-Webhook-Signature. Secret is set per-channel in the vendor's
        // restaurant_order_channels row.
        Route::post('webhooks/orders/{channel}/{ownerId}',
            [\App\Http\Controllers\Api\Webhooks\AggregatorOrderController::class, 'ingest']
        );

        // Channex Channel Manager Webhook for OTA Reservations
        Route::post('webhooks/channex',
            [\App\Http\Controllers\Api\Owner\ChannelManagerController::class, 'webhook']
        );
    });

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('user-data-submit', 'App\Http\Controllers\Api\UserController@userDataSubmit');

        //authorization
        Route::middleware('registration.complete')->controller('App\Http\Controllers\Api\AuthorizationController')->group(function () {
            Route::get('authorization', 'authorization');
            Route::get('resend-verify/{type}', 'sendVerifyCode');
            Route::post('verify-email', 'emailVerification');
            Route::post('verify-mobile', 'mobileVerification');
        });

        Route::middleware(['check.status'])->group(function () {

            Route::middleware('registration.complete')->group(function () {
                Route::controller('App\Http\Controllers\Api\UserController')->group(function () {
                    Route::get('download-attachments/{file_hash}', 'downloadAttachment')->name('download.attachment');
                    Route::get('home', 'home');
                    Route::get('dashboard', 'dashboard');
                    Route::get('user-info', 'userInfo');

                    Route::any('payment/history', 'paymentHistory');

                    Route::post('profile-setting', 'submitProfile');
                    Route::post('change-password', 'submitPassword');

                    Route::get('booking/history', 'bookingHistory');
                    Route::get('booking/detail/{id}', 'bookingDetail');
                    // Guest-initiated cancellation — allowed only before check-in.
                    Route::post('booking/cancel/{id}', 'cancelBooking');

                    Route::post('add-device-token', 'addDeviceToken');
                    Route::get('push-notifications', 'pushNotifications');
                    Route::post('push-notifications/read/{id}', 'pushNotificationsRead');

                    Route::post('delete-account', 'deleteAccount');
                });

                //search and filter hotel
                Route::controller('App\Http\Controllers\Api\HotelController')->prefix('hotel')->group(function () {
                    Route::get('search', 'search');
                    Route::get('filter-by-city/{id}', 'filterByCity');
                    Route::get('filter-parameters', 'getFilterParameters');
                    Route::get('detail/{id}', 'detail');
                });

                //Booking Request
                Route::controller('App\Http\Controllers\Api\BookingRequestController')->prefix('booking-request')->group(function () {
                    Route::get('history', 'history');
                    Route::post('delete/{id}', 'delete');
                    Route::post('send', 'sendRequest');
                });

                // Payment
                Route::controller('\\App\\Http\\Controllers\\Api\\PaymentController')->prefix('payment')->group(function () {
                    Route::get('methods/{bookingId}', 'methods');
                    Route::post('insert', 'paymentInsert');
                    Route::post('razorpay/init/{bookingId}', 'razorpayInit');
                    Route::post('razorpay/verify/{bookingId}', 'razorpayVerify');
                });

                // Resort Bookings
                Route::controller(\App\Http\Controllers\Api\ResortBookingController::class)->prefix('resorts')->group(function () {
                    Route::get('', 'getResorts');
                    Route::get('{ownerId}/packages', 'getPackages');
                    Route::post('book', 'book')->middleware('auth:sanctum');
                    // Native Razorpay verify — the Flutter customer app launches
                    // the Razorpay sheet after `book` and posts the signature here.
                    Route::post('verify-payment', 'verifyOnlinePayment')->middleware('auth:sanctum');
                });

                Route::controller('App\Http\Controllers\Api\TicketController')->prefix('ticket')->group(function () {
                    Route::get('/', 'supportTicket');
                    Route::post('create', 'storeSupportTicket');
                    Route::get('view/{ticket}', 'viewTicket');
                    Route::post('reply/{id}', 'replyTicket');
                    Route::post('close/{id}', 'closeTicket');
                    Route::get('download/{attachment_id}', 'ticketDownload');
                });

                // B8: plural alias — clients using /api/tickets get the same list.
                Route::get('tickets', 'App\Http\Controllers\Api\TicketController@supportTicket');

                // KYC API Routes
                Route::controller('App\Http\Controllers\Api\KycController')->prefix('kyc')->group(function () {
                    Route::get('/', 'index');                    // GET /api/kyc - Get KYC information
                    Route::post('/', 'store');                   // POST /api/kyc - Submit KYC information
                    Route::put('/', 'update');                   // PUT /api/kyc - Update KYC information
                    Route::delete('/', 'destroy');               // DELETE /api/kyc - Delete KYC information
                    Route::get('/status', 'status');             // GET /api/kyc/status - Get KYC status
                    Route::post('/bulk', 'bulk');                // POST /api/kyc/bulk - Bulk operations (admin only)
                    
                    // KYC Webhook Management
                    Route::post('/webhook/test', 'testWebhook');
                    Route::post('/webhook/retry/{user}', 'retryWebhook');
                });
            });
        });

        // Group 8 (FA-092): logout is a state change, not a read — POST,
        // and the controller now revokes only the current token.
        Route::post('logout', 'App\Http\Controllers\Api\Auth\LoginController@logout');
    });
});

// 🇮🇳 Digital Personal Data Protection Act (DPDP 2023, India) API Routes
Route::prefix('v1/dpdp')->group(function () {
    Route::post('/consent', [\App\Http\Controllers\Privacy\DpdpController::class, 'saveConsent']);
    Route::get('/my-data', [\App\Http\Controllers\Privacy\DpdpController::class, 'myDataDashboard']);
    Route::post('/erasure-request', [\App\Http\Controllers\Privacy\DpdpController::class, 'requestErasure']);
});

// 📱 Mobile Staff App Offline Sync & Housekeeping API Routes
Route::prefix('v1/mobile')->middleware('auth:sanctum')->group(function () {
    Route::post('/sync-offline-kot', [\App\Http\Controllers\Api\MobileStaffSyncController::class, 'syncOfflineKot']);
    Route::post('/housekeeping-status', [\App\Http\Controllers\Api\MobileStaffSyncController::class, 'updateHousekeepingStatus']);
});

// Competitor stream C5/C6/C14 public halves (2026-11-17).
// C5 iCal availability export — the URL a hotel pastes into an OTA extranet.
Route::get('ical/export/{ownerId}/{roomTypeId?}', [\App\Http\Controllers\Api\Owner\IcalController::class, 'export']);
// C6 published support SLA for a hotel.
Route::get('support-sla/{ownerId}', [\App\Http\Controllers\Api\Owner\SupportSlaController::class, 'publicSla']);
// C14 public feature-request board: file, list, vote.
Route::controller(\App\Http\Controllers\Api\Owner\FeatureRequestController::class)->prefix('feature-requests')->group(function () {
    Route::get('', 'board');
    Route::post('', 'store');
    Route::post('{id}/vote', 'vote');
});
