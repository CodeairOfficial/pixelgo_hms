<?php

namespace App\Console\Commands;

use App\Services\BlockedRoomService;
use Illuminate\Console\Command;

class ReleaseBlockedRooms extends Command
{
    protected $signature = 'rooms:release-blocked';
    protected $description = 'C12: auto-release inventory holds past their TTL or the daily cut-off.';

    public function handle(): int
    {
        $result = BlockedRoomService::releaseExpired();
        $this->info('Released ' . $result['released'] . ' expired blocked-room hold(s).');

        return self::SUCCESS;
    }
}
