<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class OwnerDailyDigest extends Command
{
    protected $signature = 'owner:daily-digest';
    protected $description = 'Send daily restaurant digest to owners';

    public function handle()
    {
        app(\App\Http\Controllers\CronController::class)->ownerDailyDigest();
        $this->info('Daily digest sent');
        return 0;
    }
}

