<?php

namespace App\Services\Authorization;

use App\Constants\Status;
use App\Models\BusinessOutlet;
use App\Models\Owner;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Centralizes tenant, owner, staff, and outlet authorization checks so
 * middleware and controllers enforce identical isolation rules.
 */
class TenantAuthorizationService
{
    public function isPrimaryOwner(Owner $actor): bool
    {
        return (int) $actor->parent_id === 0;
    }

    public function resolveOwnerId(Owner $actor): int
    {
        return $this->isPrimaryOwner($actor) ? (int) $actor->id : (int) $actor->parent_id;
    }

    /**
     * Verify that the actor (and their parent owner, if staff) is active.
     */
    public function isActiveAccount(Owner $actor): bool
    {
        if ((int) $actor->status !== Status::USER_ACTIVE) {
            return false;
        }

        if (!$this->isPrimaryOwner($actor)) {
            $parent = Owner::select('id', 'parent_id', 'status')->find((int) $actor->parent_id);
            if (!$parent || (int) $parent->parent_id !== 0 || (int) $parent->status !== Status::USER_ACTIVE) {
                return false;
            }
        }

        return true;
    }

    /**
     * Return the list of outlet IDs a staff member is explicitly assigned to,
     * or null if the actor is a primary owner (unrestricted across their own outlets).
     *
     * @return int[]|null
     */
    public function getAssignedOutletIdsForStaff(Owner $actor): ?array
    {
        if ($this->isPrimaryOwner($actor)) {
            return null;
        }

        $ownerId = $this->resolveOwnerId($actor);
        $assignedOutletIds = [];

        if (!empty($actor->outlet_id)) {
            $assignedOutletIds[] = (int) $actor->outlet_id;
        }

        $hotelIds = [];
        if (Schema::hasTable('staff_outlets')) {
            $hotelIds = DB::table('staff_outlets')
                ->where('staff_id', $actor->id)
                ->pluck('hotel_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        if (!empty($actor->allowed_hotel_ids)) {
            $decoded = is_array($actor->allowed_hotel_ids)
                ? $actor->allowed_hotel_ids
                : json_decode((string) $actor->allowed_hotel_ids, true);
            if (is_array($decoded)) {
                foreach ($decoded as $hid) {
                    $hotelIds[] = (int) $hid;
                }
            }
        }

        $hotelIds = array_values(array_unique(array_filter($hotelIds)));
        if (!empty($hotelIds)) {
            $mappedOutlets = BusinessOutlet::where('owner_id', $ownerId)
                ->whereIn('hotel_id', $hotelIds)
                ->where('is_active', 1)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
            $assignedOutletIds = array_merge($assignedOutletIds, $mappedOutlets);
        }

        return array_values(array_unique(array_filter($assignedOutletIds)));
    }

    /**
     * Verify that $actor owns (or is actively assigned to) $outletId.
     */
    public function canAccessOutlet(Owner $actor, int $outletId): bool
    {
        if ($outletId <= 0 || !$this->isActiveAccount($actor)) {
            return false;
        }

        $ownerId = $this->resolveOwnerId($actor);
        $outletExists = BusinessOutlet::where('id', $outletId)
            ->where('owner_id', $ownerId)
            ->where('is_active', 1)
            ->exists();

        if (!$outletExists) {
            return false;
        }

        $assigned = $this->getAssignedOutletIdsForStaff($actor);
        if ($assigned === null) {
            return true;
        }

        return in_array($outletId, $assigned, true);
    }

    /**
     * Verify that a model belongs to the actor's tenant (and outlet if scoped).
     */
    public function canAccessResource(Owner $actor, Model $resource, ?int $activeOutletId = null): bool
    {
        if (!$this->isActiveAccount($actor)) {
            return false;
        }

        $ownerId = $this->resolveOwnerId($actor);
        $resourceOwnerId = $resource->getAttribute('owner_id') ?? $resource->getAttribute('vendor_id');

        if ($resourceOwnerId !== null && (int) $resourceOwnerId !== $ownerId) {
            return false;
        }

        $resourceOutletId = $resource->getAttribute('outlet_id');
        if ($resourceOutletId !== null && (int) $resourceOutletId > 0) {
            if (!$this->canAccessOutlet($actor, (int) $resourceOutletId)) {
                return false;
            }
            if ($activeOutletId !== null && $activeOutletId > 0 && (int) $resourceOutletId !== $activeOutletId) {
                return false;
            }
        }

        return true;
    }
}
