<?php



Route::post('login', [\App\Http\Controllers\Api\Owner\Auth\LoginController::class, 'login']);
// Group 4 (FA-147/FA-148): the verify-code and reset endpoints were dead
// (404). Throttling is the pre-existing RateLimitMiddleware (3/hour on
// password paths); no extra route throttle added.
Route::post('password/email', [\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class, 'sendResetCodeEmail']);
Route::post('password/verify-code', [\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class, 'verifyCode']);
Route::post('password/reset', [\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class, 'resetPassword']);

// Scope & Multi-Property Switcher (Phase 1) — accessible by both Owner and Staff tokens
Route::middleware(['auth:sanctum'])->prefix('scope')->controller(\App\Http\Controllers\Api\Owner\ScopeController::class)->group(function () {
    Route::get('/', 'getScope');
    Route::post('switch', 'switchScope');
    // B3: aggregated cross-property dashboard (owner + Property Manager only;
    // the controller 403s everyone else).
    Route::get('aggregated-dashboard', 'aggregatedDashboard');
});

// Night Audit & Daily Reconciliation (Phase 6) — top-level alias
Route::middleware(['auth:sanctum'])->prefix('night-audit')->controller(\App\Http\Controllers\Api\Owner\NightAuditController::class)->group(function () {
    Route::get('status', 'status');
    Route::post('run', 'run');
    Route::get('history', 'history');
    Route::get('folio', 'folio');
    // Phase 10 G4 — audit lock (row 394) and the canonical report (row 784).
    Route::get('locks', 'locks');
    Route::post('{date}/unlock', 'unlock');
    Route::get('{date}/report', 'report');
});

// Competitor stream C1-C14 (2026-11-17). Main-owner tokens only
// (owner.api): staff tokens cannot file corrections, run audits, or
// touch the ledger. Public halves (feature board, iCal export, public
// support SLA) live in routes/api.php, not here.
Route::middleware(['auth:sanctum', 'owner.api'])->group(function () {

    // C1 offline outbox: batch sync + sync log.
    Route::controller(\App\Http\Controllers\Api\Owner\OfflineSyncController::class)->prefix('offline-sync')->group(function () {
        Route::post('', 'sync');
        Route::get('log', 'log');
    });

    // C4 group bookings + permissioned corrections.
    Route::controller(\App\Http\Controllers\Api\Owner\GroupBookingController::class)->prefix('group-bookings')->group(function () {
        Route::get('report', 'report');
        Route::get('', 'index');
        Route::post('', 'store');
        Route::get('{id}', 'show');
        Route::put('{id}', 'update');
        Route::post('{id}/attach-booking', 'attachBooking');
        Route::delete('{id}/rooms/{roomId}', 'removeRoom');
        Route::post('{id}/cancel', 'cancel');
        Route::post('{id}/rooms/{roomId}/change-dates', 'changeRoomDates');
        Route::post('{id}/rooms/{roomId}/guest-name', 'updateGuestName');
        Route::post('{id}/sync-to-bookings', 'syncToBookings');
        Route::post('{id}/folio-charge', 'folioCharge');
        Route::post('{id}/payments', 'recordPayment');
        Route::get('{id}/folio', 'folio');
        Route::get('{id}/invoice', 'invoice');
    });
    Route::controller(\App\Http\Controllers\Api\Owner\GroupQuotationController::class)->prefix('group-bookings/{groupId}/quotations')->group(function () {
        Route::get('', 'index');
        Route::post('', 'store');
        Route::get('{quoteId}', 'show');
        Route::post('{quoteId}/send', 'send');
        Route::post('{quoteId}/accept', 'accept');
        Route::post('{quoteId}/sign', 'sign');
    });
    Route::controller(\App\Http\Controllers\Api\Owner\BookingCorrectionController::class)->prefix('bookings')->group(function () {
        Route::post('{id}/change-dates', 'changeDates');
        Route::post('{id}/correct', 'correct');
        Route::get('{id}/corrections', 'history');
    });
    // Phase 10 G2 — billing completions: split booking, split bill,
    // instalments, long-stay billing, service prepayments.
    Route::controller(\App\Http\Controllers\Api\Owner\BookingBillingController::class)->prefix('bookings')->group(function () {
        Route::post('{id}/split', 'split');
        Route::post('{id}/split-bill', 'storeSplitBill');
        Route::get('{id}/split-bill', 'splitBill');
        Route::post('{id}/split-bill/{splitId}/pay', 'paySplitBill');
        Route::post('{id}/instalments', 'storeInstalments');
        Route::get('{id}/instalments', 'instalments');
        Route::post('{id}/instalments/{instalmentId}/pay', 'payInstalment');
        Route::post('{id}/long-stay-bill', 'longStayBill');
        Route::post('{id}/service-prepayments', 'storeServicePrepayment');
        Route::get('{id}/service-prepayments', 'servicePrepayments');
        Route::post('{id}/service-prepayments/{prepaymentId}/pay', 'payServicePrepayment');
    });
    // Phase 10 G3 — guest blacklist, guest documents, registration card,
    // emails inside the reservation.
    Route::controller(\App\Http\Controllers\Api\Owner\GuestSafetyController::class)->group(function () {
        Route::get('guest-blacklist', 'indexBlacklist');
        Route::post('guest-blacklist', 'storeBlacklist');
        Route::get('guest-blacklist/check', 'checkBlacklist');
        Route::post('guest-blacklist/{id}/remove', 'removeBlacklist');
        Route::get('guests/{guestId}/documents', 'indexDocuments');
        Route::post('guests/{guestId}/documents', 'storeDocument');
        Route::delete('guests/{guestId}/documents/{docId}', 'destroyDocument');
        Route::get('bookings/{id}/registration-card', 'registrationCard');
        Route::get('bookings/{id}/emails', 'emails');
    });
    // Phase 10 G4 — reports, budgets, price calendar, short links.
    Route::controller(\App\Http\Controllers\Api\Owner\ReportsController::class)->group(function () {
        Route::get('reports/city-tax', 'cityTax');
        Route::get('reports/expected-revenue', 'expectedRevenue');
        Route::get('reports/breakfast', 'breakfast');
        Route::get('reports/guest-origins', 'guestOrigins');
        Route::get('room-types/{id}/price-calendar', 'priceCalendar');
        Route::get('budgets', 'budgets');
        Route::post('budgets', 'storeBudget');
        Route::post('budgets/copy-prior-year', 'copyPriorYear');
        Route::post('bookings/{id}/short-link', 'storeShortLink');
    });

    // S2 B10: the Api custom-reports controller had no routes at all,
    // so getDownloadUrl() called a route name that did not exist and
    // every call would 500. Registered here with the names it uses.
    Route::controller(\App\Http\Controllers\Api\Owner\CustomReportController::class)
        ->prefix('custom-reports')->name('api.owner.custom-reports.')->group(function () {
        Route::get('', 'index')->name('index');
        Route::post('', 'create')->name('create');
        Route::get('templates', 'templates')->name('templates');
        Route::get('{id}', 'show')->name('show');
        Route::put('{id}', 'update')->name('update');
        Route::delete('{id}', 'destroy')->name('destroy');
        Route::post('{id}/generate', 'generate')->name('generate');
        Route::get('{id}/download', 'download')->middleware('signed')->name('download');
    });

    // C9 Form C submission half.
    Route::controller(\App\Http\Controllers\Api\Owner\FormCController::class)->prefix('form-c')->group(function () {
        Route::get('', 'index');
        Route::get('export', 'export');
        Route::get('{id}', 'show');
        Route::post('{id}/submit', 'submit');
        Route::get('{id}/pdf', 'pdf');
    });

    // C12 linen tracking + blocked-room release + reminders.
    Route::controller(\App\Http\Controllers\Api\Owner\LinenController::class)->prefix('linen')->group(function () {
        Route::get('', 'index');
        Route::post('', 'store');
        Route::post('{id}/move', 'move');
        Route::get('{id}/movements', 'movements');
    });
    Route::post('blocked-rooms/release', function () {
        return responseSuccess('blocked_released', ['Expired blocked rooms released'], \App\Services\BlockedRoomService::releaseExpired());
    });
    Route::post('reminders/outstanding', function () {
        return responseSuccess('reminders_sent', ['Outstanding-payment reminders sent'], ['owners' => \App\Services\OutstandingReminderService::run()]);
    });

    // C8 one-page daily report. C7 7-day room status.
    Route::get('daily-report', [\App\Http\Controllers\Api\Owner\DailyReportController::class, 'show']);
    Route::get('room-status/week', [\App\Http\Controllers\Api\Owner\RoomStatusController::class, 'week']);
    // Phase 10 G5 — room-status change (clean/dirty/cleaning) with an
    // offline outbox call site in the vendor app.
    Route::post('room-status/{roomId}', [\App\Http\Controllers\Api\Owner\RoomStatusController::class, 'updateStatus']);

    // C6 support SLA settings.
    Route::controller(\App\Http\Controllers\Api\Owner\SupportSlaController::class)->prefix('support-settings')->group(function () {
        Route::get('', 'show');
        Route::post('', 'update');
    });

    // C5 iCal feeds (import/sync management; public export is in api.php).
    Route::controller(\App\Http\Controllers\Api\Owner\IcalController::class)->prefix('ical')->group(function () {
        Route::get('feeds', 'index');
        Route::post('feeds', 'store');
        Route::post('feeds/{id}/sync', 'sync');
        Route::delete('feeds/{id}', 'destroy');
    });

    // C11 one-click full export + booking-history import.
    Route::controller(\App\Http\Controllers\Api\Owner\DataExportController::class)->prefix('data-export')->group(function () {
        Route::get('full', 'fullExport');
        Route::post('import-history', 'importHistory');
        Route::get('import-history', 'importHistoryList');
    });

    // S3 audit fix: DPDP privacy actions for the vendor app (the
    // Privacy Dashboard buttons previously only showed snackbars).
    Route::controller(\App\Http\Controllers\Api\Owner\PrivacyController::class)->prefix('privacy')->group(function () {
        Route::post('export-url', 'exportUrl');
        Route::post('erasure-request', 'requestErasure');
    });

    // C13 light general ledger.
    Route::controller(\App\Http\Controllers\Api\Owner\LedgerController::class)->prefix('ledger')->group(function () {
        Route::get('accounts', 'accounts');
        Route::post('accounts', 'storeAccount');
        Route::get('entries', 'entries');
        Route::post('entries', 'storeEntry');
        Route::get('trial-balance', 'trialBalance');
        Route::get('profit-loss', 'profitLoss');
        Route::get('export', 'export');
    });

    // C14 feature board (filing/voting are public in api.php; status is staff-side).
    Route::post('feature-requests/{id}/status', [\App\Http\Controllers\Api\Owner\FeatureRequestController::class, 'updateStatus']);
});

