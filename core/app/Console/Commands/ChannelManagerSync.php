<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Services\ChannelManager\ChannelManagerSyncService;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Sprint 8.3 — OTA channel manager scheduled sync.
 *
 * Three sub-commands wrapped behind one signature so a single scheduler
 * registration can pick the cadence per phase:
 *
 *   php artisan channel-manager:sync availability   --days=14
 *   php artisan channel-manager:sync rates          --days=30
 *   php artisan channel-manager:sync reservations   --since-minutes=15
 *
 * Suggested Laravel schedule entries (in routes/console.php or your
 * scheduler config — left commented out so ops can opt in):
 *
 *     // Schedule::command('channel-manager:sync availability --days=14')
 *     //     ->dailyAt('02:00');
 *     // Schedule::command('channel-manager:sync rates --days=30')
 *     //     ->dailyAt('02:30');
 *     // Schedule::command('channel-manager:sync reservations --since-minutes=15')
 *     //     ->everyFifteenMinutes();
 *
 * Safe when no provider is configured: ChannelManagerSyncService returns
 * `ok=false, error='Channel manager not configured.'` and the command
 * reports it without crashing the scheduler.
 */
class ChannelManagerSync extends Command
{
    protected $signature = 'channel-manager:sync
        {phase : availability|rates|reservations}
        {--days=14 : Window size for availability/rates}
        {--since-minutes=15 : Lookback window for reservations pull}
        {--hotel-id= : Limit to one hotel (defaults to all active hotels)}';

    protected $description = 'Push availability / rates to and pull reservations from the configured OTA channel manager.';

    public function handle(ChannelManagerSyncService $sync): int
    {
        $phase = (string) $this->argument('phase');
        if (!in_array($phase, ['availability', 'rates', 'reservations'], true)) {
            $this->error('Unknown phase. Use: availability | rates | reservations');
            return 1;
        }

        $hotels = $this->option('hotel-id')
            ? Hotel::where('id', $this->option('hotel-id'))->get(['id'])
            : Hotel::where('status', 1)->get(['id']);

        $totalOk = 0;
        $totalFail = 0;
        foreach ($hotels as $hotel) {
            $result = match ($phase) {
                'availability' => $sync->pushAvailability(
                    (int) $hotel->id,
                    Carbon::today(),
                    Carbon::today()->addDays((int) $this->option('days')),
                ),
                'rates' => $sync->pushRates(
                    (int) $hotel->id,
                    Carbon::today(),
                    Carbon::today()->addDays((int) $this->option('days')),
                ),
                'reservations' => $sync->pullReservations(
                    (int) $hotel->id,
                    Carbon::now()->subMinutes((int) $this->option('since-minutes')),
                ),
            };

            if ($result['ok'] ?? false) {
                $totalOk++;
            } else {
                $totalFail++;
                $this->warn("Hotel #{$hotel->id} {$phase}: " . ($result['error'] ?? 'failed'));
            }
        }

        $this->info("Phase=$phase hotels_ok=$totalOk hotels_failed=$totalFail");
        return $totalFail === 0 ? 0 : 1;
    }
}
