<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TenantCustomDomain;
use App\Services\CloudflareService;
use Illuminate\Support\Facades\Http;

class VerifyDomains extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'domain:verify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Periodically verify pending and failed custom domains';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $domains = TenantCustomDomain::whereNotNull('cloudflare_hostname_id')->get();
        $cloudflareService = new CloudflareService();

        foreach ($domains as $domain) {
            try {
                $hostnameData = $cloudflareService->getCustomHostnameStatus($domain->cloudflare_hostname_id);

                if (isset($hostnameData['result']['ssl']['status'])) {
                    $domain->ssl_status = $hostnameData['result']['ssl']['status'];
                    $domain->ssl_last_checked_at = now();
                    $domain->save();

                    $this->info("SSL status for {$domain->custom_domain} updated to {$domain->ssl_status}");
                }

            } catch (\Exception $e) {
                $this->error("Error checking SSL status for domain {$domain->custom_domain}: " . $e->getMessage());
            }
        }

        $this->info('SSL status check completed.');
    }
}