// Changelog & System Updates — accessible by all authenticated users
Route::middleware(['auth:sanctum'])->prefix('changelog')->controller(\App\Http\Controllers\Api\Owner\ChangelogController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('latest', 'index');
    Route::get('show/{version}', 'show');
    Route::get('unviewed', 'getUnviewed');
    Route::post('mark-viewed', 'markAsViewed');
    Route::post('hide-popup', 'hideChangelogPopup');
});


use App\Http\Controllers\Api\Owner\DomainController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Owner\Auth\LoginController;
use App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Owner\Auth\ResetPasswordController;
use App\Http\Controllers\Api\Owner\AuthorizationController;
use App\Http\Controllers\Api\Owner\OwnerController;
use App\Http\Controllers\Api\Owner\StaffController;
use App\Http\Controllers\Api\Owner\RolesController;
use App\Http\Controllers\Api\Owner\HotelSettingController;
use App\Http\Controllers\Api\Owner\RoomTypeController;
use App\Http\Controllers\Api\Owner\RoomController;
use App\Http\Controllers\Api\Owner\ExtraServiceController;
use App\Http\Controllers\Api\Owner\BookRoomController;
use App\Http\Controllers\Api\Owner\BookingController;
use App\Http\Controllers\Api\Owner\ManageBookingController;
use App\Http\Controllers\Api\Owner\CancelBookingController;
use App\Http\Controllers\Api\Owner\BookingExtraServiceController;
use App\Http\Controllers\Api\Owner\ManageBookingRequestController;
use App\Http\Controllers\Api\Owner\ReportController;
use App\Http\Controllers\Api\Owner\PermissionController;
use App\Http\Controllers\Api\Owner\WithdrawController;
use App\Http\Controllers\Api\Owner\TicketController;
use App\Http\Controllers\Api\Owner\PrinterController;
use App\Http\Controllers\Api\Owner\SeasonalPricingController;
use App\Http\Controllers\Api\Owner\DemandPricingController;
use App\Http\Controllers\Api\Owner\DiscountController;
use App\Http\Controllers\Api\Owner\CorporateRateController;
use App\Http\Controllers\Gateway\PaymentController;
use App\Http\Controllers\Api\Owner\HotelController as ManageHotelController;

use App\Http\Controllers\Api\Owner\Restaurant\RestaurantAreaController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantTableController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantCategoryController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantGroupController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantItemController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantItemVariantController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantInventoryItemController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantInventoryMovementController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantWasteLogController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantDamageController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantReturnController;
use App\Http\Controllers\Api\Owner\Restaurant\RestaurantOrderController;
use App\Http\Controllers\Api\Owner\Restaurant\PosController;
use App\Http\Controllers\Api\Owner\Restaurant\OrderPaymentController;
use App\Http\Controllers\Api\Owner\Restaurant\KitchenController;
use App\Http\Controllers\Api\Owner\Restaurant\ReportController as RestoReportController;



