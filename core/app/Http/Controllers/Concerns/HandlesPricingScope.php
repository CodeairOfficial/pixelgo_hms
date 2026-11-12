<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

/**
 * Shared helpers for the four pricing controllers (Seasonal/Demand/Discount/
 * Corporate) so they can target any pricable scope — RoomType, ResortPackage,
 * EventVenue — instead of being hotel-room-type-only.
 *
 * The morph map is registered in AppServiceProvider::boot and uses short
 * aliases: "room_type", "resort_package", "event_venue".
 *
 * Sprint 2.1: this trait was introduced as part of generalising the engine
 * so resort and banquet vendors can author their own seasonal / demand /
 * discount / corporate rules — feature parity with the hotel module.
 */
trait HandlesPricingScope
{
    /** All supported polymorphic scope keys. */
    protected array $supportedPricableTypes = ['room_type', 'resort_package', 'event_venue'];

    /**
     * Resolve the (pricable_type, pricable_id) pair from a request.
     *
     * Accepts BOTH:
     *  - new explicit form:  `pricable_type` + `pricable_id`
     *  - legacy hotel form:  `room_type_id` (implies pricable_type=room_type)
     *
     * Returns `[type, id]` or `[null, null]` if no scope was provided
     * (which the controllers treat as "applies to all" for the active mode).
     */
    protected function resolvePricable(Request $request): array
    {
        $type = $request->input('pricable_type');
        $id   = $request->input('pricable_id');

        if ($type && $id && in_array($type, $this->supportedPricableTypes, true)) {
            return [$type, (int) $id];
        }

        // Legacy fallback — old Flutter builds and the Hotel-only web UI.
        if ($request->filled('room_type_id')) {
            return ['room_type', (int) $request->room_type_id];
        }

        return [null, null];
    }

    /**
     * Materialise a writable column set from request input.
     *
     * Always populates both `pricable_type`/`pricable_id` AND `room_type_id`
     * (when the scope is room_type) so old code reading `roomType()` keeps
     * working without migration of consumers.
     */
    protected function pricableColumns(Request $request): array
    {
        [$type, $id] = $this->resolvePricable($request);
        if (!$type || !$id) {
            return ['pricable_type' => null, 'pricable_id' => null, 'room_type_id' => null];
        }
        return [
            'pricable_type' => $type,
            'pricable_id'   => $id,
            // Keep the legacy room_type_id column in sync when the scope is
            // room_type. For resort_package / event_venue the legacy column
            // stays null — its FK was relaxed by the polymorphic migration.
            'room_type_id'  => $type === 'room_type' ? $id : null,
        ];
    }

    /**
     * Map a UI "adjustment_type" string (the Flutter form's wording) onto
     * the database `pricing_type` enum, which is "percentage" | "fixed_amount".
     */
    protected function normalisePricingType(?string $input): string
    {
        return $input === 'fixed' || $input === 'fixed_amount' ? 'fixed_amount' : 'percentage';
    }

    /**
     * Pre-Sprint-2.1 the controllers wrote `adjustment_type` / `adjustment_value`
     * into the database — but those columns don't exist. Eloquent silently
     * dropped them, leaving rules with no actual price adjustment. This helper
     * normalises a single `adjustment_value` into the three real columns
     * (`daily_adjustment`, `hourly_adjustment`, `monthly_adjustment`).
     *
     * When the Flutter form sends a specific booking_type ('daily'/'hourly'/
     * 'monthly'), that one column receives the value; otherwise the value is
     * applied uniformly across all three so existing single-rate UIs still work.
     */
    protected function pricingAdjustments(Request $request): array
    {
        $value = (float) ($request->input('adjustment_value') ?? 0);
        $type  = $request->input('booking_type'); // optional

        $cols = [
            'daily_adjustment'   => 0,
            'hourly_adjustment'  => 0,
            'monthly_adjustment' => 0,
        ];

        if ($type && array_key_exists($type . '_adjustment', $cols)) {
            $cols[$type . '_adjustment'] = $value;
        } else {
            $cols['daily_adjustment']   = $value;
            $cols['hourly_adjustment']  = $value;
            $cols['monthly_adjustment'] = $value;
        }

        // Honour explicit per-booking-type values when the Flutter form
        // ships fields named exactly like the columns.
        foreach ($cols as $col => $_) {
            if ($request->filled($col)) {
                $cols[$col] = (float) $request->input($col);
            }
        }

        return $cols;
    }

    /**
     * Map a demand rule's trigger (condition + value [+ max]) onto the
     * real occupancy-threshold columns the resolver reads
     * (occupancy_threshold_min/max).
     *
     * Group 9 (FA-336): the controllers used to put trigger_condition /
     * trigger_value / trigger_value_max into the payload, but those
     * columns do not exist and Eloquent silently dropped them — every
     * rule kept the 0/100 defaults, so the resolver matched every rule
     * at every occupancy and the thresholds the owner set never applied.
     *
     * Only occupancy_based rules get a mapped band. The other demand
     * types (booking_velocity, seasonal_demand, event_based,
     * day_of_week) have no resolver branch that reads their trigger,
     * so mapping their values onto an occupancy band would change
     * their meaning; they keep the open 0/100 band.
     */
    protected function demandThresholds(Request $request): array
    {
        if ($request->input('demand_type') !== 'occupancy_based') {
            return ['occupancy_threshold_min' => 0, 'occupancy_threshold_max' => 100];
        }
        $v = (int) ($request->input('trigger_value') ?? 0);
        $vMax = (int) ($request->input('trigger_value_max') ?? $v);
        $v = max(0, min(100, $v));
        $vMax = max(0, min(100, $vMax));
        return match ($request->input('trigger_condition')) {
            'greater_than' => ['occupancy_threshold_min' => $v, 'occupancy_threshold_max' => 100],
            'less_than' => ['occupancy_threshold_min' => 0, 'occupancy_threshold_max' => $v],
            'equal_to' => ['occupancy_threshold_min' => $v, 'occupancy_threshold_max' => $v],
            'between' => ['occupancy_threshold_min' => min($v, $vMax), 'occupancy_threshold_max' => max($v, $vMax)],
            default => ['occupancy_threshold_min' => 0, 'occupancy_threshold_max' => 100],
        };
    }

    /**
     * Fetch the scope-options dropdown for the active pricable_type so the
     * Flutter pricing screens can render a single, scope-aware UI without
     * baking endpoint URLs per business mode.
     *
     * Example responses:
     *   room_type      → [{id, name}, ...] hotel RoomType rows for this owner
     *   resort_package → [{id, name}, ...] ResortPackage rows
     *   event_venue    → [{id, name}, ...] EventVenue rows
     */
    protected function pricableOptions(string $type, int $ownerId): array
    {
        switch ($type) {
            case 'resort_package':
                return \App\Models\ResortPackage::where('owner_id', $ownerId)
                    ->where('status', 1)
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->toArray();
            case 'event_venue':
                return \App\Models\EventVenue::where('owner_id', $ownerId)
                    ->where('status', 1)
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->toArray();
            case 'room_type':
            default:
                return \App\Models\RoomType::where('owner_id', $ownerId)
                    ->where('status', 1)
                    ->orderBy('name')
                    ->get(['id', 'name'])
                    ->toArray();
        }
    }
}
