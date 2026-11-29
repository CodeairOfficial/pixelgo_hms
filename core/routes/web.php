<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Gateway\PaymentController;
use App\Http\Controllers\Gateway\BookingPaymentController;

// Cloudbeds footer (isolated from main CSS)
Route::get('/cb-footer', fn() => view('templates.basic.cb_footer'));
use App\Http\Controllers\Guest\BookingController as GuestBookingController;
use App\Http\Controllers\Guest\RestaurantController as GuestRestaurantController;
use App\Http\Controllers\Guest\AuthController as GuestAuthController;
use App\Http\Controllers\Guest\DashboardController as GuestDashboardController;
use App\Http\Controllers\Owner\DayShiftController as OwnerDayShiftController;
use App\Http\Controllers\OwnerRequestController;
use App\Http\Controllers\VendorWebsite\PassViewController;

Route::get('/pass/{token}', [PassViewController::class, 'show'])->name('vendor.pass.view');


// /clear was previously exposed publicly — anyone could trigger a cache flush
// (DoS vector). Now gated to local dev. In production, use `php artisan
// optimize:clear` via SSH or add a signed-URL / token guard if you need
// remote invocation.
// Global PWA Routes (Manifest & Service Worker)
Route::get('/manifest.json', [\App\Http\Controllers\PwaManifestController::class, 'manifest'])->name('global.manifest');
Route::get('/sw.js', [\App\Http\Controllers\PwaManifestController::class, 'serviceWorker'])->name('global.sw');

if (app()->isLocal()) {
    Route::get('/clear', function () {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return response()->json(['status' => true, 'message' => 'Cache cleared']);
    });
}

Route::get('cron', '\App\Http\Controllers\CronController@cron')->name('cron');

// Secure API key delivery — keys are fetched via AJAX by authenticated sessions only
// This prevents API keys from appearing in View Source, meta tags, or inline scripts
// Guard-aware (P1 fix 2026-11-13): owner/admin/guest sessions live under their own
// guards, never the default web guard, so plain `auth` 500'd every page load's
// key fetch with `Route [login] not defined`. Any one guard authenticating is enough.
Route::middleware('auth:web,admin,owner,guest')->prefix('secure-config')->group(function () {
    Route::get('gmaps', [\App\Http\Controllers\Api\SecureConfigController::class, 'googleMapsKey'])->name('secure.config.gmaps');
    Route::get('firebase', [\App\Http\Controllers\Api\SecureConfigController::class, 'firebaseConfig'])->name('secure.config.firebase');
});

// Test route for pricing system (no authentication required) — local only.
if (app()->isLocal()) {
}

// User Support Ticket
Route::controller('\App\Http\Controllers\TicketController')->prefix('ticket')->name('ticket.')->group(function () {
    Route::get('/', 'supportTicket')->name('index');
    Route::get('new', 'openSupportTicket')->name('open');
    Route::post('create', 'storeSupportTicket')->name('store');
    Route::get('view/{ticket}', 'viewTicket')->name('view');
    Route::post('reply/{id}', 'replyTicket')->name('reply');
    Route::post('close/{id}', 'closeTicket')->name('close');
    Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
});

// App deposit confirm — reached from the API payment flow via a
// 30-minute temporary signed URL (Group 10, W53); the 'signed'
// middleware rejects expired or tampered links.
Route::get('app/deposit/confirm/{deposit}', '\\App\\Http\\Controllers\\Gateway\\PaymentController@appDepositConfirm')->middleware('signed')->name('deposit.app.confirm');

Route::redirect('register-your-hotel', 'register-your-business', 301);
Route::redirect('/careers', '/about', 301);

Route::controller(OwnerRequestController::class)->name('vendor.')->group(function () {
    Route::get('register-your-business', 'ownerRequest')->name('request');
    Route::post('check', 'checkOwner')->name('check.user');
    Route::post('send-request', 'sendRequest')->name('request.send');
    Route::post('send-form-data/{id}', 'storeFormData')->name('send.form.data');
});

