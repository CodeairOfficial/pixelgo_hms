<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Gateway\PaymentController;
use App\Http\Controllers\Gateway\BookingPaymentController;
use App\Http\Controllers\Guest\BookingController as GuestBookingController;
use App\Http\Controllers\Guest\RestaurantController as GuestRestaurantController;
use App\Http\Controllers\Guest\AuthController as GuestAuthController;
use App\Http\Controllers\Guest\DashboardController as GuestDashboardController;
use App\Http\Controllers\Owner\DayShiftController as OwnerDayShiftController;
use App\Http\Controllers\OwnerRequestController;


// /clear was previously exposed publicly — anyone could trigger a cache flush
// (DoS vector). Now gated to local dev. In production, use `php artisan
// optimize:clear` via SSH or add a signed-URL / token guard if you need
// remote invocation.
if (app()->isLocal()) {
    Route::get('/clear', function () {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return response()->json(['status' => true, 'message' => 'Cache cleared']);
    });
}

Route::get('cron', '\App\Http\Controllers\CronController@cron')->name('cron');

// Test route for pricing system (no authentication required) — local only.
if (app()->isLocal()) {
    Route::get('/test-pricing', function () {
        return view('owner.pricing.test-pricing');
    })->name('test.pricing');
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

Route::get('app/deposit/confirm/{hash}', '\\App\\Http\\Controllers\\Gateway\\PaymentController@appDepositConfirm')->name('deposit.app.confirm');

Route::redirect('register-your-hotel', 'register-your-business', 301);

Route::controller(OwnerRequestController::class)->name('vendor.')->group(function () {
    Route::get('register-your-business', 'ownerRequest')->name('request');
    Route::post('check', 'checkOwner')->name('check.user');
    Route::post('send-request', 'sendRequest')->name('request.send');
    Route::post('send-form-data/{id}', 'storeFormData')->name('send.form.data');
});

if (app()->isLocal()) {
Route::get('test-bookings/run', function () {
    $ai = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "guests"');
    if (!($ai && isset($ai[0]) && $ai[0]->ai)) {
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE `guests` MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT');
    }

    $ai2 = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "restaurant_tables"');
    if (!($ai2 && isset($ai2[0]) && $ai2[0]->ai)) {
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE `restaurant_tables` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
    }

    $owner = \App\Models\Owner::where('status', 1)->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['status' => false, 'error' => 'No active owner found']);
    }

    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);

    $results = [];
    $controller = app(\App\Http\Controllers\Owner\BookRoomController::class);
    $tz = 'Asia/Kolkata';
    $now = \Carbon\Carbon::now($tz);

    $dailyType = \App\Models\RoomType::where('owner_id', $owner->id)->where('is_daily_enabled', 1)->where('daily_price', '>', 0)->first();
    if ($dailyType) {
        $room = \App\Models\Room::where('owner_id', $owner->id)->where('room_type_id', $dailyType->id)->where('status', 1)->first();
        if ($room) {
            $ci = $now->copy()->addDays(2)->format('m/d/Y');
            $co = $now->copy()->addDays(3)->format('m/d/Y');
            $req = \Illuminate\Http\Request::create('/vendor/book-room/save', 'POST', [
                'guest_type' => 2,
                'guest_id' => 1,
                'total_adult' => 1,
                'total_child' => 0,
                'booking_type' => 'daily',
                'checkin_date' => $ci,
                'checkout_date' => $co,
                'room' => [ $room->id . '-' . $ci ],
                'payment_system' => 'cash',
            ]);
            try {
                $res = $controller->book($req);
                $results['daily'] = json_decode($res->getContent(), true);
            } catch (\Throwable $e) {
                $results['daily'] = ['error' => $e->getMessage()];
            }
        } else {
            $results['daily'] = ['error' => 'No room found for daily type'];
        }
    } else {
        $results['daily'] = ['error' => 'No daily-enabled room type'];
    }

    $hourlyType = \App\Models\RoomType::where('owner_id', $owner->id)->where('is_hourly_enabled', 1)->where('hourly_price', '>', 0)->first();
    if ($hourlyType) {
        $room = \App\Models\Room::where('owner_id', $owner->id)->where('room_type_id', $hourlyType->id)->where('status', 1)->first();
        if ($room) {
            $date = $now->copy()->addDays(4)->format('m/d/Y');
            $t1 = '10:00';
            $t2 = '12:00';
            $req = \Illuminate\Http\Request::create('/vendor/book-room/save', 'POST', [
                'guest_type' => 2,
                'guest_id' => 1,
                'total_adult' => 1,
                'total_child' => 0,
                'booking_type' => 'hourly',
                'checkin_date' => $date,
                'checkout_date' => $date,
                'checkin_time' => $t1,
                'checkout_time' => $t2,
                'room' => [ $room->id . '-' . $date . '-' . $t1 . '-' . $t2 ],
                'payment_system' => 'cash',
            ]);
            try {
                $res = $controller->book($req);
                $results['hourly'] = json_decode($res->getContent(), true);
            } catch (\Throwable $e) {
                $results['hourly'] = ['error' => $e->getMessage()];
            }
        } else {
            $results['hourly'] = ['error' => 'No room found for hourly type'];
        }
    } else {
        $results['hourly'] = ['error' => 'No hourly-enabled room type'];
    }

    $monthlyType = \App\Models\RoomType::where('owner_id', $owner->id)->where('is_monthly_enabled', 1)->where('monthly_price', '>', 0)->first();
    if ($monthlyType) {
        $room = \App\Models\Room::where('owner_id', $owner->id)->where('room_type_id', $monthlyType->id)->where('status', 1)->first();
        if ($room) {
            $start = $now->copy()->addDays(6)->format('m/d/Y');
            $req = \Illuminate\Http\Request::create('/vendor/book-room/save', 'POST', [
                'guest_type' => 2,
                'guest_id' => 1,
                'total_adult' => 1,
                'total_child' => 0,
                'booking_type' => 'monthly',
                'checkin_date' => $start,
                'duration_months' => 1,
                'room' => [ $room->id . '-' . $start ],
                'payment_system' => 'cash',
            ]);
            try {
                $res = $controller->book($req);
                $results['monthly'] = json_decode($res->getContent(), true);
            } catch (\Throwable $e) {
                $results['monthly'] = ['error' => $e->getMessage()];
            }
        } else {
            $results['monthly'] = ['error' => 'No room found for monthly type'];
        }
    } else {
        $results['monthly'] = ['error' => 'No monthly-enabled room type'];
    }

    $autoGuests = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "guests"');
    $autoTables = \Illuminate\Support\Facades\DB::select('SELECT AUTO_INCREMENT AS ai FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = "restaurant_tables"');
    return response()->json(['status' => true, 'results' => $results, 'debug' => [
        'guests_auto_increment' => $autoGuests[0]->ai ?? null,
        'restaurant_tables_auto_increment' => $autoTables[0]->ai ?? null,
    ]]);
})->name('test.bookings.run');

