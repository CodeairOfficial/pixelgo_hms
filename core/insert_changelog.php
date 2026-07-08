<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$exists = DB::table('changelogs')->where('version', '4.1.0')->exists();

if ($exists) {
    echo "Changelog v4.1.0 already exists. Updating...\n";
    DB::table('changelogs')->where('version', '4.1.0')->update([
        'title' => 'Enterprise Release v4.1.0 - Multi-Business Website Platform & Mobile App Evolution',
        'summary' => 'Extended website builder to all 5 business models with multi-outlet support. Built location-first guest mobile app with vendor discovery, guest management dashboard.',
        'content' => implode("\n", [
            'Enterprise Release v4.1.0 - Multi-Business Website Platform & Mobile App Evolution',
            'Release Date: 2026-07-08',
            '',
            'Added',
            '- Multi-Business Website Builder for all 5 business models',
            '- Guest Management Dashboard with Vendor > Business Model > Outlet binding',
            '- Location-First Guest Discovery App',
            '- Booking Lookup (no login required)',
            '- In-Stay Guest Dashboard',
            '- Public Discovery API endpoints',
            '- Website Analytics tracking',
            '- Admin Login-as-Guest feature',
            '',
            'Improved',
            '- Vendor KPI widgets with contrast metrics (vs yesterday)',
            '- Persistent state across app navigation (IKEA Effect)',
            '- Itemized destructive action confirmations',
            '- Smart form defaults with limited option display',
            '- Onboarding progress with bootstrapped steps',
            '',
            'Fixed',
            '- Live server 500 error from undefined route',
            '- Missing config cache in production',
            '- Gradle 8.14 cache corruption',
            '- file_picker FlutterLifecycleAdapter deprecation',
        ]),
        'type' => 'major',
        'is_critical' => true,
        'release_date' => '2026-07-08',
        'updated_at' => now(),
    ]);
} else {
    DB::table('changelogs')->insert([
        'version' => '4.1.0',
        'title' => 'Enterprise Release v4.1.0 - Multi-Business Website Platform & Mobile App Evolution',
        'summary' => 'Extended website builder to all 5 business models with multi-outlet support. Built location-first guest mobile app with vendor discovery, guest management dashboard.',
        'content' => implode("\n", [
            'Enterprise Release v4.1.0 - Multi-Business Website Platform & Mobile App Evolution',
            'Release Date: 2026-07-08',
            '',
            'Added',
            '- Multi-Business Website Builder for all 5 business models',
            '- Guest Management Dashboard with Vendor > Business Model > Outlet binding',
            '- Location-First Guest Discovery App',
            '- Booking Lookup (no login required)',
            '- In-Stay Guest Dashboard',
            '- Public Discovery API endpoints',
            '- Website Analytics tracking',
            '- Admin Login-as-Guest feature',
            '',
            'Improved',
            '- Vendor KPI widgets with contrast metrics (vs yesterday)',
            '- Persistent state across app navigation (IKEA Effect)',
            '- Itemized destructive action confirmations',
            '- Smart form defaults with limited option display',
            '- Onboarding progress with bootstrapped steps',
            '',
            'Fixed',
            '- Live server 500 error from undefined route',
            '- Missing config cache in production',
            '- Gradle 8.14 cache corruption',
            '- file_picker FlutterLifecycleAdapter deprecation',
        ]),
        'type' => 'major',
        'is_critical' => true,
        'release_date' => '2026-07-08',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Changelog v4.1.0 inserted.\n";
}

echo "Done.\n";
