<?php

namespace App\Services;

use App\Models\CorporateRate;
use App\Models\DemandPricingRule;
use App\Models\DiscountRule;
use App\Models\MuhuratDate;
use App\Models\SeasonalPricingRule;
use Carbon\Carbon;

/**
 * Sprint 5.1 — Pricing rate-resolver.
 *
 * Sprint 2.1 built the polymorphic rule CRUD (Seasonal / Demand / Discount /
 * Corporate keyed on pricable_type + pricable_id) and Sprint 2.2 added the
 * muhurat calendar. This service is the **consumer** that reads those rules
 * at booking-creation time and returns the adjusted rate.
 *
 * Stacking order (each step uses the output of the previous as its base):
 *   1. Start with $baseRate
 *   2. Seasonal adjustment   (matching pricable + date in range + applicable_day)
 *   3. Muhurat multiplier    (auspicious date premium, e.g. 1.5×)
 *   4. Demand adjustment     (requires `occupancy_pct` in context)
 *   5. Discount              (early_bird / last_minute / group / length_of_stay)
 *   6. Corporate override    (fixed rate replaces; percentage stacks)
 *
 * Each rule type respects its own `priority` column — highest wins within a
 * given type. The result is an immutable PricingResult that callers can log
 * to the pricing_logs table for audit.
 *
 * Inputs that callers must supply when calling [[resolveRate]]:
 *   - baseRate         (float)
 *   - pricableType     (string: room_type | resort_package | event_venue)
 *   - pricableId       (int)
 *   - ownerId          (int)
 *   - forDate          (Carbon — the per-night date being priced)
 *   - context (optional array):
 *       - days_in_advance     (int)        — for early_bird / last_minute
 *       - hours_before_checkin(int)        — for last_minute
 *       - occupancy_pct       (int 0-100)  — for demand rules; if missing demand is skipped
 *       - minimum_rooms       (int)        — current booking room count
 *       - minimum_nights      (int)        — current stay length
 *       - corporate_id        (int|null)   — set if a contract was matched by company
 *       - booking_type        (string)     — daily|hourly|monthly (default 'daily')
 *
 * Booking-type aware: rules carry separate daily_adjustment / hourly_adjustment
 * / monthly_adjustment columns. The resolver picks the column matching the
 * booking_type, defaulting to `daily_adjustment` when the type is unknown.
 */