Route::group([
    'middleware' => ['web', 'maintenance', \App\Http\Middleware\GuestDomainMiddleware::class]
], function () {
    Route::get('/booking', function () {
        return view('Template::guest.booking', ['pageTitle' => 'Booking']);
    })->name('guest.booking');

    Route::get('/booking/checkout', function () {
        return view('Template::guest.booking_checkout', ['pageTitle' => 'Checkout']);
    })->name('guest.booking.checkout');
    Route::get('/booking/checkout/data', [GuestBookingController::class, 'checkoutData'])->name('guest.booking.checkout.data');

    Route::get('/booking/payment', function () {
        return view('Template::guest.booking_payment', ['pageTitle' => 'Payment']);
    })->name('guest.booking.payment');

    Route::get('/guest/login', [GuestAuthController::class, 'showLogin'])->name('guest.login');
    Route::post('/guest/login', [GuestAuthController::class, 'login'])->name('guest.login');
    Route::post('/guest/logout', [GuestAuthController::class, 'logout'])->name('guest.logout');
    Route::get('/guest/dashboard', [GuestDashboardController::class, 'index'])->middleware('auth:guest');

    // FCM web push (2026-11-15): the guest dashboard posts its device token
    // here under the guest guard. The web-guard route (user.add.device.token
    // in routes/user.php) 302s guests to login, so guests need their own.
    Route::post('/guest/add-device-token', [\App\Http\Controllers\User\UserController::class, 'addDeviceToken'])->middleware('auth:guest')->name('guest.add.device.token');

    // Group 10 (W28/W29/W30): profile, password and KYC were
    // controller methods with NO routes, and /guest/kyc was a closure
    // that passed no $guest — the blade 500d on its
    // route('guest.kyc.submit') call. All four are routed now.
    Route::get('/guest/profile', [GuestDashboardController::class, 'profile'])->middleware('auth:guest')->name('guest.profile');
    Route::post('/guest/profile', [GuestDashboardController::class, 'profileUpdate'])->middleware('auth:guest')->name('guest.profile.update');
    Route::get('/guest/password', [GuestDashboardController::class, 'password'])->middleware('auth:guest')->name('guest.password');
    Route::post('/guest/password', [GuestDashboardController::class, 'passwordUpdate'])->middleware('auth:guest')->name('guest.password.update');
    Route::get('/guest/kyc', [GuestDashboardController::class, 'kyc'])->middleware('auth:guest')->name('guest.kyc');
    Route::post('/guest/kyc', [GuestDashboardController::class, 'kycUpdate'])->middleware('auth:guest')->name('guest.kyc.submit');

    Route::get('/restaurant/menu', function () {
        return view('Template::guest.restaurant_menu', ['pageTitle' => 'Menu']);
    })->middleware(\App\Http\Middleware\EnsureActiveBooking::class)->name('guest.restaurant.menu');

    Route::get('/restaurant/cart', function () {
        return view('Template::guest.restaurant_cart', ['pageTitle' => 'Cart']);
    })->middleware(\App\Http\Middleware\EnsureActiveBooking::class)->name('guest.restaurant.cart');

    Route::get('/restaurant/payment', function () {
        return view('Template::guest.restaurant_payment', ['pageTitle' => 'Restaurant Payment']);
    })->middleware(\App\Http\Middleware\EnsureActiveBooking::class)->name('guest.restaurant.payment');
    Route::get('/restaurant/orders', [GuestRestaurantController::class, 'orders'])->name('guest.restaurant.orders');

    Route::get('/restaurant/menu/data', [GuestRestaurantController::class, 'catalog'])->name('guest.restaurant.menu.data');
    Route::get('/restaurant/cart/data', [GuestRestaurantController::class, 'cartGet'])->name('guest.restaurant.cart.data');
    Route::post('/restaurant/cart/add', [GuestRestaurantController::class, 'cartAdd'])->name('guest.restaurant.cart.add');
    Route::post('/restaurant/booking/context', [GuestRestaurantController::class, 'setBookingContext'])->name('guest.restaurant.booking.context');
    Route::post('/restaurant/cart/remove', [GuestRestaurantController::class, 'cartRemove'])->name('guest.restaurant.cart.remove');
    Route::post('/restaurant/cart/clear', [GuestRestaurantController::class, 'cartClear'])->name('guest.restaurant.cart.clear');
    Route::post('/restaurant/order', [GuestRestaurantController::class, 'createOrder'])->name('guest.restaurant.order');
    Route::post('/restaurant/payment/initiate', [GuestRestaurantController::class, 'initiatePayment'])->name('guest.restaurant.payment.initiate');
    Route::get('/restaurant/payment/confirm/{order_id}/{rzp}', [GuestRestaurantController::class, 'confirmPayment'])->name('guest.restaurant.payment.confirm');
    Route::post('/restaurant/payment/verify', [GuestRestaurantController::class, 'verifyPayment'])->name('guest.restaurant.payment.verify');
    Route::post('/restaurant/payment/charge-room', [GuestRestaurantController::class, 'chargeToRoom'])->name('guest.restaurant.payment.charge_room');
    Route::get('/restaurant/order/receipt/{id}', [GuestRestaurantController::class, 'receipt'])->name('guest.restaurant.order.receipt');
    Route::get('/restaurant/orders/data', [GuestRestaurantController::class, 'ordersData'])->name('guest.restaurant.orders.data');
    Route::get('/restaurant/order/summary/{id}', [GuestRestaurantController::class, 'orderSummary'])->name('guest.restaurant.order.summary');
    Route::post('/restaurant/order/{id}/reorder', [GuestRestaurantController::class, 'reorder'])->name('guest.restaurant.order.reorder');
    Route::post('/restaurant/identity/save', [GuestRestaurantController::class, 'saveIdentity'])->name('guest.restaurant.identity.save');
    Route::get('/restaurant/orders/by-identity', [GuestRestaurantController::class, 'ordersByIdentity'])->name('guest.restaurant.orders.by_identity');
    Route::get('/booking/availability', [GuestBookingController::class, 'availability'])->name('guest.booking.availability');
    Route::post('/booking/selection', [GuestBookingController::class, 'saveSelection'])->name('guest.booking.selection');
    // Group 10 (W35): the {hash} segment is dropped — the invoice now
    // requires the logged-in guest who owns the booking (see
    // Guest\BookingController::downloadInvoice).
    Route::get('/booking/invoice/download/{booking_number}', [GuestBookingController::class, 'downloadInvoice'])->middleware('auth:guest')->name('guest.invoice.download');
    Route::get('/guest/bookings', [GuestDashboardController::class, 'bookings'])->middleware('auth:guest')->name('guest.bookings');
    Route::get('/guest/booking/{id}', [GuestDashboardController::class, 'bookingDetails'])->middleware('auth:guest')->name('guest.booking.details');
    Route::post('/guest/booking/check-in/{id}', [GuestDashboardController::class, 'checkIn'])->middleware('auth:guest')->name('guest.booking.checkin');
    Route::post('/guest/booking/check-out/{id}', [GuestDashboardController::class, 'checkOut'])->middleware('auth:guest')->name('guest.booking.checkout');
    Route::get('/guest/payments', [GuestDashboardController::class, 'paymentHistory'])->middleware('auth:guest')->name('guest.payments');
    
    // Companions
    Route::get('/guest/companions', [GuestDashboardController::class, 'companions'])->middleware('auth:guest')->name('guest.companions');
    Route::post('/guest/companions/store', [GuestDashboardController::class, 'companionStore'])->middleware('auth:guest')->name('guest.companions.store');
    Route::post('/guest/companions/update/{id}', [GuestDashboardController::class, 'companionUpdate'])->middleware('auth:guest')->name('guest.companions.update');
    // Group 10 (W27): the companions blade's delete button calls
    // route('guest.companions.delete'), which never existed — the
    // page 500d at render. Routed now (POST, with the delete modal).
    Route::post('/guest/companions/delete/{id}', [GuestDashboardController::class, 'companionDelete'])->middleware('auth:guest')->name('guest.companions.delete');
    // Public Vendor Website Dynamic Inner Routes
    Route::controller(\App\Http\Controllers\VendorWebsite\PublicWebsiteController::class)->group(function () {
        Route::get('/room/details/{id}', 'roomDetails')->name('vendor.room.details');
        Route::get('/offers', 'offers')->name('vendor.offers');
        Route::get('/stories', 'stories')->name('vendor.stories');
        Route::get('/outlets', 'outlets')->name('vendor.outlets');
        Route::get('/experiences', 'experiences')->name('vendor.experiences');
        Route::get('/booking/kyc', 'bookingKyc')->name('vendor.booking.kyc');
        Route::post('/booking/checkout', 'bookingCheckout')->name('vendor.booking.checkout');
        Route::get('/booking/summary', 'bookingSummary')->name('vendor.booking.summary');
        Route::get('/page/{slug}', 'page')->name('vendor.pages');
    });
});