Route::get('debug/seed-multitenant', function () {
    $owner = \App\Models\Owner::where('status', 1)->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['ok' => false, 'error' => 'No active owner']);
    }
    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);
    $tpl = \App\Models\Template::first();
    $created = [];
    foreach (['QA Hotel A' => 'hotela', 'QA Hotel B' => 'hotelb'] as $hotelName => $sub) {
        $hotel = \App\Models\Hotel::firstOrCreate(
            ['owner_id' => $owner->id, 'slug' => \Illuminate\Support\Str::slug($hotelName)],
            ['name' => $hotelName, 'status' => 1, 'is_default' => 0]
        );
        \App\Models\HotelSetting::firstOrCreate(
            ['hotel_id' => $hotel->id],
            ['hotel_name' => $hotelName, 'guest_site_enabled' => 1, 'landing_page_enabled' => 1]
        );
        \App\Models\VendorWebsite::firstOrCreate(
            ['hotel_id' => $hotel->id],
            [
                'owner_id' => $owner->id,
                'template_id' => $tpl ? $tpl->id : null,
                'domain_type' => 'subdomain',
                'subdomain' => $sub,
                'is_domain_verified' => 1,
                'is_active' => 1,
                'allow_guest_booking' => 1
            ]
        );
        $created[] = ['hotel_id' => $hotel->id, 'name' => $hotelName, 'subdomain' => $sub];
    }
    return response()->json(['ok' => true, 'owner_id' => $owner->id, 'hotels' => $created]);
})->name('debug.seed.multitenant');

Route::get('debug/hotel-context', function () {
    $ownerId = function_exists('getOwnerParentId') ? getOwnerParentId() : null;
    $hotelId = function_exists('getCurrentHotelId') ? getCurrentHotelId() : null;
    return response()->json([
        'ok' => true,
        'host' => request()->getHost(),
        'owner_id' => $ownerId,
        'hotel_id' => $hotelId,
        'session' => [
            'tenant_owner_id' => session()->get('tenant_owner_id'),
            'active_hotel_id' => session()->get('active_hotel_id'),
            'template' => session()->get('template'),
        ],
    ]);
})->name('debug.hotel.context');

