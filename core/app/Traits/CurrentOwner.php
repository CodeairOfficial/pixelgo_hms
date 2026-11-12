<?php

namespace App\Traits;

use Illuminate\Support\Facades\Schema;

trait CurrentOwner
{
    public function scopeCurrentOwner($query, $relation = null)
    {
        if ($relation) {
            return $query->whereHas($relation, function ($q) {
                $q->currentOwner();
            });
        }

        $ownerId = getOwnerParentId();
        $hotelId = function_exists('getCurrentHotelId') ? getCurrentHotelId() : 0;
        $outletId = function_exists('getCurrentOutletId') ? getCurrentOutletId() : 0;

        if (Schema::hasColumn($query->from, 'owner_id')) {
            // Group 9: rows are stored under owner_id OR vendor_id
            // (inventory/damage/waste/return/movement/purchase saves set
            // vendor_id only), so match either — the same convention
            // Restaurant*.scopeForCurrentVendor already uses.
            if (Schema::hasColumn($query->from, 'vendor_id')) {
                $query = $query->where(function ($q) use ($ownerId) {
                    $q->where('owner_id', $ownerId)->orWhere('vendor_id', $ownerId);
                });
            } else {
                $query = $query->where('owner_id', $ownerId);
            }
            
            // First check for outlet_id (new multi-outlet system)
            if ($outletId && Schema::hasColumn($query->from, 'outlet_id')) {
                // Group 9: NULL outlet = unassigned, visible everywhere
                // (the app's own saves leave outlet_id NULL).
                $query = $query->where(function ($q) use ($outletId) {
                    $q->where('outlet_id', $outletId)->orWhereNull('outlet_id');
                });
            }
            // Fallback to hotel_id for backward compatibility
            elseif ($hotelId && Schema::hasColumn($query->from, 'hotel_id')) {
                $query = $query->where('hotel_id', $hotelId);
            }
            return $query;
        }

        if (Schema::hasColumn($query->from, 'vendor_id')) {
            $query = $query->where('vendor_id', $ownerId);
            
            // First check for outlet_id (new multi-outlet system)
            if ($outletId && Schema::hasColumn($query->from, 'outlet_id')) {
                // Group 9: NULL outlet = unassigned, visible everywhere
                // (the app's own saves leave outlet_id NULL).
                $query = $query->where(function ($q) use ($outletId) {
                    $q->where('outlet_id', $outletId)->orWhereNull('outlet_id');
                });
            }
            // Fallback to hotel_id for backward compatibility
            elseif ($hotelId && Schema::hasColumn($query->from, 'hotel_id')) {
                $query = $query->where('hotel_id', $hotelId);
            }
            return $query;
        }

        return $query;
    }

    public function scopeOwnerOnly($query, $relation = null)
    {
        if ($relation) {
            return $query->whereHas($relation, function ($q) {
                $q->ownerOnly();
            });
        }

        $ownerId = getOwnerParentId();

        if (Schema::hasColumn($query->from, 'owner_id')) {
            return $query->where('owner_id', $ownerId);
        }

        if (Schema::hasColumn($query->from, 'vendor_id')) {
            return $query->where('vendor_id', $ownerId);
        }

        return $query;
    }
}
