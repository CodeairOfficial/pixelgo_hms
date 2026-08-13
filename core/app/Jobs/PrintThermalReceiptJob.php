<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PrintThermalReceiptJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = 10;

    protected $printerIp;
    protected $printerPort;
    protected $receiptData;
    protected $jobType;

    /**
     * Create a new job instance.
     */
    public function __construct(string $printerIp, int $printerPort, string $receiptData, string $jobType = 'KOT')
    {
        $this->printerIp = $printerIp;
        $this->printerPort = $printerPort;
        $this->receiptData = $receiptData;
        $this->jobType = $jobType;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $fp = @fsockopen($this->printerIp, $this->printerPort, $errno, $errstr, 4);

            if (!$fp) {
                Log::warning("Thermal Printer Connection Timeout [{$this->printerIp}:{$this->printerPort}]: {$errstr} ({$errno})");
                throw new \Exception("Printer Offline or Unreachable: {$errstr}");
            }

            fwrite($fp, $this->receiptData);
            fclose($fp);

            Log::info("Thermal Receipt Job [{$this->jobType}] printed successfully to {$this->printerIp}:{$this->printerPort}");
        } catch (\Exception $e) {
            Log::error("Thermal Printer Job Failed [{$this->jobType}]: " . $e->getMessage());
            if ($this->attempts() >= $this->tries) {
                Log::error("Thermal Printer Max Attempts Exceeded for {$this->printerIp}. Ticket logged.");
            }
            throw $e;
        }
    }
}
