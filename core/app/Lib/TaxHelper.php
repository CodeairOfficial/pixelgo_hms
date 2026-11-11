<?php

namespace App\Lib;

use App\Models\HotelSetting;

/**
 * Sprint 4 — India GST helpers.
 *
 * Two canonical rules:
 *
 *   - Hotel room tariff:
 *       <  ₹7,500/night → 12% GST (with ITC)
 *       >= ₹7,500/night → 18% GST (with ITC)
 *     The old AC vs non-AC distinction is obsolete as of the 2025
 *     "specified premises" notification.
 *
 *   - Restaurant / F&B:
 *       Standalone (not inside specified premises)        → 5% GST w/o ITC
 *       Inside specified-premises hotel                   → 18% GST w/ ITC
 *     A hotel is "specified premises" if any unit's prior-FY accommodation
 *     supply exceeded ₹7,500/night — stored as hotel_settings.is_specified_premises.
 *
 * Both helpers are opt-in: the vendor must set
 * general_settings.gst_calculation_mode = 'gst_tiered' to activate. While
 * the flag is at its default 'legacy', callers fall back to the existing
 * flat tax_percentage so old deployments don't suddenly change tax totals.
 */
class TaxHelper
{
    public const HOTEL_LOW_TIER_PCT  = 12.0;
    public const HOTEL_HIGH_TIER_PCT = 18.0;

    public const FNB_STANDALONE_PCT = 5.0;
    public const FNB_PREMISES_PCT   = 18.0;

    public const HOTEL_TIER_THRESHOLD = 7500.0; // ₹/night

    /**
     * Return the applicable GST % for a per-night room rate.
     *
     * @param float|null $fallbackFlatPct What to return when the engine is
     *                                    in 'legacy' mode (the existing
     *                                    `hotel_settings.tax_percentage`).
     */
    public static function computeRoomGstRate(float $nightlyRate, ?float $fallbackFlatPct = null): float
    {
        if (!self::tieredEnabled()) {
            return $fallbackFlatPct ?? 0.0;
        }
        return $nightlyRate < self::HOTEL_TIER_THRESHOLD
            ? self::HOTEL_LOW_TIER_PCT
            : self::HOTEL_HIGH_TIER_PCT;
    }

    /**
     * Return the applicable GST % for F&B / bar items at the given hotel.
     */
    public static function computeFnbGstRate(?HotelSetting $hotelSetting = null, ?float $fallbackFlatPct = null): float
    {
        if (!self::tieredEnabled()) {
            return $fallbackFlatPct ?? 0.0;
        }
        $isSpecified = $hotelSetting && (bool) $hotelSetting->is_specified_premises;
        return $isSpecified ? self::FNB_PREMISES_PCT : self::FNB_STANDALONE_PCT;
    }

    /**
     * Cheap toggle check — the migration defaults `gst_calculation_mode`
     * to 'legacy' so existing tax behaviour is preserved until the vendor
     * (or admin) flips the flag.
     */
    public static function tieredEnabled(): bool
    {
        try {
            $mode = gs('gst_calculation_mode');
            return is_string($mode) && strtolower($mode) === 'gst_tiered';
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Mask an Aadhaar number per UIDAI guidance (first 8 digits hidden,
     * last 4 visible). Non-Aadhaar identifiers are returned unchanged.
     *
     * Sprint 4: this is used when persisting a guest's id_proof_number to
     * ensure raw Aadhaar isn't sitting at rest.
     */
    public static function maskAadhaar(?string $type, ?string $number): ?string
    {
        if (!$number) {
            return $number;
        }
        $normalisedType = strtolower((string) $type);
        if ($normalisedType !== 'aadhaar' && $normalisedType !== 'aadhar') {
            return $number;
        }
        // Allow spaces/dashes in input — strip first.
        $digits = preg_replace('/\D+/', '', $number);
        if (strlen($digits) !== 12) {
            // Not a valid Aadhaar — store as-is rather than corrupt the data.
            return $number;
        }
        return 'XXXX-XXXX-' . substr($digits, -4);
    }

    /**
     * Get array of Indian States & Union Territories with their GST state codes.
     */
    public static function getStateList(): array
    {
        return [
            '01' => 'Jammu and Kashmir',
            '02' => 'Himachal Pradesh',
            '03' => 'Punjab',
            '04' => 'Chandigarh',
            '05' => 'Uttarakhand',
            '06' => 'Haryana',
            '07' => 'Delhi',
            '08' => 'Rajasthan',
            '09' => 'Uttar Pradesh',
            '10' => 'Bihar',
            '11' => 'Sikkim',
            '12' => 'Arunachal Pradesh',
            '13' => 'Nagaland',
            '14' => 'Manipur',
            '15' => 'Mizoram',
            '16' => 'Tripura',
            '17' => 'Meghalaya',
            '18' => 'Assam',
            '19' => 'West Bengal',
            '20' => 'Jharkhand',
            '21' => 'Odisha',
            '22' => 'Chhattisgarh',
            '23' => 'Madhya Pradesh',
            '24' => 'Gujarat',
            '26' => 'Dadra and Nagar Haveli and Daman and Diu',
            '27' => 'Maharashtra',
            '29' => 'Karnataka',
            '30' => 'Goa',
            '31' => 'Lakshadweep',
            '32' => 'Kerala',
            '33' => 'Tamil Nadu',
            '34' => 'Puducherry',
            '35' => 'Andaman and Nicobar Islands',
            '36' => 'Telangana',
            '37' => 'Andhra Pradesh',
            '38' => 'Ladakh'
        ];
    }

    /**
     * Determine GST supply type: intra-state or inter-state.
     * Hospitality (accommodation, F&B, event bookings, resorts) is always intra-state
     * based on business location, meaning CGST + SGST always applies.
     */
    public static function determineSupplyType(?string $businessStateCode, ?string $guestStateCode = null): string
    {
        // Hospitality services are taxed at the location of the immovable property / outlet.
        // Therefore, place of supply is always the business state, resulting in INTRA-state tax (CGST + SGST).
        return 'intra';
    }

    /**
     * Compute CGST, SGST, and IGST splits based on rate and supply type.
     */
    public static function computeGstSplit(float $taxableAmount, float $gstRate, string $supplyType = 'intra'): array
    {
        $totalTax = $taxableAmount * $gstRate / 100;
        
        if ($supplyType === 'inter') {
            return [
                'cgst' => 0.0,
                'sgst' => 0.0,
                'igst' => round($totalTax, 2),
                'total_tax' => round($totalTax, 2),
            ];
        }

        // Intra-state splits 50/50 between CGST and SGST
        $halfTax = round($totalTax / 2, 2);
        return [
            'cgst' => $halfTax,
            'sgst' => $halfTax,
            'igst' => 0.0,
            'total_tax' => round($totalTax, 2),
        ];
    }

    /**
     * Compute dynamic sequential GST invoice number.
     * Keeps it under 16 characters: e.g. GST-2627-000001
     */
    public static function generateGstInvoiceNumber($modelClass, $ownerId, $prefix = 'GST')
    {
        $year = date('y');
        $nextYear = date('y', strtotime('+1 year'));
        $fy = $year . $nextYear; // e.g. 2627

        $count = $modelClass::where('owner_id', $ownerId)->count() + 1;
        
        // prefix(3) + '-' + fy(4) + '-' + count(6) = 15 chars max
        return $prefix . '-' . $fy . '-' . str_pad($count, 6, '0', STR_PAD_LEFT);
    }
}

