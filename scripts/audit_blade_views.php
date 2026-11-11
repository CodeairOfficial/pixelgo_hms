<?php

$coreDir = file_exists(__DIR__ . '/vendor/autoload.php') ? __DIR__ : (file_exists(__DIR__ . '/core/vendor/autoload.php') ? __DIR__ . '/core' : __DIR__ . '/../core');
require $coreDir . '/vendor/autoload.php';
$app = require_once $coreDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

$viewsPath = realpath(__DIR__ . '/../core/resources/views');
$files = File::allFiles($viewsPath);

$results = [
    'admin' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'owner' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'staff' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'reseller' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'guest_user' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'templates' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'other' => ['total' => 0, 'passed' => 0, 'errors' => []],
];

function categorizeView($relPath) {
    if (str_starts_with($relPath, 'admin')) return 'admin';
    if (str_starts_with($relPath, 'owner')) return 'owner';
    if (str_starts_with($relPath, 'staff')) return 'staff';
    if (str_starts_with($relPath, 'reseller')) return 'reseller';
    if (str_starts_with($relPath, 'guest') || str_starts_with($relPath, 'user')) return 'guest_user';
    if (str_starts_with($relPath, 'templates') || str_starts_with($relPath, 'vendor-sites')) return 'templates';
    return 'other';
}

$bladeCompiler = app('blade.compiler');

foreach ($files as $file) {
    if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
        continue;
    }

    $relPath = str_replace($viewsPath . DIRECTORY_SEPARATOR, '', $file->getRealPath());
    $relPath = str_replace('\\', '/', $relPath);
    $scope = categorizeView($relPath);
    $results[$scope]['total']++;

    try {
        $content = File::get($file->getRealPath());
        $compiled = $bladeCompiler->compileString($content);
        
        // Also syntax check compiled PHP string using token_get_all
        try {
            @token_get_all($compiled, TOKEN_PARSE);
        } catch (\ParseError $e) {
            $results[$scope]['errors'][] = [
                'view' => $relPath,
                'type' => 'PHP_SYNTAX_ERROR',
                'detail' => $e->getMessage()
            ];
            continue;
        }

        $results[$scope]['passed']++;
    } catch (\Throwable $e) {
        $results[$scope]['errors'][] = [
            'view' => $relPath,
            'type' => 'BLADE_COMPILE_ERROR',
            'detail' => $e->getMessage()
        ];
    }
}

echo json_encode($results, JSON_PRETTY_PRINT);
