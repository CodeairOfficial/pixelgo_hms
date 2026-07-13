<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

foreach (\Illuminate\Support\Facades\Route::getRoutes() as $r) {
    if (strpos($r->uri(), 'guest') !== false || (method_exists($r, 'getName') && $r->getName() && strpos($r->getName(), 'guest') !== false)) {
        echo ($r->getName() ?: 'UNNAMED') . " -> " . $r->uri() . "\n";
    }
}
