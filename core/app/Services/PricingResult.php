<?php

namespace App\Services;

/**
 * Sprint 5.1 — immutable result returned by [[PricingResolver::resolveRate]].
 *
 * Captures the base rate, the final adjusted rate, and a breakdown of which
 * rules fired in which order. Suitable for persistence to the pricing_logs
 * table (created in migration 2025_01_31_120005_create_pricing_logs_table).
 */
final class PricingResult
{
    public function __construct(
        public readonly float $baseRate,
        public readonly float $finalRate,
        public readonly array $applied,
        public readonly string $forDate,
    ) {
    }

    public function delta(): float
    {
        return round($this->finalRate - $this->baseRate, 2);
    }

    public function toArray(): array
    {
        return [
            'base_rate'  => $this->baseRate,
            'final_rate' => $this->finalRate,
            'delta'      => $this->delta(),
            'for_date'   => $this->forDate,
            'applied'    => $this->applied,
        ];
    }
}