Route::get('debug/vendor-websites', function () {
    $rows = \App\Models\VendorWebsite::select(['id','owner_id','hotel_id','domain_type','subdomain','custom_domain','is_active','is_domain_verified'])->get();
    return response()->json(['ok' => true, 'count' => $rows->count(), 'rows' => $rows]);
})->name('debug.vendor.websites');

Route::get('debug/vendor-websites/create-qa', function () {
    $owner = \App\Models\Owner::active()->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['ok' => false, 'error' => 'No active owner']);
    }
    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);
    $tpl = \App\Models\Template::first();
    $hotels = \App\Models\Hotel::where('owner_id', $owner->id)->whereIn('slug', ['qa-hotel-a','qa-hotel-b'])->get();
    $mapping = ['qa-hotel-a' => 'hotela', 'qa-hotel-b' => 'hotelb'];
    $created = [];
    foreach ($hotels as $hotel) {
        $sub = $mapping[$hotel->slug] ?? null;
        if (!$sub) continue;
        $existing = \App\Models\VendorWebsite::where('hotel_id', $hotel->id)->first();
        if (!$existing) {
            $vw = new \App\Models\VendorWebsite();
            $vw->owner_id = $owner->id;
            $vw->hotel_id = $hotel->id;
            $vw->template_id = $tpl ? $tpl->id : null;
            $vw->domain_type = 'subdomain';
            $vw->subdomain = $sub;
            $vw->is_domain_verified = true;
            $vw->is_active = true;
            $vw->allow_guest_booking = true;
            $vw->save();
            $created[] = ['hotel_id' => $hotel->id, 'subdomain' => $sub];
        } else {
            $existing->domain_type = 'subdomain';
            $existing->subdomain = $sub;
            $existing->is_domain_verified = true;
            $existing->is_active = true;
            $existing->allow_guest_booking = true;
            $existing->save();
            $created[] = ['hotel_id' => $hotel->id, 'subdomain' => $sub, 'updated' => true];
        }
    }
    return response()->json(['ok' => true, 'created' => $created]);
})->name('debug.vendor.websites.create_qa');

Route::get('debug/room-types', function () {
    $ownerId = getOwnerParentId();
    $hotelId = getCurrentHotelId();
    $q = \App\Models\RoomType::query();
    if ($ownerId) $q->where('owner_id', $ownerId);
    if ($hotelId) $q->where('hotel_id', $hotelId);
    $rows = $q->get(['id','owner_id','hotel_id','name','slug','status','is_daily_enabled','daily_price','is_hourly_enabled','hourly_price','is_monthly_enabled','monthly_price']);
    return response()->json(['ok' => true, 'owner_id' => $ownerId, 'hotel_id' => $hotelId, 'count' => $rows->count(), 'rows' => $rows]);
})->name('debug.room.types');

Route::get('debug/room-types/raw', function () {
    $ownerId = getOwnerParentId();
    $hotelId = getCurrentHotelId();
    $rows = \Illuminate\Support\Facades\DB::table('room_types')
        ->when($ownerId, fn($q) => $q->where('owner_id', $ownerId))
        ->when($hotelId, fn($q) => $q->where('hotel_id', $hotelId))
        ->select('id','owner_id','hotel_id','name','slug','status','is_daily_enabled','daily_price','is_hourly_enabled','hourly_price','is_monthly_enabled','monthly_price')
        ->get();
    return response()->json(['ok' => true, 'owner_id' => $ownerId, 'hotel_id' => $hotelId, 'count' => count($rows), 'rows' => $rows]);
})->name('debug.room.types.raw');

Route::get('debug/room-types/by-hotel/{id}', function ($id) {
    $rows = \Illuminate\Support\Facades\DB::table('room_types')
        ->where('hotel_id', (int) $id)
        ->select('id','owner_id','hotel_id','name','slug','status','is_daily_enabled','daily_price','is_hourly_enabled','hourly_price','is_monthly_enabled','monthly_price')
        ->get();
    return response()->json(['ok' => true, 'hotel_id' => (int) $id, 'count' => count($rows), 'rows' => $rows]);
})->name('debug.room.types.by_hotel');

