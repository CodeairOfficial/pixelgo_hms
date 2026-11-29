<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantTable extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_tables';

    protected $guarded = ['id'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(RestaurantArea::class, 'area_id');
    }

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