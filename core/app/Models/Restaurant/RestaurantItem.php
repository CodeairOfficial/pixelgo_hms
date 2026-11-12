<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Model;
use App\Traits\CurrentOwner;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantItem extends Model
{
    use CurrentOwner;
    protected $table = 'restaurant_items';

    protected $guarded = ['id'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(RestaurantCategory::class, 'category_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(RestaurantGroup::class, 'group_id');
    }

    public function variants()
    {
        return $this->hasMany(RestaurantItemVariant::class, 'item_id');
    }

    public function recipes()
    {
        return $this->hasMany(RestaurantItemRecipe::class, 'item_id');
    }

    public function primaryInventoryItem(): BelongsTo
    {
        return $this->belongsTo(RestaurantInventoryItem::class, 'primary_inventory_item_id');
    }

    /**
     * Scope to the current vendor's items with outlet awareness.
     * Same shape as RestaurantOrder::forCurrentVendor — restaurant_items
     * also has both owner_id and vendor_id columns.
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