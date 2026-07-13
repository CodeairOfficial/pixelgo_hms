<?php
// Migration checker - DELETE after use!
$secret = $_GET['key'] ?? '';
if ($secret !== 'pixelgo2024check') {
    http_response_code(403);
    die('Forbidden');
}

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

header('Content-Type: text/plain; charset=utf-8');

try {
    // Get all ran migrations from DB
    $ran = DB::table('migrations')->pluck('migration')->toArray();

    // Get all local migration files
    $migDir = base_path('database/migrations');
    $files = glob($migDir . '/*.php');
    $localMigrations = array_map(fn($f) => pathinfo($f, PATHINFO_FILENAME), $files);
    sort($localMigrations);

    $pending = array_diff($localMigrations, $ran);

    echo "=== MIGRATIONS STATUS ===\n";
    echo "Total local: " . count($localMigrations) . "\n";
    echo "Already ran: " . count($ran) . "\n";
    echo "PENDING    : " . count($pending) . "\n";
    echo "\n=== PENDING MIGRATIONS (NOT RUN ON HOSTINGER) ===\n";
    if (empty($pending)) {
        echo "✅ ALL MIGRATIONS ARE UP TO DATE!\n";
    } else {
        foreach ($pending as $m) {
            echo "❌ " . $m . "\n";
        }
    }
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