// Vendor Payment Webhooks
Route::post('webhook/payment/{gateway}/{owner_id}', [\App\Http\Controllers\Gateway\PaymentController::class, 'vendorWebhook'])->name('webhook.payment');

// Unified Razorpay Webhook
Route::post('webhook/razorpay/global', [\App\Http\Controllers\Webhook\RazorpayWebhookController::class, 'handle'])->name('webhook.razorpay.global');

// RazorpayX payout webhooks (Phase 3): separate endpoint + secret
// from the gateway webhook above.
Route::post('webhook/razorpayx', [\App\Http\Controllers\Webhook\RazorpayXPayoutWebhookController::class, 'handle'])->name('webhook.razorpayx');

// Signed public KYC file download — used by the mobile app via launchUrl.
// The API endpoint mints a temporarySignedRoute pointing here.
Route::get('/kyc-file/{guest}/{type}', function ($guestId, $type) {
    $guest = \App\Models\Guest::findOrFail($guestId);
    $filename = null;
    if ($type === 'front') {
        $filename = $guest->id_proof_front_image;
    } elseif ($type === 'back') {
        $filename = $guest->id_proof_back_image;
    }
    if (!$filename) {
        abort(404, 'File not found');
    }
    // Group 10 (W63): the stored filename is data, not a path. The old
    // code did str_replace('core/','') + base_path() — a stored '../'
    // escaped the uploads tree and read any file on disk (e.g. .env).
    // Resolve with realpath() and require the result to sit inside
    // the uploads tree (base_path('assets')); KYC files live under
    // assets/images/guest_identity (and per-owner subdirs), NOT under
    // assets/verify, so the containment root is the whole uploads
    // tree. Anything else is a 404.
    $uploadsDir = realpath(base_path('assets')) ?: base_path('assets');
    $filePath = realpath(base_path(str_replace('core/', '', $filename)));
    if (!$filePath || !str_starts_with($filePath, $uploadsDir) || !is_file($filePath)) {
        abort(404, 'File not on disk');
    }
    return response()->file($filePath);
})->middleware('signed')->name('kyc.file.public');