class PricingResolver
{
    /**
     * Main entry — return a PricingResult describing the adjusted rate.
     */
    public function resolveRate(
        float $baseRate,
        string $pricableType,
        int $pricableId,
        int $ownerId,
        Carbon $forDate,
        array $context = []
    ): PricingResult {
        $current = $baseRate;
        $applied = [];

        $bookingType = $context['booking_type'] ?? 'daily';
        $adjColumn   = in_array($bookingType, ['daily', 'hourly', 'monthly'], true)
            ? $bookingType . '_adjustment'
            : 'daily_adjustment';

        // -------- 1. Seasonal --------
        $seasonal = $this->bestSeasonalRule($pricableType, $pricableId, $ownerId, $forDate);
        if ($seasonal) {
            $value = (float) ($seasonal->{$adjColumn} ?? 0);
            $delta = $seasonal->pricing_type === 'fixed_amount'
                ? $value
                : ($current * $value / 100);
            $current += $delta;
            $applied['seasonal'] = [
                'id'           => $seasonal->id,
                'name'         => $seasonal->name,
                'pricing_type' => $seasonal->pricing_type,
                'value'        => $value,
                'delta'        => round($delta, 2),
            ];
        }

        // -------- 2. Muhurat multiplier --------
        $muhurat = $this->muhuratFor($pricableType, $ownerId, $forDate);
        if ($muhurat) {
            $multiplier = (float) $muhurat->multiplier;
            $delta      = $current * ($multiplier - 1);
            $current   += $delta;
            $applied['muhurat'] = [
                'id'         => $muhurat->id,
                'name'       => $muhurat->name,
                'multiplier' => $multiplier,
                'delta'      => round($delta, 2),
            ];
        }

        // -------- 3. Demand --------
        if (isset($context['occupancy_pct'])) {
            $demand = $this->bestDemandRule(
                $pricableType,
                $pricableId,
                $ownerId,
                (int) $context['occupancy_pct'],
                (int) ($context['days_in_advance'] ?? 0)
            );
            if ($demand) {
                $value = (float) ($demand->{$adjColumn} ?? 0);
                $delta = $demand->pricing_type === 'fixed_amount'
                    ? $value
                    : ($current * $value / 100);
                $current += $delta;
                $applied['demand'] = [
                    'id'           => $demand->id,
                    'name'         => $demand->name,
                    'pricing_type' => $demand->pricing_type,
                    'value'        => $value,
                    'delta'        => round($delta, 2),
                ];
            }
        }

        // -------- 4. Discount --------
        $discounts = $this->matchingDiscounts(
            $pricableType,
            $pricableId,
            $ownerId,
            $forDate,
            $context
        );
        foreach ($discounts as $rule) {
            $value = (float) $rule->discount_value;
            $cut   = $rule->pricing_type === 'fixed_amount'
                ? $value
                : ($current * $value / 100);
            // Cap percentage discounts at maximum_discount_amount when set.
            if ($rule->maximum_discount_amount !== null && $rule->maximum_discount_amount > 0) {
                $cut = min($cut, (float) $rule->maximum_discount_amount);
            }
            $current -= $cut;
            $applied['discounts'][] = [
                'id'            => $rule->id,
                'name'          => $rule->name,
                'discount_type' => $rule->discount_type,
                'value'         => $value,
                'cut'           => round($cut, 2),
            ];
            if (!$rule->combinable_with_other_discounts) {
                break;
            }
        }

        // -------- 5. Corporate --------
        if (!empty($context['corporate_id'])) {
            $corporate = CorporateRate::where('id', $context['corporate_id'])
                ->where('owner_id', $ownerId)
                ->where('is_active', true)
                ->whereDate('contract_start_date', '<=', $forDate)
                ->whereDate('contract_end_date',   '>=', $forDate)
                ->first();
            if ($corporate) {
                $before = $current;
                if ($corporate->rate_type === 'fixed_rate' && $corporate->daily_rate !== null) {
                    $current = (float) $corporate->daily_rate;
                } elseif ($corporate->rate_type === 'percentage_discount' && $corporate->discount_percentage !== null) {
                    $current -= $current * ((float) $corporate->discount_percentage / 100);
                } elseif ($corporate->rate_type === 'fixed_discount' && $corporate->daily_rate !== null) {
                    // daily_rate column is reused as the fixed off amount here per the migration's comment.
                    $current -= (float) $corporate->daily_rate;
                }
                $applied['corporate'] = [
                    'id'        => $corporate->id,
                    'company'   => $corporate->company_name,
                    'rate_type' => $corporate->rate_type,
                    'delta'     => round($current - $before, 2),
                ];
            }
        }

        // Never quote a negative rate.
        if ($current < 0) {
            $current = 0;
        }

        return new PricingResult(
            baseRate: $baseRate,
            finalRate: round($current, 2),
            applied: $applied,
            forDate: $forDate->toDateString()
        );
    }

    // ──────────────────────────────────────────────────────────────────

    protected function bestSeasonalRule(string $pricableType, int $pricableId, int $ownerId, Carbon $forDate)
    {
        $dayOfWeek = strtolower($forDate->englishDayOfWeek);

        return SeasonalPricingRule::query()
            ->where('owner_id', $ownerId)
            ->where('is_active', true)
            ->where(function ($q) use ($pricableType, $pricableId) {
                $q->where(function ($q2) use ($pricableType, $pricableId) {
                    $q2->where('pricable_type', $pricableType)->where('pricable_id', $pricableId);
                });
                if ($pricableType === 'room_type') {
                    $q->orWhere('room_type_id', $pricableId);
                }
            })
            ->whereDate('start_date', '<=', $forDate)
            ->whereDate('end_date',   '>=', $forDate)
            ->orderByDesc('priority')
            ->get()
            ->first(function ($rule) use ($dayOfWeek) {
                return empty($rule->applicable_days) ||
                    in_array($dayOfWeek, (array) $rule->applicable_days, true);
            });
    }

