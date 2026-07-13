<?php
// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "--- CHECKING COLUMNS ON HOTELS ---\n";
try {
    $columns = Schema::getColumnListing('hotels');
    print_r($columns);
    echo "Has outlet_id? " . (Schema::hasColumn('hotels', 'outlet_id') ? "YES" : "NO") . "\n";
} catch (\Exception $e) {
    echo "Error hotels: " . $e->getMessage() . "\n";
}

echo "\n--- CHECKING COLUMNS ON WEBSITE_ANALYTICS ---\n";
try {
    $columns = Schema::getColumnListing('website_analytics');
    print_r($columns);
    echo "Has visitor_ip? " . (Schema::hasColumn('website_analytics', 'visitor_ip') ? "YES" : "NO") . "\n";
} catch (\Exception $e) {
    echo "Error website_analytics: " . $e->getMessage() . "\n";
}

echo "\n--- CHECKING COLUMNS ON SLIDER_IMAGES ---\n";
try {
    $columns = Schema::getColumnListing('slider_images');
    print_r($columns);
    echo "Has website_slider_id? " . (Schema::hasColumn('slider_images', 'website_slider_id') ? "YES" : "NO") . "\n";
} catch (\Exception $e) {
    echo "Error slider_images: " . $e->getMessage() . "\n";
}