// Signed KYC CSV export — used by the vendor app via launchUrl.
// The API endpoint mints a temporarySignedRoute pointing here (Group 10, K4).
Route::get('/kyc-export/{owner}', [\App\Http\Controllers\Api\Owner\KycController::class, 'exportFile'])
    ->middleware('signed')->name('kyc.export.file');

// Signed excise register CSV download — used by the vendor app via launchUrl.
// The API endpoint mints a temporarySignedRoute pointing here (Group 1, BAR-EXC-04).
Route::get('/excise-register-file/{owner}', [\App\Http\Controllers\Api\Owner\ExciseRegisterController::class, 'exportFile'])
    ->middleware('signed')->name('excise.register.file');

// Public subscription checkout — token-protected, no auth required.
// Mobile app launches /subscription/checkout/{token} in the browser after
// initiating a Razorpay order. JS handler posts back to /verify with the
// razorpay payment fields; on success the OwnerSubscription is created.
// CSRF is excluded for the verify POST via bootstrap/app.php.
Route::controller(\App\Http\Controllers\SubscriptionCheckoutController::class)
    ->withoutMiddleware(['maintenance'])
    ->group(function () {
        Route::get('/subscription/checkout/{token}', 'show')->name('subscription.checkout');
        Route::post('/subscription/checkout/{token}/verify', 'verify')->name('subscription.checkout.verify');
    });

