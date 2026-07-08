<?php

namespace App\Contracts;

/**
 * Sprint 7.1 — IRP-agnostic invoice payload. Mirrors the e-invoice JSON
 * schema 1.1 (NIC) so providers can map directly without bespoke shapes
 * per call site.
 *
 * Callers build one of these from a Booking (or RestaurantOrder / BarOrder
 * for future F&B e-invoicing) and pass it to the active provider. The
 * provider takes care of provider-specific envelope wrapping.
 *
 * Required keys (validated by providers):
 *   - seller_gstin, seller_name, seller_address, seller_pincode,
 *     seller_state_code
 *   - buyer_gstin (or 'URP' for unregistered)
 *   - document_type ('INV' | 'CRN' | 'DBN')
 *   - document_number, document_date (YYYY-MM-DD)
 *   - line_items: list of [name, hsn, qty, unit, unit_price, total, gst_rate,
 *                          cgst, sgst, igst]
 *   - totals: [taxable_value, cgst, sgst, igst, total]
 */
final class EInvoicePayload
{
    public function __construct(
        public readonly array $seller,
        public readonly array $buyer,
        public readonly string $documentType,
        public readonly string $documentNumber,
        public readonly string $documentDate,
        public readonly array $lineItems,
        public readonly array $totals,
        public readonly array $extra = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'seller'         => $this->seller,
            'buyer'          => $this->buyer,
            'document_type'  => $this->documentType,
            'document_number'=> $this->documentNumber,
            'document_date'  => $this->documentDate,
            'line_items'     => $this->lineItems,
            'totals'         => $this->totals,
            'extra'          => $this->extra,
        ];
    }
}
