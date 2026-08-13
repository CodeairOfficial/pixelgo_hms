<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ExciseStockRegister;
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
                ->where('entry_date', '<', $targetDate)
                ->orderBy('entry_date', 'desc')
                ->first();

            $openingStock = $prevRecord ? $prevRecord->closing_stock : $item->stock_ml;
            $salesMl = $item->orders()
                ->whereDate('created_at', $targetDate)
                ->sum('quantity_ml') ?? 0;

            $breakageMl = 0;
            $closingStock = max(0, $openingStock - $salesMl - $breakageMl);

            ExciseDailyRegister::updateOrCreate(
                [
                    'owner_id' => $item->owner_id,
                    'bar_item_id' => $item->id,
                    'entry_date' => $targetDate,
                ],
                [
                    'opening_stock' => $openingStock,
                    'sales_ml' => $salesMl,
                    'breakage_ml' => $breakageMl,
                    'closing_stock' => $closingStock,
                    'remarks' => 'Automated Nightly Closing Register Job',
                ]
            );

            $count++;
        }

        Log::info("Excise Daily Closing Register generated for {$count} items on {$targetDate}");
        $this->info("Successfully generated Excise Register for {$count} items.");

        return 0;
    }
}
