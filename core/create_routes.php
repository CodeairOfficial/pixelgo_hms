<?php

$adminRoutes = file_get_contents(__DIR__ . '/routes/admin.php');
$adminRoutes = str_replace('App\Http\Controllers\Admin\\', 'App\Http\Controllers\Api\Admin\\', $adminRoutes);
$adminRoutes = preg_replace('/->name\([^)]+\)/', '', $adminRoutes);
$adminRoutes = str_replace("Route::middleware('admin')->group(function () {", "Route::middleware(['auth:sanctum'])->group(function () {", $adminRoutes);
$adminRoutes = preg_replace("/Route::namespace\('Auth'\)->group\(function\s*\(\)\s*\{.*?\n\}\);\s*/s", "", $adminRoutes);
$adminRoutes = preg_replace('/<\?php/', '', $adminRoutes);

$apiPrefix = "<?php\n\nuse Illuminate\Support\Facades\Route;\n\n";
$apiPrefix .= "Route::post('login', [\App\Http\Controllers\Api\Admin\Auth\LoginController::class, 'login']);\n";

file_put_contents(__DIR__ . '/routes/api_admin.php', $apiPrefix . $adminRoutes);
echo "api_admin.php created.\n";

$guestRoutes = file_get_contents(__DIR__ . '/routes/user.php');
$guestRoutes = str_replace('App\Http\Controllers\User\\', 'App\Http\Controllers\Api\User\\', $guestRoutes);
$guestRoutes = preg_replace('/->name\([^)]+\)/', '', $guestRoutes);
$guestRoutes = str_replace("Route::middleware('auth')->group(function () {", "Route::middleware(['auth:sanctum'])->group(function () {", $guestRoutes);
$guestRoutes = preg_replace('/<\?php/', '', $guestRoutes);

$apiPrefixGuest = "<?php\n\nuse Illuminate\Support\Facades\Route;\n\n";
$apiPrefixGuest .= "Route::post('login', [\App\Http\Controllers\Api\User\Auth\LoginController::class, 'login']);\n";

file_put_contents(__DIR__ . '/routes/api_user.php', $apiPrefixGuest . $guestRoutes);
echo "api_user.php created.\n";
