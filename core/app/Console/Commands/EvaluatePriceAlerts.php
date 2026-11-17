<?php

namespace App\Console\Commands;

use App\Services\PriceAlertService;
use Illuminate\Console\Command;

// A4: evaluate active price alerts hourly (see routes/console.php).
class EvaluatePriceAlerts extends Command
{
    protected $signature = 'price-alerts:evaluate';

    protected $description = 'Evaluate active price alerts and notify guests when the price drops to the target';

    public function handle(PriceAlertService $service)
    {
        $result = $service->evaluateAll();
        $this->info("Checked {$result['checked']} price alerts, triggered {$result['triggered']}.");
        return self::SUCCESS;
    }
}
