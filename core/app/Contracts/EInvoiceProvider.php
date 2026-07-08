<?php

namespace App\Contracts;

/**
 * Sprint 7.1 — E-invoice IRP provider contract.
 *
 * India mandates e-invoice IRN + QR for B2B invoices when turnover exceeds
 * ₹5 Cr. Three live providers commonly used by Indian hospitality SaaS:
 *   - NIC (the government IRP) — direct integration
 *   - ClearTax — SDK + sandbox
 *   - Cygnet — SaaS connector
 *
 * Each provider has different auth, URLs, and rate-limits, but the contract
 * the rest of the app needs is identical:
 *   1. Cancel an existing IRN.
 *   2. Generate an IRN for an invoice payload.
 *   3. Render the QR for an existing IRN.
 *
 * Implementations live under `App\Services\EInvoice\Providers\*`. The
 * binding is registered in a service provider so callers always resolve
 * via the container — letting us swap providers without rewriting callers.
 *
 * The default binding is [[NullEInvoiceProvider]] which returns "not
 * configured" responses — safe in test environments and on servers where
 * no IRP credentials have been provisioned. Real provider implementations
 * are stubbed with the exact API shape but DO NOT contain credentials.
 */
interface EInvoiceProvider
{
    public function name(): string;

    public function isConfigured(): bool;

    /**
     * Generate an IRN. Returns an array shape:
     *   ['ok' => bool, 'irn' => string, 'ack_no' => string|null,
     *    'ack_date' => string|null, 'qr_code' => string|null, 'error' => string|null]
     */
    public function generateIrn(EInvoicePayload $payload): array;

    /**
     * Cancel an IRN. Returns ['ok' => bool, 'error' => string|null].
     */
    public function cancelIrn(string $irn, string $reasonCode, string $remarks): array;
}
