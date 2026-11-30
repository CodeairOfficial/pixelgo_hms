<?php

namespace App\Providers;

use App\Constants\Status;
use App\Lib\Searchable;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\ContactSubmission;
use App\Models\DemoRequest;
use App\Models\Deposit;
use App\Models\Frontend;
use App\Models\Owner;
use App\Models\OwnerNotification;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantInventoryItem;
use App\Models\Restaurant\RestaurantInventoryMovement;
use App\Models\Restaurant\RestaurantWasteLog;
use App\Models\Restaurant\RestaurantDamage;
use App\Models\Restaurant\RestaurantReturn;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Withdrawal;
use App\Models\ResellerWithdrawal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\VendorContext::class, function ($app) {
            return new \App\Services\VendorContext();
        });

        Builder::mixin(new Searchable);

        Blade::if('can', function ($permission) {
            return Role::hasPermission($permission);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Phase 8 (A5): marketplace bookings change inventory, so the
        // channel manager sync runs on create and on cancel.
        Booking::observe(\App\Observers\BookingObserver::class);
        // Map short type aliases used by the polymorphic pricing engine
        // ("room_type", "resort_package", "event_venue") to their model
        // classes. Without this, Laravel stores the FQCN in pricable_type
        // which is brittle to namespace refactors and ugly in payloads.
        Relation::enforceMorphMap([
            'room_type'      => \App\Models\RoomType::class,
            'resort_package' => \App\Models\ResortPackage::class,
            'event_venue'    => \App\Models\EventVenue::class,
            // Sanctum tokenables — WITHOUT these, every API login/register
            // 500s: Sanctum's createToken() calls getMorphClass(), which
            // throws ClassMorphViolationException ("No morph map defined
            // for model [App\Models\User]") under enforceMorphMap.
            // Tokenable models are the six HasApiTokens models. Existing
            // tokens stored with the FQCN still resolve: getMorphedModel()
            // falls back to the stored value when it is not an alias.
            'user'           => \App\Models\User::class,
            'owner'          => \App\Models\Owner::class,
            'admin'          => \App\Models\Admin::class,
            'guest'          => \App\Models\Guest::class,
            'guest_account'  => \App\Models\GuestAccount::class,
            'reseller'       => \App\Models\Reseller::class,
        ]);

        if (!$this->app->runningInConsole() && !$this->app->runningUnitTests()) {
            if (function_exists('ini_get') && ini_get('zlib.output_compression')) {
                @ini_set('zlib.output_compression', '0');
            }
            if (function_exists('ini_set')) {
                @ini_set('output_buffering', '0');
            }
            if (function_exists('ob_get_level')) {
                while (ob_get_level() > 0) {
                    @ob_end_clean();
                }
            }
        }

        if (!cache()->get('SystemInstalled')) {
            $envFilePath = base_path('.env');
            if (!file_exists($envFilePath)) {
                header('Location: install');
                exit;
            }
            $envContents = file_get_contents($envFilePath);
            if (empty($envContents)) {
                header('Location: install');
                exit;
            } else {
                cache()->put('SystemInstalled', true);
            }
        }

        $viewShare['emptyMessage'] = 'Data not found';
        view()->share($viewShare);


        view()->composer('admin.partials.sidenav', function ($view) {
            $view->with([
                'bannedUsersCount' => User::banned()->count(),
                'emailUnverifiedUsersCount' => User::emailUnverified()->count(),
                'mobileUnverifiedUsersCount' => User::mobileUnverified()->count(),
                'pendingTicketCount' => SupportTicket::whereIN('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count(),
                'unreadContactSubmissionsCount' => ContactSubmission::unread()->count(),
                'unreadDemoRequestsCount' => DemoRequest::unread()->count(),
                'pendingDepositsCount' => Deposit::pending()->count(),
                'pendingWithdrawCount' => Withdrawal::pending()->count(),
                'bannedOwnersCount' => Owner::owner()->banned()->count(),
                'ownerRequestCount' => Owner::ownerRequest()->count(),
                'pendingResellerWithdrawalsCount' => ResellerWithdrawal::where('status', 2)->count(),
                'updateAvailable' => version_compare(gs('available_version'), systemDetails()['version'], '>') ? 'v' . gs('available_version') : false,
            ]);
        });

        view()->composer('admin.partials.topnav', function ($view) {
            $view->with([
                'adminNotifications' => AdminNotification::where('is_read', Status::NO)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                'adminNotificationCount' => AdminNotification::where('is_read', Status::NO)->count(),
            ]);
        });

        view()->composer('partials.seo', function ($view) {
            $seo = Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        view()->composer('owner.partials.sidenav', function ($view) {
            $view->with([
                'bookingRequestCount' => BookingRequest::currentOwner()->initial()->count(),
                'delayedCheckoutCount' => Booking::currentOwner()->delayedCheckout()->count(),
                'refundableBookingCount' => Booking::currentOwner()->refundable()->count(),
                'pendingCheckInsCount' => Booking::currentOwner()->active()->keyNotGiven()->whereDate('check_in', '<=', now())->count(),
                'todayRestaurantOrdersCount' => RestaurantOrder::currentOwner()->whereDate('created_at', todaysDate())->count(),
                'lowStockItemCount' => RestaurantInventoryItem::currentOwner()->whereNotNull('min_stock_alert')->whereColumn('current_qty', '<=', 'min_stock_alert')->count(),
                'openRestaurantOrdersCount' => RestaurantOrder::currentOwner()->where('status', 'open')->count(),
                'inKitchenRestaurantOrdersCount' => RestaurantOrder::currentOwner()->where('status', 'in_kitchen')->count(),
                'liveRestaurantOrdersCount' => RestaurantOrder::currentOwner()->whereIn('status', ['open', 'in_kitchen', 'served', 'billed'])->count(),
                'unpaidBillsCount' => RestaurantOrder::currentOwner()->where('status', 'billed')->whereNull('paid_at')->count(),
                'purchasesTodayCount' => DB::table('restaurant_purchases')->where('vendor_id', getOwnerParentId())->whereDate('created_at', todaysDate())->count(),
                'inventoryMovementsTodayCount' => RestaurantInventoryMovement::currentOwner()->whereDate('created_at', todaysDate())->count(),
                'wasteLogsTodayCount' => RestaurantWasteLog::currentOwner()->whereDate('created_at', todaysDate())->count(),
                'damageLogsTodayCount' => RestaurantDamage::currentOwner()->whereDate('created_at', todaysDate())->count(),
                'returnsTodayCount' => RestaurantReturn::currentOwner()->whereDate('created_at', todaysDate())->count(),
                // Resort badge counts
                'pendingResortBookingCount' => \App\Models\ResortBooking::currentOwner()->pending()->count(),
            ]);
        });

        view()->composer('owner.partials.topnav', function ($view) {
            $view->with([
                'ownerNotifications' => OwnerNotification::currentOwner()->where('is_read', Status::NO)->with('user')->orderBy('id', 'desc')->take(10)->get(),
                'ownerNotificationCount' => OwnerNotification::currentOwner()->where('is_read', Status::NO)->count(),
            ]);
        });

        try {
            if (gs('force_ssl') && env('APP_ENV') !== 'local') {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }
        } catch (\Throwable $e) {
        }

        if (request()->header('x-forwarded-proto') === 'https' || isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            if (env('APP_ENV') !== 'local') {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }
        }


        Paginator::useBootstrapFive();

        try {
            $ai = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "guests"');
            if (!($ai && isset($ai[0]) && $ai[0]->ai)) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `guests` MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT');
            }
            $ai2 = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "restaurant_tables"');
            if (!($ai2 && isset($ai2[0]) && $ai2[0]->ai)) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `restaurant_tables` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            $ai3 = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "restaurant_inventory_items"');
            if (!($ai3 && isset($ai3[0]) && $ai3[0]->ai)) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `restaurant_inventory_items` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            $aiB = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "bookings"');
            if (!($aiB && isset($aiB[0]) && $aiB[0]->ai)) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `bookings` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT');
            }
            $aiBR = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "booked_rooms"');
            if (!($aiBR && isset($aiBR[0]) && $aiBR[0]->ai)) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `booked_rooms` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
            }
            $aiBAH = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "booking_action_histories"');
            if (!($aiBAH && isset($aiBAH[0]) && $aiBAH[0]->ai)) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `booking_action_histories` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
            }
        } catch (\Throwable $e) {
        }

        try {
            $rzpGateway = \App\Models\Gateway::where('code', 110)->orWhereRaw('LOWER(alias) = ?', ['razorpay'])->first();
            if ($rzpGateway && !empty($rzpGateway->gateway_parameters)) {
                $params = json_decode(json_encode($rzpGateway->gateway_parameters), true);
                $keyId = $params['key_id']['value'] ?? null;
                $keySecret = $params['key_secret']['value'] ?? null;
                if ($keyId && $keySecret) {
                    config([
                        'razorpay.key' => $keyId,
                        'razorpay.secret' => $keySecret,
                    ]);
                }
            }
        } catch (\Throwable $e) {
        }
    }
}