// =============================================================================
// SEO — Sitemap & robots.txt
// =============================================================================
// Registered BEFORE the `/{key}` and `/{slug}` catchalls so crawlers reach the
// XML files instead of hitting MarketingController / SiteController@pages and
// 404'ing. `withoutMiddleware('maintenance')` keeps them reachable even when
// the site is in maintenance mode (search engines should still crawl).
Route::controller(\App\Http\Controllers\SitemapController::class)
    ->withoutMiddleware('maintenance')
    ->group(function () {
        Route::get('/sitemap.xml',          'index')->name('sitemap.index');
        Route::get('/sitemap-pages.xml',    'pages')->name('sitemap.pages');
        Route::get('/sitemap-blogs.xml',    'blogs')->name('sitemap.blogs');
        Route::get('/sitemap-policies.xml', 'policies')->name('sitemap.policies');
        Route::get('/robots.txt',           'robots')->name('robots');
    });

// Competitor stream C3/C10/C11/C14 public pages (2026-11-17).
Route::controller(\App\Http\Controllers\PublicInfoController::class)->group(function () {
    Route::get('/pricing', 'pricing')->name('public.pricing');
    Route::get('/cancel-anytime', 'cancelAnytime')->name('public.cancel_anytime');
    Route::get('/meta-search', 'metaSearch')->name('public.meta_search');
    Route::get('/feature-requests', 'featureBoard')->name('public.feature_board');
    Route::post('/feature-requests', 'fileFeatureRequest')->name('public.feature_request_file');
});

Route::get('/{key}', [\App\Http\Controllers\MarketingController::class, 'show'])
    ->whereIn('key', [
        'features',
        'hotel-management',
        'restaurant-pos',
        'bar-system',
        'banquet-events',
        'resort-management',
        'mobile-app',
        'analytics-dashboard',
        'about',
        'mission',
        'partner-program',
        'support-center',
    ])
    ->name('marketing.show');

Route::get('support/dispatch/{action}', function ($action) {
    if (auth()->guard('owner')->check()) {
        return $action === 'open' ? redirect()->route('owner.ticket.open') : redirect()->route('owner.ticket.index');
    }
    if (auth()->guard('admin')->check()) {
        return redirect()->route('admin.ticket.index');
    }
    if (auth()->check()) {
        return $action === 'open' ? redirect()->route('ticket.open') : redirect()->route('ticket.index');
    }
    session()->put('url.intended', url()->current());
    return redirect()->route('owner.login');
})->name('support.dispatch');

Route::controller(\App\Http\Controllers\BlogController::class)->prefix('blog')->name('blog.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/category/{category}', 'byCategory')->name('byCategory');
    Route::get('/tag/{tag}', 'byTag')->name('byTag');
    Route::get('/{slug}', 'detail')->name('detail');
    Route::get('/{slug}/details', 'detail')->name('details');
});

// A3/A8: legacy vendor login URLs redirect to the canonical /vendor login page.
// Registered BEFORE the /{slug} catch-all below so they are not swallowed by it.
Route::redirect('/owner', '/vendor', 302);
Route::redirect('/owner/dashboard', '/vendor', 302);
Route::redirect('/vendor/login', '/vendor', 302);

