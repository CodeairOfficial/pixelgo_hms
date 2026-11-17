<?php

namespace App\Console\Commands;

use App\Services\IcalService;
use Illuminate\Console\Command;

class SyncIcalFeeds extends Command
{
    protected $signature = 'ical:sync';
    protected $description = 'C5: import availability blocks from configured OTA iCal feeds (availability only).';

    public function handle(): int
    {
        $results = IcalService::syncAll();
        foreach ($results as $row) {
            $this->info('Feed #' . $row['feed_id'] . ' (' . $row['source'] . '): ' . $row['message']);
        }

        return self::SUCCESS;
    }
}
