<?php

namespace App\Services\EInvoice;

use App\Contracts\EInvoiceProvider;
use App\Contracts\EInvoicePayload;

/**
 * Default e-invoice provider — refuses every call cleanly. Bound by the
 * EInvoiceServiceProvider when no real IRP is configured. Lets feature code
 * call `app(EInvoiceProvider::class)->generateIrn(...)` without crashing
 * on servers that haven't been provisioned with credentials.
 */
class NullEInvoiceProvider implements EInvoiceProvider
{
    public function name(): string { return 'null'; }

    public function isConfigured(): bool { return false; }

    public function generateIrn(EInvoicePayload $payload): array
    {
        return [
            'ok'    => false,
            'irn'   => null,
            'error' => 'E-invoice IRP is not configured on this deployment. Set EINVOICE_PROVIDER and provider credentials.',
        ];
    }

    public function cancelIrn(string $irn, string $reasonCode, string $remarks): array
    {
        return [
            'ok'    => false,
            'error' => 'E-invoice IRP is not configured.',
        ];
    }
}