// Guest dashboard - accessible from any domain. Must precede the /{slug}
// catch-all below: it would otherwise swallow /guest-preview and 404.
Route::get('/guest-preview', [GuestDashboardController::class, 'index'])->middleware('auth:guest')->name('guest.preview');

Route::controller(\App\Http\Controllers\SiteController::class)->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit')->name('contact.store');
    Route::post('/demo-request', 'demoRequestSubmit')->name('demo.request');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('policy/{slug}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->withoutMiddleware('maintenance')->name('placeholder.image');
    Route::get('maintenance-mode', 'maintenance')->withoutMiddleware('maintenance')->name('maintenance');

    Route::prefix('solutions')->name('solutions.')->controller(\App\Http\Controllers\SolutionController::class)->group(function () {
        Route::get('/hotels', 'hotel')->name('hotels');
        Route::get('/restaurant', 'restaurant')->name('restaurant');
        Route::get('/bar', 'bar')->name('bar');
        Route::get('/banquet-hall-lawn', 'banquet')->name('banquet');
        Route::get('/resort', 'resort')->name('resort');
    });

    // Group 10 (W74): the old module paths never had redirects — they
    // fell into the /{slug} catchall below and 404d. Permanent
    // redirects to the /solutions/* pages, registered BEFORE the
    // catchall so they win.
    Route::redirect('/solutions/hotel', '/solutions/hotels', 301);
    Route::redirect('/hotels', '/solutions/hotels', 301);
    Route::redirect('/restaurant', '/solutions/restaurant', 301);
    Route::redirect('/bar', '/solutions/bar', 301);
    Route::redirect('/banquet-hall-lawn', '/solutions/banquet-hall-lawn', 301);
    Route::redirect('/resort', '/solutions/resort', 301);

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});


Route::group([
    'prefix' => 'vendor',
    'middleware' => ['web', 'maintenance', 'owner', 'check.owner.status', 'owner.permission']
], function () {
    Route::get('day-shift/status', [OwnerDayShiftController::class, 'status'])->name('owner.day_shift.status');
    Route::post('day-shift/open', [OwnerDayShiftController::class, 'open'])->name('owner.day_shift.open');
    Route::post('day-shift/close', [OwnerDayShiftController::class, 'close'])->name('owner.day_shift.close');
    Route::get('day-shift/history', [OwnerDayShiftController::class, 'history'])->name('owner.day_shift.history');
    Route::get('day-shift/report', [OwnerDayShiftController::class, 'report'])->name('owner.day_shift.report');
    Route::post('payment/insert', [PaymentController::class, 'depositInsert'])->name('owner.deposit.insert');
    Route::get('payment/razorpay/confirm/{trx}', [PaymentController::class, 'razorpayConfirm'])->name('owner.deposit.razorpay.confirm');
    Route::post('payment/razorpay/verify', [PaymentController::class, 'verifyRazorpayPayment'])->name('owner.deposit.razorpay.verify');
});

Route::group([
    'prefix' => 'booking/payment',
    'as' => 'booking.payment.',
    'middleware' => ['web', 'maintenance', 'owner', 'check.owner.status', 'owner.permission']
], function () {
    Route::post('/initiate', [BookingPaymentController::class, 'initiate'])->name('initiate');
    Route::get('/confirm/{trx}', [BookingPaymentController::class, 'confirm'])->name('confirm');
    Route::post('/verify', [BookingPaymentController::class, 'verify'])->name('verify');
});

Route::group([
    'prefix' => 'booking/payment/public',
    'as' => 'booking.payment.public.',
    'middleware' => ['web', 'maintenance']
], function () {
    Route::post('/initiate', [BookingPaymentController::class, 'initiate'])->name('initiate');
    Route::get('/confirm/{trx}', [BookingPaymentController::class, 'confirm'])->name('confirm');
    Route::post('/verify', [BookingPaymentController::class, 'verify'])->name('verify');
});

