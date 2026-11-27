<?php

use App\Http\Controllers\Owner\DomainController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\Auth\LoginController;
use App\Http\Controllers\Owner\Auth\ForgotPasswordController;
use App\Http\Controllers\Owner\Auth\ResetPasswordController;
use App\Http\Controllers\Owner\AuthorizationController;
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Owner\StaffController;
use App\Http\Controllers\Owner\RolesController;
use App\Http\Controllers\Owner\HotelSettingController;
use App\Http\Controllers\Owner\RoomTypeController;
use App\Http\Controllers\Owner\RoomController;
use App\Http\Controllers\Owner\ExtraServiceController;
use App\Http\Controllers\Owner\BookRoomController;
use App\Http\Controllers\Owner\BookingController;
use App\Http\Controllers\Owner\ManageBookingController;
use App\Http\Controllers\Owner\CancelBookingController;
use App\Http\Controllers\Owner\BookingExtraServiceController;
use App\Http\Controllers\Owner\ManageBookingRequestController;
use App\Http\Controllers\Owner\ReportController;
use App\Http\Controllers\Owner\CustomReportController;
use App\Http\Controllers\Owner\WebhookController;
use App\Http\Controllers\Owner\MobileAppController;
use App\Http\Controllers\Owner\CurrencyController;
use App\Http\Controllers\Owner\RecommendationController;
use App\Http\Controllers\Owner\StaffPerformanceController;
use App\Http\Controllers\Owner\PermissionController;
use App\Http\Controllers\Owner\WithdrawController;
use App\Http\Controllers\Owner\TicketController;
use App\Http\Controllers\Owner\PrinterController;
use App\Http\Controllers\Owner\SeasonalPricingController;
use App\Http\Controllers\Owner\DemandPricingController;
use App\Http\Controllers\Owner\DiscountController;
use App\Http\Controllers\Owner\CorporateRateController;
use App\Http\Controllers\Gateway\PaymentController;
use App\Http\Controllers\Owner\HotelController as ManageHotelController;
use App\Http\Controllers\Owner\GuestManagementController;

use App\Http\Controllers\Owner\Restaurant\RestaurantAreaController;
use App\Http\Controllers\Owner\Restaurant\RestaurantTableController;
use App\Http\Controllers\Owner\Restaurant\RestaurantCategoryController;
use App\Http\Controllers\Owner\Restaurant\RestaurantGroupController;
use App\Http\Controllers\Owner\Restaurant\RestaurantItemController;
use App\Http\Controllers\Owner\Restaurant\RestaurantItemVariantController;
use App\Http\Controllers\Owner\Restaurant\RestaurantInventoryItemController;
use App\Http\Controllers\Owner\Restaurant\RestaurantInventoryMovementController;
use App\Http\Controllers\Owner\Restaurant\RestaurantWasteLogController;
use App\Http\Controllers\Owner\Restaurant\RestaurantDamageController;
use App\Http\Controllers\Owner\Restaurant\RestaurantReturnController;
use App\Http\Controllers\Owner\Restaurant\RestaurantOrderController;
use App\Http\Controllers\Owner\Restaurant\PosController;
use App\Http\Controllers\Owner\Restaurant\OrderPaymentController;
use App\Http\Controllers\Owner\Restaurant\KitchenController;
use App\Http\Controllers\Owner\Restaurant\ReportController as RestoReportController;



Route::get('pwa/manifest.json', [\App\Http\Controllers\Owner\PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('pwa/service-worker.js', [\App\Http\Controllers\Owner\PwaController::class, 'serviceWorker'])->name('pwa.sw');

// Aliases for vendor.login and vendor.register
// E09 fix (2026-11-27): this file is mounted under the /vendor prefix, so
// 'vendor/login-alias' registered the doubled /vendor/vendor/login-alias
// and /vendor/login-alias 404d. The paths below are relative to /vendor.
// The old doubled URLs 301 to the correct ones for existing bookmarks.
Route::get('login-alias', [LoginController::class, 'showLoginForm'])->name('vendor.login');
Route::get('register-alias', [\App\Http\Controllers\OwnerRequestController::class, 'ownerRequest'])->name('vendor.register');
Route::redirect('vendor/login-alias', '/vendor/login-alias', 301);
Route::redirect('vendor/register-alias', '/vendor/register-alias', 301);

Route::middleware('owner.guest')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/', 'showLoginForm')->name('login');
        Route::post('/', 'login')->name('login');
        Route::get('logout', 'logout')->withoutMiddleware('owner.guest')->name('logout');
    });

    // Owner Password Reset
    Route::controller(ForgotPasswordController::class)->prefix('password')->name('password.')->group(function () {
        Route::get('reset', 'showLinkRequestForm')->name('reset');
        Route::post('reset', 'sendResetCodeEmail');
        Route::get('code-verify', 'codeVerify')->name('code.verify');
        Route::post('verify-code', 'verifyCode')->name('verify.code');
    });

    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('password/reset/{token}', 'showResetForm')->name('password.reset.form');
        Route::post('password/reset/change', 'reset')->name('password.change');
    });
});

