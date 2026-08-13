<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ExciseDailyRegister;
use App\Models\BarItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateExciseDailyClosing extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'excise:daily-close {--date= : Specific date YYYY-MM-DD to close}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Compute and register daily State Excise liquor closing stock and sales register';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $targetDate = $this->option('date') ? Carbon::parse($this->option('date'))->format('Y-m-d') : Carbon::yesterday()->format('Y-m-d');
        $this->info("Processing State Excise Daily Closing Register for: {$targetDate}");

        $barItems = BarItem::all();
        $count = 0;

        foreach ($barItems as $item) {
            $prevRecord = ExciseDailyRegister::where('bar_item_id', $item->id)
                ->where('date', '<', $targetDate)
                ->orderBy('date', 'desc')
                ->first();

            $openingMl = $prevRecord ? $prevRecord->closing_ml : ($item->stock_ml ?? 750);
            $dispensedMl = 0;
            if (method_exists($item, 'orders')) {
                $dispensedMl = $item->orders()
                    ->whereDate('created_at', $targetDate)
                    ->sum('quantity_ml') ?? 0;
            }

            $wastageMl = 0;
            $closingMl = max(0, $openingMl - $dispensedMl - $wastageMl);

            ExciseDailyRegister::updateOrCreate(
                [
                    'owner_id' => $item->owner_id,
                    'bar_item_id' => $item->id,
                    'date' => $targetDate,
                ],
                [
                    'outlet_id' => $item->outlet_id ?: null,
                    'item_name' => $item->name ?? ($item->brand_name ?? 'Liquor Item'),
                    'opening_bottles' => floor($openingMl / 750),
                    'opening_ml' => $openingMl,
                    'dispensed_ml' => $dispensedMl,
                    'closing_bottles' => floor($closingMl / 750),
                    'closing_ml' => $closingMl,
                    'wastage_ml' => $wastageMl,
                ]
            );

            $count++;
        }

        Log::info("Excise Daily Closing Register generated for {$count} items on {$targetDate}");
        $this->info("Successfully generated Excise Register for {$count} items.");

        return 0;
    }
}
