<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToOwner
{
    /**
     * Boot the trait to automatically scope queries by owner_id.
     */
    protected static function bootBelongsToOwner(): void
    {
        static::addGlobalScope('owner', function (Builder $builder) {
            $ownerId = null;

            if (auth()->guard('owner')->check()) {
                $ownerId = auth()->guard('owner')->id();
            } elseif (function_exists('getOwnerParentId')) {
                $ownerId = getOwnerParentId();
            }

            if ($ownerId) {
                $builder->where($builder->getQuery()->from . '.owner_id', $ownerId);
            }
        });

        static::creating(function (Model $model) {
            if (!$model->owner_id) {
                $ownerId = null;
                if (auth()->guard('owner')->check()) {
                    $ownerId = auth()->guard('owner')->id();
                } elseif (function_exists('getOwnerParentId')) {
                    $ownerId = getOwnerParentId();
                }

                if ($ownerId) {
                    $model->owner_id = $ownerId;
                }
            }
        });
    }
}