Route::get('debug/room-types/create/{hotelId}/{ownerId}', function ($hotelId, $ownerId) {
    $rt = \App\Models\RoomType::firstOrCreate(
        ['owner_id' => (int) $ownerId, 'hotel_id' => (int) $hotelId, 'slug' => 'qa-standard'],
        [
            'name' => 'QA Standard',
            'total_room' => 5,
            'daily_price' => 1200,
            'hourly_price' => 250,
            'monthly_price' => 18000,
            'status' => \App\Constants\Status::ENABLE,
            'is_daily_enabled' => 1,
            'is_hourly_enabled' => 1,
            'is_monthly_enabled' => 1
        ]
    );
    $roomCount = \App\Models\Room::where('room_type_id', $rt->id)->count();
    for ($i = $roomCount; $i < 5; $i++) {
        \Illuminate\Support\Facades\DB::table('rooms')->insert([
            'owner_id' => (int) $ownerId,
            'hotel_id' => (int) $hotelId,
            'room_type_id' => $rt->id,
            'status' => \App\Constants\Status::ENABLE,
        ]);
    }
    return response()->json(['ok' => true, 'room_type_id' => $rt->id, 'rooms' => 5, 'owner_id' => (int) $ownerId, 'hotel_id' => (int) $hotelId]);
})->name('debug.room.types.create');

Route::get('debug/owner/hotels', function () {
    $owner = \App\Models\Owner::active()->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['ok' => false, 'error' => 'No active owner']);
    }
    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);
    $hotels = \App\Models\Hotel::where('owner_id', $owner->id)->get(['id', 'name', 'slug']);
    return response()->json(['ok' => true, 'hotels' => $hotels]);
})->name('debug.owner.hotels');

Route::get('debug/seed-rooms', function () {
    $owner = \App\Models\Owner::active()->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['ok' => false, 'error' => 'No active owner']);
    }
    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);
    $hotels = \App\Models\Hotel::where('owner_id', $owner->id)->whereIn('slug', ['qa-hotel-a', 'qa-hotel-b'])->get();
    $created = [];
    foreach ($hotels as $hotel) {
        $rt = \App\Models\RoomType::firstOrCreate(
            ['owner_id' => $owner->id, 'hotel_id' => $hotel->id, 'slug' => 'qa-standard'],
            [
                'name' => 'QA Standard',
                'total_room' => 5,
                'daily_price' => 1200,
                'hourly_price' => 250,
                'monthly_price' => 18000,
                'status' => \App\Constants\Status::ENABLE,
                'is_daily_enabled' => 1,
                'is_hourly_enabled' => 1,
                'is_monthly_enabled' => 1
            ]
        );
        $rt->owner_id = $owner->id;
        $rt->hotel_id = $hotel->id;
        $rt->save();
        $roomCount = \App\Models\Room::where('room_type_id', $rt->id)->count();
        for ($i = $roomCount; $i < 5; $i++) {
            \Illuminate\Support\Facades\DB::table('rooms')->insert([
                'owner_id' => $owner->id,
                'hotel_id' => $hotel->id,
                'room_type_id' => $rt->id,
                'status' => \App\Constants\Status::ENABLE,
            ]);
        }
        $created[] = ['hotel_id' => $hotel->id, 'room_type_id' => $rt->id, 'rooms' => 5];
    }
    return response()->json(['ok' => true, 'created' => $created]);
})->name('debug.seed.rooms');

Route::get('debug/seed-rooms/current', function () {
    $hotelId = getCurrentHotelId();
    $ownerId = getOwnerParentId();
    if (!$ownerId || !$hotelId) {
        return response()->json(['ok' => false, 'error' => 'Missing owner/hotel context', 'owner_id' => $ownerId, 'hotel_id' => $hotelId], 400);
    }
    $rt = \App\Models\RoomType::firstOrCreate(
        ['owner_id' => $ownerId, 'hotel_id' => $hotelId, 'slug' => 'qa-standard'],
        [
            'name' => 'QA Standard',
            'total_room' => 5,
            'daily_price' => 1200,
            'hourly_price' => 250,
            'monthly_price' => 18000,
            'status' => \App\Constants\Status::ENABLE,
            'is_daily_enabled' => 1,
            'is_hourly_enabled' => 1,
            'is_monthly_enabled' => 1
        ]
    );
    $roomCount = \App\Models\Room::where('room_type_id', $rt->id)->count();
    for ($i = $roomCount; $i < 5; $i++) {
        \Illuminate\Support\Facades\DB::table('rooms')->insert([
            'owner_id' => $ownerId,
            'hotel_id' => $hotelId,
            'room_type_id' => $rt->id,
            'status' => \App\Constants\Status::ENABLE,
        ]);
    }
    return response()->json(['ok' => true, 'room_type_id' => $rt->id, 'rooms' => 5, 'owner_id' => $ownerId, 'hotel_id' => $hotelId]);
})->name('debug.seed.rooms.current');

