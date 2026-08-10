<?php

namespace App\Providers;

use App\Contracts\EInvoiceProvider;
use App\Services\EInvoice\NullEInvoiceProvider;
use App\Services\EInvoice\Providers\ClearTaxEInvoiceProvider;
use Illuminate\Support\ServiceProvider;

/**
 * Sprint 7.1 — bind the active e-invoice IRP provider into the container.
 *
 * Selection precedence:
 *   1. env('EINVOICE_PROVIDER') ∈ {'cleartax', 'null'}
 *   2. ClearTax if credentials are present in config/services.php
 *   3. NullEInvoiceProvider as the safe default
 *
 * Register this in `bootstrap/app.php` (`->withProviders([...])`) or in
 * `config/app.php` providers array — adding it here doesn't activate it.
 */
class EInvoiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EInvoiceProvider::class, function () {
            $key = strtolower((string) env('EINVOICE_PROVIDER', ''));
            switch ($key) {
                case 'cleartax':
                    return new ClearTaxEInvoiceProvider();
                case 'null':
                    return new NullEInvoiceProvider();
                default:
                    $candidate = new ClearTaxEInvoiceProvider();
                    return $candidate->isConfigured() ? $candidate : new NullEInvoiceProvider();
            }
        });
    }
}
