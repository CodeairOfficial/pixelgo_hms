<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Schedule auto-renewal command to run daily at 2 AM
Schedule::command('subscription:auto-renew')->dailyAt('02:00');
Schedule::command('domain:verify')->everyFiveMinutes();
Schedule::command('owner:daily-digest')->dailyAt('07:00');
