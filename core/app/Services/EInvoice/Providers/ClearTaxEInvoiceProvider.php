<?php

namespace App\Services\EInvoice\Providers;

use App\Contracts\EInvoiceProvider;
use App\Contracts\EInvoicePayload;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Sprint 7.1 — ClearTax IRP provider scaffold.
 *
 * Endpoint shapes mirror the public ClearTax e-invoice documentation
 * (https://docs.cleartax.in/cleartax-e-invoicing-rest-api/) but ARE NOT
 * configured with credentials. The credentials are pulled from `config/services.php`
 * which reads env vars `CLEARTAX_*` — only set on real deployments.
 *
 * Until those env vars are populated, [[isConfigured]] returns false and the
 * service provider falls back to NullEInvoiceProvider.
 *
 * This file deliberately does NOT include API keys, sandboxes that ship the
 * vendor's master credentials, or pre-configured URLs. Production deployers
 * must obtain their own ClearTax account.
 */
class ClearTaxEInvoiceProvider implements EInvoiceProvider
{
    public function name(): string { return 'cleartax'; }

    public function isConfigured(): bool
    {
        return !empty(config('services.cleartax.token'))
            && !empty(config('services.cleartax.gstin'));
    }

    public function generateIrn(EInvoicePayload $payload): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'ClearTax credentials missing.'];
        }

        try {
            $response = Http::withToken(config('services.cleartax.token'))
                ->withHeaders([
                    'gstin'        => config('services.cleartax.gstin'),
                    'X-Cleartax-Auth-Token' => config('services.cleartax.token'),
                ])
                ->baseUrl(rtrim(config('services.cleartax.base_url', 'https://einvoicing.cleartax.in/api'), '/'))
                ->post('/eivital/v1.04/invoice', $this->mapPayload($payload));

            $body = $response->json();
            if (!$response->successful()) {
                Log::warning('ClearTax IRN gen failed', ['status' => $response->status(), 'body' => $body]);
                return ['ok' => false, 'error' => $body['message'] ?? 'ClearTax HTTP ' . $response->status()];
            }

            return [
                'ok'       => true,
                'irn'      => $body['Irn'] ?? $body['irn'] ?? null,
                'ack_no'   => $body['AckNo'] ?? null,
                'ack_date' => $body['AckDt'] ?? null,
                'qr_code'  => $body['SignedQRCode'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::error('ClearTax IRN gen exception: ' . $e->getMessage());
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function cancelIrn(string $irn, string $reasonCode, string $remarks): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'ClearTax credentials missing.'];
        }
        try {
            $response = Http::withToken(config('services.cleartax.token'))
                ->withHeaders(['gstin' => config('services.cleartax.gstin')])
                ->baseUrl(rtrim(config('services.cleartax.base_url', 'https://einvoicing.cleartax.in/api'), '/'))
                ->post('/eivital/v1.04/invoice/cancel', [
                    'Irn'      => $irn,
                    'CnlRsn'   => $reasonCode,
                    'CnlRem'   => $remarks,
                ]);
            if (!$response->successful()) {
                return ['ok' => false, 'error' => $response->json('message') ?? 'ClearTax cancel HTTP ' . $response->status()];
            }
            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Map our internal EInvoicePayload to ClearTax's IRP payload shape.
     * Truncated for the IRN-generation path; cancel uses a tiny payload.
     */
    protected function mapPayload(EInvoicePayload $p): array
    {
        return [
            'Version' => '1.1',
            'TranDtls' => [
                'TaxSch' => 'GST',
                'SupTyp' => 'B2B',
            ],
            'DocDtls' => [
                'Typ' => $p->documentType, // INV | CRN | DBN
                'No'  => $p->documentNumber,
                'Dt'  => date('d/m/Y', strtotime($p->documentDate)),
            ],
            'SellerDtls' => [
                'Gstin'  => $p->seller['gstin'] ?? null,
                'LglNm'  => $p->seller['name'] ?? null,
                'Addr1'  => $p->seller['address'] ?? null,
                'Loc'    => $p->seller['city'] ?? null,
                'Pin'    => $p->seller['pincode'] ?? null,
                'Stcd'   => $p->seller['state_code'] ?? null,
            ],
            'BuyerDtls' => [
                'Gstin'  => $p->buyer['gstin'] ?? 'URP',
                'LglNm'  => $p->buyer['name'] ?? null,
                'Pos'    => $p->buyer['state_code'] ?? null,
                'Addr1'  => $p->buyer['address'] ?? null,
                'Loc'    => $p->buyer['city'] ?? null,
                'Pin'    => $p->buyer['pincode'] ?? null,
                'Stcd'   => $p->buyer['state_code'] ?? null,
            ],
            'ItemList' => array_map(function ($i, $idx) {
                return [
                    'SlNo'      => (string) ($idx + 1),
                    'PrdDesc'   => $i['name'] ?? '',
                    'HsnCd'     => $i['hsn'] ?? '',
                    'Qty'       => $i['qty'] ?? 1,
                    'Unit'      => $i['unit'] ?? 'NOS',
                    'UnitPrice' => $i['unit_price'] ?? 0,
                    'TotAmt'    => $i['total'] ?? 0,
                    'GstRt'     => $i['gst_rate'] ?? 0,
                    'CgstAmt'   => $i['cgst'] ?? 0,
                    'SgstAmt'   => $i['sgst'] ?? 0,
                    'IgstAmt'   => $i['igst'] ?? 0,
                ];
            }, $p->lineItems, array_keys($p->lineItems)),
            'ValDtls' => [
                'AssVal'   => $p->totals['taxable_value'] ?? 0,
                'CgstVal'  => $p->totals['cgst'] ?? 0,
                'SgstVal'  => $p->totals['sgst'] ?? 0,
                'IgstVal'  => $p->totals['igst'] ?? 0,
                'TotInvVal'=> $p->totals['total'] ?? 0,
            ],
        ];
    }
}
