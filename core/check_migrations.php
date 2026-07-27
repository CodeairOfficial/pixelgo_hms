<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== MIGRATION TABLE/COLUMN CHECKS ===\n\n";

$results = [];

// 1. Table-level checks
$tablesToCheck = [
    '2026_06_06_140000_create_muhurat_calendar_table'  => 'muhurat_calendar',
    '2026_06_07_150000_create_excise_stock_registers'  => 'excise_stock_registers',
    '2026_06_07_160000_create_e_invoice_logs'          => 'e_invoice_logs',
    '2026_07_11_000001_create_contact_submissions_table' => 'contact_submissions',
    '2026_07_11_000002_create_blog_posts_table'        => 'blog_posts',
];

foreach ($tablesToCheck as $migration => $table) {
    $exists = Schema::hasTable($table);
    echo ($exists ? '[✅ EXISTS - SKIP]' : '[❌ MISSING - RUN]') . " $migration\n";
    $results[$migration] = $exists;
}

echo "\n";

// 2. Column-level checks
$colsToCheck = [
    '2026_06_07_130000_add_channel_to_restaurant_orders' => ['restaurant_orders', 'channel'],
    '2026_06_07_140000_add_peg_pour_to_bar_orders'       => ['bar_orders', 'peg_size'],
    '2026_06_06_130000_add_polymorphic_pricable_to_pricing_rules' => ['pricing_rules', 'pricable_type'],
    '2026_06_07_120000_add_india_compliance_fields'      => ['owners', 'gstin'],
    '2026_06_28_000000_add_enterprise_performance_indexes' => null, // index-only
];

foreach ($colsToCheck as $migration => $check) {
    if ($check === null) {
        // Check migration table
        $ran = DB::table('migrations')->where('migration', $migration)->exists();
        echo ($ran ? '[✅ EXISTS - SKIP]' : '[❌ MISSING - RUN]') . " $migration\n";
        $results[$migration] = $ran;
    } else {
        [$table, $col] = $check;
        $exists = Schema::hasTable($table) && Schema::hasColumn($table, $col);
        echo ($exists ? '[✅ EXISTS - SKIP]' : '[❌ MISSING - RUN]') . " $migration (checking $table.$col)\n";
        $results[$migration] = $exists;
    }
}

// 3. PK autoincrement check
$orderTableExists = Schema::hasTable('restaurant_orders');
if ($orderTableExists) {
    $cols = DB::select("SHOW COLUMNS FROM restaurant_orders WHERE Field = 'id'");
    $isAutoInc = !empty($cols) && str_contains(strtolower($cols[0]->Extra ?? ''), 'auto_increment');
    $migRan = DB::table('migrations')->where('migration', '2026_06_06_120000_ensure_restaurant_order_pks_autoincrement')->exists();
    echo ($migRan ? '[✅ EXISTS - SKIP]' : '[❌ MISSING - RUN]') . " 2026_06_06_120000_ensure_restaurant_order_pks_autoincrement (auto_increment: " . ($isAutoInc ? 'yes' : 'no') . ")\n";
    $results['2026_06_06_120000_ensure_restaurant_order_pks_autoincrement'] = $migRan;
} else {
    echo "[❌ MISSING - RUN] 2026_06_06_120000_ensure_restaurant_order_pks_autoincrement\n";
}

echo "\n=== SUMMARY ===\n";
$toRun = array_filter($results, fn($v) => !$v);
$toSkip = array_filter($results, fn($v) => $v);
echo "To RUN  : " . count($toRun) . "\n";
echo "To SKIP : " . count($toSkip) . "\n";
echo "\nMigrations that NEED to run:\n";
foreach (array_keys($toRun) as $m) {
    echo "  → $m\n";
}
