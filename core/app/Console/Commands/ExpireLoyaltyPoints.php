<?php

namespace App\Console\Commands;

use App\Services\LoyaltyService;
use Illuminate\Console\Command;

// Group 7 (FA-260): expireDuePoints had no caller anywhere — points never
// expired. Runs daily via routes/console.php.
class ExpireLoyaltyPoints extends Command
{
    protected $signature = 'loyalty:expire-points';

    protected $description = 'Expire loyalty points older than 12 months (writes an expired history row per entry)';

    public function handle(LoyaltyService $loyalty)
    {
        $expired = $loyalty->expireDuePoints();
        $this->info("Expired points for {$expired} history entries.");
        return self::SUCCESS;
    }
}