// Group 4 (FA-057): owner.api restricts this group to main-owner tokens
// (a staff token could previously call every endpoint here), and
// outlet.resolve:strict requires a resolvable outlet context on writes.
Route::middleware(['auth:sanctum', 'owner.api', 'outlet.resolve:strict'])->group(function () {

    // Group 4: owner logout was dead (method existed, no route).
    Route::post('logout', [\App\Http\Controllers\Api\Owner\Auth\LoginController::class, 'logout']);

    Route::controller(App\Http\Controllers\Api\Owner\NotificationController::class)->prefix('notifications')->group(function () {
        Route::get('', 'index');
        Route::post('read/{id}', 'read');
        Route::post('read-all', 'readAll');
        Route::post('update-fcm-token', 'updateFcmToken');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\ShiftController::class)->prefix('shift')->group(function () {
        Route::get('options', 'options');
        Route::post('start', 'start');
    });

    // B4: audit log (read-only). Main owner bypasses check.permission;
    // staff reach it through the staff API with audit.view instead.
    Route::controller(\App\Http\Controllers\Api\Owner\AuditLogController::class)->prefix('audit-logs')->middleware('check.permission:audit.view')->group(function () {
        Route::get('', 'index');
        Route::get('{id}', 'show');
    });

    // B4: login-as (owner acts as staff, 30-minute token, audited).
    Route::controller(\App\Http\Controllers\Api\Owner\LoginAsController::class)->prefix('login-as')->group(function () {
        Route::post('staff/{id}', 'loginAs');
        Route::post('exit', 'exit');
    });

    Route::controller(AuthorizationController::class)->group(function () {
        Route::get('authorization', 'authorizeForm');
        Route::get('resend-verify/{type}', 'sendVerifyCode');
        Route::post('verify-g2fa', 'g2faVerification');
    });

    // Onboarding Routes
    Route::controller(App\Http\Controllers\Api\Owner\OnboardingController::class)->prefix('onboarding')->group(function () {
        Route::get('plan', 'showPlan');
        Route::post('plan', 'storePlan');
        Route::get('payment', 'showPayment');
        Route::post('payment', 'storePayment');
        Route::get('subdomain', 'showSubdomain');
        Route::post('subdomain', 'storeSubdomain');
        Route::get('template', 'showTemplate');
        Route::post('template', 'storeTemplate');
    });

    Route::get('user-info', [\App\Http\Controllers\Api\Owner\Auth\LoginController::class, 'userInfo']);

    // Subscriptions
    Route::controller(\App\Http\Controllers\Api\Owner\SubscriptionController::class)->prefix('subscriptions')->middleware('check.permission:finance.view')->group(function () {
        Route::get('', 'index');
        Route::post('purchase', 'purchase');
        Route::post('initiate', 'initiate');
        Route::post('verify', 'verify');
    });

    // Payment Gateways
    Route::controller(\App\Http\Controllers\Api\Owner\PaymentGatewayController::class)->prefix('payment-gateways')->middleware('check.permission:settings.edit,finance.view')->group(function () {
        Route::get('', 'index');
        Route::post('update', 'update');
        // Phase 5: vendor-owned gateway key check and unlink.
        Route::post('{gateway}/test', 'testConnection');
        Route::post('{gateway}/unlink', 'unlink');
        Route::post('outlet-upi', 'updateOutletUpi');
        // Phase 3: manual UPI / bank transfer queue per outlet, with
        // a vendor approve tap per payment (approve also credits the
        // booking; reject leaves it due).
        Route::get('manual-payments/pending', 'pendingManualPayments');
        Route::post('manual-payments/{id}/approve', 'approveManualPayment');
        Route::post('manual-payments/{id}/reject', 'rejectManualPayment');
        Route::get('kyc', 'kycStatus');
        Route::post('kyc', 'kycSubmit');
    });

    // Franchise agreements (Phase 4): brand <-> franchisee <-> outlet,
    // brand commission share. Brand read-only reporting included.
    Route::controller(\App\Http\Controllers\Api\Owner\FranchiseAgreementController::class)->prefix('franchise-agreements')->middleware('check.permission:settings.edit,finance.view')->group(function () {
        Route::get('report', 'report');
        Route::get('', 'index');
        Route::post('', 'store');
        Route::get('{id}', 'show');
        Route::post('{id}/activate', 'activate');
        Route::post('{id}/terminate', 'terminate');
    });

    // Sprint 7.3 — E-invoice IRP audit + manual generation. The IRN is also
    // auto-generated from the customer payment verify path; these endpoints
    // exist so the vendor can retry failed attempts or cancel mistaken IRNs.
    Route::controller(\App\Http\Controllers\Api\Owner\EInvoiceController::class)->prefix('e-invoice')->middleware('check.permission:reports.gst')->group(function () {
        Route::get('', 'index');
        Route::get('booking/{id}', 'forBooking');
        Route::post('booking/{id}/generate', 'generate');
        Route::post('{logId}/cancel', 'cancel');
    });

    // Phase 8 (A5): marketplace orders inbox — confirmed bookings
    // flagged by channel, plus pending booking requests with their
    // accept / reject actions. Read-only list; accept/reject stay on
    // the existing booking-request endpoints.
    Route::controller(\App\Http\Controllers\Api\Owner\MarketplaceInboxController::class)->prefix('marketplace-inbox')->middleware('check.permission:bookings.view')->group(function () {
        Route::get('', 'index');
    });

    // Phase 8 (A5): marketplace earnings + payout schedule, read from
    // the real RazorpayTransfer settlement rows. Withdraw itself stays
    // on the existing /withdraw flow.
    Route::controller(\App\Http\Controllers\Api\Owner\EarningsController::class)->middleware('check.permission:finance.view')->group(function () {
        Route::get('earnings', 'index');
        Route::get('payout-schedule', 'payoutSchedule');
    });

    // Sprint 8.3 — OTA channel manager triggers (push availability + rates,
    // pull reservations). Backed by ChannelManagerSyncService which uses
    // the active ChannelManagerProvider binding (Null by default).
    Route::controller(\App\Http\Controllers\Api\Owner\ChannelManagerController::class)->prefix('channel-manager')->middleware('check.permission:settings.edit')->group(function () {
        Route::get('status', 'status');
        Route::post('push-availability', 'pushAvailability');
        Route::post('push-rates', 'pushRates');
        Route::post('pull-reservations', 'pullReservations');
        // Phase 8 (A5): re-run the booking-change sync for one booking.
        Route::post('sync-booking/{booking}', 'syncBooking');
    });

    // Transactions
    Route::controller(\App\Http\Controllers\Api\Owner\TransactionController::class)->prefix('transactions')->middleware('check.permission:finance.view')->group(function () {
        Route::get('', 'index');
        Route::post('{id}/status', 'updateStatus');
    });

    // Unified Billing
    Route::post('verify-room', [\App\Http\Controllers\Api\Owner\UnifiedBillingController::class, 'verifyRoom'])->middleware('check.permission:bookings.view');

    Route::group([], function () {

        Route::controller(OwnerController::class)->middleware('check.permission:owner.dashboard')->group(function () {
            Route::get('dashboard', 'dashboard');
            Route::get('documentation', 'documentation');
            Route::get('hotels/switch/{id}', 'switchHotel');


            Route::get('profile', 'profile');
            Route::get('payment/history', 'paymentHistory');
            Route::get('payment/print/{id}', 'paymentPrint');
            Route::post('profile', 'profileUpdate');


            Route::get('password', 'password');
            Route::post('password', 'passwordUpdate');

            Route::post('update/auto-payment-status', 'updateAutoPaymentStatus');
            Route::post('changelog/hide-popup', 'hideChangelogPopup');
        });

        Route::group([], function () {
            Route::controller(OwnerController::class)->group(function () {
                //2FA
                Route::get('twofactor', 'show2faForm');
                Route::post('twofactor/enable', 'create2fa');
                Route::post('twofactor/disable', 'disable2fa');

                //Notification
                Route::get('notifications', 'notifications');
                Route::get('notification/read/{id}', 'notificationRead');
                Route::get('notifications/read-all', 'readAll');

                Route::get('download-attachments/{file_hash}', 'downloadAttachment');
            });

            Route::controller(StaffController::class)->prefix('staff')->middleware('check.permission:team.manage,hrm.manage')->group(function () {
                Route::get('', 'index');
                Route::post('save/{id?}', 'save');
                Route::post('switch-status/{id}', 'status');
                // NOTE: GET login/{id} (staff impersonation via loginUsingId)
                // was removed (Group 1, FA-019). Staff sign in only through
                // POST /api/staff/login with email + password.
            });

            Route::controller(RolesController::class)->prefix('roles')->middleware('check.permission:roles.manage')->group(function () {
                Route::get('', 'index');
                Route::get('add', 'add');
                Route::get('edit/{id}', 'edit');
                Route::post('save/{id?}', 'save');
                Route::post('delete/{id}', 'delete');
                // Group 4: seed the 11 default role templates (R&D §2.3).
                Route::post('seed-templates', 'seedTemplates');
            });

            Route::name('hotel.')->prefix('hotel')->group(function () {
                //Hotel setting
                Route::controller(HotelSettingController::class)->prefix('setting')->middleware('check.permission:settings.edit,settings.view')->group(function () {
                    Route::get('', 'index');
                    Route::post('update/{id}', 'update');
                    Route::post('delete/{id}', 'delete');

                    //payment system
                    Route::get('payment-systems', 'paymentSystems');
                    Route::post('payment-system/add', 'addPaymentSystem');
                    Route::post('payment-system/update/{id}', 'addPaymentSystem');
                    Route::post('payment-system/status/update/{id}', 'updatePaymentSystemStatus');
                });

                //Room Type
                Route::controller(RoomTypeController::class)->prefix('room-type')->middleware('check.permission:settings.edit,settings.view')->group(function () {
                    Route::get('', 'index');
                    Route::get('create', 'create');
                    Route::get('edit/{id}', 'edit');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                });

                //Room
                Route::controller(RoomController::class)->prefix('room')->middleware('check.permission:settings.edit,settings.view')->group(function () {
                    Route::get('', 'index');
                    Route::post('add', 'addRoom');
                    Route::post('update/{id}', 'addRoom');
                    Route::post('update/status/{id}', 'status');
                });

                //Extra Services
                Route::controller(ExtraServiceController::class)->prefix('premium-service')->middleware('check.permission:settings.edit,settings.view')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                });

                // Custom Domain
                Route::controller(DomainController::class)->prefix('custom-domain')->middleware('check.permission:website.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('store', 'store');
                    Route::post('update', 'update');
                    Route::post('verify/{id}', 'verify');
                    // Route::post('status/{id}', 'status');
                    Route::delete('delete/{id}', 'delete');
                });
            });

            Route::controller(\App\Http\Controllers\Api\Owner\TemplateController::class)->prefix('theme')->middleware('check.permission:website.manage')->group(function(){
                Route::get('', 'index');
                Route::get('preview/{id}', 'preview');
                Route::post('apply/{id}', 'apply');
            });

            // Restaurant
            Route::name('restaurant.')->prefix('restaurant')->group(function () {
                Route::controller(RestaurantAreaController::class)->prefix('area')->middleware('check.permission:menu.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                });

                Route::controller(RestaurantTableController::class)->prefix('table')->middleware('check.permission:menu.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    Route::post('generate', 'generate');
                    Route::post('status/{id}', 'status');
                    Route::post('delete/{id}', 'delete');
                });

                Route::controller(RestaurantCategoryController::class)->prefix('category')->middleware('check.permission:menu.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    Route::post('generate', 'generate');
                    Route::post('status/{id}', 'status');
                    Route::post('delete/{id}', 'delete');
                });

                Route::controller(RestaurantInventoryMovementController::class)->prefix('inventory-movement')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                });

                Route::controller(RestaurantGroupController::class)->prefix('group')->middleware('check.permission:menu.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                    Route::post('delete/{id}', 'delete');
                });

                Route::controller(RestaurantItemController::class)->prefix('item')->middleware('check.permission:menu.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    Route::post('generate', 'generate');
                    Route::post('status/{id}', 'status');
                    Route::post('delete/{id}', 'delete');
                });

                Route::controller(RestaurantItemVariantController::class)->prefix('variant')->middleware('check.permission:menu.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                    Route::post('delete/{id}', 'delete');
                });

                Route::controller(RestaurantInventoryItemController::class)->prefix('inventory-item')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                    Route::post('delete/{id}', 'delete');
                    Route::post('seed-from-menu', 'seedFromMenu');
                });

                Route::controller(RestaurantInventoryMovementController::class)->prefix('inventory-movement')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                });

                Route::controller(RestaurantWasteLogController::class)->prefix('waste-log')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // // Route::post('status/{id}', 'status');
                });

                Route::controller(RestaurantDamageController::class)->prefix('damage')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // // Route::post('status/{id}', 'status');
                });

                Route::controller(RestaurantReturnController::class)->prefix('return')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // // Route::post('status/{id}', 'status');
                });

                Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantPurchaseController::class)->prefix('purchase')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    Route::get('details/{id}', 'details');
                    Route::post('update/{id}', 'update');
                    Route::post('delete/{id}', 'delete');
                });

                Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantSupplierController::class)->prefix('supplier')->middleware('check.permission:inventory.manage')->group(function () {
                    Route::get('', 'index');
                    Route::post('save/{id?}', 'save');
                    // Route::post('status/{id}', 'status');
                    Route::post('delete/{id}', 'delete');
                });

                Route::controller(RestaurantOrderController::class)->prefix('order')->middleware('check.permission:pos.sell,pos.view')->group(function () {
                    Route::get('', 'index');
                    Route::get('bill/{id}', 'bill');
                    Route::post('convert/{id}', 'convertToBill');
                    Route::post('status/{id}', 'status');
                    Route::get('live/data', 'liveData');
                });

                // Sprint 5.2 — restaurant_order_channels CRUD (G1).
                // The aggregator reconciliation report reads from index();
                // vendors upsert their contracted commission % here.
                Route::controller(\App\Http\Controllers\Api\Owner\RestaurantOrderChannelController::class)
                    ->prefix('order-channels')->middleware('check.permission:settings.edit')->group(function () {
                        Route::get('', 'index');
                        Route::post('', 'upsert');
                        Route::post('{id}/toggle', 'toggle');
                        Route::post('{id}/delete', 'destroy');
                    });

                Route::controller(OrderPaymentController::class)->prefix('order/{id}/payments')->middleware('check.permission:finance.view,pos.sell')->group(function () {
                    Route::get('', 'index');
                    Route::post('', 'store');
                });

                Route::controller(KitchenController::class)->prefix('kitchen')->middleware('check.permission:kds.update,kds.view')->group(function () {
                    Route::get('', 'index');
                    Route::get('kot/{id}', 'kot');
                    Route::post('complete/{id}', 'complete');
                });

                Route::controller(RestoReportController::class)->prefix('report')->middleware('check.permission:reports.view')->group(function () {
                    Route::get('daily-sales', 'dailySales');
                    Route::get('order-type-summary', 'orderTypeSummary');
                    Route::get('top-items', 'topItems');
                    Route::get('inventory-consumption', 'inventoryConsumption');
                    Route::get('stock-on-hand', 'stockOnHand');
                    Route::get('movement-summary', 'movementSummary');
                });

                Route::controller(PosController::class)->prefix('pos')->middleware('check.permission:pos.sell,pos.view')->group(function () {
                    Route::get('', 'index');
                    Route::post('order', 'placeOrder');
                    Route::post('razorpay/initiate', 'initiateOnlinePayment');
                    Route::post('razorpay/verify', 'verifyOnlinePayment');
                });

                // Phase 5: Dining Table Reservations
                Route::controller(\App\Http\Controllers\Api\Owner\DiningReservationController::class)->prefix('reservations')->middleware('check.permission:bookings.create,bookings.view')->group(function () {
                    Route::get('/', 'index');
                    Route::post('{id}/confirm', 'confirm');
                    Route::post('{id}/seat', 'seat');
                    Route::post('{id}/complete', 'complete');
                    Route::post('{id}/cancel', 'cancel');
                });
            });

            // Pricing Management Routes
            Route::prefix('pricing')->middleware('check.permission:pricing.edit,pricing.view')->group(function () {
                
                // Seasonal Pricing Routes
                Route::controller(SeasonalPricingController::class)->prefix('seasonal')->group(function () {
                    Route::get('', 'index');
                    Route::get('create', 'create');
                    Route::post('store', 'store');
                    Route::get('{id}', 'show');
                    Route::put('{id}', 'update');
                    Route::delete('{id}', 'destroy');
                    Route::post('{id}/toggle-active', 'toggleActive');
                });

                // Demand-Based Pricing Routes
                Route::controller(DemandPricingController::class)->prefix('demand')->group(function () {
                    Route::get('', 'index');
                    Route::get('create', 'create');
                    Route::post('store', 'store');
                    Route::get('{id}', 'show');
                    Route::put('{id}', 'update');
                    Route::delete('{id}', 'destroy');
                    Route::post('{id}/toggle-active', 'toggleActive');
                });

                // Discount Routes
                Route::controller(DiscountController::class)->prefix('discounts')->group(function () {
                    Route::get('', 'index');
                    Route::get('create', 'create');
                    Route::post('store', 'store');
                    Route::get('{id}', 'show');
                    Route::put('{id}', 'update');
                    Route::delete('{id}', 'destroy');
                    Route::post('{id}/toggle-active', 'toggleActive');
                });

                // Corporate Rate Routes
                Route::controller(CorporateRateController::class)->prefix('corporate')->group(function () {
                    Route::get('', 'index');
                    Route::get('create', 'create');
                    Route::post('store', 'store');
                    Route::get('{id}', 'show');
                    Route::put('{id}', 'update');
                    Route::delete('{id}', 'destroy');
                    Route::post('{id}/toggle-active', 'toggleActive');
                });

                // Pricing Logs Route

                // Muhurat calendar — auspicious dates that stack a multiplier
                // onto any matching pricing rule (banquet / resort).
                Route::controller(\App\Http\Controllers\Api\Owner\MuhuratCalendarController::class)
                    ->prefix('muhurat')->middleware('check.permission:pricing.edit')->group(function () {
                        Route::get('', 'index');
                        Route::post('', 'store');
                        Route::post('{id}/delete', 'destroy');
                    });

                // Sprint 6.2 — excise stock register (bar mode). Vendors
                // generate daily brand-wise snapshots, mark rows ready for
                // filing, and export the statutory register CSV. Group 1
                // (BAR-EXC-04): there is no state excise portal integration;
                // "submit" means ready-to-file, never a verified filing.
                Route::controller(\App\Http\Controllers\Api\Owner\ExciseRegisterController::class)
                    ->prefix('excise-register')->middleware('check.permission:bar.excise')->group(function () {
                        // S3 audit fix: index/generate/submit were implemented
                        // in the controller but never registered, so the app's
                        // list + "Generate today" + "Mark ready to file"
                        // all 404d. Only physical + export-url were routed.
                        Route::get('', 'index');
                        Route::post('generate', 'generate');
                        Route::post('{id}/physical', 'physical');
                        Route::post('{id}/submit', 'submit');
                        Route::post('export-url', 'exportUrl');
                    });
                
                // Pricing Preview Route
            });

            Route::controller(BookRoomController::class)->middleware('check.permission:bookings.create,bookings.view')->group(function () {
                Route::get('book-room', 'room');
                Route::post('room-book', 'book');
                Route::post('booking/save', 'book');
                Route::get('room/search', 'searchRoom');
                Route::post('room/session-data/update', 'updateRoomSessionData');
                Route::get('available_room', 'getRooms');
                Route::post('available-rooms', 'availableRooms');
            });

            Route::name('booking.')->prefix('booking')->middleware('check.permission:bookings.view,bookings.edit,bookings.checkin_checkout,bookings.refund_void')->group(function () {

                Route::controller(BookingController::class)->group(function () {
                    Route::get('all-bookings', 'allBookingList');
                    Route::get('approved', 'activeBookings');
                    Route::get('canceled-bookings', 'canceledBookingList');
                    Route::get('checked-out-booking', 'checkedOutBookingList');
                    Route::get('todays/booked-room', 'todaysBooked');
                    Route::get('todays/check-in', 'todayCheckInBooking');
                    Route::get('todays/checkout', 'todayCheckoutBooking');
                    Route::get('refundable', 'refundableBooking');
                    Route::get('checkout/delayed', 'delayedCheckout');
                    Route::get('details/{id}', 'bookingDetails');
                    Route::get('booked-rooms/{id}', 'bookedRooms');
                    
                    // Grace Period & Late Checkout Routes
                    Route::get('check-grace-period/{id}', 'checkGracePeriod');
                    Route::post('process-late-checkout/{id}', 'processLateCheckout');
                    Route::get('late-checkout-bookings', 'lateCheckoutBookings');
                    
                    // Waiver Routes
                    Route::post('waiver/apply/{id}', 'applyWaiver');
                    Route::get('waiver-applied-bookings', 'waiverAppliedBookings');
                    
                    // Loyalty Routes
                    Route::post('loyalty-note/{id}', 'addLoyaltyNote');
                });

                Route::controller(ManageBookingController::class)->group(function () {
                    Route::post('key/handover/{id}', 'handoverKey');
                    Route::post('booking-merge/{id}', 'mergeBooking');

                    Route::get('bill-payment/{id}', 'paymentView');
                    Route::post('bill-payment/{id}', 'payment');

                    Route::post('add-charge/{id}', 'addExtraCharge');
                    Route::post('subtract-charge/{id}', 'subtractExtraCharge');

                    Route::get('booking-checkout/{id}', 'checkOutPreview');
                    Route::post('booking-checkout/{id}', 'checkOut');

                    Route::get('premium-service/details/{id}', 'extraServiceDetail');
                    Route::get('booking-invoice/{id}', 'generateInvoice');
                });

                Route::controller(CancelBookingController::class)->group(function () {
                    Route::get('cancel/{id}', 'cancelBooking');
                    Route::post('cancel-full/{id}', 'cancelFullBooking');
                    Route::post('booked-room/cancel/{id}', 'cancelSingleBookedRoom');
                    Route::post('cancel-booking/{id}', 'cancelBookingByDate');
                });

                Route::controller(BookingController::class)->group(function () {
                    Route::get('extend/{id}', 'extendBooking');
                    Route::post('extend/{id}', 'extendBookingStore');
                });
            });
            
            // Printer detection route (outside booking group)
            Route::post('printer/detect', [PrinterController::class, 'detectPrinters'])->middleware('check.permission:settings.view');
            Route::post('printer/test-print', [PrinterController::class, 'testPrint'])->middleware('check.permission:settings.view');

            Route::controller(BookingController::class)->prefix('booking')->middleware('check.permission:bookings.view')->group(function () {
                Route::get('upcoming/check-in', 'upcomingCheckIn');
                Route::get('upcoming/checkout', 'upcomingCheckout');
                Route::get('pending/check-in', 'pendingCheckIn');
                Route::get('delayed/checkout', 'delayedCheckouts');
            });

            Route::controller(BookingExtraServiceController::class)->prefix('premium-service')->middleware('check.permission:bookings.edit')->group(function () {
                Route::get('all', 'list');
                Route::get('add-new', 'addNew');
                Route::post('add', 'addService');
                Route::post('delete/{id}', 'delete');
            });

            Route::controller(ManageBookingRequestController::class)->prefix('booking')->middleware('check.permission:bookings.edit,bookings.view')->group(function () {
                Route::get('requests', 'index');
                Route::get('request/detail/{id}', 'approve');
                Route::post('request/cancel/{id}', 'cancel');
                Route::post('assign-room', 'assignRoom');
            });

            // New Report Routes
            Route::controller(\App\Http\Controllers\Api\Owner\BarReportController::class)->prefix('bar/report')->middleware('check.permission:reports.view')->group(function () {
                Route::get('daily-sales', 'dailySales');
                Route::get('top-items', 'topItems');
                Route::get('inventory-consumption', 'inventoryConsumption');
            });

            Route::controller(\App\Http\Controllers\Api\Owner\BanquetReportController::class)->prefix('banquet/report')->middleware('check.permission:reports.view')->group(function () {
                Route::get('bookings', 'bookings');
                Route::get('revenue', 'revenue');
            });

            Route::controller(\App\Http\Controllers\Api\Owner\GstReportController::class)->prefix('gst/report')->middleware('check.permission:reports.gst')->group(function () {
                Route::get('gstr1', 'gstr1');
                Route::get('gstr3b', 'gstr3b');
                Route::get('gstr9', 'gstr9');
                Route::get('cmp08', 'cmp08');
                Route::get('gstr4', 'gstr4');
            });

            // Operations

            Route::controller(\App\Http\Controllers\Api\Owner\CleaningWorkflowController::class)->prefix('cleaning')->middleware('check.permission:housekeeping.manage,housekeeping.view')->group(function () {
                Route::get('', 'index');
                Route::get('create', 'create');
                Route::post('', 'store');
            });

            Route::controller(\App\Http\Controllers\Api\Owner\MaintenanceController::class)->prefix('maintenance')->middleware('check.permission:maintenance.manage,maintenance.view')->group(function () {
                Route::get('', 'index');
                Route::get('create', 'create');
                Route::post('', 'store');
                Route::post('{id}/status', 'updateStatus');
            });

            // Analytics & Integrations
            Route::controller(\App\Http\Controllers\Api\Owner\GuestAnalyticsController::class)->prefix('analytics')->middleware('check.permission:reports.view')->group(function () {
                Route::get('guests', 'index');
            });

            // Website Builder
            Route::controller(\App\Http\Controllers\Api\Owner\WebsiteBuilderController::class)->prefix('website')->middleware('check.permission:website.manage')->group(function () {
                Route::get('', 'index');
                Route::get('setup', 'settingsForm');
                Route::get('settings', 'settingsForm');
                Route::post('settings', 'updateSettings');

                // Features
                Route::get('features', 'featuresIndex');
                Route::post('features', 'storeFeature');
                Route::post('features/{id}', 'updateFeature');
                Route::post('features/delete/{id}', 'deleteFeature');

                // Testimonials
                Route::get('testimonials', 'testimonialsIndex');
                Route::post('testimonials/{id}/approve', 'approveTestimonial');
                Route::post('testimonials/delete/{id}', 'deleteTestimonial');

                // Sliders
                Route::get('sliders', 'slidersIndex');
                Route::post('sliders', 'storeSlider');
                Route::post('sliders/{id}', 'updateSlider');
                Route::post('sliders/delete/{id}', 'deleteSlider');
                Route::post('sliders/{id}/image', 'storeSliderImage');
                Route::post('sliders/image/{id}/update', 'updateSliderImage');
                Route::post('sliders/image/delete/{id}', 'deleteSliderImage');

                // FAQs
                Route::get('faqs', 'faqIndex');
                Route::post('faqs', 'storeFaq');
                Route::post('faqs/{id}', 'updateFaq');
                Route::post('faqs/delete/{id}', 'deleteFaq');

                // Brands
                Route::get('brands', 'brandsIndex');
                Route::post('brands', 'storeBrand');
                Route::post('brands/{id}', 'updateBrand');
                Route::post('brands/delete/{id}', 'deleteBrand');
                
                // Pages
                Route::prefix('pages')->group(function () {
                    Route::get('', 'pagesIndex');
                    Route::get('create', 'createPageForm');
                    Route::post('store', 'storePage');
                    Route::get('edit/{id}', 'editPageForm');
                    Route::post('update/{id}', 'updatePage');
                    Route::post('delete/{id}', 'deletePage');
                });

                // Features
                Route::prefix('features')->group(function () {
                    Route::get('', 'featuresIndex');
                    Route::post('store', 'storeFeature');
                    Route::post('update/{id}', 'updateFeature');
                    Route::post('delete/{id}', 'deleteFeature');
                });

                // Testimonials
                Route::prefix('testimonials')->group(function () {
                    Route::get('', 'testimonialsIndex');
                    Route::post('store', 'storeTestimonial');
                    Route::post('update/{id}', 'updateTestimonial');
                    Route::post('approve/{id}', 'approveTestimonial');
                    Route::post('delete/{id}', 'deleteTestimonial');
                });

                // Sliders
                Route::prefix('sliders')->group(function () {
                    Route::get('', 'slidersIndex');
                    Route::post('store', 'storeSlider');
                    Route::post('update/{id}', 'updateSlider');
                    Route::post('delete/{id}', 'deleteSlider');
                    
                    Route::post('image/store', 'storeSliderImage');
                    Route::post('image/delete/{id}', 'deleteSliderImage');
                });

                // FAQs
                Route::prefix('faqs')->group(function () {
                    Route::get('', 'faqIndex');
                    Route::post('store', 'storeFaq');
                    Route::post('update/{id}', 'updateFaq');
                    Route::post('delete/{id}', 'deleteFaq');
                });

                // Brands
                Route::prefix('brands')->group(function () {
                    Route::get('', 'brandsIndex');
                    Route::post('store', 'storeBrand');
                    Route::post('update/{id}', 'updateBrand');
                    Route::post('delete/{id}', 'deleteBrand');
                });
            });

            Route::controller(\App\Http\Controllers\Api\Owner\MapsController::class)->prefix('maps')->middleware('check.permission:settings.view')->group(function () {
                Route::get('', 'index');
            });

            Route::controller(\App\Http\Controllers\Api\Owner\WeatherController::class)->prefix('weather')->middleware('check.permission:settings.view')->group(function () {
                Route::get('', 'index');
            });

            Route::controller(\App\Http\Controllers\Api\Owner\SocialController::class)->prefix('social')->middleware('check.permission:settings.view')->group(function () {
                Route::get('reviews', 'reviews');
            });

            Route::controller(\App\Http\Controllers\Api\Owner\FinancialReportController::class)->prefix('financial')->middleware('check.permission:finance.view')->group(function () {
                Route::get('', 'index');
            });

            

            Route::get('hotels/create', [\App\Http\Controllers\Api\Owner\HotelController::class, 'create'])->middleware('check.permission:settings.edit');

            Route::controller(\App\Http\Controllers\Api\Owner\HousekeepingController::class)->prefix('housekeeping')->middleware('check.permission:housekeeping.manage,housekeeping.view,housekeeping.own_tasks')->group(function () {
                Route::get('', 'index');
                Route::get('create', 'create');
                Route::post('store', 'store');
                // Single-segment literals must precede {id}: Laravel matches in registration order.
                Route::get('products', 'productIndex');
                Route::get('checklist', 'checklistIndex');
                Route::get('{id}', 'show');
                Route::post('{id}/checklist/{checklistId}', 'toggleChecklistItem');
                // Route::post('status/{id}', 'status');

                // Products
                Route::post('products/store', 'productStore');
                Route::post('products/update/{id}', 'productUpdate');
                Route::post('products/delete/{id}', 'productDelete');

                // Checklist
                Route::post('checklist/store', 'checklistStore');
                Route::post('checklist/update/{id}', 'checklistUpdate');
                Route::post('checklist/delete/{id}', 'checklistDelete');

                // Laundry

                // QR Code

                Route::post('requests/{id}/status', 'updateStatus');
            });

            // Laundry Operations
            Route::controller(\App\Http\Controllers\Api\Owner\LaundryController::class)->prefix('operations/laundry')->middleware('check.permission:housekeeping.manage,housekeeping.view')->group(function () {
                Route::get('', 'index');
                Route::post('{id}/status', 'updateStatus');
            });

            // WhatsApp
            Route::controller(\App\Http\Controllers\Api\Owner\WhatsAppController::class)->prefix('whatsapp')->middleware('check.permission:settings.edit')->group(function () {
                Route::get('', 'index');
                Route::post('', 'update');
            });

            // HRM
            Route::prefix('hrm')->middleware('check.permission:hrm.manage,hrm.view,hrm.payroll')->group(function () {
                // General HRM (Departments, Positions, Jobs)
                Route::controller(\App\Http\Controllers\Api\Owner\HrmController::class)->group(function () {
                    // Departments
                    Route::get('departments', 'departmentIndex');
                    Route::post('departments/store', 'departmentStore');
                    Route::post('departments/update/{id}', 'departmentUpdate');
                    Route::post('departments/delete/{id}', 'departmentDelete');

                    // Positions
                    Route::get('positions', 'positionIndex');
                    Route::post('positions/store', 'positionStore');
                    Route::post('positions/update/{id}', 'positionUpdate');
                    Route::post('positions/delete/{id}', 'positionDelete');


                });

                // Attendance
                Route::controller(\App\Http\Controllers\Api\Owner\HrmAttendanceController::class)->prefix('attendance')->group(function () {
                    Route::get('', 'index');
                    Route::post('store', 'store');
                    Route::post('update/{id}', 'update');
                    Route::post('delete/{id}', 'delete');
                });

                // Payroll
                Route::controller(\App\Http\Controllers\Api\Owner\HrmPayrollController::class)->prefix('payroll')->group(function () {
                    Route::get('', 'index');
                    Route::post('store', 'store');
                    Route::post('update/{id}', 'update');
                    Route::post('delete/{id}', 'delete');
                });

                // Leave Management
                Route::controller(\App\Http\Controllers\Api\Owner\HrmLeaveController::class)->prefix('leave')->group(function () {
                    // Types
                    Route::get('types', 'typeIndex');
                    Route::post('types/store', 'typeStore');
                    Route::post('types/update/{id}', 'typeUpdate');
                    Route::post('types/delete/{id}', 'typeDelete');
                    
                    // Requests
                    Route::get('', 'index');
                    Route::post('store', 'store');
                    Route::post('update/{id}', 'update');
                    Route::post('delete/{id}', 'delete');
                });

                // Holiday Management
                Route::controller(\App\Http\Controllers\Api\Owner\HrmHolidayController::class)->prefix('holiday')->group(function () {
                    Route::get('', 'index');
                    Route::post('store', 'store');
                    Route::post('update/{id}', 'update');
                    Route::post('delete/{id}', 'delete');
                });

                // Duty Roster
                Route::controller(\App\Http\Controllers\Api\Owner\DutyRosterController::class)->prefix('roster')->group(function () {
                    Route::get('', 'index');
                    Route::post('store', 'store');
                    Route::post('update/{id}', 'update');
                    Route::post('delete/{id}', 'delete');
                });
            });

            // Car Parking
            Route::controller(\App\Http\Controllers\Api\Owner\CarParkingController::class)->prefix('parking')->middleware('check.permission:settings.edit,settings.view')->group(function () {
                // Zones
                Route::get('zones', 'zoneIndex');
                Route::post('zones/store', 'zoneStore');
                Route::post('zones/update/{id}', 'zoneUpdate');
                Route::post('zones/delete/{id}', 'zoneDelete');

                // Slots
                Route::get('slots', 'slotIndex');
                Route::post('slots/store', 'slotStore');
                Route::post('slots/update/{id}', 'slotUpdate');
                Route::post('slots/delete/{id}', 'slotDelete');

                // Vehicles
                Route::get('vehicles', 'vehicleIndex');
                Route::post('vehicles/entry', 'vehicleEntry');
                Route::post('vehicles/exit/{id}', 'vehicleExit');
                Route::get('history', 'history');
            });

            // Report
            Route::controller(ReportController::class)->prefix('report')->middleware('check.permission:reports.view')->group(function () {
                Route::get('transaction', 'transaction');
                Route::get('payments/received/history', 'paymentsReceived');
                Route::get('payment/returned/history', 'paymentReturned');
                Route::get('bookings', 'bookings');
                Route::get('booking-actions', 'bookingSituationHistory');
                Route::get('late-checkouts', 'lateCheckouts');
                Route::get('waived-amounts', 'waivedAmounts');
                Route::get('loyalty-tracking', 'loyaltyTracking');
                Route::get('aggregated/vendor-summary', 'vendorSummary');
            });

            Route::controller(\App\Http\Controllers\Api\Owner\PermissionController::class)->prefix('permissions')->middleware('check.permission:roles.manage')->group(function () {
                Route::get('', 'index');
                Route::post('update-permissions', 'updatePermissions');
            });

            // Withdraw
            Route::controller(\App\Http\Controllers\Api\Owner\WithdrawController::class)->prefix('withdraw')->middleware('check.permission:finance.withdraw,finance.view')->group(function () {
                Route::get('', 'withdrawMoney');
                Route::post('', 'withdrawStore');
                Route::get('preview', 'withdrawPreview');
                Route::post('preview', 'withdrawSubmit');
                Route::get('history', 'withdrawLog');
                // Mobile-friendly atomic submission (method_id + amount + form_data
                // in one request — bypasses the session-based web flow).
                Route::post('submit', 'apiSubmit');
            });

            // Guest Management (registered + in-house guests)
            Route::controller(\App\Http\Controllers\Api\Owner\GuestController::class)->prefix('guests')->middleware('check.permission:bookings.view,guest_requests.view')->group(function () {
                Route::get('', 'index');
                Route::get('in-house', 'inHouse');
                Route::get('outlets', 'outletsByModule');
                Route::get('{id}', 'show');
                Route::post('{id}/toggle', 'toggle');
                Route::get('export/csv', 'export');
            });

            // KYC Management
            Route::controller(\App\Http\Controllers\Api\Owner\KycController::class)->prefix('kyc')->middleware('check.permission:finance.view,settings.view')->group(function () {
                Route::get('', 'index');
                Route::get('show/{guest}', 'show');
                Route::get('download/{guest}/{type}', 'download');
                Route::get('signed-url/{guest}/{type}', 'signedUrl');
                Route::get('export', 'export');
                // Group 10 (K5): verify/reject for the vendor app.
                Route::post('verify/{guest}', 'verify');
                Route::post('reject/{guest}', 'reject');
                // Group 10 (K4): mint the signed export URL (the app
                // opens it in the system browser, where no Bearer
                // <redacted> survives).
                Route::get('export-url', 'exportUrl');
            });

            // Website Builder
            Route::controller(\App\Http\Controllers\Api\Owner\WebsiteBuilderController::class)->prefix('website')->middleware('check.permission:website.manage')->group(function () {
                Route::get('', 'index');
                Route::get('/settings', 'settingsForm');
                Route::post('/settings', 'updateSettings');
                
                Route::get('/pages', 'pagesIndex');
                Route::get('/pages/create', 'createPageForm');
                Route::post('/pages', 'storePage');
                Route::get('/pages/{id}/edit', 'editPageForm');
                Route::post('/pages/{id}', 'updatePage');
                Route::delete('/pages/{id}', 'deletePage');
            });

            // Changelog
            Route::controller(\App\Http\Controllers\Api\Owner\ChangelogController::class)->prefix('changelog')->group(function () {
                Route::get('', 'index');
                Route::get('show/{version}', 'show');
                Route::post('mark-viewed', 'markAsViewed');
                Route::get('unviewed', 'getUnviewed');
                Route::get('latest', 'getLatest');
            });
        });

        //Support ticket
        Route::controller(TicketController::class)->prefix('ticket')->group(function () {
            Route::get('', 'supportTicket');
            Route::get('/new', 'openSupportTicket');
            Route::post('/create', 'storeSupportTicket');
            Route::get('/view/{ticket}', 'viewTicket');
            Route::post('/reply/{ticket}', 'replyTicket');
            Route::post('/close/{ticket}', 'closeTicket');
            Route::get('/download/{ticket}', 'ticketDownload');
        });

        //payment
        Route::controller('\App\Http\Controllers\Gateway\PaymentController')->prefix('payment')->middleware('check.permission:finance.view')->group(function () {
            Route::any('/', 'deposit');
            Route::post('insert', 'depositInsert');
            Route::get('confirm', 'depositConfirm');
            Route::get('manual', 'manualDepositConfirm');
            Route::post('manual', 'manualDepositUpdate');
        });

        //razorpay payment
        Route::controller('\App\Http\Controllers\Api\Owner\RazorpayController')->prefix('payment/razorpay')->middleware('check.permission:finance.view')->group(function () {
            Route::get('confirm/{trx}', 'confirm');
            Route::post('callback', 'callback');
            Route::post('create-order', 'createOrder');
        });
        
        Route::controller(\App\Http\Controllers\Api\Owner\OwnerFeatureController::class)->prefix('features')->middleware('check.permission:finance.view')->group(function () {
            Route::post('checkout', 'checkout');
            Route::get('razorpay/confirm/{trx}', 'razorpayConfirm');
            Route::post('razorpay/verify', 'verify');
            Route::get('success', 'success');
            // Event & Banquet Module
            Route::prefix('events')->group(function () {
                Route::controller(\App\Http\Controllers\Api\Owner\EventVenueController::class)->prefix('venues')->middleware('check.permission:settings.edit')->group(function () {
                    Route::get('', 'index');
                    Route::get('/create', 'create');
                    Route::post('/store', 'store');
                    Route::get('/edit/{id}', 'edit');
                    Route::post('/update/{id}', 'update');
                    Route::post('/destroy/{id}', 'destroy');
                });

                Route::controller(\App\Http\Controllers\Api\Owner\EventPackageController::class)->prefix('packages')->middleware('check.permission:settings.edit')->group(function () {
                    Route::get('', 'index');
                    Route::get('/create', 'create');
                    Route::post('/store', 'store');
                    Route::get('/edit/{id}', 'edit');
                    Route::post('/update/{id}', 'update');
                    Route::post('/destroy/{id}', 'destroy');
                });

                Route::controller(\App\Http\Controllers\Api\Owner\EventBookingController::class)->prefix('bookings')->middleware('check.permission:bookings.create,bookings.view')->group(function () {
                    Route::get('', 'index');
                    Route::get('/create', 'create');
                    Route::post('/store', 'store');
                    Route::get('/beo/{id}', 'beo');
                    Route::post('/razorpay/initiate/{id}', 'initiateRazorpay');
                    Route::post('/razorpay/verify/{id}', 'verifyRazorpay');
                });
            });

            // Bar Module
            Route::prefix('bar')->group(function () {
                Route::controller(\App\Http\Controllers\Api\Owner\Bar\BarItemController::class)->prefix('items')->middleware('check.permission:menu.manage,bar.view')->group(function () {
                    Route::get('', 'index');
                    Route::post('store', 'store');
                    Route::post('update/{id}', 'update');
                    Route::post('destroy/{id}', 'destroy');
                    Route::post('status/{id}', 'toggleStatus');
                });

                Route::controller(\App\Http\Controllers\Api\Owner\Bar\BarOrderController::class)->prefix('orders')->middleware('check.permission:bar.sell,bar.view')->group(function () {
                    Route::get('', 'index');
                    Route::post('status/{id}', 'status');
                    Route::post('razorpay/verify/{id}', 'verifyRazorpay');
                });

                Route::controller(\App\Http\Controllers\Api\Owner\Bar\BarOrderController::class)->prefix('pos')->middleware('check.permission:bar.sell,bar.view')->group(function () {
                    Route::get('', 'pos');
                    Route::post('order', 'placeOrder');
                });
            });

            // Resort Module
            Route::prefix('resort')->group(function () {
                Route::controller(\App\Http\Controllers\Api\Owner\Resort\ResortBookingApiController::class)->prefix('bookings')->middleware('check.permission:bookings.create,bookings.view')->group(function () {
                    Route::get('', 'index');
                    Route::get('/stats/overview', 'stats');
                    Route::post('/store', 'store');
                    Route::post('/confirm/{id}', 'confirm');
                    Route::post('/arrive/{id}', 'arrive');
                    Route::post('/complete/{id}', 'complete');
                    Route::post('/cancel/{id}', 'cancel');
                    Route::post('/payment/{id}', 'recordPayment');
                    Route::post('/razorpay/initiate/{id}', 'initiateRazorpay');
                    Route::post('/razorpay/verify/{id}', 'verifyRazorpay');
                    Route::get('/{id}', 'detail');
                });

                Route::controller(\App\Http\Controllers\Api\Owner\Resort\ResortPackageApiController::class)->middleware('check.permission:settings.edit')->group(function () {
                    Route::get('/packages', 'index');
                    Route::post('/packages/store', 'store');
                    Route::post('/packages/update/{id}', 'update');
                    Route::post('/packages/status/{id}', 'status');
                    Route::get('/activities', 'activities');
                    Route::post('/activities/store', 'storeActivity');
                    Route::post('/activities/status/{id}', 'activityStatus');
                });
            });

            // Thermal Printing Routes
            Route::get('print/bot/{id}', [\App\Http\Controllers\Api\Owner\ThermalPrinterController::class, 'printBarBill'])->middleware('check.permission:settings.view');

            // Business Outlets (vendor-scoped CRUD)
            // Sub-routes intentionally use no leading slash — `Route::get('/')`
            // inside a prefix group creates `business-outlets/` (trailing slash)
            // which 404s clients that hit `business-outlets` without one.
            Route::controller(\App\Http\Controllers\Api\Owner\BusinessOutletController::class)->prefix('business-outlets')->middleware('check.permission:settings.edit')->group(function () {
                Route::get('', 'index');
                Route::post('store', 'store');
                Route::post('{id}/update', 'update');
                Route::post('{id}/delete', 'destroy');
                Route::post('{id}/toggle-status', 'toggleStatus');
                Route::post('{id}/payment-owner', 'setPaymentOwner');
                Route::get('{id}', 'show');
            });

            // Loyalty (Phase B2 — vendor manages rewards + fulfils redemptions)
            Route::controller(\App\Http\Controllers\Api\Owner\LoyaltyController::class)->prefix('loyalty')->middleware('check.permission:pricing.edit,pricing.view')->group(function () {
                Route::get('rewards', 'rewards');
                Route::get('rewards/{id}', 'rewardShow');
                Route::post('rewards/store', 'rewardStore');
                Route::post('rewards/{id}/update', 'rewardUpdate');
                Route::post('rewards/{id}/delete', 'rewardDestroy');
                Route::post('rewards/{id}/toggle-status', 'rewardToggle');

                Route::get('redemptions', 'redemptions');
                Route::post('redemptions/{id}/fulfill', 'redemptionFulfill');
                Route::post('redemptions/{id}/cancel', 'redemptionCancel');
            });

            // Group 7 (2026-11-12): owner review moderation queue (manual
            // approval). Only approved reviews are listed publicly.
            Route::controller(\App\Http\Controllers\Api\Owner\ReviewController::class)->prefix('reviews')->middleware('check.permission:settings.edit')->group(function () {
                Route::get('', 'index');
                Route::post('{id}/approve', 'approve');
                Route::post('{id}/reject', 'reject');
                Route::post('{id}/respond', 'respond');
            });

            // Phase 6: Night Audit & Daily Reconciliation
            Route::controller(\App\Http\Controllers\Api\Owner\NightAuditController::class)->prefix('night-audit')->group(function () {
                Route::get('status', 'status');
                Route::post('run', 'run');
                Route::get('history', 'history');
            });

        });
    });
});
            Route::middleware(['auth:sanctum', 'owner.api', 'outlet.resolve:strict', 'check.permission:settings.edit'])->controller(ManageHotelController::class)->prefix('hotels')->group(function () {
                Route::get('', 'index');
                Route::post('store', 'store');
                Route::get('{id}/edit', 'edit');
                Route::match(['put', 'post'], '{id}/update', 'update');
                Route::post('{id}/toggle-active', 'toggleActive');
                Route::post('{id}/set-default', 'setDefault');
                Route::delete('{id}', 'destroy');
                Route::get('search/cities', 'searchCities');
                Route::get('search/locations', 'searchLocations');
            });
