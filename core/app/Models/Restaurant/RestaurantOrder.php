<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Restaurant\RestaurantOrderPayment;
use App\Models\Guest;

class RestaurantOrder extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_orders';

    protected $guarded = ['id'];

    public function items(): HasMany
    {
        return $this->hasMany(RestaurantOrderItem::class, 'order_id');
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(RestaurantOrderPayment::class, 'order_id');
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class, 'guest_id');
    }

    /**
     * Scope to the current vendor's orders with outlet awareness.
     *
     * restaurant_orders carries both owner_id and vendor_id columns from
     * legacy migrations, so we OR them together to catch every row. When
     * an outlet is selected, also restrict to that outlet — legacy rows
     * have outlet_id backfilled in the 2026_05_23_110000 migration.
     *
     * Pass $acrossOutlets = true for the "all outlets" / vendor-wide
     * rollup variant used by reports with an "All Hotels" toggle.
     */
    public function scopeForCurrentVendor($query, bool $acrossOutlets = false)
    {
        $vendorId = getOwnerParentId();
        $outletId = !$acrossOutlets && function_exists('getCurrentOutletId')
            ? getCurrentOutletId()
            : 0;

        return $query
            ->where(function ($q) use ($vendorId) {
                $q->where('owner_id', $vendorId)
                  ->orWhere('vendor_id', $vendorId);
            })
            ->when($outletId, fn($q, $oid) => $q->where(function ($qq) use ($oid) {
                // Group 9: NULL outlet = unassigned, visible everywhere.
                $qq->where('outlet_id', $oid)->orWhereNull('outlet_id');
            }));
    }
}