    protected function bestDemandRule(string $pricableType, int $pricableId, int $ownerId, int $occupancyPct, int $daysInAdvance)
    {
        return DemandPricingRule::query()
            ->where('owner_id', $ownerId)
            ->where('is_active', true)
            ->where(function ($q) use ($pricableType, $pricableId) {
                $q->where(function ($q2) use ($pricableType, $pricableId) {
                    $q2->where('pricable_type', $pricableType)->where('pricable_id', $pricableId);
                });
                if ($pricableType === 'room_type') {
                    $q->orWhere('room_type_id', $pricableId);
                }
            })
            ->where('occupancy_threshold_min', '<=', $occupancyPct)
            ->where('occupancy_threshold_max', '>=', $occupancyPct)
            ->where(function ($q) use ($daysInAdvance) {
                $q->whereNull('days_in_advance')
                  ->orWhere('days_in_advance', '<=', $daysInAdvance);
            })
            ->orderByDesc('priority')
            ->first();
    }

    /**
     * Discount rules — return all that match in priority order. Caller
     * stops iterating after the first non-combinable hit.
     */
    protected function matchingDiscounts(string $pricableType, int $pricableId, int $ownerId, Carbon $forDate, array $context)
    {
        $dayOfWeek = strtolower($forDate->englishDayOfWeek);

        $rules = DiscountRule::query()
            ->where('owner_id', $ownerId)
            ->where('is_active', true)
            ->where(function ($q) use ($pricableType, $pricableId) {
                $q->where(function ($q2) use ($pricableType, $pricableId) {
                    $q2->where('pricable_type', $pricableType)->where('pricable_id', $pricableId);
                });
                $q->orWhereNull('pricable_id'); // discount can apply to all
                if ($pricableType === 'room_type') {
                    $q->orWhere('room_type_id', $pricableId)
                      ->orWhereNull('room_type_id');
                }
            })
            ->where(function ($q) use ($forDate) {
                $q->whereNull('valid_from')->orWhereDate('valid_from', '<=', $forDate);
            })
            ->where(function ($q) use ($forDate) {
                $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', $forDate);
            })
            ->orderByDesc('priority')
            ->get();

        $daysInAdvance      = (int) ($context['days_in_advance'] ?? 0);
        $hoursBeforeCheckin = (int) ($context['hours_before_checkin'] ?? 0);
        $minimumRooms       = (int) ($context['minimum_rooms'] ?? 0);
        $minimumNights      = (int) ($context['minimum_nights'] ?? 0);

        return $rules->filter(function ($rule) use ($dayOfWeek, $daysInAdvance, $hoursBeforeCheckin, $minimumRooms, $minimumNights) {
            if (!empty($rule->applicable_days) && !in_array($dayOfWeek, (array) $rule->applicable_days, true)) {
                return false;
            }
            switch ($rule->discount_type) {
                case 'early_bird':
                    if ($rule->days_in_advance_min && $daysInAdvance < $rule->days_in_advance_min) return false;
                    if ($rule->days_in_advance_max && $daysInAdvance > $rule->days_in_advance_max) return false;
                    return true;
                case 'last_minute':
                    if ($rule->hours_before_checkin && $hoursBeforeCheckin > $rule->hours_before_checkin) return false;
                    return true;
                case 'group_booking':
                    if ($rule->minimum_rooms && $minimumRooms < $rule->minimum_rooms) return false;
                    return true;
                case 'length_of_stay':
                    if ($rule->minimum_nights && $minimumNights < $rule->minimum_nights) return false;
                    return true;
                case 'custom':
                default:
                    return true;
            }
        });
    }

    protected function muhuratFor(string $pricableType, int $ownerId, Carbon $forDate)
    {
        return MuhuratDate::visibleTo($ownerId)
            ->forPricableType($pricableType)
            ->whereDate('date', $forDate)
            ->orderByDesc('multiplier')
            ->first();
    }
}
