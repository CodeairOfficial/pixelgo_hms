<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Schedule auto-renewal command to run daily at 2 AM
Schedule::command('subscription:auto-renew')->dailyAt('02:00');
// Group 7 (FA-260): loyalty points expire 12 months after earning.
Schedule::command('loyalty:expire-points')->dailyAt('03:00');
// Marketplace (A4): award loyalty for completed stays, daily.
Schedule::command('loyalty:award-completed-stays')->dailyAt('03:30');
// Marketplace (A4): evaluate guest price alerts, hourly.
Schedule::command('price-alerts:evaluate')->hourly();
// Group 6: check-in reminder (no reminder existed before).
Schedule::command('notifications:checkin-reminders')->dailyAt('08:00');
Schedule::command('domain:verify')->everyFiveMinutes();
Schedule::command('owner:daily-digest')->dailyAt('07:00');
Schedule::command('rooms:release-blocked')->hourly();
Schedule::command('reminders:outstanding')->dailyAt('09:00');
Schedule::command('ical:sync')->everyTwoHours();
// Phase 1: retry pending Razorpay Route transfer proof every 15 min.
Schedule::command('transfers:sync-pending')->everyFifteenMinutes();
// Phase 3: reconcile stuck RazorpayX payouts (queued/processing beyond
// the poll window) and retry failed sends, hourly.
Schedule::command('payouts:poll-stuck')->hourly();
// Phase 4: recreate payout rows the webhook trigger never made
// (pending transfers with no payout row), hourly.
Schedule::command('payouts:reconcile-missing')->hourly();

// Shared-hosting-compatible queue processing via standard cron (no Supervisor needed).
if (config('queue.default') === 'database') {
    Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')
        ->everyMinute()
        ->withoutOverlapping();
}
