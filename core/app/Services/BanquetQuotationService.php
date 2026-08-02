<?php

namespace App\Services;

class BanquetQuotationService
{
    /**
     * Generate instant 30-second banquet quotation estimate.
     */
    public function generateQuotation(array $input): array
    {
        $guestCount = max(1, (int)($input['guest_count'] ?? 100));
        $plateRate = (float)($input['plate_rate'] ?? 850);
        $taxPercent = (float)($input['tax_percent'] ?? 18);
        $hallRent = (float)($input['hall_rent'] ?? 0);
        $additionalCharges = (float)($input['additional_charges'] ?? 0);

        $cateringTotal = $guestCount * $plateRate;
        $subtotal = $cateringTotal + $hallRent + $additionalCharges;
        $gstAmount = round(($subtotal * $taxPercent) / 100, 2);
        $grandTotal = round($subtotal + $gstAmount, 2);

        $advanceRequired = round(($grandTotal * 30) / 100, 2);

        return [
            'guest_count' => $guestCount,
            'plate_rate' => $plateRate,
            'catering_total' => $cateringTotal,
            'hall_rent' => $hallRent,
            'additional_charges' => $additionalCharges,
            'subtotal' => $subtotal,
            'gst_amount' => $gstAmount,
            'tax_percent' => $taxPercent,
            'grand_total' => $grandTotal,
            'advance_required_30_pct' => $advanceRequired,
            'formatted_whatsapp_message' => "🎉 *Banquet Booking Estimate*\n" .
                "Guests: {$guestCount} Pax @ ₹{$plateRate}/plate\n" .
                "Subtotal: ₹{$subtotal}\n" .
                "GST ({$taxPercent}%): ₹{$gstAmount}\n" .
                "Total Estimated Amount: ₹{$grandTotal}\n" .
                "Advance to Lock Date (30%): ₹{$advanceRequired}",
        ];
    }
}
