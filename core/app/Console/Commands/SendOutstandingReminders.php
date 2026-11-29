<?php

namespace App\Console\Commands;

use App\Services\OutstandingReminderService;
use Illuminate\Console\Command;

class SendOutstandingReminders extends Command
{
    protected $signature = 'reminders:outstanding';
    protected $description = 'C12: send the daily outstanding-payment reminder to each owner with money due.';

    public function handle(): int
    {
        $summary = OutstandingReminderService::run();
        $this->info('Reminded ' . count($summary) . ' owner(s) about outstanding payments.');

        return self::SUCCESS;
    }
}
