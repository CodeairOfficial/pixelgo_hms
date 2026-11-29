<?php

use Illuminate\Support\Facades\Route;


Route::namespace('Auth')->group(function () {
    Route::middleware('admin.guest')->group(function () {
        Route::controller('LoginController')->group(function () {
            Route::get('/', 'showLoginForm')->name('login');
            Route::post('/', 'login')->name('login.submit');
            Route::get('logout', 'logout')->middleware('admin')->withoutMiddleware('admin.guest')->name('logout');
        });

        // Admin Password Reset
        Route::controller('ForgotPasswordController')->prefix('password')->name('password.')->group(function () {
            Route::get('reset', 'showLinkRequestForm')->name('reset');
            Route::post('reset', 'sendResetCodeEmail');
            Route::get('code-verify', 'codeVerify')->name('code.verify');
            Route::post('verify-code', 'verifyCode')->name('verify.code');
        });

        Route::controller('ResetPasswordController')->group(function () {
            Route::get('password/reset/{token}', 'showResetForm')->name('password.reset.form');
            Route::post('password/reset/change', 'reset')->name('password.change');
        });
    });
});

Route::middleware('admin')->group(function () {
    Route::controller('AdminController')->group(function () {
        Route::match(['get', 'post'], 'switch-mode', 'switchMode')->name('switch.mode');
        Route::get('dashboard', 'dashboard')->name('dashboard');
        Route::get('chart/deposit-withdraw', 'depositAndWithdrawReport')->name('chart.deposit.withdraw');
        Route::get('chart/transaction', 'transactionReport')->name('chart.transaction');
        Route::get('profile', 'profile')->name('profile');
        Route::post('profile', 'profileUpdate')->name('profile.update');
        Route::get('password', 'password')->name('password');
        Route::post('password', 'passwordUpdate')->name('password.update');

        //Notification
        Route::get('notifications', 'notifications')->name('notifications');
        Route::get('notification/read/{id}', 'notificationRead')->name('notification.read');
        Route::get('notifications/read-all', 'readAllNotification')->name('notifications.read.all');
        Route::post('notifications/delete-all', 'deleteAllNotification')->name('notifications.delete.all');
        Route::post('notifications/delete-single/{id}', 'deleteSingleNotification')->name('notifications.delete.single');

        //Report Bugs
        Route::get('request-report', 'requestReport')->name('request.report');
        Route::post('request-report', 'reportSubmit');

        Route::get('download-attachments/{file_hash}', 'downloadAttachment')->name('download.attachment');
        
        // Popup Preferences
        Route::post('hide-cron-popup', 'hideCronPopup')->name('hide.cron.popup');
    Route::post('hide-changelog-popup', 'hideChangelogPopup')->name('hide.changelog.popup');
    Route::post('changelog/hide-popup', 'hideChangelogPopup')->name('changelog.hide-popup');
    });

    // Custom Domains
    Route::controller('AdminDomainController')->prefix('custom-domains')->name('domains.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::post('verify/{id}', 'verify')->name('verify');
        Route::post('status/{id}', 'updateStatus')->name('status');
    });

    // Cloudflare Settings
    Route::controller('CloudflareController')->prefix('cloudflare-settings')->name('cloudflare.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::post('update', 'update')->name('update');
        Route::post('scan', 'scan')->name('scan');
    });

    // Theme Management
    Route::controller('TemplateController')->prefix('themes')->name('templates.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::post('store', 'store')->name('store');
        Route::post('update/{id}', 'update')->name('update');
        Route::post('activate/{id}', 'activate')->name('activate');
        Route::post('deactivate/{id}', 'deactivate')->name('deactivate');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    // Subscriber List
    Route::controller('OwnerSubscriptionController')->prefix('subscribers')->name('subscribers.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::post('notify', 'notifyVendor')->name('notify');
        Route::post('assign', 'assignPlan')->name('assign');
    });
    Route::controller('BusinessPlanController')->prefix('business-plans')->name('business-plans.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::post('store', 'store')->name('store');
        Route::post('update/{id}', 'update')->name('update');
        Route::post('status/{id}', 'status')->name('status');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    Route::controller('FeatureController')->prefix('features')->name('features.')->group(function(){
        Route::get('/', 'index')->name('index');
        Route::post('save', 'save')->name('save');
        Route::get('history', 'history')->name('history');
    });

    // Users Manager
    Route::controller('ManageUsersController')->name('users.')->prefix('users')->group(function () {
        Route::get('/', 'allUsers')->name('all');
        Route::get('active', 'activeUsers')->name('active');
        Route::get('banned', 'bannedUsers')->name('banned');
        Route::get('email-verified', 'emailVerifiedUsers')->name('email.verified');
        Route::get('email-unverified', 'emailUnverifiedUsers')->name('email.unverified');
        Route::get('mobile-unverified', 'mobileUnverifiedUsers')->name('mobile.unverified');
        Route::get('mobile-verified', 'mobileVerifiedUsers')->name('mobile.verified');
        Route::get('login-as-guest/{id}', 'loginAsGuest')->name('login.as.guest');

        Route::get('deleted', 'deletedUsers')->name('deleted');
        Route::post('delete/{id}', 'deleteUser')->name('delete');
        Route::post('restore/{id}', 'restoreDeletedUser')->name('restore');

        Route::get('detail/{id}', 'detail')->name('detail');
        Route::get('analytics/{id}', 'analytics')->name('analytics');
        Route::post('update/{id}', 'update')->name('update');
        Route::get('send-notification/{id}', 'showNotificationSingleForm')->name('notification.single');
        Route::post('send-notification/{id}', 'sendNotificationSingle')->name('notification.single.send');
        Route::get('login/{id}', 'login')->name('login');
        Route::post('status/{id}', 'status')->name('status');

        Route::get('send-notification', 'showNotificationAllForm')->name('notification.all');
        Route::post('send-notification', 'sendNotificationAll')->name('notification.all.send');
        Route::get('list', 'list')->name('list');
        Route::get('count-by-segment/{methodName}', 'countBySegment')->name('segment.count');
        Route::get('notification-log/{id}', 'notificationLog')->name('notification.log');
    });

        // Vendor Request
        Route::controller('VendorRequestController')->group(function () {
             Route::get('vendor-requests', 'index')->name('vendor.request');
             Route::get('vendor-requests/detail/{id}', 'detail')->name('vendor.request.detail');
             Route::post('vendor-requests/approve/{id}', 'approve')->name('vendor.request.approve');
             Route::post('vendor-requests/reject/{id}', 'reject')->name('vendor.request.reject');
        });

        // Reseller Management
        Route::controller('ManageResellersController')->prefix('resellers')->name('resellers.')->group(function () {
            Route::get('all', 'allResellers')->name('all');
            Route::get('active', 'activeResellers')->name('active');
            Route::get('banned', 'bannedResellers')->name('banned');
            Route::get('detail/{id}', 'detail')->name('detail');
            Route::post('update/{id}', 'update')->name('update');
            Route::post('add-sub-balance/{id}', 'addSubBalance')->name('add.sub.balance');
            Route::get('send-notification/{id}', 'showNotificationSingleForm')->name('notification.single');
            Route::post('send-notification/{id}', 'sendNotificationSingle');
            Route::get('login/history/{id}', 'loginHistory')->name('login.history');
            Route::get('login/ipHistory/{ip}', 'loginIpHistory')->name('login.ipHistory');
            Route::get('login/{id}', 'login')->name('login');

            Route::get('withdraw/pending', 'pendingWithdrawals')->name('withdraw.pending');
            Route::get('withdraw/history', 'withdrawalHistory')->name('withdraw.history');
            Route::get('withdraw/details/{id}', 'withdrawalDetails')->name('withdraw.details');
            Route::post('withdraw/approve/{id}', 'approveWithdrawal')->name('withdraw.approve');
            Route::post('withdraw/reject/{id}', 'rejectWithdrawal')->name('withdraw.reject');
        });

    // Owner Manager
    Route::controller('ManageOwnersController')->name('owners.')->prefix('hotels')->group(function () {
        Route::get('all', 'allOwners')->name('all');
        Route::get('active', 'activeOwners')->name('active');
        Route::get('banned', 'bannedOwners')->name('banned');

        Route::get('detail/{id}', 'detail')->name('detail');
        Route::get('analytics/{id}', 'analytics')->name('analytics');
        Route::post('update/{id}', 'update')->name('update');

        Route::get('setting/{id}', 'hotelSetting')->name('hotel.setting');
        Route::post('update-setting/{id}', 'updateHotelSetting')->name('hotel.setting.update');

        Route::get('send-notification/{id}', 'showNotificationSingleForm')->name('notification.single');
        Route::post('send-notification/{id}', 'sendNotificationSingle')->name('notification.single.send');

        Route::get('login/{id}', 'login')->name('login');
        Route::post('status/{id}', 'status')->name('status');
        Route::post('add-sub-balance/{id}', 'addSubBalance')->name('add.sub.balance');
        Route::post('password/{id}', 'passwordUpdate')->name('password.update');

        Route::get('send-notification', 'showNotificationAllForm')->name('notification.all');
        Route::post('send-notification', 'sendNotificationAll')->name('notification.all.send');
        Route::get('list', 'list')->name('list');
        Route::get('count-by-segment/{methodName}', 'countBySegment')->name('segment.count');
        Route::get('notification-log/{id}', 'notificationLog')->name('notification.log');
        Route::post('feature/status/{id}', 'updateFeatureStatus')->name('feature.status.update');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    //Location Setting
    Route::name('location.')->group(function () {
        Route::controller('CountryController')->name('country.')->prefix('country')->group(function () {
            Route::get('all', 'all')->name('all');
            Route::post('add/{id?}', 'add')->name('add');
            Route::post('status/update/{id}', 'updateStatus')->name('status.update');
        });

        Route::controller('CityController')->name('city.')->prefix('city')->group(function () {
            Route::get('', 'all')->name('all');
            Route::post('add/{id?}', 'add')->name('add');
        });

        Route::controller('LocationController')->prefix('location')->group(function () {
            Route::get('', 'all')->name('all');
            Route::post('add/{id?}', 'add')->name('add');
        });
    });

    Route::name('hotel.')->group(function () {
        //Amenity
        Route::controller('AmenitiesController')->name('amenity.')->prefix('amenities')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
            Route::post('status/{id}', 'status')->name('status');
        });

        //Facility
        Route::controller('FacilityController')->name('facility.')->prefix('facility')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('add/{id?}', 'add')->name('add');
            Route::post('status/{id}', 'status')->name('status');
        });

        //Bed Type
        Route::controller('BedTypeController')->name('bed.')->prefix('bed')->group(function () {
            Route::get('', 'index')->name('all');
            Route::post('save/{id?}', 'save')->name('save');
        });
    });

    //ads management
    Route::controller('AdsController')->name('ads.')->prefix('ads')->group(function () {
        Route::get('all', 'all')->name('all');
        Route::post('add/{id?}', 'add')->name('add');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    //Owner Request Form Setting
    Route::controller('OwnerFormController')->prefix('owner-form')->group(function () {
        Route::get('setting', 'setting')->name('owner.form.setting');
        Route::post('setting', 'settingUpdate');
    });

    // Deposit Gateway
    Route::name('gateway.')->prefix('gateway')->group(function () {
        // Automatic Gateway
        Route::controller('AutomaticGatewayController')->prefix('automatic')->name('automatic.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('edit/{alias}', 'edit')->name('edit');
            Route::post('update/{code}', 'update')->name('update');
            Route::post('remove/{id}', 'remove')->name('remove');
            Route::post('status/{id}', 'status')->name('status');
        });


        // Manual Methods
        Route::controller('ManualGatewayController')->prefix('manual')->name('manual.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('new', 'create')->name('create');
            Route::post('new', 'store')->name('store');
            Route::get('edit/{alias}', 'edit')->name('edit');
            Route::post('update/{id}', 'update')->name('update');
            Route::post('status/{id}', 'status')->name('status');
        });
    });


    // DEPOSIT SYSTEM
    Route::controller('DepositController')->prefix('deposit')->name('deposit.')->group(function () {
        Route::get('all/{user_id?}', 'deposit')->name('list');
        Route::get('pending/{user_id?}', 'pending')->name('pending');
        Route::get('rejected/{user_id?}', 'rejected')->name('rejected');
        Route::get('approved/{user_id?}', 'approved')->name('approved');
        Route::get('successful/{user_id?}', 'successful')->name('successful');
        Route::get('initiated/{user_id?}', 'initiated')->name('initiated');
        Route::get('details/{id}', 'details')->name('details');
        Route::post('reject', 'reject')->name('reject');
        Route::post('approve/{id}', 'approve')->name('approve');
    });


    // VENDOR PAYOUTS (RazorpayX, Phase 4): one list page + one retry action.
    Route::controller('VendorPayoutController')->prefix('payouts')->name('payouts.')->group(function () {
        Route::get('/', 'index')->name('list');
        Route::post('retry/{id}', 'retry')->name('retry');
    });


    // WITHDRAW SYSTEM
    Route::name('withdraw.')->prefix('withdraw')->group(function () {

        Route::controller('WithdrawalController')->name('data.')->group(function () {
            Route::get('pending/{user_id?}', 'pending')->name('pending');
            Route::get('approved/{user_id?}', 'approved')->name('approved');
            Route::get('rejected/{user_id?}', 'rejected')->name('rejected');
            Route::get('all/{user_id?}', 'all')->name('all');
            Route::get('details/{id}', 'details')->name('details');
            Route::post('approve', 'approve')->name('approve');
            Route::post('reject', 'reject')->name('reject');
        });


        // Withdraw Method
        Route::controller('WithdrawMethodController')->prefix('method')->name('method.')->group(function () {
            Route::get('/', 'methods')->name('index');
            Route::get('create', 'create')->name('create');
            Route::post('create', 'store')->name('store');
            Route::get('edit/{id}', 'edit')->name('edit');
            Route::post('edit/{id}', 'update')->name('update');
            Route::post('status/{id}', 'status')->name('status');
        });
    });

    // Report
    Route::controller('ReportController')->prefix('report')->name('report.')->group(function () {
        Route::get('transaction/{user_id?}', 'transaction')->name('transaction');
        Route::get('login/history', 'loginHistory')->name('login.history');
        Route::get('login/ipHistory/{ip}', 'loginIpHistory')->name('login.ipHistory');
        Route::get('notification/history', 'notificationHistory')->name('notification.history');

        Route::get('login/owner/history', 'ownerLoginHistory')->name('owner.login.history');
        Route::get('login/owner/ipHistory/{ip}', 'ownerLoginIpHistory')->name('owner.login.ipHistory');

        Route::get('email/detail/{id}', 'emailDetails')->name('email.details');
    });

    // GST Reports
    Route::controller('GstReportController')->prefix('gst/report')->name('gst.report.')->group(function () {
        Route::get('gstr1', 'gstr1')->name('gstr1');
        Route::get('gstr3b', 'gstr3b')->name('gstr3b');
        Route::get('gstr9', 'gstr9')->name('gstr9');
        Route::get('gstr9c', 'gstr9c')->name('gstr9c');
        Route::get('gstr8', 'gstr8')->name('gstr8');
        Route::get('gstr7', 'gstr7')->name('gstr7');
        Route::get('gstr5a', 'gstr5a')->name('gstr5a');
    });


    // Admin Support
    Route::controller('SupportTicketController')->prefix('ticket')->name('ticket.')->group(function () {
        Route::get('/', 'tickets')->name('index');
        Route::get('pending', 'pendingTicket')->name('pending');
        Route::get('closed', 'closedTicket')->name('closed');
        Route::get('answered', 'answeredTicket')->name('answered');
        Route::get('export', 'export')->name('export');
        Route::get('view/{id}', 'ticketReply')->name('view');
        Route::post('reply/{id}', 'replyTicket')->name('reply');
        Route::post('close/{id}', 'closeTicket')->name('close');
        Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
        Route::post('delete/{id}', 'ticketDelete')->name('delete');
    });

    Route::controller('ContactSubmissionController')->prefix('contact-submissions')->name('contact.submissions.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('detail/{id}', 'detail')->name('detail');
        Route::post('reply/{id}', 'reply')->name('reply');
        Route::match(['get', 'post'], 'delete/{id}', 'delete')->name('delete');
    });

    Route::controller('DemoRequestController')->prefix('demo-requests')->name('demo.requests.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('detail/{id}', 'detail')->name('detail');
        Route::post('reply/{id}', 'reply')->name('reply');
        Route::match(['get', 'post'], 'delete/{id}', 'delete')->name('delete');
    });

    Route::controller('DemoRequestController')->prefix('demo-requests')->name('demo.requests.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('detail/{id}', 'detail')->name('detail');
        Route::post('reply/{id}', 'reply')->name('reply');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    Route::controller('BlogController')->prefix('blog')->name('blog.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('edit/{id}', 'edit')->name('edit');
        Route::post('update/{id}', 'update')->name('update');
        Route::post('toggle-status/{id}', 'toggleStatus')->name('toggleStatus');
        Route::post('delete/{id}', 'delete')->name('delete');
    });

    Route::controller('SiteNewsletterSubscriberController')->prefix('newsletter-subscribers')->name('newsletter.subscribers.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('export', 'export')->name('export');
        Route::post('toggle/{id}', 'toggle')->name('toggle');
        Route::post('delete/{id}', 'delete')->name('delete');
    });


    // Language Manager
    Route::controller('LanguageController')->prefix('language')->name('language.')->group(function () {
        Route::get('/', 'langManage')->name('manage');
        Route::post('/', 'langStore')->name('manage.store');
        Route::post('delete/{id}', 'langDelete')->name('manage.delete');
        Route::post('update/{id}', 'langUpdate')->name('manage.update');
        Route::get('edit/{id}', 'langEdit')->name('key');
        Route::post('import', 'langImport')->name('import.lang');
        Route::post('store/key/{id}', 'storeLanguageJson')->name('store.key');
        Route::post('delete/key/{id}', 'deleteLanguageJson')->name('delete.key');
        Route::post('update/key/{id}', 'updateLanguageJson')->name('update.key');
        Route::get('get-keys', 'getKeys')->name('get.key');
    });

    Route::controller('GeneralSettingController')->group(function () {

        Route::get('system-setting', 'systemSetting')->name('setting.system');

        // General Setting
        Route::get('general-setting', 'general')->name('setting.general');
        Route::post('general-setting', 'generalUpdate');

        // Channex Setting
        Route::get('setting/channel-manager', 'channexSetting')->name('setting.channex');
        Route::post('setting/channel-manager', 'channexSettingUpdate');
        
        // Printer detection route
        Route::post('printer/detect', 'PrinterController@detectPrinters')->name('printer.detect');

        Route::get('setting/social/credentials', 'socialiteCredentials')->name('setting.socialite.credentials');
        Route::post('setting/social/credentials/update/{key}', 'updateSocialiteCredential')->name('setting.socialite.credentials.update');
        Route::post('setting/social/credentials/status/{key}', 'updateSocialiteCredentialStatus')->name('setting.socialite.credentials.status.update');

        //configuration
        Route::get('setting/system-configuration', 'systemConfiguration')->name('setting.system.configuration');
        Route::post('setting/system-configuration', 'systemConfigurationSubmit');

        // Logo-Icon
        Route::get('setting/logo-icon', 'logoIcon')->name('setting.logo.icon');
        Route::post('setting/logo-icon', 'logoIconUpdate')->name('setting.logo.icon');

        //Custom CSS
        Route::get('custom-css', 'customCss')->name('setting.custom.css');
        Route::post('custom-css', 'customCssSubmit');

        Route::get('sitemap', 'sitemap')->name('setting.sitemap');
        Route::post('sitemap', 'sitemapSubmit');

        Route::get('robot', 'robot')->name('setting.robot');
        Route::post('robot', 'robotSubmit');

        //Cookie
        Route::get('cookie', 'cookie')->name('setting.cookie');
        Route::post('cookie', 'cookieSubmit');

        // PWA Configuration
        Route::controller('PwaSettingController')->prefix('setting/pwa')->name('setting.pwa.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('update', 'update')->name('update');
        });

        //maintenance_mode
        Route::get('maintenance-mode', 'maintenanceMode')->name('maintenance.mode');
        Route::post('maintenance-mode', 'maintenanceModeSubmit');
    });




    Route::controller('CronConfigurationController')->name('cron.')->prefix('cron')->group(function () {
        Route::get('index', 'cronJobs')->name('index');
        Route::post('store', 'cronJobStore')->name('store');
        Route::post('update', 'cronJobUpdate')->name('update');
        Route::post('delete/{id}', 'cronJobDelete')->name('delete');
        Route::get('schedule', 'schedule')->name('schedule');
        Route::post('schedule/store', 'scheduleStore')->name('schedule.store');
        Route::post('schedule/status/{id}', 'scheduleStatus')->name('schedule.status');
        Route::get('schedule/pause/{id}', 'schedulePause')->name('schedule.pause');
        Route::get('schedule/logs/{id}', 'scheduleLogs')->name('schedule.logs');
        Route::post('schedule/log/resolved/{id}', 'scheduleLogResolved')->name('schedule.log.resolved');
        Route::post('schedule/log/flush/{id}', 'logFlush')->name('log.flush');
    });

    //Notification Setting
    Route::name('setting.notification.')->controller('NotificationController')->prefix('notification')->group(function () {
        //Template Setting
        Route::get('global/email', 'globalEmail')->name('global.email');
        Route::post('global/email/update', 'globalEmailUpdate')->name('global.email.update');

        Route::get('global/sms', 'globalSms')->name('global.sms');
        Route::post('global/sms/update', 'globalSmsUpdate')->name('global.sms.update');

        Route::get('global/push', 'globalPush')->name('global.push');
        Route::post('global/push/update', 'globalPushUpdate')->name('global.push.update');

        Route::get('templates', 'templates')->name('templates');
        Route::get('template/edit/{type}/{id}', 'templateEdit')->name('template.edit');
        Route::post('template/update/{type}/{id}', 'templateUpdate')->name('template.update');

        //Email Setting
        Route::get('email/setting', 'emailSetting')->name('email');
        Route::post('email/setting', 'emailSettingUpdate');
        Route::post('email/test', 'emailTest')->name('email.test');

        //SMS Setting
        Route::get('sms/setting', 'smsSetting')->name('sms');
        Route::post('sms/setting', 'smsSettingUpdate');
        Route::post('sms/test', 'smsTest')->name('sms.test');

        //WhatsApp Setting
        Route::get('global/whatsapp', 'globalWhatsapp')->name('global.whatsapp');
        Route::post('global/whatsapp/update', 'globalWhatsappUpdate')->name('global.whatsapp.update');
        Route::get('whatsapp/setting', 'whatsappSetting')->name('whatsapp');
        Route::post('whatsapp/setting', 'whatsappSettingUpdate');
        Route::post('whatsapp/test', 'whatsappTest')->name('whatsapp.test');

        Route::get('notification/push/setting', 'pushSetting')->name('push');
        Route::post('notification/push/setting', 'pushSettingUpdate');
        Route::post('notification/push/setting/upload', 'pushSettingUpload')->name('push.upload');
        Route::get('notification/push/setting/download', 'pushSettingDownload')->name('push.download');
    });

    // Plugin
    Route::controller('ExtensionController')->prefix('extensions')->name('extensions.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('update/{id}', 'update')->name('update');
        Route::post('status/{id}', 'status')->name('status');
    });


    //System Information
    Route::controller('SystemController')->name('system.')->prefix('system')->group(function () {
        Route::get('info', 'systemInfo')->name('info');
        Route::get('server-info', 'systemServerInfo')->name('server.info');
        Route::get('optimize', 'optimize')->name('optimize');
        Route::get('optimize-clear', 'optimizeClear')->name('optimize.clear');
        Route::get('system-update', 'systemUpdate')->name('update');
        Route::post('system-update', 'systemUpdateProcess')->name('update.process');
        Route::get('system-update/log', 'systemUpdateLog')->name('update.log');
    });


    // Changelog Management
    Route::controller('ChangelogController')->name('changelog.')->prefix('changelog')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('store', 'store')->name('store');
        Route::get('show/{version}', 'show')->name('show');
        Route::get('edit/{version}', 'edit')->name('edit');
        Route::put('update/{version}', 'update')->name('update');
        Route::delete('delete/{id}', 'destroy')->name('destroy');
        Route::get('statistics', 'statistics')->name('statistics');
        Route::post('mark-viewed', 'markAsViewed')->name('mark-viewed');
        Route::get('unviewed', 'getUnviewed')->name('unviewed');
        Route::post('toggle-popup/{id}', 'togglePopup')->name('toggle-popup');
    });

    // SEO
    Route::get('seo', 'FrontendController@seoEdit')->name('seo');
    Route::post('seo', 'FrontendController@seoUpdate')->name('seo.update');


    // Frontend
    Route::name('frontend.')->prefix('frontend')->group(function () {

        Route::controller('FrontendController')->group(function () {
            Route::get('index', 'index')->name('index');
            Route::get('templates', 'templates')->name('templates');
            Route::post('templates', 'templatesActive')->name('templates.active');
            Route::get('frontend-sections/{key?}', 'frontendSections')->name('sections');
            Route::post('frontend-content/{key}', 'frontendContent')->name('sections.content');
            Route::get('frontend-element/{key}/{id?}', 'frontendElement')->name('sections.element');
            Route::get('frontend-slug-check/{key}/{id?}', 'frontendElementSlugCheck')->name('sections.element.slug.check');
            Route::get('frontend-element-seo/{key}/{id}', 'frontendSeo')->name('sections.element.seo');
            Route::post('frontend-element-seo/{key}/{id}', 'frontendSeoUpdate');
            Route::post('remove/{id}', 'remove')->name('remove');
        });

        // Page Builder
        Route::controller('PageBuilderController')->group(function () {
            Route::get('manage-pages', 'managePages')->name('manage.pages');
            Route::get('manage-pages/check-slug/{id?}', 'checkSlug')->name('manage.pages.check.slug');
            Route::post('manage-pages', 'managePagesSave')->name('manage.pages.save');
            Route::post('manage-pages/update', 'managePagesUpdate')->name('manage.pages.update');
            Route::post('manage-pages/delete/{id}', 'managePagesDelete')->name('manage.pages.delete');
            Route::get('manage-section/{id}', 'manageSection')->name('manage.section');
            Route::post('manage-section/{id}', 'manageSectionUpdate')->name('manage.section.update');

            Route::get('manage-seo/{id}', 'manageSeo')->name('manage.pages.seo');
            Route::post('manage-seo/{id}', 'manageSeoStore');
        });

        // Performance Monitoring
        Route::controller('PerformanceController')->prefix('performance')->name('performance.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('metrics', 'getMetrics')->name('metrics');
            Route::get('slow-queries', 'getSlowQueries')->name('slow-queries');
            Route::get('optimization-suggestions', 'getOptimizationSuggestions')->name('optimization-suggestions');
            Route::post('clear-cache', 'clearCache')->name('clear-cache');
            Route::get('enable-logging', 'enableQueryLogging')->name('enable-logging');
            Route::get('disable-logging', 'disableQueryLogging')->name('disable-logging');
            Route::get('query-log', 'getQueryLog')->name('query-log');
            Route::get('generate-report', 'generateReport')->name('generate-report');
            Route::get('test-redis', 'testRedisConnection')->name('test-redis');
            Route::get('cache-stats', 'getCacheStats')->name('cache-stats');
        });

        // Login as Guest
        Route::controller(\App\Http\Controllers\Admin\LoginAsGuestController::class)->prefix('guests')->name('guests.')->group(function () {
            Route::get('selector', 'guestSelector')->name('selector');
            Route::get('login-as/{guestId}', 'loginAsGuest')->name('login.as');
        });

    });

    // Demo Data Management (outside frontend prefix)
    Route::controller('AdminController')->prefix('demo-data')->name('demo.data.')->group(function () {
        Route::get('/', 'demoDataPage')->name('page');
        Route::post('handle', 'handleDemoData')->name('handle');
    });
});
