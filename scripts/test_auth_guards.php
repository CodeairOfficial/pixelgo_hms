<?php

$coreDir = file_exists(__DIR__ . '/vendor/autoload.php') ? __DIR__ : (file_exists(__DIR__ . '/core/vendor/autoload.php') ? __DIR__ . '/core' : __DIR__ . '/../core');
require $coreDir . '/vendor/autoload.php';
$app = require_once $coreDir . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Owner;
use App\Models\Staff;
use App\Models\Reseller;
use App\Models\Guest;

$results = [
    'admin' => ['status' => 'PENDING'],
    'owner' => ['status' => 'PENDING'],
    'staff' => ['status' => 'PENDING'],
    'reseller' => ['status' => 'PENDING'],
    'guest' => ['status' => 'PENDING']
];

// 1. Super Admin
try {
    $admin = Admin::first();
    if (!$admin) {
        $results['admin'] = ['status' => 'SKIPPED', 'message' => 'No admin found in database'];
    } else {
        Auth::guard('admin')->login($admin);
        $check = Auth::guard('admin')->check();
        $user = Auth::guard('admin')->user();
        $results['admin'] = [
            'status' => $check && $user->id === $admin->id ? 'PASSED' : 'FAILED',
            'username' => $user->username,
            'guard' => 'admin',
            'email' => $user->email
        ];
    }
} catch (\Throwable $e) {
    $results['admin'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 2. Vendor / Owner
try {
    $owner = Owner::first();
    if (!$owner) {
        $results['owner'] = ['status' => 'SKIPPED', 'message' => 'No owner found in database'];
    } else {
        Auth::guard('owner')->login($owner);
        $check = Auth::guard('owner')->check();
        $user = Auth::guard('owner')->user();
        $results['owner'] = [
            'status' => $check && $user->id === $owner->id ? 'PASSED' : 'FAILED',
            'username' => $user->username,
            'guard' => 'owner',
            'email' => $user->email,
            'hotels_count' => $user->hotels()->count()
        ];
    }
} catch (\Throwable $e) {
    $results['owner'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 3. Web User
try {
    $webUser = \App\Models\User::first();
    if (!$webUser) {
        $results['web_user'] = ['status' => 'SKIPPED', 'message' => 'No web user record found in database'];
    } else {
        Auth::guard('web')->login($webUser);
        $check = Auth::guard('web')->check();
        $user = Auth::guard('web')->user();
        $results['web_user'] = [
            'status' => $check && $user->id === $webUser->id ? 'PASSED' : 'FAILED',
            'username' => $user->username ?? $user->email,
            'guard' => 'web',
            'email' => $user->email
        ];
    }
} catch (\Throwable $e) {
    $results['web_user'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 4. Reseller
try {
    $reseller = Reseller::first();
    if (!$reseller) {
        $results['reseller'] = ['status' => 'SKIPPED', 'message' => 'No reseller record found in database'];
    } else {
        Auth::guard('reseller')->login($reseller);
        $check = Auth::guard('reseller')->check();
        $user = Auth::guard('reseller')->user();
        $results['reseller'] = [
            'status' => $check && $user->id === $reseller->id ? 'PASSED' : 'FAILED',
            'username' => $user->username,
            'guard' => 'reseller',
            'email' => $user->email
        ];
    }
} catch (\Throwable $e) {
    $results['reseller'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

// 5. Guest
try {
    $guest = Guest::first();
    if (!$guest) {
        $results['guest'] = ['status' => 'SKIPPED', 'message' => 'No guest record found in database'];
    } else {
        Auth::guard('guest')->login($guest);
        $check = Auth::guard('guest')->check();
        $user = Auth::guard('guest')->user();
        $results['guest'] = [
            'status' => $check && $user->id === $guest->id ? 'PASSED' : 'FAILED',
            'name' => $user->name,
            'guard' => 'guest',
            'email' => $user->email ?? $user->mobile
        ];
    }
} catch (\Throwable $e) {
    $results['guest'] = ['status' => 'ERROR', 'error' => $e->getMessage()];
}

echo json_encode($results, JSON_PRETTY_PRINT);