// Banquet & Event Bookings Public Routes
Route::group([
    'prefix' => 'banquet',
    'as' => 'event.',
    'middleware' => ['web', 'maintenance']
], function () {
    Route::get('/quotation/{booking_number}', [\App\Http\Controllers\EventPaymentController::class, 'quotation'])->name('quotation');
    Route::post('/payment/initiate', [\App\Http\Controllers\EventPaymentController::class, 'initiatePayment'])->name('payment.initiate');
    Route::post('/payment/verify', [\App\Http\Controllers\EventPaymentController::class, 'verifyPayment'])->name('payment.verify');
});

<<<<<<< HEAD
// Guest dashboard - accessible from any domain
Route::get('/guest-preview', [GuestDashboardController::class, 'index'])->middleware('auth:guest')->name('guest.preview');

// 🇮🇳 Digital Personal Data Protection Act (DPDP 2023, India) Compliance Routes
use App\Http\Controllers\Privacy\DpdpController;

Route::prefix('privacy')->group(function () {
    Route::post('/dpdp/consent', [DpdpController::class, 'saveConsent'])->name('dpdp.consent.save');
    Route::get('/my-data', [DpdpController::class, 'myDataDashboard'])->name('dpdp.mydata');
    Route::get('/export', [DpdpController::class, 'exportData'])->name('dpdp.export');
    Route::post('/erasure-request', [DpdpController::class, 'requestErasure'])->name('dpdp.erasure.request');
});

=======
// 🇮🇳 Digital Personal Data Protection Act (DPDP 2023, India) Compliance Routes
use App\Http\Controllers\Privacy\DpdpController;
use App\Http\Controllers\Privacy\FacebookDataDeletionController;

Route::prefix('privacy')->group(function () {
    Route::post('/dpdp/consent', [DpdpController::class, 'saveConsent'])->name('dpdp.consent.save');
    Route::get('/my-data', [DpdpController::class, 'myDataDashboard'])->name('dpdp.mydata');
    Route::get('/export', [DpdpController::class, 'exportData'])->name('dpdp.export');
    Route::post('/erasure-request', [DpdpController::class, 'requestErasure'])->name('dpdp.erasure.request');
    // S3 audit fix: owner data-export file for the vendor app's Privacy
    // Dashboard — reached only via the short-lived signed URL minted by
    // POST /api/owner/privacy/export-url (same pattern as the excise
    // register CSV download).
    Route::get('/export-file/{owner}', [\App\Http\Controllers\Api\Owner\PrivacyController::class, 'exportFile'])->name('privacy.export.file')->middleware('signed');
    // P4: human-readable Facebook data-deletion instructions (Meta compliance).
    Route::get('/facebook-data-deletion', [FacebookDataDeletionController::class, 'show'])->name('facebook.data-deletion.page');
});

// Facebook data-deletion callback (NOT the DPDP erasure flow): Facebook
// POSTs a signed_request here when a user removes the app. Public POST;
// CSRF-exempt in bootstrap/app.php. Configure this URL in the Facebook
// app settings as the data-deletion callback URL.
Route::post('/facebook/data-deletion', [FacebookDataDeletionController::class, 'handle'])->name('facebook.data-deletion');

>>>>>>> 19ad6582877d6c566eb4167a9783c6ce8738dc13
// Public In-Room QR Code Guest Service
Route::controller(App\Http\Controllers\InRoomServiceController::class)->prefix('room-service')->name('room_service.')->group(function(){
    Route::get('/{hotel_slug}/{room_number}', 'show')->name('show');
    Route::post('/submit', 'submit')->name('submit');
});

<<<<<<< HEAD
=======
// One-click email verification link from notification email
Route::get('/verify-email/{code}/{email}', [\App\Http\Controllers\User\EmailVerificationController::class, 'verifyByLink'])->name('user.verify.email.link');


>>>>>>> 19ad6582877d6c566eb4167a9783c6ce8738dc13