Route::get('debug/seed-staff', function () {
    $owner = \App\Models\Owner::active()->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['ok' => false, 'error' => 'No active owner']);
    }
    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);
    $role = \App\Models\Role::firstOrCreate(['owner_id' => $owner->id, 'name' => 'QA Staff']);
    $hotels = \App\Models\Hotel::where('owner_id', $owner->id)->whereIn('slug', ['qa-hotel-a', 'qa-hotel-b'])->pluck('id')->values()->all();
    $staff1 = \App\Models\Owner::firstOrCreate(
        ['email' => 'qa.staff.a@example.com'],
        ['firstname' => 'QA', 'lastname' => 'Staff A', 'password' => bcrypt('Pass123!'), 'parent_id' => $owner->id, 'role_id' => $role->id]
    );
    $staff1->allowed_hotel_ids = json_encode([$hotels[0] ?? null]);
    $staff1->save();
    $staff2 = \App\Models\Owner::firstOrCreate(
        ['email' => 'qa.staff.b@example.com'],
        ['firstname' => 'QA', 'lastname' => 'Staff B', 'password' => bcrypt('Pass123!'), 'parent_id' => $owner->id, 'role_id' => $role->id]
    );
    $staff2->allowed_hotel_ids = json_encode([$hotels[1] ?? null]);
    $staff2->save();
    return response()->json(['ok' => true, 'staff' => [
        ['id' => $staff1->id, 'email' => $staff1->email, 'allowed' => json_decode($staff1->allowed_hotel_ids, true)],
        ['id' => $staff2->id, 'email' => $staff2->email, 'allowed' => json_decode($staff2->allowed_hotel_ids, true)]
    ]]);
})->name('debug.seed.staff');

// Local-only helper: credit first active owner's wallet balance
Route::get('debug/owner/credit/{amount}', function ($amount) {
    $owner = \App\Models\Owner::active()->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['ok' => false, 'error' => 'No active owner']);
    }
    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);
    $owner->balance += (float) $amount;
    $owner->save();
    return response()->json(['ok' => true, 'owner_id' => $owner->id, 'balance' => $owner->balance]);
})->name('debug.owner.credit');

Route::get('debug/owner/info', function () {
    $owner = \App\Models\Owner::active()->orderBy('id')->first();
    if (!$owner) {
        return response()->json(['ok' => false, 'error' => 'No active owner']);
    }
    \Illuminate\Support\Facades\Auth::guard('owner')->loginUsingId($owner->id);
    return response()->json([
        'ok' => true,
        'owner_id' => $owner->id,
        'plan_id' => $owner->plan_id,
        'expire_at' => $owner->expire_at ? $owner->expire_at->toDateString() : null,
        'balance' => $owner->balance,
    ]);
})->name('debug.owner.info');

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
    Route::get('/guest/dashboard', [GuestDashboardController::class, 'index'])->middleware('auth:guest')->name('guest.dashboard');

    Route::get('/guest/kyc', function () {
        return view('Template::guest.kyc', ['pageTitle' => 'KYC']);
    })->name('guest.kyc');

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
    Route::get('/guest/bookings', [GuestDashboardController::class, 'bookings'])->middleware('auth:guest')->name('guest.bookings');
    Route::get('/guest/booking/{id}', [GuestDashboardController::class, 'bookingDetails'])->middleware('auth:guest')->name('guest.booking.details');
    Route::post('/guest/booking/check-in/{id}', [GuestDashboardController::class, 'checkIn'])->middleware('auth:guest')->name('guest.booking.checkin');
    Route::post('/guest/booking/check-out/{id}', [GuestDashboardController::class, 'checkOut'])->middleware('auth:guest')->name('guest.booking.checkout');
    Route::get('/guest/payments', [GuestDashboardController::class, 'paymentHistory'])->middleware('auth:guest')->name('guest.payments');
    
    // Companions
    Route::get('/guest/companions', [GuestDashboardController::class, 'companions'])->middleware('auth:guest')->name('guest.companions');
    Route::post('/guest/companions/store', [GuestDashboardController::class, 'companionStore'])->middleware('auth:guest')->name('guest.companions.store');
    Route::post('/guest/companions/update/{id}', [GuestDashboardController::class, 'companionUpdate'])->middleware('auth:guest')->name('guest.companions.update');
    Route::post('/guest/companions/delete/{id}', [GuestDashboardController::class, 'companionDelete'])->middleware('auth:guest')->name('guest.companions.delete');
});

