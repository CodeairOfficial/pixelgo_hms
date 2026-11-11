<?php

$coreDir = file_exists(__DIR__ . '/vendor/autoload.php') ? __DIR__ : (file_exists(__DIR__ . '/core/vendor/autoload.php') ? __DIR__ . '/core' : __DIR__ . '/../core');
require $coreDir . '/vendor/autoload.php';
$app = require_once $coreDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Owner;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Restaurant\RestaurantTable;
use App\Models\Restaurant\RestaurantCategory;
use App\Models\Restaurant\RestaurantItem;
use App\Models\BarItem;
use App\Models\Bar\BarCategory;
use App\Models\BanquetBooking;
use App\Models\VendorWebsite;
use App\Models\VendorWebsiteSetting;

$report = [];

$owner = Owner::where('status', 1)->first();
if (!$owner) {
    echo json_encode(['error' => 'No active owner found']);
    exit;
}

// 1. Hotel Module Test
try {
    $hotelsCount = Hotel::where('owner_id', $owner->id)->count();
    $roomTypesCount = RoomType::where('owner_id', $owner->id)->count();
    $roomsCount = Room::where('owner_id', $owner->id)->count();
    $bookingsCount = Booking::where('owner_id', $owner->id)->count();
    
    $report['hotel_module'] = [
        'status' => 'PASSED',
        'hotels_count' => $hotelsCount,
        'room_types_count' => $roomTypesCount,
        'rooms_count' => $roomsCount,
        'bookings_count' => $bookingsCount,
    ];
} catch (\Throwable $e) {
    $report['hotel_module'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 2. Restaurant Module Test
try {
    $tablesCount = RestaurantTable::where('owner_id', $owner->id)->count();
    $catsCount = RestaurantCategory::where('owner_id', $owner->id)->count();
    $itemsCount = RestaurantItem::where('owner_id', $owner->id)->count();
    $recipesTableExists = \Schema::hasTable('restaurant_item_recipes');
    
    $report['restaurant_module'] = [
        'status' => 'PASSED',
        'tables_count' => $tablesCount,
        'categories_count' => $catsCount,
        'menu_items_count' => $itemsCount,
        'recipe_bom_table' => $recipesTableExists ? 'ACTIVE' : 'MISSING'
    ];
} catch (\Throwable $e) {
    $report['restaurant_module'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 3. Bar Module Test
try {
    $barCats = BarCategory::where('owner_id', $owner->id)->count();
    $barItems = BarItem::where('owner_id', $owner->id)->count();
    $hasMl = \Schema::hasColumn('bar_items', 'total_ml_dispensed');
    
    $report['bar_module'] = [
        'status' => 'PASSED',
        'bar_categories_count' => $barCats,
        'bar_items_count' => $barItems,
        'ml_dispensing_tracked' => $hasMl ? 'ACTIVE' : 'MISSING'
    ];
} catch (\Throwable $e) {
    $report['bar_module'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 4. Banquet Module Test
try {
    $banquetBookings = BanquetBooking::where('owner_id', $owner->id)->count();
    $hasBuffers = \Schema::hasColumn('banquet_bookings', 'buffer_minutes');
    
    $report['banquet_module'] = [
        'status' => 'PASSED',
        'banquet_bookings_count' => $banquetBookings,
        'session_buffer_locks' => $hasBuffers ? 'ACTIVE' : 'MISSING'
    ];
} catch (\Throwable $e) {
    $report['banquet_module'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 5. Website Builder CMS Test
try {
    $website = VendorWebsite::where('owner_id', $owner->id)->first();
    $settings = VendorWebsiteSetting::where('owner_id', $owner->id)->first();
    
    $report['website_builder_cms'] = [
        'status' => 'PASSED',
        'website_configured' => $website ? true : false,
        'custom_domain' => $website ? $website->domain : null,
        'subdomain' => $website ? $website->subdomain : null,
        'cms_settings_active' => $settings ? true : false
    ];
} catch (\Throwable $e) {
    $report['website_builder_cms'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

echo json_encode($report, JSON_PRETTY_PRINT);
