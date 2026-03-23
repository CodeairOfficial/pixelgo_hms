<?php

use Illuminate\Support\Facades\Route;

// AUTO-GENERATED ROUTES FOR ALL OWNER API CONTROLLERS
Route::middleware(['auth:sanctum'])->group(function () {
    Route::controller(\App\Http\Controllers\Api\Owner\AmenityController::class)->prefix('amenity')->group(function () {
        Route::get('', 'index');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Auth\ForgotPasswordController::class)->prefix('auth/forgot-password')->group(function () {
        Route::post('send-reset-code-email', 'sendResetCodeEmail');
        Route::post('verify-code', 'verifyCode');
        Route::post('reset-password', 'resetPassword');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Auth\LoginController::class)->prefix('auth/login')->group(function () {
        Route::post('login', 'login');
        Route::post('user-info', 'userInfo');
        Route::post('update-profile', 'updateProfile');
        Route::post('change-password', 'changePassword');
        Route::post('logout', 'logout');
        Route::post('find-username', 'findUsername');
        Route::post('username', 'username');
        Route::get('show-login-form', 'showLoginForm');
        Route::post('redirect-path', 'redirectPath');
        Route::post('max-attempts', 'maxAttempts');
        Route::post('decay-minutes', 'decayMinutes');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Bar\BarItemController::class)->prefix('bar/bar-item')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::get('show/{id}', 'show');
        Route::delete('destroy/{id}', 'destroy');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Bar\BarOrderController::class)->prefix('bar/bar-order')->group(function () {
        Route::post('store', 'store');
        Route::get('', 'index');
        Route::get('show/{id}', 'show');
        Route::post('update-status/{id}', 'updateStatus');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\BookingController::class)->prefix('booking')->group(function () {
        Route::post('todays-booked', 'todaysBooked');
        Route::post('today-check-in-booking', 'todayCheckInBooking');
        Route::post('today-checkout-booking', 'todayCheckoutBooking');
        Route::post('active-bookings', 'activeBookings');
        Route::post('checked-out-booking-list', 'checkedOutBookingList');
        Route::post('canceled-booking-list', 'canceledBookingList');
        Route::post('refundable-booking', 'refundableBooking');
        Route::post('delayed-checkout', 'delayedCheckout');
        Route::post('all-booking-list', 'allBookingList');
        Route::post('delayed-checkouts', 'delayedCheckouts');
        Route::post('pending-check-in', 'pendingCheckIn');
        Route::post('upcoming-check-in', 'upcomingCheckIn');
        Route::post('upcoming-checkout', 'upcomingCheckout');
        Route::post('booking-details/{id}', 'bookingDetails');
        Route::post('booked-rooms/{id}', 'bookedRooms');
        Route::post('extend-booking/{id}', 'extendBooking');
        Route::post('extend-booking-store/{id}', 'extendBookingStore');
        Route::post('check-grace-period/{id}', 'checkGracePeriod');
        Route::post('process-late-checkout/{id}', 'processLateCheckout');
        Route::post('apply-waiver/{id}', 'applyWaiver');
        Route::post('late-checkout-bookings', 'lateCheckoutBookings');
        Route::post('waiver-applied-bookings', 'waiverAppliedBookings');
        Route::post('add-loyalty-note/{id}', 'addLoyaltyNote');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\BookingExtraServiceController::class)->prefix('booking-extra-service')->group(function () {
        Route::get('list', 'list');
        Route::post('add-new', 'addNew');
        Route::post('add-service', 'addService');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\BookingManageController::class)->prefix('booking-manage')->group(function () {
        Route::post('all-bookings', 'allBookings');
        Route::post('active-bookings', 'activeBookings');
        Route::post('canceled-bookings', 'canceledBookings');
        Route::post('checked-out-bookings', 'checkedOutBookings');
        Route::post('todays-booked', 'todaysBooked');
        Route::post('todays-checkin', 'todaysCheckin');
        Route::post('todays-checkout', 'todaysCheckout');
        Route::post('delayed-checkouts', 'delayedCheckouts');
        Route::post('refundable-bookings', 'refundableBookings');
        Route::post('booking-details/{id}', 'bookingDetails');
        Route::post('handover-key/{id}', 'handoverKey');
        Route::post('checkout/{id}', 'checkout');
        Route::post('add-charge/{id}', 'addCharge');
        Route::post('subtract-charge/{id}', 'subtractCharge');
        Route::post('cancel-booking/{id}', 'cancelBooking');
        Route::post('booking-requests', 'bookingRequests');
        Route::post('approve-request/{id}', 'approveRequest');
        Route::post('cancel-request/{id}', 'cancelRequest');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\BookRoomController::class)->prefix('book-room')->group(function () {
        Route::post('room', 'room');
        Route::post('search-room', 'searchRoom');
        Route::post('book', 'book');
        Route::post('update-room-session-data', 'updateRoomSessionData');
        Route::get('get-monthly-rooms', 'getMonthlyRooms');
        Route::get('get-rooms', 'getRooms');
        Route::get('get-rooms-hourly', 'getRoomsHourly');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\CancelBookingController::class)->prefix('cancel-booking')->group(function () {
        Route::post('cancel-booking/{id}', 'cancelBooking');
        Route::post('cancel-full-booking/{id}', 'cancelFullBooking');
        Route::post('cancel-booking-by-date/{id}', 'cancelBookingByDate');
        Route::post('cancel-single-booked-room/{id}', 'cancelSingleBookedRoom');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\CarParkingController::class)->prefix('car-parking')->group(function () {
        Route::post('zone-index', 'zoneIndex');
        Route::post('zone-store', 'zoneStore');
        Route::post('zone-update/{id}', 'zoneUpdate');
        Route::post('zone-delete/{id}', 'zoneDelete');
        Route::post('slot-index', 'slotIndex');
        Route::post('slot-store', 'slotStore');
        Route::post('slot-update/{id}', 'slotUpdate');
        Route::post('slot-delete/{id}', 'slotDelete');
        Route::post('vehicle-index', 'vehicleIndex');
        Route::post('vehicle-entry', 'vehicleEntry');
        Route::post('vehicle-exit/{id}', 'vehicleExit');
        Route::post('history', 'history');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\ChangelogController::class)->prefix('changelog')->group(function () {
        Route::get('', 'index');
        Route::get('show', 'show');
        Route::get('get-unviewed', 'getUnviewed');
        Route::post('mark-as-viewed', 'markAsViewed');
        Route::get('get-latest', 'getLatest');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\CleaningWorkflowController::class)->prefix('cleaning-workflow')->group(function () {
        Route::post('create', 'create');
        Route::get('', 'index');
        Route::post('store', 'store');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\CorporateRateController::class)->prefix('corporate-rate')->group(function () {
        Route::get('', 'index');
        Route::post('create', 'create');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('edit/{id}', 'edit');
        Route::post('update/{id}', 'update');
        Route::delete('destroy/{id}', 'destroy');
        Route::get('get-preview/{id}', 'getPreview');
        Route::get('get-stats', 'getStats');
        Route::get('get-applicable-rates', 'getApplicableRates');
        Route::post('bulk-update', 'bulkUpdate');
        Route::post('duplicate/{id}', 'duplicate');
        Route::post('toggle-active/{id}', 'toggleActive');
        Route::get('get-rates-by-company', 'getRatesByCompany');
        Route::post('calculate-corporate-rate', 'calculateCorporateRate');
        Route::get('get-expiring-contracts', 'getExpiringContracts');
        Route::get('get-expiring-rates', 'getExpiringRates');
        Route::post('extend-contract/{id}', 'extendContract');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\DashboardController::class)->prefix('dashboard')->group(function () {
        Route::post('dashboard', 'dashboard');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\DayShiftController::class)->prefix('day-shift')->group(function () {
        Route::post('status', 'status');
        Route::post('open', 'open');
        Route::post('close', 'close');
        Route::post('history', 'history');
        Route::post('report', 'report');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\DemandPricingController::class)->prefix('demand-pricing')->group(function () {
        Route::get('', 'index');
        Route::post('create', 'create');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('edit/{id}', 'edit');
        Route::post('update/{id}', 'update');
        Route::delete('destroy/{id}', 'destroy');
        Route::get('get-preview/{id}', 'getPreview');
        Route::get('get-stats', 'getStats');
        Route::get('get-applicable-rules', 'getApplicableRules');
        Route::post('bulk-update', 'bulkUpdate');
        Route::post('duplicate/{id}', 'duplicate');
        Route::post('toggle-active/{id}', 'toggleActive');
        Route::get('get-current-occupancy', 'getCurrentOccupancy');
        Route::get('get-booking-velocity', 'getBookingVelocity');
        Route::post('calculate-demand-adjustment', 'calculateDemandAdjustment');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\DiscountController::class)->prefix('discount')->group(function () {
        Route::get('', 'index');
        Route::post('create', 'create');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('edit/{id}', 'edit');
        Route::post('update/{id}', 'update');
        Route::delete('destroy/{id}', 'destroy');
        Route::get('get-preview/{id}', 'getPreview');
        Route::get('get-stats', 'getStats');
        Route::get('get-applicable-rules', 'getApplicableRules');
        Route::post('bulk-update', 'bulkUpdate');
        Route::post('duplicate/{id}', 'duplicate');
        Route::post('toggle-active/{id}', 'toggleActive');
        Route::get('get-early-bird-rules', 'getEarlyBirdRules');
        Route::get('get-last-minute-rules', 'getLastMinuteRules');
        Route::get('get-group-booking-rules', 'getGroupBookingRules');
        Route::post('calculate-discount', 'calculateDiscount');
        Route::post('test-discount-calculation', 'testDiscountCalculation');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\DocumentController::class)->prefix('document')->group(function () {
        Route::post('upload', 'upload');
        Route::get('', 'index');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\DomainController::class)->prefix('domain')->group(function () {
        Route::get('', 'index');
        Route::post('update', 'update');
        Route::post('store', 'store');
        Route::post('verify/{id}', 'verify');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\DutyRosterController::class)->prefix('duty-roster')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Events\EventBookingController::class)->prefix('events/event-booking')->group(function () {
        Route::post('dashboard', 'dashboard');
        Route::get('get-bookings', 'getBookings');
        Route::post('store', 'store');
        Route::post('add-item/{id}', 'addItem');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Events\EventPackageController::class)->prefix('events/event-package')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('update/{id}', 'update');
        Route::delete('destroy/{id}', 'destroy');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Events\EventVenueController::class)->prefix('events/event-venue')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('update/{id}', 'update');
        Route::delete('destroy/{id}', 'destroy');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\ExtraServiceController::class)->prefix('extra-service')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\FacilityController::class)->prefix('facility')->group(function () {
        Route::get('', 'index');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\FinancialReportController::class)->prefix('financial-report')->group(function () {
        Route::get('', 'index');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\GuestAnalyticsController::class)->prefix('guest-analytics')->group(function () {
        Route::get('', 'index');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HotelController::class)->prefix('hotel')->group(function () {
        Route::post('create', 'create');
        Route::post('edit/{id}', 'edit');
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::post('search-cities', 'searchCities');
        Route::post('search-locations', 'searchLocations');
        Route::post('toggle-active/{id}', 'toggleActive');
        Route::post('set-default/{id}', 'setDefault');
        Route::delete('destroy/{id}', 'destroy');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HotelManageController::class)->prefix('hotel-manage')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('update/{id}', 'update');
        Route::post('toggle-active/{id}', 'toggleActive');
        Route::post('set-default/{id}', 'setDefault');
        Route::delete('destroy/{id}', 'destroy');
        Route::post('switch-hotel/{id}', 'switchHotel');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HotelSettingController::class)->prefix('hotel-setting')->group(function () {
        Route::get('', 'index');
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'delete');
        Route::post('payment-systems', 'paymentSystems');
        Route::post('add-payment-system/{id}', 'addPaymentSystem');
        Route::post('update-payment-system-status/{id}', 'updatePaymentSystemStatus');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HotelSettingsApiController::class)->prefix('hotel-settings-api')->group(function () {
        Route::get('get-settings', 'getSettings');
        Route::post('update-settings', 'updateSettings');
        Route::post('payment-systems', 'paymentSystems');
        Route::post('store-payment-system', 'storePaymentSystem');
        Route::post('update-payment-system/{id}', 'updatePaymentSystem');
        Route::delete('destroy-payment-system/{id}', 'destroyPaymentSystem');
        Route::post('domains', 'domains');
        Route::post('store-domain', 'storeDomain');
        Route::delete('destroy-domain/{id}', 'destroyDomain');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Hrm\AttendanceController::class)->prefix('hrm/attendance')->group(function () {
        Route::get('', 'index');
        Route::post('clock-in', 'clockIn');
        Route::post('clock-out', 'clockOut');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Hrm\HrmApiController::class)->prefix('hrm/hrm-api')->group(function () {
        Route::post('departments', 'departments');
        Route::post('store-department', 'storeDepartment');
        Route::post('update-department/{id}', 'updateDepartment');
        Route::delete('destroy-department/{id}', 'destroyDepartment');
        Route::post('positions', 'positions');
        Route::post('store-position', 'storePosition');
        Route::post('update-position/{id}', 'updatePosition');
        Route::delete('destroy-position/{id}', 'destroyPosition');
        Route::post('payroll', 'payroll');
        Route::post('store-payroll', 'storePayroll');
        Route::post('update-payroll/{id}', 'updatePayroll');
        Route::post('leave-types', 'leaveTypes');
        Route::post('store-leave-type', 'storeLeaveType');
        Route::post('update-leave-type/{id}', 'updateLeaveType');
        Route::delete('destroy-leave-type/{id}', 'destroyLeaveType');
        Route::post('leave-requests', 'leaveRequests');
        Route::post('store-leave-request', 'storeLeaveRequest');
        Route::post('update-leave-request/{id}', 'updateLeaveRequest');
        Route::post('holidays', 'holidays');
        Route::post('store-holiday', 'storeHoliday');
        Route::post('update-holiday/{id}', 'updateHoliday');
        Route::delete('destroy-holiday/{id}', 'destroyHoliday');
        Route::post('roster', 'roster');
        Route::post('store-roster', 'storeRoster');
        Route::post('update-roster/{id}', 'updateRoster');
        Route::delete('destroy-roster/{id}', 'destroyRoster');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HrmAttendanceController::class)->prefix('hrm-attendance')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HrmController::class)->prefix('hrm')->group(function () {
        Route::post('department-index', 'departmentIndex');
        Route::post('department-store', 'departmentStore');
        Route::post('department-update/{id}', 'departmentUpdate');
        Route::post('department-delete/{id}', 'departmentDelete');
        Route::post('position-index', 'positionIndex');
        Route::post('position-store', 'positionStore');
        Route::post('position-update/{id}', 'positionUpdate');
        Route::post('position-delete/{id}', 'positionDelete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HrmHolidayController::class)->prefix('hrm-holiday')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HrmLeaveController::class)->prefix('hrm-leave')->group(function () {
        Route::post('type-index', 'typeIndex');
        Route::post('type-store', 'typeStore');
        Route::post('type-update/{id}', 'typeUpdate');
        Route::post('type-delete/{id}', 'typeDelete');
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\HrmPayrollController::class)->prefix('hrm-payroll')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\KycController::class)->prefix('kyc')->group(function () {
        Route::get('', 'index');
        Route::get('show/{id}', 'show');
        Route::post('download/{id}', 'download');
        Route::post('export', 'export');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\MaintenanceController::class)->prefix('maintenance')->group(function () {
        Route::post('create', 'create');
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update-status/{id}', 'updateStatus');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\ManageBookingController::class)->prefix('manage-booking')->group(function () {
        Route::post('handover-key/{id}', 'handoverKey');
        Route::post('merge-booking/{id}', 'mergeBooking');
        Route::post('payment-view/{id}', 'paymentView');
        Route::post('payment/{id}', 'payment');
        Route::post('add-extra-charge/{id}', 'addExtraCharge');
        Route::post('subtract-extra-charge/{id}', 'subtractExtraCharge');
        Route::post('check-out-preview/{id}', 'checkOutPreview');
        Route::post('check-out/{id}', 'checkOut');
        Route::post('extra-service-detail/{id}', 'extraServiceDetail');
        Route::post('generate-invoice', 'generateInvoice');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\ManageBookingRequestController::class)->prefix('manage-booking-request')->group(function () {
        Route::get('', 'index');
        Route::post('cancel/{id}', 'cancel');
        Route::delete('delete-canceled-list', 'deleteCanceledList');
        Route::post('approve/{id}', 'approve');
        Route::post('assign-room', 'assignRoom');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\MapsController::class)->prefix('maps')->group(function () {
        Route::get('', 'index');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\NotificationController::class)->prefix('notification')->group(function () {
        Route::get('', 'index');
        Route::post('read/{id}', 'read');
        Route::post('read-all', 'readAll');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\OnboardingController::class)->prefix('onboarding')->group(function () {
        Route::get('show-plan', 'showPlan');
        Route::post('store-plan', 'storePlan');
        Route::get('show-payment', 'showPayment');
        Route::post('store-payment', 'storePayment');
        Route::get('show-subdomain', 'showSubdomain');
        Route::post('store-subdomain', 'storeSubdomain');
        Route::get('show-template', 'showTemplate');
        Route::post('store-template', 'storeTemplate');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Operations\HousekeepingController::class)->prefix('operations/housekeeping')->group(function () {
        Route::get('', 'index');
        Route::post('update-status/{id}', 'updateStatus');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Operations\OperationsApiController::class)->prefix('operations/operations-api')->group(function () {
        Route::post('cleaning', 'cleaning');
        Route::post('store-cleaning', 'storeCleaning');
        Route::post('update-cleaning/{id}', 'updateCleaning');
        Route::delete('destroy-cleaning/{id}', 'destroyCleaning');
        Route::post('maintenance', 'maintenance');
        Route::post('store-maintenance', 'storeMaintenance');
        Route::post('update-maintenance/{id}', 'updateMaintenance');
        Route::post('housekeeping-products', 'housekeepingProducts');
        Route::post('store-housekeeping-product', 'storeHousekeepingProduct');
        Route::post('update-housekeeping-product/{id}', 'updateHousekeepingProduct');
        Route::delete('destroy-housekeeping-product/{id}', 'destroyHousekeepingProduct');
        Route::post('housekeeping-checklist', 'housekeepingChecklist');
        Route::post('store-checklist-item', 'storeChecklistItem');
        Route::post('update-checklist-item/{id}', 'updateChecklistItem');
        Route::delete('destroy-checklist-item/{id}', 'destroyChecklistItem');
        Route::post('laundry-orders', 'laundryOrders');
        Route::post('store-laundry-order', 'storeLaundryOrder');
        Route::post('update-laundry-order/{id}', 'updateLaundryOrder');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\OwnerController::class)->prefix('owner')->group(function () {
        Route::post('dashboard', 'dashboard');
        Route::post('pricing-dashboard', 'pricingDashboard');
        Route::post('pricing-logs', 'pricingLogs');
        Route::post('documentation', 'documentation');
        Route::post('booking-report', 'bookingReport');
        Route::post('payment-report', 'paymentReport');
        Route::get('show2fa-form', 'show2faForm');
        Route::post('create2fa', 'create2fa');
        Route::post('disable2fa', 'disable2fa');
        Route::post('profile', 'profile');
        Route::post('profile-update', 'profileUpdate');
        Route::post('password', 'password');
        Route::post('password-update', 'passwordUpdate');
        Route::post('notifications', 'notifications');
        Route::post('notification-read/{id}', 'notificationRead');
        Route::post('read-all', 'readAll');
        Route::post('download-attachment', 'downloadAttachment');
        Route::post('payment-history', 'paymentHistory');
        Route::post('payment-print/{id}', 'paymentPrint');
        Route::post('update-auto-payment-status', 'updateAutoPaymentStatus');
        Route::post('hide-changelog-popup', 'hideChangelogPopup');
        Route::post('switch-hotel/{id}', 'switchHotel');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\OwnerFeatureController::class)->prefix('owner-feature')->group(function () {
        Route::post('checkout', 'checkout');
        Route::post('razorpay-confirm', 'razorpayConfirm');
        Route::post('verify', 'verify');
        Route::post('success', 'success');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Parking\ParkingApiController::class)->prefix('parking/parking-api')->group(function () {
        Route::post('zones', 'zones');
        Route::post('store-zone', 'storeZone');
        Route::post('update-zone/{id}', 'updateZone');
        Route::delete('destroy-zone/{id}', 'destroyZone');
        Route::post('slots', 'slots');
        Route::post('store-slot', 'storeSlot');
        Route::post('update-slot/{id}', 'updateSlot');
        Route::delete('destroy-slot/{id}', 'destroySlot');
        Route::post('vehicles', 'vehicles');
        Route::post('store-vehicle', 'storeVehicle');
        Route::post('update-vehicle/{id}', 'updateVehicle');
        Route::post('history', 'history');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\PermissionController::class)->prefix('permission')->group(function () {
        Route::get('', 'index');
        Route::post('update-permissions', 'updatePermissions');
        Route::get('get-permissions', 'getPermissions');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Pricing\DemandPricingController::class)->prefix('pricing/demand-pricing')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::delete('destroy/{id}', 'destroy');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Pricing\SeasonalPricingController::class)->prefix('pricing/seasonal-pricing')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::delete('destroy/{id}', 'destroy');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\PrinterController::class)->prefix('printer')->group(function () {
        Route::post('detect-printers', 'detectPrinters');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\RazorpayController::class)->prefix('razorpay')->group(function () {
        Route::post('confirm', 'confirm');
        Route::post('callback', 'callback');
        Route::post('create-order', 'createOrder');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\ReportController::class)->prefix('report')->group(function () {
        Route::post('transaction', 'transaction');
        Route::post('email-details/{id}', 'emailDetails');
        Route::post('payments-received', 'paymentsReceived');
        Route::post('payment-returned', 'paymentReturned');
        Route::post('booking-situation-history', 'bookingSituationHistory');
        Route::post('bookings', 'bookings');
        Route::post('late-checkouts', 'lateCheckouts');
        Route::post('waived-amounts', 'waivedAmounts');
        Route::post('loyalty-tracking', 'loyaltyTracking');
        Route::post('aggregated-overview', 'aggregatedOverview');
        Route::post('hotel-comparison', 'hotelComparison');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\KitchenController::class)->prefix('restaurant/kitchen')->group(function () {
        Route::get('', 'index');
        Route::post('complete/{id}', 'complete');
        Route::post('kot/{id}', 'kot');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\OrderPaymentController::class)->prefix('restaurant/order-payment')->group(function () {
        Route::get('/{id}', 'index');
        Route::post('store/{id}', 'store');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\PosController::class)->prefix('restaurant/pos')->group(function () {
        Route::get('', 'index');
        Route::post('place-order', 'placeOrder');
        Route::post('print/{id}', 'print');
        Route::post('initiate-online-payment', 'initiateOnlinePayment');
        Route::post('confirm-online-payment', 'confirmOnlinePayment');
        Route::post('verify-online-payment', 'verifyOnlinePayment');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\ReportController::class)->prefix('restaurant/report')->group(function () {
        Route::post('daily-sales', 'dailySales');
        Route::post('order-type-summary', 'orderTypeSummary');
        Route::post('top-items', 'topItems');
        Route::post('inventory-consumption', 'inventoryConsumption');
        Route::post('stock-on-hand', 'stockOnHand');
        Route::post('movement-summary', 'movementSummary');
        Route::post('cogs-summary', 'cogsSummary');
        Route::post('purchases-summary', 'purchasesSummary');
        Route::post('guest-room-payments', 'guestRoomPayments');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantAreaController::class)->prefix('restaurant/restaurant-area')->group(function () {
        Route::get('', 'index');
        Route::post('generate', 'generate');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantCategoryController::class)->prefix('restaurant/restaurant-category')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::post('toggle-status/{id}', 'toggleStatus');
        Route::delete('destroy/{id}', 'destroy');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantDamageController::class)->prefix('restaurant/restaurant-damage')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantExtApiController::class)->prefix('restaurant/restaurant-ext-api')->group(function () {
        Route::post('areas', 'areas');
        Route::post('store-area', 'storeArea');
        Route::post('update-area/{id}', 'updateArea');
        Route::delete('destroy-area/{id}', 'destroyArea');
        Route::post('groups', 'groups');
        Route::post('store-group', 'storeGroup');
        Route::post('update-group/{id}', 'updateGroup');
        Route::delete('destroy-group/{id}', 'destroyGroup');
        Route::post('variants', 'variants');
        Route::post('store-variant', 'storeVariant');
        Route::post('update-variant/{id}', 'updateVariant');
        Route::delete('destroy-variant/{id}', 'destroyVariant');
        Route::post('inventory-items', 'inventoryItems');
        Route::post('store-inventory-item', 'storeInventoryItem');
        Route::post('update-inventory-item/{id}', 'updateInventoryItem');
        Route::delete('destroy-inventory-item/{id}', 'destroyInventoryItem');
        Route::post('inventory-alerts', 'inventoryAlerts');
        Route::post('inventory-movements', 'inventoryMovements');
        Route::post('waste-log', 'wasteLog');
        Route::post('store-waste', 'storeWaste');
        Route::post('damage-log', 'damageLog');
        Route::post('store-damage', 'storeDamage');
        Route::post('return-log', 'returnLog');
        Route::post('store-return', 'storeReturn');
        Route::post('kitchen', 'kitchen');
        Route::post('live-orders', 'liveOrders');
        Route::post('pos', 'pos');
        Route::post('daily-sales', 'dailySales');
        Route::post('top-items', 'topItems');
        Route::post('stock-on-hand', 'stockOnHand');
        Route::get('get-settings', 'getSettings');
        Route::post('update-settings', 'updateSettings');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantFoodGroupController::class)->prefix('restaurant/restaurant-food-group')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantGroupController::class)->prefix('restaurant/restaurant-group')->group(function () {
        Route::get('', 'index');
        Route::post('generate', 'generate');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantInventoryController::class)->prefix('restaurant/restaurant-inventory')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantInventoryItemController::class)->prefix('restaurant/restaurant-inventory-item')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::post('alerts', 'alerts');
        Route::post('status/{id}', 'status');
        Route::delete('delete/{id}', 'delete');
        Route::post('seed-from-menu', 'seedFromMenu');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantInventoryMovementController::class)->prefix('restaurant/restaurant-inventory-movement')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantItemController::class)->prefix('restaurant/restaurant-item')->group(function () {
        Route::get('', 'index');
        Route::post('generate', 'generate');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantItemVariantController::class)->prefix('restaurant/restaurant-item-variant')->group(function () {
        Route::get('', 'index');
        Route::post('generate', 'generate');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantOrderController::class)->prefix('restaurant/restaurant-order')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::post('update-status/{id}', 'updateStatus');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantPurchaseController::class)->prefix('restaurant/restaurant-purchase')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::get('details/{id}', 'details');
        Route::post('edit/{id}', 'edit');
        Route::post('update/{id}', 'update');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantReturnController::class)->prefix('restaurant/restaurant-return')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantSupplierController::class)->prefix('restaurant/restaurant-supplier')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantTableController::class)->prefix('restaurant/restaurant-table')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
        Route::post('generate', 'generate');
        Route::post('status/{id}', 'status');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Restaurant\RestaurantWasteLogController::class)->prefix('restaurant/restaurant-waste-log')->group(function () {
        Route::get('', 'index');
        Route::post('save/{id}', 'save');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\RoleController::class)->prefix('role')->group(function () {
        Route::get('', 'index');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('update/{id}', 'update');
        Route::delete('destroy/{id}', 'destroy');
        Route::post('permissions', 'permissions');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\RolesController::class)->prefix('roles')->group(function () {
        Route::get('', 'index');
        Route::post('add', 'add');
        Route::post('edit/{id}', 'edit');
        Route::post('save/{id}', 'save');
        Route::delete('delete/{id}', 'delete');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\RoomController::class)->prefix('room')->group(function () {
        Route::get('', 'index');
        Route::post('status/{id}', 'status');
        Route::post('add-room/{id}', 'addRoom');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\RoomTypeController::class)->prefix('room-type')->group(function () {
        Route::get('', 'index');
        Route::post('create', 'create');
        Route::post('edit/{id}', 'edit');
        Route::post('save/{id}', 'save');
        Route::post('status/{id}', 'status');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\SeasonalPricingController::class)->prefix('seasonal-pricing')->group(function () {
        Route::get('', 'index');
        Route::post('create', 'create');
        Route::post('store', 'store');
        Route::get('show/{id}', 'show');
        Route::post('edit/{id}', 'edit');
        Route::post('update/{id}', 'update');
        Route::delete('destroy/{id}', 'destroy');
        Route::get('get-preview/{id}', 'getPreview');
        Route::get('get-stats', 'getStats');
        Route::get('get-applicable-rules', 'getApplicableRules');
        Route::post('bulk-update', 'bulkUpdate');
        Route::post('duplicate/{id}', 'duplicate');
        Route::post('toggle-active/{id}', 'toggleActive');
        Route::get('get-calendar-view', 'getCalendarView');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\SocialController::class)->prefix('social')->group(function () {
        Route::post('reviews', 'reviews');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\StaffController::class)->prefix('staff')->group(function () {
        Route::get('', 'index');
        Route::post('status/{id}', 'status');
        Route::post('save/{id}', 'save');
        Route::post('login/{id}', 'login');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\TemplateController::class)->prefix('template')->group(function () {
        Route::get('', 'index');
        Route::post('preview/{id}', 'preview');
        Route::post('apply/{id}', 'apply');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\ThermalPrinterController::class)->prefix('thermal-printer')->group(function () {
        Route::post('print-bar-bill/{id}', 'printBarBill');
        Route::post('print-restaurant-bill/{id}', 'printRestaurantBill');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\TicketController::class)->prefix('ticket')->group(function () {
        Route::post('support-ticket', 'supportTicket');
        Route::post('open-support-ticket', 'openSupportTicket');
        Route::post('store-support-ticket', 'storeSupportTicket');
        Route::post('view-ticket/{ticket}', 'viewTicket');
        Route::post('reply-ticket/{id}', 'replyTicket');
        Route::post('close-ticket/{id}', 'closeTicket');
        Route::post('ticket-download', 'ticketDownload');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\WeatherController::class)->prefix('weather')->group(function () {
        Route::get('', 'index');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\Website\WebsiteApiController::class)->prefix('website/website-api')->group(function () {
        Route::get('get-settings', 'getSettings');
        Route::post('update-settings', 'updateSettings');
        Route::post('testimonials', 'testimonials');
        Route::post('store-testimonial', 'storeTestimonial');
        Route::post('update-testimonial/{id}', 'updateTestimonial');
        Route::delete('destroy-testimonial/{id}', 'destroyTestimonial');
        Route::post('sliders', 'sliders');
        Route::post('store-slider', 'storeSlider');
        Route::post('update-slider/{id}', 'updateSlider');
        Route::delete('destroy-slider/{id}', 'destroySlider');
        Route::post('faqs', 'faqs');
        Route::post('store-faq', 'storeFaq');
        Route::post('update-faq/{id}', 'updateFaq');
        Route::delete('destroy-faq/{id}', 'destroyFaq');
        Route::post('brands', 'brands');
        Route::post('store-brand', 'storeBrand');
        Route::post('update-brand/{id}', 'updateBrand');
        Route::delete('destroy-brand/{id}', 'destroyBrand');
        Route::post('features', 'features');
        Route::post('store-feature', 'storeFeature');
        Route::post('update-feature/{id}', 'updateFeature');
        Route::delete('destroy-feature/{id}', 'destroyFeature');
        Route::post('pages', 'pages');
        Route::post('store-page', 'storePage');
        Route::post('update-page/{id}', 'updatePage');
        Route::delete('destroy-page/{id}', 'destroyPage');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\WebsiteBuilderController::class)->prefix('website-builder')->group(function () {
        Route::get('', 'index');
        Route::post('settings-form', 'settingsForm');
        Route::post('update-settings', 'updateSettings');
        Route::post('pages-index', 'pagesIndex');
        Route::post('create-page-form', 'createPageForm');
        Route::post('store-page', 'storePage');
        Route::post('edit-page-form/{id}', 'editPageForm');
        Route::post('update-page/{id}', 'updatePage');
        Route::delete('delete-page/{id}', 'deletePage');
        Route::post('features-index', 'featuresIndex');
        Route::post('store-feature', 'storeFeature');
        Route::post('update-feature/{id}', 'updateFeature');
        Route::delete('delete-feature/{id}', 'deleteFeature');
        Route::post('testimonials-index', 'testimonialsIndex');
        Route::post('store-testimonial', 'storeTestimonial');
        Route::post('update-testimonial/{id}', 'updateTestimonial');
        Route::post('approve-testimonial/{id}', 'approveTestimonial');
        Route::delete('delete-testimonial/{id}', 'deleteTestimonial');
        Route::post('sliders-index', 'slidersIndex');
        Route::post('store-slider', 'storeSlider');
        Route::post('update-slider/{id}', 'updateSlider');
        Route::delete('delete-slider/{id}', 'deleteSlider');
        Route::post('store-slider-image', 'storeSliderImage');
        Route::post('update-slider-image/{id}', 'updateSliderImage');
        Route::delete('delete-slider-image/{id}', 'deleteSliderImage');
        Route::post('faq-index', 'faqIndex');
        Route::post('store-faq', 'storeFaq');
        Route::post('update-faq/{id}', 'updateFaq');
        Route::delete('delete-faq/{id}', 'deleteFaq');
        Route::post('brands-index', 'brandsIndex');
        Route::post('store-brand', 'storeBrand');
        Route::post('update-brand/{id}', 'updateBrand');
        Route::delete('delete-brand/{id}', 'deleteBrand');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\WhatsAppController::class)->prefix('whats-app')->group(function () {
        Route::get('', 'index');
        Route::post('update', 'update');
    });

    Route::controller(\App\Http\Controllers\Api\Owner\WithdrawController::class)->prefix('withdraw')->group(function () {
        Route::post('withdraw-money', 'withdrawMoney');
        Route::post('withdraw-store', 'withdrawStore');
        Route::post('withdraw-preview', 'withdrawPreview');
        Route::post('withdraw-submit', 'withdrawSubmit');
        Route::post('withdraw-log', 'withdrawLog');
    });

});