Route::get('debug/guests', function () {
    $row = \Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE guests');
    return response()->json($row);
});

Route::get('debug/fix-guests', function () {
    try {
        $max = (int) (\Illuminate\Support\Facades\DB::table('guests')->max('id') ?? 0);
        $zeroRows = \Illuminate\Support\Facades\DB::table('guests')->where('id', 0)->count();
        if ($zeroRows > 0) {
            \Illuminate\Support\Facades\DB::table('guests')->where('id', 0)->update(['id' => $max + 1]);
        }
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE `guests` MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT');
        $row = \Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE guests');
        return response()->json(['ok' => true, 'create' => $row]);
    } catch (\Throwable $e) {
        return response()->json(['ok' => false, 'error' => $e->getMessage()]);
    }
});

Route::get('debug/guests-ids', function () {
    $dups = \Illuminate\Support\Facades\DB::select('SELECT id, COUNT(*) c FROM guests GROUP BY id HAVING c>1');
    $max = \Illuminate\Support\Facades\DB::select('SELECT MAX(id) AS m FROM guests');
    return response()->json(['duplicates' => $dups, 'max' => $max[0]->m ?? null]);
});

Route::get('debug/bookings-latest', function () {
    $rows = \Illuminate\Support\Facades\DB::select('SELECT id, booking_number, booking_type, guest_id, check_in, check_out, check_in_time, check_out_time FROM bookings ORDER BY id DESC LIMIT 5');
    return response()->json(['latest' => $rows]);
});

Route::get('debug/show-create/{table}', function ($table) {
    $row = \Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE ' . $table);
    return response()->json($row);
});

Route::get('debug/fix-booking-action-histories', function () {
    try {
        $max = (int) (\Illuminate\Support\Facades\DB::table('booking_action_histories')->max('id') ?? 0);
        $zeroRows = \Illuminate\Support\Facades\DB::table('booking_action_histories')->where('id', 0)->count();
        if ($zeroRows > 0) {
            \Illuminate\Support\Facades\DB::table('booking_action_histories')->where('id', 0)->update(['id' => $max + 1]);
            $max++;
        }

        $dups = \Illuminate\Support\Facades\DB::select('SELECT id, COUNT(*) c FROM booking_action_histories GROUP BY id HAVING c>1');
        foreach ($dups as $dup) {
            $rows = \Illuminate\Support\Facades\DB::table('booking_action_histories')->where('id', $dup->id)->orderBy('created_at')->get();
            $first = true;
            foreach ($rows as $row) {
                if ($first) { $first = false; continue; }
                \Illuminate\Support\Facades\DB::table('booking_action_histories')
                    ->where('id', $row->id)
                    ->where('booking_id', $row->booking_id)
                    ->update(['id' => ++$max]);
            }
        }

        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE `booking_action_histories` MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT');
        } catch (\Throwable $e) {}

        $row = \Illuminate\Support\Facades\DB::select('SHOW CREATE TABLE booking_action_histories');
        return response()->json(['ok' => true, 'create' => $row]);
    } catch (\Throwable $e) {
        return response()->json(['ok' => false, 'error' => $e->getMessage()]);
    }
});
}

// Vendor Payment Webhooks
Route::post('webhook/payment/{gateway}/{owner_id}', [\App\Http\Controllers\Gateway\PaymentController::class, 'vendorWebhook'])->name('webhook.payment');

Route::get('/{key}', [\App\Http\Controllers\MarketingController::class, 'show'])
    ->whereIn('key', [
        'hotel-management',
        'restaurant-pos',
        'bar-system',
        'banquet-events',
        'resort-management',
        'mobile-app',
        'analytics-dashboard',
        'about',
        'mission',
        'careers',
        'partner-program',
        'support-center',
    ])
    ->name('marketing.show');

Route::controller(\App\Http\Controllers\SiteController::class)->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('blog/{slug}', 'blogDetails')->name('blog.details');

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
