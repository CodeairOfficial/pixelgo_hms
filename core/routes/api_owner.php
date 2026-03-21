<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Owner API Routes
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group.
|
*/

Route::controller('App\Http\Controllers\Api\Owner\Auth\LoginController')->group(function () {
    Route::post('login', 'login');
});

Route::controller('App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController')->group(function () {
    Route::post('password/email', 'sendResetCodeEmail');
    Route::post('password/verify-code', 'verifyCode');
    Route::post('password/reset', 'resetPassword');
});

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('dashboard', 'App\Http\Controllers\Api\Owner\DashboardController@dashboard');
    Route::get('user-info', 'App\Http\Controllers\Api\Owner\Auth\LoginController@userInfo');
    Route::post('update-profile', 'App\Http\Controllers\Api\Owner\Auth\LoginController@updateProfile');
    Route::post('change-password', 'App\Http\Controllers\Api\Owner\Auth\LoginController@changePassword');
    
    // Bookings
    Route::controller('App\Http\Controllers\Api\Owner\BookingController')->prefix('bookings')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('search-rooms', 'searchRooms');
        Route::get('active', 'active');
        Route::get('{id}', 'bookingDetails');
    });

    // Event & Banquet Mobile APIs
        Route::prefix('events')->group(function () {
            Route::get('dashboard', [\App\Http\Controllers\Api\Owner\Events\EventBookingController::class, 'dashboard']);
            Route::get('bookings', [\App\Http\Controllers\Api\Owner\Events\EventBookingController::class, 'getBookings']);
            Route::post('bookings', [\App\Http\Controllers\Api\Owner\Events\EventBookingController::class, 'store']);
            Route::post('bookings/{id}/add-item', [\App\Http\Controllers\Api\Owner\Events\EventBookingController::class, 'addItem']);
        });

        // Bar Mobile APIs
        Route::prefix('bar')->group(function () {
            Route::get('items', [\App\Http\Controllers\Api\Owner\Bar\BarItemController::class, 'index']);
            Route::post('items', [\App\Http\Controllers\Api\Owner\Bar\BarItemController::class, 'store']);
            Route::get('orders', [\App\Http\Controllers\Api\Owner\Bar\BarOrderController::class, 'index']);
            Route::post('orders', [\App\Http\Controllers\Api\Owner\Bar\BarOrderController::class, 'store']);
        });

        // Onboarding & Documents APIs
        Route::prefix('onboarding')->group(function () {
            Route::post('business-modes', [\App\Http\Controllers\Api\Owner\OnboardingController::class, 'setBusinessModes']);
            Route::post('complete', [\App\Http\Controllers\Api\Owner\OnboardingController::class, 'completeOnboarding']);
        });
        
        Route::prefix('documents')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Owner\DocumentController::class, 'index']);
            Route::post('upload', [\App\Http\Controllers\Api\Owner\DocumentController::class, 'upload']);
        });

    // Rooms
    Route::controller('App\Http\Controllers\Api\Owner\RoomController')->prefix('rooms')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('{id}', 'show');
        Route::put('{id}', 'update');
        Route::delete('{id}', 'destroy');
    });

    // Room Types
    Route::controller('App\Http\Controllers\Api\Owner\RoomTypeController')->prefix('room-types')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('{id}', 'show');
        Route::put('{id}', 'update');
        Route::delete('{id}', 'destroy');
    });

    // Amenities & Facilities
    Route::get('amenities', 'App\Http\Controllers\Api\Owner\AmenityController@index');
    Route::get('facilities', 'App\Http\Controllers\Api\Owner\FacilityController@index');

    // Staff Management
    Route::controller('App\Http\Controllers\Api\Owner\StaffController')->prefix('staff')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::post('{id}/toggle-status', 'toggleStatus');
    });

    // Roles & Permissions
    Route::controller('App\Http\Controllers\Api\Owner\RoleController')->prefix('roles')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('{id}', 'show');
        Route::put('{id}', 'update');
        Route::delete('{id}', 'destroy');
    });
    Route::get('permissions', 'App\Http\Controllers\Api\Owner\RoleController@permissions');

    // Advanced Booking Management
    Route::controller('App\Http\Controllers\Api\Owner\BookingManageController')->prefix('booking-manage')->group(function () {
        Route::get('all', 'allBookings');
        Route::get('active', 'activeBookings');
        Route::get('canceled', 'canceledBookings');
        Route::get('checked-out', 'checkedOutBookings');
        Route::get('todays-booked', 'todaysBooked');
        Route::get('todays-checkin', 'todaysCheckin');
        Route::get('todays-checkout', 'todaysCheckout');
        Route::get('delayed', 'delayedCheckouts');
        Route::get('refundable', 'refundableBookings');
        Route::get('{id}', 'bookingDetails');
        Route::post('{id}/key-handover', 'handoverKey');
        Route::post('{id}/checkout', 'checkout');
        Route::post('{id}/add-charge', 'addCharge');
        Route::post('{id}/subtract-charge', 'subtractCharge');
        Route::post('{id}/cancel', 'cancelBooking');
        Route::get('requests/all', 'bookingRequests');
        Route::get('requests/{id}', 'approveRequest');
        Route::post('requests/{id}/cancel', 'cancelRequest');
    });

    // Extra Services
    Route::controller('App\Http\Controllers\Api\Owner\ExtraServiceController')->prefix('services')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::post('{id}/toggle-status', 'toggleStatus');
    });

    // Notifications
    Route::controller('App\Http\Controllers\Api\Owner\NotificationController')->prefix('notifications')->group(function () {
        Route::get('/', 'index');
        Route::post('{id}/read', 'read');
        Route::post('read-all', 'readAll');
    });

    // Hotel Management
    Route::controller('App\Http\Controllers\Api\Owner\HotelManageController')->prefix('hotels')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('{id}', 'show');
        Route::put('{id}', 'update');
        Route::post('{id}/toggle-active', 'toggleActive');
        Route::post('{id}/set-default', 'setDefault');
        Route::delete('{id}', 'destroy');
        Route::post('{id}/switch', 'switchHotel');
    });

    Route::post('logout', 'App\Http\Controllers\Api\Owner\Auth\LoginController@logout');

    // Restaurant
    Route::controller('App\Http\Controllers\Api\Owner\Restaurant\RestaurantCategoryController')->prefix('restaurant/categories')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::post('{id}/update', 'update');
        Route::post('{id}/toggle-status', 'toggleStatus');
        Route::delete('{id}', 'destroy');
    });

    Route::controller('App\Http\Controllers\Api\Owner\Restaurant\RestaurantItemController')->prefix('restaurant/items')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::post('{id}/update', 'update');
        Route::post('{id}/toggle-status', 'toggleStatus');
        Route::delete('{id}', 'destroy');
    });

    Route::controller('App\Http\Controllers\Api\Owner\Restaurant\RestaurantTableController')->prefix('restaurant/tables')->group(function () {
        Route::get('/', 'index');
    });

    // Restaurant Orders
    Route::controller('App\Http\Controllers\Api\Owner\Restaurant\RestaurantOrderController')->prefix('restaurant/orders')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::post('{id}/status', 'updateStatus');
    });

    // HRM Attendance
    Route::controller('App\Http\Controllers\Api\Owner\Hrm\AttendanceController')->prefix('hrm/attendance')->group(function () {
        Route::get('/', 'index');
        Route::post('clock-in', 'clockIn');
        Route::post('clock-out', 'clockOut');
    });

    // Operations Housekeeping
    Route::controller('App\Http\Controllers\Api\Owner\Operations\HousekeepingController')->prefix('operations/housekeeping')->group(function () {
        Route::get('/', 'index');
        Route::post('{id}/status', 'updateStatus');
    });

    // Pricing
    Route::controller('App\Http\Controllers\Api\Owner\Pricing\SeasonalPricingController')->prefix('pricing/seasonal')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::delete('{id}', 'destroy');
    });

    Route::controller('App\Http\Controllers\Api\Owner\Pricing\DemandPricingController')->prefix('pricing/demand')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::delete('{id}', 'destroy');
    });

    // ─── HRM ───────────────────────────────────────────────────────────
    Route::controller('App\Http\Controllers\Api\Owner\Hrm\HrmApiController')->prefix('hrm')->group(function () {
        Route::get('departments', 'departments');
        Route::post('departments', 'storeDepartment');
        Route::put('departments/{id}', 'updateDepartment');
        Route::delete('departments/{id}', 'destroyDepartment');

        Route::get('positions', 'positions');
        Route::post('positions', 'storePosition');
        Route::put('positions/{id}', 'updatePosition');
        Route::delete('positions/{id}', 'destroyPosition');

        Route::get('payroll', 'payroll');
        Route::post('payroll', 'storePayroll');
        Route::put('payroll/{id}', 'updatePayroll');

        Route::get('leave-types', 'leaveTypes');
        Route::post('leave-types', 'storeLeaveType');
        Route::put('leave-types/{id}', 'updateLeaveType');
        Route::delete('leave-types/{id}', 'destroyLeaveType');

        Route::get('leave-requests', 'leaveRequests');
        Route::post('leave-requests', 'storeLeaveRequest');
        Route::put('leave-requests/{id}', 'updateLeaveRequest');

        Route::get('holidays', 'holidays');
        Route::post('holidays', 'storeHoliday');
        Route::put('holidays/{id}', 'updateHoliday');
        Route::delete('holidays/{id}', 'destroyHoliday');

        Route::get('roster', 'roster');
        Route::post('roster', 'storeRoster');
        Route::put('roster/{id}', 'updateRoster');
        Route::delete('roster/{id}', 'destroyRoster');
    });

    // ─── WEBSITE ───────────────────────────────────────────────────────
    Route::controller('App\Http\Controllers\Api\Owner\Website\WebsiteApiController')->prefix('website')->group(function () {
        Route::get('settings', 'getSettings');
        Route::post('settings', 'updateSettings');

        Route::get('testimonials', 'testimonials');
        Route::post('testimonials', 'storeTestimonial');
        Route::put('testimonials/{id}', 'updateTestimonial');
        Route::delete('testimonials/{id}', 'destroyTestimonial');

        Route::get('sliders', 'sliders');
        Route::post('sliders', 'storeSlider');
        Route::put('sliders/{id}', 'updateSlider');
        Route::delete('sliders/{id}', 'destroySlider');

        Route::get('faqs', 'faqs');
        Route::post('faqs', 'storeFaq');
        Route::put('faqs/{id}', 'updateFaq');
        Route::delete('faqs/{id}', 'destroyFaq');

        Route::get('brands', 'brands');
        Route::post('brands', 'storeBrand');
        Route::put('brands/{id}', 'updateBrand');
        Route::delete('brands/{id}', 'destroyBrand');

        Route::get('features', 'features');
        Route::post('features', 'storeFeature');
        Route::put('features/{id}', 'updateFeature');
        Route::delete('features/{id}', 'destroyFeature');

        Route::get('pages', 'pages');
        Route::post('pages', 'storePage');
        Route::put('pages/{id}', 'updatePage');
        Route::delete('pages/{id}', 'destroyPage');
    });

    // ─── PARKING ───────────────────────────────────────────────────────
    Route::controller('App\Http\Controllers\Api\Owner\Parking\ParkingApiController')->prefix('parking')->group(function () {
        Route::get('zones', 'zones');
        Route::post('zones', 'storeZone');
        Route::put('zones/{id}', 'updateZone');
        Route::delete('zones/{id}', 'destroyZone');

        Route::get('slots', 'slots');
        Route::post('slots', 'storeSlot');
        Route::put('slots/{id}', 'updateSlot');
        Route::delete('slots/{id}', 'destroySlot');

        Route::get('vehicles', 'vehicles');
        Route::post('vehicles', 'storeVehicle');
        Route::put('vehicles/{id}', 'updateVehicle');

        Route::get('history', 'history');
    });

    // ─── OPERATIONS ────────────────────────────────────────────────────
    Route::controller('App\Http\Controllers\Api\Owner\Operations\OperationsApiController')->prefix('operations')->group(function () {
        Route::get('cleaning', 'cleaning');
        Route::post('cleaning', 'storeCleaning');
        Route::put('cleaning/{id}', 'updateCleaning');
        Route::delete('cleaning/{id}', 'destroyCleaning');

        Route::get('maintenance', 'maintenance');
        Route::post('maintenance', 'storeMaintenance');
        Route::put('maintenance/{id}', 'updateMaintenance');

        Route::get('housekeeping/products', 'housekeepingProducts');
        Route::post('housekeeping/products', 'storeHousekeepingProduct');
        Route::put('housekeeping/products/{id}', 'updateHousekeepingProduct');
        Route::delete('housekeeping/products/{id}', 'destroyHousekeepingProduct');

        Route::get('housekeeping/checklist', 'housekeepingChecklist');
        Route::post('housekeeping/checklist', 'storeChecklistItem');
        Route::put('housekeeping/checklist/{id}', 'updateChecklistItem');
        Route::delete('housekeeping/checklist/{id}', 'destroyChecklistItem');

        Route::get('housekeeping/laundry', 'laundryOrders');
        Route::post('housekeeping/laundry', 'storeLaundryOrder');
        Route::put('housekeeping/laundry/{id}', 'updateLaundryOrder');
    });

    // ─── HOTEL SETTINGS ────────────────────────────────────────────────
    Route::controller('App\Http\Controllers\Api\Owner\HotelSettingsApiController')->prefix('hotel')->group(function () {
        Route::get('settings', 'getSettings');
        Route::post('settings', 'updateSettings');

        Route::get('payment-systems', 'paymentSystems');
        Route::post('payment-systems', 'storePaymentSystem');
        Route::put('payment-systems/{id}', 'updatePaymentSystem');
        Route::delete('payment-systems/{id}', 'destroyPaymentSystem');

        Route::get('domains', 'domains');
        Route::post('domains', 'storeDomain');
        Route::delete('domains/{id}', 'destroyDomain');
    });

    // ─── RESTAURANT EXTENDED ───────────────────────────────────────────
    Route::controller('App\Http\Controllers\Api\Owner\Restaurant\RestaurantExtApiController')->prefix('restaurant')->group(function () {
        Route::get('areas', 'areas');
        Route::post('areas', 'storeArea');
        Route::put('areas/{id}', 'updateArea');
        Route::delete('areas/{id}', 'destroyArea');

        Route::get('groups', 'groups');
        Route::post('groups', 'storeGroup');
        Route::put('groups/{id}', 'updateGroup');
        Route::delete('groups/{id}', 'destroyGroup');

        Route::get('variants', 'variants');
        Route::post('variants', 'storeVariant');
        Route::put('variants/{id}', 'updateVariant');
        Route::delete('variants/{id}', 'destroyVariant');

        Route::get('inventory/items', 'inventoryItems');
        Route::post('inventory/items', 'storeInventoryItem');
        Route::put('inventory/items/{id}', 'updateInventoryItem');
        Route::delete('inventory/items/{id}', 'destroyInventoryItem');

        Route::get('inventory/alerts', 'inventoryAlerts');
        Route::get('inventory/movements', 'inventoryMovements');

        Route::get('waste', 'wasteLog');
        Route::post('waste', 'storeWaste');

        Route::get('damage', 'damageLog');
        Route::post('damage', 'storeDamage');

        Route::get('return', 'returnLog');
        Route::post('return', 'storeReturn');

        Route::get('kitchen', 'kitchen');
        Route::get('orders/live', 'liveOrders');
        Route::get('pos', 'pos');

        Route::get('reports/daily-sales', 'dailySales');
        Route::get('reports/top-items', 'topItems');
        Route::get('reports/stock', 'stockOnHand');

        Route::get('settings', 'getSettings');
        Route::post('settings', 'updateSettings');
    });
});