Route::middleware('owner')->group(function () {

    Route::controller(AuthorizationController::class)->group(function () {
        Route::get('authorization', 'authorizeForm')->name('authorization');
        Route::get('resend-verify/{type}', 'sendVerifyCode')->name('send.verify.code');
        Route::post('verify-g2fa', 'g2faVerification')->name('go2fa.verify');
    });

    // Onboarding Routes
    Route::controller(App\Http\Controllers\Owner\OnboardingController::class)->prefix('onboarding')->name('onboarding.')->group(function () {
        Route::get('plan', 'showPlan')->name('plan');
        Route::post('plan', 'storePlan');
        Route::get('payment', 'showPayment')->name('payment');
        Route::post('payment', 'storePayment');
        Route::get('subdomain', 'showSubdomain')->name('subdomain');
        Route::post('subdomain', 'storeSubdomain');
        Route::get('template', 'showTemplate')->name('template');
        Route::post('template', 'storeTemplate');
    });

    Route::middleware('check.owner.status', 'owner.permission', 'check.step', \App\Http\Middleware\CheckShiftSelection::class)->group(function () {

        Route::controller(\App\Http\Controllers\Owner\ShiftController::class)->group(function () {
            Route::get('shift/select', 'selectMode')->withoutMiddleware(\App\Http\Middleware\CheckShiftSelection::class)->name('shift.select');
            Route::post('shift/start', 'startShift')->withoutMiddleware(\App\Http\Middleware\CheckShiftSelection::class)->name('shift.start');
        });

        // Ground Staff Mobile PWA Routes
        Route::controller(\App\Http\Controllers\Owner\PwaController::class)->prefix('pwa')->name('pwa.')->group(function () {
            Route::get('/dashboard', 'dashboard')->name('dashboard');
            Route::get('/change-language/{lang}', 'changeLanguage')->name('language');
            
            // Housekeeping
            Route::get('/housekeeping', 'housekeeping')->name('housekeeping');
            Route::post('/housekeeping/room-status/{id}', 'updateRoomStatus')->name('housekeeping.room-status');
            Route::post('/housekeeping/task-status/{id}', 'updateTaskStatus')->name('housekeeping.task-status');
            Route::post('/housekeeping/checklist-toggle/{taskId}/{itemId}', 'toggleChecklistItem')->name('housekeeping.checklist-toggle');
            
            // Waiter
            Route::get('/waiter', 'waiter')->name('waiter');
            Route::get('/waiter/items/{categoryId}', 'getRestaurantItems')->name('waiter.items');
            Route::post('/waiter/place-order', 'placeOrder')->name('waiter.place-order');
            Route::post('/waiter/order-status/{id}', 'updateOrderStatus')->name('waiter.order-status');
        });

        Route::controller(OwnerController::class)->group(function () {
            Route::get('dashboard', 'dashboard')->name('dashboard');
            Route::match(['get', 'post'], 'switch-mode', 'switchMode')->name('switch.mode');
            Route::get('accounting-hub', 'accountingHub')->name('accounting.hub');
            Route::get('staff-hub', 'staffHub')->name('staff.hub');
            Route::get('documentation', 'documentation')->name('documentation');
            Route::get('hotels/switch/{id}', 'switchHotel')->name('hotels.switch');
            // Group 10 (FA-424): the outlets/switch/{id} registration
            // that used to sit here is DELETED — it registered the same
            // URI + name as Owner\OutletController@switchOutlet (the
            // owner.php:1020 group) with a different handler, and was
            // shadowed dead. The topnav resolves to the OutletController
            // registration. hotels/switch above stays (switchHotel is
            // still used by it).

            Route::get('chart/booking-report', 'bookingReport')->name('chart.booking');
            Route::get('chart/payment-report', 'paymentReport')->name('chart.payment');

            Route::get('profile', 'profile')->name('profile');
            Route::get('payment/history', 'paymentHistory')->name('payment.history');
            Route::get('payment/print/{id}', 'paymentPrint')->name('payment.print');
            Route::get('reports/master-group-invoice/{guestId}', [\App\Http\Controllers\Owner\MasterGroupInvoiceController::class, 'generateMasterInvoice'])->name('reports.master-group-invoice');
            Route::post('profile', 'profileUpdate')->name('profile.update');


            Route::get('password', 'password')->name('password');
            Route::post('password', 'passwordUpdate')->name('password.update');

            Route::post('update/auto-payment-status', 'updateAutoPaymentStatus')->name('update.auto.payment.status');
            Route::post('changelog/hide-popup', 'hideChangelogPopup')->name('changelog.hide-popup');
        });

        // Subscriptions
        Route::controller(\App\Http\Controllers\Owner\SubscriptionController::class)->prefix('subscriptions')->name('subscriptions.')->group(function(){
            Route::get('/', 'index')->name('index');
            Route::post('/purchase', 'purchase')->name('purchase');
            Route::post('/extend/{id}', 'extend')->name('extend');
            Route::post('/suspend/{id}', 'suspend')->name('suspend');
        });

        // Payment Gateways
        Route::controller(\App\Http\Controllers\Owner\PaymentGatewayController::class)->prefix('payment-gateways')->name('payment-gateways.')->group(function(){
            Route::get('/', 'index')->name('index');
            Route::post('/update', 'update')->name('update');
            Route::post('/sync', 'syncStatus')->name('sync');
        });

        // Transactions
        Route::controller(\App\Http\Controllers\Owner\TransactionController::class)->prefix('transactions')->name('transactions.')->group(function(){
            Route::get('/', 'index')->name('index');
            Route::post('/{id}/status', 'updateStatus')->name('status');
        });

        Route::middleware('owner.validity')->group(function () {
            Route::controller(OwnerController::class)->group(function () {
                //2FA
                Route::get('twofactor', 'show2faForm')->name('twofactor');
                Route::post('twofactor/enable', 'create2fa')->name('twofactor.enable');
                Route::post('twofactor/disable', 'disable2fa')->name('twofactor.disable');

                //Notification
                Route::get('notifications', 'notifications')->name('notifications');
                Route::get('notification/read/{id}', 'notificationRead')->name('notification.read');
                Route::get('notifications/read-all', 'readAll')->name('notifications.readAll');

                Route::get('download-attachments/{file_hash}', 'downloadAttachment')->name('download.attachment');
            });

            Route::controller(StaffController::class)->prefix('staff')->name('staff.')->group(function () {
                Route::get('', 'index')->name('index');
                Route::post('save/{id?}', 'save')->name('save');
                Route::post('switch-status/{id}', 'status')->name('status');
                // NOTE: GET login/{id} (staff impersonation via loginUsingId)
                // was removed (post-gate fix 2026-11-12). Staff sign in only
                // through POST /api/staff/login with email + password.
            });

            Route::controller(RolesController::class)->prefix('roles')->name('roles.')->group(function () {
                Route::get('', 'index')->name('index');
                Route::get('add', 'add')->name('add');
                Route::get('edit/{id}', 'edit')->name('edit');
                Route::post('save/{id?}', 'save')->name('save');
                Route::post('delete/{id}', 'delete')->name('delete');
            });

            Route::name('hotel.')->prefix('hotel')->group(function () {
                //Hotel setting
                Route::controller(HotelSettingController::class)->name('setting.')->prefix('setting')->group(function () {
                    Route::get('', 'index')->name('index');
                    Route::post('update/{id}', 'update')->name('update');
                    Route::post('delete/{id}', 'delete')->name('delete');

                    //payment system
                    Route::get('payment-systems', 'paymentSystems')->name('payment.systems');
                    Route::post('payment-system/add', 'addPaymentSystem')->name('payment.system.add');
                    Route::post('payment-system/update/{id}', 'addPaymentSystem')->name('payment.system.update');
                    Route::post('payment-system/status/update/{id}', 'updatePaymentSystemStatus')->name('payment.system.status.update');
                });

                //Room Type
                Route::controller(RoomTypeController::class)->name('room.type.')->prefix('room-type')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::get('create', 'create')->name('create');
                    Route::get('edit/{id}', 'edit')->name('edit');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                });

                //Room
                Route::controller(RoomController::class)->name('room.')->prefix('room')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('add', 'addRoom')->name('add');
                    Route::post('update/{id}', 'addRoom')->name('update');
                    Route::post('update/status/{id}', 'status')->name('status');
                });

                //Extra Services
                Route::controller(ExtraServiceController::class)->name('extra_services.')->prefix('premium-service')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                });

                // Custom Domain
                Route::controller(DomainController::class)->prefix('custom-domain')->name('domain.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('store', 'store')->name('store');
                    Route::post('update', 'update')->name('update');
                    Route::post('verify/{id}', 'verify')->name('verify');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::delete('delete/{id}', 'delete')->name('delete');
                });
            });

            Route::controller(\App\Http\Controllers\Owner\TemplateController::class)->prefix('theme')->name('theme.')->group(function(){
                Route::get('', 'index')->name('index');
                Route::get('preview/{id}', 'preview')->name('preview');
                Route::post('apply/{id}', 'apply')->name('apply');
            });

            // Restaurant
            Route::name('restaurant.')->prefix('restaurant')->group(function () {
                Route::post('seed-default-menu', [\App\Http\Controllers\Owner\Restaurant\RestaurantItemController::class, 'seedDefaultMenu'])->name('seed.default.menu');

                Route::controller(RestaurantAreaController::class)->name('area.')->prefix('area')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('generate', 'generate')->name('generate');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(RestaurantTableController::class)->name('table.')->prefix('table')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('generate', 'generate')->name('generate');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(RestaurantCategoryController::class)->name('category.')->prefix('category')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('generate', 'generate')->name('generate');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(RestaurantInventoryMovementController::class)->name('inventory.')->prefix('inventory-movement')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                });

                Route::controller(RestaurantGroupController::class)->name('group.')->prefix('group')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('generate', 'generate')->name('generate');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(RestaurantItemController::class)->name('item.')->prefix('item')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('generate', 'generate')->name('generate');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(RestaurantItemVariantController::class)->name('variant.')->prefix('variant')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('generate', 'generate')->name('generate');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(RestaurantInventoryItemController::class)->name('inventory.item.')->prefix('inventory-item')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                    Route::get('alerts', 'alerts')->name('alerts');
                    Route::post('seed-from-menu', 'seedFromMenu')->name('seed.menu');
                });

                Route::controller(RestaurantInventoryMovementController::class)->name('inventory.movement.')->prefix('inventory-movement')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                });

                Route::controller(RestaurantWasteLogController::class)->name('waste.log.')->prefix('waste-log')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                });

                Route::controller(RestaurantDamageController::class)->name('damage.')->prefix('damage')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                });

                Route::controller(RestaurantReturnController::class)->name('return.')->prefix('return')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                });

                Route::controller(\App\Http\Controllers\Owner\Restaurant\RestaurantPurchaseController::class)->name('purchase.')->prefix('purchase')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::get('details/{id}', 'details')->name('details');
                    Route::get('edit/{id}', 'edit')->name('edit');
                    Route::post('update/{id}', 'update')->name('update');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(\App\Http\Controllers\Owner\Restaurant\RestaurantSupplierController::class)->name('supplier.')->prefix('supplier')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::post('save/{id?}', 'save')->name('save');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                Route::controller(RestaurantOrderController::class)->name('order.')->prefix('order')->group(function () {
                    Route::get('', 'index')->name('all');
                    Route::get('details/{id}', 'details')->name('details');
                    Route::get('bill/{id}', 'bill')->name('bill');
                    Route::get('print/{id}', 'printBill')->name('print');
                    Route::post('convert/{id}', 'convertToBill')->name('convert');
                    Route::post('status/{id}', 'status')->name('status');
                    Route::post('extras/{id}', 'extras')->name('extras');
                    Route::get('live', 'live')->name('live');
                    Route::get('live/data', 'liveData')->name('live.data');
                    Route::get('items/catalog', 'catalog')->name('items.catalog');
                    Route::post('{id}/items/add', 'addItem')->name('items.add');
                    Route::post('{id}/items/remove/{lineId}', 'removeItem')->name('items.remove');
                });

                Route::controller(OrderPaymentController::class)->name('order.payments.')->prefix('order/{id}/payments')->group(function () {
                    Route::get('', 'index')->name('index');
                    Route::post('', 'store')->name('store');
                });

                Route::controller(KitchenController::class)->name('kitchen.')->prefix('kitchen')->group(function () {
                    Route::get('', 'index')->name('index');
                    Route::get('kot/{id}', 'kot')->name('kot');
                    Route::post('complete/{id}', 'complete')->name('complete');
                });

                Route::controller(RestoReportController::class)->name('report.')->prefix('report')->group(function () {
                    Route::get('daily-sales', 'dailySales')->name('daily');
                    Route::get('order-type-summary', 'orderTypeSummary')->name('types');
                    Route::get('top-items', 'topItems')->name('top');
                    Route::get('inventory-consumption', 'inventoryConsumption')->name('inventory');
                    Route::get('stock-on-hand', 'stockOnHand')->name('stock');
                    Route::get('movement-summary', 'movementSummary')->name('movement');
                    Route::get('cogs-summary', 'cogsSummary')->name('cogs');
                    Route::get('purchases-summary', 'purchasesSummary')->name('purchases');
                    Route::get('guest-room-payments', 'guestRoomPayments')->name('guest.room.payments');
                });

                Route::controller(PosController::class)->name('pos.')->prefix('pos')->group(function () {
                    Route::get('', 'index')->name('index');
                    Route::post('order', 'placeOrder')->name('order');
                    Route::get('print/{id}', 'print')->name('print');
                    Route::post('razorpay/initiate', 'initiateOnlinePayment')->name('razorpay.initiate');
                    Route::get('razorpay/confirm/{order_id}/{rzp}', 'confirmOnlinePayment')->name('razorpay.confirm');
                    Route::post('razorpay/verify', 'verifyOnlinePayment')->name('razorpay.verify');
                });
            });

            // Pricing Management Routes
            Route::get('/pricing', [OwnerController::class, 'pricingDashboard'])->name('pricing.dashboard');
            Route::prefix('pricing')->name('pricing.')->group(function () {
                
                // Seasonal Pricing Routes
                Route::controller(SeasonalPricingController::class)->prefix('seasonal')->name('seasonal.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('create', 'create')->name('create');
                    Route::post('store', 'store')->name('store');
                    Route::get('{id}', 'show')->name('show');
                    Route::get('{id}/edit', 'edit')->name('edit');
                    Route::put('{id}', 'update')->name('update');
                    Route::delete('{id}', 'destroy')->name('destroy');
                    Route::get('{id}/preview', 'getPreview')->name('preview');
                    Route::get('stats/overview', 'getStats')->name('stats');
                    Route::get('rules/applicable', 'getApplicableRules')->name('applicable');
                    Route::post('bulk-update', 'bulkUpdate')->name('bulk.update');
                    Route::post('{id}/duplicate', 'duplicate')->name('duplicate');
                    Route::post('{id}/toggle-active', 'toggleActive')->name('toggle.active');
                    Route::get('calendar/view', 'getCalendarView')->name('calendar');
                });

                // Demand-Based Pricing Routes
                Route::controller(DemandPricingController::class)->prefix('demand')->name('demand.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('create', 'create')->name('create');
                    Route::post('store', 'store')->name('store');
                    Route::get('{id}', 'show')->name('show');
                    Route::get('{id}/edit', 'edit')->name('edit');
                    Route::put('{id}', 'update')->name('update');
                    Route::delete('{id}', 'destroy')->name('destroy');
                    Route::get('occupancy/current', 'getCurrentOccupancy')->name('occupancy.current');
                    Route::get('{id}/preview', 'getPreview')->name('preview');
                    Route::get('stats/overview', 'getStats')->name('stats');
                    Route::get('rules/applicable', 'getApplicableRules')->name('applicable');
                    Route::get('occupancy/trends', 'getOccupancyTrends')->name('occupancy.trends');
                    Route::post('simulate', 'simulatePricing')->name('simulate');
                    Route::post('{id}/toggle-active', 'toggleActive')->name('toggle.active');
                    Route::post('bulk-update', 'bulkUpdate')->name('bulk.update');
                });

                // Discount Routes
                Route::controller(DiscountController::class)->prefix('discounts')->name('discounts.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('create', 'create')->name('create');
                    Route::post('store', 'store')->name('store');
                    Route::get('{id}', 'show')->name('show');
                    Route::get('{id}/edit', 'edit')->name('edit');
                    Route::put('{id}', 'update')->name('update');
                    Route::delete('{id}', 'destroy')->name('destroy');
                    Route::get('{id}/preview', 'getPreview')->name('preview');
                    Route::get('stats/overview', 'getStats')->name('stats');
                    Route::get('rules/applicable', 'getApplicableRules')->name('applicable');
                    Route::get('type/{type}', 'getByType')->name('by.type');
                    Route::post('test-calculation', 'testDiscountCalculation')->name('test.calculation');
                    Route::post('{id}/toggle-active', 'toggleActive')->name('toggle.active');
                    Route::post('bulk-update', 'bulkUpdate')->name('bulk.update');
                    Route::post('{id}/duplicate', 'duplicate')->name('duplicate');
                });

                // Corporate Rate Routes
                Route::controller(CorporateRateController::class)->prefix('corporate')->name('corporate.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('create', 'create')->name('create');
                    Route::post('store', 'store')->name('store');
                    Route::get('search', 'search')->name('search');
                    Route::get('companies', 'getCompanies')->name('companies');
                    Route::get('expiring', 'getExpiringRates')->name('expiring');
                    Route::get('stats/overview', 'getStats')->name('stats');
                    Route::get('company/{company}', 'getByCompany')->name('by.company');
                    Route::get('{id}', 'show')->name('show');
                    Route::get('{id}/edit', 'edit')->name('edit');
                    Route::put('{id}', 'update')->name('update');
                    Route::delete('{id}', 'destroy')->name('destroy');
                    Route::get('{id}/preview', 'getPreview')->name('preview');
                    Route::post('{id}/renew', 'renewContract')->name('renew');
                    Route::post('{id}/extend', 'extendContract')->name('extend');
                    Route::post('{id}/duplicate', 'duplicate')->name('duplicate');
                    Route::post('{id}/toggle-active', 'toggleActive')->name('toggle.active');
                    Route::post('bulk-update', 'bulkUpdate')->name('bulk.update');
                });

                // Pricing Logs Route
                Route::get('logs', [OwnerController::class, 'pricingLogs'])->name('logs');
                Route::get('logs/details/{id}', [OwnerController::class, 'pricingLogDetails'])->name('logs.details');
                
                // Pricing Preview Route
                Route::post('preview', [\App\Http\Controllers\PricingController::class, 'getPricingPreview'])->name('preview');
            });

            Route::controller(BookRoomController::class)->group(function () {
                Route::get('book-room', 'room')->name('book.room');
                Route::post('room-book', 'book')->name('room.book');
                Route::post('booking/save', 'book')->name('booking.save');
                Route::get('room/search', 'searchRoom')->name('room.search');
                Route::post('room/session-data/update', 'updateRoomSessionData')->name('room.session.data.update');
                Route::get('available_room', 'getRooms')->name('room.available');
            });

            Route::name('booking.')->prefix('booking')->group(function () {

                Route::controller(BookingController::class)->group(function () {
                    Route::get('all-bookings', 'allBookingList')->name('all');
                    Route::get('approved', 'activeBookings')->name('active');
                    Route::get('canceled-bookings', 'canceledBookingList')->name('canceled.list');
                    Route::get('checked-out-booking', 'checkedOutBookingList')->name('checked.out.list');
                    Route::get('todays/booked-room', 'todaysBooked')->name('todays.booked');
                    Route::get('todays/check-in', 'todayCheckInBooking')->name('todays.checkin');
                    Route::get('todays/checkout', 'todayCheckoutBooking')->name('todays.checkout');
                    Route::get('refundable', 'refundableBooking')->name('refundable');
                    Route::get('checkout/delayed', 'delayedCheckout')->name('checkout.delayed');
                    Route::get('details/{id}', 'bookingDetails')->name('details');
                    Route::get('booked-rooms/{id}', 'bookedRooms')->name('booked.rooms');
                    
                    // Grace Period & Late Checkout Routes
                    Route::get('check-grace-period/{id}', 'checkGracePeriod')->name('check.grace.period');
                    Route::post('process-late-checkout/{id}', 'processLateCheckout')->name('process.late.checkout');
                    Route::get('late-checkout-bookings', 'lateCheckoutBookings')->name('late.checkout.list');
                    
                    // Waiver Routes
                    Route::post('waiver/apply/{id}', 'applyWaiver')->name('waiver.apply');
                    Route::get('waiver-applied-bookings', 'waiverAppliedBookings')->name('waiver.applied.list');
                    
                    // Loyalty Routes
                    Route::post('loyalty-note/{id}', 'addLoyaltyNote')->name('loyalty.note');
                });

                Route::controller(ManageBookingController::class)->group(function () {
                    Route::post('key/handover/{id}', 'handoverKey')->name('key.handover');
                    Route::post('booking-merge/{id}', 'mergeBooking')->name('merge');

                    Route::get('bill-payment/{id}', 'paymentView')->name('payment');
                    Route::post('bill-payment/{id}', 'payment')->name('payment');

                    Route::post('add-charge/{id}', 'addExtraCharge')->name('extra.charge.add');
                    Route::post('subtract-charge/{id}', 'subtractExtraCharge')->name('extra.charge.subtract');

                    Route::get('booking-checkout/{id}', 'checkOutPreview')->name('checkout');
                    Route::post('booking-checkout/{id}', 'checkOut')->name('checkout');

                    Route::get('premium-service/details/{id}', 'extraServiceDetail')->name('service.details');
                    Route::get('booking-invoice/{id}', 'generateInvoice')->name('invoice');
                });

                Route::controller(CancelBookingController::class)->group(function () {
                    Route::get('cancel/{id}', 'cancelBooking')->name('cancel');
                    Route::post('cancel-full/{id}', 'cancelFullBooking')->name('cancel.full');
                    Route::post('booked-room/cancel/{id}', 'cancelSingleBookedRoom')->name('booked.room.cancel');
                    Route::post('cancel-booking/{id}', 'cancelBookingByDate')->name('booked.day.cancel');
                });

                Route::controller(BookingController::class)->group(function () {
                    Route::get('extend/{id}', 'extendBooking')->name('extend');
                    Route::post('extend/{id}', 'extendBookingStore')->name('extend.store');
                });
            });
            
            // Printer detection route (outside booking group)
            Route::post('printer/detect', [PrinterController::class, 'detectPrinters'])->name('printer.detect');

            Route::controller(BookingController::class)->prefix('booking')->group(function () {
                Route::get('upcoming/check-in', 'upcomingCheckIn')->name('upcoming.booking.checkin');
                Route::get('upcoming/checkout', 'upcomingCheckout')->name('upcoming.booking.checkout');
                Route::get('pending/check-in', 'pendingCheckIn')->name('pending.booking.checkin');
                Route::get('delayed/checkout', 'delayedCheckouts')->name('delayed.booking.checkout');
            });

            Route::controller(BookingExtraServiceController::class)->prefix('premium-service')->name('extra.service.')->group(function () {
                Route::get('all', 'list')->name('list');
                Route::get('add-new', 'addNew')->name('add');
                Route::post('add', 'addService')->name('save');
                Route::post('delete/{id}', 'delete')->name('delete');
            });

            Route::controller(ManageBookingRequestController::class)->prefix('booking')->name('request.booking.')->group(function () {
                Route::get('requests', 'index')->name('all');
                Route::get('request/detail/{id}', 'approve')->name('approve');
                Route::post('request/cancel/{id}', 'cancel')->name('cancel');
                Route::post('assign-room', 'assignRoom')->name('assign.room');
            });

            // Operations

            Route::controller(\App\Http\Controllers\Owner\CleaningWorkflowController::class)->prefix('cleaning')->name('cleaning.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
            });

            Route::controller(\App\Http\Controllers\Owner\MaintenanceController::class)->prefix('maintenance')->name('maintenance.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::post('{id}/status', 'updateStatus')->name('status');
            });

            // Guest Management
            Route::controller(GuestManagementController::class)->prefix('guests')->name('guests.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('in-house', 'inHouseGuests')->name('in_house');
                Route::get('show/{id}', 'show')->name('show');
                Route::post('toggle/{id}', 'toggleStatus')->name('toggle');
                Route::get('export', 'export')->name('export');
            });

            // Analytics & Integrations
            Route::controller(\App\Http\Controllers\Owner\GuestAnalyticsController::class)->prefix('analytics')->name('analytics.')->group(function () {
                Route::get('/', 'dashboard')->name('dashboard');
                Route::get('guests', 'index')->name('guests');
            });

            // Website Builder (Multi-Module)
            Route::controller(\App\Http\Controllers\Owner\WebsiteBuilderController::class)->prefix('website')->name('website.')->group(function () {
                Route::get('/', 'index')->name('dashboard');
                Route::get('setup', 'setupForm')->name('setup');
                Route::post('setup', 'storeSetup')->name('setup.store');
                Route::get('settings', 'settings')->name('settings');
                Route::post('settings', 'updateSettings')->name('settings.update');
                // CMS screens (wireframe S15/S16/S22/S23/S24/S26)
                Route::get('header', 'headerForm')->name('header');
                Route::post('header', 'updateHeader')->name('header.update');
                Route::get('footer', 'footerForm')->name('footer');
                Route::post('footer', 'updateFooter')->name('footer.update');
                Route::get('model-toggles', 'modelToggles')->name('model-toggles');
                Route::post('model-toggles', 'updateModelToggles')->name('model-toggles.update');
                Route::get('booking-settings', 'bookingSettings')->name('booking-settings');
                Route::post('booking-settings', 'updateBookingSettings')->name('booking-settings.update');
                Route::get('media', 'mediaLibrary')->name('media');
                Route::post('media', 'uploadMedia')->name('media.upload');
                Route::post('media/use-hero', 'useMediaAsHero')->name('media.use-hero');
                Route::get('profile', 'profileForm')->name('profile');
                Route::post('profile', 'updateProfile')->name('profile.update');
                Route::get('sections', 'sections')->name('sections');
                Route::post('sections/{id}', 'updateSection')->name('sections.update');
                Route::get('menus', 'menus')->name('menus');
                Route::post('menus', 'storeMenu')->name('menus.store');
                Route::get('subscribers', 'subscribers')->name('subscribers');
                Route::get('offers', 'offers')->name('offers');
                Route::get('experiences', 'experiences')->name('experiences');
                Route::get('stories', 'stories')->name('stories');
                Route::get('outlets', 'outlets')->name('outlets');

                // Module Management
                Route::post('modules/{moduleId}', 'moduleUpdate')->name('modules.update');
                Route::post('modules/{moduleId}/outlets', 'moduleOutletSync')->name('modules.outlets');
                Route::post('modules/reorder', 'moduleReorder')->name('modules.reorder');

                // Pages
                Route::prefix('pages')->name('pages.')->group(function () {
                    Route::get('/', 'pagesIndex')->name('index');
                    Route::get('create', 'createPageForm')->name('create');
                    Route::post('store', 'storePage')->name('store');
                    Route::get('edit/{id}', 'editPageForm')->name('edit');
                    Route::post('update/{id}', 'updatePage')->name('update');
                    Route::post('publish/{id}', 'publishPage')->name('publish');
                    Route::post('delete/{id}', 'deletePage')->name('delete');
                });

                // Features
                Route::get('features', 'featuresIndex')->name('features.index');
                Route::post('features', 'storeFeature')->name('features.store');
                Route::post('features/{id}', 'updateFeature')->name('features.update');
                Route::post('features/delete/{id}', 'deleteFeature')->name('features.delete');

                // Testimonials
                Route::get('testimonials', 'testimonialsIndex')->name('testimonials.index');
                Route::post('testimonials', 'storeTestimonial')->name('testimonials.store');
                Route::post('testimonials/update/{id}', 'updateTestimonial')->name('testimonials.update');
                Route::post('testimonials/{id}/approve', 'approveTestimonial')->name('testimonials.approve');
                Route::post('testimonials/delete/{id}', 'deleteTestimonial')->name('testimonials.delete');

                // Sliders
                Route::get('sliders', 'slidersIndex')->name('sliders.index');
                Route::post('sliders', 'storeSlider')->name('sliders.store');
                Route::post('sliders/{id}', 'updateSlider')->name('sliders.update');
                Route::post('sliders/delete/{id}', 'deleteSlider')->name('sliders.delete');
                Route::post('sliders/{id}/image', 'storeSliderImage')->name('sliders.image.store');
                Route::post('sliders/image/delete/{id}', 'deleteSliderImage')->name('sliders.image.delete');

                // FAQs
                Route::get('faqs', 'faqIndex')->name('faqs.index');
                Route::post('faqs', 'storeFaq')->name('faqs.store');
                Route::post('faqs/{id}', 'updateFaq')->name('faqs.update');
                Route::post('faqs/delete/{id}', 'deleteFaq')->name('faqs.delete');

                // Brands
                Route::get('brands', 'brandsIndex')->name('brands.index');
                Route::post('brands', 'storeBrand')->name('brands.store');
                Route::post('brands/{id}', 'updateBrand')->name('brands.update');
                Route::post('brands/delete/{id}', 'deleteBrand')->name('brands.delete');
            });

            Route::controller(\App\Http\Controllers\Owner\MapsController::class)->prefix('maps')->name('maps.')->group(function () {
                Route::get('/', 'index')->name('index');
            });

            Route::controller(\App\Http\Controllers\Owner\WeatherController::class)->prefix('weather')->name('weather.')->group(function () {
                Route::get('/', 'index')->name('index');
            });

            Route::controller(\App\Http\Controllers\Owner\SocialController::class)->prefix('social')->name('social.')->group(function () {
                Route::get('reviews', 'reviews')->name('reviews');
            });

            Route::controller(\App\Http\Controllers\Owner\FinancialReportController::class)->prefix('financial')->name('financial.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/export-pdf', 'exportPdf')->name('export.pdf');
            });

            Route::get('hotels', [\App\Http\Controllers\Owner\HotelController::class, 'index'])->name('hotels.index');
            Route::get('hotels/create', [\App\Http\Controllers\Owner\HotelController::class, 'create'])->name('hotels.create');
            Route::post('hotels', [\App\Http\Controllers\Owner\HotelController::class, 'store'])->name('hotels.store');
            Route::get('hotels/{id}/edit', [\App\Http\Controllers\Owner\HotelController::class, 'edit'])->name('hotels.edit');
            Route::put('hotels/{id}', [\App\Http\Controllers\Owner\HotelController::class, 'update'])->name('hotels.update');
            Route::delete('hotels/{id}', [\App\Http\Controllers\Owner\HotelController::class, 'destroy'])->name('hotels.destroy');
            Route::post('hotels/{id}/toggle-active', [\App\Http\Controllers\Owner\HotelController::class, 'toggleActive'])->name('hotels.toggle.active');
            Route::post('hotels/{id}/set-default', [\App\Http\Controllers\Owner\HotelController::class, 'setDefault'])->name('hotels.set.default');

            Route::controller(\App\Http\Controllers\Owner\HousekeepingController::class)->prefix('housekeeping')->name('housekeeping.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('store', 'store')->name('store');
                Route::post('status/{id}', 'updateStatus')->name('status');
                // Products
                Route::get('products', 'productIndex')->name('product.index');
                Route::post('products/store', 'productStore')->name('product.store');
                Route::post('products/update/{id}', 'productUpdate')->name('product.update');
                Route::post('products/delete/{id}', 'productDelete')->name('product.delete');

                // Checklist
                Route::get('checklist', 'checklistIndex')->name('checklist.index');
                Route::post('checklist/store', 'checklistStore')->name('checklist.store');
                Route::post('checklist/update/{id}', 'checklistUpdate')->name('checklist.update');
                Route::post('checklist/delete/{id}', 'checklistDelete')->name('checklist.delete');

                // Laundry
                Route::get('laundry', 'laundryIndex')->name('laundry.index');
                Route::post('laundry/store', 'laundryStore')->name('laundry.store');
                Route::post('laundry/update/{id}', 'laundryUpdate')->name('laundry.update');
                Route::post('laundry/delete/{id}', 'laundryDelete')->name('laundry.delete');

                // QR Code
                Route::get('qr-codes', 'qrCodeIndex')->name('qr.index');
                Route::post('qr-scan', 'qrCodeScan')->name('qr.scan');
                Route::get('qr-scan/{id}', 'qrCodeScanAction')->name('qr.scan.action');
            });

            // WhatsApp
            Route::controller(\App\Http\Controllers\Owner\WhatsAppController::class)->prefix('whatsapp')->name('whatsapp.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'update')->name('update');
            });

            // HRM
            Route::prefix('hrm')->name('hrm.')->group(function () {
                // General HRM (Departments, Positions, Jobs)
                Route::controller(\App\Http\Controllers\Owner\HrmController::class)->group(function () {
                    // Departments
                    Route::get('departments', 'departmentIndex')->name('departments.index');
                    Route::post('departments/store', 'departmentStore')->name('departments.store');
                    Route::post('departments/update/{id}', 'departmentUpdate')->name('departments.update');
                    Route::post('departments/delete/{id}', 'departmentDelete')->name('departments.delete');

                    // Positions
                    Route::get('positions', 'positionIndex')->name('positions.index');
                    Route::post('positions/store', 'positionStore')->name('positions.store');
                    Route::post('positions/update/{id}', 'positionUpdate')->name('positions.update');
                    Route::post('positions/delete/{id}', 'positionDelete')->name('positions.delete');


                });

                // Attendance
                Route::controller(\App\Http\Controllers\Owner\HrmAttendanceController::class)->prefix('attendance')->name('attendance.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('store', 'store')->name('store');
                    Route::post('update/{id}', 'update')->name('update');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                // Payroll
                Route::controller(\App\Http\Controllers\Owner\HrmPayrollController::class)->prefix('payroll')->name('payroll.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('store', 'store')->name('store');
                    Route::post('update/{id}', 'update')->name('update');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                // Leave Management
                Route::controller(\App\Http\Controllers\Owner\HrmLeaveController::class)->prefix('leave')->name('leave.')->group(function () {
                    // Types
                    Route::get('types', 'typeIndex')->name('types.index');
                    Route::post('types/store', 'typeStore')->name('types.store');
                    Route::post('types/update/{id}', 'typeUpdate')->name('types.update');
                    Route::post('types/delete/{id}', 'typeDelete')->name('types.delete');
                    
                    // Requests
                    Route::get('/', 'index')->name('index');
                    Route::post('store', 'store')->name('store');
                    Route::post('update/{id}', 'update')->name('update');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                // Holiday Management
                Route::controller(\App\Http\Controllers\Owner\HrmHolidayController::class)->prefix('holiday')->name('holiday.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('store', 'store')->name('store');
                    Route::post('update/{id}', 'update')->name('update');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });

                // Duty Roster
                Route::controller(\App\Http\Controllers\Owner\DutyRosterController::class)->prefix('roster')->name('roster.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::post('store', 'store')->name('store');
                    Route::post('update/{id}', 'update')->name('update');
                    Route::post('delete/{id}', 'delete')->name('delete');
                });
            });

            // Car Parking
            Route::controller(\App\Http\Controllers\Owner\CarParkingController::class)->prefix('parking')->name('parking.')->group(function () {
                // Zones
                Route::get('zones', 'zoneIndex')->name('zones.index');
                Route::post('zones/store', 'zoneStore')->name('zones.store');
                Route::post('zones/update/{id}', 'zoneUpdate')->name('zones.update');
                Route::post('zones/delete/{id}', 'zoneDelete')->name('zones.delete');

                // Slots
                Route::get('slots', 'slotIndex')->name('slots.index');
                Route::post('slots/store', 'slotStore')->name('slots.store');
                Route::post('slots/update/{id}', 'slotUpdate')->name('slots.update');
                Route::post('slots/delete/{id}', 'slotDelete')->name('slots.delete');

                // Vehicles
                Route::get('vehicles', 'vehicleIndex')->name('vehicles.index');
                Route::post('vehicles/entry', 'vehicleEntry')->name('vehicles.entry');
                Route::post('vehicles/exit/{id}', 'vehicleExit')->name('vehicles.exit');
                Route::get('history', 'history')->name('history');
            });

            // ===== RESORT MODULE =====

            // Resort Settings
            Route::controller(\App\Http\Controllers\Owner\ResortSettingController::class)->prefix('resort/settings')->name('resort.settings.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'update')->name('update');
            });

            // Resort Booking Lifecycle
            Route::controller(\App\Http\Controllers\Owner\ResortBookingController::class)->prefix('resort/booking')->name('resort.booking.')->group(function () {
                Route::get('', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('store', 'store')->name('store');
                Route::get('detail/{id}', 'detail')->name('detail');
                Route::post('confirm/{id}', 'confirm')->name('confirm');
                Route::post('arrive/{id}', 'arrive')->name('arrive');
                Route::post('complete/{id}', 'complete')->name('complete');
                Route::post('cancel/{id}', 'cancel')->name('cancel');
                Route::post('payment/{id}', 'recordPayment')->name('payment');
                Route::post('razorpay/{id}', 'initiateRazorpay')->name('razorpay');
                Route::post('razorpay/verify', 'verifyRazorpay')->name('razorpay.verify');
                Route::get('invoice/{id}', 'invoice')->name('invoice');
            });

            // Resort Manage Bookings (pre-filtered views)
            Route::controller(\App\Http\Controllers\Owner\ResortManageController::class)->prefix('resort/manage')->name('resort.manage.')->group(function () {
                Route::get('active', 'active')->name('active');
                Route::get('pending', 'pending')->name('pending');
                Route::get('today', 'today')->name('today');
                Route::get('upcoming', 'upcoming')->name('upcoming');
                Route::get('completed', 'completed')->name('completed');
                Route::get('cancelled', 'cancelled')->name('cancelled');
            });

            // Resort Packages
            Route::controller(\App\Http\Controllers\Owner\ResortPackageController::class)->prefix('resort/package')->name('resort.package.')->group(function () {
                Route::get('', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('store', 'store')->name('store');
                Route::get('edit/{id}', 'edit')->name('edit');
                Route::post('update/{id}', 'update')->name('update');
                Route::post('status/{id}', 'status')->name('status');
            });

            // Resort Activities
            Route::controller(\App\Http\Controllers\Owner\ResortActivityController::class)->prefix('resort/activity')->name('resort.activity.')->group(function () {
                Route::get('', 'index')->name('index');
                Route::post('store/{id?}', 'store')->name('store');
                Route::post('status/{id}', 'status')->name('status');
            });

            // Resort Reports
            Route::controller(\App\Http\Controllers\Owner\ResortReportController::class)->prefix('resort/report')->name('resort.report.')->group(function () {
                Route::get('bookings', 'bookings')->name('bookings');
                Route::get('revenue', 'revenue')->name('revenue');
            });

            // Report
            Route::controller(ReportController::class)->prefix('report')->name('report.')->group(function () {
                Route::get('transaction', 'transaction')->name('transaction');
                Route::get('email/detail/{id}', 'emailDetails')->name('email.details');
                Route::get('payments/received/history', 'paymentsReceived')->name('payments.received');
                Route::get('payment/returned/history', 'paymentReturned')->name('payments.returned');
                Route::get('bookings', 'bookings')->name('bookings');
                Route::get('booking-actions', 'bookingSituationHistory')->name('action.history');
                Route::get('late-checkouts', 'lateCheckouts')->name('late.checkouts');
                Route::get('waived-amounts', 'waivedAmounts')->name('waived.amounts');
                Route::get('loyalty-tracking', 'loyaltyTracking')->name('loyalty.tracking');
                Route::get('aggregated/overview', 'aggregatedOverview')->name('aggregated.overview');
                Route::get('aggregated/hotel-comparison', 'hotelComparison')->name('aggregated.hotels');
                Route::get('aggregated/vendor-summary', 'vendorSummary')->name('aggregated.vendor');
            });

            // Custom Report Builder
            Route::controller(CustomReportController::class)->prefix('custom-report')->name('custom.report.')->group(function () {
                Route::get('builder', 'index')->name('builder');
                Route::post('preview', 'preview')->name('preview');
                Route::post('generate', 'generate')->name('generate');
                Route::post('save-template', 'saveTemplate')->name('save.template');
                Route::get('templates', 'templates')->name('templates');
                Route::get('template/{id}', 'showTemplate')->name('template.show');
                Route::post('template/{id}/update', 'updateTemplate')->name('template.update');
                Route::delete('template/{id}', 'deleteTemplate')->name('template.delete');
                Route::post('template/{id}/duplicate', 'duplicateTemplate')->name('template.duplicate');
                Route::get('saved-reports', 'savedReports')->name('saved.reports');
                Route::get('saved-report/{id}', 'showSavedReport')->name('saved.report.show');
                Route::delete('saved-report/{id}', 'deleteSavedReport')->name('saved.report.delete');
                Route::get('saved-report/{id}/download/{format?}', 'downloadReport')->name('saved.report.download');
                Route::get('modules', 'getModules')->name('modules');
                Route::get('columns/{module}', 'getColumns')->name('columns');
                Route::get('filters/{module}', 'getFilters')->name('filters');
                Route::get('aggregations/{module}', 'getAggregations')->name('aggregations');
            });

            // Custom Report Aliases for Reports View & Builder View Compatibility
            Route::controller(CustomReportController::class)->prefix('reports/custom')->name('reports.custom.')->group(function () {
                Route::post('generate', 'generate')->name('generate');
                Route::get('saved', 'savedReports')->name('saved');
                Route::get('view/{id}', 'showSavedReport')->name('view');
                Route::get('download/{id}', 'downloadReport')->name('download');
                Route::get('template/load/{id}', 'showTemplate')->name('template.load');
                Route::post('template/save', 'saveTemplate')->name('template.save');
                Route::get('columns/{module?}', 'getColumns')->name('columns');
                Route::post('preview', 'preview')->name('preview');
            });

            Route::controller(CustomReportController::class)->prefix('custom-reports-alias')->name('custom_reports.')->group(function () {
                Route::get('generate/{id}', 'showSavedReport')->name('generate');
                Route::get('edit/{id}', 'showTemplate')->name('edit');
                Route::post('store', 'saveTemplate')->name('store');
                Route::post('quick-generate', 'generate')->name('quick_generate');
                Route::post('update/{id}', 'updateTemplate')->name('update');
            });

            // Bar Reports
            Route::controller(\App\Http\Controllers\Owner\BarReportController::class)->prefix('bar/report')->name('bar.report.')->group(function () {
                Route::get('daily-sales', 'dailySales')->name('daily');
                Route::get('top-items', 'topItems')->name('top');
                Route::get('inventory-consumption', 'inventoryConsumption')->name('inventory');
            });

            // Banquet Reports
            Route::controller(\App\Http\Controllers\Owner\BanquetReportController::class)->prefix('banquet/report')->name('banquet.report.')->group(function () {
                Route::get('bookings', 'bookings')->name('bookings');
                Route::get('revenue', 'revenue')->name('revenue');
            });

            // GST Reports
            Route::controller(\App\Http\Controllers\Owner\GstReportController::class)->prefix('gst/report')->name('gst.report.')->group(function () {
                Route::get('gstr1', 'gstr1')->name('gstr1');
                Route::get('gstr3b', 'gstr3b')->name('gstr3b');
                Route::get('gstr9', 'gstr9')->name('gstr9');
                Route::get('cmp08', 'cmp08')->name('cmp08');
                Route::get('gstr4', 'gstr4')->name('gstr4');
            });

            Route::controller('PermissionController')->prefix('permissions')->name('permissions.')->group(function () {
                Route::get('', 'index')->name('index');
                Route::post('update-permissions', 'updatePermissions')->name('update');
            });

            // Withdraw
            Route::controller('WithdrawController')->prefix('withdraw')->name('withdraw')->group(function () {
                Route::get('/', 'withdrawMoney');
                Route::post('/', 'withdrawStore')->name('.money');
                Route::get('preview', 'withdrawPreview')->name('.preview');
                Route::post('preview', 'withdrawSubmit')->name('.submit');
                Route::get('history', 'withdrawLog')->name('.history');
            });

            // KYC Management
            Route::controller('KycController')->prefix('kyc')->name('kyc.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('show/{guest}', 'show')->name('show');
                Route::get('download/{guest}/{type}', 'download')->name('download');
                Route::get('export', 'export')->name('export');
                // Group 10 (K5): the verify/reject actions that never
                // existed — without them every guest stayed 'pending'.
                Route::post('verify/{guest}', 'verify')->name('verify');
                Route::post('reject/{guest}', 'reject')->name('reject');
            });

            // Changelog
            Route::controller('ChangelogController')->prefix('changelog')->name('changelog.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('show/{version}', 'show')->name('show');
                Route::post('mark-viewed', 'markAsViewed')->name('mark-viewed');
                Route::get('unviewed', 'getUnviewed')->name('unviewed');
                Route::get('latest', 'getLatest')->name('latest');
            });

            // Business Settings
            Route::controller(\App\Http\Controllers\Owner\BusinessSettingController::class)->prefix('business-settings')->name('business.settings.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/update', 'update')->name('update');
            });

        });

        // Business Outlets
        Route::controller(\App\Http\Controllers\Owner\OutletController::class)->prefix('outlets')->name('outlets.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{id}', 'edit')->name('edit');
            Route::post('/update/{id}', 'update')->name('update');
            Route::post('/delete/{id}', 'delete')->name('delete');
            Route::get('/settings/{id}', 'settings')->name('settings');
            Route::get('/switch/{id}', 'switchOutlet')->name('switch');
        });

        // Loyalty Program (Phase B2 — rewards CRUD + redemption inbox)
        Route::controller(\App\Http\Controllers\Owner\LoyaltyController::class)->prefix('loyalty')->name('loyalty.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/rewards/store', 'store')->name('store');
            Route::post('/rewards/{id}/update', 'update')->name('update');
            Route::post('/rewards/{id}/delete', 'delete')->name('delete');
            Route::post('/rewards/{id}/toggle', 'toggle')->name('toggle');

            Route::get('/redemptions', 'redemptions')->name('redemptions');
            Route::post('/redemptions/{id}/fulfill', 'fulfillRedemption')->name('redemptions.fulfill');
            Route::post('/redemptions/{id}/cancel', 'cancelRedemption')->name('redemptions.cancel');
        });

        // Webhooks
        Route::controller(WebhookController::class)->prefix('webhooks')->name('webhooks.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/edit/{webhook}', 'edit')->name('edit');
            Route::post('/update/{webhook}', 'update')->name('update');
            Route::post('/delete/{webhook}', 'destroy')->name('destroy');
            Route::post('/toggle/{webhook}', 'toggle')->name('toggle');
            Route::get('/test/{webhook}', 'test')->name('test');
            Route::post('/test/{webhook}', 'testSend')->name('test.send');
            Route::get('/deliveries/{webhook}', 'deliveries')->name('deliveries');
            Route::get('/delivery/{delivery}', 'deliveryDetails')->name('delivery.details');
            Route::post('/retry/{delivery}', 'retryDelivery')->name('delivery.retry');
            Route::get('/statistics/{webhook}', 'statistics')->name('statistics');
            Route::post('/regenerate-secret/{webhook}', 'regenerateSecret')->name('regenerate.secret');
            Route::get('/events', 'events')->name('events');
            Route::get('/logs', 'logs')->name('logs');
        });

        //Mobile App Features
        Route::controller(MobileAppController::class)->prefix('mobile-app')->name('mobile-app.')->group(function () {
            // Digital Key Management
            Route::get('/digital-keys', 'getDigitalKeys')->name('digital-keys.index');
            Route::get('/digital-keys/{key}', 'getDigitalKey')->name('digital-keys.show');
            Route::post('/digital-keys/generate', 'generateDigitalKey')->name('digital-keys.generate');
            Route::post('/digital-keys/validate', 'validateDigitalKey')->name('digital-keys.validate');
            Route::post('/digital-keys/revoke/{key}', 'revokeDigitalKey')->name('digital-keys.revoke');
            Route::get('/digital-keys/statistics', 'getDigitalKeyStatistics')->name('digital-keys.statistics');
            Route::get('/digital-keys/access-logs', 'getAccessLogs')->name('digital-keys.access-logs');

            // In-App Chat
            Route::get('/chat/conversations', 'getConversations')->name('chat.conversations');
            Route::get('/chat/messages/{conversationId}', 'getChatMessages')->name('chat.messages');
            Route::post('/chat/send', 'sendChatMessage')->name('chat.send');
            Route::post('/chat/mark-read/{message}', 'markMessageAsRead')->name('chat.mark-read');
            Route::post('/chat/mark-delivered/{message}', 'markMessageAsDelivered')->name('chat.mark-delivered');
            Route::get('/chat/unread-count', 'getUnreadMessageCount')->name('chat.unread-count');
            Route::get('/chat/statistics', 'getChatStatistics')->name('chat.statistics');

            // Mobile Check-in/Check-out
            Route::post('/mobile-checkin', 'recordMobileCheckin')->name('mobile-checkin.record');
            Route::post('/mobile-checkout', 'recordMobileCheckout')->name('mobile-checkout.record');
            Route::get('/mobile-checkin-checkout/logs', 'getMobileCheckinCheckoutLogs')->name('mobile-checkin-checkout.logs');
            Route::get('/mobile-checkin-checkout/statistics', 'getMobileCheckinCheckoutStatistics')->name('mobile-checkin-checkout.statistics');

            // AR Room Preview
            Route::get('/ar-room-preview/{room}', 'getARRoomPreview')->name('ar-room-preview.show');
            Route::get('/ar-room-preview/list', 'getARRoomPreviews')->name('ar-room-preview.list');

            // Mobile App Statistics
            Route::get('/statistics/overview', 'getMobileAppStatistics')->name('statistics.overview');
            Route::get('/statistics/usage', 'getMobileAppUsageStatistics')->name('statistics.usage');
            Route::get('/statistics/feature-usage', 'getFeatureUsageStatistics')->name('statistics.feature-usage');
        });

        //Currency Management
        Route::controller(CurrencyController::class)->prefix('currency')->name('currency.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/configuration', 'updateConfiguration')->name('configuration.update');
            Route::post('/rate/update', 'updateRate')->name('rate.update');
            Route::post('/convert', 'convert')->name('convert');
            Route::post('/bulk-convert', 'bulkConvert')->name('bulk-convert');
            Route::get('/update-rates', 'updateRatesFromProvider')->name('update-rates');
            Route::get('/history', 'conversionHistory')->name('history');
            Route::get('/statistics', 'statistics')->name('statistics');
            Route::get('/currencies', 'getCurrencies')->name('currencies.list');
            Route::get('/rates', 'getRates')->name('rates.list');
        });

        //AI Recommendation System
        Route::controller(RecommendationController::class)->prefix('recommendations')->name('recommendations.')->group(function () {
            Route::get('/models', 'index')->name('models.index');
            Route::post('/models', 'store')->name('models.store');
            Route::put('/models/{id}', 'update')->name('models.update');
            Route::delete('/models/{id}', 'destroy')->name('models.destroy');
            Route::post('/models/{id}/train', 'trainModel')->name('models.train');
            
            Route::get('/user/{userId?}', 'getRecommendations')->name('user.recommendations');
            Route::post('/feedback', 'recordFeedback')->name('feedback.record');
            
            Route::get('/opportunities', 'getUpsellingOpportunities')->name('opportunities.index');
            Route::post('/opportunities/generate', 'generateOpportunities')->name('opportunities.generate');
            Route::put('/opportunities/{id}/status', 'updateOpportunityStatus')->name('opportunities.status.update');
            
            Route::get('/statistics', 'statistics')->name('statistics');
            Route::get('/feedback-statistics', 'feedbackStatistics')->name('feedback.statistics');
            Route::get('/training-data-statistics', 'trainingDataStatistics')->name('training.data.statistics');
        });

        //Staff Performance Management
        Route::controller(StaffPerformanceController::class)->prefix('staff-performance')->name('staff-performance.')->group(function () {
            // Dashboard and main views
            Route::get('/', 'index')->name('index');
            Route::get('/trends', 'performanceTrends')->name('trends');
            
            // Staff-specific reports
            Route::get('/staff/{staffId}/report', 'staffReport')->name('staff.report');
            
            // Department performance
            Route::get('/department', 'departmentPerformance')->name('department.index');
            Route::get('/department/{departmentId}', 'departmentPerformance')->name('department.show');
            
            // Report generation and download
            Route::post('/download-report', 'downloadReport')->name('download.report');
            
            // API endpoints for data
            Route::get('/api/performance', 'apiStaffPerformance')->name('api.performance');
            Route::get('/api/trends', 'apiPerformanceTrends')->name('api.trends');
        });

        //Support ticket
        Route::controller(TicketController::class)->prefix('ticket')->name('ticket.')->group(function () {
            Route::get('/', 'supportTicket')->name('index');
            Route::get('/new', 'openSupportTicket')->name('open');
            Route::post('/create', 'storeSupportTicket')->name('store');
            Route::get('/view/{ticket}', 'viewTicket')->name('view');
            Route::post('/reply/{ticket}', 'replyTicket')->name('reply');
            Route::post('/close/{ticket}', 'closeTicket')->name('close');
            Route::get('/download/{ticket}', 'ticketDownload')->name('download');
        });

        //payment
        Route::controller('\App\Http\Controllers\Gateway\PaymentController')->prefix('payment')->name('deposit.')->group(function () {
            Route::any('/', 'deposit')->name('index');
            Route::post('insert', 'depositInsert')->name('insert');
            Route::get('confirm', 'depositConfirm')->name('confirm');
            Route::get('manual', 'manualDepositConfirm')->name('manual.confirm');
            Route::post('manual', 'manualDepositUpdate')->name('manual.update');
        });

        //razorpay payment
        Route::controller('\App\Http\Controllers\Owner\RazorpayController')->prefix('payment/razorpay')->name('deposit.razorpay.')->group(function () {
            Route::get('confirm/{trx}', 'confirm')->name('confirm');
            Route::post('callback', 'callback')->name('callback');
            Route::post('create-order', 'createOrder')->name('create-order');
        });
        
        Route::controller(\App\Http\Controllers\Owner\OwnerFeatureController::class)->prefix('features')->name('features.')->group(function () {
            Route::post('checkout', 'checkout')->name('checkout');
            Route::get('razorpay/confirm/{trx}', 'razorpayConfirm')->name('razorpay.confirm');
            Route::post('razorpay/verify', 'verify')->name('razorpay.verify');
            Route::get('success', 'success')->name('success');
            // Banquet Quick Booking
            Route::post('banquet/quick-book', [\App\Http\Controllers\Owner\BanquetController::class, 'quickBook'])->name('banquet.quick.book');

            // Event & Banquet Module
            Route::prefix('events')->name('events.')->group(function () {
                Route::controller(\App\Http\Controllers\Owner\EventVenueController::class)->prefix('venues')->name('venues.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/store', 'store')->name('store');
                    Route::get('/edit/{id}', 'edit')->name('edit');
                    Route::post('/update/{id}', 'update')->name('update');
                });

                Route::controller(\App\Http\Controllers\Owner\EventPackageController::class)->prefix('packages')->name('packages.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/store', 'store')->name('store');
                    Route::get('/edit/{id}', 'edit')->name('edit');
                    Route::post('/update/{id}', 'update')->name('update');
                });

                Route::controller(\App\Http\Controllers\Owner\EventBookingController::class)->prefix('bookings')->name('bookings.')->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/store', 'store')->name('store');
                    Route::get('/beo/{id}', 'beo')->name('beo');
                    Route::post('/payment/{id}', 'recordPayment')->name('payment');
                });
            });

        });

        // Thermal Printing Routes
        Route::get('print/bot/{id}', [\App\Http\Controllers\Owner\ThermalPrinterController::class, 'printBarBill'])->name('print.bot');
        Route::get('print/kot/{id}', [\App\Http\Controllers\Owner\ThermalPrinterController::class, 'printRestaurantBill'])->name('print.kot');

        // Bar Module
        Route::prefix('bar')->name('bar.')->group(function () {
            Route::controller(\App\Http\Controllers\Owner\Bar\BarTableController::class)->prefix('tables')->name('tables.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::post('/update/{id}', 'update')->name('update');
                Route::post('/status/{id}', 'status')->name('status');
            });

            Route::controller(\App\Http\Controllers\Owner\Bar\BarCategoryController::class)->prefix('categories')->name('categories.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::post('/update/{id}', 'update')->name('update');
                Route::post('/status/{id}', 'status')->name('status');
            });

            Route::controller(\App\Http\Controllers\Owner\Bar\BarVariantController::class)->prefix('variants')->name('variants.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::post('/update/{id}', 'update')->name('update');
                Route::post('/status/{id}', 'status')->name('status');
            });

            Route::controller(\App\Http\Controllers\Owner\Bar\BarItemController::class)->prefix('items')->name('items.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::post('/update/{id}', 'update')->name('update');
                Route::get('/stock-logs', 'stockLogs')->name('stock.logs');
                Route::post('/add-stock/{id}', 'addStock')->name('add.stock');
                Route::post('/seed', 'seedDefaultMenu')->name('seed');
            });

            Route::controller(\App\Http\Controllers\Owner\Bar\BarOrderController::class)->prefix('orders')->name('orders.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/status/{id}', 'status')->name('status');
            });

            Route::controller(\App\Http\Controllers\Owner\Bar\BarOrderController::class)->prefix('pos')->name('pos.')->group(function () {
                Route::get('/', 'pos')->name('index');
                Route::post('/order', 'placeOrder')->name('order');
            });
            
            Route::controller(\App\Http\Controllers\Owner\PassController::class)->prefix('passes')->name('passes.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::post('/redeem', 'redeem')->name('redeem');
                Route::post('/extend/{id}', 'extend')->name('extend');
            });

            Route::controller(\App\Http\Controllers\Owner\CouponController::class)->prefix('coupons')->name('coupons.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/store', 'store')->name('store');
                Route::post('/toggle/{id}', 'toggleActive')->name('toggle');
            });
        });

    });

    // In-Room Guest Service Requests — inside the `owner` middleware
    // group, so unauthenticated callers redirect to owner login instead
    // of rendering the owner layout with a null owner (500 on topnav).
    Route::controller('GuestRequestController')->prefix('guest-requests')->name('guest_requests.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::get('/live-api', 'liveApi')->name('live_api');
        Route::post('/{id}/status', 'updateStatus')->name('status');
    });

});

