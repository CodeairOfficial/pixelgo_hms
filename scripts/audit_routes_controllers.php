<?php

$coreDir = file_exists(__DIR__ . '/vendor/autoload.php') ? __DIR__ : (file_exists(__DIR__ . '/core/vendor/autoload.php') ? __DIR__ . '/core' : __DIR__ . '/../core');
require $coreDir . '/vendor/autoload.php';
$app = require_once $coreDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Route;

$routes = Route::getRoutes();

$scopes = [
    'admin' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'owner' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'staff' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'reseller' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'guest_user' => ['total' => 0, 'passed' => 0, 'errors' => []],
    'other' => ['total' => 0, 'passed' => 0, 'errors' => []],
];

function categorizeRoute($name, $uri) {
    if (str_starts_with($name, 'admin.') || str_starts_with($uri, 'admin') || str_starts_with($uri, 'api/admin')) return 'admin';
    if (str_starts_with($name, 'owner.') || str_starts_with($uri, 'owner') || str_starts_with($uri, 'vendor') || str_starts_with($uri, 'api/owner')) return 'owner';
    if (str_starts_with($name, 'staff.') || str_starts_with($uri, 'staff') || str_starts_with($uri, 'api/staff')) return 'staff';
    if (str_starts_with($name, 'reseller.') || str_starts_with($uri, 'reseller') || str_starts_with($uri, 'api/reseller')) return 'reseller';
    if (str_starts_with($name, 'user.') || str_starts_with($name, 'guest.') || str_starts_with($uri, 'user') || str_starts_with($uri, 'guest') || str_starts_with($uri, 'api/guest')) return 'guest_user';
    return 'other';
}

foreach ($routes as $route) {
    $name = $route->getName() ?? '';
    $uri = $route->uri();
    $methods = implode('|', $route->methods());
    $action = $route->getActionName();
    
    $scope = categorizeRoute($name, $uri);
    $scopes[$scope]['total']++;

    if ($action === 'Closure') {
        $scopes[$scope]['passed']++;
        continue;
    }

    if (str_contains($action, '@')) {
        [$class, $method] = explode('@', $action, 2);
    } else {
        $class = $action;
        $method = '__invoke';
    }

    // Check class existence
    if (!class_exists($class)) {
        $scopes[$scope]['errors'][] = [
            'route_name' => $name,
            'uri' => $uri,
            'methods' => $methods,
            'type' => 'CLASS_NOT_FOUND',
            'detail' => "Class '$class' does not exist"
        ];
        continue;
    }

    // Check method existence
    if (!method_exists($class, $method)) {
        $scopes[$scope]['errors'][] = [
            'route_name' => $name,
            'uri' => $uri,
            'methods' => $methods,
            'type' => 'METHOD_NOT_FOUND',
            'detail' => "Method '$method' does not exist in class '$class'"
        ];
        continue;
    }

    $scopes[$scope]['passed']++;
}

echo json_encode($scopes, JSON_PRETTY_PRINT);
