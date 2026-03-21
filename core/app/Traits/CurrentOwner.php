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

        if (Schema::hasColumn($query->from, 'owner_id')) {
            $query = $query->where('owner_id', $ownerId);
            if ($hotelId && Schema::hasColumn($query->from, 'hotel_id')) {
                $query = $query->where('hotel_id', $hotelId);
            }
            return $query;
        }

        if (Schema::hasColumn($query->from, 'vendor_id')) {
            $query = $query->where('vendor_id', $ownerId);
            if ($hotelId && Schema::hasColumn($query->from, 'hotel_id')) {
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
