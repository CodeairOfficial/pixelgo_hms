<?php

use Illuminate\Support\Facades\Route;

Route::post('login', [\App\Http\Controllers\Api\Admin\Auth\LoginController::class, 'login']);


// E2E A9: auth:sanctum alone lets any Owner/User token read super-admin
// data — RequireAdminApi (admin.api) 403s every non-Admin tokenable.
Route::middleware(['auth:sanctum', 'admin.api'])->group(function () {
    Route::controller('AdminController')->group(function () {
        Route::get('dashboard', 'dashboard');
        Route::get('chart/deposit-withdraw', 'depositAndWithdrawReport');
        Route::get('chart/transaction', 'transactionReport');
        Route::get('profile', 'profile');
        Route::post('profile', 'profileUpdate');
        Route::get('password', 'password');
        Route::post('password', 'passwordUpdate');

        //Notification
        Route::get('notifications', 'notifications');
        Route::get('notification/read/{id}', 'notificationRead');
        Route::get('notifications/read-all', 'readAllNotification');
        Route::post('notifications/delete-all', 'deleteAllNotification');
        Route::post('notifications/delete-single/{id}', 'deleteSingleNotification');

        //Report Bugs
        Route::get('request-report', 'requestReport');
        Route::post('request-report', 'reportSubmit');

        Route::get('download-attachments/{file_hash}', 'downloadAttachment');
        
        // Popup Preferences
        Route::post('hide-cron-popup', 'hideCronPopup');
    Route::post('hide-changelog-popup', 'hideChangelogPopup');
    Route::post('changelog/hide-popup', 'hideChangelogPopup');
    });

    // Custom Domains
    Route::controller('AdminDomainController')->prefix('custom-domains')->group(function(){
        Route::get('/', 'index');
        Route::post('verify/{id}', 'verify');
        Route::post('status/{id}', 'updateStatus');
    });

    // Cloudflare Settings
    Route::controller('CloudflareController')->prefix('cloudflare-settings')->group(function(){
        Route::get('/', 'index');
        Route::post('update', 'update');
        Route::post('scan', 'scan');
    });

    // Theme Management
    Route::controller('TemplateController')->prefix('themes')->group(function(){
        Route::get('/', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::post('activate/{id}', 'activate');
        Route::post('deactivate/{id}', 'deactivate');
        Route::post('delete/{id}', 'delete');
    });

    // Plan Management
    Route::controller('PlanController')->prefix('plans')->group(function(){
        Route::get('/', 'index');
        Route::post('store', 'store');
        Route::post('update/{id}', 'update');
        Route::post('status/{id}', 'status');
    });

    Route::controller('FeatureController')->prefix('features')->group(function(){
        Route::get('/', 'index');
        Route::post('save', 'save');
        Route::get('history', 'history');
    });

    // Users Manager
    Route::controller('ManageUsersController')->prefix('users')->group(function () {
        Route::get('/', 'allUsers');
        Route::get('active', 'activeUsers');
        Route::get('banned', 'bannedUsers');
        Route::get('email-verified', 'emailVerifiedUsers');
        Route::get('email-unverified', 'emailUnverifiedUsers');
        Route::get('mobile-unverified', 'mobileUnverifiedUsers');
        Route::get('mobile-verified', 'mobileVerifiedUsers');
        Route::get('login-as-guest/{id}', 'loginAsGuest');

        Route::get('deleted', 'deletedUsers');
        Route::post('delete/{id}', 'deleteUser');
        Route::post('restore/{id}', 'restoreDeletedUser');

        Route::get('detail/{id}', 'detail');
        Route::post('update/{id}', 'update');
        Route::get('send-notification/{id}', 'showNotificationSingleForm');
        Route::post('send-notification/{id}', 'sendNotificationSingle');
        Route::post('status/{id}', 'status');

        Route::get('send-notification', 'showNotificationAllForm');
        Route::post('send-notification', 'sendNotificationAll');
        Route::get('list', 'list');
        Route::get('count-by-segment/{methodName}', 'countBySegment');
        Route::get('notification-log/{id}', 'notificationLog');
    });

    //manage vendor request
    Route::controller('VendorRequestController')->prefix('vendor')->group(function () {
        Route::get('request', 'vendorRequests');
        Route::get('vendor-request/detail/{id}', 'requestDetail');
        Route::post('request/reject/{id}', 'rejectRequest');
        Route::post('request/approve/{id}', 'approveRequest');
    });

    // Phase 8 (A5): per-vendor / per-outlet commission overrides.
    // Admin only (the controller 403s non-admin tokens); every change
    // writes an audit_logs row.
    Route::controller('CommissionOverrideController')->prefix('commission-overrides')->group(function () {
        Route::get('', 'index');
        Route::post('', 'store');
        Route::post('{id}/deactivate', 'deactivate');
    });

    // Owner Manager
    Route::controller('ManageOwnersController')->prefix('hotels')->group(function () {
        Route::get('all', 'allOwners');
        Route::get('active', 'activeOwners');
        Route::get('banned', 'bannedOwners');

        Route::get('detail/{id}', 'detail');
        Route::post('update/{id}', 'update');

        Route::get('setting/{id}', 'hotelSetting');
        Route::post('update-setting/{id}', 'updateHotelSetting');

        Route::get('send-notification/{id}', 'showNotificationSingleForm');
        Route::post('send-notification/{id}', 'sendNotificationSingle');

        Route::post('status/{id}', 'status');
        Route::post('add-sub-balance/{id}', 'addSubBalance');

        Route::get('send-notification', 'showNotificationAllForm');
        Route::post('send-notification', 'sendNotificationAll');
        Route::get('list', 'list');
        Route::get('count-by-segment/{methodName}', 'countBySegment');
        Route::get('notification-log/{id}', 'notificationLog');
        Route::post('feature/status/{id}', 'updateFeatureStatus');
        Route::post('delete/{id}', 'delete');
    });

    //Location Setting
    Route::name('location.')->group(function () {
        Route::controller('CountryController')->prefix('country')->group(function () {
            Route::get('all', 'all');
            Route::post('add/{id?}', 'add');
            Route::post('status/update/{id}', 'updateStatus');
        });

        Route::controller('CityController')->prefix('city')->group(function () {
            Route::get('', 'all');
            Route::post('add/{id?}', 'add');
        });

        Route::controller('LocationController')->prefix('location')->group(function () {
            Route::get('', 'all');
            Route::post('add/{id?}', 'add');
        });
    });

    Route::name('hotel.')->group(function () {
        //Amenity
        Route::controller('AmenitiesController')->prefix('amenities')->group(function () {
            Route::get('', 'index');
            Route::post('save/{id?}', 'save');
            Route::post('status/{id}', 'status');
        });

        //Facility
        Route::controller('FacilityController')->prefix('facility')->group(function () {
            Route::get('', 'index');
            Route::post('add/{id?}', 'add');
            Route::post('status/{id}', 'status');
        });

        //Bed Type
        Route::controller('BedTypeController')->prefix('bed')->group(function () {
            Route::get('', 'index');
            Route::post('save/{id?}', 'save');
        });
    });

    //ads management
    Route::controller('AdsController')->prefix('ads')->group(function () {
        Route::get('all', 'all');
        Route::post('add/{id?}', 'add');
        Route::post('delete/{id}', 'delete');
    });

    //Owner Request Form Setting
    Route::controller('OwnerFormController')->prefix('owner-form')->group(function () {
        Route::get('setting', 'setting');
        Route::post('setting', 'settingUpdate');
    });

    // Deposit Gateway
    Route::name('gateway.')->prefix('gateway')->group(function () {
        // Automatic Gateway
        Route::controller('AutomaticGatewayController')->prefix('automatic')->group(function () {
            Route::get('/', 'index');
            Route::get('edit/{alias}', 'edit');
            Route::post('update/{code}', 'update');
            Route::post('remove/{id}', 'remove');
            Route::post('status/{id}', 'status');
        });


        // Manual Methods
        Route::controller('ManualGatewayController')->prefix('manual')->group(function () {
            Route::get('/', 'index');
            Route::get('new', 'create');
            Route::post('new', 'store');
            Route::get('edit/{alias}', 'edit');
            Route::post('update/{id}', 'update');
            Route::post('status/{id}', 'status');
        });
    });


    // DEPOSIT SYSTEM
    Route::controller('DepositController')->prefix('deposit')->group(function () {
        Route::get('all/{user_id?}', 'deposit');
        Route::get('pending/{user_id?}', 'pending');
        Route::get('rejected/{user_id?}', 'rejected');
        Route::get('approved/{user_id?}', 'approved');
        Route::get('successful/{user_id?}', 'successful');
        Route::get('initiated/{user_id?}', 'initiated');
        Route::get('details/{id}', 'details');
        Route::post('reject', 'reject');
        Route::post('approve/{id}', 'approve');
    });


    // WITHDRAW SYSTEM
    Route::name('withdraw.')->prefix('withdraw')->group(function () {

        Route::controller('WithdrawalController')->group(function () {
            Route::get('pending/{user_id?}', 'pending');
            Route::get('approved/{user_id?}', 'approved');
            Route::get('rejected/{user_id?}', 'rejected');
            Route::get('all/{user_id?}', 'all');
            Route::get('details/{id}', 'details');
            Route::post('approve', 'approve');
            Route::post('reject', 'reject');
        });


        // Withdraw Method
        Route::controller('WithdrawMethodController')->prefix('method')->group(function () {
            Route::get('/', 'methods');
            Route::get('create', 'create');
            Route::post('create', 'store');
            Route::get('edit/{id}', 'edit');
            Route::post('edit/{id}', 'update');
            Route::post('status/{id}', 'status');
        });
    });

    // Report
    Route::controller('ReportController')->prefix('report')->group(function () {
        Route::get('transaction/{user_id?}', 'transaction');
        Route::get('login/history', 'loginHistory');
        Route::get('login/ipHistory/{ip}', 'loginIpHistory');
        Route::get('notification/history', 'notificationHistory');

        Route::get('login/owner/history', 'ownerLoginHistory');
        Route::get('login/owner/ipHistory/{ip}', 'ownerLoginIpHistory');

        Route::get('email/detail/{id}', 'emailDetails');
    });

    // GST Reports
    Route::controller(\App\Http\Controllers\Api\Admin\GstReportController::class)->prefix('gst/report')->group(function () {
        Route::get('gstr1', 'gstr1');
        Route::get('gstr3b', 'gstr3b');
        Route::get('gstr9', 'gstr9');
        Route::get('gstr9c', 'gstr9c');
        Route::get('gstr8', 'gstr8');
        Route::get('gstr7', 'gstr7');
        Route::get('gstr5a', 'gstr5a');
    });


    // Admin Support
    Route::controller('SupportTicketController')->prefix('ticket')->group(function () {
        Route::get('/', 'tickets');
        Route::get('pending', 'pendingTicket');
        Route::get('closed', 'closedTicket');
        Route::get('answered', 'answeredTicket');
        Route::get('view/{id}', 'ticketReply');
        Route::post('reply/{id}', 'replyTicket');
        Route::post('close/{id}', 'closeTicket');
        Route::get('download/{attachment_id}', 'ticketDownload');
        Route::post('delete/{id}', 'ticketDelete');
    });


    // Language Manager
    Route::controller('LanguageController')->prefix('language')->group(function () {
        Route::get('/', 'langManage');
        Route::post('/', 'langStore');
        Route::post('delete/{id}', 'langDelete');
        Route::post('update/{id}', 'langUpdate');
        Route::get('edit/{id}', 'langEdit');
        Route::post('import', 'langImport');
        Route::post('store/key/{id}', 'storeLanguageJson');
        Route::post('delete/key/{id}', 'deleteLanguageJson');
        Route::post('update/key/{id}', 'updateLanguageJson');
        Route::get('get-keys', 'getKeys');
    });

    Route::controller('GeneralSettingController')->group(function () {

        Route::get('system-setting', 'systemSetting');

        // General Setting
        Route::get('general-setting', 'general');
        Route::post('general-setting', 'generalUpdate');
        Route::get('newsletter/settings', 'newsletterSettings');
        Route::post('newsletter/settings', 'newsletterSettingsUpdate');
        
        // Printer detection route
        Route::post('printer/detect', 'PrinterController@detectPrinters');

        Route::get('setting/social/credentials', 'socialiteCredentials');
        Route::post('setting/social/credentials/update/{key}', 'updateSocialiteCredential');
        Route::post('setting/social/credentials/status/{key}', 'updateSocialiteCredentialStatus');

        //configuration
        Route::get('setting/system-configuration', 'systemConfiguration');
        Route::post('setting/system-configuration', 'systemConfigurationSubmit');

        // Logo-Icon
        Route::get('setting/logo-icon', 'logoIcon');
        Route::post('setting/logo-icon', 'logoIconUpdate');

        //Custom CSS
        Route::get('custom-css', 'customCss');
        Route::post('custom-css', 'customCssSubmit');

        Route::get('sitemap', 'sitemap');
        Route::post('sitemap', 'sitemapSubmit');

        Route::get('robot', 'robot');
        Route::post('robot', 'robotSubmit');

        //Cookie
        Route::get('cookie', 'cookie');
        Route::post('cookie', 'cookieSubmit');

        //maintenance_mode
        Route::get('maintenance-mode', 'maintenanceMode');
        Route::post('maintenance-mode', 'maintenanceModeSubmit');
    });




    Route::controller('CronConfigurationController')->prefix('cron')->group(function () {
        Route::get('index', 'cronJobs');
        Route::post('store', 'cronJobStore');
        Route::post('update', 'cronJobUpdate');
        Route::post('delete/{id}', 'cronJobDelete');
        Route::get('schedule', 'schedule');
        Route::post('schedule/store', 'scheduleStore');
        Route::post('schedule/status/{id}', 'scheduleStatus');
        Route::get('schedule/pause/{id}', 'schedulePause');
        Route::get('schedule/logs/{id}', 'scheduleLogs');
        Route::post('schedule/log/resolved/{id}', 'scheduleLogResolved');
        Route::post('schedule/log/flush/{id}', 'logFlush');
    });

    //Notification Setting
    Route::name('setting.notification.')->controller('NotificationController')->prefix('notification')->group(function () {
        //Template Setting
        Route::get('global/email', 'globalEmail');
        Route::post('global/email/update', 'globalEmailUpdate');

        Route::get('global/sms', 'globalSms');
        Route::post('global/sms/update', 'globalSmsUpdate');

        Route::get('global/push', 'globalPush');
        Route::post('global/push/update', 'globalPushUpdate');

        Route::get('templates', 'templates');
        Route::get('template/edit/{type}/{id}', 'templateEdit');
        Route::post('template/update/{type}/{id}', 'templateUpdate');

        //Email Setting
        Route::get('email/setting', 'emailSetting');
        Route::post('email/setting', 'emailSettingUpdate');
        Route::post('email/test', 'emailTest');

        //SMS Setting
        Route::get('sms/setting', 'smsSetting');
        Route::post('sms/setting', 'smsSettingUpdate');
        Route::post('sms/test', 'smsTest');

        Route::get('notification/push/setting', 'pushSetting');
        Route::post('notification/push/setting', 'pushSettingUpdate');
        Route::post('notification/push/setting/upload', 'pushSettingUpload');
        Route::get('notification/push/setting/download', 'pushSettingDownload');
        Route::post('update-fcm-token', 'updateFcmToken');
    });

    // Plugin
    Route::controller('ExtensionController')->prefix('extensions')->group(function () {
        Route::get('/', 'index');
        Route::post('update/{id}', 'update');
        Route::post('status/{id}', 'status');
    });


    //System Information
    Route::controller('SystemController')->prefix('system')->group(function () {
        Route::get('info', 'systemInfo');
        Route::get('server-info', 'systemServerInfo');
        Route::get('optimize', 'optimize');
        Route::get('optimize-clear', 'optimizeClear');
        Route::get('system-update', 'systemUpdate');
        Route::post('system-update', 'systemUpdateProcess');
        Route::get('system-update/log', 'systemUpdateLog');
    });


    // Changelog Management
    Route::controller('ChangelogController')->prefix('changelog')->group(function () {
        Route::get('/', 'index');
        Route::get('create', 'create');
        Route::post('store', 'store');
        Route::get('show/{version}', 'show');
        Route::get('edit/{version}', 'edit');
        Route::put('update/{version}', 'update');
        Route::delete('delete/{id}', 'destroy');
        Route::get('statistics', 'statistics');
        Route::post('mark-viewed', 'markAsViewed');
        Route::get('unviewed', 'getUnviewed');
    });

    // SEO
    Route::get('seo', 'FrontendController@seoEdit');
    Route::post('seo', 'FrontendController@seoUpdate');


    // Frontend
    Route::name('frontend.')->prefix('frontend')->group(function () {

        Route::controller('FrontendController')->group(function () {
            Route::get('index', 'index');
            Route::get('templates', 'templates');
            Route::post('templates', 'templatesActive');
            Route::get('frontend-sections/{key?}', 'frontendSections');
            Route::post('frontend-content/{key}', 'frontendContent');
            Route::get('frontend-element/{key}/{id?}', 'frontendElement');
            Route::get('frontend-slug-check/{key}/{id?}', 'frontendElementSlugCheck');
            Route::get('frontend-element-seo/{key}/{id}', 'frontendSeo');
            Route::post('frontend-element-seo/{key}/{id}', 'frontendSeoUpdate');
            Route::post('remove/{id}', 'remove');
        });

        // Page Builder
        Route::controller('PageBuilderController')->group(function () {
            Route::get('manage-pages', 'managePages');
            Route::get('manage-pages/check-slug/{id?}', 'checkSlug');
            Route::post('manage-pages', 'managePagesSave');
            Route::post('manage-pages/update', 'managePagesUpdate');
            Route::post('manage-pages/delete/{id}', 'managePagesDelete');
            Route::get('manage-section/{id}', 'manageSection');
            Route::post('manage-section/{id}', 'manageSectionUpdate');

            Route::get('manage-seo/{id}', 'manageSeo');
            Route::post('manage-seo/{id}', 'manageSeoStore');
        });
    });

    // KYC Admin Routes
    Route::controller('KycController')->prefix('kyc')->group(function () {
        Route::get('pending', 'pending');
        Route::get('approved', 'approved');
        Route::get('rejected', 'rejected');
        Route::post('approve/{id}', 'approve');
        Route::post('reject/{id}', 'reject');
    });
});
