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
                });

                // Resort Bookings
                Route::controller(\App\Http\Controllers\Api\ResortBookingController::class)->prefix('resorts')->group(function () {
                    Route::get('', 'getResorts');
                    Route::get('{ownerId}/packages', 'getPackages');
                    Route::post('book', 'book')->middleware('auth:sanctum');
                });

                Route::controller('App\Http\Controllers\Api\TicketController')->prefix('ticket')->group(function () {
                    Route::get('/', 'supportTicket');
                    Route::post('create', 'storeSupportTicket');
                    Route::get('view/{ticket}', 'viewTicket');
                    Route::post('reply/{id}', 'replyTicket');
                    Route::post('close/{id}', 'closeTicket');
                    Route::get('download/{attachment_id}', 'ticketDownload');
                });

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

        Route::get('logout', 'App\Http\Controllers\Api\Auth\LoginController@logout');
    });
});
